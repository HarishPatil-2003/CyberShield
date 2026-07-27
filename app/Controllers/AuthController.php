<?php
/**
 * CyberShield - Auth Controller
 */

require_once APP_PATH . '/Models/User.php';
require_once APP_PATH . '/Models/ActivityLog.php';
require_once APP_PATH . '/Models/Notification.php';
require_once APP_PATH . '/Models/Badge.php';

class AuthController extends Controller
{
    private User $userModel;

    public function __construct()
    {
        $this->userModel = new User();
    }

    // ─── Register ─────────────────────────────────────────────────────────────

    public function registerForm(array $params = []): void
    {
        if ($this->isAuth()) $this->redirect(url('dashboard'));
        $this->view('auth.register', ['title' => 'Create Account — CyberShield'], 'auth');
    }

    public function register(array $params = []): void
    {
        if ($this->isAuth()) $this->redirect(url('dashboard'));
        $this->validateCsrf();

        $username  = trim($this->post('username', ''));
        $email     = strtolower(trim($this->post('email', '')));
        $fullName  = trim($this->post('full_name', ''));
        $password  = $this->post('password', '');
        $confirm   = $this->post('confirm_password', '');
        $errors    = [];

        // Validation
        if (strlen($username) < 3 || strlen($username) > 50) {
            $errors[] = 'Username must be 3–50 characters.';
        }
        if (!preg_match('/^[a-zA-Z0-9_]+$/', $username)) {
            $errors[] = 'Username can only contain letters, numbers, and underscores.';
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Invalid email address.';
        }
        if ($password !== $confirm) {
            $errors[] = 'Passwords do not match.';
        }
        $pwErrors = SecurityHelper::validatePassword($password);
        $errors   = array_merge($errors, $pwErrors);

        if (!$errors) {
            if ($this->userModel->usernameExists($username)) {
                $errors[] = 'Username is already taken.';
            }
            if ($this->userModel->emailExists($email)) {
                $errors[] = 'Email is already registered.';
            }
        }

        if ($errors) {
            $this->flash('error', implode('<br>', $errors));
            $this->redirect(url('register'));
        }

        // Create user
        $userId = $this->userModel->register([
            'username'  => $username,
            'email'     => $email,
            'full_name' => $fullName ?: $username,
            'password'  => $password,
        ]);

        // Send verification email (if enabled)
        if (setting('email_verification', '0') === '1') {
            $user = $this->userModel->find($userId);
            MailHelper::sendVerification($email, $fullName ?: $username, $user['verify_token']);
            $this->flash('success', 'Account created! Please check your email to verify your account.');
            $this->redirect(url('login'));
        } else {
            // Auto-verify and login
            $this->userModel->verifyEmail($userId);
            $this->loginUser($userId);

            // Award first-login badge
            (new Badge())->award($userId, 2); // Badge ID 2 = First Steps

            // Create welcome notification
            (new Notification())->create(
                $userId,
                'Welcome to CyberShield! 🛡️',
                'Your account is ready. Start your cybersecurity journey by taking a quiz!',
                'system',
                'fa-shield-alt',
                url('quiz')
            );

            (new ActivityLog())->log('register', 'New user registered: ' . $username, $userId);
            $this->flash('success', 'Welcome to CyberShield! Your account is ready.');
            $this->redirect(url('dashboard'));
        }
    }

    // ─── Login ────────────────────────────────────────────────────────────────

    public function loginForm(array $params = []): void
    {
        if ($this->isAuth()) $this->redirect(url('dashboard'));
        $this->view('auth.login', ['title' => 'Sign In — CyberShield'], 'auth');
    }

    public function login(array $params = []): void
    {
        if ($this->isAuth()) $this->redirect(url('dashboard'));
        $this->validateCsrf();

        $emailOrUsername = trim($this->post('email', ''));
        $password        = $this->post('password', '');
        $remember        = $this->post('remember', '') === '1';
        $ip              = Request::ip();

        // Rate limit: 5 attempts per 15 min per IP
        $rateKey = 'login_' . md5($ip);
        if (SecurityHelper::rateLimitExceeded($rateKey, MAX_LOGIN_ATTEMPTS, LOGIN_LOCKOUT_TIME)) {
            $this->flash('error', 'Too many login attempts. Please wait 15 minutes.');
            $this->redirect(url('login'));
        }

        // Find user
        $user = filter_var($emailOrUsername, FILTER_VALIDATE_EMAIL)
            ? $this->userModel->findByEmail($emailOrUsername)
            : $this->userModel->findByUsername($emailOrUsername);

        if (!$user || !SecurityHelper::verifyPassword($password, $user['password'])) {
            (new ActivityLog())->log('login_failed', 'Failed login for: ' . $emailOrUsername, null);
            $this->flash('error', 'Invalid email or password.');
            $this->redirect(url('login'));
        }

        if (!$user['is_active']) {
            $this->flash('error', 'Your account has been disabled. Please contact support.');
            $this->redirect(url('login'));
        }

        if (setting('email_verification', '0') === '1' && !$user['email_verified']) {
            $this->flash('warning', 'Please verify your email before logging in. <a href="' . url('resend-verification') . '">Resend verification email</a>');
            Session::set('pending_verify_email', $user['email']);
            $this->redirect(url('login'));
        }

        // Successful login
        $this->loginUser($user['id'], $user);

        if ($remember) {
            $token = generate_token(32);
            $this->userModel->update(['remember_token' => $token], '`id` = ?', [$user['id']]);
            SecurityHelper::setCookie('remember_token', $token, time() + 30 * 86400);
        }

        (new ActivityLog())->log('login', 'User logged in', $user['id']);

        $redirectTo = Session::get('redirect_after_login', url('dashboard'));
        Session::delete('redirect_after_login');
        $this->redirect($redirectTo);
    }

