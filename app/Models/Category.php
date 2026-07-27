<?php
/**
 * CyberShield - Category Model
 */

class Category extends Model
{
    protected string $table = 'categories';

    /**
     * Get all active categories with quiz counts.
     */
    public function getActiveWithCounts(): array
    {
        return $this->query(
            "SELECT c.*,
                    COUNT(DISTINCT q.id) AS quiz_count,
                    COUNT(DISTINCT qu.id) AS question_count
             FROM categories c
             LEFT JOIN quizzes q ON q.category_id = c.id AND q.is_active = 1
             LEFT JOIN questions qu ON qu.category_id = c.id AND qu.is_active = 1
             WHERE c.is_active = 1
             GROUP BY c.id
             ORDER BY c.sort_order ASC"
        );
    }

    /**
     * Find by slug.
     */
    public function findBySlug(string $slug): ?array
    {
        return $this->queryOne("SELECT * FROM categories WHERE slug = ? AND is_active = 1 LIMIT 1", [$slug]);
    }

    /**
     * Get distinct category from user results.
     */
    public function getUserCategories(int $userId): array
    {
        return $this->query(
            "SELECT DISTINCT c.* FROM categories c
             JOIN quizzes qz ON qz.category_id = c.id
             JOIN results r ON r.quiz_id = qz.id AND r.user_id = ?",
            [$userId]
        );
    }
}
