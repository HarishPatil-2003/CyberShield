<?php
/**
 * CyberShield — Quiz Take View (Full-Screen Exam Interface)
 */
$question   = $question ?? [];
$attempt    = $attempt ?? [];
$progress   = $progress ?? ['current' => 1, 'total' => 10];
$options    = $question['options'] ?? [];
$pct        = $progress['total'] > 0 ? round($progress['current'] / $progress['total'] * 100) : 0;
?>
<style>
.cs-quiz-take-body { background: var(--cs-bg-900); min-height: 100vh; padding-top: 0; }
.cs-quiz-header { position: sticky; top: 0; z-index: 100; background: rgba(15,23,42,0.95); backdrop-filter: blur(20px); border-bottom: 1px solid var(--cs-glass-border); padding: 16px 24px; }
.cs-quiz-progress { height: 6px; background: rgba(255,255,255,0.05); border-radius: 6px; overflow: hidden; }
.cs-quiz-progress-fill { height: 100%; background: var(--cs-grad-primary); border-radius: 6px; transition: width 0.5s ease; }
.cs-quiz-canvas { max-width: 860px; margin: 0 auto; padding: 40px 24px 120px; }
.cs-option-btn {
    width: 100%;
    display: flex;
    align-items: center;
    gap: 16px;
    padding: 18px 20px;
    background: rgba(255,255,255,0.03);
    border: 2px solid rgba(255,255,255,0.06);
    border-radius: 14px;
    color: var(--cs-text-300);
    font-family: var(--font-sans);
    font-size: 0.925rem;
    font-weight: 500;
    text-align: left;
    cursor: pointer;
    transition: all 0.2s ease;
    margin-bottom: 10px;
}
.cs-option-btn:hover { border-color: rgba(99,102,241,0.5); background: rgba(99,102,241,0.08); color: var(--cs-text-100); }
.cs-option-btn.selected { border-color: var(--cs-primary); background: rgba(99,102,241,0.15); color: var(--cs-text-100); }
.cs-option-btn.correct  { border-color: var(--cs-success); background: rgba(16,185,129,0.12); color: #6ee7b7; }
.cs-option-btn.wrong    { border-color: var(--cs-danger);  background: rgba(239,68,68,0.12);  color: #fca5a5; }
.cs-option-letter { width: 34px; height: 34px; border-radius: 8px; background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.08); display: grid; place-items: center; font-size: 0.8rem; font-weight: 700; flex-shrink: 0; }
.cs-quiz-nav { position: fixed; bottom: 0; left: 0; right: 0; z-index: 200; background: rgba(2,8,23,0.95); backdrop-filter: blur(20px); border-top: 1px solid var(--cs-glass-border); padding: 16px 32px; display: flex; justify-content: space-between; align-items: center; }
.cs-timer-warning { color: var(--cs-warning) !important; }
.cs-timer-danger  { color: var(--cs-danger) !important; animation: cs-blink 1s ease-in-out infinite; }
</style>

<!-- Header with Timer & Progress -->
<div class="cs-quiz-header">
    <div class="d-flex align-items-center gap-4 mb-3">
        <!-- Brand -->
        <a href="<?= url('quiz') ?>" class="cs-brand me-auto" aria-label="Exit quiz — back to quiz list">
            <div class="cs-brand-icon" style="width:34px;height:34px;font-size:0.9rem;"><i class="fas fa-shield-halved"></i></div>
            <span class="cs-brand-name" style="font-size:1rem;">Cyber<span class="cs-brand-accent">Shield</span></span>
        </a>

        <!-- Quiz Title -->
        <div class="text-center d-none d-md-block" style="font-size:0.85rem;font-weight:600;color:var(--cs-text-300);">
            <?= e($attempt['quiz_title'] ?? 'Quiz') ?>
        </div>

        <!-- Timer -->
        <div class="d-flex align-items-center gap-2 ms-auto" aria-live="polite" aria-label="Time remaining">
            <i class="fas fa-clock" style="color:var(--cs-text-500);font-size:0.85rem;"></i>
            <span id="quizTimer" style="font-family:var(--font-mono);font-size:1.2rem;font-weight:700;color:var(--cs-text-100);min-width:60px;text-align:center;">
                <?= gmdate('i:s', $time_remaining ?? 0) ?>
            </span>
        </div>

        <!-- Question Count -->
        <div style="font-size:0.85rem;color:var(--cs-text-500);white-space:nowrap;">
            <?= $progress['current'] ?> / <?= $progress['total'] ?>
        </div>
    </div>

    <!-- Progress Bar -->
    <div class="cs-quiz-progress" role="progressbar" aria-valuenow="<?= $pct ?>" aria-valuemin="0" aria-valuemax="100" aria-label="Quiz progress">
        <div class="cs-quiz-progress-fill" style="width:<?= $pct ?>%;"></div>
    </div>
</div>

<!-- Quiz Canvas -->
<div class="cs-quiz-canvas">
    <div id="questionContainer">
        <!-- Question Meta -->
        <div class="d-flex align-items-center gap-2 mb-3" style="font-size:0.8rem;color:var(--cs-text-500);">
            <span class="cs-badge-pill cs-badge-primary">Q<?= $progress['current'] ?></span>
            <?php if ($question['question_type'] === 'multi'): ?>
            <span class="cs-badge-pill" style="background:rgba(245,158,11,0.1);color:#fcd34d;border:1px solid rgba(245,158,11,0.3);">
                <i class="fas fa-check-double me-1"></i> Select all that apply
            </span>
            <?php endif; ?>
            <?php if (!empty($question['risk_weight']) && $question['risk_weight'] >= 8): ?>
            <span class="cs-badge-pill cs-badge-danger">
                <i class="fas fa-exclamation-circle me-1"></i> High Risk
            </span>
            <?php endif; ?>
            <span class="ms-auto">⚡ <?= $question['points'] ?? 10 ?> pts</span>
        </div>

        <!-- Question Text -->
        <h2 style="font-size:1.25rem;font-weight:700;color:var(--cs-text-100);line-height:1.6;margin-bottom:28px;">
            <?= nl2br(e($question['question_text'] ?? '')) ?>
        </h2>

        <!-- Options -->
        <div id="optionsContainer" role="group" aria-label="Answer options">
            <?php
            $letters = ['A', 'B', 'C', 'D', 'E'];
            foreach ($options as $i => $option):
            ?>
            <button type="button"
                    class="cs-option-btn"
                    data-option-id="<?= $option['id'] ?>"
                    data-question-id="<?= $question['id'] ?>"
                    id="option-<?= $option['id'] ?>"
                    aria-pressed="false">
                <span class="cs-option-letter"><?= $letters[$i] ?? ($i+1) ?></span>
                <span><?= e($option['option_text']) ?></span>
            </button>
            <?php endforeach; ?>
        </div>

        <!-- Feedback Panel (hidden initially) -->
        <div id="feedbackPanel" style="display:none;" role="alert" aria-live="polite">
            <div id="feedbackContent" class="p-4 rounded-3 mt-4" style="border:1px solid;"></div>
        </div>
    </div>
</div>

<!-- Navigation Bar -->
<div class="cs-quiz-nav">
    <div style="font-size:0.8rem;color:var(--cs-text-500);" id="skipNote">
        Press any option or skip to continue
    </div>
    <div class="d-flex gap-3 align-items-center">
        <button type="button" id="skipBtn" class="cs-btn-outline-sm" aria-label="Skip this question">
            Skip <i class="fas fa-forward"></i>
        </button>
        <button type="button" id="nextBtn" class="cs-btn-primary" disabled aria-label="Next question">
            Next <i class="fas fa-arrow-right"></i>
        </button>
    </div>
</div>

<!-- Submit Form (hidden) -->
<form method="POST" action="<?= url('quiz/submit') ?>" id="submitForm" style="display:none;">
    <?= csrf_field() ?>
    <input type="hidden" name="attempt_id" value="<?= $attempt_id ?>">
</form>

<script>
(function() {
    const attemptId   = <?= (int)($attempt_id ?? 0) ?>;
    const questionId  = <?= (int)($question['id'] ?? 0) ?>;
    const questionType= '<?= e($question['question_type'] ?? 'single') ?>';
    const timeRemain  = <?= (int)($time_remaining ?? 0) ?>;
    const showAnswers = <?= !empty($attempt['show_answers']) ? 'true' : 'false' ?>;

    let selectedOptions = new Set();
    let answered = false;

    // ── Timer ────────────────────────────────────────────────────────
    CS.QuizTimer.init(timeRemain, () => {
        CS.toast('⏰ Time is up! Submitting automatically...', 'warning', 'Time Limit Reached', 0);
        setTimeout(() => document.getElementById('submitForm').submit(), 1500);
    });

    // ── Option Selection ─────────────────────────────────────────────
    const optionBtns = document.querySelectorAll('.cs-option-btn');
    optionBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            if (answered) return;
            const optId = this.dataset.optionId;

            if (questionType === 'single') {
                // Deselect all others
                optionBtns.forEach(b => { b.classList.remove('selected'); b.setAttribute('aria-pressed', 'false'); });
                selectedOptions.clear();
            }

            if (selectedOptions.has(optId)) {
                selectedOptions.delete(optId);
                this.classList.remove('selected');
                this.setAttribute('aria-pressed', 'false');
            } else {
                selectedOptions.add(optId);
                this.classList.add('selected');
                this.setAttribute('aria-pressed', 'true');
            }

            document.getElementById('nextBtn').disabled = selectedOptions.size === 0;
        });
    });

    // ── Next Button ──────────────────────────────────────────────────
    document.getElementById('nextBtn').addEventListener('click', submitAnswer);
    document.getElementById('skipBtn').addEventListener('click', () => {
        selectedOptions.clear();
        submitAnswer();
    });

    // ── Keyboard Shortcuts ───────────────────────────────────────────
    document.addEventListener('keydown', function(e) {
        if (answered) return;
        const keys = { a: 0, b: 1, c: 2, d: 3, e: 4 };
        if (keys[e.key] !== undefined) {
            const btn = optionBtns[keys[e.key]];
            if (btn) btn.click();
        }
        if (e.key === 'Enter' && selectedOptions.size > 0) submitAnswer();
        if (e.key === 'ArrowRight' && !document.getElementById('nextBtn').disabled) submitAnswer();
    });

    async function submitAnswer() {
        if (answered) return;
        answered = true;
        document.getElementById('nextBtn').disabled = true;
        document.getElementById('skipBtn').disabled = true;

        const optIds = [...selectedOptions];

        // Save via AJAX
        let result = null;
        try {
            result = await CS.saveAnswer(attemptId, questionId, optIds);
        } catch(e) {
            result = { success: false };
        }

        // Show feedback if show_answers is enabled
        if (showAnswers && result) {
            const correctIds = (result.correct_ids || []).map(String);
            optionBtns.forEach(btn => {
                const oid = btn.dataset.optionId;
                if (correctIds.includes(oid)) {
                    btn.classList.add('correct');
                } else if (optIds.map(String).includes(oid)) {
                    btn.classList.add('wrong');
                }
            });

            const panel   = document.getElementById('feedbackPanel');
            const content = document.getElementById('feedbackContent');
            const isRight = result.is_correct;
            content.style.background    = isRight ? 'rgba(16,185,129,0.08)' : 'rgba(239,68,68,0.08)';
            content.style.borderColor   = isRight ? 'rgba(16,185,129,0.3)' : 'rgba(239,68,68,0.3)';
            content.innerHTML = isRight
                ? `<div style="color:#6ee7b7;font-weight:700;"><i class="fas fa-check-circle me-2"></i>Correct! Well done.</div>`
                : `<div style="color:#fca5a5;font-weight:700;"><i class="fas fa-times-circle me-2"></i>Incorrect.</div>`;
            panel.style.display = 'block';
        }

        // Wait a moment then navigate
        const delay = showAnswers ? 1500 : 200;
        setTimeout(() => {
            window.location.href = window.location.href; // Reload to get next question
        }, delay);
    }
})();
</script>
