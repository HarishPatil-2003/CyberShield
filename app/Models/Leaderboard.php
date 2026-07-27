<?php
/**
 * CyberShield - Leaderboard Model
 */

class Leaderboard extends Model
{
    protected string $table = 'leaderboard';

    /**
     * Get top users overall.
     */
    public function getOverall(int $limit = 50): array
    {
        return $this->query(
            "SELECT l.*, u.username, u.full_name, u.avatar, u.streak,
                    (SELECT COUNT(*) FROM user_badges WHERE user_id = l.user_id) AS badge_count
             FROM leaderboard l
             JOIN users u ON u.id = l.user_id
             WHERE u.is_active = 1
             ORDER BY l.total_xp DESC
             LIMIT ?",
            [$limit]
        );
    }

    /**
     * Get top users for the current week.
     */
    public function getWeekly(int $limit = 20): array
    {
        return $this->query(
            "SELECT l.*, u.username, u.full_name, u.avatar, u.streak
             FROM leaderboard l
             JOIN users u ON u.id = l.user_id
             WHERE u.is_active = 1
             ORDER BY l.weekly_xp DESC
             LIMIT ?",
            [$limit]
        );
    }

    /**
     * Get top users for the current month.
     */
    public function getMonthly(int $limit = 20): array
    {
        return $this->query(
            "SELECT l.*, u.username, u.full_name, u.avatar, u.streak
             FROM leaderboard l
             JOIN users u ON u.id = l.user_id
             WHERE u.is_active = 1
             ORDER BY l.monthly_xp DESC
             LIMIT ?",
            [$limit]
        );
    }

    /**
     * Get user rank info.
     */
    public function getUserRank(int $userId): array
    {
        $overall = (int)$this->queryOne(
            "SELECT COUNT(*) + 1 AS rank FROM leaderboard WHERE total_xp > (SELECT total_xp FROM leaderboard WHERE user_id = ?)",
            [$userId]
        )['rank'];

        $weekly = (int)$this->queryOne(
            "SELECT COUNT(*) + 1 AS rank FROM leaderboard WHERE weekly_xp > (SELECT weekly_xp FROM leaderboard WHERE user_id = ?)",
            [$userId]
        )['rank'];

        $entry = $this->queryOne("SELECT * FROM leaderboard WHERE user_id = ?", [$userId]);

        return [
            'rank_overall' => $overall,
            'rank_weekly'  => $weekly,
            'total_xp'     => $entry['total_xp'] ?? 0,
            'weekly_xp'    => $entry['weekly_xp'] ?? 0,
            'monthly_xp'   => $entry['monthly_xp'] ?? 0,
            'avg_score'    => $entry['avg_score'] ?? 0,
            'total_quizzes'=> $entry['total_quizzes'] ?? 0,
        ];
    }

    /**
     * Update leaderboard after a quiz result.
     */
    public function updateAfterResult(int $userId, array $result): void
    {
        $this->execute(
            "INSERT INTO leaderboard (user_id, total_xp, total_quizzes, avg_score, weekly_xp, monthly_xp)
             VALUES (?, ?, 1, ?, ?, ?)
             ON DUPLICATE KEY UPDATE
             total_xp      = total_xp + VALUES(total_xp),
             total_quizzes = total_quizzes + 1,
             avg_score     = (avg_score * (total_quizzes - 1) + VALUES(avg_score)) / total_quizzes,
             weekly_xp     = weekly_xp + VALUES(weekly_xp),
             monthly_xp    = monthly_xp + VALUES(monthly_xp)",
            [
                $userId,
                $result['xp_earned'],
                $result['percentage'],
                $result['xp_earned'],
                $result['xp_earned'],
            ]
        );
    }
}
