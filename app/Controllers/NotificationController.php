<?php
/**
 * CyberShield - Notification Controller
 */

require_once APP_PATH . '/Models/Notification.php';

class NotificationController extends Controller
{
    public function index(array $params = []): void
    {
        $userId       = $this->userId();
        $notifModel   = new Notification();
        $notifications = $notifModel->getForUser($userId, 50);
        $notifModel->markAllRead($userId);

        $this->view('notifications.index', [
            'title'         => 'Notifications — CyberShield',
            'notifications' => $notifications,
        ]);
    }

    public function markRead(array $params = []): void
    {
        $this->validateCsrf();
        $notifId = (int)$this->post('notification_id', 0);
        (new Notification())->markRead($notifId, $this->userId());
        $this->json(['success' => true]);
    }

    public function markAllRead(array $params = []): void
    {
        $this->validateCsrf();
        (new Notification())->markAllRead($this->userId());
        $this->json(['success' => true]);
    }
}
