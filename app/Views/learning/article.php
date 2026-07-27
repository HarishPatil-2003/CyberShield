<?php
/**
 * CyberShield — Learning Article View
 */
$tip = $tip ?? [];
$isBookmarked = (bool)($tip['is_bookmarked'] ?? false);
$isLiked      = (bool)($tip['is_liked'] ?? false);
?>
<link href="<?= asset('css/home.css') ?>" rel="stylesheet">
<style>
.cs-article-body { font-size: 1.1rem; line-height: 1.8; color: var(--cs-text-300); }
.cs-article-body h2 { font-size: 1.5rem; font-weight: 800; color: var(--cs-text-100); margin: 36px 0 16px; }
.cs-article-body h3 { font-size: 1.2rem; font-weight: 700; color: var(--cs-text-200); margin: 28px 0 12px; }
.cs-article-body p { margin-bottom: 24px; }
.cs-article-body ul, .cs-article-body ol { margin-bottom: 24px; padding-left: 20px; }
.cs-article-body li { margin-bottom: 8px; }
.cs-article-body blockquote { background: rgba(99,102,241,0.08); border-left: 4px solid var(--cs-primary); padding: 16px 20px; border-radius: 0 8px 8px 0; margin-bottom: 24px; font-style: italic; }
.cs-article-body pre { background: rgba(0,0,0,0.4); border: 1px solid var(--cs-glass-border); padding: 16px; border-radius: 8px; font-family: var(--font-mono); font-size: 0.9rem; overflow-x: auto; margin-bottom: 24px; }
.cs-action-btn { display: inline-flex; align-items: center; gap: 8px; background: rgba(255,255,255,0.04); border: 1px solid var(--cs-glass-border); padding: 8px 18px; border-radius: 25px; color: var(--cs-text-300); cursor: pointer; transition: var(--cs-transition); font-weight: 500; font-size: 0.85rem; }
.cs-action-btn:hover { background: rgba(99,102,241,0.12); color: var(--cs-primary-l); border-color: var(--cs-primary); }
.cs-action-btn.active { background: var(--cs-primary); color: #fff; border-color: var(--cs-primary); }
</style>

<div class="container px-4 py-5" style="max-width: 960px;">
    <!-- Breadcrumbs -->
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb" style="background:none;padding:0;margin:0;">
            <li class="breadcrumb-item"><a href="<?= url('learn') ?>" style="color:var(--cs-primary-l);text-decoration:none;">Learning Center</a></li>
            <li class="breadcrumb-item active" aria-current="page" style="color:var(--cs-text-500);"><?= e($tip['category_name'] ?? 'General') ?></li>
        </ol>
    </nav>

    <!-- Article Header -->
    <header class="mb-5" data-aos="fade-up">
        <div class="d-flex align-items-center gap-2 mb-3">
            <span class="cs-badge-pill cs-badge-primary"><?= ucfirst($tip['tip_type'] ?? 'Tip') ?></span>
            <span class="cs-badge-pill <?= e($tip['difficulty']) ?>"><?= ucfirst($tip['difficulty']) ?></span>
            <span style="font-size:0.8rem;color:var(--cs-text-500);margin-left:auto;"><i class="fas fa-clock me-1"></i><?= $tip['read_time'] ?? 3 ?> min read</span>
        </div>

        <h1 style="font-size:2.2rem;font-weight:900;color:var(--cs-text-100);line-height:1.2;margin-bottom:20px;"><?= e($tip['title']) ?></h1>

        <div class="d-flex align-items-center gap-3 flex-wrap border-bottom border-top py-3" style="border-color:rgba(255,255,255,0.06)!important;">
            <div class="d-flex align-items-center gap-2" style="font-size:0.85rem;color:var(--cs-text-400);">
                <i class="fas fa-user-circle"></i>
                <span>By CyberShield Security Team</span>
            </div>
            <div style="font-size:0.85rem;color:var(--cs-text-500);">·</div>
            <div style="font-size:0.85rem;color:var(--cs-text-500);">👁️ <?= number_format($tip['views'] ?? 0) ?> views</div>

            <!-- Bookmark and Like Buttons -->
            <div class="ms-md-auto d-flex gap-2">
                <button type="button" class="cs-action-btn <?= $isLiked ? 'active' : '' ?>" data-like="<?= $tip['id'] ?>" aria-label="Like this article">
                    <i class="fas fa-thumbs-up"></i> <span class="like-count"><?= $tip['likes'] ?? 0 ?></span> Likes
                </button>
                <button type="button" class="cs-action-btn <?= $isBookmarked ? 'active' : '' ?>" data-bookmark="<?= $tip['id'] ?>" data-content-type="tip" aria-label="Bookmark this article">
                    <i class="fas fa-bookmark"></i> <?= $isBookmarked ? 'Bookmarked' : 'Bookmark' ?>
                </button>
            </div>
        </div>
    </header>

    <!-- Article Content -->
    <article class="cs-card p-4 p-md-5 mb-5" data-aos="fade-up" data-aos-delay="100">
        <div class="cs-article-body">
            <?= $tip['content'] ?>
        </div>
    </article>

    <!-- Feedback / Bottom Bar -->
    <div class="cs-card p-4 text-center mb-5" style="background:rgba(99,102,241,0.05);">
        <h3 style="font-size:1.1rem;font-weight:700;color:var(--cs-text-100);margin-bottom:8px;">💡 Ready to test your knowledge?</h3>
        <p style="color:var(--cs-text-500);font-size:0.85rem;margin-bottom:20px;">Take a quiz on this topic to earn XP and certificates!</p>
        <a href="<?= url('quiz') ?>" class="cs-btn-primary"><i class="fas fa-brain"></i> Browse Quizzes</a>
    </div>
</div>
