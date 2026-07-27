<?php
/**
 * CyberShield - Admin Dashboard Controller
 */

require_once APP_PATH . '/Models/User.php';
require_once APP_PATH . '/Models/Quiz.php';
require_once APP_PATH . '/Models/Result.php';
require_once APP_PATH . '/Models/LearningTip.php';

class AdminDashboardController extends Controller
{
    public function index(array $params = []): void
    {
        $db = Database::getInstance();

        $stats = [
            'total_users'   => (int)$db->query("SELECT COUNT(*) FROM users WHERE role_id = 2")->fetchColumn(),
            'total_quizzes' => (int)$db->query("SELECT COUNT(*) FROM quizzes")->fetchColumn(),
            'total_results' => (int)$db->query("SELECT COUNT(*) FROM results")->fetchColumn(),
            'total_tips'    => (int)$db->query("SELECT COUNT(*) FROM learning_tips")->fetchColumn(),
            'new_users_today'=> (int)$db->query("SELECT COUNT(*) FROM users WHERE DATE(created_at) = CURDATE()")->fetchColumn(),
            'quizzes_today' => (int)$db->query("SELECT COUNT(*) FROM results WHERE DATE(completed_at) = CURDATE()")->fetchColumn(),
            'avg_score'     => round((float)$db->query("SELECT AVG(percentage) FROM results")->fetchColumn(), 1),
            'pass_rate'     => round((float)$db->query("SELECT AVG(passed)*100 FROM results")->fetchColumn(), 1),
        ];

        $recentUsers   = (new User())->query(
            "SELECT u.*, r.name AS role_name FROM users u JOIN roles r ON r.id = u.role_id ORDER BY u.created_at DESC LIMIT 5"
        );
        $recentResults = (new Result())->query(
            "SELECT r.*, u.username, q.title AS quiz_title FROM results r
             JOIN users u ON u.id = r.user_id JOIN quizzes q ON q.id = r.quiz_id
             ORDER BY r.completed_at DESC LIMIT 8"
        );

        // Monthly stats for chart
        $monthlyStats = (new Result())->query(
            "SELECT DATE_FORMAT(completed_at,'%b') AS month,
                    COUNT(*) AS quizzes,
                    ROUND(AVG(percentage),1) AS avg_score
             FROM results
             WHERE completed_at >= DATE_SUB(NOW(), INTERVAL 6 MONTH)
             GROUP BY DATE_FORMAT(completed_at,'%Y-%m')
             ORDER BY DATE_FORMAT(completed_at,'%Y-%m') ASC"
        );

        $this->view('admin.dashboard', [
            'title'          => 'Admin Dashboard — CyberShield',
            'stats'          => $stats,
            'recent_users'   => $recentUsers,
            'recent_results' => $recentResults,
            'monthly_stats'  => $monthlyStats,
        ], 'admin');
    }

    public function settings(array $params = []): void
    {
        $db       = Database::getInstance();
        $settings = $db->query("SELECT * FROM settings ORDER BY setting_group, id")->fetchAll();

        $this->view('admin.settings', [
            'title'    => 'Platform Settings — CyberShield',
            'settings' => $settings,
        ], 'admin');
    }

    public function saveSettings(array $params = []): void
    {
        $this->validateCsrf();
        $db = Database::getInstance();

        foreach ($_POST as $key => $value) {
            if ($key === CSRF_TOKEN_NAME || $key === '_method') continue;
            $stmt = $db->prepare(
                "UPDATE settings SET setting_value = ? WHERE setting_key = ?"
            );
            $stmt->execute([trim($value), $key]);
        }

        // Invalidate settings cache for all users
        Session::delete('_settings');
        $this->flash('success', 'Settings saved successfully!');
        $this->redirect(url('admin/settings'));
    }
}
