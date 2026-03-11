<?php
/**
 * Reset Password View
 * Set new password using reset token.
 */
$errors = flash('errors') ?? [];
$token = $token ?? '';
$email = $email ?? '';
?>

<div class="text-center mb-4">
    <h4 class="fw-bold"><i class="bi bi-shield-lock me-2"></i>Reset Password</h4>
    <p class="text-muted">Enter your new password below.</p>
</div>

<form action="/reset-password" method="POST">
    <?= csrf_field() ?>
    <input type="hidden" name="token" value="<?= e($token) ?>">

    <div class="mb-3">
        <label for="email" class="form-label">Email Address</label>
        <div class="input-group">
            <span class="input-group-text"><i class="bi bi-envelope"></i></span>
            <input type="email" name="email" id="email" class="form-control <?= isset($errors['email']) ? 'is-invalid' : '' ?>"
                   value="<?= e($email) ?>" required readonly>
            <?php if (isset($errors['email'])): ?>
            <div class="invalid-feedback"><?= e($errors['email']) ?></div>
            <?php endif; ?>
        </div>
    </div>

    <div class="mb-3">
        <label for="password" class="form-label">New Password</label>
        <div class="input-group">
            <span class="input-group-text"><i class="bi bi-lock"></i></span>
            <input type="password" name="password" id="password" class="form-control <?= isset($errors['password']) ? 'is-invalid' : '' ?>"
                   required minlength="6" placeholder="Enter new password">
            <?php if (isset($errors['password'])): ?>
            <div class="invalid-feedback"><?= e($errors['password']) ?></div>
            <?php endif; ?>
        </div>
        <div class="form-text">Minimum 6 characters.</div>
    </div>

    <div class="mb-3">
        <label for="password_confirmation" class="form-label">Confirm Password</label>
        <div class="input-group">
            <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
            <input type="password" name="password_confirmation" id="password_confirmation" class="form-control"
                   required placeholder="Confirm new password">
        </div>
    </div>

    <button type="submit" class="btn btn-primary w-100 mb-3">
        <i class="bi bi-check-lg me-1"></i>Reset Password
    </button>

    <div class="text-center">
        <a href="/login" class="text-decoration-none">
            <i class="bi bi-arrow-left me-1"></i>Back to Login
        </a>
    </div>
</form>
