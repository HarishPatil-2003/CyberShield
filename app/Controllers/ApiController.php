<?php
/**
 * CyberShield - REST API Controller
 * Returns JSON responses for all API endpoints.
 * Compatible with future Android/mobile app integration.
 */

require_once APP_PATH . '/Models/User.php';
require_once APP_PATH . '/Models/Quiz.php';
require_once APP_PATH . '/Models/Question.php';
require_once APP_PATH . '/Models/Result.php';
require_once APP_PATH . '/Models/LearningTip.php';
require_once APP_PATH . '/Models/Leaderboard.php';
require_once APP_PATH . '/Models/Notification.php';

class ApiController extends Controller
{
    public function __construct()
    {
        // Set JSON content type for all API responses
        header('Content-Type: application/json; charset=utf-8');
        header('Access-Control-Allow-Origin: *');
        header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
        header('Access-Control-Allow-Headers: Content-Type, X-CSRF-Token, Authorization');
    }

    public function login(array $params = []): void
    {
        $email    = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        $userModel = new User();
        $user      = filter_var($email, FILTER_VALIDATE_EMAIL)
            ? $userModel->findByEmail($email)
            : $userModel->findByUsername($email);

        if (!$user || !SecurityHelper::verifyPassword($password, $user['password']) || !$user['is_active']) {
            $this->json(['success' => false, 'message' => 'Invalid credentials.'], 401);
        }

        // Generate API token (stored in remember_token for now)
        $token = generate_token(32);
        $userModel->update(['remember_token' => $token], '`id` = ?', [$user['id']]);

        $this->json([
            'success' => true,
            'token'   => $token,
            'user'    => [
                'id'       => $user['id'],
                'username' => $user['username'],
                'email'    => $user['email'],
                'full_name'=> $user['full_name'],
                'avatar'   => avatar_url($user['avatar']),
                'xp'       => $user['xp'],
                'level'    => $user['level'],
                'role'     => $user['role_name'] ?? 'user',
            ],
        ]);
    }

    public function register(array $params = []): void
    {
        $username = trim($_POST['username'] ?? '');
        $email    = strtolower(trim($_POST['email'] ?? ''));
        $password = $_POST['password'] ?? '';
        $fullName = trim($_POST['full_name'] ?? '');

        $errors = [];
        if (strlen($username) < 3) $errors[] = 'Username must be at least 3 characters.';
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Invalid email.';
        $pwErrors = SecurityHelper::validatePassword($password);
        $errors   = array_merge($errors, $pwErrors);

        $userModel = new User();
        if ($userModel->usernameExists($username)) $errors[] = 'Username already taken.';
        if ($userModel->emailExists($email)) $errors[] = 'Email already registered.';

        if ($errors) {
            $this->json(['success' => false, 'errors' => $errors], 422);
        }

        $userId = $userModel->register(['username' => $username, 'email' => $email, 'password' => $password, 'full_name' => $fullName]);
        $userModel->verifyEmail($userId);

        $this->json(['success' => true, 'message' => 'Account created successfully.', 'user_id' => $userId]);
    }

    public function quizList(array $params = []): void
    {
        $quizzes = (new Quiz())->getActiveWithCategory();
        $this->json(['success' => true, 'data' => $quizzes]);
    }

    public function quizQuestions(array $params = []): void
    {
        $quizId    = (int)($params['id'] ?? 0);
        $questions = (new Question())->getForQuiz($quizId, false);
        $this->json(['success' => true, 'data' => $questions]);
    }

    public function results(array $params = []): void
    {
        $userId  = $this->userId();
        $results = (new Result())->getUserHistory($userId, 20);
        $this->json(['success' => true, 'data' => $results]);
    }

    public function leaderboard(array $params = []): void
    {
        $period = $_GET['period'] ?? 'overall';
        $lbModel = new Leaderboard();
        $data = match ($period) {
            'weekly'  => $lbModel->getWeekly(20),
            'monthly' => $lbModel->getMonthly(20),
            default   => $lbModel->getOverall(50),
        };
        $this->json(['success' => true, 'data' => $data]);
    }

    public function tips(array $params = []): void
    {
        $page   = max(1, (int)($_GET['page'] ?? 1));
        $result = (new LearningTip())->getPaginated($page, 10, $_GET['search'] ?? '');
        $this->json(['success' => true, 'data' => $result]);
    }

    public function dashboard(array $params = []): void
    {
        $userId = $this->userId();
        $stats  = (new User())->getDashboardStats($userId);
        $this->json(['success' => true, 'data' => $stats]);
    }

    public function notifications(array $params = []): void
    {
        $userId = $this->userId();
        $notifs = (new Notification())->getForUser($userId, 20);
        $unread = (new Notification())->getUnreadCount($userId);
        $this->json(['success' => true, 'data' => $notifs, 'unread' => $unread]);
    }
}
