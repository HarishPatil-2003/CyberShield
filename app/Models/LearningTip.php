<?php
/**
 * CyberShield - Learning Tip Model
 */

class LearningTip extends Model
{
    protected string $table = 'learning_tips';

    /**
     * Get active tips with category info, paginated.
     */
    public function getPaginated(
        int $page = 1,
        int $perPage = 12,
        string $search = '',
        string $category = '',
        string $difficulty = '',
        string $type = ''
    ): array {
        $sql    = "SELECT t.*, c.name AS category_name, c.color AS category_color, c.slug AS category_slug
                   FROM learning_tips t
                   LEFT JOIN categories c ON c.id = t.category_id
                   WHERE t.is_active = 1";
        $params = [];

        if ($search) {
            $sql    .= " AND (t.title LIKE ? OR t.content LIKE ?)";
            $params[] = "%{$search}%";
            $params[] = "%{$search}%";
        }
        if ($category) {
            $sql    .= " AND c.slug = ?";
            $params[] = $category;
        }
        if ($difficulty) {
            $sql    .= " AND t.difficulty = ?";
            $params[] = $difficulty;
        }
        if ($type) {
            $sql    .= " AND t.tip_type = ?";
            $params[] = $type;
        }

        $sql .= " ORDER BY t.is_featured DESC, t.created_at DESC";
        return $this->paginate($sql, $params, $perPage, $page);
    }

    /**
     * Get featured tips.
     */
    public function getFeatured(int $limit = 3): array
    {
        return $this->query(
            "SELECT t.*, c.name AS category_name, c.color AS category_color
             FROM learning_tips t
             LEFT JOIN categories c ON c.id = t.category_id
             WHERE t.is_featured = 1 AND t.is_active = 1
             LIMIT ?",
            [$limit]
        );
    }

    /**
     * Get tip detail with like status for user.
     */
    public function getDetail(int $tipId, int $userId = 0): ?array
    {
        $tip = $this->queryOne(
            "SELECT t.*, c.name AS category_name, c.color AS category_color, c.slug AS category_slug
             FROM learning_tips t
             LEFT JOIN categories c ON c.id = t.category_id
             WHERE t.id = ? AND t.is_active = 1",
            [$tipId]
        );

        if (!$tip) return null;

        // Increment view count
        $this->execute("UPDATE learning_tips SET views = views + 1 WHERE id = ?", [$tipId]);

        // Check bookmark status
        if ($userId) {
            $bm = $this->queryOne(
                "SELECT id FROM bookmarks WHERE user_id = ? AND content_type = 'tip' AND content_id = ?",
                [$userId, $tipId]
            );
            $tip['is_bookmarked'] = (bool)$bm;
        }

        return $tip;
    }

    /**
     * Toggle like on a tip.
     */
    public function toggleLike(int $tipId, int $userId): array
    {
        $key    = "tip_like_{$tipId}_{$userId}";
        $liked  = (bool)Session::get($key, false);

        if ($liked) {
            $this->execute("UPDATE learning_tips SET likes = GREATEST(0, likes - 1) WHERE id = ?", [$tipId]);
            Session::delete($key);
        } else {
            $this->execute("UPDATE learning_tips SET likes = likes + 1 WHERE id = ?", [$tipId]);
            Session::set($key, true);
        }

        $tip = $this->find($tipId);
        return ['liked' => !$liked, 'likes' => $tip['likes']];
    }

    /**
     * Get recommended tips based on user weak categories.
     */
    public function getRecommended(array $weakCategoryIds, int $limit = 4): array
    {
        if (empty($weakCategoryIds)) {
            return $this->query(
                "SELECT t.*, c.name AS category_name, c.color AS category_color
                 FROM learning_tips t
                 LEFT JOIN categories c ON c.id = t.category_id
                 WHERE t.is_active = 1 ORDER BY t.views DESC LIMIT ?",
                [$limit]
            );
        }

        $placeholders = implode(',', array_fill(0, count($weakCategoryIds), '?'));
        return $this->query(
            "SELECT t.*, c.name AS category_name, c.color AS category_color
             FROM learning_tips t
             LEFT JOIN categories c ON c.id = t.category_id
             WHERE t.category_id IN ({$placeholders}) AND t.is_active = 1
             ORDER BY t.is_featured DESC, t.views DESC
             LIMIT ?",
            [...$weakCategoryIds, $limit]
        );
    }
}
