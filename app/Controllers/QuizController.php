<?php
/**
 * CyberShield - Quiz Controller
 */

require_once APP_PATH . '/Models/Quiz.php';
require_once APP_PATH . '/Models/Question.php';
require_once APP_PATH . '/Models/Category.php';
require_once APP_PATH . '/Models/Result.php';
require_once APP_PATH . '/Models/Badge.php';
require_once APP_PATH . '/Models/Leaderboard.php';
require_once APP_PATH . '/Models/Notification.php';
require_once APP_PATH . '/Models/Certificate.php';
require_once APP_PATH . '/Models/ActivityLog.php';
require_once APP_PATH . '/Models/User.php';

class QuizController extends Controller
{
    private Quiz     $quizModel;
    private Question $questionModel;

    public function __construct()
    {
        $this->quizModel     = new Quiz();
        $this->questionModel = new Question();
    }

    /**
     * Show all categories.
     */
    public function categories(array $params = []): void
    {
        $categoryModel = new Category();
        $categories    = $categoryModel->getActiveWithCounts();

        $this->view('quiz.categories', [
            'title'      => 'Quiz Categories — CyberShield',
            'categories' => $categories,
        ]);
    }

    /**
     * Show quizzes for a category.
     */
    public function byCategory(array $params = []): void
    {
        $slug  = $params['slug'] ?? '';
        $cat   = (new Category())->findBySlug($slug);

        if (!$cat) $this->abort(404, 'Category not found');

        $quizzes = $this->quizModel->getByCategorySlug($slug);

        $this->view('quiz.categories', [
            'title'           => $cat['name'] . ' Quizzes — CyberShield',
            'categories'      => [(new Category())->getActiveWithCounts()],
            'active_category' => $cat,
            'filtered_quizzes'=> $quizzes,
        ]);
    }

    /**
     * Show quiz start/detail page.
     */
    public function start(array $params = []): void
    {
        $quizId = (int)($params['id'] ?? 0);
        $quiz   = $this->quizModel->getDetail($quizId);

        if (!$quiz) $this->abort(404, 'Quiz not found');

        $userId       = $this->userId();
        $attemptCount = $this->quizModel->getUserAttemptCount($userId, $quizId);
        $maxAttempts  = (int)$quiz['attempts_allowed'];

        $this->view('quiz.start', [
            'title'         => $quiz['title'] . ' — CyberShield',
            'quiz'          => $quiz,
            'attempt_count' => $attemptCount,
            'max_attempts'  => $maxAttempts,
            'can_attempt'   => $maxAttempts === 0 || $attemptCount < $maxAttempts,
        ]);
    }

    /**
     * Begin a quiz attempt.
     */
    public function begin(array $params = []): void
    {
        $this->validateCsrf();
        $quizId = (int)($params['id'] ?? 0);
        $quiz   = $this->quizModel->getDetail($quizId);

        if (!$quiz) $this->abort(404, 'Quiz not found');

        $userId = $this->userId();

        // Check attempt limits
        if ((int)$quiz['attempts_allowed'] > 0) {
            $used = $this->quizModel->getUserAttemptCount($userId, $quizId);
            if ($used >= (int)$quiz['attempts_allowed']) {
                $this->flash('error', 'You have reached the maximum attempts for this quiz.');
                $this->redirect(url('quiz/' . $quizId . '/start'));
            }
        }

        // Load questions (shuffled)
        $questions = $this->questionModel->getForQuiz($quizId, true);
        if (empty($questions)) {
            $this->flash('error', 'This quiz has no questions yet.');
            $this->redirect(url('quiz/' . $quizId . '/start'));
        }

        // Create attempt record
        $db        = Database::getInstance();
        $stmt      = $db->prepare(
            "INSERT INTO quiz_attempts (user_id, quiz_id, time_remaining, total_questions) VALUES (?, ?, ?, ?)"
        );
        $stmt->execute([$userId, $quizId, $quiz['time_limit'], count($questions)]);
        $attemptId = (int)$db->lastInsertId();

        // Store shuffled question order and timer in session
        Session::set("quiz_{$attemptId}_questions", array_column($questions, 'id'));
        Session::set("quiz_{$attemptId}_start",     time());
        Session::set("quiz_{$attemptId}_time",      $quiz['time_limit']);
        Session::set("quiz_{$attemptId}_quiz_id",   $quizId);

        (new ActivityLog())->log('quiz_started', "Started quiz: {$quiz['title']}", $userId);

        $this->redirect(url('quiz/take/' . $attemptId));
    }

