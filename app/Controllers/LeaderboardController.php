<?php
/**
 * CyberShield - Leaderboard Controller
 */

require_once APP_PATH . '/Models/Leaderboard.php';

class LeaderboardController extends Controller
{
    public function index(array $params = []): void
    {
        $period  = $this->get('period', 'overall');
        $lbModel = new Leaderboard();

        $overall = $lbModel->getOverall(50);
        $weekly  = $lbModel->getWeekly(20);
        $monthly = $lbModel->getMonthly(20);
        $myRank  = $lbModel->getUserRank($this->userId());

        $this->view('leaderboard.index', [
            'title'   => 'Leaderboard — CyberShield',
            'overall' => $overall,
            'weekly'  => $weekly,
            'monthly' => $monthly,
            'my_rank' => $myRank,
            'period'  => $period,
        ]);
    }
}
