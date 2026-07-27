<?php
/**
 * CyberShield — Bookmarks View
 */
?>
<link href="<?= asset('css/home.css') ?>" rel="stylesheet">

<div class="container px-4 py-5">
    <div class="text-center mb-5" data-aos="fade-up">
        <div class="cs-section-badge"><i class="fas fa-bookmark"></i> Favorites</div>
        <h1 class="cs-section-heading">My Bookmarked Guides</h1>
        <p class="cs-section-sub">Easily access the security guides and tips you have saved</p>
    </div>

    <?php if (empty($bookmarks)): ?>
    <div class="text-center py-5" data-aos="fade-up">
        <i class="fas fa-bookmark" style="font-size:3rem;color:rgba(99,102,241,0.2);margin-bottom:16px;display:block;"></i>
        <h3 style="color:var(--cs-text-400);">No bookmarks yet</h3>
        <p style="color:var(--cs-text-500);">Bookmark articles in the Learning Center to see them here.</p>
        <a href="<?= url('learn') ?>" class="cs-btn-primary mt-3"><i class="fas fa-book-open"></i> Go to Learning Center</a>
    </div>
    <?php else: ?>
    <div class="row row-cols-1 row-cols-md-2 row-cols-xl-3 g-4">
        <?php foreach ($bookmarks as $i => $bm): ?>
        <div class="col" data-aos="fade-up" data-aos-delay="<?= $i * 60 ?>">
            <div class="cs-tip-card h-100 d-flex flex-column" id="bookmark-card-<?= $bm['content_id'] ?>">
                <div class="d-flex gap-3 mb-3">
                    <div class="cs-tip-card-icon" style="background:<?= e($bm['color'] ?? '#6366f1') ?>22;color:<?= e($bm['color'] ?? '#6366f1') ?>;width:48px;height:48px;flex-shrink:0;">
                        <i class="fas <?= e($bm['icon'] ?? 'fa-lightbulb') ?>"></i>
                    </div>
                    <div>
                        <div class="cs-tip-card-type" style="color:<?= e($bm['color'] ?? '#6366f1') ?>;"><?= ucfirst($bm['tip_type'] ?? 'tip') ?></div>
                        <span class="cs-badge-pill cs-badge-primary" style="font-size:0.65rem;"><?= ucfirst($bm['difficulty'] ?? 'beginner') ?></span>
                    </div>
                </div>
                <h3 class="cs-tip-card-title"><?= e($bm['title']) ?></h3>
                <p class="cs-tip-card-excerpt"><?= e(substr(strip_tags($bm['content']), 0, 120)) ?>...</p>
                <div class="cs-tip-card-footer mt-auto" style="margin-top:16px!important;">
                    <span style="font-size:0.75rem;color:var(--cs-text-500);"><i class="fas fa-clock me-1"></i><?= $bm['read_time'] ?? 3 ?> min read</span>
                    <div class="d-flex gap-2">
                        <button type="button" class="cs-btn-outline-sm p-2" data-bookmark="<?= $bm['content_id'] ?>" data-content-type="tip" aria-label="Remove Bookmark" style="width:34px;height:34px;display:grid;place-items:center;">
                            <i class="fas fa-bookmark" style="color:var(--cs-primary-l);"></i>
                        </button>
                        <a href="<?= url('learn/' . $bm['content_id']) ?>" class="cs-btn-primary-sm" style="font-size:0.72rem;padding:5px 12px;">
                            Read <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Listen for bookmark toggle clicks to remove cards dynamically on bookmarks page
    document.querySelectorAll('[data-bookmark]').forEach(btn => {
        btn.addEventListener('click', function() {
            const cardId = 'bookmark-card-' + this.dataset.bookmark;
            const card = document.getElementById(cardId);
            if (card) {
                card.style.opacity = '0';
                card.style.transform = 'translateY(10px)';
                setTimeout(() => {
                    card.closest('.col').remove();
                    if (document.querySelectorAll('.cs-tip-card').length === 0) {
                        window.location.reload();
                    }
                }, 300);
            }
        });
    });
});
</script>