    /**
     * Show the quiz taking interface.
     */
    public function take(array $params = []): void
    {
        $attemptId = (int)($params['attemptId'] ?? 0);
        $userId    = $this->userId();

        $db   = Database::getInstance();
        $stmt = $db->prepare(
            "SELECT qa.*, q.title AS quiz_title, q.time_limit, q.pass_score, q.show_answers,
                    c.name AS category_name, c.color AS category_color
             FROM quiz_attempts qa
             JOIN quizzes q ON q.id = qa.quiz_id
             JOIN categories c ON c.id = q.category_id
             WHERE qa.id = ? AND qa.user_id = ? AND qa.status = 'in_progress'"
        );
        $stmt->execute([$attemptId, $userId]);
        $attempt = $stmt->fetch();

        if (!$attempt) {
            $this->flash('error', 'Quiz attempt not found or already completed.');
            $this->redirect(url('quiz'));
        }

        // Restore timer from session
        $startTime    = Session::get("quiz_{$attemptId}_start", time());
        $totalTime    = Session::get("quiz_{$attemptId}_time", $attempt['time_limit']);
        $elapsed      = time() - $startTime;
        $timeRemaining = max(0, $totalTime - $elapsed);

        if ($timeRemaining === 0) {
            // Auto-submit
            $this->processSubmit($attemptId, $userId, true);
        }

        // Get question IDs in shuffled order
        $questionIds  = Session::get("quiz_{$attemptId}_questions", []);
        if (empty($questionIds)) {
            $rows        = $this->questionModel->getForQuiz($attempt['quiz_id'], false);
            $questionIds = array_column($rows, 'id');
        }

        // Get already answered question IDs
        $answered = $db->prepare("SELECT question_id FROM answers WHERE attempt_id = ?");
        $answered->execute([$attemptId]);
        $answeredIds = array_column($answered->fetchAll(), 'question_id');

        // Find current question
        $currentQId = null;
        foreach ($questionIds as $qId) {
            if (!in_array($qId, $answeredIds)) {
                $currentQId = $qId;
                break;
            }
        }

        if (!$currentQId) {
            // All answered, submit
            $this->processSubmit($attemptId, $userId, false);
        }

        $currentQuestion = $this->questionModel->getWithOptions($currentQId);
        $progress        = [
            'current' => count($answeredIds) + 1,
            'total'   => count($questionIds),
        ];

        $this->view('quiz.take', [
            'title'         => $attempt['quiz_title'] . ' — CyberShield',
            'attempt'       => $attempt,
            'attempt_id'    => $attemptId,
            'question'      => $currentQuestion,
            'progress'      => $progress,
            'time_remaining'=> $timeRemaining,
            'answered_ids'  => $answeredIds,
            'total_questions'=> count($questionIds),
        ]);
    }

