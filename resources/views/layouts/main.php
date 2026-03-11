<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle ?? 'BASA-PLUS-AI') ?> - BASA-PLUS-AI</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.2/font/bootstrap-icons.css" rel="stylesheet">
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
    <!-- Custom CSS -->
    <link href="/css/app.css" rel="stylesheet">
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
    <div class="container-fluid">
        <a class="navbar-brand fw-bold" href="/dashboard">
            <i class="bi bi-book-half me-2"></i>BASA-PLUS-AI
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNav">
            <?php if (!app()->isGuest()): ?>
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link" href="/dashboard"><i class="bi bi-speedometer2 me-1"></i>Dashboard</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/learners"><i class="bi bi-people me-1"></i>Learners</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/assessments"><i class="bi bi-clipboard-check me-1"></i>Assessments</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/interventions"><i class="bi bi-lightbulb me-1"></i>Interventions</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/practice"><i class="bi bi-controller me-1"></i>Practice</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/reports"><i class="bi bi-bar-chart-line me-1"></i>Reports</a>
                </li>
                <?php if (auth() && auth()->role === 'admin'): ?>
                <li class="nav-item">
                    <a class="nav-link" href="/admin"><i class="bi bi-gear me-1"></i>Admin</a>
                </li>
                <?php endif; ?>
            </ul>

            <ul class="navbar-nav ms-auto">
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
                        <i class="bi bi-person-circle me-1"></i>
                        <?= e(auth()->name ?? 'User') ?>
                        <span class="badge bg-light text-primary ms-1"><?= e(ucfirst(auth()->role ?? '')) ?></span>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="/profile"><i class="bi bi-person me-2"></i>Profile</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form action="/logout" method="POST" class="d-inline">
                                <?= csrf_field() ?>
                                <button type="submit" class="dropdown-item text-danger">
                                    <i class="bi bi-box-arrow-right me-2"></i>Logout
                                </button>
                            </form>
                        </li>
                    </ul>
                </li>
            </ul>
            <?php endif; ?>
        </div>
    </div>
</nav>

<!-- Flash Messages -->
<?php if (flash('success')): ?>
<div class="alert alert-success alert-dismissible fade show m-3 mb-0" role="alert">
    <i class="bi bi-check-circle me-2"></i><?= e(flash('success')) ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>

<?php if (flash('error')): ?>
<div class="alert alert-danger alert-dismissible fade show m-3 mb-0" role="alert">
    <i class="bi bi-exclamation-triangle me-2"></i><?= e(flash('error')) ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>

<?php if (flash('info')): ?>
<div class="alert alert-info alert-dismissible fade show m-3 mb-0" role="alert">
    <i class="bi bi-info-circle me-2"></i><?= e(flash('info')) ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>

<!-- Main Content -->
<main class="container-fluid py-4">
    {{content}}
</main>

<!-- Footer -->
<footer class="bg-light border-top mt-auto py-3">
    <div class="container-fluid">
        <div class="row text-center text-md-start">
            <div class="col-md-6">
                <small class="text-muted">
                    &copy; <?= date('Y') ?> BASA-PLUS-AI &mdash;
                    Bantay at Suporta sa Angkop na Pagbasa
                </small>
            </div>
            <div class="col-md-6 text-md-end">
                <small class="text-muted">
                    Sagay City Division &bull; DepEd Region VI
                </small>
            </div>
        </div>
    </div>
</footer>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<!-- Custom JS -->
<script src="/js/app.js"></script>

</body>
</html>
