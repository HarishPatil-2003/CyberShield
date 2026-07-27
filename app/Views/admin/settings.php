<?php
/**
 * CyberShield — Platform Settings View
 */
$settings = $settings ?? [];
?>
<link href="<?= asset('css/home.css') ?>" rel="stylesheet">

<div class="container px-4 py-5" style="max-width: 800px;">
    <div class="d-flex align-items-center justify-content-between mb-5">
        <div>
            <div class="cs-section-badge"><i class="fas fa-cogs"></i> Configuration</div>
            <h1 class="cs-section-heading mb-0">Platform Settings</h1>
        </div>
        <a href="<?= url('admin') ?>" class="cs-btn-outline"><i class="fas fa-arrow-left"></i> Dashboard</a>
    </div>

    <div class="cs-card">
        <form action="<?= url('admin/settings') ?>" method="POST">
            <?= csrf_field() ?>

            <?php
            $currentGroup = '';
            foreach ($settings as $setting):
                if ($currentGroup !== $setting['setting_group']):
                    $currentGroup = $setting['setting_group'];
            ?>
                    <h3 style="font-size:1.1rem;font-weight:800;color:var(--cs-primary-l);margin:32px 0 16px;text-transform:uppercase;letter-spacing:0.05em;border-bottom:1px solid rgba(255,255,255,0.06);padding-bottom:8px;">
                        <?= e($currentGroup) ?>
                    </h3>
            <?php
                endif;
            ?>
                <div class="cs-form-group mb-4">
                    <label class="cs-label" for="<?= e($setting['setting_key']) ?>"><?= e($setting['name']) ?></label>
                    <?php if ($setting['field_type'] === 'textarea'): ?>
                        <textarea name="<?= e($setting['setting_key']) ?>" id="<?= e($setting['setting_key']) ?>" rows="3" class="cs-textarea" required><?= e($setting['setting_value']) ?></textarea>
                    <?php elseif ($setting['field_type'] === 'select'): ?>
                        <select name="<?= e($setting['setting_key']) ?>" id="<?= e($setting['setting_key']) ?>" class="cs-select" required>
                            <!-- Hardcoded settings options for simplicity or custom handling -->
                            <option value="1" <?= $setting['setting_value'] === '1' ? 'selected' : '' ?>>Enabled / Yes</option>
                            <option value="0" <?= $setting['setting_value'] === '0' ? 'selected' : '' ?>>Disabled / No</option>
                        </select>
                    <?php else: ?>
                        <input type="text" name="<?= e($setting['setting_key']) ?>" id="<?= e($setting['setting_key']) ?>" class="cs-input" value="<?= e($setting['setting_value']) ?>" required>
                    <?php endif; ?>
                    <div style="font-size:0.75rem;color:var(--cs-text-500);margin-top:6px;"><?= e($setting['description']) ?></div>
                </div>
            <?php endforeach; ?>

            <div class="mt-5 pt-3 border-top" style="border-color:rgba(255,255,255,0.06)!important;">
                <button type="submit" class="cs-btn-primary">
                    <i class="fas fa-check-circle"></i> Save Settings
                </button>
            </div>
        </form>
    </div>
</div>
