<?php
/**
 * CyberShield - Badge Model
 */

class Badge extends Model
{
    protected string $table = 'badges';

    /**
     * Get all active badges.
     */
    public function getAllActive(): array
    {
        return $this->query("SELECT * FROM badges WHERE is_active = 1 ORDER BY rarity DESC, xp_bonus DESC");
    }

    /**
     * Get badges for a user.
     */
    public function getUserBadges(int $userId): array
    {
        return $this->query(
            "SELECT b.*, ub.earned_at
             FROM badges b
             JOIN user_badges ub ON ub.badge_id = b.id
             WHERE ub.user_id = ?
             ORDER BY ub.earned_at DESC",
            [$userId]
        );
    }

    /**
     * Award a badge to a user (if not already awarded).
     */
    public function award(int $userId, int $badgeId): bool
    {
        // Check if already awarded
        $exists = $this->queryOne(
            "SELECT id FROM user_badges WHERE user_id = ? AND badge_id = ?",
            [$userId, $badgeId]
        );
        if ($exists) return false;

        $this->execute(
            "INSERT INTO user_badges (user_id, badge_id) VALUES (?, ?)",
            [$userId, $badgeId]
        );

        // Give XP bonus
        $badge = $this->find($badgeId);
        if ($badge && $badge['xp_bonus'] > 0) {
            $this->execute(
                "UPDATE users SET xp = xp + ? WHERE id = ?",
                [$badge['xp_bonus'], $userId]
            );
        }

        // Update leaderboard badge count
        $this->execute(
            "INSERT INTO leaderboard (user_id, badges_count, total_xp)
             VALUES (?, 1, ?)
             ON DUPLICATE KEY UPDATE
             badges_count = badges_count + 1,
             total_xp = total_xp + ?",
            [$userId, $badge['xp_bonus'] ?? 0, $badge['xp_bonus'] ?? 0]
        );

        return true;
    }

    /**
     * Check and award eligible badges after a quiz result.
     */
    public function checkAndAward(int $userId, array $result): array
    {
        $awarded = [];
        $badges  = $this->query("SELECT * FROM badges WHERE is_active = 1");

        foreach ($badges as $badge) {
            $shouldAward = false;

            switch ($badge['criteria_type']) {
                case 'quiz_complete':
                    $count = (int)$this->queryOne(
                        "SELECT COUNT(*) AS c FROM results WHERE user_id = ? AND passed = 1",
                        [$userId]
                    )['c'];
                    $shouldAward = $count >= $badge['criteria_value'];
                    break;

                case 'score_threshold':
                    $shouldAward = $result['percentage'] >= $badge['criteria_value'];
                    break;

                case 'streak':
                    $user        = $this->queryOne("SELECT streak FROM users WHERE id = ?", [$userId]);
                    $shouldAward = $user && $user['streak'] >= $badge['criteria_value'];
                    break;

                case 'xp_milestone':
                    $user        = $this->queryOne("SELECT xp FROM users WHERE id = ?", [$userId]);
                    $shouldAward = $user && $user['xp'] >= $badge['criteria_value'];
                    break;

                case 'first_login':
                    $shouldAward = true; // given on first quiz
                    break;
            }

            if ($shouldAward) {
                if ($this->award($userId, $badge['id'])) {
                    $awarded[] = $badge;
                }
            }
        }

        return $awarded;
    }
}
