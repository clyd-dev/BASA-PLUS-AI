<div class="auth-card">
    <div class="auth-header">
        <div class="auth-logo">
            <i class="bi bi-person-plus"></i>
        </div>
        <h1>Create Account</h1>
        <p>Join BASA-PLUS-AI to help learners read better</p>
    </div>

    <div class="auth-body">
        <form action="/register" method="POST">
            <?= csrf_field() ?>

            <div class="form-floating mb-3">
                <input type="text" class="form-control <?= \Core\View::hasError('name') ? 'is-invalid' : '' ?>"
                       id="name" name="name" placeholder="Full Name"
                       value="<?= old('name') ?>" required autofocus>
                <label for="name"><i class="bi bi-person me-1"></i>Full Name</label>
                <?php if (\Core\View::hasError('name')): ?>
                    <div class="invalid-feedback"><?= \Core\View::error('name') ?></div>
                <?php endif; ?>
            </div>

            <div class="form-floating mb-3">
                <input type="email" class="form-control <?= \Core\View::hasError('email') ? 'is-invalid' : '' ?>"
                       id="email" name="email" placeholder="Email"
                       value="<?= old('email') ?>" required>
                <label for="email"><i class="bi bi-envelope me-1"></i>Email Address</label>
                <?php if (\Core\View::hasError('email')): ?>
                    <div class="invalid-feedback"><?= \Core\View::error('email') ?></div>
                <?php endif; ?>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold"><i class="bi bi-person-badge me-1"></i>I am a:</label>
                <div class="d-flex gap-3">
                    <div class="form-check flex-fill">
                        <input class="form-check-input" type="radio" name="role" id="roleTeacher"
                               value="teacher" <?= old('role', 'teacher') === 'teacher' ? 'checked' : '' ?>>
                        <label class="form-check-label" for="roleTeacher">
                            <i class="bi bi-mortarboard me-1"></i>Teacher
                        </label>
                    </div>
                    <div class="form-check flex-fill">
                        <input class="form-check-input" type="radio" name="role" id="roleParent"
                               value="parent" <?= old('role') === 'parent' ? 'checked' : '' ?>>
                        <label class="form-check-label" for="roleParent">
                            <i class="bi bi-people me-1"></i>Parent / Guardian
                        </label>
                    </div>
                </div>
            </div>

            <div class="form-floating mb-3">
                <input type="tel" class="form-control" id="phone" name="phone"
                       placeholder="Phone" value="<?= old('phone') ?>">
                <label for="phone"><i class="bi bi-telephone me-1"></i>Phone Number (optional)</label>
            </div>

            <div class="form-floating mb-3">
                <input type="password" class="form-control <?= \Core\View::hasError('password') ? 'is-invalid' : '' ?>"
                       id="password" name="password" placeholder="Password" required>
                <label for="password"><i class="bi bi-lock me-1"></i>Password (min 6 characters)</label>
                <?php if (\Core\View::hasError('password')): ?>
                    <div class="invalid-feedback"><?= \Core\View::error('password') ?></div>
                <?php endif; ?>
            </div>

            <div class="form-floating mb-4">
                <input type="password" class="form-control" id="password_confirmation"
                       name="password_confirmation" placeholder="Confirm Password" required>
                <label for="password_confirmation"><i class="bi bi-lock-fill me-1"></i>Confirm Password</label>
            </div>

            <button type="submit" class="btn btn-primary w-100 mb-3">
                <i class="bi bi-person-plus me-2"></i>Create Account
            </button>

            <p class="text-center text-muted mb-0">
                Already have an account?
                <a href="/login" class="text-decoration-none fw-bold">Sign in</a>
            </p>
        </form>
    </div>
</div>
