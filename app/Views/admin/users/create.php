<?php
/**
 * CyberShield — Admin Create User View
 */
?>
<link href="<?= asset('css/home.css') ?>" rel="stylesheet">

<div class="container px-4 py-5" style="max-width: 800px;">
    <div class="d-flex align-items-center justify-content-between mb-5">
        <div>
            <div class="cs-section-badge"><i class="fas fa-user-plus"></i> Creation</div>
            <h1 class="cs-section-heading mb-0">Create User</h1>
        </div>
        <a href="<?= url('admin/users') ?>" class="cs-btn-outline"><i class="fas fa-arrow-left"></i> Back to List</a>
    </div>

    <div class="cs-card">
        <form action="<?= url('admin/users/store') ?>" method="POST">
            <?= csrf_field() ?>

            <div class="row g-3">
                <div class="col-md-6">
                    <div class="cs-form-group">
                        <label class="cs-label" for="username">Username</label>
                        <input type="text" name="username" id="username" class="cs-input" placeholder="Choose a username" required minlength="3" pattern="[a-zA-Z0-9_]+">
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="cs-form-group">
                        <label class="cs-label" for="full_name">Full Name</label>
                        <input type="text" name="full_name" id="full_name" class="cs-input" placeholder="User's full name" required>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="cs-form-group">
                        <label class="cs-label" for="email">Email Address</label>
                        <input type="email" name="email" id="email" class="cs-input" placeholder="user@email.com" required>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="cs-form-group">
                        <label class="cs-label" for="password">Temporary Password</label>
                        <input type="text" name="password" id="password" class="cs-input" placeholder="Leave empty for random password">
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="cs-form-group">
                        <label class="cs-label" for="role_id">System Role</label>
                        <select name="role_id" id="role_id" class="cs-select" required>
                            <option value="2" selected>Standard Security Analyst (User)</option>
                            <option value="1">Platform Administrator (Admin)</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="mt-4 pt-3 border-top" style="border-color:rgba(255,255,255,0.06)!important;">
                <button type="submit" class="cs-btn-primary"><i class="fas fa-check-circle"></i> Create User</button>
            </div>
        </form>
    </div>
</div>
