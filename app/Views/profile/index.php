<?php
/**
 * CyberShield — Owner Profile View
 */
$user = $profile_user ?? current_user();
?>
<link href="<?= asset('css/home.css') ?>" rel="stylesheet">
<style>
.cs-profile-banner { background: linear-gradient(135deg, rgba(99,102,241,0.15) 0%, rgba(139,92,246,0.05) 100%); border: 1px solid var(--cs-glass-border); border-radius: var(--cs-radius-xl); padding: 40px; margin-bottom: 30px; position: relative; overflow: hidden; }
.cs-profile-avatar-wrap { position: relative; width: 110px; height: 110px; flex-shrink: 0; }
.cs-profile-avatar { width: 110px; height: 110px; border-radius: 50%; object-fit: cover; border: 4px solid rgba(99,102,241,0.4); }
.cs-avatar-edit-btn { position: absolute; bottom: 0; right: 0; width: 34px; height: 34px; border-radius: 50%; background: var(--cs-primary); border: 2px solid var(--cs-bg-900); color: #fff; display: grid; place-items: center; cursor: pointer; font-size: 0.8rem; box-shadow: var(--cs-shadow-sm); transition: var(--cs-transition); }
.cs-avatar-edit-btn:hover { background: var(--cs-primary-h); transform: scale(1.05); }
.cs-timeline { position: relative; padding-left: 24px; border-left: 2px solid rgba(255,255,255,0.06); }
.cs-timeline-item { position: relative; margin-bottom: 24px; }
.cs-timeline-item::before { content: ''; position: absolute; left: -31px; top: 4px; width: 12px; height: 12px; border-radius: 50%; background: var(--cs-primary); border: 2px solid var(--cs-bg-900); }
.cs-timeline-time { font-size: 0.72rem; color: var(--cs-text-500); margin-bottom: 4px; }
.cs-timeline-desc { font-size: 0.85rem; color: var(--cs-text-300); }
</style>

<div class="container-fluid px-4 py-5" style="max-width: 1040px;">
    <!-- Profile Banner -->
    <div class="cs-profile-banner" data-aos="fade-up">
        <div class="d-flex align-items-center gap-4 flex-wrap flex-md-nowrap">
            <div class="cs-profile-avatar-wrap">
                <img src="<?= avatar_url($user['avatar'] ?? 'default.png') ?>" alt="avatar" class="cs-profile-avatar" id="profileAvatarImg">
                <label for="avatarInput" class="cs-avatar-edit-btn" title="Change Avatar" aria-label="Change Avatar">
                    <i class="fas fa-camera"></i>
                </label>
                <input type="file" id="avatarInput" style="display:none;" accept="image/jpeg,image/png,image/webp">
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
            <div class="text-md-end flex-shrink-0">
                <a href="<?= url('profile/settings') ?>" class="cs-btn-outline"><i class="fas fa-cog"></i> Settings</a>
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

    <!-- Grid content -->
    <div class="row g-4">
        <!-- Edit Profile + Certificates -->
        <div class="col-lg-7">
            <!-- Edit Profile Form -->
            <div class="cs-card mb-4" data-aos="fade-right">
                <h2 style="font-size:1.1rem;font-weight:800;color:#fff;margin-bottom:20px;"><i class="fas fa-user-edit me-2" style="color:var(--cs-primary-l);"></i>Edit Profile</h2>
                <form action="<?= url('profile/update') ?>" method="POST">
                    <?= csrf_field() ?>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="cs-form-group">
                                <label class="cs-label" for="username">Username</label>
                                <input type="text" name="username" id="username" class="cs-input" value="<?= e($user['username']) ?>" required minlength="3">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="cs-form-group">
                                <label class="cs-label" for="full_name">Full Name</label>
                                <input type="text" name="full_name" id="full_name" class="cs-input" value="<?= e($user['full_name']) ?>" required>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="cs-form-group">
                                <label class="cs-label" for="bio">Bio</label>
                                <textarea name="bio" id="bio" rows="3" class="cs-textarea" placeholder="Tell us about yourself..."><?= e($user['bio']) ?></textarea>
                            </div>
                        </div>
                    </div>
                    <button type="submit" class="cs-btn-primary mt-2">Save Changes</button>
                </form>
            </div>

            <!-- Certificates -->
            <div class="cs-card" data-aos="fade-right" data-aos-delay="100">
                <h2 style="font-size:1.1rem;font-weight:800;color:#fff;margin-bottom:20px;"><i class="fas fa-certificate me-2" style="color:var(--cs-success);"></i>My Certificates</h2>
                <?php if (empty($certificates)): ?>
                <div style="color:var(--cs-text-500);font-size:0.875rem;text-align:center;padding:24px 0;">
                    <i class="fas fa-award mb-2" style="font-size:2rem;opacity:0.3;display:block;"></i>
                    No certificates earned yet. Pass a quiz with a score of 60% or above.
                </div>
                <?php else: ?>
                <div class="d-flex flex-column gap-2">
                    <?php foreach ($certificates as $cert): ?>
                    <div class="p-3 rounded d-flex align-items-center justify-content-between" style="background:rgba(255,255,255,0.03);border:1px solid rgba(255,255,255,0.05);">
                        <div>
                            <div style="font-weight:700;font-size:0.85rem;color:#fff;"><?= e($cert['quiz_title']) ?></div>
                            <div style="font-size:0.75rem;color:var(--cs-text-500);"><?= e($cert['category_name']) ?> · Score: <?= round($cert['percentage']) ?>%</div>
                        </div>
                        <a href="<?= url('certificate/' . $cert['certificate_id']) ?>" class="cs-btn-primary-sm" style="font-size:0.72rem;padding:6px 14px;">View</a>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Badges + Timeline -->
        <div class="col-lg-5">
            <!-- Badges -->
            <div class="cs-card mb-4" data-aos="fade-left">
                <h2 style="font-size:1.1rem;font-weight:800;color:#fff;margin-bottom:20px;"><i class="fas fa-medal me-2" style="color:var(--cs-warning);"></i>Earned Badges (<?= count($badges) ?>)</h2>
                <?php if (empty($badges)): ?>
                <div style="color:var(--cs-text-500);font-size:0.875rem;text-align:center;padding:24px 0;">
                    No badges unlocked yet. Start completing quizzes!
                </div>
                <?php else: ?>
                <div class="row row-cols-4 g-2">
                    <?php foreach ($badges as $badge): ?>
                    <div class="col text-center" title="<?= e($badge['name']) ?>: <?= e($badge['description']) ?>" style="cursor:help;">
                        <div style="width:56px;height:56px;border-radius:14px;background:<?= e($badge['color']??'#f59e0b') ?>22;border:1px solid <?= e($badge['color']??'#f59e0b') ?>44;display:grid;place-items:center;font-size:1.4rem;color:<?= e($badge['color']??'#f59e0b') ?>;margin:0 auto 6px;">
                            <i class="fas <?= e($badge['icon']??'fa-medal') ?>"></i>
                        </div>
                        <div style="font-size:0.68rem;font-weight:600;color:var(--cs-text-300);text-overflow:ellipsis;white-space:nowrap;overflow:hidden;"><?= e($badge['name']) ?></div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
            </div>

            <!-- Activity Logs -->
            <div class="cs-card" data-aos="fade-left" data-aos-delay="100">
                <h2 style="font-size:1.1rem;font-weight:800;color:#fff;margin-bottom:20px;"><i class="fas fa-history me-2" style="color:#a78bfa;"></i>Recent Activity</h2>
                <?php if (empty($activity)): ?>
                <div style="color:var(--cs-text-500);font-size:0.875rem;text-align:center;padding:24px 0;">No recent activity.</div>
                <?php else: ?>
                <div class="cs-timeline">
                    <?php foreach ($activity as $act): ?>
                    <div class="cs-timeline-item">
                        <div class="cs-timeline-time"><?= time_ago($act['created_at']) ?></div>
                        <div class="cs-timeline-desc"><?= e($act['description']) ?></div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('avatarInput')?.addEventListener('change', async function() {
    if (!this.files || this.files.length === 0) return;
    const file = this.files[0];
    const fd = new FormData();
    fd.append('avatar', file);
    fd.append('_csrf', CS.csrfToken);

    try {
        const res = await CS.fetch(CS.url + '/profile/update-avatar', 'POST', fd);
        if (res.success) {
            document.getElementById('profileAvatarImg').src = res.avatar_url;
            // Also update any navbar avatar
            document.querySelectorAll('.cs-user-avatar').forEach(img => img.src = res.avatar_url);
            CS.toast('Avatar updated successfully!', 'success');
        } else {
            CS.toast(res.message || 'Avatar upload failed.', 'error');
        }
    } catch(err) {
        CS.toast('An error occurred during upload.', 'error');
    }
});
</script>
