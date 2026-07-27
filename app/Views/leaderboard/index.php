<?php
/**
 * CyberShield — Leaderboard View
 */
$overall = $overall ?? [];
$weekly  = $weekly ?? [];
$monthly = $monthly ?? [];
$period  = $period ?? 'overall';
$myRank  = $my_rank ?? null;

$activeList = $overall;
if ($period === 'weekly') $activeList = $weekly;
if ($period === 'monthly') $activeList = $monthly;
?>
<link href="<?= asset('css/home.css') ?>" rel="stylesheet">
<style>
.cs-rank-1 { background: rgba(245,158,11,0.12)!important; border-color: rgba(245,158,11,0.3)!important; }
.cs-rank-1 .cs-rank-number { color: #f59e0b; font-size: 1.25rem; }
.cs-rank-2 { background: rgba(148,163,184,0.1)!important; border-color: rgba(148,163,184,0.25)!important; }
.cs-rank-2 .cs-rank-number { color: #cbd5e1; }
.cs-rank-3 { background: rgba(180,83,9,0.08)!important; border-color: rgba(180,83,9,0.2)!important; }
.cs-rank-3 .cs-rank-number { color: #b45309; }
.cs-rank-number { width: 32px; height: 32px; border-radius: 50%; display: grid; place-items: center; font-weight: 800; font-size: 0.95rem; }
.cs-rank-avatar { width: 38px; height: 38px; border-radius: 50%; object-fit: cover; border: 2px solid rgba(255,255,255,0.08); }
</style>

<div class="container-fluid px-4 py-5" style="max-width: 960px;">
    <!-- Header -->
    <div class="text-center mb-5" data-aos="fade-up">
        <div class="cs-section-badge"><i class="fas fa-trophy"></i> Rankings</div>
        <h1 class="cs-section-heading">Global Leaderboards</h1>
        <p class="cs-section-sub">Compete against security professionals worldwide and climb the ranks</p>
    </div>

    <!-- Filter Tabs -->
    <div class="d-flex justify-content-center gap-2 mb-4" data-aos="fade-up">
        <a href="?period=overall" class="cs-btn-outline-sm <?= $period === 'overall' ? 'active' : '' ?>" style="border-radius:25px;padding:8px 20px;">Overall</a>
        <a href="?period=monthly" class="cs-btn-outline-sm <?= $period === 'monthly' ? 'active' : '' ?>" style="border-radius:25px;padding:8px 20px;">Monthly</a>
        <a href="?period=weekly" class="cs-btn-outline-sm <?= $period === 'weekly' ? 'active' : '' ?>" style="border-radius:25px;padding:8px 20px;">Weekly</a>
    </div>

    <!-- User's Personal Rank Card -->
    <?php if ($myRank): ?>
    <div class="cs-card mb-4 p-3" style="background:linear-gradient(135deg,rgba(99,102,241,0.15) 0%,rgba(139,92,246,0.05) 100%);border-color:rgba(99,102,241,0.35);" data-aos="fade-up">
        <div class="d-flex align-items-center gap-3">
            <div class="cs-rank-number bg-primary text-white">#<?= $myRank['rank_overall'] ?? '—' ?></div>
            <img src="<?= avatar_url($myRank['avatar'] ?? 'default.png') ?>" alt="avatar" class="cs-rank-avatar" style="border-color:var(--cs-primary-l);">
            <div class="flex-fill">
                <div style="font-weight:700;color:var(--cs-text-100);">You (<?= e($myRank['username']) ?>)</div>
                <div style="font-size:0.75rem;color:var(--cs-text-500);">Level <?= $myRank['level'] ?? 1 ?> Security Analyst</div>
            </div>
            <div class="text-end">
                <div style="font-weight:800;color:var(--cs-primary-l);font-size:1.1rem;">⚡ <?= number_format($myRank['xp'] ?? 0) ?> XP</div>
                <div style="font-size:0.7rem;color:var(--cs-text-500);text-transform:uppercase;letter-spacing:0.04em;">Your Score</div>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <!-- Leaderboard Table -->
    <div class="cs-card p-0 overflow-hidden" data-aos="fade-up" data-aos-delay="100">
        <?php if (empty($activeList)): ?>
        <div class="text-center py-5" style="color:var(--cs-text-500);">
            <i class="fas fa-users" style="font-size:2.5rem;margin-bottom:16px;display:block;opacity:0.3;"></i>
            No rankings available for this period yet.
        </div>
        <?php else: ?>
        <div class="table-responsive">
            <table class="cs-table">
                <thead>
                    <tr>
                        <th style="width: 80px;">Rank</th>
                        <th>User</th>
                        <th class="text-center">Level</th>
                        <th class="text-end">Quizzes</th>
                        <th class="text-end">Total XP</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($activeList as $i => $row):
                        $rank = $i + 1;
                        $rowClass = '';
                        if ($rank === 1) $rowClass = 'cs-rank-1';
                        if ($rank === 2) $rowClass = 'cs-rank-2';
                        if ($rank === 3) $rowClass = 'cs-rank-3';
                    ?>
                    <tr class="<?= $rowClass ?>">
                        <td>
                            <div class="cs-rank-number">
                                <?php if ($rank === 1): ?>🥇<?php elseif ($rank === 2): ?>🥈<?php elseif ($rank === 3): ?>🥉<?php else: ?><?= $rank ?><?php endif; ?>
                            </div>
                        </td>
                        <td>
                            <div class="d-flex align-items-center gap-3">
                                <img src="<?= avatar_url($row['avatar'] ?? 'default.png') ?>" alt="avatar" class="cs-rank-avatar">
                                <div>
                                    <a href="<?= url('profile/' . $row['username']) ?>" style="font-weight:700;color:var(--cs-text-200);text-decoration:none;" class="cs-user-hover">
                                        <?= e($row['full_name'] ?: $row['username']) ?>
                                    </a>
                                    <div style="font-size:0.72rem;color:var(--cs-text-500);">@<?= e($row['username']) ?></div>
                                </div>
                            </div>
                        </td>
                        <td class="text-center">
                            <span class="cs-badge-pill cs-badge-primary">Lvl <?= $row['level'] ?? 1 ?></span>
                        </td>
                        <td class="text-end" style="font-variant-numeric: tabular-nums;"><?= number_format($row['completed_quizzes'] ?? 0) ?></td>
                        <td class="text-end" style="font-variant-numeric: tabular-nums;">
                            <strong style="color:var(--cs-primary-l);">⚡ <?= number_format($row['xp'] ?? 0) ?></strong>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
    </div>
</div>
