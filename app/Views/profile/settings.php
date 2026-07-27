<?php
/**
 * CyberShield — Profile Settings View
 */
$user = $profile_user ?? current_user();
?>
<link href="<?= asset('css/home.css') ?>" rel="stylesheet">

<div class="container px-4 py-5" style="max-width: 800px;">
    <!-- Breadcrumbs -->
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb" style="background:none;padding:0;margin:0;">
            <li class="breadcrumb-item"><a href="<?= url('profile') ?>" style="color:var(--cs-primary-l);text-decoration:none;">My Profile</a></li>
            <li class="breadcrumb-item active" aria-current="page" style="color:var(--cs-text-500);">Settings</li>
        </ol>
    </nav>

    <h1 style="font-size:1.8rem;font-weight:900;color:#fff;margin-bottom:8px;">Account Settings</h1>
    <p style="color:var(--cs-text-500);font-size:0.9rem;margin-bottom:32px;">Manage your security, notifications, and platform preferences.</p>

    <!-- General Settings -->
    <div class="cs-card mb-4" data-aos="fade-up">
        <h2 style="font-size:1.1rem;font-weight:800;color:#fff;margin-bottom:20px;"><i class="fas fa-sliders-h me-2" style="color:var(--cs-primary-l);"></i>Preferences</h2>
        <form action="<?= url('profile/settings') ?>" method="POST">
            <?= csrf_field() ?>

            <div class="row g-3">
                <div class="col-md-6">
                    <div class="cs-form-group">
                        <label class="cs-label" for="theme">UI Theme</label>
                        <select name="theme" id="theme" class="cs-select">
                            <option value="dark" <?= ($user['theme'] ?? 'dark') === 'dark' ? 'selected' : '' ?>>Deep Dark Glass (Recommended)</option>
                            <option value="light" <?= ($user['theme'] ?? 'dark') === 'light' ? 'selected' : '' ?>>Light Glass (Beta)</option>
                        </select>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="cs-form-group">
                        <label class="cs-label" for="language">Language</label>
                        <select name="language" id="language" class="cs-select">
                            <option value="en" <?= ($user['language'] ?? 'en') === 'en' ? 'selected' : '' ?>>English</option>
                            <option value="es" <?= ($user['language'] ?? 'en') === 'es' ? 'selected' : '' ?>>Español</option>
                            <option value="fr" <?= ($user['language'] ?? 'en') === 'fr' ? 'selected' : '' ?>>Français</option>
                        </select>
                    </div>
                </div>

                <div class="col-12">
                    <div class="d-flex align-items-center gap-3 p-3 rounded" style="background:rgba(255,255,255,0.02);border:1px solid rgba(255,255,255,0.04);">
                        <div style="flex:1;">
                            <div style="font-weight:700;font-size:0.875rem;color:#fff;">Email Notifications</div>
                            <div style="font-size:0.75rem;color:var(--cs-text-500);">Receive alerts when you unlock new badges or earn certificates.</div>
                        </div>
                        <div class="form-check form-switch">
                            <input type="hidden" name="notification_enabled" value="0">
                            <input class="form-check-input" type="checkbox" name="notification_enabled" id="notifSwitch" value="1" <?= ($user['notification_enabled'] ?? 1) ? 'checked' : '' ?> style="width:40px;height:20px;cursor:pointer;">
                        </div>
                    </div>
                </div>
            </div>

            <button type="submit" class="cs-btn-primary mt-4">Save Preferences</button>
        </form>
    </div>

    <!-- Security: Change Password -->
    <div class="cs-card" data-aos="fade-up" data-aos-delay="100">
        <h2 style="font-size:1.1rem;font-weight:800;color:#fff;margin-bottom:20px;"><i class="fas fa-shield-alt me-2" style="color:var(--cs-danger);"></i>Change Password</h2>
        <form action="<?= url('profile/change-password') ?>" method="POST">
            <?= csrf_field() ?>

            <div class="cs-form-group">
                <label class="cs-label" for="current_password">Current Password</label>
                <div class="cs-input-group" style="position:relative;">
                    <i class="fas fa-lock cs-input-icon"></i>
                    <input type="password" name="current_password" id="current_password" class="cs-input" required>
                </div>
            </div>

            <div class="row g-3">
                <div class="col-md-6">
                    <div class="cs-form-group">
                        <label class="cs-label" for="new_password">New Password</label>
                        <div class="cs-input-group" style="position:relative;">
                            <i class="fas fa-lock cs-input-icon"></i>
                            <input type="password" name="new_password" id="new_password" class="cs-input" placeholder="Min 8 characters" required minlength="8">
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="cs-form-group">
                        <label class="cs-label" for="confirm_password">Confirm New Password</label>
                        <div class="cs-input-group" style="position:relative;">
                            <i class="fas fa-lock cs-input-icon"></i>
                            <input type="password" name="confirm_password" id="confirm_password" class="cs-input" required>
                        </div>
                    </div>
                </div>
            </div>

            <button type="submit" class="cs-btn-primary mt-2" style="background:var(--cs-grad-danger);box-shadow:none;">Update Password</button>
        </form>
    </div>
</div>
