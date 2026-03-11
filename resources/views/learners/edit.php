<?php
/**
 * Edit Learner View
 */
$learner = $learner ?? null;
$gradeLevels = $gradeLevels ?? [];
?>

<div class="page-header">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="/learners">Learners</a></li>
            <li class="breadcrumb-item"><a href="/learners/<?= $learner->id ?>"><?= e($learner->getFullName()) ?></a></li>
            <li class="breadcrumb-item active">Edit</li>
        </ol>
    </nav>
    <h3 class="fw-bold"><i class="bi bi-pencil me-2"></i>Edit Learner</h3>
</div>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">

                <?php if ($errors = flash('errors')): ?>
                <div class="alert alert-danger">
                    <i class="bi bi-exclamation-triangle me-2"></i>
                    <strong>Please fix the following errors:</strong>
                    <ul class="mb-0 mt-2">
                        <?php foreach ($errors as $field => $msgs): ?>
                            <?php foreach ((array)$msgs as $msg): ?>
                                <li><?= e($msg) ?></li>
                            <?php endforeach; ?>
                        <?php endforeach; ?>
                    </ul>
                </div>
                <?php endif; ?>

                <form action="/learners/<?= $learner->id ?>" method="POST">
                    <?= csrf_field() ?>
                    <?= method_field('PUT') ?>

                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label">First Name <span class="text-danger">*</span></label>
                            <input type="text" name="first_name" class="form-control" required
                                   value="<?= e(old('first_name') ?: $learner->first_name) ?>">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Middle Name</label>
                            <input type="text" name="middle_name" class="form-control"
                                   value="<?= e(old('middle_name') ?: $learner->middle_name) ?>">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Last Name <span class="text-danger">*</span></label>
                            <input type="text" name="last_name" class="form-control" required
                                   value="<?= e(old('last_name') ?: $learner->last_name) ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">LRN</label>
                            <input type="text" name="lrn" class="form-control"
                                   value="<?= e(old('lrn') ?: $learner->lrn) ?>" maxlength="20">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Grade Level <span class="text-danger">*</span></label>
                            <select name="grade_level" class="form-select" required>
                                <?php foreach ($gradeLevels as $value => $label): ?>
                                    <option value="<?= $value ?>" <?= (old('grade_level') ?: $learner->grade_level) == $value ? 'selected' : '' ?>>
                                        <?= e($label) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Birth Date</label>
                            <input type="date" name="birth_date" class="form-control"
                                   value="<?= e(old('birth_date') ?: $learner->birth_date) ?>">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Gender</label>
                            <select name="gender" class="form-select">
                                <option value="">Select</option>
                                <option value="male" <?= (old('gender') ?: $learner->gender) === 'male' ? 'selected' : '' ?>>Male</option>
                                <option value="female" <?= (old('gender') ?: $learner->gender) === 'female' ? 'selected' : '' ?>>Female</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Mother Tongue</label>
                            <select name="mother_tongue" class="form-select">
                                <?php $mt = old('mother_tongue') ?: ($learner->mother_tongue ?? 'Hiligaynon'); ?>
                                <option value="Hiligaynon" <?= $mt === 'Hiligaynon' ? 'selected' : '' ?>>Hiligaynon</option>
                                <option value="Filipino" <?= $mt === 'Filipino' ? 'selected' : '' ?>>Filipino</option>
                                <option value="English" <?= $mt === 'English' ? 'selected' : '' ?>>English</option>
                                <option value="Cebuano" <?= $mt === 'Cebuano' ? 'selected' : '' ?>>Cebuano</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Notes</label>
                            <textarea name="notes" class="form-control" rows="3"><?= e(old('notes') ?: $learner->notes) ?></textarea>
                        </div>
                    </div>

                    <hr class="my-4">

                    <div class="d-flex justify-content-between">
                        <a href="/learners/<?= $learner->id ?>" class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-left me-1"></i>Cancel
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-lg me-1"></i>Save Changes
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
