<?php
/**
 * CyberShield - Notification Model
 */

class Notification extends Model
{
    protected string $table = 'notifications';

    /**
     * Get unread notification count for user.
     */
    public function getUnreadCount(int $userId): int
    {
        return $this->count('user_id = ? AND is_read = 0', [$userId]);
    }

    /**
     * Get paginated notifications for user.
     */
    public function getForUser(int $userId, int $limit = 20): array
    {
        return $this->query(
            "SELECT * FROM notifications WHERE user_id = ? ORDER BY created_at DESC LIMIT ?",
            [$userId, $limit]
        );
    }

    /**
     * Mark all as read for user.
     */
    public function markAllRead(int $userId): void
    {
        $this->execute("UPDATE notifications SET is_read = 1 WHERE user_id = ?", [$userId]);
    }

    /**
     * Mark specific notification as read.
     */
    public function markRead(int $notifId, int $userId): void
    {
        $this->execute(
            "UPDATE notifications SET is_read = 1 WHERE id = ? AND user_id = ?",
            [$notifId, $userId]
        );
    }

    /**
     * Create a notification.
     */
    public function create(int $userId, string $title, string $message, string $type = 'system', string $icon = 'fa-bell', string $actionUrl = ''): int
    {
        return $this->insert([
            'user_id'    => $userId,
            'title'      => $title,
            'message'    => $message,
            'type'       => $type,
            'icon'       => $icon,
            'action_url' => $actionUrl,
        ]);
    }
}
