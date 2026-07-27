<?php
/**
 * CyberShield - Question Model
 */

class Question extends Model
{
    protected string $table = 'questions';

    /**
     * Get all active questions for a quiz (shuffled).
     */
    public function getForQuiz(int $quizId, bool $shuffle = true): array
    {
        $questions = $this->query(
            "SELECT q.*, c.name AS category_name
             FROM questions q
             JOIN categories c ON c.id = q.category_id
             WHERE q.quiz_id = ? AND q.is_active = 1
             ORDER BY q.sort_order ASC",
            [$quizId]
        );

        if ($shuffle) {
            shuffle($questions);
        }

        // Load options for each question (shuffled)
        foreach ($questions as &$question) {
            $question['options'] = $this->getOptions($question['id'], $shuffle);
        }

        return $questions;
    }

    /**
     * Get options for a question.
     */
    public function getOptions(int $questionId, bool $shuffle = false): array
    {
        $options = $this->query(
            "SELECT * FROM options WHERE question_id = ? ORDER BY sort_order ASC",
            [$questionId]
        );
        if ($shuffle) {
            shuffle($options);
        }
        return $options;
    }

    /**
     * Get a single question with its options.
     */
    public function getWithOptions(int $questionId): ?array
    {
        $question = $this->find($questionId);
        if (!$question) return null;
        $question['options'] = $this->getOptions($questionId);
        return $question;
    }

    /**
     * Get the correct option(s) for a question.
     */
    public function getCorrectOptions(int $questionId): array
    {
        return $this->query(
            "SELECT * FROM options WHERE question_id = ? AND is_correct = 1",
            [$questionId]
        );
    }

    /**
     * Get paginated questions for admin.
     */
    public function getPaginated(int $page = 1, int $perPage = 15, string $search = '', int $quizId = 0): array
    {
        $sql    = "SELECT q.*, c.name AS category_name, qz.title AS quiz_title
                   FROM questions q
                   JOIN categories c ON c.id = q.category_id
                   JOIN quizzes qz ON qz.id = q.quiz_id";
        $params = [];
        $where  = [];

        if ($search) {
            $where[]  = "q.question_text LIKE ?";
            $params[] = "%{$search}%";
        }
        if ($quizId) {
            $where[]  = "q.quiz_id = ?";
            $params[] = $quizId;
        }

        if ($where) {
            $sql .= " WHERE " . implode(' AND ', $where);
        }
        $sql .= " ORDER BY q.quiz_id ASC, q.sort_order ASC";
        return $this->paginate($sql, $params, $perPage, $page);
    }

    /**
     * Save options for a question (replace all).
     */
    public function saveOptions(int $questionId, array $options): void
    {
        // Delete existing
        $this->execute("DELETE FROM options WHERE question_id = ?", [$questionId]);

        // Insert new
        foreach ($options as $i => $opt) {
            $this->execute(
                "INSERT INTO options (question_id, option_text, is_correct, sort_order) VALUES (?, ?, ?, ?)",
                [$questionId, $opt['text'], $opt['correct'] ? 1 : 0, $i]
            );
        }
    }
}
