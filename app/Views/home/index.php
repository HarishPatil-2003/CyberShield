<?php
/**
 * CyberShield — Home Page View
 */

// Load home-specific CSS inline
?>
<link href="<?= asset('css/home.css') ?>" rel="stylesheet">

<!-- ─── Hero Section ─────────────────────────────────────────── -->
<section class="cs-hero" id="hero">
    <div class="cs-hero-bg" aria-hidden="true"></div>
    <div class="container-fluid px-4 px-lg-5">
        <div class="row align-items-center g-5">
            <div class="col-lg-7" data-aos="fade-right">
                <div class="cs-hero-eyebrow">
                    <span class="cs-pulse-dot" aria-hidden="true"></span>
                    AI-Powered Cybersecurity Learning
                </div>

                <h1 class="cs-hero-title">
                    Master <span class="cs-title-gradient">Cyber Security</span><br>
                    Stay One Step Ahead
                </h1>

                <p class="cs-hero-desc">
                    Test your knowledge with real-world scenario-based quizzes, track your risk posture, earn certificates, and compete on global leaderboards — all in one premium platform.
                </p>

                <div class="cs-hero-actions">
                    <?php if (is_auth()): ?>
                    <a href="<?= url('quiz') ?>" class="cs-btn-primary">
                        <i class="fas fa-brain"></i> Take a Quiz Now
                    </a>
                    <a href="<?= url('dashboard') ?>" class="cs-btn-outline">
                        <i class="fas fa-tachometer-alt"></i> My Dashboard
                    </a>
                    <?php else: ?>
                    <a href="<?= url('register') ?>" class="cs-btn-primary" id="heroGetStarted">
                        <i class="fas fa-rocket"></i> Start Free Today
                    </a>
                    <a href="<?= url('login') ?>" class="cs-btn-outline">
                        <i class="fas fa-sign-in-alt"></i> Sign In
                    </a>
                    <?php endif; ?>
                </div>

                <!-- Platform Stats -->
                <div class="cs-hero-stats">
                    <div>
                        <span class="cs-hero-stat-num"><?= number_format($stats['users'] ?? 0) ?>+</span>
                        <span class="cs-hero-stat-label">Users Trained</span>
                    </div>
                    <div>
                        <span class="cs-hero-stat-num"><?= number_format($stats['quizzes'] ?? 0) ?>+</span>
                        <span class="cs-hero-stat-label">Quizzes</span>
                    </div>
                    <div>
                        <span class="cs-hero-stat-num"><?= number_format($stats['tips'] ?? 0) ?>+</span>
                        <span class="cs-hero-stat-label">Tips & Guides</span>
                    </div>
                    <div>
                        <span class="cs-hero-stat-num"><?= number_format($stats['results'] ?? 0) ?>+</span>
                        <span class="cs-hero-stat-label">Tests Completed</span>
                    </div>
                </div>
            </div>

            <!-- Hero Visual -->
            <div class="col-lg-5" data-aos="fade-left" data-aos-delay="200">
                <div class="cs-hero-visual" aria-hidden="true">
                    <!-- Floating chips -->
                    <div class="cs-hero-chip">
                        <i class="fas fa-shield-alt"></i> Risk Score: Low ✓
                    </div>
                    <div class="cs-hero-chip">
                        <i class="fas fa-trophy"></i> +250 XP Earned!
                    </div>
                    <div class="cs-hero-chip">
                        <i class="fas fa-certificate"></i> Certificate Issued
                    </div>
                    <div class="cs-hero-chip">
                        <i class="fas fa-medal"></i> Badge Unlocked
                    </div>
                    <!-- Shield Icon -->
                    <div class="cs-hero-shield" role="img" aria-label="Shield icon representing cybersecurity">
                        <i class="fas fa-shield-halved"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ─── Categories Section ────────────────────────────────────── -->
