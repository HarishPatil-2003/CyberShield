<?php
/**
 * CyberShield — Video Lecture View
 */
$video = $video ?? [];
?>
<link href="<?= asset('css/home.css') ?>" rel="stylesheet">

<div class="container px-4 py-5" style="max-width: 960px;">
    <!-- Breadcrumbs -->
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb" style="background:none;padding:0;margin:0;">
            <li class="breadcrumb-item"><a href="<?= url('learn') ?>" style="color:var(--cs-primary-l);text-decoration:none;">Learning Center</a></li>
            <li class="breadcrumb-item active" aria-current="page" style="color:var(--cs-text-500);"><?= e($video['category_name'] ?? 'General') ?></li>
        </ol>
    </nav>

    <!-- Video Header -->
    <div class="mb-4" data-aos="fade-up">
        <h1 style="font-size:1.8rem;font-weight:900;color:#fff;line-height:1.3;margin-bottom:12px;"><?= e($video['title']) ?></h1>
        <div style="font-size:0.85rem;color:var(--cs-text-500);">👁️ <?= number_format($video['views']) ?> views · Published by CyberShield</div>
    </div>

    <!-- Video Embed Canvas -->
    <div class="cs-card p-0 overflow-hidden mb-4" data-aos="fade-up" data-aos-delay="50">
        <div class="ratio ratio-16x9">
            <?php
            $embedUrl = $video['video_url'] ?? '';
            // Convert standard youtube link to embed url if needed
            if (str_contains($embedUrl, 'watch?v=')) {
                $embedUrl = str_replace('watch?v=', 'embed/', $embedUrl);
            }
            ?>
            <iframe src="<?= e($embedUrl) ?>" title="<?= e($video['title']) ?>" allowfullscreen style="border:0;" aria-label="Security Video Lecture"></iframe>
        </div>
    </div>

    <!-- Video Details / Description -->
    <div class="cs-card p-4 mb-5" data-aos="fade-up" data-aos-delay="100">
        <h3 style="font-size:1.05rem;font-weight:800;color:#fff;margin-bottom:16px;">Lecture Summary</h3>
        <p style="color:var(--cs-text-300);font-size:0.925rem;line-height:1.7;margin:0;"><?= nl2br(e($video['description'])) ?></p>
    </div>
</div>
