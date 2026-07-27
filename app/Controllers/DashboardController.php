<?php
/**
 * CyberShield - Dashboard Controller
 */

require_once APP_PATH . '/Models/User.php';
require_once APP_PATH . '/Models/Result.php';
require_once APP_PATH . '/Models/Badge.php';
require_once APP_PATH . '/Models/LearningTip.php';
require_once APP_PATH . '/Models/Notification.php';
require_once APP_PATH . '/Models/Leaderboard.php';
require_once APP_PATH . '/Models/ActivityLog.php';
require_once APP_PATH . '/Models/Certificate.php';

class DashboardController extends Controller
{
    public function index(array $params = []): void
    {
        $userId        = $this->userId();
        $userModel     = new User();
        $resultModel   = new Result();
        $badgeModel    = new Badge();
        $tipModel      = new LearningTip();
        $notifModel    = new Notification();
        $lbModel       = new Leaderboard();
        $certModel     = new Certificate();

        $stats         = $userModel->getDashboardStats($userId);
        $recentResults = $resultModel->getUserHistory($userId, 5);
        $monthlyData   = $resultModel->getMonthlyPerformance($userId, 6);
        $categoryData  = $resultModel->getCategoryBreakdown($userId);
        $userBadges    = $badgeModel->getUserBadges($userId);
        $weakCats      = $resultModel->getWeakCategories($userId, 3);
        $weakCatIds    = array_column($weakCats, 'id');
        $recommendations = $tipModel->getRecommended($weakCatIds, 4);
        $notifications = $notifModel->getForUser($userId, 5);
        $rankInfo      = $lbModel->getUserRank($userId);
        $certificates  = $certModel->getUserCertificates($userId);
        $activity      = (new ActivityLog())->getForUser($userId, 8);

        // Current risk level from most recent result
        $latestResult  = $recentResults[0] ?? null;
        $riskLevel     = $latestResult['risk_level'] ?? 'medium';

        $this->view('dashboard.index', [
            'title'           => 'Dashboard — CyberShield',
            'stats'           => $stats,
            'recent_results'  => $recentResults,
            'monthly_data'    => $monthlyData,
            'category_data'   => $categoryData,
            'badges'          => $userBadges,
            'weak_categories' => $weakCats,
            'recommendations' => $recommendations,
            'notifications'   => $notifications,
            'rank_info'       => $rankInfo,
            'certificates'    => $certificates,
            'activity'        => $activity,
            'risk_level'      => $riskLevel,
            'user'            => $this->currentUser(),
        ]);
    }

    public function activity(array $params = []): void
    {
        $userId   = $this->userId();
        $activity = (new ActivityLog())->getForUser($userId, 30);
        $this->json(['data' => $activity]);
    }
}
