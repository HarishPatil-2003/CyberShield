<?php
/**
 * CyberShield - Activity Log Model
 */

class ActivityLog extends Model
{
    protected string $table = 'activity_logs';

    /**
     * Log an activity.
     */
    public function log(string $action, string $description = '', ?int $userId = null): void
    {
        $this->insert([
            'user_id'     => $userId ?? Session::get('user_id'),
            'action'      => $action,
            'description' => $description,
            'ip_address'  => Request::ip(),
            'user_agent'  => mb_substr(Request::userAgent(), 0, 500),
        ]);
    }

    /**
     * Get recent activity for a user.
     */
    public function getForUser(int $userId, int $limit = 20): array
    {
        return $this->query(
            "SELECT * FROM activity_logs WHERE user_id = ? ORDER BY created_at DESC LIMIT ?",
            [$userId, $limit]
        );
    }

    /**
     * Get all logs paginated (admin).
     */
    public function getPaginated(int $page = 1, int $perPage = 50): array
    {
        $sql = "SELECT l.*, u.username FROM activity_logs l
                LEFT JOIN users u ON u.id = l.user_id
                ORDER BY l.created_at DESC";
        return $this->paginate($sql, [], $perPage, $page);
    }
}