    /**
     * Save an answer via AJAX.
     */
    public function saveAnswer(array $params = []): void
    {
        $attemptId  = (int)$this->post('attempt_id', 0);
        $questionId = (int)$this->post('question_id', 0);
        $optionIds  = $this->post('option_ids', '');
        $userId     = $this->userId();

        // Verify attempt belongs to user
        $attempt = Database::getInstance()->prepare(
            "SELECT id FROM quiz_attempts WHERE id = ? AND user_id = ? AND status = 'in_progress'"
        );
        $attempt->execute([$attemptId, $userId]);
        if (!$attempt->fetch()) {
            $this->json(['success' => false, 'error' => 'Invalid attempt.']);
        }

        // Parse option IDs
        $selectedIds = array_filter(array_map('intval', explode(',', $optionIds)));

        // Get correct options
        $correctOptions = $this->questionModel->getCorrectOptions($questionId);
        $correctIds     = array_column($correctOptions, 'id');
        sort($correctIds);
        sort($selectedIds);
        $isCorrect = ($selectedIds === $correctIds && !empty($selectedIds));

        // Remove previous answer if re-answering
        Database::getInstance()->prepare("DELETE FROM answers WHERE attempt_id = ? AND question_id = ?")
            ->execute([$attemptId, $questionId]);

        // Save answer (one record per selected option for multiple choice)
        $db   = Database::getInstance();
        if (empty($selectedIds)) {
            // Skipped
            $db->prepare("INSERT INTO answers (attempt_id, question_id, option_id, is_correct) VALUES (?, ?, NULL, 0)")
               ->execute([$attemptId, $questionId]);
        } else {
            foreach ($selectedIds as $optId) {
                $isOptCorrect = in_array($optId, $correctIds) ? 1 : 0;
                $db->prepare("INSERT INTO answers (attempt_id, question_id, option_id, is_correct) VALUES (?, ?, ?, ?)")
                   ->execute([$attemptId, $questionId, $optId, $isOptCorrect]);
            }
        }

        // Update current_question in attempt
        $db->prepare("UPDATE quiz_attempts SET current_question = current_question + 1 WHERE id = ?")
           ->execute([$attemptId]);

        $this->json([
            'success'    => true,
            'is_correct' => $isCorrect,
            'correct_ids'=> $correctIds,
        ]);
    }

    /**
     * Final submit endpoint.
     */
    public function submit(array $params = []): void
    {
        $this->validateCsrf();
        $attemptId = (int)$this->post('attempt_id', 0);
        $userId    = $this->userId();
        $this->processSubmit($attemptId, $userId, false);
    }

    /**
     * Review quiz answers after completion.
     */
    public function review(array $params = []): void
    {
        $attemptId = (int)($params['attemptId'] ?? 0);
        $userId    = $this->userId();

        $db   = Database::getInstance();
        $stmt = $db->prepare(
            "SELECT qa.*, q.title AS quiz_title, q.show_answers
             FROM quiz_attempts qa JOIN quizzes q ON q.id = qa.quiz_id
             WHERE qa.id = ? AND qa.user_id = ?"
        );
        $stmt->execute([$attemptId, $userId]);
        $attempt = $stmt->fetch();

        if (!$attempt || !$attempt['show_answers']) {
            $this->redirect(url('quiz'));
        }

        $result  = (new Result())->queryOne(
            "SELECT * FROM results WHERE attempt_id = ?", [$attemptId]
        );
        $answers = (new Result())->getAnswerReview($attemptId);

        $this->view('quiz.review', [
            'title'   => 'Review Answers — CyberShield',
            'attempt' => $attempt,
            'result'  => $result,
            'answers' => $answers,
        ]);
    }

    // ─── Private: Process Quiz Submission ────────────────────────────────────

