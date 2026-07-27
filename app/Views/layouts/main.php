<!DOCTYPE html>
<html lang="en" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?= e(setting('site_tagline', 'AI Powered Cybersecurity Awareness Quiz & Learning Portal')) ?>">
    <meta name="theme-color" content="#0f172a">
    <title><?= e($title ?? setting('site_name', 'CyberShield')) ?></title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&family=JetBrains+Mono:wght@400;600&display=swap" rel="stylesheet">
    <!-- AOS Animations -->
    <link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">
    <!-- Animate.css -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" rel="stylesheet">
    <!-- App CSS -->
    <link href="<?= asset('css/app.css') ?>" rel="stylesheet">
</head>
<body class="cs-body">

<!-- Animated Background Particles -->
<div class="cs-bg-particles" aria-hidden="true">
    <div class="cs-particle"></div>
    <div class="cs-particle"></div>
    <div class="cs-particle"></div>
    <div class="cs-particle"></div>
    <div class="cs-particle"></div>
</div>

<!-- Navigation -->
<nav class="navbar navbar-expand-lg cs-navbar" id="mainNav" role="navigation" aria-label="Main navigation">
    <div class="container-fluid px-4">
        <!-- Brand -->
        <a class="navbar-brand cs-brand" href="<?= url() ?>" aria-label="CyberShield Home">
            <div class="cs-brand-icon">
                <i class="fas fa-shield-halved"></i>
            </div>
            <div class="cs-brand-text">
                <span class="cs-brand-name">Cyber<span class="cs-brand-accent">Shield</span></span>
                <span class="cs-brand-sub">AI Security Platform</span>
            </div>
        </a>

        <button class="navbar-toggler cs-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarMain" aria-controls="navbarMain" aria-expanded="false"
                aria-label="Toggle navigation">
            <span class="cs-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarMain">
            <ul class="navbar-nav mx-auto gap-1">
                <li class="nav-item">
                    <a class="nav-link cs-nav-link <?= active_route(url()) ?>" href="<?= url() ?>">
                        <i class="fas fa-home me-1"></i> Home
                    </a>
                </li>
                <?php if (is_auth()): ?>
                <li class="nav-item">
                    <a class="nav-link cs-nav-link <?= active_route(url('dashboard')) ?>" href="<?= url('dashboard') ?>">
                        <i class="fas fa-tachometer-alt me-1"></i> Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link cs-nav-link <?= active_route_prefix(url('quiz')) ?>" href="<?= url('quiz') ?>">
                        <i class="fas fa-brain me-1"></i> Quizzes
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link cs-nav-link <?= active_route_prefix(url('learn')) ?>" href="<?= url('learn') ?>">
                        <i class="fas fa-book-open me-1"></i> Learn
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link cs-nav-link <?= active_route(url('leaderboard')) ?>" href="<?= url('leaderboard') ?>">
                        <i class="fas fa-trophy me-1"></i> Leaderboard
                    </a>
                </li>
                <?php endif; ?>
            </ul>

            <!-- Right Side -->
            <div class="d-flex align-items-center gap-3">
                <!-- Global Search -->
                <div class="cs-search-wrapper d-none d-lg-flex">
                    <div class="cs-search-input-wrap">
                        <i class="fas fa-search cs-search-icon"></i>
                        <input type="text" class="cs-search-input" id="globalSearch" placeholder="Search quizzes, tips..." autocomplete="off" aria-label="Global search">
                        <div class="cs-search-results" id="searchResults" role="listbox" aria-label="Search results"></div>
                    </div>
                </div>

                <?php if (is_auth()):
                    $user        = current_user();
                    $notifModel  = new \stdClass();
                ?>
                <!-- Notifications Bell -->
                <div class="position-relative">
                    <button class="cs-icon-btn" id="notifBell" aria-label="Notifications" title="Notifications">
                        <i class="fas fa-bell"></i>
                        <?php
                        try {
                            require_once APP_PATH . '/Models/Notification.php';
                            $unread = (new Notification())->getUnreadCount((int)Session::get('user_id'));
                        } catch(Exception $e) { $unread = 0; }
                        ?>
                        <?php if ($unread > 0): ?>
                        <span class="cs-notif-badge" aria-label="<?= $unread ?> unread notifications"><?= $unread > 9 ? '9+' : $unread ?></span>
                        <?php endif; ?>
                    </button>
                    <!-- Notification Dropdown -->
                    <div class="cs-notif-panel" id="notifPanel" role="dialog" aria-label="Notifications panel">
                        <div class="cs-notif-header">
                            <span>Notifications</span>
                            <button class="cs-notif-mark-all" id="markAllRead" aria-label="Mark all as read">Mark all read</button>
                        </div>
                        <div class="cs-notif-list" id="notifList">
                            <div class="cs-notif-loading"><i class="fas fa-circle-notch fa-spin"></i></div>
                        </div>
                        <div class="cs-notif-footer">
                            <a href="<?= url('notifications') ?>">View all notifications</a>
                        </div>
                    </div>
                </div>

                <!-- User Dropdown -->
                <div class="dropdown">
                    <button class="cs-user-btn dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false" aria-label="User menu">
                        <img src="<?= avatar_url($user['avatar'] ?? 'default.png') ?>" alt="<?= e($user['username'] ?? '') ?>" class="cs-user-avatar" width="36" height="36">
                        <div class="cs-user-info d-none d-lg-block">
                            <span class="cs-user-name"><?= e($user['full_name'] ?: $user['username'] ?? 'User') ?></span>
                            <span class="cs-user-xp">⚡ <?= number_format($user['xp'] ?? 0) ?> XP</span>
                        </div>
                        <i class="fas fa-chevron-down ms-1 cs-dropdown-arrow"></i>
                    </button>
                    <ul class="dropdown-menu cs-dropdown-menu dropdown-menu-end">
                        <li class="cs-dd-header">
                            <div class="cs-dd-user-info">
                                <img src="<?= avatar_url($user['avatar'] ?? 'default.png') ?>" alt="avatar" width="48" height="48">
                                <div>
                                    <div class="fw-600"><?= e($user['full_name'] ?: $user['username'] ?? '') ?></div>
                                    <div class="text-muted-sm">Level <?= $user['level'] ?? 1 ?> · <?= number_format($user['xp'] ?? 0) ?> XP</div>
                                </div>
                            </div>
                        </li>
                        <li><hr class="cs-dd-divider"></li>
                        <li><a class="dropdown-item cs-dd-item" href="<?= url('profile') ?>"><i class="fas fa-user"></i> My Profile</a></li>
                        <li><a class="dropdown-item cs-dd-item" href="<?= url('dashboard') ?>"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
                        <li><a class="dropdown-item cs-dd-item" href="<?= url('results') ?>"><i class="fas fa-chart-line"></i> My Results</a></li>
                        <li><a class="dropdown-item cs-dd-item" href="<?= url('learn/bookmarks') ?>"><i class="fas fa-bookmark"></i> Bookmarks</a></li>
                        <li><a class="dropdown-item cs-dd-item" href="<?= url('profile/settings') ?>"><i class="fas fa-cog"></i> Settings</a></li>
                        <?php if (is_admin()): ?>
                        <li><hr class="cs-dd-divider"></li>
                        <li><a class="dropdown-item cs-dd-item cs-dd-admin" href="<?= url('admin') ?>"><i class="fas fa-shield-halved"></i> Admin Panel</a></li>
                        <?php endif; ?>
                        <li><hr class="cs-dd-divider"></li>
                        <li><a class="dropdown-item cs-dd-item cs-dd-logout" href="<?= url('logout') ?>"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
                    </ul>
                </div>

                <?php else: ?>
                <a href="<?= url('login') ?>" class="btn cs-btn-outline-sm">
                    <i class="fas fa-sign-in-alt me-1"></i> Login
                </a>
                <a href="<?= url('register') ?>" class="btn cs-btn-primary-sm">
                    <i class="fas fa-user-plus me-1"></i> Get Started
                </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>

