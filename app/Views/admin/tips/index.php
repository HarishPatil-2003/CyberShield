<?php
/**
 * CyberShield — Admin Tips listing view
 */
$tips = $paginated['data'] ?? [];
$pagination = $paginated['pagination'] ?? [];
?>
<link href="<?= asset('css/home.css') ?>" rel="stylesheet">

<div class="container-fluid px-4 py-5">
    <div class="d-flex align-items-center justify-content-between mb-5 flex-wrap gap-3">
        <div>
            <div class="cs-section-badge"><i class="fas fa-lightbulb"></i> Knowledge Base</div>
            <h1 class="cs-section-heading mb-0">Manage Learning Content</h1>
        </div>
        <div class="d-flex gap-2">
            <a href="<?= url('admin/tips/create') ?>" class="cs-btn-primary"><i class="fas fa-plus"></i> Add Learning Tip</a>
            <a href="<?= url('admin') ?>" class="cs-btn-outline"><i class="fas fa-arrow-left"></i> Dashboard</a>
        </div>
    </div>

    <!-- Search/Filter Bar -->
    <div class="cs-card p-3 mb-4">
        <form method="GET" action="<?= url('admin/tips') ?>" class="d-flex gap-3 align-items-center">
            <div class="flex-fill">
                <div class="cs-input-group">
                    <i class="fas fa-search cs-input-icon"></i>
                    <input type="search" name="search" class="cs-input" placeholder="Search guides, tips, and tutorials..." value="<?= e($search ?? '') ?>">
                </div>
            </div>
            <button type="submit" class="cs-btn-primary" style="padding:10px 22px;font-size:0.875rem;"><i class="fas fa-filter"></i> Filter</button>
            <?php if ($search): ?>
            <a href="<?= url('admin/tips') ?>" class="cs-btn-outline-sm">Clear</a>
            <?php endif; ?>
        </form>
    </div>

    <!-- Tips Table -->
    <div class="cs-card p-0 overflow-hidden">
        <?php if (empty($tips)): ?>
        <div class="text-center py-5" style="color:var(--cs-text-500);">
            <i class="fas fa-lightbulb mb-3" style="font-size:3rem;opacity:0.3;display:block;"></i>
            No learning tips found.
        </div>
        <?php else: ?>
        <div class="table-responsive">
            <table class="cs-table">
                <thead>
                    <tr>
                        <th>Title Details</th>
                        <th>Category</th>
                        <th class="text-center">Type</th>
                        <th class="text-center">Difficulty</th>
                        <th class="text-center">Views</th>
                        <th class="text-center">Likes</th>
                        <th class="text-center">Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($tips as $tip): ?>
                    <tr id="tip-row-<?= $tip['id'] ?>">
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div style="color:<?= e($tip['color'] ?? '#6366f1') ?>;font-size:1.1rem;width:24px;text-align:center;"><i class="fas <?= e($tip['icon'] ?? 'fa-lightbulb') ?>"></i></div>
                                <div>
                                    <strong style="color:#fff;"><?= e($tip['title']) ?></strong>
                                    <?php if ($tip['is_featured']): ?><span class="cs-badge-pill cs-badge-warning ms-2" style="font-size:0.6rem;padding:2px 6px;">Featured</span><?php endif; ?>
                                </div>
                            </div>
                        </td>
                        <td>
                            <span class="cs-badge-pill cs-badge-primary"><?= e($tip['category_name'] ?? 'General') ?></span>
                        </td>
                        <td class="text-center">
                            <span class="cs-badge-pill cs-badge-info"><?= ucfirst($tip['tip_type']) ?></span>
                        </td>
                        <td class="text-center">
                            <span class="cs-badge-pill cs-rarity-<?= $tip['difficulty'] === 'beginner' ? 'uncommon' : ($tip['difficulty'] === 'intermediate' ? 'rare' : 'legendary') ?>"><?= ucfirst($tip['difficulty']) ?></span>
                        </td>
                        <td class="text-center" style="font-variant-numeric:tabular-nums;"><?= number_format($tip['views']) ?></td>
                        <td class="text-center" style="font-variant-numeric:tabular-nums;"><?= number_format($tip['likes']) ?></td>
                        <td class="text-center">
                            <button type="button" class="cs-badge-pill <?= $tip['is_active'] ? 'cs-badge-success' : 'cs-badge-danger' ?>" style="cursor:pointer;border:none;" onclick="CS.adminToggle('<?= url('api/tip/toggle/' . $tip['id']) ?>', this)">
                                <?= $tip['is_active'] ? 'Active' : 'Inactive' ?>
                            </button>
                        </td>
                        <td class="text-end">
                            <div class="d-flex justify-content-end gap-2">
                                <a href="<?= url('admin/tips/edit/' . $tip['id']) ?>" class="cs-btn-outline-sm" title="Edit" style="font-size:0.72rem;padding:5px 10px;">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <button type="button" class="cs-btn-outline-sm" title="Delete" style="font-size:0.72rem;padding:5px 10px;color:var(--cs-danger);border-color:rgba(239,68,68,0.2);" onclick="CS.adminDelete('<?= url('admin/tips/delete/' . $tip['id']) ?>', '#tip-row-<?= $tip['id'] ?>')">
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