<section class="cs-section" id="categories" aria-labelledby="categoriesHeading">
    <div class="container-fluid px-4 px-lg-5">
        <div class="text-center mb-5" data-aos="fade-up">
            <div class="cs-section-badge"><i class="fas fa-tags"></i> Topics</div>
            <h2 class="cs-section-heading" id="categoriesHeading">Explore Security Domains</h2>
            <p class="cs-section-sub">From phishing to cryptography — master every aspect of modern cybersecurity</p>
        </div>

        <div class="row row-cols-2 row-cols-md-3 row-cols-lg-4 g-3">
            <?php foreach ($categories as $i => $cat): ?>
            <div class="col" data-aos="fade-up" data-aos-delay="<?= $i * 50 ?>">
                <a href="<?= url('quiz/category/' . $cat['slug']) ?>" class="cs-category-card" aria-label="<?= e($cat['name']) ?> — <?= $cat['quiz_count'] ?> quizzes">
                    <div class="cs-cat-icon" style="background: <?= e($cat['color']) ?>22; color: <?= e($cat['color']) ?>;">
                        <i class="fas <?= e($cat['icon']) ?>"></i>
                    </div>
                    <div class="cs-cat-name"><?= e($cat['name']) ?></div>
                    <div class="cs-cat-desc"><?= e($cat['description'] ?? '') ?></div>
                    <div class="cs-cat-meta">
                        <span class="cs-cat-count"><i class="fas fa-brain me-1"></i><?= $cat['quiz_count'] ?> quizzes</span>
                        <span class="cs-badge-pill cs-badge-primary"><?= ucfirst($cat['difficulty'] ?? 'beginner') ?></span>
                    </div>
                </a>
            </div>
            <?php endforeach; ?>
        </div>

        <div class="text-center mt-5" data-aos="fade-up">
            <a href="<?= url('quiz') ?>" class="cs-btn-primary">
                <i class="fas fa-arrow-right"></i> View All Quizzes
            </a>
        </div>
    </div>
</section>

<!-- ─── Popular Quizzes ───────────────────────────────────────── -->
<?php if (!empty($popular_quizzes)): ?>
<section class="cs-section cs-section-alt" id="popular" aria-labelledby="popularHeading">
    <div class="container-fluid px-4 px-lg-5">
        <div class="d-flex align-items-center justify-content-between mb-4" data-aos="fade-up">
            <div>
                <div class="cs-section-badge"><i class="fas fa-fire"></i> Hot Right Now</div>
                <h2 class="cs-section-heading mb-0" id="popularHeading">Popular Quizzes</h2>
            </div>
            <a href="<?= url('quiz') ?>" class="cs-btn-outline d-none d-md-flex">View All <i class="fas fa-arrow-right"></i></a>
        </div>

        <div class="row row-cols-1 row-cols-md-2 row-cols-xl-3 g-4">
            <?php foreach ($popular_quizzes as $i => $quiz): ?>
            <div class="col" data-aos="fade-up" data-aos-delay="<?= $i * 75 ?>">
                <a href="<?= url('quiz/' . $quiz['id'] . '/start') ?>" class="cs-quiz-card">
                    <div class="cs-quiz-card-header" style="background: linear-gradient(135deg, <?= e($quiz['category_color']) ?>22 0%, transparent 100%);">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div class="cs-cat-icon" style="width:44px;height:44px;font-size:1.1rem;background:<?= e($quiz['category_color']) ?>22;color:<?= e($quiz['category_color']) ?>;">
                                <i class="fas <?= e($quiz['category_icon']) ?>"></i>
                            </div>
                            <span class="cs-quiz-difficulty <?= e($quiz['difficulty']) ?>"><?= ucfirst($quiz['difficulty']) ?></span>
                        </div>
                        <h3 class="cs-quiz-title"><?= e($quiz['title']) ?></h3>
                    </div>
                    <div class="cs-quiz-card-body">
                        <p class="cs-quiz-desc"><?= e($quiz['description'] ?? '') ?></p>
                        <div class="cs-quiz-meta">
                            <div class="cs-quiz-meta-item"><i class="fas fa-question-circle"></i><?= $quiz['question_count'] ?> Questions</div>
                            <div class="cs-quiz-meta-item"><i class="fas fa-clock"></i><?= gmdate('i', $quiz['time_limit']) ?> min</div>
                            <div class="cs-quiz-meta-item"><i class="fas fa-users"></i><?= number_format($quiz['attempt_count']) ?></div>
                        </div>
                    </div>
                    <div class="cs-quiz-cta">
                        <span style="font-size:0.8rem;color:var(--cs-text-500);">⚡ <?= $quiz['xp_reward'] ?> XP Reward</span>
                        <span class="cs-btn-primary-sm"><i class="fas fa-play"></i> Start</span>
                    </div>
                </a>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- ─── Features ──────────────────────────────────────────────── -->
