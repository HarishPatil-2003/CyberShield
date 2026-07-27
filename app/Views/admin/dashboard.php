<?php
/**
 * CyberShield — Admin Dashboard View
 */
$stats = $stats ?? [];
$recentUsers = $recent_users ?? [];
$recentResults = $recent_results ?? [];
?>
<link href="<?= asset('css/home.css') ?>" rel="stylesheet">
<div class="container-fluid px-4 py-5">
    <div class="d-flex align-items-center justify-content-between mb-5">
        <div>
            <div class="cs-section-badge"><i class="fas fa-lock"></i> Administration</div>
            <h1 class="cs-section-heading mb-0">System Control Center</h1>
        </div>
        <div class="d-flex gap-2">
            <a href="<?= url('admin/reports/backup') ?>" class="cs-btn-outline"><i class="fas fa-download"></i> Backup DB</a>
            <a href="<?= url('admin/settings') ?>" class="cs-btn-primary"><i class="fas fa-cogs"></i> System Settings</a>
        </div>
    </div>

    <!-- Quick Stats Grid -->
    <div class="row g-3 mb-5">
        <?php
        $adminStats = [
            ['label' => 'Total Users',     'value' => $stats['total_users'] ?? 0,    'icon' => 'fa-users',         'color' => '#6366f1', 'bg' => 'rgba(99,102,241,0.12)'],
            ['label' => 'New Users Today',  'value' => $stats['new_users_today'] ?? 0, 'icon' => 'fa-user-plus',     'color' => '#06b6d4', 'bg' => 'rgba(6,182,212,0.12)'],
            ['label' => 'Active Quizzes',   'value' => $stats['total_quizzes'] ?? 0,  'icon' => 'fa-brain',         'color' => '#10b981', 'bg' => 'rgba(16,185,129,0.12)'],
            ['label' => 'Quizzes Attempted','value' => $stats['total_results'] ?? 0,  'icon' => 'fa-clipboard-list','color' => '#f59e0b', 'bg' => 'rgba(245,158,11,0.12)'],
            ['label' => 'Average Score',   'value' => ($stats['avg_score'] ?? 0) . '%', 'icon' => 'fa-star',          'color' => '#8b5cf6', 'bg' => 'rgba(139,92,246,0.12)'],
            ['label' => 'Pass Rate',       'value' => ($stats['pass_rate'] ?? 0) . '%', 'icon' => 'fa-graduation-cap','color' => '#10b981', 'bg' => 'rgba(16,185,129,0.12)'],
        ];
        foreach ($adminStats as $ast):
        ?>
        <div class="col-6 col-md-4 col-lg-2">
            <div class="cs-stat-card">
                <div class="cs-stat-icon" style="background:<?= $ast['bg'] ?>;color:<?= $ast['color'] ?>;width:40px;height:40px;font-size:1rem;margin-bottom:10px;">
                    <i class="fas <?= $ast['icon'] ?>"></i>
                </div>
                <div class="cs-stat-value" style="font-size:1.4rem;"><?= $ast['value'] ?></div>
                <div class="cs-stat-label"><?= $ast['label'] ?></div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

    <div class="row g-4 mb-5">
        <!-- Monthly Attempts Line Chart -->
        <div class="col-lg-8">
            <div class="cs-card h-100">
                <h2 style="font-size:1rem;font-weight:700;color:var(--cs-text-100);margin-bottom:20px;">📈 Monthly Quiz Attempts & Avg Score</h2>
                <div style="height:250px;">
                    <canvas id="adminPerformanceChart" height="250" aria-label="Monthly attempts chart"></canvas>
                </div>
            </div>
        </div>

        <!-- Recent Registered Users -->
        <div class="col-lg-4">
            <div class="cs-card h-100">
                <h2 style="font-size:1rem;font-weight:700;color:var(--cs-text-100);margin-bottom:20px;">👤 Newly Registered Users</h2>
                <?php if (empty($recentUsers)): ?>
                <div style="color:var(--cs-text-500);text-align:center;padding:40px 0;">No registrations today.</div>
                <?php else: ?>
                <div class="d-flex flex-column gap-3">
                    <?php foreach ($recentUsers as $ru): ?>
                    <div class="d-flex align-items-center gap-3">
                        <img src="<?= avatar_url($ru['avatar'] ?? 'default.png') ?>" alt="avatar" class="rounded-circle" width="38" height="38" style="object-fit:cover;border:2px solid rgba(255,255,255,0.08);">
                        <div class="flex-fill">
                            <div style="font-weight:700;font-size:0.85rem;color:#fff;"><?= e($ru['username']) ?></div>
                            <div style="font-size:0.75rem;color:var(--cs-text-500);"><?= e($ru['email']) ?></div>
                        </div>
                        <div class="text-end">
                            <span class="cs-badge-pill cs-badge-primary" style="font-size:0.65rem;"><?= e($ru['role_name']) ?></span>
                            <div style="font-size:0.7rem;color:var(--cs-text-500);margin-top:2px;"><?= time_ago($ru['created_at']) ?></div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Recent System Results -->
    <div class="cs-card mb-4">
        <h2 style="font-size:1rem;font-weight:700;color:var(--cs-text-100);margin-bottom:20px;">📋 Recent Quiz Results</h2>
        <div class="table-responsive">
            <table class="cs-table">
                <thead>
                    <tr>
                        <th>User</th>
                        <th>Quiz Name</th>
                        <th class="text-center">Score</th>
                        <th class="text-center">Risk Level</th>
                        <th class="text-center">Status</th>
                        <th class="text-end">Completed At</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($recentResults as $rr): ?>
                    <tr>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <span style="font-weight:700;color:#fff;">@<?= e($rr['username']) ?></span>
                            </div>
                        </td>
                        <td><?= e($rr['quiz_title']) ?></td>
                        <td class="text-center" style="font-weight:700;color:<?= $rr['passed'] ? 'var(--cs-success)' : 'var(--cs-danger)' ?>;"><?= round($rr['percentage']) ?>%</td>
                        <td class="text-center"><span class="cs-badge-pill cs-rarity-<?= $rr['risk_level'] === 'low' ? 'uncommon' : ($rr['risk_level'] === 'medium' ? 'rare' : 'legendary') ?>"><?= ucfirst($rr['risk_level']) ?></span></td>
                        <td class="text-center"><span class="cs-badge-pill <?= $rr['passed'] ? 'cs-badge-success' : 'cs-badge-danger' ?>"><?= $rr['passed'] ? 'Passed' : 'Failed' ?></span></td>
                        <td class="text-end text-muted-sm"><?= time_ago($rr['completed_at']) ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const monthlyData = <?= json_encode($monthly_stats ?? []) ?>;
    const ctx = document.getElementById('adminPerformanceChart');
    if (ctx && monthlyData.length > 0) {
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: monthlyData.map(d => d.month),
                datasets: [{
                    label: 'Attempts',
                    data: monthlyData.map(d => d.quizzes),
                    backgroundColor: 'rgba(99,102,241,0.2)',
                    borderColor: '#6366f1',
                    borderWidth: 2,
                    yAxisID: 'y'
                }, {
                    label: 'Avg Score %',
                    data: monthlyData.map(d => d.avg_score),
                    type: 'line',
                    borderColor: '#10b981',
                    backgroundColor: 'transparent',
                    pointBackgroundColor: '#10b981',
                    borderWidth: 2,
                    tension: 0.4,
                    yAxisID: 'y1'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { labels: { color: '#94a3b8' } }
                },
                scales: {
                    x: { grid: { color: 'rgba(255,255,255,0.04)' }, ticks: { color: '#64748b' } },
                    y: { grid: { color: 'rgba(255,255,255,0.04)' }, ticks: { color: '#64748b' } },
                    y1: { position: 'right', grid: { display: false }, ticks: { color: '#64748b' }, min: 0, max: 100 }
                }
            }
        });
    }
});
</script>
