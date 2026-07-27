<?php
/**
 * CyberShield — Admin Edit User View
 */
$editUser = $edit_user ?? [];
?>
<link href="<?= asset('css/home.css') ?>" rel="stylesheet">

<div class="container px-4 py-5" style="max-width: 800px;">
    <div class="d-flex align-items-center justify-content-between mb-5">
        <div>
            <div class="cs-section-badge"><i class="fas fa-edit"></i> Edit User</div>
            <h1 class="cs-section-heading mb-0">Edit User Profile</h1>
        </div>
        <a href="<?= url('admin/users') ?>" class="cs-btn-outline"><i class="fas fa-arrow-left"></i> Back to List</a>
    </div>

    <div class="cs-card">
        <form action="<?= url('admin/users/update/' . $editUser['id']) ?>" method="POST">
            <?= csrf_field() ?>

            <div class="row g-3">
                <div class="col-md-6">
                    <div class="cs-form-group">
                        <label class="cs-label" for="username">Username</label>
                        <input type="text" name="username" id="username" class="cs-input" value="<?= e($editUser['username']) ?>" disabled>
                        <small style="color:var(--cs-text-500);">Username cannot be changed by administrator.</small>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="cs-form-group">
                        <label class="cs-label" for="full_name">Full Name</label>
                        <input type="text" name="full_name" id="full_name" class="cs-input" value="<?= e($editUser['full_name']) ?>" required>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="cs-form-group">
                        <label class="cs-label" for="email">Email Address</label>
                        <input type="email" name="email" id="email" class="cs-input" value="<?= e($editUser['email']) ?>" required>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="cs-form-group">
                        <label class="cs-label" for="new_password">Reset Password</label>
                        <input type="text" name="new_password" id="new_password" class="cs-input" placeholder="Enter new password to reset">
                        <small style="color:var(--cs-text-500);">Leave blank to keep current password.</small>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="cs-form-group">
                        <label class="cs-label" for="role_id">System Role</label>
                        <select name="role_id" id="role_id" class="cs-select" required>
                            <option value="2" <?= $editUser['role_id'] == 2 ? 'selected' : '' ?>>Standard Security Analyst (User)</option>
                            <option value="1" <?= $editUser['role_id'] == 1 ? 'selected' : '' ?>>Platform Administrator (Admin)</option>
                        </select>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="cs-form-group">
                        <label class="cs-label" for="is_active">Account Status</label>
                        <select name="is_active" id="is_active" class="cs-select" required>
                            <option value="1" <?= $editUser['is_active'] ? 'selected' : '' ?>>Active / Enabled</option>
                            <option value="0" <?= !$editUser['is_active'] ? 'selected' : '' ?>>Suspended / Disabled</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="mt-4 pt-3 border-top" style="border-color:rgba(255,255,255,0.06)!important;">
                <button type="submit" class="cs-btn-primary"><i class="fas fa-save"></i> Save Changes</button>
            </div>
        </form>
    </div>
</div>
