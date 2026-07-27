<?php
/**
 * CyberShield — Admin Add Question View
 */
$quizzes = $quizzes ?? [];
$categories = $categories ?? [];
?>
<link href="<?= asset('css/home.css') ?>" rel="stylesheet">

<div class="container px-4 py-5" style="max-width: 900px;">
    <div class="d-flex align-items-center justify-content-between mb-5">
        <div>
            <div class="cs-section-badge"><i class="fas fa-plus"></i> New Query</div>
            <h1 class="cs-section-heading mb-0">Add Question</h1>
        </div>
        <a href="<?= url('admin/questions') ?>" class="cs-btn-outline"><i class="fas fa-arrow-left"></i> Back to Pool</a>
    </div>

    <div class="cs-card">
        <form action="<?= url('admin/questions/store') ?>" method="POST" id="questionForm">
            <?= csrf_field() ?>

            <div class="row g-3">
                <div class="col-md-6">
                    <div class="cs-form-group">
                        <label class="cs-label" for="quiz_id">Target Quiz</label>
                        <select name="quiz_id" id="quiz_id" class="cs-select" required>
                            <option value="">Select Quiz</option>
                            <?php foreach ($quizzes as $q): ?>
                            <option value="<?= $q['id'] ?>" <?= ($quiz_id ?? 0) == $q['id'] ? 'selected' : '' ?>><?= e($q['title']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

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

                <div class="col-12">
                    <div class="cs-form-group">
                        <label class="cs-label" for="question_text">Question Text</label>
                        <textarea name="question_text" id="question_text" rows="4" class="cs-textarea" placeholder="Enter scenario description or question text here..." required></textarea>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="cs-form-group">
                        <label class="cs-label" for="question_type">Question Type</label>
                        <select name="question_type" id="question_type" class="cs-select" required>
                            <option value="single">Single Choice (Radio)</option>
                            <option value="multi">Multiple Choice (Checkbox)</option>
                        </select>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="cs-form-group">
                        <label class="cs-label" for="difficulty">Difficulty</label>
                        <select name="difficulty" id="difficulty" class="cs-select" required>
                            <option value="beginner">Beginner</option>
                            <option value="medium" selected>Medium</option>
                            <option value="advanced">Advanced</option>
                        </select>
                    </div>
                </div>

                <div class="col-md-2">
                    <div class="cs-form-group">
                        <label class="cs-label" for="points">Points</label>
                        <input type="number" name="points" id="points" class="cs-input" value="10" min="1" required>
                    </div>
                </div>

                <div class="col-md-2">
                    <div class="cs-form-group">
                        <label class="cs-label" for="risk_weight">Risk Weight</label>
                        <input type="number" name="risk_weight" id="risk_weight" class="cs-input" value="5" min="1" max="10" required>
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
                    <!-- Standard options (A, B, C, D) -->
                    <?php for ($i = 0; $i < 4; $i++): ?>
                    <div class="row g-2 align-items-center mb-3 option-row">
                        <div class="col-auto">
                            <input type="checkbox" name="is_correct[<?= $i ?>]" value="1" class="correct-chk" style="width:20px;height:20px;accent-color:var(--cs-success);cursor:pointer;" title="Mark as Correct">
                        </div>
                        <div class="col">
                            <input type="text" name="option_text[<?= $i ?>]" class="cs-input" placeholder="Option text..." required>
                        </div>
                        <div class="col-auto">
                            <button type="button" class="cs-btn-outline-sm remove-opt-btn" style="color:var(--cs-danger);border-color:rgba(239,68,68,0.2);padding:8px 12px;" onclick="this.closest('.option-row').remove()"><i class="fas fa-times"></i></button>
                        </div>
                    </div>
                    <?php endfor; ?>
                </div>
            </div>

            <div class="cs-form-group mb-4">
                <label class="cs-label" for="explanation">Explanation (Shown after attempt)</label>
                <textarea name="explanation" id="explanation" rows="3" class="cs-textarea" placeholder="Explain why the correct answers are right, and security best practices..."></textarea>
            </div>

            <div class="pt-3 border-top" style="border-color:rgba(255,255,255,0.06)!important;">
                <button type="submit" class="cs-btn-primary"><i class="fas fa-check-circle"></i> Save Question</button>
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
