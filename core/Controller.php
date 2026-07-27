<?php
/**
 * CyberShield - Base Controller
 */

class Controller
{
    /**
     * Render a view with data.
     *
     * @param string $view  Dot-notation view path (e.g. 'dashboard.index')
     * @param array  $data  Variables to pass to the view
     * @param string $layout Layout name: 'main', 'admin', 'auth', 'none'
     */
    protected function view(string $view, array $data = [], string $layout = 'main'): void
    {
        View::render($view, $data, $layout);
    }

    /**
     * Redirect to a URL.
     */
    protected function redirect(string $url, bool $permanent = false): void
    {
        Response::redirect($url, $permanent);
    }

    /**
     * Return JSON response and exit.
     */
    protected function json(mixed $data, int $status = 200): void
    {
        Response::json($data, $status);
    }

    /**
     * Get current logged-in user ID from session.
     */
    protected function userId(): ?int
    {
        return Session::get('user_id');
    }

    /**
     * Get current user data array from session.
     */
    protected function currentUser(): ?array
    {
        return Session::get('user');
    }

    /**
     * Check if user is authenticated.
     */
    protected function isAuth(): bool
    {
        return Session::has('user_id');
    }

    /**
     * Check if user is admin.
     */
    protected function isAdmin(): bool
    {
        $user = $this->currentUser();
        return $user && isset($user['role_id']) && (int)$user['role_id'] === 1;
    }

    /**
     * Require authentication or redirect.
     */
    protected function requireAuth(): void
    {
        if (!$this->isAuth()) {
            Session::set('redirect_after_login', $_SERVER['REQUEST_URI']);
            $this->redirect(APP_URL . '/login');
        }
    }

    /**
     * Set a flash message.
     */
    protected function flash(string $type, string $message): void
    {
        Session::setFlash($type, $message);
    }

    /**
     * Abort with HTTP error.
     */
    protected function abort(int $code, string $message = ''): void
    {
        http_response_code($code);
        $viewFile = VIEW_PATH . "/errors/{$code}.php";
        if (file_exists($viewFile)) {
            require $viewFile;
        } else {
            echo "<h1>{$code}</h1><p>" . htmlspecialchars($message) . "</p>";
        }
        exit;
    }

    /**
     * Validate CSRF token.
     */
    protected function validateCsrf(): void
    {
        CsrfHelper::validate();
    }

    /**
     * Get validated POST field.
     */
    protected function post(string $key, mixed $default = null): mixed
    {
        return Request::post($key, $default);
    }

    /**
     * Get validated GET field.
     */
    protected function get(string $key, mixed $default = null): mixed
    {
        return Request::get($key, $default);
    }
}
