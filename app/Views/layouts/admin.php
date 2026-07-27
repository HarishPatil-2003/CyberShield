<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($title ?? 'CyberShield') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="<?= asset('css/app.css') ?>" rel="stylesheet">
    <link href="<?= asset('css/admin.css') ?>" rel="stylesheet">
</head>
<body class="cs-body cs-admin-body">

<!-- Admin Sidebar -->
<div class="cs-admin-wrapper">
    <aside class="cs-sidebar" id="adminSidebar" role="navigation" aria-label="Admin navigation">
        <div class="cs-sidebar-header">
            <a href="<?= url('admin') ?>" class="cs-brand">
                <div class="cs-brand-icon"><i class="fas fa-shield-halved"></i></div>
                <div>
                    <span class="cs-brand-name">Cyber<span class="cs-brand-accent">Shield</span></span>
                    <span class="cs-brand-sub">Admin Panel</span>
                </div>
            </a>
        </div>

        <nav class="cs-sidebar-nav">
            <div class="cs-nav-group">
                <span class="cs-nav-label">Overview</span>
                <a href="<?= url('admin') ?>" class="cs-nav-item <?= active_route(url('admin')) ?>">
                    <i class="fas fa-tachometer-alt"></i> <span>Dashboard</span>
                </a>
                <a href="<?= url('admin/reports') ?>" class="cs-nav-item <?= active_route_prefix(url('admin/reports')) ?>">
                    <i class="fas fa-chart-bar"></i> <span>Reports</span>
                </a>
            </div>

            <div class="cs-nav-group">
                <span class="cs-nav-label">Content</span>
                <a href="<?= url('admin/quizzes') ?>" class="cs-nav-item <?= active_route_prefix(url('admin/quizzes')) ?>">
                    <i class="fas fa-brain"></i> <span>Quizzes</span>
                </a>
                <a href="<?= url('admin/questions') ?>" class="cs-nav-item <?= active_route_prefix(url('admin/questions')) ?>">
                    <i class="fas fa-question-circle"></i> <span>Questions</span>
                </a>
                <a href="<?= url('admin/categories') ?>" class="cs-nav-item <?= active_route_prefix(url('admin/categories')) ?>">
                    <i class="fas fa-tags"></i> <span>Categories</span>
                </a>
                <a href="<?= url('admin/tips') ?>" class="cs-nav-item <?= active_route_prefix(url('admin/tips')) ?>">
                    <i class="fas fa-lightbulb"></i> <span>Learning Tips</span>
                </a>
            </div>

            <div class="cs-nav-group">
                <span class="cs-nav-label">Users</span>
                <a href="<?= url('admin/users') ?>" class="cs-nav-item <?= active_route_prefix(url('admin/users')) ?>">
                    <i class="fas fa-users"></i> <span>Users</span>
                </a>
                <a href="<?= url('admin/badges') ?>" class="cs-nav-item <?= active_route_prefix(url('admin/badges')) ?>">
                    <i class="fas fa-medal"></i> <span>Badges</span>
                </a>
            </div>

            <div class="cs-nav-group">
                <span class="cs-nav-label">System</span>
                <a href="<?= url('admin/settings') ?>" class="cs-nav-item <?= active_route(url('admin/settings')) ?>">
                    <i class="fas fa-cog"></i> <span>Settings</span>
                </a>
                <a href="<?= url('admin/reports/backup') ?>" class="cs-nav-item">
                    <i class="fas fa-database"></i> <span>Backup DB</span>
                </a>
                <a href="<?= url() ?>" class="cs-nav-item" target="_blank">
                    <i class="fas fa-external-link-alt"></i> <span>View Site</span>
                </a>
            </div>
        </nav>

        <!-- Sidebar User Info -->
        <div class="cs-sidebar-user">
            <?php $user = current_user(); ?>
            <img src="<?= avatar_url($user['avatar'] ?? 'default.png') ?>" alt="avatar" width="36" height="36">
            <div>
                <div class="fw-600 text-sm"><?= e($user['full_name'] ?: $user['username'] ?? 'Admin') ?></div>
                <div class="text-xs text-muted">Administrator</div>
            </div>
            <a href="<?= url('logout') ?>" class="cs-sidebar-logout" title="Logout" aria-label="Logout">
                <i class="fas fa-sign-out-alt"></i>
            </a>
        </div>
    </aside>

    <!-- Main Admin Content -->
    <div class="cs-admin-main">
        <!-- Admin Top Bar -->
        <header class="cs-admin-topbar">
            <button class="cs-sidebar-toggle" id="sidebarToggle" aria-label="Toggle sidebar">
                <i class="fas fa-bars"></i>
            </button>

            <div class="cs-admin-breadcrumb">
                <a href="<?= url('admin') ?>">Admin</a>
                <?php if (isset($breadcrumbs)):
                    foreach ($breadcrumbs as $label => $href): ?>
                    <span>/</span>
                    <?php if ($href): ?><a href="<?= $href ?>"><?= e($label) ?></a>
                    <?php else: ?><span class="active"><?= e($label) ?></span><?php endif; ?>
                <?php endforeach; endif; ?>
            </div>

            <div class="ms-auto d-flex align-items-center gap-3">
                <span class="text-muted text-sm d-none d-md-block"><?= date('D, d M Y') ?></span>
                <a href="<?= url('dashboard') ?>" class="btn btn-sm cs-btn-outline">
                    <i class="fas fa-user me-1"></i> My Account
                </a>
            </div>
        </header>

        <!-- Flash Messages -->
        <?php
        $flashTypes = ['success', 'error', 'warning', 'info'];
        foreach ($flashTypes as $type):
            $messages = Session::getFlash($type);
            foreach ($messages as $message):
                $iconMap = ['success' => 'fa-check-circle', 'error' => 'fa-times-circle', 'warning' => 'fa-exclamation-triangle', 'info' => 'fa-info-circle'];
        ?>
        <div class="cs-flash cs-flash-<?= $type ?> m-3" role="alert">
            <i class="fas <?= $iconMap[$type] ?>"></i>
            <span><?= $message ?></span>
            <button class="cs-flash-close" onclick="this.closest('.cs-flash').remove()" aria-label="Close"><i class="fas fa-times"></i></button>
        </div>
        <?php endforeach; endforeach; ?>

        <div class="cs-admin-content">
            <?= $content ?>
        </div>
    </div>
</div>

<!-- Toast Container -->
<div class="cs-toast-container" id="toastContainer" aria-live="polite"></div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
window.CS = {
    url: '<?= APP_URL ?>',
    csrfToken: '<?= csrf_token() ?>',
    userId: <?= Session::get('user_id', 0) ?>,
};
</script>
<script src="<?= asset('js/app.js') ?>"></script>
<script src="<?= asset('js/admin.js') ?>"></script>
</body>
</html>
