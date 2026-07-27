<?php
/**
 * CyberShield - Quiz Model
 */

class Quiz extends Model
{
    protected string $table = 'quizzes';

    /**
     * Get all active quizzes with category info.
     */
    public function getActiveWithCategory(int $categoryId = 0): array
    {
        $sql    = "SELECT q.*, c.name AS category_name, c.icon AS category_icon, c.color AS category_color,
                          c.slug AS category_slug,
                          (SELECT COUNT(*) FROM questions WHERE quiz_id = q.id AND is_active = 1) AS question_count
                   FROM quizzes q
                   JOIN categories c ON c.id = q.category_id
                   WHERE q.is_active = 1";
        $params = [];
        if ($categoryId) {
            $sql    .= " AND q.category_id = ?";
            $params[] = $categoryId;
        }
        $sql .= " ORDER BY q.created_at DESC";
        return $this->query($sql, $params);
    }

    /**
     * Get quiz with full details (category + questions count).
     */
    public function getDetail(int $quizId): ?array
    {
        return $this->queryOne(
            "SELECT q.*, c.name AS category_name, c.icon AS category_icon, c.color AS category_color,
                    (SELECT COUNT(*) FROM questions WHERE quiz_id = q.id AND is_active = 1) AS question_count,
                    (SELECT COUNT(*) FROM quiz_attempts WHERE quiz_id = q.id AND status = 'completed') AS attempt_count
             FROM quizzes q
             JOIN categories c ON c.id = q.category_id
             WHERE q.id = ? AND q.is_active = 1",
            [$quizId]
        );
    }

    /**
     * Get quizzes for a category slug.
     */
    public function getByCategorySlug(string $slug): array
    {
        return $this->query(
            "SELECT q.*, c.name AS category_name, c.icon AS category_icon, c.color AS category_color,
                    (SELECT COUNT(*) FROM questions WHERE quiz_id = q.id AND is_active = 1) AS question_count
             FROM quizzes q
             JOIN categories c ON c.id = q.category_id
             WHERE c.slug = ? AND q.is_active = 1
             ORDER BY q.difficulty ASC, q.created_at DESC",
            [$slug]
        );
    }

    /**
     * Get popular quizzes (most attempts).
     */
    public function getPopular(int $limit = 6): array
    {
        return $this->query(
            "SELECT q.*, c.name AS category_name, c.icon AS category_icon, c.color AS category_color,
                    (SELECT COUNT(*) FROM questions WHERE quiz_id = q.id AND is_active = 1) AS question_count,
                    COUNT(qa.id) AS attempt_count
             FROM quizzes q
             JOIN categories c ON c.id = q.category_id
             LEFT JOIN quiz_attempts qa ON qa.quiz_id = q.id AND qa.status = 'completed'
             WHERE q.is_active = 1
             GROUP BY q.id
             ORDER BY attempt_count DESC
             LIMIT ?",
            [$limit]
        );
    }

    /**
     * Check how many times user has attempted this quiz.
     */
    public function getUserAttemptCount(int $userId, int $quizId): int
    {
        $stmt = $this->db->prepare(
            "SELECT COUNT(*) FROM quiz_attempts WHERE user_id = ? AND quiz_id = ? AND status = 'completed'"
        );
        $stmt->execute([$userId, $quizId]);
        return (int)$stmt->fetchColumn();
    }

    /**
     * Get paginated quizzes for admin.
     */
    public function getPaginated(int $page = 1, int $perPage = 15, string $search = ''): array
    {
        $sql    = "SELECT q.*, c.name AS category_name,
                          (SELECT COUNT(*) FROM questions WHERE quiz_id = q.id) AS question_count
                   FROM quizzes q JOIN categories c ON c.id = q.category_id";
        $params = [];
        if ($search) {
            $sql    .= " WHERE q.title LIKE ?";
            $params[] = "%{$search}%";
        }
        $sql .= " ORDER BY q.created_at DESC";
        return $this->paginate($sql, $params, $perPage, $page);
    }
}
