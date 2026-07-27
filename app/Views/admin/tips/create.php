<?php
/**
 * CyberShield — Admin Create Tip View
 */
$categories = $categories ?? [];
?>
<link href="<?= asset('css/home.css') ?>" rel="stylesheet">

<div class="container px-4 py-5" style="max-width: 900px;">
    <div class="d-flex align-items-center justify-content-between mb-5">
        <div>
            <div class="cs-section-badge"><i class="fas fa-plus"></i> New Tip</div>
            <h1 class="cs-section-heading mb-0">Create Learning Tip</h1>
        </div>
        <a href="<?= url('admin/tips') ?>" class="cs-btn-outline"><i class="fas fa-arrow-left"></i> Back to List</a>
    </div>

    <div class="cs-card">
        <form action="<?= url('admin/tips/store') ?>" method="POST">
            <?= csrf_field() ?>

            <div class="cs-form-group">
                <label class="cs-label" for="title">Title</label>
                <input type="text" name="title" id="title" class="cs-input" placeholder="e.g. 5 Common Indicators of a Phishing Email" required>
            </div>

            <div class="row g-3">
                <div class="col-md-6">
                    <div class="cs-form-group">
                        <label class="cs-label" for="category_id">Category Focus</label>
                        <select name="category_id" id="category_id" class="cs-select">
                            <option value="">General Security</option>
                            <?php foreach ($categories as $cat): ?>
                            <option value="<?= $cat['id'] ?>"><?= e($cat['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="cs-form-group">
                        <label class="cs-label" for="tip_type">Content Type</label>
                        <select name="tip_type" id="tip_type" class="cs-select" required>
                            <option value="tip" selected>Quick Tip</option>
                            <option value="guide">Complete Guide</option>
                            <option value="tutorial">Step-by-Step Tutorial</option>
                            <option value="news">Threat Advisory News</option>
                            <option value="tool">Security Tool Guide</option>
                        </select>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="cs-form-group">
                        <label class="cs-label" for="difficulty">Target Level</label>
                        <select name="difficulty" id="difficulty" class="cs-select" required>
                            <option value="beginner" selected>Beginner</option>
                            <option value="intermediate">Intermediate</option>
                            <option value="advanced">Advanced</option>
                        </select>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="cs-form-group">
                        <label class="cs-label" for="read_time">Estimated Read Time (Minutes)</label>
                        <input type="number" name="read_time" id="read_time" class="cs-input" value="3" min="1" required>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="cs-form-group">
                        <label class="cs-label" for="icon">Icon Class (FontAwesome)</label>
                        <input type="text" name="icon" id="icon" class="cs-input" value="fa-lightbulb" required>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="cs-form-group">
                        <label class="cs-label" for="color">Theme Color (Hex)</label>
                        <div class="d-flex gap-2">
                            <input type="color" class="form-control form-control-color border-0 bg-transparent p-0" style="width:40px;height:40px;cursor:pointer;" value="#6366f1" oninput="document.getElementById('color').value = this.value">
                            <input type="text" name="color" id="color" class="cs-input" value="#6366f1" required maxlength="7">
                        </div>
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
                            <input class="form-check-input" type="checkbox" name="is_featured" id="featuredSwitch" value="1" style="width:40px;height:20px;cursor:pointer;">
                        </div>
                    </div>
                </div>
            </div>

            <div class="cs-form-group">
                <label class="cs-label" for="content">Tip Content (HTML allowed)</label>
                <textarea name="content" id="content" rows="12" class="cs-textarea" placeholder="Write full HTML or rich text contents here..." required></textarea>
            </div>

            <div class="pt-3 border-top" style="border-color:rgba(255,255,255,0.06)!important;">
                <button type="submit" class="cs-btn-primary"><i class="fas fa-check-circle"></i> Publish Tip</button>
            </div>
        </form>
    </div>
</div>
