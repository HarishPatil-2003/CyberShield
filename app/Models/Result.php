<?php
/**
 * CyberShield - Result Model
 */

class Result extends Model
{
    protected string $table = 'results';

    /**
     * Get result with full quiz and user info.
     */
    public function getDetail(int $resultId, int $userId): ?array
    {
        return $this->queryOne(
            "SELECT r.*, q.title AS quiz_title, q.pass_score, q.time_limit,
                    c.name AS category_name, c.icon AS category_icon, c.color AS category_color,
                    u.username, u.full_name, u.avatar
             FROM results r
             JOIN quizzes q ON q.id = r.quiz_id
             JOIN categories c ON c.id = q.category_id
             JOIN users u ON u.id = r.user_id
             WHERE r.id = ? AND r.user_id = ?",
            [$resultId, $userId]
        );
    }

    /**
     * Get answered questions with explanations for review.
     */
    public function getAnswerReview(int $attemptId): array
    {
        return $this->query(
            "SELECT q.question_text, q.explanation, q.points, q.risk_weight,
                    a.is_correct, a.time_taken,
                    o.option_text AS chosen_answer,
                    co.option_text AS correct_answer
             FROM answers a
             JOIN questions q ON q.id = a.question_id
             LEFT JOIN options o ON o.id = a.option_id
             LEFT JOIN options co ON co.question_id = q.id AND co.is_correct = 1
             WHERE a.attempt_id = ?
             ORDER BY q.id ASC",
            [$attemptId]
        );
    }

    /**
     * Get user result history.
     */
    public function getUserHistory(int $userId, int $limit = 20): array
    {
        return $this->query(
            "SELECT r.*, q.title AS quiz_title, c.name AS category_name, c.color AS category_color, c.icon AS category_icon
             FROM results r
             JOIN quizzes q ON q.id = r.quiz_id
             JOIN categories c ON c.id = q.category_id
             WHERE r.user_id = ?
             ORDER BY r.completed_at DESC
             LIMIT ?",
            [$userId, $limit]
        );
    }

    /**
     * Get monthly performance data for charts.
     */
    public function getMonthlyPerformance(int $userId, int $months = 6): array
    {
        return $this->query(
            "SELECT
                DATE_FORMAT(completed_at, '%Y-%m') AS month,
                DATE_FORMAT(completed_at, '%b %Y') AS label,
                COUNT(*) AS quiz_count,
                ROUND(AVG(percentage), 1) AS avg_score,
                ROUND(AVG(risk_score), 1) AS avg_risk
             FROM results
             WHERE user_id = ? AND completed_at >= DATE_SUB(NOW(), INTERVAL ? MONTH)
             GROUP BY DATE_FORMAT(completed_at, '%Y-%m')
             ORDER BY month ASC",
            [$userId, $months]
        );
    }

    /**
     * Get category performance breakdown for user.
     */
    public function getCategoryBreakdown(int $userId): array
    {
        return $this->query(
            "SELECT c.name AS category_name, c.color,
                    COUNT(r.id) AS quiz_count,
                    ROUND(AVG(r.percentage), 1) AS avg_score,
                    ROUND(AVG(r.risk_score), 1) AS avg_risk
             FROM results r
             JOIN quizzes q ON q.id = r.quiz_id
             JOIN categories c ON c.id = q.category_id
             WHERE r.user_id = ?
             GROUP BY c.id
             ORDER BY avg_score ASC",
            [$userId]
        );
    }

    /**
     * Calculate risk score from wrong answers.
     * Returns a 0-100 risk score. Higher = more risky.
     */
    public function calculateRiskScore(int $attemptId): float
    {
        $result = $this->queryOne(
            "SELECT
                SUM(CASE WHEN a.is_correct = 0 THEN q.risk_weight ELSE 0 END) AS risk_total,
                SUM(q.risk_weight) AS risk_max
             FROM answers a
             JOIN questions q ON q.id = a.question_id
             WHERE a.attempt_id = ?",
            [$attemptId]
        );

        if (!$result || !$result['risk_max']) return 0;
        return round(($result['risk_total'] / $result['risk_max']) * 100, 2);
    }

    /**
     * Determine risk level from score.
     */
    public static function riskLevel(float $riskScore): string
    {
        if ($riskScore < 25) return 'low';
        if ($riskScore < 50) return 'medium';
        if ($riskScore < 75) return 'high';
        return 'critical';
    }

    /**
     * Get weakest categories for a user (for recommendations).
     */
    public function getWeakCategories(int $userId, int $limit = 3): array
    {
        return $this->query(
            "SELECT c.id, c.name, c.slug, c.icon, c.color,
                    ROUND(AVG(r.percentage), 1) AS avg_score
             FROM results r
             JOIN quizzes q ON q.id = r.quiz_id
             JOIN categories c ON c.id = q.category_id
             WHERE r.user_id = ?
             GROUP BY c.id
             ORDER BY avg_score ASC
             LIMIT ?",
            [$userId, $limit]
        );
    }

    /**
     * Admin: get all results paginated.
     */
    public function getPaginated(int $page = 1, int $perPage = 15): array
    {
        $sql = "SELECT r.*, u.username, u.full_name, q.title AS quiz_title
                FROM results r
                JOIN users u ON u.id = r.user_id
                JOIN quizzes q ON q.id = r.quiz_id
                ORDER BY r.completed_at DESC";
        return $this->paginate($sql, [], $perPage, $page);
    }
}
