<?php
/**
 * CyberShield — Quiz Result View
 */
$riskColors = ['low' => '#10b981', 'medium' => '#f59e0b', 'high' => '#ef4444', 'critical' => '#dc2626'];
$riskColor  = $riskColors[$result['risk_level'] ?? 'medium'] ?? '#f59e0b';
$passed     = (bool)$result['passed'];
?>
<link href="<?= asset('css/home.css') ?>" rel="stylesheet">

<div class="container-fluid px-4 py-5">
    <div class="row justify-content-center">
        <div class="col-lg-10">

            <!-- ─── Result Hero ──────────────────────────────────── -->
            <div class="cs-card mb-4 p-5 text-center" style="background:linear-gradient(135deg,<?= $passed ? 'rgba(16,185,129,0.1)' : 'rgba(239,68,68,0.08)' ?> 0%,rgba(15,23,42,0.5) 100%);">
                <div style="font-size:4rem;margin-bottom:16px;"><?= $passed ? '🏆' : '📚' ?></div>
                <h1 style="font-size:2rem;font-weight:900;color:var(--cs-text-100);margin-bottom:8px;">
                    <?= $passed ? 'Congratulations! You Passed!' : 'Keep Practicing!' ?>
                </h1>
                <p style="color:var(--cs-text-500);font-size:1rem;">
                    <?= e($result['quiz_title']) ?> — <?= e($result['category_name']) ?>
                </p>

                <!-- Score Circle -->
                <div class="d-flex justify-content-center mt-4 mb-3">
                    <div class="cs-score-circle" style="--score:<?= round($result['percentage']) ?>;">
                        <div class="cs-score-inner">
                            <span class="cs-score-pct"><?= round($result['percentage']) ?>%</span>
                            <span class="cs-score-label">Score</span>
                        </div>
                    </div>
                </div>

                <!-- Quick Stats -->
                <div class="row g-3 justify-content-center mt-2">
                    <div class="col-auto">
                        <div class="cs-stat-card p-3 text-center" style="min-width:120px;">
                            <div style="font-size:1.4rem;font-weight:800;color:var(--cs-success);"><?= $result['correct_answers'] ?></div>
                            <div style="font-size:0.75rem;color:var(--cs-text-500);">Correct</div>
                        </div>
                    </div>
                    <div class="col-auto">
                        <div class="cs-stat-card p-3 text-center" style="min-width:120px;">
                            <div style="font-size:1.4rem;font-weight:800;color:var(--cs-danger);"><?= $result['wrong_answers'] ?></div>
                            <div style="font-size:0.75rem;color:var(--cs-text-500);">Wrong</div>
                        </div>
                    </div>
                    <div class="col-auto">
                        <div class="cs-stat-card p-3 text-center" style="min-width:120px;">
                            <div style="font-size:1.4rem;font-weight:800;color:var(--cs-warning);"><?= $result['skipped_answers'] ?></div>
                            <div style="font-size:0.75rem;color:var(--cs-text-500);">Skipped</div>
                        </div>
                    </div>
                    <div class="col-auto">
                        <div class="cs-stat-card p-3 text-center" style="min-width:120px;">
                            <div style="font-size:1.4rem;font-weight:800;color:var(--cs-primary-l);">⚡ <?= $result['xp_earned'] ?></div>
                            <div style="font-size:0.75rem;color:var(--cs-text-500);">XP Earned</div>
                        </div>
                    </div>
                    <div class="col-auto">
                        <div class="cs-stat-card p-3 text-center" style="min-width:120px;">
                            <div style="font-size:1.4rem;font-weight:800;color:var(--cs-text-100);"><?= gmdate('i:s', $result['time_taken'] ?? 0) ?></div>
                            <div style="font-size:0.75rem;color:var(--cs-text-500);">Time</div>
                        </div>
                    </div>
                </div>

                <!-- Actions -->
                <div class="d-flex justify-content-center gap-3 mt-4 flex-wrap">
                    <?php if ($certificate): ?>
                    <a href="<?= url('certificate/' . $certificate['certificate_id']) ?>" class="cs-btn-primary">
                        <i class="fas fa-certificate"></i> View Certificate
                    </a>
                    <?php endif; ?>
                    <a href="<?= url('quiz') ?>" class="cs-btn-outline">
                        <i class="fas fa-redo"></i> Take Another Quiz
                    </a>
                    <a href="<?= url('dashboard') ?>" class="cs-btn-outline">
                        <i class="fas fa-tachometer-alt"></i> Dashboard
                    </a>
                </div>
            </div>

            <div class="row g-4">
                <!-- ─── Risk Analysis ──────────────────────────────── -->
                <div class="col-md-5">
                    <div class="cs-card h-100">
                        <h2 style="font-size:1rem;font-weight:700;color:var(--cs-text-100);margin-bottom:16px;">🛡️ Your Risk Profile</h2>

                        <div style="text-align:center;padding:20px 0;">
                            <div class="cs-risk-badge cs-risk-<?= $result['risk_level'] ?>" style="font-size:1.1rem;padding:12px 28px;margin-bottom:12px;">
                                <?php
                                $riskEmojis = ['low' => '✅', 'medium' => '⚠️', 'high' => '🔴', 'critical' => '🚨'];
                                echo ($riskEmojis[$result['risk_level']] ?? '⚠️') . ' ' . ucfirst($result['risk_level']) . ' Risk';
                                ?>
                            </div>
                            <div style="font-size:2rem;font-weight:800;color:<?= $riskColor ?>;"><?= round($result['risk_score'] ?? 0) ?>%</div>
                            <div style="font-size:0.8rem;color:var(--cs-text-500);margin-top:4px;">Risk Score</div>
                        </div>

                        <!-- Risk Meter Bar -->
                        <div class="cs-progress mb-2" style="height:12px;">
                            <div class="cs-progress-bar" style="width:<?= min(100, $result['risk_score'] ?? 0) ?>%;background:<?= $riskColor ?>;"></div>
                        </div>
                        <div style="display:flex;justify-content:space-between;font-size:0.72rem;color:var(--cs-text-500);">
                            <span>Low (0%)</span><span>Critical (100%)</span>
                        </div>

                        <?php
                        $riskMessages = [
                            'low'     => '🎉 Excellent! You demonstrate strong cybersecurity awareness.',
                            'medium'  => '⚠️ Good, but there are areas where your knowledge could be improved.',
                            'high'    => '🔴 Significant risk areas identified. Review the learning tips below.',
                            'critical'=> '🚨 Critical risk detected. Immediate training is strongly recommended.',
                        ];
                        ?>
                        <div class="mt-4 p-3 rounded" style="background:rgba(255,255,255,0.03);border:1px solid rgba(255,255,255,0.06);font-size:0.85rem;color:var(--cs-text-400);line-height:1.6;">
                            <?= $riskMessages[$result['risk_level']] ?? '' ?>
                        </div>
                    </div>
                </div>

                <!-- ─── Recommendations ───────────────────────────────── -->
                <div class="col-md-7">
                    <div class="cs-card h-100">
                        <h2 style="font-size:1rem;font-weight:700;color:var(--cs-text-100);margin-bottom:16px;">🤖 Recommended Learning</h2>
                        <?php if (!empty($recommendations)): ?>
                        <div class="d-flex flex-column gap-3">
                            <?php foreach ($recommendations as $rec): ?>
                            <a href="<?= url('learn/' . $rec['id']) ?>" class="d-flex gap-3 p-3 rounded" style="background:rgba(255,255,255,0.03);border:1px solid rgba(255,255,255,0.05);text-decoration:none;transition:0.2s;" onmouseover="this.style.background='rgba(99,102,241,0.08)'" onmouseout="this.style.background='rgba(255,255,255,0.03)'">
                                <div style="width:44px;height:44px;border-radius:12px;background:<?= e($rec['color']??'#6366f1') ?>22;color:<?= e($rec['color']??'#6366f1') ?>;display:grid;place-items:center;font-size:1.1rem;flex-shrink:0;">
                                    <i class="fas <?= e($rec['icon']??'fa-lightbulb') ?>"></i>
                                </div>
                                <div>
                                    <div style="font-weight:600;color:var(--cs-text-200);font-size:0.875rem;margin-bottom:4px;"><?= e($rec['title']) ?></div>
                                    <div style="font-size:0.75rem;color:var(--cs-text-500);"><?= e(substr(strip_tags($rec['content']), 0, 100)) ?>...</div>
                                    <div style="font-size:0.72rem;color:var(--cs-primary-l);margin-top:4px;"><i class="fas fa-clock me-1"></i><?= $rec['read_time']??3 ?> min read</div>
                                </div>
                            </a>
                            <?php endforeach; ?>
                        </div>
                        <?php else: ?>
                        <div style="text-align:center;padding:30px;color:var(--cs-text-500);">
                            <i class="fas fa-check-circle" style="font-size:2rem;color:var(--cs-success);margin-bottom:12px;display:block;"></i>
                            Great job! Keep exploring the <a href="<?= url('learn') ?>" style="color:var(--cs-primary-l);">Learning Center</a>.
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- ─── Answer Review ─────────────────────────────────── -->
            <?php if (!empty($review_answers)): ?>
            <div class="cs-card mt-4">
                <div class="d-flex align-items-center justify-content-between mb-4">
                    <h2 style="font-size:1rem;font-weight:700;color:var(--cs-text-100);margin:0;">📝 Answer Review</h2>
                    <button class="btn-cs-secondary" onclick="document.getElementById('reviewBody').classList.toggle('d-none')" style="font-size:0.8rem;padding:6px 14px;">
                        Toggle Review
                    </button>
                </div>
                <div id="reviewBody">
                    <?php foreach ($review_answers as $i => $ans): ?>
                    <div class="mb-4 p-4 rounded" style="background:rgba(255,255,255,0.02);border:1px solid <?= $ans['is_correct'] ? 'rgba(16,185,129,0.2)' : 'rgba(239,68,68,0.2)' ?>;">
                        <div class="d-flex align-items-start gap-3 mb-2">
                            <div style="flex-shrink:0;margin-top:2px;">
                                <i class="fas <?= $ans['is_correct'] ? 'fa-check-circle' : 'fa-times-circle' ?>" style="color:<?= $ans['is_correct'] ? 'var(--cs-success)' : 'var(--cs-danger)' ?>;font-size:1.1rem;"></i>
                            </div>
                            <div>
                                <div style="font-weight:600;color:var(--cs-text-200);font-size:0.9rem;margin-bottom:8px;">Q<?= $i+1 ?>: <?= e($ans['question_text']) ?></div>
                                <div style="font-size:0.82rem;color:var(--cs-text-500);">
                                    Your answer: <span style="color:<?= $ans['is_correct'] ? '#6ee7b7' : '#fca5a5' ?>;"><?= e($ans['chosen_answer'] ?? 'Skipped') ?></span>
                                </div>
                                <?php if (!$ans['is_correct'] && $ans['correct_answer']): ?>
                                <div style="font-size:0.82rem;color:var(--cs-text-500);margin-top:3px;">
                                    Correct: <span style="color:#6ee7b7;"><?= e($ans['correct_answer']) ?></span>
                                </div>
                                <?php endif; ?>
                                <?php if ($ans['explanation']): ?>
                                <div style="background:rgba(255,255,255,0.03);border:1px solid rgba(255,255,255,0.06);border-radius:8px;padding:10px;margin-top:10px;font-size:0.82rem;color:var(--cs-text-400);line-height:1.6;">
                                    <i class="fas fa-info-circle me-1" style="color:var(--cs-primary-l);"></i><?= e($ans['explanation']) ?>
                                </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>

        </div>
    </div>
</div>
