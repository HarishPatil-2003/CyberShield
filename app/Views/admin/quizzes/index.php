<?php
/**
 * CyberShield — Admin Quiz Listing View
 */
$quizzes = $paginated['data'] ?? [];
$pagination = $paginated['pagination'] ?? [];
?>
<link href="<?= asset('css/home.css') ?>" rel="stylesheet">

<div class="container-fluid px-4 py-5">
    <div class="d-flex align-items-center justify-content-between mb-5 flex-wrap gap-3">
        <div>
            <div class="cs-section-badge"><i class="fas fa-brain"></i> Exam Manager</div>
            <h1 class="cs-section-heading mb-0">Manage Quizzes</h1>
        </div>
        <div class="d-flex gap-2">
            <a href="<?= url('admin/quizzes/create') ?>" class="cs-btn-primary"><i class="fas fa-plus"></i> Create Quiz</a>
            <a href="<?= url('admin') ?>" class="cs-btn-outline"><i class="fas fa-arrow-left"></i> Dashboard</a>
        </div>
    </div>

    <!-- Filter/Search Bar -->
    <div class="cs-card p-3 mb-4">
        <form method="GET" action="<?= url('admin/quizzes') ?>" class="d-flex gap-3 align-items-center">
            <div class="flex-fill">
                <div class="cs-input-group">
                    <i class="fas fa-search cs-input-icon"></i>
                    <input type="search" name="search" class="cs-input" placeholder="Search quizzes by title or category..." value="<?= e($search ?? '') ?>">
                </div>
            </div>
            <button type="submit" class="cs-btn-primary" style="padding:10px 22px;font-size:0.875rem;"><i class="fas fa-filter"></i> Search</button>
            <?php if ($search): ?>
            <a href="<?= url('admin/quizzes') ?>" class="cs-btn-outline-sm">Clear</a>
            <?php endif; ?>
        </form>
    </div>

    <!-- Quizzes Table -->
    <div class="cs-card p-0 overflow-hidden">
        <?php if (empty($quizzes)): ?>
        <div class="text-center py-5" style="color:var(--cs-text-500);">
            <i class="fas fa-brain mb-3" style="font-size:3rem;opacity:0.3;display:block;"></i>
            No quizzes found. Create one to begin.
        </div>
        <?php else: ?>
        <div class="table-responsive">
            <table class="cs-table">
                <thead>
                    <tr>
                        <th>Quiz Details</th>
                        <th>Category</th>
                        <th class="text-center">Difficulty</th>
                        <th class="text-center">Questions</th>
                        <th class="text-center">Time Limit</th>
                        <th class="text-center">Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($quizzes as $quiz): ?>
                    <tr id="quiz-row-<?= $quiz['id'] ?>">
                        <td>
                            <strong style="color:#fff;"><?= e($quiz['title']) ?></strong>
                            <div style="font-size:0.75rem;color:var(--cs-text-500);margin-top:2px;">XP Reward: <?= $quiz['xp_reward'] ?> · Min Score to Pass: <?= $quiz['pass_score'] ?>%</div>
                        </td>
                        <td>
                            <span class="cs-badge-pill cs-badge-primary"><?= e($quiz['category_name']) ?></span>
                        </td>
                        <td class="text-center">
                            <span class="cs-quiz-difficulty <?= e($quiz['difficulty']) ?>"><?= ucfirst($quiz['difficulty']) ?></span>
                        </td>
                        <td class="text-center" style="font-variant-numeric:tabular-nums;">
                            <a href="<?= url('admin/questions?quiz_id=' . $quiz['id']) ?>" style="font-weight:700;color:var(--cs-primary-l);text-decoration:none;">
                                <?= $quiz['question_count'] ?> Qs
                            </a>
                        </td>
                        <td class="text-center" style="font-variant-numeric:tabular-nums;"><?= gmdate('i:s', $quiz['time_limit']) ?></td>
                        <td class="text-center">
                            <button type="button" class="cs-badge-pill <?= $quiz['is_active'] ? 'cs-badge-success' : 'cs-badge-danger' ?>" style="cursor:pointer;border:none;" onclick="CS.adminToggle('<?= url('api/quiz/toggle/' . $quiz['id']) ?>', this)">
                                <?= $quiz['is_active'] ? 'Active' : 'Inactive' ?>
                            </button>
                        </td>
                        <td class="text-end">
                            <div class="d-flex justify-content-end gap-2">
                                <a href="<?= url('admin/questions?quiz_id=' . $quiz['id']) ?>" class="cs-btn-outline-sm" title="Manage Questions" style="font-size:0.72rem;padding:5px 10px;">
                                    <i class="fas fa-question"></i>
                                </a>
                                <a href="<?= url('admin/quizzes/edit/' . $quiz['id']) ?>" class="cs-btn-outline-sm" title="Edit Quiz" style="font-size:0.72rem;padding:5px 10px;">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <button type="button" class="cs-btn-outline-sm" title="Delete Quiz" style="font-size:0.72rem;padding:5px 10px;color:var(--cs-danger);border-color:rgba(239,68,68,0.2);" onclick="CS.adminDelete('<?= url('admin/quizzes/delete/' . $quiz['id']) ?>', '#quiz-row-<?= $quiz['id'] ?>')">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <?php if ($pagination['total_pages'] > 1): ?>
        <div class="p-3 border-top" style="border-color:rgba(255,255,255,0.06)!important;">
            <nav class="cs-pagination" aria-label="Pagination">
                <?php if ($pagination['current_page'] > 1): ?>
                <a href="?page=<?= $pagination['current_page'] - 1 ?>&search=<?= e($search) ?>" class="cs-page-btn"><i class="fas fa-chevron-left"></i></a>
                <?php endif; ?>
                <?php for ($p = 1; $p <= $pagination['total_pages']; $p++): ?>
                <a href="?page=<?= $p ?>&search=<?= e($search) ?>" class="cs-page-btn <?= $p === $pagination['current_page'] ? 'active' : '' ?>"><?= $p ?></a>
                <?php endfor; ?>
                <?php if ($pagination['current_page'] < $pagination['total_pages']): ?>
                <a href="?page=<?= $pagination['current_page'] + 1 ?>&search=<?= e($search) ?>" class="cs-page-btn"><i class="fas fa-chevron-right"></i></a>
                <?php endif; ?>
            </nav>
        </div>
        <?php endif; ?>
        <?php endif; ?>
    </div>
</div>
