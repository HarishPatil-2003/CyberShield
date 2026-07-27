<?php
/**
 * CyberShield — Quiz Listing View
 */
?>
<link href="<?= asset('css/home.css') ?>" rel="stylesheet">

<div class="container-fluid px-4 py-5">
    <!-- Header -->
    <div class="text-center mb-5" data-aos="fade-up">
        <div class="cs-section-badge"><i class="fas fa-brain"></i> Test Your Knowledge</div>
        <h1 class="cs-section-heading">Security Quizzes</h1>
        <p class="cs-section-sub">Challenge yourself with real-world cybersecurity scenarios</p>
    </div>

    <!-- Filter Bar -->
    <div class="cs-card p-3 mb-5" data-aos="fade-up">
        <form method="GET" action="<?= url('quiz') ?>" class="d-flex gap-3 align-items-center flex-wrap" role="search" aria-label="Filter quizzes">
            <div class="flex-fill" style="min-width:200px;">
                <div class="cs-input-group">
                    <i class="fas fa-search cs-input-icon"></i>
                    <input type="search" name="search" class="cs-input" placeholder="Search quizzes..." value="<?= e($filters['search'] ?? '') ?>">
                </div>
            </div>
            <select name="category" class="cs-select" style="width:auto;" aria-label="Filter by category">
                <option value="">All Categories</option>
                <?php foreach ($categories as $cat): ?>
                <option value="<?= $cat['id'] ?>" <?= ($filters['category'] ?? '') == $cat['id'] ? 'selected' : '' ?>><?= e($cat['name']) ?></option>
                <?php endforeach; ?>
            </select>
            <select name="difficulty" class="cs-select" style="width:auto;" aria-label="Filter by difficulty">
                <option value="">All Difficulties</option>
                <option value="beginner" <?= ($filters['difficulty'] ?? '') === 'beginner' ? 'selected' : '' ?>>Beginner</option>
                <option value="intermediate" <?= ($filters['difficulty'] ?? '') === 'intermediate' ? 'selected' : '' ?>>Intermediate</option>
                <option value="advanced" <?= ($filters['difficulty'] ?? '') === 'advanced' ? 'selected' : '' ?>>Advanced</option>
            </select>
            <button type="submit" class="cs-btn-primary" style="padding:10px 22px;font-size:0.875rem;">
                <i class="fas fa-filter"></i> Filter
            </button>
            <?php if (!empty($filters)): ?>
            <a href="<?= url('quiz') ?>" class="cs-btn-outline-sm">Clear</a>
            <?php endif; ?>
        </form>
    </div>

    <!-- Quiz Grid -->
    <?php if (empty($quizzes)): ?>
    <div class="text-center py-5">
        <i class="fas fa-search" style="font-size:3rem;color:rgba(99,102,241,0.2);margin-bottom:16px;display:block;"></i>
        <h3 style="color:var(--cs-text-400);">No quizzes found</h3>
        <p style="color:var(--cs-text-500);">Try different search terms or filters.</p>
        <a href="<?= url('quiz') ?>" class="cs-btn-primary mt-3"><i class="fas fa-times"></i> Clear Filters</a>
    </div>
    <?php else: ?>
    <div class="row row-cols-1 row-cols-md-2 row-cols-xl-3 g-4">
        <?php foreach ($quizzes as $i => $quiz): ?>
        <div class="col" data-aos="fade-up" data-aos-delay="<?= ($i % 6) * 60 ?>">
            <div class="cs-quiz-card" style="height:100%;display:flex;flex-direction:column;">
                <div class="cs-quiz-card-header" style="background:linear-gradient(135deg, <?= e($quiz['category_color'] ?? '#6366f1') ?>22 0%, transparent 100%);">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div class="cs-cat-icon" style="width:44px;height:44px;font-size:1.1rem;background:<?= e($quiz['category_color'] ?? '#6366f1') ?>22;color:<?= e($quiz['category_color'] ?? '#6366f1') ?>;">
                            <i class="fas <?= e($quiz['category_icon'] ?? 'fa-shield') ?>"></i>
                        </div>
                        <div class="d-flex flex-column gap-1 align-items-end">
                            <span class="cs-quiz-difficulty <?= e($quiz['difficulty']) ?>"><?= ucfirst($quiz['difficulty']) ?></span>
                            <?php if ($quiz['is_featured']): ?>
                            <span class="cs-badge-pill cs-badge-warning"><i class="fas fa-star me-1"></i>Featured</span>
                            <?php endif; ?>
                        </div>
                    </div>
                    <h2 class="cs-quiz-title"><?= e($quiz['title']) ?></h2>
                    <p class="cs-quiz-desc"><?= e($quiz['description'] ?? '') ?></p>
                </div>

                <div class="cs-quiz-card-body" style="flex:1;">
                    <div class="cs-quiz-meta">
                        <div class="cs-quiz-meta-item"><i class="fas fa-question-circle"></i><?= $quiz['question_count'] ?> Qs</div>
                        <div class="cs-quiz-meta-item"><i class="fas fa-clock"></i><?= gmdate('i', $quiz['time_limit']) ?> min</div>
                        <div class="cs-quiz-meta-item"><i class="fas fa-users"></i><?= number_format($quiz['attempt_count']) ?></div>
                        <div class="cs-quiz-meta-item"><i class="fas fa-star"></i><?= round($quiz['avg_score'] ?? 0) ?>%</div>
                    </div>

                    <!-- User's previous score if applicable -->
                    <?php if (!empty($quiz['user_best_score'])): ?>
                    <div class="mt-2" style="font-size:0.78rem;color:var(--cs-success);">
                        <i class="fas fa-check-circle me-1"></i>Your best: <?= round($quiz['user_best_score']) ?>%
                        <?= $quiz['user_passed'] ? ' · Passed ✓' : '' ?>
                    </div>
                    <?php endif; ?>
                </div>

                <div class="cs-quiz-cta">
                    <span style="font-size:0.8rem;color:var(--cs-text-500);">⚡ <?= $quiz['xp_reward'] ?> XP</span>
                    <a href="<?= url('quiz/' . $quiz['id'] . '/start') ?>" class="cs-btn-primary-sm" id="startQuiz<?= $quiz['id'] ?>">
                        <i class="fas fa-play"></i> <?= !empty($quiz['user_best_score']) ? 'Retake' : 'Start' ?>
                    </a>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

    <!-- Pagination -->
    <?php if ($pagination['total_pages'] > 1): ?>
    <nav class="cs-pagination mt-5" role="navigation" aria-label="Quiz list pagination">
        <?php if ($pagination['current_page'] > 1): ?>
        <a href="?page=<?= $pagination['current_page'] - 1 ?>&<?= http_build_query(array_filter($filters)) ?>" class="cs-page-btn" aria-label="Previous">
            <i class="fas fa-chevron-left"></i>
        </a>
        <?php endif; ?>

        <?php for ($p = max(1, $pagination['current_page'] - 2); $p <= min($pagination['total_pages'], $pagination['current_page'] + 2); $p++): ?>
        <a href="?page=<?= $p ?>&<?= http_build_query(array_filter($filters)) ?>"
           class="cs-page-btn <?= $p === $pagination['current_page'] ? 'active' : '' ?>"
           <?= $p === $pagination['current_page'] ? 'aria-current="page"' : '' ?>>
            <?= $p ?>
        </a>
        <?php endfor; ?>

        <?php if ($pagination['current_page'] < $pagination['total_pages']): ?>
        <a href="?page=<?= $pagination['current_page'] + 1 ?>&<?= http_build_query(array_filter($filters)) ?>" class="cs-page-btn" aria-label="Next">
            <i class="fas fa-chevron-right"></i>
        </a>
        <?php endif; ?>
    </nav>
    <?php endif; ?>
    <?php endif; ?>
</div>
