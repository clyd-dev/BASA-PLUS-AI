<?php
/**
 * Forgot Password View
 * Password reset request form.
 */
$errors = flash('errors') ?? [];
?>

<div class="text-center mb-4">
    <h4 class="fw-bold"><i class="bi bi-key me-2"></i>Forgot Password</h4>
    <p class="text-muted">Enter your email address and we'll send you a reset link.</p>
</div>

<?php if (flash('success')): ?>
<div class="alert alert-success">
    <i class="bi bi-check-circle me-2"></i><?= e(flash('success')) ?>
</div>
<?php endif; ?>

<form action="/forgot-password" method="POST">
    <?= csrf_field() ?>

    <div class="mb-3">
        <label for="email" class="form-label">Email Address</label>
        <div class="input-group">
            <span class="input-group-text"><i class="bi bi-envelope"></i></span>
            <input type="email" name="email" id="email" class="form-control <?= isset($errors['email']) ? 'is-invalid' : '' ?>"
                   value="<?= e(flash('old_email') ?? '') ?>" required autofocus
                   placeholder="Enter your registered email">
            <?php if (isset($errors['email'])): ?>
            <div class="invalid-feedback"><?= e($errors['email']) ?></div>
            <?php endif; ?>
        </div>
    </div>

    <button type="submit" class="btn btn-primary w-100 mb-3">
        <i class="bi bi-send me-1"></i>Send Reset Link
    </button>

    <div class="text-center">
        <a href="/login" class="text-decoration-none">
            <i class="bi bi-arrow-left me-1"></i>Back to Login
        </a>
    </div>
</form>
