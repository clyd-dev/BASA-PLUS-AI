<?php
/**
 * Materials Edit View
 * Form to edit an existing reading material.
 */
$material = $material ?? null;
$gradeLevels = $gradeLevels ?? [];
$errors = flash('errors') ?? [];
?>

<nav aria-label="breadcrumb" class="mb-3">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="/materials">Materials</a></li>
        <li class="breadcrumb-item"><a href="/materials/<?= $material->id ?>"><?= e($material->title ?? '') ?></a></li>
        <li class="breadcrumb-item active">Edit</li>
    </ol>
</nav>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white">
                <h5 class="mb-0 fw-bold"><i class="bi bi-pencil me-2"></i>Edit Reading Material</h5>
            </div>
            <div class="card-body">
                <form action="/materials/<?= $material->id ?>/update" method="POST">
                    <?= csrf_field() ?>

                    <div class="mb-3">
                        <label for="title" class="form-label">Title <span class="text-danger">*</span></label>
                        <input type="text" name="title" id="title" class="form-control <?= isset($errors['title']) ? 'is-invalid' : '' ?>"
                               value="<?= e($material->title ?? '') ?>" required>
                        <?php if (isset($errors['title'])): ?>
                        <div class="invalid-feedback"><?= e($errors['title']) ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-4">
                            <label for="language" class="form-label">Language <span class="text-danger">*</span></label>
                            <select name="language" id="language" class="form-select" required>
                                <option value="english" <?= ($material->language ?? '') === 'english' ? 'selected' : '' ?>>English</option>
                                <option value="filipino" <?= ($material->language ?? '') === 'filipino' ? 'selected' : '' ?>>Filipino</option>
                                <option value="hiligaynon" <?= ($material->language ?? '') === 'hiligaynon' ? 'selected' : '' ?>>Hiligaynon</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label for="grade_level" class="form-label">Grade Level <span class="text-danger">*</span></label>
                            <select name="grade_level" id="grade_level" class="form-select" required>
                                <?php for ($g = 1; $g <= 12; $g++): ?>
                                <option value="<?= $g ?>" <?= ($material->grade_level ?? '') == $g ? 'selected' : '' ?>>Grade <?= $g ?></option>
                                <?php endfor; ?>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label for="difficulty" class="form-label">Difficulty</label>
                            <select name="difficulty" id="difficulty" class="form-select">
                                <option value="easy" <?= ($material->difficulty ?? '') === 'easy' ? 'selected' : '' ?>>Easy</option>
                                <option value="medium" <?= ($material->difficulty ?? '') === 'medium' ? 'selected' : '' ?>>Medium</option>
                                <option value="hard" <?= ($material->difficulty ?? '') === 'hard' ? 'selected' : '' ?>>Hard</option>
                            </select>
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="category" class="form-label">Category</label>
                            <select name="category" id="category" class="form-select">
                                <option value="narrative" <?= ($material->category ?? '') === 'narrative' ? 'selected' : '' ?>>Narrative</option>
                                <option value="informational" <?= ($material->category ?? '') === 'informational' ? 'selected' : '' ?>>Informational</option>
                                <option value="literary" <?= ($material->category ?? '') === 'literary' ? 'selected' : '' ?>>Literary</option>
                                <option value="poetry" <?= ($material->category ?? '') === 'poetry' ? 'selected' : '' ?>>Poetry</option>
                                <option value="dialogue" <?= ($material->category ?? '') === 'dialogue' ? 'selected' : '' ?>>Dialogue</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="source" class="form-label">Source</label>
                            <input type="text" name="source" id="source" class="form-control"
                                   value="<?= e($material->source ?? '') ?>">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="content" class="form-label">Content <span class="text-danger">*</span></label>
                        <textarea name="content" id="content" class="form-control <?= isset($errors['content']) ? 'is-invalid' : '' ?>"
                                  rows="12" required><?= e($material->content ?? '') ?></textarea>
                        <?php if (isset($errors['content'])): ?>
                        <div class="invalid-feedback"><?= e($errors['content']) ?></div>
                        <?php endif; ?>
                        <div class="form-text">
                            Word count: <strong id="wordCount"><?= $material->word_count ?? 0 ?></strong>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="/materials/<?= $material->id ?>" class="btn btn-secondary">
                            <i class="bi bi-arrow-left me-1"></i>Cancel
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-lg me-1"></i>Update Material
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('content')?.addEventListener('input', function() {
    const text = this.value.trim();
    const count = text ? text.split(/\s+/).length : 0;
    document.getElementById('wordCount').textContent = count;
});
</script>
