<?php
/**
 * CyberShield - User Model
 */

class User extends Model
{
    protected string $table = 'users';

    /**
     * Get full user with role info.
     */
    public function findWithRole(int $id): ?array
    {
        return $this->queryOne(
            "SELECT u.*, r.name AS role_name
             FROM users u
             JOIN roles r ON r.id = u.role_id
             WHERE u.id = ?",
            [$id]
        );
    }

    /**
     * Find by email.
     */
    public function findByEmail(string $email): ?array
    {
        return $this->queryOne(
            "SELECT u.*, r.name AS role_name
             FROM users u
             JOIN roles r ON r.id = u.role_id
             WHERE u.email = ? LIMIT 1",
            [$email]
        );
    }

    /**
     * Find by username.
     */
    public function findByUsername(string $username): ?array
    {
        return $this->queryOne("SELECT * FROM users WHERE username = ? LIMIT 1", [$username]);
    }

    /**
     * Find by remember token.
     */
    public function findByRememberToken(string $token): ?array
    {
        return $this->queryOne("SELECT * FROM users WHERE remember_token = ? AND is_active = 1 LIMIT 1", [$token]);
    }

    /**
     * Find by verify token.
     */
    public function findByVerifyToken(string $token): ?array
    {
        return $this->queryOne("SELECT * FROM users WHERE verify_token = ? LIMIT 1", [$token]);
    }

    /**
     * Find by reset token (not expired).
     */
    public function findByResetToken(string $token): ?array
    {
        return $this->queryOne(
            "SELECT * FROM users WHERE reset_token = ? AND reset_expires > NOW() LIMIT 1",
            [$token]
        );
    }

    /**
     * Register a new user.
     */
    public function register(array $data): int
    {
        return $this->insert([
            'username'     => $data['username'],
            'email'        => $data['email'],
            'password'     => SecurityHelper::hashPassword($data['password']),
            'full_name'    => $data['full_name'] ?? $data['username'],
            'verify_token' => generate_token(32),
        ]);
    }

    /**
     * Verify email.
     */
    public function verifyEmail(int $userId): void
    {
        $this->update(
            ['email_verified' => 1, 'verify_token' => null],
            '`id` = ?',
            [$userId]
        );
    }

    /**
     * Add XP and update level.
     */
    public function addXp(int $userId, int $xp): void
    {
        $this->execute(
            "UPDATE users SET xp = xp + ?, `level` = FLOOR(SQRT((xp + ?) / 100)) + 1 WHERE id = ?",
            [$xp, $xp, $userId]
        );
    }

    /**
     * Get paginated user list.
     */
    public function getPaginated(int $page = 1, int $perPage = 15, string $search = ''): array
    {
        $sql    = "SELECT u.*, r.name AS role_name FROM users u JOIN roles r ON r.id = u.role_id";
        $params = [];
        if ($search) {
            $sql    .= " WHERE u.username LIKE ? OR u.email LIKE ? OR u.full_name LIKE ?";
            $params  = ["%{$search}%", "%{$search}%", "%{$search}%"];
        }
        $sql .= " ORDER BY u.created_at DESC";
        return $this->paginate($sql, $params, $perPage, $page);
    }

    /**
     * Check if username exists.
     */
    public function usernameExists(string $username, int $excludeId = 0): bool
    {
        $sql    = "SELECT COUNT(*) FROM users WHERE username = ?";
        $params = [$username];
        if ($excludeId) {
            $sql    .= " AND id != ?";
            $params[] = $excludeId;
        }
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return (int)$stmt->fetchColumn() > 0;
    }

    /**
     * Check if email exists.
     */
    public function emailExists(string $email, int $excludeId = 0): bool
    {
        $sql    = "SELECT COUNT(*) FROM users WHERE email = ?";
        $params = [$email];
        if ($excludeId) {
            $sql    .= " AND id != ?";
            $params[] = $excludeId;
        }
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return (int)$stmt->fetchColumn() > 0;
    }

    /**
     * Get dashboard statistics for a user.
     */
    public function getDashboardStats(int $userId): array
    {
        $stats = $this->queryOne(
            "SELECT
                (SELECT COUNT(*) FROM results WHERE user_id = ? AND passed = 1)                       AS completed_quizzes,
                (SELECT COALESCE(AVG(percentage), 0) FROM results WHERE user_id = ?)                  AS avg_score,
                (SELECT COUNT(*) FROM user_badges WHERE user_id = ?)                                   AS badge_count,
                (SELECT COALESCE(SUM(xp_earned), 0) FROM results WHERE user_id = ?)                   AS total_xp_earned,
                (SELECT COUNT(*) FROM results WHERE user_id = ? AND completed_at >= DATE_SUB(NOW(), INTERVAL 30 DAY)) AS this_month_quizzes",
            [$userId, $userId, $userId, $userId, $userId]
        );

        $user  = $this->find($userId);
        $stats['xp']     = $user['xp'] ?? 0;
        $stats['level']  = $user['level'] ?? 1;
        $stats['streak'] = $user['streak'] ?? 0;

        return $stats ?? [];
    }
}
