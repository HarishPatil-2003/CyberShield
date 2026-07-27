<?php
/**
 * CyberShield — Quiz History View
 */
$results = $results ?? [];
?>
<link href="<?= asset('css/home.css') ?>" rel="stylesheet">

<div class="container px-4 py-5" style="max-width: 960px;">
    <!-- Breadcrumbs -->
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb" style="background:none;padding:0;margin:0;">
            <li class="breadcrumb-item"><a href="<?= url('dashboard') ?>" style="color:var(--cs-primary-l);text-decoration:none;">Dashboard</a></li>
            <li class="breadcrumb-item active" aria-current="page" style="color:var(--cs-text-500);">Quiz History</li>
        </ol>
    </nav>

    <div class="text-center mb-5" data-aos="fade-up">
        <div class="cs-section-badge"><i class="fas fa-history"></i> Performance</div>
        <h1 class="cs-section-heading">My Quiz History</h1>
        <p class="cs-section-sub">Review your past scores, stats, and risk postures</p>
    </div>

    <!-- History Card -->
    <div class="cs-card p-0 overflow-hidden" data-aos="fade-up" data-aos-delay="100">
        <?php if (empty($results)): ?>
        <div class="text-center py-5" style="color:var(--cs-text-500);">
            <i class="fas fa-brain" style="font-size:3rem;color:rgba(99,102,241,0.2);margin-bottom:16px;display:block;"></i>
            <h3 style="color:var(--cs-text-400);">No history yet</h3>
            <p style="color:var(--cs-text-500);">Take your first security quiz to start building your history!</p>
            <a href="<?= url('quiz') ?>" class="cs-btn-primary mt-3"><i class="fas fa-play"></i> Start Quiz</a>
        </div>
        <?php else: ?>
        <div class="table-responsive">
            <table class="cs-table">
                <thead>
                    <tr>
                        <th>Quiz Name</th>
                        <th>Category</th>
                        <th class="text-center">Score</th>
                        <th class="text-center">Risk Level</th>
                        <th class="text-center">Status</th>
                        <th class="text-end">Completed At</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($results as $res): ?>
                    <tr>
                        <td>
                            <strong style="color:#fff;"><?= e($res['quiz_title']) ?></strong>
                        </td>
                        <td>
                            <span class="cs-badge-pill cs-badge-primary"><?= e($res['category_name']) ?></span>
                        </td>
                        <td class="text-center" style="font-weight:700;font-variant-numeric:tabular-nums;color:<?= $res['passed'] ? 'var(--cs-success)' : 'var(--cs-danger)' ?>;">
                            <?= round($res['percentage']) ?>%
                        </td>
                        <td class="text-center">
                            <span class="cs-badge-pill cs-rarity-<?= $res['risk_level'] === 'low' ? 'uncommon' : ($res['risk_level'] === 'medium' ? 'rare' : 'legendary') ?>">
                                <?= ucfirst($res['risk_level']) ?>
                            </span>
                        </td>
                        <td class="text-center">
                            <span class="cs-badge-pill <?= $res['passed'] ? 'cs-badge-success' : 'cs-badge-danger' ?>">
                                <?= $res['passed'] ? 'Passed' : 'Failed' ?>
                            </span>
                        </td>
                        <td class="text-end text-muted-sm" style="font-variant-numeric:tabular-nums;">
                            <?= date('M j, Y H:i', strtotime($res['completed_at'])) ?>
                        </td>
                        <td class="text-end">
                            <a href="<?= url('result/' . $res['id']) ?>" class="cs-btn-primary-sm" style="font-size:0.72rem;padding:5px 12px;">
                                Details
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
    </div>
</div>
