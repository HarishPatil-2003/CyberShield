<?php
/**
 * CyberShield — Admin Badges Management View
 */
$badges = $badges ?? [];
?>
<link href="<?= asset('css/home.css') ?>" rel="stylesheet">

<div class="container-fluid px-4 py-5">
    <div class="d-flex align-items-center justify-content-between mb-5 flex-wrap gap-3">
        <div>
            <div class="cs-section-badge"><i class="fas fa-medal"></i> Gamification</div>
            <h1 class="cs-section-heading mb-0">Manage Badges</h1>
        </div>
        <a href="<?= url('admin') ?>" class="cs-btn-outline"><i class="fas fa-arrow-left"></i> Dashboard</a>
    </div>

    <div class="row g-4">
        <!-- Add Badge Form -->
        <div class="col-lg-4">
            <div class="cs-card">
                <h2 style="font-size:1.1rem;font-weight:800;color:#fff;margin-bottom:20px;">Create Badge</h2>
                <form action="<?= url('admin/badges/store') ?>" method="POST">
                    <?= csrf_field() ?>

                    <div class="cs-form-group">
                        <label class="cs-label" for="name">Badge Name</label>
                        <input type="text" name="name" id="name" class="cs-input" placeholder="e.g. Phishing Buster" required>
                    </div>

                    <div class="cs-form-group">
                        <label class="cs-label" for="description">Description</label>
                        <textarea name="description" id="description" rows="3" class="cs-textarea" placeholder="Explain the unlock criteria..." required></textarea>
                    </div>

                    <div class="row g-2">
                        <div class="col-6">
                            <div class="cs-form-group">
                                <label class="cs-label" for="icon">Icon (FA)</label>
                                <input type="text" name="icon" id="icon" class="cs-input" value="fa-medal" required>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="cs-form-group">
                                <label class="cs-label" for="color">Hex Color</label>
                                <input type="text" name="color" id="color" class="cs-input" value="#f59e0b" required>
                            </div>
                        </div>
                    </div>

                    <div class="row g-2">
                        <div class="col-12">
                            <div class="cs-form-group">
                                <label class="cs-label" for="criteria_type">Criteria Trigger</label>
                                <select name="criteria_type" id="criteria_type" class="cs-select" required>
                                    <option value="quiz_complete" selected>Quizzes Completed</option>
                                    <option value="score_perfect">Perfect Score Quizzes</option>
                                    <option value="xp_threshold">Total XP Threshold</option>
                                    <option value="streak_days">Login Streak Days</option>
                                    <option value="category_master">Category Quizzes Mastered</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="cs-form-group">
                                <label class="cs-label" for="criteria_value">Trigger Value</label>
                                <input type="number" name="criteria_value" id="criteria_value" class="cs-input" value="5" min="1" required>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="cs-form-group">
                                <label class="cs-label" for="xp_bonus">XP Bonus</label>
                                <input type="number" name="xp_bonus" id="xp_bonus" class="cs-input" value="100" min="0" required>
                            </div>
                        </div>
                    </div>

                    <div class="cs-form-group mb-4">
                        <label class="cs-label" for="rarity">Rarity Tier</label>
                        <select name="rarity" id="rarity" class="cs-select" required>
                            <option value="common">Common (Slate)</option>
                            <option value="uncommon">Uncommon (Green)</option>
                            <option value="rare">Rare (Blue)</option>
                            <option value="epic">Epic (Purple)</option>
                            <option value="legendary">Legendary (Amber)</option>
                        </select>
                    </div>

                    <button type="submit" class="cs-btn-primary w-100 justify-content-center">
                        <i class="fas fa-check-circle"></i> Create Badge
                    </button>
                </form>
            </div>
        </div>

        <!-- Badges List -->
        <div class="col-lg-8">
            <div class="cs-card p-0 overflow-hidden">
                <?php if (empty($badges)): ?>
                <div class="text-center py-5" style="color:var(--cs-text-500);">
                    <i class="fas fa-medal mb-3" style="font-size:3rem;opacity:0.3;display:block;"></i>
                    No gamification badges found. Create one.
                </div>
                <?php else: ?>
                <div class="table-responsive">
                    <table class="cs-table">
                        <thead>
                            <tr>
                                <th>Badge details</th>
                                <th>Trigger Criteria</th>
                                <th class="text-center">Rarity</th>
                                <th class="text-center">Bonus XP</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($badges as $badge): ?>
                            <tr id="badge-row-<?= $badge['id'] ?>">
                                <td>
                                    <div class="d-flex align-items-center gap-3">
                                        <div style="width:40px;height:40px;border-radius:10px;background:<?= e($badge['color']) ?>22;border:1px solid <?= e($badge['color']) ?>44;display:grid;place-items:center;font-size:1.15rem;color:<?= e($badge['color']) ?>;flex-shrink:0;">
                                            <i class="fas <?= e($badge['icon']) ?>"></i>
                                        </div>
                                        <div>
                                            <strong style="color:#fff;"><?= e($badge['name']) ?></strong>
                                            <div style="font-size:0.75rem;color:var(--cs-text-500);margin-top:2px;"><?= e($badge['description']) ?></div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="cs-badge-pill cs-badge-primary"><?= str_replace('_', ' ', $badge['criteria_type']) ?>: <?= $badge['criteria_value'] ?></span>
                                </td>
                                <td class="text-center">
                                    <span class="cs-badge-pill cs-rarity-<?= e($badge['rarity']) ?>"><?= ucfirst($badge['rarity']) ?></span>
                                </td>
                                <td class="text-center" style="font-variant-numeric:tabular-nums;color:var(--cs-primary-l);font-weight:700;">⚡ +<?= $badge['xp_bonus'] ?></td>
                                <td class="text-end">
                                    <div class="d-flex justify-content-end gap-2">
                                        <button type="button" class="cs-btn-outline-sm" title="Delete" style="font-size:0.72rem;padding:5px 10px;color:var(--cs-danger);border-color:rgba(239,68,68,0.2);" onclick="CS.adminDelete('<?= url('admin/badges/delete/' . $badge['id']) ?>', '#badge-row-<?= $badge['id'] ?>')">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
