<?php
/**
 * CyberShield — User Dashboard View
 */
$user = $user ?? current_user();
?>
<link href="<?= asset('css/home.css') ?>" rel="stylesheet">

<div class="container-fluid px-4 py-5">

    <!-- ─── Header ──────────────────────────────────────────────── -->
    <div class="row align-items-center mb-5 g-3">
        <div class="col-auto">
            <div class="position-relative" style="width:64px;height:64px;">
                <img src="<?= avatar_url($user['avatar'] ?? 'default.png') ?>" alt="avatar"
                     class="rounded-circle" width="64" height="64"
                     style="border:3px solid rgba(99,102,241,0.5);object-fit:cover;">
                <div style="position:absolute;bottom:-4px;right:-4px;background:var(--cs-success);border-radius:50%;width:16px;height:16px;border:2px solid var(--cs-bg-900);"></div>
            </div>
        </div>
        <div class="col">
            <div class="cs-section-badge mb-1"><i class="fas fa-wave-square"></i> Live Dashboard</div>
            <h1 style="font-size:1.8rem;font-weight:800;color:var(--cs-text-100);margin:0;">
                Welcome back, <span class="text-gradient"><?= e($user['full_name'] ?: $user['username']) ?>!</span>
            </h1>
            <p style="color:var(--cs-text-500);margin:4px 0 0;font-size:0.9rem;">
                Level <?= $user['level'] ?? 1 ?> Security Analyst · 🔥 <?= $user['streak'] ?? 0 ?> day streak
            </p>
        </div>
        <div class="col-auto d-flex gap-2">
            <a href="<?= url('quiz') ?>" class="cs-btn-primary">
                <i class="fas fa-brain"></i> Take Quiz
            </a>
            <a href="<?= url('learn') ?>" class="cs-btn-outline">
                <i class="fas fa-book-open"></i> Learn
            </a>
        </div>
    </div>

    <!-- ─── XP Level Bar ─────────────────────────────────────────── -->
    <?php
    $xp        = (int)($stats['xp'] ?? 0);
    $level     = (int)($stats['level'] ?? 1);
    $xpToNext  = $level * $level * 100;
    $xpCurrent = $xp - ($level - 1) * ($level - 1) * 100;
    $xpPct     = $xpToNext > 0 ? min(100, round($xpCurrent / $xpToNext * 100)) : 100;
    ?>
    <div class="cs-card mb-4 p-4" style="background:linear-gradient(135deg,rgba(99,102,241,0.1) 0%,rgba(139,92,246,0.05) 100%);">
        <div class="d-flex align-items-center gap-3 mb-2">
            <div class="cs-level-badge">LVL <?= $level ?></div>
            <div style="flex:1;">
                <div class="cs-progress"><div class="cs-progress-bar" style="width:<?= $xpPct ?>%;"></div></div>
            </div>
            <div style="font-size:0.8rem;color:var(--cs-text-500);white-space:nowrap;">⚡ <?= number_format($xp) ?> XP total</div>
        </div>
        <div style="font-size:0.75rem;color:var(--cs-text-500);"><?= $xpPct ?>% to Level <?= $level + 1 ?> — <?= number_format($xpToNext - $xpCurrent) ?> XP needed</div>
    </div>

    <!-- ─── Stats Row ────────────────────────────────────────────── -->
    <div class="row g-3 mb-5">
        <?php
        $statCards = [
            ['label'=>'Quizzes Completed', 'value'=>$stats['completed_quizzes']??0, 'icon'=>'fa-brain', 'color'=>'var(--cs-primary)', 'bg'=>'rgba(99,102,241,0.12)'],
            ['label'=>'Average Score',     'value'=>round($stats['avg_score']??0,1).'%', 'icon'=>'fa-chart-line', 'color'=>'var(--cs-success)', 'bg'=>'rgba(16,185,129,0.12)'],
            ['label'=>'Badges Earned',     'value'=>$stats['badge_count']??0, 'icon'=>'fa-medal', 'color'=>'var(--cs-warning)', 'bg'=>'rgba(245,158,11,0.12)'],
            ['label'=>'Rank #',            'value'=>$rank_info['rank_overall']??'—', 'icon'=>'fa-trophy', 'color'=>'#a78bfa', 'bg'=>'rgba(167,139,250,0.12)'],
            ['label'=>'XP This Month',     'value'=>number_format($rank_info['monthly_xp']??0), 'icon'=>'fa-bolt', 'color'=>var(--cs-accent), 'bg'=>'rgba(6,182,212,0.12)'],
        ];
        foreach ($statCards as $sc):
        ?>
        <div class="col-6 col-md-4 col-lg-2" data-aos="fade-up">
            <div class="cs-stat-card">
                <div class="cs-stat-icon" style="background:<?= $sc['bg'] ?>;color:<?= $sc['color'] ?>;width:40px;height:40px;font-size:1rem;margin-bottom:10px;">
                    <i class="fas <?= $sc['icon'] ?>"></i>
                </div>
                <div class="cs-stat-value" style="font-size:1.4rem;"><?= $sc['value'] ?></div>
                <div class="cs-stat-label"><?= $sc['label'] ?></div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

    <!-- ─── Charts + Activity Row ────────────────────────────────── -->
    <div class="row g-4 mb-5">
        <!-- Monthly Performance Chart -->
        <div class="col-lg-8">
            <div class="cs-card h-100">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2 style="font-size:1rem;font-weight:700;color:var(--cs-text-100);margin:0;">📊 Performance Over Time</h2>
                    <span class="cs-badge-pill cs-badge-primary">Last 6 Months</span>
                </div>
                <canvas id="performanceChart" height="200" aria-label="Monthly performance chart"></canvas>
            </div>
        </div>

        <!-- Category Breakdown Doughnut -->
        <div class="col-lg-4">
            <div class="cs-card h-100">
                <div class="mb-4">
                    <h2 style="font-size:1rem;font-weight:700;color:var(--cs-text-100);margin:0;">🎯 Category Breakdown</h2>
                </div>
                <?php if (empty($category_data)): ?>
                <div style="text-align:center;padding:40px 0;color:var(--cs-text-500);">
                    <i class="fas fa-chart-pie" style="font-size:2rem;margin-bottom:12px;display:block;"></i>
                    Complete quizzes to see breakdown
                </div>
                <?php else: ?>
                <canvas id="categoryChart" height="180" aria-label="Category breakdown chart"></canvas>
                <div class="mt-3 d-flex flex-column gap-2">
                    <?php foreach (array_slice($category_data, 0, 4) as $cd): ?>
                    <div class="d-flex align-items-center gap-2" style="font-size:0.78rem;">
                        <div style="width:10px;height:10px;border-radius:2px;background:<?= e($cd['color'] ?? '#6366f1') ?>;flex-shrink:0;"></div>
                        <span style="flex:1;color:var(--cs-text-400);"><?= e($cd['category_name']) ?></span>
                        <span style="color:var(--cs-text-200);font-weight:600;"><?= $cd['avg_score'] ?>%</span>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- ─── Recent Results + Recommendations ─────────────────────── -->
    <div class="row g-4 mb-5">
        <!-- Recent Results -->
        <div class="col-lg-7">
            <div class="cs-card">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2 style="font-size:1rem;font-weight:700;color:var(--cs-text-100);margin:0;">📋 Recent Quiz Results</h2>
                    <a href="<?= url('results') ?>" class="text-sm" style="color:var(--cs-primary-l);text-decoration:none;">View All</a>
                </div>
                <?php if (empty($recent_results)): ?>
                <div style="text-align:center;padding:40px;color:var(--cs-text-500);">
                    <i class="fas fa-brain" style="font-size:2.5rem;margin-bottom:16px;display:block;color:rgba(99,102,241,0.3);"></i>
                    <div style="font-size:0.9rem;">You haven't taken any quizzes yet.</div>
                    <a href="<?= url('quiz') ?>" class="cs-btn-primary mt-3" style="font-size:0.85rem;padding:10px 22px;">
                        <i class="fas fa-play"></i> Start First Quiz
                    </a>
                </div>
                <?php else: ?>
                <div class="d-flex flex-column gap-2">
                    <?php foreach ($recent_results as $r): ?>
                    <a href="<?= url('result/' . $r['id']) ?>" class="d-flex align-items-center gap-3 p-3 rounded" style="background:rgba(255,255,255,0.03);border:1px solid rgba(255,255,255,0.05);text-decoration:none;transition:0.2s;" onmouseover="this.style.background='rgba(99,102,241,0.08)'" onmouseout="this.style.background='rgba(255,255,255,0.03)'">
                        <!-- Score Circle mini -->
                        <div style="width:44px;height:44px;border-radius:50%;background:conic-gradient(<?= $r['percentage'] >= 60 ? '#10b981' : '#ef4444' ?> <?= $r['percentage'] * 3.6 ?>deg, rgba(255,255,255,0.05) 0deg);display:grid;place-items:center;flex-shrink:0;position:relative;">
                            <div style="position:absolute;inset:6px;background:var(--cs-bg-800);border-radius:50%;"></div>
                            <span style="position:relative;font-size:0.65rem;font-weight:800;color:var(--cs-text-100);"><?= round($r['percentage']) ?>%</span>
                        </div>
                        <div style="flex:1;min-width:0;">
                            <div style="font-weight:600;font-size:0.85rem;color:var(--cs-text-200);white-space:nowrap;overflow:hidden;text-overflow:ellipsis;"><?= e($r['quiz_title']) ?></div>
                            <div style="font-size:0.75rem;color:var(--cs-text-500);"><?= e($r['category_name']) ?> · <?= time_ago($r['completed_at']) ?></div>
                        </div>
                        <div style="text-align:right;flex-shrink:0;">
                            <span class="cs-badge-pill <?= $r['passed'] ? 'cs-badge-success' : 'cs-badge-danger' ?>"><?= $r['passed'] ? 'Passed' : 'Failed' ?></span>
                            <div style="font-size:0.72rem;color:var(--cs-text-500);margin-top:3px;">⚡ +<?= $r['xp_earned'] ?></div>
                        </div>
                    </a>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Right Column: Recommendations + Badges -->
        <div class="col-lg-5 d-flex flex-column gap-4">
            <!-- Recommendations -->
            <?php if (!empty($recommendations)): ?>
            <div class="cs-card">
                <h2 style="font-size:1rem;font-weight:700;color:var(--cs-text-100);margin-bottom:16px;">🤖 AI Recommendations</h2>
                <div class="d-flex flex-column gap-2">
                    <?php foreach (array_slice($recommendations, 0, 3) as $rec): ?>
                    <a href="<?= url('learn/' . $rec['id']) ?>" class="d-flex gap-3 p-3 rounded" style="background:rgba(255,255,255,0.03);border:1px solid rgba(255,255,255,0.05);text-decoration:none;transition:0.2s;" onmouseover="this.style.background='rgba(99,102,241,0.08)'" onmouseout="this.style.background='rgba(255,255,255,0.03)'">
                        <div style="width:38px;height:38px;border-radius:10px;background:<?= e($rec['color']??'#6366f1') ?>22;color:<?= e($rec['color']??'#6366f1') ?>;display:grid;place-items:center;font-size:0.9rem;flex-shrink:0;">
                            <i class="fas <?= e($rec['icon']??'fa-lightbulb') ?>"></i>
                        </div>
                        <div style="min-width:0;">
                            <div style="font-weight:600;font-size:0.82rem;color:var(--cs-text-200);white-space:nowrap;overflow:hidden;text-overflow:ellipsis;"><?= e($rec['title']) ?></div>
                            <div style="font-size:0.72rem;color:var(--cs-text-500);"><?= $rec['read_time']??3 ?> min read · <?= e($rec['category_name']??'General') ?></div>
                        </div>
                    </a>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>

            <!-- Badges -->
            <?php if (!empty($badges)): ?>
            <div class="cs-card">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h2 style="font-size:1rem;font-weight:700;color:var(--cs-text-100);margin:0;">🏅 Recent Badges</h2>
                    <a href="<?= url('profile') ?>" style="font-size:0.78rem;color:var(--cs-primary-l);text-decoration:none;">All badges</a>
                </div>
                <div class="d-flex flex-wrap gap-2">
                    <?php foreach (array_slice($badges, 0, 8) as $badge): ?>
                    <div title="<?= e($badge['name']) ?>: <?= e($badge['description']) ?>" style="cursor:help;">
                        <div style="width:52px;height:52px;border-radius:14px;background:<?= e($badge['color']??'#f59e0b') ?>22;border:1px solid <?= e($badge['color']??'#f59e0b') ?>44;display:grid;place-items:center;font-size:1.3rem;color:<?= e($badge['color']??'#f59e0b') ?>;" title="<?= e($badge['name']) ?>">
                            <i class="fas <?= e($badge['icon']??'fa-medal') ?>"></i>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- ─── Certificates ─────────────────────────────────────────── -->
    <?php if (!empty($certificates)): ?>
    <div class="cs-card mb-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2 style="font-size:1rem;font-weight:700;color:var(--cs-text-100);margin:0;">🎓 My Certificates</h2>
            <span class="cs-badge-pill cs-badge-success"><?= count($certificates) ?> Earned</span>
        </div>
        <div class="row g-3">
            <?php foreach (array_slice($certificates, 0, 3) as $cert): ?>
            <div class="col-md-4">
                <div class="p-3 rounded" style="background:linear-gradient(135deg,rgba(99,102,241,0.1) 0%,rgba(6,182,212,0.05) 100%);border:1px solid rgba(99,102,241,0.2);">
                    <div class="d-flex align-items-center gap-2 mb-2">
                        <i class="fas fa-certificate" style="color:var(--cs-primary-l);font-size:1.2rem;"></i>
                        <div>
                            <div style="font-weight:700;font-size:0.85rem;color:var(--cs-text-100);"><?= e($cert['quiz_title']) ?></div>
                            <div style="font-size:0.72rem;color:var(--cs-text-500);"><?= e($cert['category_name']) ?></div>
                        </div>
                    </div>
                    <div class="d-flex justify-content-between align-items-center">
                        <span style="font-size:0.78rem;color:var(--cs-success);">Score: <?= round($cert['percentage']) ?>%</span>
                        <a href="<?= url('certificate/' . $cert['certificate_id']) ?>" class="cs-btn-primary-sm" style="font-size:0.72rem;padding:4px 12px;">View</a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>

