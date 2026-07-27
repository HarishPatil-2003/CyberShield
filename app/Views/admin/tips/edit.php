<?php
/**
 * CyberShield — Admin Edit Tip View
 */
$tip = $tip ?? [];
$categories = $categories ?? [];
?>
<link href="<?= asset('css/home.css') ?>" rel="stylesheet">

<div class="container px-4 py-5" style="max-width: 900px;">
    <div class="d-flex align-items-center justify-content-between mb-5">
        <div>
            <div class="cs-section-badge"><i class="fas fa-edit"></i> Edit Tip</div>
            <h1 class="cs-section-heading mb-0">Edit Learning Tip</h1>
        </div>
        <a href="<?= url('admin/tips') ?>" class="cs-btn-outline"><i class="fas fa-arrow-left"></i> Back to List</a>
    </div>

    <div class="cs-card">
        <form action="<?= url('admin/tips/update/' . $tip['id']) ?>" method="POST">
            <?= csrf_field() ?>

            <div class="cs-form-group">
                <label class="cs-label" for="title">Title</label>
                <input type="text" name="title" id="title" class="cs-input" value="<?= e($tip['title']) ?>" required>
            </div>

            <div class="row g-3">
                <div class="col-md-6">
                    <div class="cs-form-group">
                        <label class="cs-label" for="category_id">Category Focus</label>
                        <select name="category_id" id="category_id" class="cs-select">
                            <option value="">General Security</option>
                            <?php foreach ($categories as $cat): ?>
                            <option value="<?= $cat['id'] ?>" <?= $tip['category_id'] == $cat['id'] ? 'selected' : '' ?>><?= e($cat['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="cs-form-group">
                        <label class="cs-label" for="tip_type">Content Type</label>
                        <select name="tip_type" id="tip_type" class="cs-select" required>
                            <option value="tip" <?= $tip['tip_type'] === 'tip' ? 'selected' : '' ?>>Quick Tip</option>
                            <option value="guide" <?= $tip['tip_type'] === 'guide' ? 'selected' : '' ?>>Complete Guide</option>
                            <option value="tutorial" <?= $tip['tip_type'] === 'tutorial' ? 'selected' : '' ?>>Step-by-Step Tutorial</option>
                            <option value="news" <?= $tip['tip_type'] === 'news' ? 'selected' : '' ?>>Threat Advisory News</option>
                            <option value="tool" <?= $tip['tip_type'] === 'tool' ? 'selected' : '' ?>>Security Tool Guide</option>
                        </select>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="cs-form-group">
                        <label class="cs-label" for="difficulty">Target Level</label>
                        <select name="difficulty" id="difficulty" class="cs-select" required>
                            <option value="beginner" <?= $tip['difficulty'] === 'beginner' ? 'selected' : '' ?>>Beginner</option>
                            <option value="intermediate" <?= $tip['difficulty'] === 'intermediate' ? 'selected' : '' ?>>Intermediate</option>
                            <option value="advanced" <?= $tip['difficulty'] === 'advanced' ? 'selected' : '' ?>>Advanced</option>
                        </select>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="cs-form-group">
                        <label class="cs-label" for="read_time">Estimated Read Time (Minutes)</label>
                        <input type="number" name="read_time" id="read_time" class="cs-input" value="<?= $tip['read_time'] ?>" min="1" required>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="cs-form-group">
                        <label class="cs-label" for="icon">Icon Class (FontAwesome)</label>
                        <input type="text" name="icon" id="icon" class="cs-input" value="<?= e($tip['icon']) ?>" required>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="cs-form-group">
                        <label class="cs-label" for="color">Theme Color (Hex)</label>
                        <div class="d-flex gap-2">
                            <input type="color" class="form-control form-control-color border-0 bg-transparent p-0" style="width:40px;height:40px;cursor:pointer;" value="<?= e($tip['color'] ?? '#6366f1') ?>" oninput="document.getElementById('color').value = this.value">
                            <input type="text" name="color" id="color" class="cs-input" value="<?= e($tip['color'] ?? '#6366f1') ?>" required maxlength="7">
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="cs-form-group">
                        <label class="cs-label" for="is_active">Status</label>
                        <select name="is_active" id="is_active" class="cs-select">
                            <option value="1" <?= $tip['is_active'] ? 'selected' : '' ?>>Active</option>
                            <option value="0" <?= !$tip['is_active'] ? 'selected' : '' ?>>Inactive</option>
                        </select>
                    </div>
                </div>

                <div class="col-12">
                    <div class="d-flex align-items-center gap-3 p-3 rounded mb-4" style="background:rgba(255,255,255,0.02);border:1px solid rgba(255,255,255,0.04);">
                        <div style="flex:1;">
                            <div style="font-weight:700;font-size:0.875rem;color:#fff;">Feature This Article</div>
                            <div style="font-size:0.75rem;color:var(--cs-text-500);">Featured tips appear in the main hero slides or highlights at the top of the learning center.</div>
                        </div>
                        <div class="form-check form-switch">
                            <input type="hidden" name="is_featured" value="0">
                            <input class="form-check-input" type="checkbox" name="is_featured" id="featuredSwitch" value="1" <?= $tip['is_featured'] ? 'checked' : '' ?> style="width:40px;height:20px;cursor:pointer;">
                        </div>
                    </div>
                </div>
            </div>

            <div class="cs-form-group">
                <label class="cs-label" for="content">Tip Content (HTML allowed)</label>
                <textarea name="content" id="content" rows="12" class="cs-textarea" required><?= e($tip['content']) ?></textarea>
            </div>

            <div class="pt-3 border-top" style="border-color:rgba(255,255,255,0.06)!important;">
                <button type="submit" class="cs-btn-primary"><i class="fas fa-save"></i> Save Changes</button>
            </div>
        </form>
    </div>
</div>
