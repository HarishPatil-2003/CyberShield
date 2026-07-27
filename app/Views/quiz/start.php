<?php
/**
 * CyberShield — Quiz Start View
 */
$quiz = $quiz ?? [];
$attemptCount = $attempt_count ?? 0;
$maxAttempts = $max_attempts ?? 0;
$canAttempt = $can_attempt ?? true;
?>
<link href="<?= asset('css/home.css') ?>" rel="stylesheet">

<div class="container px-4 py-5" style="max-width: 800px;">
    <!-- Breadcrumbs -->
    <nav aria-label="breadcrumb" class="mb-4" data-aos="fade-up">
        <ol class="breadcrumb" style="background:none;padding:0;margin:0;">
            <li class="breadcrumb-item"><a href="<?= url('quiz') ?>" style="color:var(--cs-primary-l);text-decoration:none;">Quizzes</a></li>
            <li class="breadcrumb-item active" aria-current="page" style="color:var(--cs-text-500);"><?= e($quiz['title']) ?></li>
        </ol>
    </nav>

    <!-- Start Quiz Details Card -->
    <div class="cs-card p-4 p-md-5" data-aos="fade-up" data-aos-delay="50">
        <div class="d-flex justify-content-between align-items-start mb-4">
            <div class="cs-cat-icon" style="width:56px;height:56px;font-size:1.3rem;background:<?= e($quiz['category_color'] ?? '#6366f1') ?>22;color:<?= e($quiz['category_color'] ?? '#6366f1') ?>;margin:0;">
                <i class="fas <?= e($quiz['category_icon'] ?? 'fa-shield') ?>"></i>
            </div>
            <span class="cs-quiz-difficulty <?= e($quiz['difficulty']) ?>"><?= ucfirst($quiz['difficulty']) ?></span>
        </div>

        <h1 style="font-size:1.8rem;font-weight:900;color:#fff;line-height:1.3;margin-bottom:12px;"><?= e($quiz['title']) ?></h1>
        <p style="color:var(--cs-text-400);font-size:0.95rem;line-height:1.7;margin-bottom:32px;"><?= e($quiz['description']) ?></p>

        <!-- Quiz Information Grid -->
        <div class="row g-3 mb-4">
            <div class="col-6 col-sm-3">
                <div class="p-3 rounded text-center" style="background:rgba(255,255,255,0.02);border:1px solid rgba(255,255,255,0.04);">
                    <div style="font-size:1.4rem;font-weight:800;color:var(--cs-primary-l);"><?= $quiz['question_count'] ?></div>
                    <div style="font-size:0.75rem;color:var(--cs-text-500);text-transform:uppercase;margin-top:2px;">Questions</div>
                </div>
            </div>
            <div class="col-6 col-sm-3">
                <div class="p-3 rounded text-center" style="background:rgba(255,255,255,0.02);border:1px solid rgba(255,255,255,0.04);">
                    <div style="font-size:1.4rem;font-weight:800;color:var(--cs-success);"><?= gmdate('i', $quiz['time_limit']) ?></div>
                    <div style="font-size:0.75rem;color:var(--cs-text-500);text-transform:uppercase;margin-top:2px;">Minutes</div>
                </div>
            </div>
            <div class="col-6 col-sm-3">
                <div class="p-3 rounded text-center" style="background:rgba(255,255,255,0.02);border:1px solid rgba(255,255,255,0.04);">
                    <div style="font-size:1.4rem;font-weight:800;color:var(--cs-warning);"><?= $quiz['pass_score'] ?>%</div>
                    <div style="font-size:0.75rem;color:var(--cs-text-500);text-transform:uppercase;margin-top:2px;">Passing Score</div>
                </div>
            </div>
            <div class="col-6 col-sm-3">
                <div class="p-3 rounded text-center" style="background:rgba(255,255,255,0.02);border:1px solid rgba(255,255,255,0.04);">
                    <div style="font-size:1.4rem;font-weight:800;color:#fff;">⚡ <?= $quiz['xp_reward'] ?></div>
                    <div style="font-size:0.75rem;color:var(--cs-text-500);text-transform:uppercase;margin-top:2px;">XP Reward</div>
                </div>
            </div>
        </div>

        <!-- Exam Rules -->
        <div class="p-4 rounded-3 mb-4" style="background:rgba(99,102,241,0.05);border:1px solid var(--cs-glass-border);">
            <h3 style="font-size:0.95rem;font-weight:800;color:#fff;margin-bottom:12px;"><i class="fas fa-clipboard-check me-2" style="color:var(--cs-primary-l);"></i>Assessment Rules</h3>
            <ul style="font-size:0.85rem;color:var(--cs-text-400);line-height:1.6;margin:0;padding-left:20px;">
                <li>The timer will run continuously once you click start. Leaving the page does not pause the exam.</li>
                <li>Ensure you have a stable internet connection. Quizzes submitted after the time limit automatically grade correct options.</li>
                <li>Your attempt counts: <strong><?= $attemptCount ?></strong> out of <strong><?= $maxAttempts ?: 'Unlimited' ?></strong> attempts.</li>
            </ul>
        </div>

        <!-- Actions -->
        <form action="<?= url('quiz/' . $quiz['id'] . '/begin') ?>" method="POST" class="d-flex justify-content-center">
            <?= csrf_field() ?>
            <?php if ($canAttempt): ?>
                <button type="submit" class="cs-btn-primary" style="font-size:1rem;padding:14px 40px;" id="startBtn">
                    <i class="fas fa-play"></i> Begin Quiz Assessment
                </button>
            <?php else: ?>
                <button type="button" class="cs-btn-primary" disabled style="font-size:1rem;padding:14px 40px;background:rgba(255,255,255,0.05);color:var(--cs-text-500);box-shadow:none;">
                    <i class="fas fa-lock"></i> Max Attempts Reached
                </button>
            <?php endif; ?>
        </form>
    </div>
</div>
