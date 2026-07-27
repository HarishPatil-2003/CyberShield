<?php
/**
 * CyberShield — Admin Category Management View
 */
$categories = $categories ?? [];
?>
<link href="<?= asset('css/home.css') ?>" rel="stylesheet">

<div class="container-fluid px-4 py-5">
    <div class="d-flex align-items-center justify-content-between mb-5 flex-wrap gap-3">
        <div>
            <div class="cs-section-badge"><i class="fas fa-tags"></i> Topics</div>
            <h1 class="cs-section-heading mb-0">Manage Categories</h1>
        </div>
        <a href="<?= url('admin') ?>" class="cs-btn-outline"><i class="fas fa-arrow-left"></i> Dashboard</a>
    </div>

    <div class="row g-4">
        <!-- Add Category Form -->
        <div class="col-lg-4">
            <div class="cs-card">
                <h2 style="font-size:1.1rem;font-weight:800;color:#fff;margin-bottom:20px;">Add New Category</h2>
                <form action="<?= url('admin/categories/store') ?>" method="POST">
                    <?= csrf_field() ?>

                    <div class="cs-form-group">
                        <label class="cs-label" for="name">Category Name</label>
                        <input type="text" name="name" id="name" class="cs-input" placeholder="e.g. Threat Intelligence" required>
                    </div>

                    <div class="cs-form-group">
                        <label class="cs-label" for="description">Description</label>
                        <textarea name="description" id="description" rows="3" class="cs-textarea" placeholder="Explain the focus of this category..." required></textarea>
                    </div>

                    <div class="cs-form-group">
                        <label class="cs-label" for="icon">FontAwesome Icon Class</label>
                        <input type="text" name="icon" id="icon" class="cs-input" value="fa-shield-alt" required>
                        <small style="color:var(--cs-text-500);">e.g. fa-bug, fa-key, fa-network-wired</small>
                    </div>

                    <div class="cs-form-group">
                        <label class="cs-label" for="color">Theme Color (Hex)</label>
                        <div class="d-flex gap-2">
                            <input type="color" id="colorPicker" class="form-control form-control-color border-0 bg-transparent p-0" style="width:40px;height:40px;cursor:pointer;" value="#6366f1" oninput="document.getElementById('color').value = this.value">
                            <input type="text" name="color" id="color" class="cs-input" value="#6366f1" required maxlength="7">
                        </div>
                    </div>

                    <div class="cs-form-group mb-4">
                        <label class="cs-label" for="difficulty">Target Difficulty</label>
                        <select name="difficulty" id="difficulty" class="cs-select" required>
                            <option value="beginner">Beginner</option>
                            <option value="intermediate" selected>Intermediate</option>
                            <option value="advanced">Advanced</option>
                        </select>
                    </div>

                    <button type="submit" class="cs-btn-primary w-100 justify-content-center">
                        <i class="fas fa-check-circle"></i> Create Category
                    </button>
                </form>
            </div>
        </div>

        <!-- Categories List -->
        <div class="col-lg-8">
            <div class="cs-card p-0 overflow-hidden">
                <?php if (empty($categories)): ?>
                <div class="text-center py-5" style="color:var(--cs-text-500);">
                    <i class="fas fa-tags mb-3" style="font-size:3rem;opacity:0.3;display:block;"></i>
                    No categories found. Create one.
                </div>
                <?php else: ?>
                <div class="table-responsive">
                    <table class="cs-table">
                        <thead>
                            <tr>
                                <th>Category Details</th>
                                <th>Quizzes</th>
                                <th class="text-center">Difficulty</th>
                                <th class="text-center">Status</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($categories as $cat): ?>
                            <tr id="cat-row-<?= $cat['id'] ?>">
                                <td>
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="cs-cat-icon" style="width:40px;height:40px;font-size:1rem;margin-bottom:0;background:<?= e($cat['color']) ?>22;color:<?= e($cat['color']) ?>;flex-shrink:0;">
                                            <i class="fas <?= e($cat['icon']) ?>"></i>
                                        </div>
                                        <div>
                                            <strong style="color:#fff;"><?= e($cat['name']) ?></strong>
                                            <div style="font-size:0.75rem;color:var(--cs-text-500);margin-top:2px;">Slug: <?= e($cat['slug']) ?></div>
                                        </div>
                                    </div>
                                </td>
                                <td><?= $cat['quiz_count'] ?> Quizzes</td>
                                <td class="text-center">
                                    <span class="cs-badge-pill cs-badge-primary"><?= ucfirst($cat['difficulty']) ?></span>
                                </td>
                                <td class="text-center">
                                    <button type="button" class="cs-badge-pill <?= $cat['is_active'] ? 'cs-badge-success' : 'cs-badge-danger' ?>" style="cursor:pointer;border:none;" onclick="CS.adminToggle('<?= url('api/category/toggle/' . $cat['id']) ?>', this)">
                                        <?= $cat['is_active'] ? 'Active' : 'Inactive' ?>
                                    </button>
                                </td>
                                <td class="text-end">
                                    <div class="d-flex justify-content-end gap-2">
                                        <button type="button" class="cs-btn-outline-sm" title="Delete Category" style="font-size:0.72rem;padding:5px 10px;color:var(--cs-danger);border-color:rgba(239,68,68,0.2);" onclick="CS.adminDelete('<?= url('admin/categories/delete/' . $cat['id']) ?>', '#cat-row-<?= $cat['id'] ?>')">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