<section class="cs-section" id="features" aria-labelledby="featuresHeading">
    <div class="container-fluid px-4 px-lg-5">
        <div class="row align-items-center g-5">
            <div class="col-lg-5" data-aos="fade-right">
                <div class="cs-section-badge"><i class="fas fa-star"></i> Why CyberShield?</div>
                <h2 class="cs-section-heading" id="featuresHeading">
                    The Ultimate Cybersecurity Learning Experience
                </h2>
                <p class="cs-section-sub">
                    Built for individuals, teams, and organizations who take digital security seriously.
                </p>

                <div class="d-flex flex-column gap-3">
                    <div class="cs-feature-item">
                        <div class="cs-feature-icon"><i class="fas fa-brain"></i></div>
                        <div>
                            <div class="cs-feature-title">Scenario-Based Quizzes</div>
                            <div class="cs-feature-desc">Real-world attack scenarios test your decision-making under pressure — not just theory.</div>
                        </div>
                    </div>
                    <div class="cs-feature-item">
                        <div class="cs-feature-icon"><i class="fas fa-shield-alt"></i></div>
                        <div>
                            <div class="cs-feature-title">AI Risk Analysis</div>
                            <div class="cs-feature-desc">Every quiz produces a personalized risk profile with actionable security recommendations.</div>
                        </div>
                    </div>
                    <div class="cs-feature-item">
                        <div class="cs-feature-icon"><i class="fas fa-certificate"></i></div>
                        <div>
                            <div class="cs-feature-title">Blockchain-Verified Certificates</div>
                            <div class="cs-feature-desc">Earn certificates with QR codes that employers can verify instantly — no fakes.</div>
                        </div>
                    </div>
                    <div class="cs-feature-item">
                        <div class="cs-feature-icon"><i class="fas fa-trophy"></i></div>
                        <div>
                            <div class="cs-feature-title">Global Leaderboards</div>
                            <div class="cs-feature-desc">Compete against security professionals worldwide and climb the XP rankings.</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-7" data-aos="fade-left">
                <!-- Dashboard Preview Mockup -->
                <div class="cs-card p-4">
                    <div class="d-flex align-items-center gap-3 mb-4">
                        <div class="cs-brand-icon"><i class="fas fa-shield-halved"></i></div>
                        <div>
                            <div class="fw-600 text-sm">Security Dashboard</div>
                            <div class="text-muted-sm">Last updated: Just now</div>
                        </div>
                        <div class="ms-auto">
                            <span class="cs-badge-pill cs-badge-success"><i class="fas fa-circle"></i> Live</span>
                        </div>
                    </div>

                    <!-- Mini Stats -->
                    <div class="row g-3 mb-4">
                        <div class="col-3">
                            <div class="cs-stat-card p-3 text-center">
                                <div class="fw-800" style="font-size:1.3rem;color:var(--cs-primary-l)">87%</div>
                                <div class="text-xs text-muted mt-1">Avg Score</div>
                            </div>
                        </div>
                        <div class="col-3">
                            <div class="cs-stat-card p-3 text-center">
                                <div class="fw-800" style="font-size:1.3rem;color:var(--cs-success)">12</div>
                                <div class="text-xs text-muted mt-1">Quizzes</div>
                            </div>
                        </div>
                        <div class="col-3">
                            <div class="cs-stat-card p-3 text-center">
                                <div class="fw-800" style="font-size:1.3rem;color:var(--cs-warning)">1,450</div>
                                <div class="text-xs text-muted mt-1">XP</div>
                            </div>
                        </div>
                        <div class="col-3">
                            <div class="cs-stat-card p-3 text-center">
                                <div class="fw-800" style="font-size:1.3rem;color:#6ee7b7">Low</div>
                                <div class="text-xs text-muted mt-1">Risk</div>
                            </div>
                        </div>
                    </div>

                    <!-- Risk Chart Placeholder -->
                    <div style="height:120px;background:rgba(99,102,241,0.05);border-radius:12px;display:flex;align-items:center;justify-content:center;border:1px solid var(--cs-glass-border);">
                        <canvas id="heroChart" height="100"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ─── Featured Tips ─────────────────────────────────────────── -->
