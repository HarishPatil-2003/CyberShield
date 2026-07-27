<?php
/**
 * CyberShield - Authentication Middleware
 */

class AuthMiddleware
{
    public function handle(array $params = []): void
    {
        // Check remember-me cookie
        if (!Session::has('user_id') && isset($_COOKIE['remember_token'])) {
            $this->restoreFromRememberMe($_COOKIE['remember_token']);
        }

        if (!Session::has('user_id')) {
            Session::set('redirect_after_login', $_SERVER['REQUEST_URI']);
            Response::redirect(APP_URL . '/login');
        }

        // Update streak
        $this->updateStreak();
    }

    private function restoreFromRememberMe(string $token): void
    {
        require_once APP_PATH . '/Models/User.php';
        $userModel = new User();
        $user      = $userModel->findByRememberToken($token);

        if ($user && $user['is_active']) {
            Session::regenerate();
            Session::set('user_id', $user['id']);
            Session::set('user', $user);
        }
    }

    private function updateStreak(): void
    {
        $userId = Session::get('user_id');
        $user   = Session::get('user');

        if (!$userId || !$user) return;

        $today    = date('Y-m-d');
        $lastDate = $user['last_activity'] ?? null;

        if ($lastDate === $today) return; // Already updated today

        require_once APP_PATH . '/Models/User.php';
        $userModel = new User();

        $yesterday = date('Y-m-d', strtotime('-1 day'));
        $streak    = ($lastDate === $yesterday) ? ($user['streak'] + 1) : 1;

        $userModel->update(
            ['streak' => $streak, 'last_activity' => $today],
            '`id` = ?',
            [$userId]
        );

        $user['streak']        = $streak;
        $user['last_activity'] = $today;
        Session::set('user', $user);
    }
}