</div>

<!-- Chart Init -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const monthlyData = <?= json_encode($monthly_data ?? []) ?>;
    const categoryData = <?= json_encode($category_data ?? []) ?>;

    // Performance Chart
    const perfCtx = document.getElementById('performanceChart');
    if (perfCtx && monthlyData.length > 0) {
        new Chart(perfCtx, {
            type: 'line',
            data: {
                labels: monthlyData.map(d => d.label),
                datasets: [{
                    label: 'Avg Score %',
                    data: monthlyData.map(d => d.avg_score),
                    borderColor: '#6366f1',
                    backgroundColor: 'rgba(99,102,241,0.08)',
                    fill: true,
                    tension: 0.4,
                    borderWidth: 2,
                    pointBackgroundColor: '#6366f1',
                    pointRadius: 4,
                }, {
                    label: 'Risk Score',
                    data: monthlyData.map(d => d.avg_risk),
                    borderColor: '#ef4444',
                    backgroundColor: 'rgba(239,68,68,0.05)',
                    fill: false,
                    tension: 0.4,
                    borderWidth: 2,
                    borderDash: [5,5],
                    pointBackgroundColor: '#ef4444',
                    pointRadius: 3,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { labels: { color: '#94a3b8', font: { size: 12, family: 'Inter' } } },
                },
                scales: {
                    x: { grid: { color: 'rgba(255,255,255,0.04)' }, ticks: { color: '#64748b' } },
                    y: { grid: { color: 'rgba(255,255,255,0.04)' }, ticks: { color: '#64748b' }, min: 0, max: 100 }
                }
            }
        });
    } else if (perfCtx) {
        perfCtx.closest('.cs-card').querySelector('canvas').style.display = 'none';
        perfCtx.closest('.cs-card').innerHTML += '<div style="text-align:center;padding:40px;color:var(--cs-text-500);">Complete quizzes to see your progress chart</div>';
    }

    // Category Doughnut
    const catCtx = document.getElementById('categoryChart');
    if (catCtx && categoryData.length > 0) {
        new Chart(catCtx, {
            type: 'doughnut',
            data: {
                labels: categoryData.map(d => d.category_name),
                datasets: [{
                    data: categoryData.map(d => d.avg_score),
                    backgroundColor: categoryData.map(d => (d.color || '#6366f1') + '88'),
                    borderColor: categoryData.map(d => d.color || '#6366f1'),
                    borderWidth: 2,
                }]
            },
            options: {
                responsive: true,
                cutout: '70%',
                plugins: {
                    legend: { display: false },
                }
            }
        });
    }
});
</script>
