<?php
/**
 * CyberShield — Quiz Categories / Topics View
 */
$categories = $categories ?? [];
$activeCategory = $active_category ?? null;
$filteredQuizzes = $filtered_quizzes ?? [];
?>
<link href="<?= asset('css/home.css') ?>" rel="stylesheet">

<div class="container-fluid px-4 py-5">
    <?php if ($activeCategory): ?>
        <!-- Category Filter Mode -->
        <nav aria-label="breadcrumb" class="mb-4" data-aos="fade-up">
            <ol class="breadcrumb" style="background:none;padding:0;margin:0;">
                <li class="breadcrumb-item"><a href="<?= url('quiz') ?>" style="color:var(--cs-primary-l);text-decoration:none;">Quizzes</a></li>
                <li class="breadcrumb-item active" aria-current="page" style="color:var(--cs-text-500);"><?= e($activeCategory['name']) ?></li>
            </ol>
        </nav>

        <div class="d-flex align-items-center gap-3 mb-5" data-aos="fade-up">
            <div class="cs-cat-icon" style="width:60px;height:60px;font-size:1.5rem;margin-bottom:0;background:<?= e($activeCategory['color']) ?>22;color:<?= e($activeCategory['color']) ?>;flex-shrink:0;">
                <i class="fas <?= e($activeCategory['icon']) ?>"></i>
            </div>
            <div>
                <h1 style="font-size:1.8rem;font-weight:900;color:#fff;margin:0;"><?= e($activeCategory['name']) ?> Quizzes</h1>
                <p style="color:var(--cs-text-500);margin:4px 0 0;font-size:0.9rem;"><?= e($activeCategory['description']) ?></p>
            </div>
        </div>

        <!-- Filtered Quizzes Grid -->
        <?php if (empty($filteredQuizzes)): ?>
            <div class="text-center py-5" data-aos="fade-up">
                <i class="fas fa-brain" style="font-size:3rem;color:rgba(99,102,241,0.2);margin-bottom:16px;display:block;"></i>
                <h3 style="color:var(--cs-text-400);">No quizzes in this topic yet</h3>
                <p style="color:var(--cs-text-500);">Check back soon for threat awareness scenarios.</p>
                <a href="<?= url('quiz') ?>" class="cs-btn-primary mt-3"><i class="fas fa-arrow-left"></i> All Quizzes</a>
            </div>
        <?php else: ?>
            <div class="row row-cols-1 row-cols-md-2 row-cols-xl-3 g-4" data-aos="fade-up" data-aos-delay="50">
                <?php foreach ($filteredQuizzes as $i => $quiz): ?>
                <div class="col">
                    <div class="cs-quiz-card" style="height:100%;display:flex;flex-direction:column;">
                        <div class="cs-quiz-card-header" style="background:linear-gradient(135deg, <?= e($activeCategory['color']) ?>22 0%, transparent 100%);">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <span class="cs-quiz-difficulty <?= e($quiz['difficulty']) ?>"><?= ucfirst($quiz['difficulty']) ?></span>
                            </div>
                            <h2 class="cs-quiz-title"><?= e($quiz['title']) ?></h2>
                            <p class="cs-quiz-desc"><?= e($quiz['description'] ?? '') ?></p>
                        </div>
                        <div class="cs-quiz-card-body" style="flex:1;">
                            <div class="cs-quiz-meta">
                                <div class="cs-quiz-meta-item"><i class="fas fa-question-circle"></i><?= $quiz['question_count'] ?> Qs</div>
                                <div class="cs-quiz-meta-item"><i class="fas fa-clock"></i><?= gmdate('i', $quiz['time_limit']) ?> min</div>
                                <div class="cs-quiz-meta-item"><i class="fas fa-users"></i><?= number_format($quiz['attempt_count']) ?></div>
                            </div>
                        </div>
                        <div class="cs-quiz-cta">
                            <span style="font-size:0.8rem;color:var(--cs-text-500);">⚡ <?= $quiz['xp_reward'] ?> XP</span>
                            <a href="<?= url('quiz/' . $quiz['id'] . '/start') ?>" class="cs-btn-primary-sm">
                                <i class="fas fa-play"></i> Start
                            </a>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

    <?php else: ?>
        <!-- List Categories Mode -->
        <div class="text-center mb-5" data-aos="fade-up">
            <div class="cs-section-badge"><i class="fas fa-tags"></i> Select Topic</div>
            <h1 class="cs-section-heading">Browse Quiz Categories</h1>
            <p class="cs-section-sub">Choose a cybersecurity domain to start your training</p>
        </div>

        <div class="row row-cols-2 row-cols-md-3 row-cols-lg-4 g-3" data-aos="fade-up" data-aos-delay="50">
            <?php foreach ($categories as $cat): ?>
            <div class="col">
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
    <?php endif; ?>
</div>
