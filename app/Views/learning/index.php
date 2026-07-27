<?php
/**
 * CyberShield — Learning Center (Tips Index)
 */
?>
<link href="<?= asset('css/home.css') ?>" rel="stylesheet">

<div class="container-fluid px-4 py-5">
    <div class="text-center mb-5" data-aos="fade-up">
        <div class="cs-section-badge"><i class="fas fa-book-open"></i> Knowledge Base</div>
        <h1 class="cs-section-heading">Security Learning Center</h1>
        <p class="cs-section-sub">Curated cybersecurity tips, guides, and tutorials to sharpen your skills</p>
    </div>

    <!-- Search & Filters -->
    <div class="cs-card p-3 mb-5" data-aos="fade-up">
        <form method="GET" action="<?= url('learn') ?>" class="d-flex gap-3 align-items-center flex-wrap" role="search" aria-label="Search learning content">
            <div class="flex-fill" style="min-width:200px;">
                <div class="cs-input-group">
                    <i class="fas fa-search cs-input-icon"></i>
                    <input type="search" name="search" class="cs-input" placeholder="Search tips and guides..." value="<?= e($filters['search'] ?? '') ?>" id="learnSearch">
                </div>
            </div>
            <select name="category" class="cs-select" style="width:auto;" aria-label="Category">
                <option value="">All Categories</option>
                <?php foreach ($categories as $cat): ?>
                <option value="<?= $cat['id'] ?>" <?= ($filters['category'] ?? '') == $cat['id'] ? 'selected' : '' ?>><?= e($cat['name']) ?></option>
                <?php endforeach; ?>
            </select>
            <select name="type" class="cs-select" style="width:auto;" aria-label="Content type">
                <option value="">All Types</option>
                <option value="tip" <?= ($filters['type'] ?? '') === 'tip' ? 'selected' : '' ?>>Tips</option>
                <option value="guide" <?= ($filters['type'] ?? '') === 'guide' ? 'selected' : '' ?>>Guides</option>
                <option value="tutorial" <?= ($filters['type'] ?? '') === 'tutorial' ? 'selected' : '' ?>>Tutorials</option>
                <option value="news" <?= ($filters['type'] ?? '') === 'news' ? 'selected' : '' ?>>News</option>
                <option value="tool" <?= ($filters['type'] ?? '') === 'tool' ? 'selected' : '' ?>>Tools</option>
            </select>
            <select name="difficulty" class="cs-select" style="width:auto;" aria-label="Difficulty level">
                <option value="">Any Level</option>
                <option value="beginner" <?= ($filters['difficulty'] ?? '') === 'beginner' ? 'selected' : '' ?>>Beginner</option>
                <option value="intermediate" <?= ($filters['difficulty'] ?? '') === 'intermediate' ? 'selected' : '' ?>>Intermediate</option>
                <option value="advanced" <?= ($filters['difficulty'] ?? '') === 'advanced' ? 'selected' : '' ?>>Advanced</option>
            </select>
            <button type="submit" class="cs-btn-primary" style="padding:10px 22px;font-size:0.875rem;">
                <i class="fas fa-filter"></i> Filter
            </button>
        </form>
    </div>

    <!-- Featured Tip (if exists) -->
    <?php if ($featured_tip ?? null): ?>
    <div class="cs-card mb-5 p-0 overflow-hidden" style="background:linear-gradient(135deg,rgba(99,102,241,0.1) 0%,rgba(139,92,246,0.05) 100%);" data-aos="fade-up">
        <div class="row g-0">
            <div class="col-md-8 p-4 p-md-5">
                <div class="cs-section-badge mb-3"><i class="fas fa-star"></i> Featured</div>
                <h2 style="font-size:1.4rem;font-weight:800;color:var(--cs-text-100);margin-bottom:12px;"><?= e($featured_tip['title']) ?></h2>
                <p style="color:var(--cs-text-400);font-size:0.9rem;line-height:1.7;margin-bottom:20px;"><?= e(substr(strip_tags($featured_tip['content']), 0, 220)) ?>...</p>
                <div class="d-flex gap-3 align-items-center flex-wrap">
                    <a href="<?= url('learn/' . $featured_tip['id']) ?>" class="cs-btn-primary" style="font-size:0.875rem;padding:10px 22px;">
                        <i class="fas fa-book-reader"></i> Read Full Guide
                    </a>
                    <span style="font-size:0.8rem;color:var(--cs-text-500);"><i class="fas fa-clock me-1"></i><?= $featured_tip['read_time'] ?> min read</span>
                    <span style="font-size:0.8rem;color:var(--cs-text-500);">👁️ <?= number_format($featured_tip['views']) ?> views</span>
                </div>
            </div>
            <div class="col-md-4 d-none d-md-flex align-items-center justify-content-center p-4" style="font-size:6rem;opacity:0.4;">
                <i class="fas <?= e($featured_tip['icon'] ?? 'fa-lightbulb') ?>" style="color:<?= e($featured_tip['color'] ?? 'var(--cs-primary-l)') ?>;"></i>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <!-- Tips Grid -->
    <?php if (empty($tips)): ?>
    <div class="text-center py-5">
        <i class="fas fa-search" style="font-size:3rem;color:rgba(99,102,241,0.2);margin-bottom:16px;display:block;"></i>
        <h3 style="color:var(--cs-text-400);">Nothing found</h3>
        <p style="color:var(--cs-text-500);">Try adjusting your search or filters.</p>
    </div>
    <?php else: ?>
    <div class="row row-cols-1 row-cols-md-2 row-cols-xl-3 g-4">
        <?php foreach ($tips as $i => $tip): ?>
        <div class="col" data-aos="fade-up" data-aos-delay="<?= ($i % 6) * 60 ?>">
            <div class="cs-tip-card h-100 d-flex flex-column">
                <div class="d-flex gap-3 mb-3">
                    <div class="cs-tip-card-icon" style="background:<?= e($tip['color'] ?? '#6366f1') ?>22;color:<?= e($tip['color'] ?? '#6366f1') ?>;width:48px;height:48px;flex-shrink:0;">
                        <i class="fas <?= e($tip['icon'] ?? 'fa-lightbulb') ?>"></i>
                    </div>
                    <div>
                        <div class="cs-tip-card-type" style="color:<?= e($tip['color'] ?? '#6366f1') ?>;"><?= ucfirst($tip['tip_type'] ?? 'tip') ?></div>
                        <div class="cs-badge-pill cs-badge-primary" style="font-size:0.65rem;"><?= e($tip['category_name'] ?? 'General') ?></div>
                    </div>
                </div>
                <h3 class="cs-tip-card-title" style="flex:1;"><?= e($tip['title']) ?></h3>
                <p class="cs-tip-card-excerpt"><?= e(substr(strip_tags($tip['content']), 0, 150)) ?>...</p>
                <div class="cs-tip-card-footer mt-auto" style="margin-top:16px!important;">
                    <span style="font-size:0.75rem;color:var(--cs-text-500);">
                        <i class="fas fa-clock me-1"></i><?= $tip['read_time'] ?? 3 ?> min
                        · 👁️ <?= number_format($tip['views']) ?>
                    </span>
                    <a href="<?= url('learn/' . $tip['id']) ?>" class="cs-btn-primary-sm" style="font-size:0.72rem;padding:5px 12px;" id="readTip<?= $tip['id'] ?>">
                        Read <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

    <!-- Pagination -->
    <?php if ($pagination['total_pages'] > 1): ?>
    <nav class="cs-pagination mt-5" role="navigation" aria-label="Learning content pagination">
        <?php if ($pagination['current_page'] > 1): ?>
        <a href="?page=<?= $pagination['current_page'] - 1 ?>&<?= http_build_query(array_filter($filters)) ?>" class="cs-page-btn" aria-label="Previous page"><i class="fas fa-chevron-left"></i></a>
        <?php endif; ?>
        <?php for ($p = max(1, $pagination['current_page'] - 2); $p <= min($pagination['total_pages'], $pagination['current_page'] + 2); $p++): ?>
        <a href="?page=<?= $p ?>&<?= http_build_query(array_filter($filters)) ?>" class="cs-page-btn <?= $p === $pagination['current_page'] ? 'active' : '' ?>" <?= $p === $pagination['current_page'] ? 'aria-current="page"' : '' ?>><?= $p ?></a>
        <?php endfor; ?>
        <?php if ($pagination['current_page'] < $pagination['total_pages']): ?>
        <a href="?page=<?= $pagination['current_page'] + 1 ?>&<?= http_build_query(array_filter($filters)) ?>" class="cs-page-btn" aria-label="Next page"><i class="fas fa-chevron-right"></i></a>
        <?php endif; ?>
    </nav>
    <?php endif; ?>
    <?php endif; ?>
</div>
