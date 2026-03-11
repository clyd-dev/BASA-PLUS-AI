<?php
/**
 * Create Learner View
 */
$gradeLevels = $gradeLevels ?? [];
?>

<div class="page-header">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="/learners">Learners</a></li>
            <li class="breadcrumb-item active">Add Learner</li>
        </ol>
    </nav>
    <h3 class="fw-bold"><i class="bi bi-person-plus me-2"></i>Add New Learner</h3>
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

                <form action="/learners" method="POST">
                    <?= csrf_field() ?>

                    <div class="row g-3">
                        <!-- First Name -->
                        <div class="col-md-4">
                            <label class="form-label">First Name <span class="text-danger">*</span></label>
                            <input type="text" name="first_name" class="form-control" required
                                   value="<?= e(old('first_name')) ?>" placeholder="Juan">
                        </div>

                        <!-- Middle Name -->
                        <div class="col-md-4">
                            <label class="form-label">Middle Name</label>
                            <input type="text" name="middle_name" class="form-control"
                                   value="<?= e(old('middle_name')) ?>" placeholder="Santos">
                        </div>

                        <!-- Last Name -->
                        <div class="col-md-4">
                            <label class="form-label">Last Name <span class="text-danger">*</span></label>
                            <input type="text" name="last_name" class="form-control" required
                                   value="<?= e(old('last_name')) ?>" placeholder="Dela Cruz">
                        </div>

                        <!-- LRN -->
                        <div class="col-md-6">
                            <label class="form-label">LRN (Learner Reference Number)</label>
                            <input type="text" name="lrn" class="form-control"
                                   value="<?= e(old('lrn')) ?>" placeholder="e.g. 123456789012"
                                   maxlength="20">
                            <div class="form-text">DepEd-issued Learner Reference Number</div>
                        </div>

                        <!-- Grade Level -->
                        <div class="col-md-6">
                            <label class="form-label">Grade Level <span class="text-danger">*</span></label>
                            <select name="grade_level" class="form-select" required>
                                <option value="">Select Grade Level</option>
                                <?php foreach ($gradeLevels as $value => $label): ?>
                                    <option value="<?= $value ?>" <?= old('grade_level') == $value ? 'selected' : '' ?>>
                                        <?= e($label) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <!-- Birth Date -->
                        <div class="col-md-4">
                            <label class="form-label">Birth Date</label>
                            <input type="date" name="birth_date" class="form-control"
                                   value="<?= e(old('birth_date')) ?>">
                        </div>

                        <!-- Gender -->
                        <div class="col-md-4">
                            <label class="form-label">Gender</label>
                            <select name="gender" class="form-select">
                                <option value="">Select</option>
                                <option value="male" <?= old('gender') === 'male' ? 'selected' : '' ?>>Male</option>
                                <option value="female" <?= old('gender') === 'female' ? 'selected' : '' ?>>Female</option>
                            </select>
                        </div>

                        <!-- Mother Tongue -->
                        <div class="col-md-4">
                            <label class="form-label">Mother Tongue</label>
                            <select name="mother_tongue" class="form-select">
                                <option value="Hiligaynon" <?= old('mother_tongue', 'Hiligaynon') === 'Hiligaynon' ? 'selected' : '' ?>>Hiligaynon</option>
                                <option value="Filipino" <?= old('mother_tongue') === 'Filipino' ? 'selected' : '' ?>>Filipino</option>
                                <option value="English" <?= old('mother_tongue') === 'English' ? 'selected' : '' ?>>English</option>
                                <option value="Cebuano" <?= old('mother_tongue') === 'Cebuano' ? 'selected' : '' ?>>Cebuano</option>
                            </select>
                        </div>

                        <!-- Notes -->
                        <div class="col-12">
                            <label class="form-label">Notes</label>
                            <textarea name="notes" class="form-control" rows="3"
                                      placeholder="Any additional notes about this learner..."><?= e(old('notes')) ?></textarea>
                        </div>
                    </div>

                    <hr class="my-4">

                    <div class="d-flex justify-content-between">
                        <a href="/learners" class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-left me-1"></i>Cancel
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-lg me-1"></i>Add Learner
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
