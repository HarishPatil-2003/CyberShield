<?php
/**
 * CyberShield - Admin Question Controller
 */

require_once APP_PATH . '/Models/Question.php';
require_once APP_PATH . '/Models/Quiz.php';
require_once APP_PATH . '/Models/Category.php';

class QuestionController extends Controller
{
    private Question $questionModel;

    public function __construct()
    {
        $this->questionModel = new Question();
    }

    public function index(array $params = []): void
    {
        $page   = max(1, (int)$this->get('page', 1));
        $search = $this->get('search', '');
        $quizId = (int)$this->get('quiz_id', 0);
        $data   = $this->questionModel->getPaginated($page, 15, $search, $quizId);
        $quizzes = (new Quiz())->all(0, 'title');

        $this->view('admin.questions.index', [
            'title'     => 'Manage Questions — CyberShield Admin',
            'paginated' => $data,
            'quizzes'   => $quizzes,
            'search'    => $search,
            'quiz_id'   => $quizId,
        ], 'admin');
    }

    public function create(array $params = []): void
    {
        $this->view('admin.questions.create', [
            'title'      => 'Add Question — CyberShield Admin',
            'quizzes'    => (new Quiz())->all(0, 'title'),
            'categories' => (new Category())->all(),
        ], 'admin');
    }

    public function store(array $params = []): void
    {
        $this->validateCsrf();
        $quizId       = (int)$this->post('quiz_id', 0);
        $categoryId   = (int)$this->post('category_id', 0);
        $questionText = trim($this->post('question_text', ''));
        $questionType = $this->post('question_type', 'single');
        $explanation  = trim($this->post('explanation', ''));
        $difficulty   = $this->post('difficulty', 'medium');
        $points       = (int)$this->post('points', 10);
        $riskWeight   = (int)$this->post('risk_weight', 5);

        if (!$quizId || !$categoryId || !$questionText) {
            $this->flash('error', 'Quiz, category, and question text are required.');
            $this->redirect(url('admin/questions/create'));
        }

        $questionId = $this->questionModel->insert([
            'quiz_id'       => $quizId,
            'category_id'   => $categoryId,
            'question_text' => $questionText,
            'question_type' => $questionType,
            'explanation'   => $explanation,
            'difficulty'    => $difficulty,
            'points'        => $points,
            'risk_weight'   => $riskWeight,
        ]);

        // Save options
        $optionTexts   = $_POST['option_text'] ?? [];
        $correctMarks  = $_POST['is_correct'] ?? [];
        $options = [];
        foreach ($optionTexts as $i => $text) {
            if (trim($text) === '') continue;
            $options[] = ['text' => trim($text), 'correct' => isset($correctMarks[$i])];
        }
        $this->questionModel->saveOptions($questionId, $options);

        $this->flash('success', 'Question added successfully!');
        $this->redirect(url('admin/questions'));
    }

    public function edit(array $params = []): void
    {
        $questionId = (int)($params['id'] ?? 0);
        $question   = $this->questionModel->getWithOptions($questionId);
        if (!$question) $this->abort(404);

        $this->view('admin.questions.edit', [
            'title'      => 'Edit Question — CyberShield Admin',
            'question'   => $question,
            'quizzes'    => (new Quiz())->all(0, 'title'),
            'categories' => (new Category())->all(),
        ], 'admin');
    }

    public function update(array $params = []): void
    {
        $this->validateCsrf();
        $questionId   = (int)($params['id'] ?? 0);
        $questionText = trim($this->post('question_text', ''));
        $explanation  = trim($this->post('explanation', ''));
        $difficulty   = $this->post('difficulty', 'medium');
        $points       = (int)$this->post('points', 10);
        $riskWeight   = (int)$this->post('risk_weight', 5);
        $isActive     = (int)($this->post('is_active', '1') === '1');

        $this->questionModel->update(
            ['question_text' => $questionText, 'explanation' => $explanation,
             'difficulty' => $difficulty, 'points' => $points,
             'risk_weight' => $riskWeight, 'is_active' => $isActive],
            '`id` = ?',
            [$questionId]
        );

        // Update options
        $optionTexts  = $_POST['option_text'] ?? [];
        $correctMarks = $_POST['is_correct'] ?? [];
        $options = [];
        foreach ($optionTexts as $i => $text) {
            if (trim($text) === '') continue;
            $options[] = ['text' => trim($text), 'correct' => isset($correctMarks[$i])];
        }
        $this->questionModel->saveOptions($questionId, $options);

        $this->flash('success', 'Question updated.');
        $this->redirect(url('admin/questions'));
    }

    public function delete(array $params = []): void
    {
        $this->validateCsrf();
        $questionId = (int)($params['id'] ?? 0);
        $this->questionModel->delete('`id` = ?', [$questionId]);
        $this->json(['success' => true]);
    }

    public function toggle(array $params = []): void
    {
        $this->validateCsrf();
        $questionId = (int)($params['id'] ?? 0);
        $question   = $this->questionModel->find($questionId);
        $newStatus  = $question ? ($question['is_active'] ? 0 : 1) : 1;
        $this->questionModel->update(['is_active' => $newStatus], '`id` = ?', [$questionId]);
        $this->json(['success' => true, 'is_active' => $newStatus]);
    }
}
