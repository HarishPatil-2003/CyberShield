<?php
/**
 * CyberShield — Admin Reports & Audit View
 */
$results = $paginated['data'] ?? [];
$pagination = $paginated['pagination'] ?? [];
$topScorers = $top_scorers ?? [];
$riskDistribution = $risk_distribution ?? [];
$activityLogs = $activity_logs['data'] ?? [];
?>
<link href="<?= asset('css/home.css') ?>" rel="stylesheet">

<div class="container-fluid px-4 py-5">
    <div class="d-flex align-items-center justify-content-between mb-5 flex-wrap gap-3">
        <div>
            <div class="cs-section-badge"><i class="fas fa-file-invoice"></i> Reports & Logs</div>
            <h1 class="cs-section-heading mb-0">System Audit Center</h1>
        </div>
        <div class="d-flex gap-2">
            <a href="<?= url('admin/reports/export') ?>" class="cs-btn-primary"><i class="fas fa-file-export"></i> Export CSV</a>
            <a href="<?= url('admin/reports/backup') ?>" class="cs-btn-outline"><i class="fas fa-download"></i> Backup SQL</a>
            <a href="<?= url('admin') ?>" class="cs-btn-outline"><i class="fas fa-arrow-left"></i> Dashboard</a>
        </div>
    </div>

    <!-- Charts & Breakdown Row -->
    <div class="row g-4 mb-5">
        <!-- Risk Posture Breakdown -->
        <div class="col-md-4">
            <div class="cs-card h-100">
                <h2 style="font-size:1rem;font-weight:700;color:var(--cs-text-100);margin-bottom:16px;">🚨 Risk Distribution</h2>
                <div style="height:150px;display:flex;align-items:center;justify-content:center;">
                    <canvas id="riskDistributionChart" height="150" aria-label="Risk distribution chart"></canvas>
                </div>
            </div>
        </div>

        <!-- Top Performers List -->
        <div class="col-md-8">
            <div class="cs-card h-100">
                <h2 style="font-size:1rem;font-weight:700;color:var(--cs-text-100);margin-bottom:16px;">🏆 Top Security Performers</h2>
                <div class="table-responsive">
                    <table class="cs-table">
                        <thead>
                            <tr>
                                <th>Analyst</th>
                                <th class="text-center">Quizzes Taken</th>
                                <th class="text-end">Average Score</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($topScorers as $ts): ?>
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <img src="<?= avatar_url($ts['avatar'] ?? 'default.png') ?>" alt="avatar" class="rounded-circle" width="28" height="28" style="object-fit:cover;">
                                        <span style="font-weight:700;color:#fff;"><?= e($ts['full_name'] ?: $ts['username']) ?></span>
                                    </div>
                                </td>
                                <td class="text-center" style="font-variant-numeric:tabular-nums;"><?= $ts['quiz_count'] ?></td>
                                <td class="text-end" style="color:var(--cs-success);font-weight:800;font-variant-numeric:tabular-nums;"><?= round($ts['avg_score'], 1) ?>%</td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabs for Results and Logs -->
    <div class="cs-card p-0 overflow-hidden mb-4">
        <ul class="nav nav-tabs border-0" id="auditTabs" role="tablist" style="background:rgba(255,255,255,0.03);padding:10px 20px 0;">
            <li class="nav-item" role="presentation">
                <button class="nav-link active border-0 text-white px-4 py-3" id="results-tab" data-bs-toggle="tab" data-bs-target="#results-pane" type="button" role="tab" aria-controls="results-pane" aria-selected="true" style="background:none;">
                    📋 Quiz Results Log
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link border-0 text-white px-4 py-3" id="logs-tab" data-bs-toggle="tab" data-bs-target="#logs-pane" type="button" role="tab" aria-controls="logs-pane" aria-selected="false" style="background:none;">
                    🛡️ System Security Audit Logs
                </button>
            </li>
        </ul>

        <div class="tab-content" id="auditTabsContent">
            <!-- Results Pane -->
            <div class="tab-pane fade show active" id="results-pane" role="tabpanel" aria-labelledby="results-tab">
                <div class="table-responsive">
                    <table class="cs-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>User</th>
                                <th>Quiz</th>
                                <th class="text-center">Score</th>
                                <th class="text-center">Risk Level</th>
                                <th class="text-center">Status</th>
                                <th class="text-end">Completed At</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($results as $res): ?>
                            <tr>
                                <td style="font-family:var(--font-mono);font-size:0.75rem;"><?= $res['id'] ?></td>
                                <td><strong style="color:#fff;">@<?= e($res['username']) ?></strong></td>
                                <td><?= e($res['quiz_title']) ?></td>
                                <td class="text-center" style="font-weight:700;color:<?= $res['passed'] ? 'var(--cs-success)' : 'var(--cs-danger)' ?>;"><?= round($res['percentage']) ?>%</td>
                                <td class="text-center"><span class="cs-badge-pill cs-rarity-<?= $res['risk_level'] === 'low' ? 'uncommon' : ($res['risk_level'] === 'medium' ? 'rare' : 'legendary') ?>"><?= ucfirst($res['risk_level']) ?></span></td>
                                <td class="text-center"><span class="cs-badge-pill <?= $res['passed'] ? 'cs-badge-success' : 'cs-badge-danger' ?>"><?= $res['passed'] ? 'Passed' : 'Failed' ?></span></td>
                                <td class="text-end text-muted-sm"><?= date('Y-m-d H:i', strtotime($res['completed_at'])) ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <?php if ($pagination['total_pages'] > 1): ?>
                <div class="p-3 border-top" style="border-color:rgba(255,255,255,0.06)!important;">
                    <nav class="cs-pagination" aria-label="Pagination">
                        <?php if ($pagination['current_page'] > 1): ?>
                        <a href="?page=<?= $pagination['current_page'] - 1 ?>" class="cs-page-btn"><i class="fas fa-chevron-left"></i></a>
                        <?php endif; ?>
                        <?php for ($p = 1; $p <= $pagination['total_pages']; $p++): ?>
                        <a href="?page=<?= $p ?>" class="cs-page-btn <?= $p === $pagination['current_page'] ? 'active' : '' ?>"><?= $p ?></a>
                        <?php endfor; ?>
                        <?php if ($pagination['current_page'] < $pagination['total_pages']): ?>
                        <a href="?page=<?= $pagination['current_page'] + 1 ?>" class="cs-page-btn"><i class="fas fa-chevron-right"></i></a>
                        <?php endif; ?>
                    </nav>
                </div>
                <?php endif; ?>
            </div>

            <!-- Security Audit Logs Pane -->
            <div class="tab-pane fade" id="logs-pane" role="tabpanel" aria-labelledby="logs-tab">
                <div class="table-responsive">
                    <table class="cs-table">
                        <thead>
                            <tr>
                                <th>Timestamp</th>
                                <th>User ID</th>
                                <th>Action Tag</th>
                                <th>Description Details</th>
                                <th class="text-end">IP Address</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($activityLogs as $log): ?>
                            <tr>
                                <td class="text-muted-sm" style="font-variant-numeric:tabular-nums;"><?= date('Y-m-d H:i:s', strtotime($log['created_at'])) ?></td>
                                <td style="font-family:var(--font-mono);font-size:0.75rem;"><?= $log['user_id'] ? '#' . $log['user_id'] : 'SYSTEM' ?></td>
                                <td><span class="cs-badge-pill cs-badge-primary"><?= e($log['action']) ?></span></td>
                                <td style="color:var(--cs-text-200);"><?= e($log['description']) ?></td>
                                <td class="text-end text-muted-sm" style="font-family:var(--font-mono);"><?= e($log['ip_address'] ?? '127.0.0.1') ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const riskData = <?= json_encode($riskDistribution) ?>;
    const ctx = document.getElementById('riskDistributionChart');
    if (ctx && riskData.length > 0) {
        new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: riskData.map(d => d.risk_level),
                datasets: [{
                    data: riskData.map(d => d.count),
                    backgroundColor: ['#10b981', '#f59e0b', '#ef4444', '#dc2626'],
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { labels: { color: '#94a3b8' } }
                }
            }
        });
    }
});
</script>