    // ─── Logout ───────────────────────────────────────────────────────────────

    public function logout(array $params = []): void
    {
        $userId = $this->userId();
        if ($userId) {
            $this->userModel->update(['remember_token' => null], '`id` = ?', [$userId]);
            (new ActivityLog())->log('logout', 'User logged out', $userId);
        }

        // Clear remember cookie
        SecurityHelper::setCookie('remember_token', '', time() - 3600);
        Session::destroy();
        $this->redirect(url('login'));
    }

    // ─── Forgot Password ──────────────────────────────────────────────────────

    public function forgotForm(array $params = []): void
    {
        $this->view('auth.forgot', ['title' => 'Forgot Password — CyberShield'], 'auth');
    }

    public function forgot(array $params = []): void
    {
        $this->validateCsrf();
        $email = strtolower(trim($this->post('email', '')));

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->flash('error', 'Please enter a valid email address.');
            $this->redirect(url('forgot-password'));
        }

        // Always show success to prevent email enumeration
        $user = $this->userModel->findByEmail($email);
        if ($user) {
            $token   = generate_token(32);
            $expires = date('Y-m-d H:i:s', time() + 3600);
            $this->userModel->update(
                ['reset_token' => $token, 'reset_expires' => $expires],
                '`id` = ?',
                [$user['id']]
            );
            MailHelper::sendPasswordReset($user['email'], $user['full_name'] ?? $user['username'], $token);
        }

        $this->flash('success', 'If that email exists, a password reset link has been sent.');
        $this->redirect(url('forgot-password'));
    }

    // ─── Reset Password ───────────────────────────────────────────────────────

    public function resetForm(array $params = []): void
    {
        $token = $params['token'] ?? '';
        $user  = $this->userModel->findByResetToken($token);

        if (!$user) {
            $this->flash('error', 'Invalid or expired password reset link.');
            $this->redirect(url('forgot-password'));
        }

        $this->view('auth.reset', ['title' => 'Reset Password — CyberShield', 'token' => $token], 'auth');
    }

    public function reset(array $params = []): void
    {
        $this->validateCsrf();
        $token    = $this->post('token', '');
        $password = $this->post('password', '');
        $confirm  = $this->post('confirm_password', '');

        $user = $this->userModel->findByResetToken($token);
        if (!$user) {
            $this->flash('error', 'Invalid or expired reset token.');
            $this->redirect(url('forgot-password'));
        }

        if ($password !== $confirm) {
            $this->flash('error', 'Passwords do not match.');
            $this->redirect(url('reset-password/' . $token));
        }

        $pwErrors = SecurityHelper::validatePassword($password);
        if ($pwErrors) {
            $this->flash('error', implode('<br>', $pwErrors));
            $this->redirect(url('reset-password/' . $token));
        }

        $this->userModel->update(
            ['password' => SecurityHelper::hashPassword($password), 'reset_token' => null, 'reset_expires' => null],
            '`id` = ?',
            [$user['id']]
        );

        (new ActivityLog())->log('password_reset', 'Password reset completed', $user['id']);
        $this->flash('success', 'Password reset successfully! Please log in.');
        $this->redirect(url('login'));
    }

    // ─── Email Verification ───────────────────────────────────────────────────

    public function verifyEmail(array $params = []): void
    {
        $token = $params['token'] ?? '';
        $user  = $this->userModel->findByVerifyToken($token);

        if (!$user) {
            $this->flash('error', 'Invalid or expired verification link.');
            $this->redirect(url('login'));
        }

        $this->userModel->verifyEmail($user['id']);
        $this->flash('success', 'Email verified! You can now log in.');
        $this->redirect(url('login'));
    }

    public function resendVerification(array $params = []): void
    {
        $email = Session::get('pending_verify_email', '');
        if ($email) {
            $user = $this->userModel->findByEmail($email);
            if ($user && !$user['email_verified']) {
                MailHelper::sendVerification($user['email'], $user['full_name'] ?? $user['username'], $user['verify_token']);
            }
        }
        $this->flash('success', 'Verification email resent.');
        $this->redirect(url('login'));
    }

    // ─── Private Helpers ─────────────────────────────────────────────────────

    private function loginUser(int $userId, ?array $user = null): void
    {
        if (!$user) {
            $user = $this->userModel->findWithRole($userId);
        }
        Session::regenerate();
        Session::set('user_id', $userId);
        Session::set('user', $user);
        // Invalidate settings cache
        Session::delete('_settings');
    }
}