    private function processSubmit(int $attemptId, int $userId, bool $timedOut): void
    {
        $db   = Database::getInstance();

        // Get attempt and quiz details
        $stmt = $db->prepare(
            "SELECT qa.*, q.time_limit, q.pass_score, q.xp_reward, q.id AS quiz_id_field
             FROM quiz_attempts qa JOIN quizzes q ON q.id = qa.quiz_id
             WHERE qa.id = ? AND qa.user_id = ?"
        );
        $stmt->execute([$attemptId, $userId]);
        $attempt = $stmt->fetch();

        if (!$attempt || $attempt['status'] !== 'in_progress') {
            // Already submitted
            $result = $db->prepare("SELECT id FROM results WHERE attempt_id = ?")->execute([$attemptId]);
            $this->redirect(url('result/' . $attemptId));
        }

        $quizId = $attempt['quiz_id'];

        // Calculate scores from answers
        $scoreData = $db->prepare(
            "SELECT
                SUM(q.points) AS max_score,
                SUM(CASE WHEN a.is_correct = 1 THEN q.points ELSE 0 END) AS earned_score,
                COUNT(DISTINCT q.id) AS total_questions,
                SUM(CASE WHEN a.is_correct = 1 THEN 1 ELSE 0 END) AS correct_answers,
                SUM(CASE WHEN a.is_correct = 0 AND a.option_id IS NOT NULL THEN 1 ELSE 0 END) AS wrong_answers,
                SUM(CASE WHEN a.option_id IS NULL THEN 1 ELSE 0 END) AS skipped_answers
             FROM (SELECT DISTINCT question_id, MAX(is_correct) AS is_correct, MAX(option_id) AS option_id
                   FROM answers WHERE attempt_id = ? GROUP BY question_id) a
             JOIN questions q ON q.id = a.question_id"
        );
        $scoreData->execute([$attemptId]);
        $scores = $scoreData->fetch();

        $maxScore      = (int)($scores['max_score'] ?? 100);
        $earnedScore   = (int)($scores['earned_score'] ?? 0);
        $percentage    = $maxScore > 0 ? round(($earnedScore / $maxScore) * 100, 2) : 0;
        $passed        = $percentage >= (int)$attempt['pass_score'];
        $timeTaken     = time() - Session::get("quiz_{$attemptId}_start", time());
        $xpEarned      = $passed ? (int)$attempt['xp_reward'] : (int)($attempt['xp_reward'] * 0.3);

        // Calculate risk score
        $resultModel  = new Result();
        $riskScore    = $resultModel->calculateRiskScore($attemptId);
        $riskLevel    = Result::riskLevel($riskScore);

        // Save result
        $resultId = $resultModel->insert([
            'user_id'         => $userId,
            'quiz_id'         => $quizId,
            'attempt_id'      => $attemptId,
            'score'           => $earnedScore,
            'max_score'       => $maxScore,
            'percentage'      => $percentage,
            'correct_answers' => (int)($scores['correct_answers'] ?? 0),
            'wrong_answers'   => (int)($scores['wrong_answers'] ?? 0),
            'skipped_answers' => (int)($scores['skipped_answers'] ?? 0),
            'time_taken'      => min($timeTaken, $attempt['time_limit']),
            'risk_score'      => $riskScore,
            'risk_level'      => $riskLevel,
            'passed'          => $passed ? 1 : 0,
            'xp_earned'       => $xpEarned,
        ]);

        // Update attempt status
        $status = $timedOut ? 'timed_out' : 'completed';
        $db->prepare("UPDATE quiz_attempts SET status = ?, time_ended = NOW() WHERE id = ?")
           ->execute([$status, $attemptId]);

        // Award XP to user
        (new User())->addXp($userId, $xpEarned);

        // Update leaderboard
        (new Leaderboard())->updateAfterResult($userId, [
            'xp_earned'  => $xpEarned,
            'percentage' => $percentage,
        ]);

        // Check and award badges
        $awardedBadges = (new Badge())->checkAndAward($userId, [
            'percentage' => $percentage,
            'quiz_id'    => $quizId,
        ]);

        // Notify user of badge awards
        $notifModel = new Notification();
        foreach ($awardedBadges as $badge) {
            $notifModel->create(
                $userId,
                'Badge Earned: ' . $badge['name'] . '!',
                $badge['description'],
                'badge',
                'fa-medal',
                url('profile')
            );
        }

        // Issue certificate if passed
        $certId = null;
        if ($passed) {
            $certId = (new Certificate())->issue($userId, $quizId, $resultId);
            $notifModel->create(
                $userId,
                'Certificate Issued!',
                'Congratulations! Your certificate for "' . $attempt['quiz_title'] . '" is ready.',
                'certificate',
                'fa-certificate',
                url('certificate/' . $certId)
            );
        }

        (new ActivityLog())->log(
            'quiz_completed',
            "Completed quiz #{$quizId}, score: {$percentage}%, passed: " . ($passed ? 'yes' : 'no'),
            $userId
        );

        // Clean up session keys
        Session::delete("quiz_{$attemptId}_questions");
        Session::delete("quiz_{$attemptId}_start");
        Session::delete("quiz_{$attemptId}_time");
        Session::delete("quiz_{$attemptId}_quiz_id");

        $this->redirect(url('result/' . $resultId));
    }
}
