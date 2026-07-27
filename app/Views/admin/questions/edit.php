<?php
/**
 * CyberShield — Admin Edit Question View
 */
$question = $question ?? [];
$quizzes = $quizzes ?? [];
$categories = $categories ?? [];
$options = $question['options'] ?? [];
?>
<link href="<?= asset('css/home.css') ?>" rel="stylesheet">

<div class="container px-4 py-5" style="max-width: 900px;">
    <div class="d-flex align-items-center justify-content-between mb-5">
        <div>
            <div class="cs-section-badge"><i class="fas fa-edit"></i> Edit Query</div>
            <h1 class="cs-section-heading mb-0">Edit Question</h1>
        </div>
        <a href="<?= url('admin/questions') ?>" class="cs-btn-outline"><i class="fas fa-arrow-left"></i> Back to Pool</a>
    </div>

    <div class="cs-card">
        <form action="<?= url('admin/questions/update/' . $question['id']) ?>" method="POST" id="questionForm">
            <?= csrf_field() ?>

            <div class="row g-3">
                <div class="col-md-6">
                    <div class="cs-form-group">
                        <label class="cs-label" for="quiz_id">Target Quiz</label>
                        <select name="quiz_id" id="quiz_id" class="cs-select" disabled>
                            <?php foreach ($quizzes as $q): ?>
                            <option value="<?= $q['id'] ?>" <?= $question['quiz_id'] == $q['id'] ? 'selected' : '' ?>><?= e($q['title']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="cs-form-group">
                        <label class="cs-label" for="category_id">Category</label>
                        <select name="category_id" id="category_id" class="cs-select" disabled>
                            <?php foreach ($categories as $cat): ?>
                            <option value="<?= $cat['id'] ?>" <?= $question['category_id'] == $cat['id'] ? 'selected' : '' ?>><?= e($cat['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div class="col-12">
                    <div class="cs-form-group">
                        <label class="cs-label" for="question_text">Question Text</label>
                        <textarea name="question_text" id="question_text" rows="4" class="cs-textarea" required><?= e($question['question_text']) ?></textarea>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="cs-form-group">
                        <label class="cs-label" for="question_type">Question Type</label>
                        <select name="question_type" id="question_type" class="cs-select" disabled>
                            <option value="single" <?= $question['question_type'] === 'single' ? 'selected' : '' ?>>Single Choice</option>
                            <option value="multi" <?= $question['question_type'] === 'multi' ? 'selected' : '' ?>>Multiple Choice</option>
                        </select>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="cs-form-group">
                        <label class="cs-label" for="difficulty">Difficulty</label>
                        <select name="difficulty" id="difficulty" class="cs-select" required>
                            <option value="beginner" <?= $question['difficulty'] === 'beginner' ? 'selected' : '' ?>>Beginner</option>
                            <option value="medium" <?= $question['difficulty'] === 'medium' ? 'selected' : '' ?>>Medium</option>
                            <option value="advanced" <?= $question['difficulty'] === 'advanced' ? 'selected' : '' ?>>Advanced</option>
                        </select>
                    </div>
                </div>

                <div class="col-md-2">
                    <div class="cs-form-group">
                        <label class="cs-label" for="points">Points</label>
                        <input type="number" name="points" id="points" class="cs-input" value="<?= $question['points'] ?>" min="1" required>
                    </div>
                </div>

                <div class="col-md-2">
                    <div class="cs-form-group">
                        <label class="cs-label" for="risk_weight">Risk Weight</label>
                        <input type="number" name="risk_weight" id="risk_weight" class="cs-input" value="<?= $question['risk_weight'] ?>" min="1" max="10" required>
                    </div>
                </div>
            </div>

            <!-- Answer Options Panel -->
            <div class="my-4 p-4 rounded" style="background:rgba(255,255,255,0.02);border:1px solid var(--cs-glass-border);">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <h3 style="font-size:0.95rem;font-weight:800;color:#fff;margin:0;">Answer Options</h3>
                    <button type="button" class="cs-btn-outline-sm" id="addOptionBtn" style="padding:6px 12px;font-size:0.75rem;"><i class="fas fa-plus"></i> Add Choice</button>
                </div>
                <div id="optionsWrapper">
                    <?php foreach ($options as $i => $opt): ?>
                    <div class="row g-2 align-items-center mb-3 option-row">
                        <div class="col-auto">
                            <input type="checkbox" name="is_correct[<?= $i ?>]" value="1" class="correct-chk" style="width:20px;height:20px;accent-color:var(--cs-success);cursor:pointer;" <?= $opt['is_correct'] ? 'checked' : '' ?> title="Mark as Correct">
                        </div>
                        <div class="col">
                            <input type="text" name="option_text[<?= $i ?>]" class="cs-input" value="<?= e($opt['option_text']) ?>" required>
                        </div>
                        <div class="col-auto">
                            <button type="button" class="cs-btn-outline-sm remove-opt-btn" style="color:var(--cs-danger);border-color:rgba(239,68,68,0.2);padding:8px 12px;" onclick="this.closest('.option-row').remove()"><i class="fas fa-times"></i></button>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="cs-form-group">
                <label class="cs-label" for="explanation">Explanation</label>
                <textarea name="explanation" id="explanation" rows="3" class="cs-textarea"><?= e($question['explanation']) ?></textarea>
            </div>

            <div class="cs-form-group mb-4">
                <label class="cs-label" for="is_active">Status</label>
                <select name="is_active" id="is_active" class="cs-select">
                    <option value="1" <?= $question['is_active'] ? 'selected' : '' ?>>Active</option>
                    <option value="0" <?= !$question['is_active'] ? 'selected' : '' ?>>Inactive</option>
                </select>
            </div>

            <div class="pt-3 border-top" style="border-color:rgba(255,255,255,0.06)!important;">
                <button type="submit" class="cs-btn-primary"><i class="fas fa-save"></i> Save Changes</button>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const wrapper = document.getElementById('optionsWrapper');
    const addBtn  = document.getElementById('addOptionBtn');

    addBtn.addEventListener('click', function() {
        const index = wrapper.querySelectorAll('.option-row').length;
        const div = document.createElement('div');
        div.className = 'row g-2 align-items-center mb-3 option-row';
        div.innerHTML = `
            <div class="col-auto">
                <input type="checkbox" name="is_correct[\${index}]" value="1" class="correct-chk" style="width:20px;height:20px;accent-color:var(--cs-success);cursor:pointer;">
            </div>
            <div class="col">
                <input type="text" name="option_text[\${index}]" class="cs-input" placeholder="Option text..." required>
            </div>
            <div class="col-auto">
                <button type="button" class="cs-btn-outline-sm remove-opt-btn" style="color:var(--cs-danger);border-color:rgba(239,68,68,0.2);padding:8px 12px;"><i class="fas fa-times"></i></button>
            </div>
        `;
        div.querySelector('.remove-opt-btn').addEventListener('click', () => div.remove());
        wrapper.appendChild(div);
    });
});
</script>
