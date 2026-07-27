<?php
/**
 * CyberShield - Admin Role Middleware
 */

class AdminMiddleware
{
    public function handle(array $params = []): void
    {
        $user = Session::get('user');

        if (!$user || (int)($user['role_id'] ?? 0) !== 1) {
            if (Request::isAjax()) {
                Response::json(['error' => 'Forbidden: admin access required.'], 403);
            }
            Response::redirect(APP_URL . '/dashboard');
        }
    }
}
