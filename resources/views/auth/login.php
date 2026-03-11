<div class="auth-card">
    <div class="auth-header">
        <div class="auth-logo">
            <i class="bi bi-book-half"></i>
        </div>
        <h1>BASA-PLUS-AI</h1>
        <p>Bantay at Suporta sa Angkop na Pagbasa</p>
    </div>

    <div class="auth-body">
        <h5 class="text-center mb-4">Welcome Back</h5>

        <form action="/login" method="POST">
            <?= csrf_field() ?>

            <div class="form-floating mb-3">
                <input type="email" class="form-control <?= \Core\View::hasError('email') ? 'is-invalid' : '' ?>"
                       id="email" name="email" placeholder="Email"
                       value="<?= old('email') ?>" required autofocus>
                <label for="email"><i class="bi bi-envelope me-1"></i>Email Address</label>
                <?php if (\Core\View::hasError('email')): ?>
                    <div class="invalid-feedback"><?= \Core\View::error('email') ?></div>
                <?php endif; ?>
            </div>

            <div class="form-floating mb-3">
                <input type="password" class="form-control <?= \Core\View::hasError('password') ? 'is-invalid' : '' ?>"
                       id="password" name="password" placeholder="Password" required>
                <label for="password"><i class="bi bi-lock me-1"></i>Password</label>
                <?php if (\Core\View::hasError('password')): ?>
                    <div class="invalid-feedback"><?= \Core\View::error('password') ?></div>
                <?php endif; ?>
            </div>

            <div class="d-flex justify-content-between align-items-center mb-4">
                <div class="form-check">
                    <input type="checkbox" class="form-check-input" id="remember" name="remember">
                    <label class="form-check-label" for="remember">Remember me</label>
                </div>
                <a href="/forgot-password" class="text-decoration-none small">Forgot password?</a>
            </div>

            <button type="submit" class="btn btn-primary w-100 mb-3">
                <i class="bi bi-box-arrow-in-right me-2"></i>Sign In
            </button>

            <p class="text-center text-muted mb-0">
                Don't have an account?
                <a href="/register" class="text-decoration-none fw-bold">Register here</a>
            </p>
        </form>
    </div>
</div>
