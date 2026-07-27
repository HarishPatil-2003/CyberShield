<?php
/**
 * CyberShield — Admin User Management Listing View
 */
$users = $paginated['data'] ?? [];
$pagination = $paginated['pagination'] ?? [];
?>
<link href="<?= asset('css/home.css') ?>" rel="stylesheet">

<div class="container-fluid px-4 py-5">
    <div class="d-flex align-items-center justify-content-between mb-5 flex-wrap gap-3">
        <div>
            <div class="cs-section-badge"><i class="fas fa-users-cog"></i> Users</div>
            <h1 class="cs-section-heading mb-0">Manage Users</h1>
        </div>
        <div class="d-flex gap-2">
            <a href="<?= url('admin/users/create') ?>" class="cs-btn-primary"><i class="fas fa-user-plus"></i> Create User</a>
            <a href="<?= url('admin') ?>" class="cs-btn-outline"><i class="fas fa-arrow-left"></i> Dashboard</a>
        </div>
    </div>

    <!-- Search/Filter Bar -->
    <div class="cs-card p-3 mb-4">
        <form method="GET" action="<?= url('admin/users') ?>" class="d-flex gap-3 align-items-center">
            <div class="flex-fill">
                <div class="cs-input-group">
                    <i class="fas fa-search cs-input-icon"></i>
                    <input type="search" name="search" class="cs-input" placeholder="Search users by name, username, or email..." value="<?= e($search ?? '') ?>">
                </div>
            </div>
            <button type="submit" class="cs-btn-primary" style="padding:10px 22px;font-size:0.875rem;"><i class="fas fa-filter"></i> Search</button>
            <?php if ($search): ?>
            <a href="<?= url('admin/users') ?>" class="cs-btn-outline-sm">Clear</a>
            <?php endif; ?>
        </form>
    </div>

    <!-- Users Table -->
    <div class="cs-card p-0 overflow-hidden">
        <?php if (empty($users)): ?>
        <div class="text-center py-5" style="color:var(--cs-text-500);">
            <i class="fas fa-users mb-3" style="font-size:3rem;opacity:0.3;display:block;"></i>
            No users found.
        </div>
        <?php else: ?>
        <div class="table-responsive">
            <table class="cs-table">
                <thead>
                    <tr>
                        <th>User Details</th>
                        <th>Email Address</th>
                        <th class="text-center">Role</th>
                        <th class="text-center">Level</th>
                        <th class="text-center">XP</th>
                        <th class="text-center">Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $u): ?>
                    <tr id="user-row-<?= $u['id'] ?>">
                        <td>
                            <div class="d-flex align-items-center gap-3">
                                <img src="<?= avatar_url($u['avatar'] ?? 'default.png') ?>" alt="avatar" class="rounded-circle" width="36" height="36" style="object-fit:cover;border:2px solid rgba(255,255,255,0.08);">
                                <div>
                                    <strong style="color:#fff;"><?= e($u['full_name']) ?></strong>
                                    <div style="font-size:0.75rem;color:var(--cs-text-500);margin-top:2px;">@<?= e($u['username']) ?> · Joined <?= date('M Y', strtotime($u['created_at'])) ?></div>
                                </div>
                            </div>
                        </td>
                        <td><?= e($u['email']) ?></td>
                        <td class="text-center">
                            <span class="cs-badge-pill <?= $u['role_id'] == 1 ? 'cs-badge-danger' : 'cs-badge-primary' ?>"><?= $u['role_id'] == 1 ? 'Admin' : 'User' ?></span>
                        </td>
                        <td class="text-center" style="font-variant-numeric:tabular-nums;"><?= $u['level'] ?></td>
                        <td class="text-center" style="font-variant-numeric:tabular-nums;color:var(--cs-primary-l);font-weight:700;">⚡ <?= number_format($u['xp']) ?></td>
                        <td class="text-center">
                            <button type="button" class="cs-badge-pill <?= $u['is_active'] ? 'cs-badge-success' : 'cs-badge-danger' ?>" style="cursor:pointer;border:none;" onclick="CS.adminToggle('<?= url('admin/users/toggle/' . $u['id']) ?>', this)">
                                <?= $u['is_active'] ? 'Active' : 'Inactive' ?>
                            </button>
                        </td>
                        <td class="text-end">
                            <div class="d-flex justify-content-end gap-2">
                                <a href="<?= url('admin/users/edit/' . $u['id']) ?>" class="cs-btn-outline-sm" title="Edit" style="font-size:0.72rem;padding:5px 10px;">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <button type="button" class="cs-btn-outline-sm" title="Delete" style="font-size:0.72rem;padding:5px 10px;color:var(--cs-danger);border-color:rgba(239,68,68,0.2);" onclick="CS.adminDelete('<?= url('admin/users/delete/' . $u['id']) ?>', '#user-row-<?= $u['id'] ?>')">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <?php if ($pagination['total_pages'] > 1): ?>
        <div class="p-3 border-top" style="border-color:rgba(255,255,255,0.06)!important;">
            <nav class="cs-pagination" aria-label="Pagination">
                <?php if ($pagination['current_page'] > 1): ?>
                <a href="?page=<?= $pagination['current_page'] - 1 ?>&search=<?= e($search) ?>" class="cs-page-btn"><i class="fas fa-chevron-left"></i></a>
                <?php endif; ?>
                <?php for ($p = 1; $p <= $pagination['total_pages']; $p++): ?>
                <a href="?page=<?= $p ?>&search=<?= e($search) ?>" class="cs-page-btn <?= $p === $pagination['current_page'] ? 'active' : '' ?>"><?= $p ?></a>
                <?php endfor; ?>
                <?php if ($pagination['current_page'] < $pagination['total_pages']): ?>
                <a href="?page=<?= $pagination['current_page'] + 1 ?>&search=<?= e($search) ?>" class="cs-page-btn"><i class="fas fa-chevron-right"></i></a>
                <?php endif; ?>
            </nav>
        </div>
        <?php endif; ?>
        <?php endif; ?>
    </div>
</div>