<?php if (!empty($featured_tips)): ?>
<section class="cs-section cs-section-alt" id="tips" aria-labelledby="tipsHeading">
    <div class="container-fluid px-4 px-lg-5">
        <div class="d-flex align-items-center justify-content-between mb-4" data-aos="fade-up">
            <div>
                <div class="cs-section-badge"><i class="fas fa-lightbulb"></i> Knowledge Base</div>
                <h2 class="cs-section-heading mb-0" id="tipsHeading">Featured Security Tips</h2>
            </div>
            <a href="<?= url('learn') ?>" class="cs-btn-outline d-none d-md-flex">Explore All <i class="fas fa-arrow-right"></i></a>
        </div>

        <div class="row row-cols-1 row-cols-md-3 g-4">
            <?php foreach ($featured_tips as $i => $tip): ?>
            <div class="col" data-aos="fade-up" data-aos-delay="<?= $i * 100 ?>">
                <a href="<?= url('learn/' . $tip['id']) ?>" style="text-decoration:none;color:inherit;">
                    <div class="cs-tip-card">
                        <div class="cs-tip-card-icon" style="background:<?= e($tip['color'] ?? '#6366f1') ?>22;color:<?= e($tip['color'] ?? '#6366f1') ?>;">
                            <i class="fas <?= e($tip['icon'] ?? 'fa-lightbulb') ?>"></i>
                        </div>
                        <div class="cs-tip-card-type" style="color:<?= e($tip['color'] ?? '#6366f1') ?>;"><?= ucfirst($tip['tip_type'] ?? 'tip') ?></div>
                        <div class="cs-tip-card-title"><?= e($tip['title']) ?></div>
                        <div class="cs-tip-card-excerpt"><?= e(strip_tags($tip['content'])) ?></div>
                        <div class="cs-tip-card-footer">
                            <span><i class="fas fa-clock me-1"></i><?= $tip['read_time'] ?? 3 ?> min read</span>
                            <span class="cs-badge-pill cs-badge-primary"><?= e($tip['category_name'] ?? 'General') ?></span>
                        </div>
                    </div>
                </a>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- ─── CTA Banner ────────────────────────────────────────────── -->
<section class="cs-section" id="cta" aria-labelledby="ctaHeading">
    <div class="container-fluid px-4 px-lg-5">
        <div class="cs-cta-banner" data-aos="zoom-in">
            <div class="cs-section-badge mb-3"><i class="fas fa-rocket"></i> Get Protected Today</div>
            <h2 class="cs-cta-title" id="ctaHeading">
                Start Your Cybersecurity Journey Now
            </h2>
            <p class="cs-cta-sub">
                Join thousands of professionals who trust CyberShield for their security awareness training.
            </p>
            <?php if (is_auth()): ?>
            <a href="<?= url('quiz') ?>" class="cs-btn-primary" style="font-size:1rem;padding:14px 36px;">
                <i class="fas fa-brain"></i> Take Your Next Quiz
            </a>
            <?php else: ?>
            <div class="d-flex gap-3 justify-content-center flex-wrap">
                <a href="<?= url('register') ?>" class="cs-btn-primary" style="font-size:1rem;padding:14px 36px;" id="ctaRegister">
                    <i class="fas fa-user-plus"></i> Create Free Account
                </a>
                <a href="<?= url('verify') ?>" class="cs-btn-outline" style="font-size:1rem;padding:14px 36px;">
                    <i class="fas fa-certificate"></i> Verify a Certificate
                </a>
            </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- Hero Chart init -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const ctx = document.getElementById('heroChart');
    if (ctx) {
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
                datasets: [{
                    label: 'Score',
                    data: [55, 68, 72, 80, 85, 87],
                    borderColor: '#6366f1',
                    backgroundColor: 'rgba(99,102,241,0.1)',
                    fill: true,
                    tension: 0.4,
                    borderWidth: 2,
                    pointBackgroundColor: '#6366f1',
                    pointRadius: 3,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    x: { display: false },
                    y: { display: false }
                }
            }
        });
    }
});
</script>
