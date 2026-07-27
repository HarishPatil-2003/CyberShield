<?php
/**
 * CyberShield — Public Profile View
 */
$user = $profile_user ?? [];
?>
<link href="<?= asset('css/home.css') ?>" rel="stylesheet">
<style>
.cs-profile-banner { background: linear-gradient(135deg, rgba(99,102,241,0.15) 0%, rgba(139,92,246,0.05) 100%); border: 1px solid var(--cs-glass-border); border-radius: var(--cs-radius-xl); padding: 40px; margin-bottom: 30px; position: relative; overflow: hidden; }
.cs-profile-avatar { width: 110px; height: 110px; border-radius: 50%; object-fit: cover; border: 4px solid rgba(99,102,241,0.4); }
</style>

<div class="container px-4 py-5" style="max-width: 960px;">
    <!-- Profile Banner -->
    <div class="cs-profile-banner" data-aos="fade-up">
        <div class="d-flex align-items-center gap-4 flex-wrap flex-md-nowrap">
            <div class="flex-shrink-0">
                <img src="<?= avatar_url($user['avatar'] ?? 'default.png') ?>" alt="avatar" class="cs-profile-avatar">
            </div>
            <div class="flex-fill">
                <div class="d-flex align-items-center gap-2 mb-2 flex-wrap">
                    <h1 style="font-size:1.8rem;font-weight:900;color:#fff;margin:0;"><?= e($user['full_name'] ?: $user['username']) ?></h1>
                    <span class="cs-badge-pill cs-badge-primary">Lvl <?= $user['level'] ?? 1 ?> Analyst</span>
                    <?php if ($user['role_id'] == 1): ?>
                    <span class="cs-badge-pill cs-badge-danger"><i class="fas fa-user-shield me-1"></i>Admin</span>
                    <?php endif; ?>
                </div>
                <div style="font-family:var(--font-mono);font-size:0.8rem;color:var(--cs-text-500);margin-bottom:12px;">@<?= e($user['username']) ?> · Member since <?= date('M Y', strtotime($user['created_at'])) ?></div>
                <p style="color:var(--cs-text-400);font-size:0.875rem;margin:0;max-width:600px;line-height:1.6;"><?= e($user['bio'] ?: 'No bio written yet.') ?></p>
            </div>
        </div>
    </div>

    <!-- Quick Stats -->
    <div class="row g-3 mb-5" data-aos="fade-up" data-aos-delay="50">
        <div class="col-6 col-md-3">
            <div class="cs-stat-card text-center">
                <div class="cs-stat-value">⚡ <?= number_format($stats['xp'] ?? 0) ?></div>
                <div class="cs-stat-label">Total XP</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="cs-stat-card text-center">
                <div class="cs-stat-value">🔥 <?= $user['streak'] ?? 0 ?></div>
                <div class="cs-stat-label">Day Streak</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="cs-stat-card text-center">
                <div class="cs-stat-value"><?= $stats['completed_quizzes'] ?? 0 ?></div>
                <div class="cs-stat-label">Quizzes Taken</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="cs-stat-card text-center">
                <div class="cs-stat-value"><?= round($stats['avg_score'] ?? 0, 1) ?>%</div>
                <div class="cs-stat-label">Avg Score</div>
            </div>
        </div>
    </div>

    <!-- Badges Section -->
    <div class="cs-card mb-4" data-aos="fade-up">
        <h2 style="font-size:1.1rem;font-weight:800;color:#fff;margin-bottom:20px;"><i class="fas fa-medal me-2" style="color:var(--cs-warning);"></i>Earned Badges (<?= count($badges) ?>)</h2>
        <?php if (empty($badges)): ?>
        <div style="color:var(--cs-text-500);font-size:0.875rem;text-align:center;padding:24px 0;">
            No badges unlocked yet.
        </div>
        <?php else: ?>
        <div class="row row-cols-3 row-cols-md-6 g-3">
            <?php foreach ($badges as $badge): ?>
            <div class="col text-center" title="<?= e($badge['name']) ?>: <?= e($badge['description']) ?>" style="cursor:help;">
                <div style="width:56px;height:56px;border-radius:14px;background:<?= e($badge['color']??'#f59e0b') ?>22;border:1px solid <?= e($badge['color']??'#f59e0b') ?>44;display:grid;place-items:center;font-size:1.4rem;color:<?= e($badge['color']??'#f59e0b') ?>;margin:0 auto 8px;">
                    <i class="fas <?= e($badge['icon']??'fa-medal') ?>"></i>
                </div>
                <div style="font-size:0.75rem;font-weight:600;color:var(--cs-text-300);text-overflow:ellipsis;white-space:nowrap;overflow:hidden;"><?= e($badge['name']) ?></div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>

    <!-- Recent History Section -->
    <div class="cs-card" data-aos="fade-up" data-aos-delay="100">
        <h2 style="font-size:1.1rem;font-weight:800;color:#fff;margin-bottom:20px;"><i class="fas fa-history me-2" style="color:var(--cs-primary-l);"></i>Recent Quiz Activity</h2>
        <?php if (empty($results)): ?>
        <div style="color:var(--cs-text-500);font-size:0.875rem;text-align:center;padding:24px 0;">
            No recent activity.
        </div>
        <?php else: ?>
        <div class="d-flex flex-column gap-2">
            <?php foreach ($results as $res): ?>
            <div class="p-3 rounded d-flex align-items-center justify-content-between" style="background:rgba(255,255,255,0.02);border:1px solid rgba(255,255,255,0.04);">
                <div>
                    <div style="font-weight:700;font-size:0.85rem;color:#fff;"><?= e($res['quiz_title']) ?></div>
                    <div style="font-size:0.75rem;color:var(--cs-text-500);"><?= e($res['category_name']) ?> · <?= time_ago($res['completed_at']) ?></div>
                </div>
                <div class="text-end">
                    <span class="cs-badge-pill <?= $res['passed'] ? 'cs-badge-success' : 'cs-badge-danger' ?>"><?= $res['passed'] ? 'Passed' : 'Failed' ?></span>
                    <div style="font-size:0.75rem;font-weight:700;color:var(--cs-text-200);margin-top:2px;"><?= round($res['percentage']) ?>%</div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>
</div>