<!-- Flash Messages -->
<?php
$flashTypes = ['success', 'error', 'warning', 'info'];
foreach ($flashTypes as $type):
    $messages = Session::getFlash($type);
    foreach ($messages as $message):
        $iconMap = ['success' => 'fa-check-circle', 'error' => 'fa-times-circle', 'warning' => 'fa-exclamation-triangle', 'info' => 'fa-info-circle'];
?>
<div class="cs-flash cs-flash-<?= $type ?> animate__animated animate__slideInDown" role="alert">
    <i class="fas <?= $iconMap[$type] ?>"></i>
    <span><?= $message ?></span>
    <button class="cs-flash-close" onclick="this.closest('.cs-flash').remove()" aria-label="Close"><i class="fas fa-times"></i></button>
</div>
<?php endforeach; endforeach; ?>

<!-- Main Content -->
<main id="main-content" role="main">
    <?= $content ?>
</main>

<!-- Footer -->
<footer class="cs-footer" role="contentinfo">
    <div class="container-fluid px-4">
        <div class="row g-5">
            <div class="col-lg-4">
                <div class="cs-footer-brand mb-4">
                    <div class="cs-brand-icon me-2">
                        <i class="fas fa-shield-halved"></i>
                    </div>
                    <span class="cs-brand-name">Cyber<span class="cs-brand-accent">Shield</span></span>
                </div>
                <p class="cs-footer-desc">
                    The most advanced AI-powered cybersecurity awareness platform. Train, learn, and stay protected in the digital world.
                </p>
                <div class="cs-footer-social">
                    <a href="#" class="cs-social-link" aria-label="Twitter"><i class="fab fa-twitter"></i></a>
                    <a href="#" class="cs-social-link" aria-label="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
                    <a href="#" class="cs-social-link" aria-label="GitHub"><i class="fab fa-github"></i></a>
                    <a href="#" class="cs-social-link" aria-label="YouTube"><i class="fab fa-youtube"></i></a>
                </div>
            </div>
            <div class="col-sm-6 col-lg-2">
                <h6 class="cs-footer-heading">Platform</h6>
                <ul class="cs-footer-links">
                    <li><a href="<?= url('quiz') ?>">Quizzes</a></li>
                    <li><a href="<?= url('learn') ?>">Learning Center</a></li>
                    <li><a href="<?= url('leaderboard') ?>">Leaderboard</a></li>
                    <li><a href="<?= url('dashboard') ?>">Dashboard</a></li>
                </ul>
            </div>
            <div class="col-sm-6 col-lg-2">
                <h6 class="cs-footer-heading">Resources</h6>
                <ul class="cs-footer-links">
                    <li><a href="<?= url('learn') ?>">Security Tips</a></li>
                    <li><a href="<?= url('quiz') ?>">Practice Tests</a></li>
                    <li><a href="<?= url('verify') ?>">Verify Certificate</a></li>
                    <li><a href="<?= url('about') ?>">About Us</a></li>
                </ul>
            </div>
            <div class="col-lg-4">
                <h6 class="cs-footer-heading">Stay Cyber Safe</h6>
                <p class="text-muted mb-3">Get weekly cybersecurity tips delivered to your inbox.</p>
                <form class="cs-newsletter-form" id="footerNewsletter">
                    <?= csrf_field() ?>
                    <div class="cs-newsletter-wrap">
                        <input type="email" name="email" class="cs-newsletter-input" placeholder="Enter your email" required aria-label="Email for newsletter">
                        <button type="submit" class="cs-newsletter-btn" aria-label="Subscribe">
                            <i class="fas fa-paper-plane"></i>
                        </button>
                    </div>
                </form>
            </div>
        </div>
        <hr class="cs-footer-divider mt-5">
        <div class="row align-items-center py-3">
            <div class="col-md-6 text-center text-md-start">
                <p class="cs-footer-copy mb-0">
                    © <?= date('Y') ?> <?= e(setting('site_name', 'CyberShield')) ?>. All rights reserved.
                </p>
            </div>
            <div class="col-md-6 text-center text-md-end mt-2 mt-md-0">
                <span class="cs-footer-badge"><i class="fas fa-shield-alt me-1"></i> Secured with 🛡️</span>
            </div>
        </div>
    </div>
</footer>

<!-- Toast Container -->
<div class="cs-toast-container" id="toastContainer" aria-live="polite" aria-label="Notifications"></div>

<!-- Back to Top -->
<button class="cs-back-top" id="backToTop" aria-label="Back to top">
    <i class="fas fa-chevron-up"></i>
</button>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
<script>
    // Global config
    window.CS = {
        url:       '<?= APP_URL ?>',
        csrfToken: '<?= csrf_token() ?>',
        userId:    <?= Session::get('user_id', 0) ?>,
        isAuth:    <?= is_auth() ? 'true' : 'false' ?>,
    };
</script>
<script src="<?= asset('js/app.js') ?>"></script>
</body>
</html>
