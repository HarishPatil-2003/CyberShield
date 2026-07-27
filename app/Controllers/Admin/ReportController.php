<?php
/**
 * CyberShield - Admin Report Controller
 */

require_once APP_PATH . '/Models/Result.php';
require_once APP_PATH . '/Models/ActivityLog.php';

class ReportController extends Controller
{
    public function index(array $params = []): void
    {
        $db = Database::getInstance();

        $resultModel   = new Result();
        $page          = max(1, (int)$this->get('page', 1));
        $paginated     = $resultModel->getPaginated($page, 20);

        $topScorers = $resultModel->query(
            "SELECT u.username, u.full_name, u.avatar, COUNT(r.id) AS quiz_count,
                    ROUND(AVG(r.percentage),1) AS avg_score
             FROM results r JOIN users u ON u.id = r.user_id
             GROUP BY r.user_id ORDER BY avg_score DESC LIMIT 10"
        );

        $riskDistribution = $resultModel->query(
            "SELECT risk_level, COUNT(*) AS count FROM results GROUP BY risk_level"
        );

        $activityLogs = (new ActivityLog())->getPaginated(1, 30);

        $this->view('admin.reports.index', [
            'title'            => 'Reports — CyberShield Admin',
            'paginated'        => $paginated,
            'top_scorers'      => $topScorers,
            'risk_distribution'=> $riskDistribution,
            'activity_logs'    => $activityLogs,
        ], 'admin');
    }

    public function export(array $params = []): void
    {
        $db   = Database::getInstance();
        $rows = $db->query(
            "SELECT r.id, u.username, u.email, q.title AS quiz, r.percentage, r.risk_level,
                    r.passed, r.xp_earned, r.completed_at
             FROM results r
             JOIN users u ON u.id = r.user_id
             JOIN quizzes q ON q.id = r.quiz_id
             ORDER BY r.completed_at DESC"
        )->fetchAll();

        $csv = "ID,Username,Email,Quiz,Score%,Risk Level,Passed,XP Earned,Completed At\n";
        foreach ($rows as $row) {
            $csv .= implode(',', [
                $row['id'],
                '"' . $row['username'] . '"',
                '"' . $row['email'] . '"',
                '"' . $row['quiz'] . '"',
                $row['percentage'],
                $row['risk_level'],
                $row['passed'] ? 'Yes' : 'No',
                $row['xp_earned'],
                $row['completed_at'],
            ]) . "\n";
        }

        Response::setHeader('Content-Type', 'text/csv');
        Response::setHeader('Content-Disposition', 'attachment; filename="cybershield-results-' . date('Y-m-d') . '.csv"');
        echo $csv;
        exit;
    }

    public function backup(array $params = []): void
    {
        // Trigger manual backup SQL dump download
        $db     = Database::getInstance();
        $tables = $db->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN);
        $sql    = "-- CyberShield Database Backup\n-- Date: " . date('Y-m-d H:i:s') . "\n\n";

        foreach ($tables as $table) {
            $createStmt = $db->query("SHOW CREATE TABLE `{$table}`")->fetch();
            $sql .= "DROP TABLE IF EXISTS `{$table}`;\n";
            $sql .= $createStmt['Create Table'] . ";\n\n";

            $rows = $db->query("SELECT * FROM `{$table}`")->fetchAll();
            if (!empty($rows)) {
                $cols = '`' . implode('`, `', array_keys($rows[0])) . '`';
                $sql .= "INSERT INTO `{$table}` ({$cols}) VALUES\n";
                $vals = [];
                foreach ($rows as $row) {
                    $rowVals = array_map(fn($v) => $v === null ? 'NULL' : $db->quote($v), $row);
                    $vals[]  = '(' . implode(', ', $rowVals) . ')';
                }
                $sql .= implode(",\n", $vals) . ";\n\n";
            }
        }

        Response::download($sql, 'cybershield-backup-' . date('Y-m-d') . '.sql', 'application/sql');
    }
}
