<?php
/**
 * CyberShield — Admin Create Quiz View
 */
$categories = $categories ?? [];
?>
<link href="<?= asset('css/home.css') ?>" rel="stylesheet">

<div class="container px-4 py-5" style="max-width: 800px;">
    <div class="d-flex align-items-center justify-content-between mb-5">
        <div>
            <div class="cs-section-badge"><i class="fas fa-plus"></i> New Exam</div>
            <h1 class="cs-section-heading mb-0">Create Quiz</h1>
        </div>
        <a href="<?= url('admin/quizzes') ?>" class="cs-btn-outline"><i class="fas fa-arrow-left"></i> Back to List</a>
    </div>

    <div class="cs-card">
        <form action="<?= url('admin/quizzes/store') ?>" method="POST">
            <?= csrf_field() ?>

            <div class="cs-form-group">
                <label class="cs-label" for="title">Quiz Title</label>
                <input type="text" name="title" id="title" class="cs-input" placeholder="e.g. Advanced Phishing Detection Scenarios" required>
            </div>

            <div class="cs-form-group">
                <label class="cs-label" for="description">Description</label>
                <textarea name="description" id="description" rows="3" class="cs-textarea" placeholder="Provide a brief summary of what this quiz covers..." required></textarea>
            </div>

            <div class="row g-3">
                <div class="col-md-6">
                    <div class="cs-form-group">
                        <label class="cs-label" for="category_id">Category</label>
                        <select name="category_id" id="category_id" class="cs-select" required>
                            <option value="">Select Category</option>
                            <?php foreach ($categories as $cat): ?>
                            <option value="<?= $cat['id'] ?>"><?= e($cat['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="cs-form-group">
                        <label class="cs-label" for="difficulty">Difficulty</label>
                        <select name="difficulty" id="difficulty" class="cs-select" required>
                            <option value="beginner">Beginner</option>
                            <option value="intermediate" selected>Intermediate</option>
                            <option value="advanced">Advanced</option>
                        </select>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="cs-form-group">
                        <label class="cs-label" for="time_limit">Time Limit (Seconds)</label>
                        <input type="number" name="time_limit" id="time_limit" class="cs-input" value="600" min="30" required>
                        <small style="color:var(--cs-text-500);">Default: 600s (10 minutes)</small>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="cs-form-group">
                        <label class="cs-label" for="pass_score">Min Pass Score (%)</label>
                        <input type="number" name="pass_score" id="pass_score" class="cs-input" value="60" min="10" max="100" required>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="cs-form-group">
                        <label class="cs-label" for="xp_reward">XP Reward</label>
                        <input type="number" name="xp_reward" id="xp_reward" class="cs-input" value="100" min="10" required>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="cs-form-group">
                        <label class="cs-label" for="attempts_allowed">Attempts Allowed</label>
                        <input type="number" name="attempts_allowed" id="attempts_allowed" class="cs-input" value="0" min="0" required>
                        <small style="color:var(--cs-text-500);">0 = Unlimited attempts</small>
                    </div>
                </div>

                <div class="col-12">
                    <div class="d-flex align-items-center gap-3 p-3 rounded" style="background:rgba(255,255,255,0.02);border:1px solid rgba(255,255,255,0.04);">
                        <div style="flex:1;">
                            <div style="font-weight:700;font-size:0.875rem;color:#fff;">Show Correct Answers After Attempt</div>
                            <div style="font-size:0.75rem;color:var(--cs-text-500);">If enabled, students will see correct answers and explanations on the result page.</div>
                        </div>
                        <div class="form-check form-switch">
                            <input type="hidden" name="show_answers" value="0">
                            <input class="form-check-input" type="checkbox" name="show_answers" id="showAnswersSwitch" value="1" checked style="width:40px;height:20px;cursor:pointer;">
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-4 pt-3 border-top" style="border-color:rgba(255,255,255,0.06)!important;">
                <button type="submit" class="cs-btn-primary"><i class="fas fa-check-circle"></i> Create & Continue</button>
            </div>
        </form>
    </div>
</div>
