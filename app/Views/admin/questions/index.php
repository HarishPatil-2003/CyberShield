<?php
/**
 * CyberShield — Admin Question Listing View
 */
$questions = $paginated['data'] ?? [];
$pagination = $paginated['pagination'] ?? [];
$quizzes = $quizzes ?? [];
$quizId = $quiz_id ?? 0;
?>
<link href="<?= asset('css/home.css') ?>" rel="stylesheet">

<div class="container-fluid px-4 py-5">
    <div class="d-flex align-items-center justify-content-between mb-5 flex-wrap gap-3">
        <div>
            <div class="cs-section-badge"><i class="fas fa-question-circle"></i> Question Pool</div>
            <h1 class="cs-section-heading mb-0">Manage Questions</h1>
        </div>
        <div class="d-flex gap-2">
            <a href="<?= url('admin/questions/create') ?>" class="cs-btn-primary"><i class="fas fa-plus"></i> Add Question</a>
            <a href="<?= url('admin/quizzes') ?>" class="cs-btn-outline"><i class="fas fa-arrow-left"></i> Quizzes</a>
        </div>
    </div>

    <!-- Filter/Search Bar -->
    <div class="cs-card p-3 mb-4">
        <form method="GET" action="<?= url('admin/questions') ?>" class="d-flex gap-3 align-items-center flex-wrap">
            <div class="flex-fill" style="min-width:200px;">
                <div class="cs-input-group">
                    <i class="fas fa-search cs-input-icon"></i>
                    <input type="search" name="search" class="cs-input" placeholder="Search questions..." value="<?= e($search ?? '') ?>">
                </div>
            </div>
            <select name="quiz_id" class="cs-select" style="width:auto;" aria-label="Filter by Quiz">
                <option value="">All Quizzes</option>
                <?php foreach ($quizzes as $q): ?>
                <option value="<?= $q['id'] ?>" <?= $quizId == $q['id'] ? 'selected' : '' ?>><?= e($q['title']) ?></option>
                <?php endforeach; ?>
            </select>
            <button type="submit" class="cs-btn-primary" style="padding:10px 22px;font-size:0.875rem;"><i class="fas fa-filter"></i> Filter</button>
            <?php if ($search || $quizId): ?>
            <a href="<?= url('admin/questions') ?>" class="cs-btn-outline-sm">Clear</a>
            <?php endif; ?>
        </form>
    </div>

    <!-- Questions Table -->
    <div class="cs-card p-0 overflow-hidden">
        <?php if (empty($questions)): ?>
        <div class="text-center py-5" style="color:var(--cs-text-500);">
            <i class="fas fa-question-circle mb-3" style="font-size:3rem;opacity:0.3;display:block;"></i>
            No questions found. Add some to get started.
        </div>
        <?php else: ?>
        <div class="table-responsive">
            <table class="cs-table">
                <thead>
                    <tr>
                        <th>Question text</th>
                        <th>Quiz Context</th>
                        <th>Category</th>
                        <th class="text-center">Points</th>
                        <th class="text-center">Risk Weight</th>
                        <th class="text-center">Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($questions as $q): ?>
                    <tr id="question-row-<?= $q['id'] ?>">
                        <td style="max-width: 320px;">
                            <span style="font-weight:600;color:#fff;"><?= e(substr($q['question_text'], 0, 100)) ?><?= strlen($q['question_text']) > 100 ? '...' : '' ?></span>
                            <div style="font-size:0.75rem;color:var(--cs-text-500);margin-top:4px;">Type: <?= ucfirst($q['question_type']) ?> · Difficulty: <?= ucfirst($q['difficulty']) ?></div>
                        </td>
                        <td>
                            <span style="font-size:0.85rem;color:var(--cs-text-300);"><?= e($q['quiz_title']) ?></span>
                        </td>
                        <td>
                            <span class="cs-badge-pill cs-badge-primary"><?= e($q['category_name']) ?></span>
                        </td>
                        <td class="text-center" style="font-variant-numeric:tabular-nums;"><?= $q['points'] ?></td>
                        <td class="text-center" style="font-variant-numeric:tabular-nums;"><?= $q['risk_weight'] ?></td>
                        <td class="text-center">
                            <button type="button" class="cs-badge-pill <?= $q['is_active'] ? 'cs-badge-success' : 'cs-badge-danger' ?>" style="cursor:pointer;border:none;" onclick="CS.adminToggle('<?= url('api/question/toggle/' . $q['id']) ?>', this)">
                                <?= $q['is_active'] ? 'Active' : 'Inactive' ?>
                            </button>
                        </td>
                        <td class="text-end">
                            <div class="d-flex justify-content-end gap-2">
                                <a href="<?= url('admin/questions/edit/' . $q['id']) ?>" class="cs-btn-outline-sm" title="Edit" style="font-size:0.72rem;padding:5px 10px;">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <button type="button" class="cs-btn-outline-sm" title="Delete" style="font-size:0.72rem;padding:5px 10px;color:var(--cs-danger);border-color:rgba(239,68,68,0.2);" onclick="CS.adminDelete('<?= url('admin/questions/delete/' . $q['id']) ?>', '#question-row-<?= $q['id'] ?>')">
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
                <a href="?page=<?= $pagination['current_page'] - 1 ?>&search=<?= e($search) ?>&quiz_id=<?= $quizId ?>" class="cs-page-btn"><i class="fas fa-chevron-left"></i></a>
                <?php endif; ?>
                <?php for ($p = 1; $p <= $pagination['total_pages']; $p++): ?>
                <a href="?page=<?= $p ?>&search=<?= e($search) ?>&quiz_id=<?= $quizId ?>" class="cs-page-btn <?= $p === $pagination['current_page'] ? 'active' : '' ?>"><?= $p ?></a>
                <?php endfor; ?>
                <?php if ($pagination['current_page'] < $pagination['total_pages']): ?>
                <a href="?page=<?= $pagination['current_page'] + 1 ?>&search=<?= e($search) ?>&quiz_id=<?= $quizId ?>" class="cs-page-btn"><i class="fas fa-chevron-right"></i></a>
                <?php endif; ?>
            </nav>
        </div>
        <?php endif; ?>
        <?php endif; ?>
    </div>
</div>
