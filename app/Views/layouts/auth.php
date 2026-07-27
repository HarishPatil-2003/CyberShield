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
</head>
<body class="cs-auth-body">

<!-- Animated Background -->
<div class="cs-auth-bg" aria-hidden="true">
    <div class="cs-auth-orb cs-orb-1"></div>
    <div class="cs-auth-orb cs-orb-2"></div>
    <div class="cs-auth-orb cs-orb-3"></div>
    <!-- Animated Grid -->
    <div class="cs-auth-grid"></div>
</div>

<!-- Auth Container -->
<div class="cs-auth-container">
    <!-- Left Panel (Branding) -->
    <div class="cs-auth-left d-none d-lg-flex">
        <div class="cs-auth-brand-panel">
            <a href="<?= url() ?>" class="cs-brand mb-4">
                <div class="cs-brand-icon"><i class="fas fa-shield-halved"></i></div>
                <div>
                    <span class="cs-brand-name">Cyber<span class="cs-brand-accent">Shield</span></span>
                    <span class="cs-brand-sub">AI Security Platform</span>
                </div>
            </a>

            <div class="cs-auth-features">
                <div class="cs-auth-feature">
                    <div class="cs-auth-feat-icon"><i class="fas fa-brain"></i></div>
                    <div>
                        <h6>AI-Powered Quizzes</h6>
                        <p>Scenario-based cybersecurity challenges adapted to your skill level</p>
                    </div>
                </div>
                <div class="cs-auth-feature">
                    <div class="cs-auth-feat-icon"><i class="fas fa-chart-line"></i></div>
                    <div>
                        <h6>Risk Analysis</h6>
                        <p>Real-time risk scoring with personalized recommendations</p>
                    </div>
                </div>
                <div class="cs-auth-feature">
                    <div class="cs-auth-feat-icon"><i class="fas fa-certificate"></i></div>
                    <div>
                        <h6>Verifiable Certificates</h6>
                        <p>Earn certificates with QR verification for your achievements</p>
                    </div>
                </div>
                <div class="cs-auth-feature">
                    <div class="cs-auth-feat-icon"><i class="fas fa-trophy"></i></div>
                    <div>
                        <h6>Leaderboards & Badges</h6>
                        <p>Compete globally and earn XP badges for mastering security</p>
                    </div>
                </div>
            </div>

            <!-- Stats -->
            <div class="cs-auth-stats">
                <div class="cs-auth-stat">
                    <div class="cs-auth-stat-num">50K+</div>
                    <div class="cs-auth-stat-label">Users Trained</div>
                </div>
                <div class="cs-auth-stat">
                    <div class="cs-auth-stat-num">500+</div>
                    <div class="cs-auth-stat-label">Questions</div>
                </div>
                <div class="cs-auth-stat">
                    <div class="cs-auth-stat-num">98%</div>
                    <div class="cs-auth-stat-label">Satisfaction</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Right Panel (Form) -->
    <div class="cs-auth-right">
        <div class="cs-auth-card">
            <!-- Mobile Logo -->
            <a href="<?= url() ?>" class="cs-brand cs-auth-mobile-brand d-flex d-lg-none mb-4">
                <div class="cs-brand-icon"><i class="fas fa-shield-halved"></i></div>
                <span class="cs-brand-name">Cyber<span class="cs-brand-accent">Shield</span></span>
            </a>

            <?php
            $flashTypes = ['success', 'error', 'warning', 'info'];
            foreach ($flashTypes as $type):
                $messages = Session::getFlash($type);
                foreach ($messages as $message):
                    $iconMap = ['success' => 'fa-check-circle', 'error' => 'fa-times-circle', 'warning' => 'fa-exclamation-triangle', 'info' => 'fa-info-circle'];
            ?>
            <div class="cs-flash cs-flash-<?= $type ?> mb-3" role="alert">
                <i class="fas <?= $iconMap[$type] ?>"></i>
                <span><?= $message ?></span>
            </div>
            <?php endforeach; endforeach; ?>

            <?= $content ?>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
window.CS = { url: '<?= APP_URL ?>', csrfToken: '<?= csrf_token() ?>' };
</script>
<script src="<?= asset('js/app.js') ?>"></script>
</body>
</html>
