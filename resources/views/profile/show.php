<?php
/**
 * Profile View
 * User profile management - view and edit personal info, change password.
 */
$user = $user ?? null;
$school = $school ?? null;
$errors = flash('errors') ?? [];
?>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="page-header mb-4">
            <h3 class="fw-bold mb-1"><i class="bi bi-person-circle me-2"></i>My Profile</h3>
            <p class="page-subtitle mb-0">Manage your account information and password.</p>
        </div>

        <!-- Profile Info Card -->
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white fw-semibold">
                <i class="bi bi-person me-2"></i>Personal Information
            </div>
            <div class="card-body">
                <form action="/profile/update" method="POST">
                    <?= csrf_field() ?>

                    <div class="row align-items-center mb-4">
                        <div class="col-auto">
                            <div class="learner-avatar" style="width:72px;height:72px;font-size:1.8rem;">
                                <?= strtoupper(substr($user->name ?? 'U', 0, 2)) ?>
                            </div>
                        </div>
                        <div class="col">
                            <h5 class="fw-bold mb-0"><?= e($user->name ?? '') ?></h5>
                            <span class="badge bg-<?= ($user->role ?? '') === 'admin' ? 'danger' : (($user->role ?? '') === 'teacher' ? 'primary' : 'success') ?> mt-1">
                                <?= ucfirst(e($user->role ?? '')) ?>
                            </span>
                            <?php if ($school): ?>
                            <br><small class="text-muted"><i class="bi bi-building me-1"></i><?= e($school->name ?? '') ?></small>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="name" class="form-label">Full Name <span class="text-danger">*</span></label>
                            <input type="text" name="name" id="name" class="form-control <?= isset($errors['name']) ? 'is-invalid' : '' ?>"
                                   value="<?= e($user->name ?? '') ?>" required>
                            <?php if (isset($errors['name'])): ?>
                            <div class="invalid-feedback"><?= e($errors['name']) ?></div>
                            <?php endif; ?>
                        </div>
                        <div class="col-md-6">
                            <label for="email" class="form-label">Email Address <span class="text-danger">*</span></label>
                            <input type="email" name="email" id="email" class="form-control <?= isset($errors['email']) ? 'is-invalid' : '' ?>"
                                   value="<?= e($user->email ?? '') ?>" required>
                            <?php if (isset($errors['email'])): ?>
                            <div class="invalid-feedback"><?= e($errors['email']) ?></div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="phone" class="form-label">Phone Number</label>
                            <input type="text" name="phone" id="phone" class="form-control"
                                   value="<?= e($user->phone ?? '') ?>" placeholder="e.g., 09171234567">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Role</label>
                            <input type="text" class="form-control" value="<?= ucfirst(e($user->role ?? '')) ?>" disabled>
                            <div class="form-text">Contact an admin to change your role.</div>
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Member Since</label>
                            <input type="text" class="form-control" 
                                   value="<?= isset($user->created_at) ? date('F j, Y', strtotime($user->created_at)) : '--' ?>" disabled>
                        </div>
                        <?php if ($school): ?>
                        <div class="col-md-6">
                            <label class="form-label">School</label>
                            <input type="text" class="form-control" value="<?= e($school->name ?? '') ?>" disabled>
                        </div>
                        <?php endif; ?>
                    </div>

                    <div class="text-end">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-lg me-1"></i>Update Profile
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Change Password Card -->
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-semibold">
                <i class="bi bi-key me-2"></i>Change Password
            </div>
            <div class="card-body">
                <form action="/profile/password" method="POST">
                    <?= csrf_field() ?>

                    <div class="mb-3">
                        <label for="current_password" class="form-label">Current Password <span class="text-danger">*</span></label>
                        <input type="password" name="current_password" id="current_password" class="form-control" required>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="password" class="form-label">New Password <span class="text-danger">*</span></label>
                            <input type="password" name="password" id="password" class="form-control <?= isset($errors['password']) ? 'is-invalid' : '' ?>"
                                   required minlength="6">
                            <?php if (isset($errors['password'])): ?>
                            <div class="invalid-feedback"><?= e($errors['password']) ?></div>
                            <?php endif; ?>
                            <div class="form-text">Minimum 6 characters.</div>
                        </div>
                        <div class="col-md-6">
                            <label for="password_confirmation" class="form-label">Confirm New Password <span class="text-danger">*</span></label>
                            <input type="password" name="password_confirmation" id="password_confirmation" class="form-control" required>
                        </div>
                    </div>

                    <div class="text-end">
                        <button type="submit" class="btn btn-warning">
                            <i class="bi bi-key me-1"></i>Change Password
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
