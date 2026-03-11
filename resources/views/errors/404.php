<?php
/**
 * 404 Error View
 * Page not found error page (standalone, no layout).
 */
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Page Not Found - BASA-PLUS-AI</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.2/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .error-card {
            background: #fff;
            border-radius: 16px;
            padding: 3rem;
            text-align: center;
            max-width: 500px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.2);
        }
        .error-code {
            font-size: 6rem;
            font-weight: 900;
            color: #0d6efd;
            line-height: 1;
            margin-bottom: 0.5rem;
        }
        .error-icon {
            font-size: 3rem;
            color: #6c757d;
            margin-bottom: 1rem;
        }
    </style>
</head>
<body>
    <div class="error-card">
        <div class="error-code">404</div>
        <div class="error-icon"><i class="bi bi-search"></i></div>
        <h4 class="fw-bold mb-2">Page Not Found</h4>
        <p class="text-muted mb-4">
            The page you are looking for doesn't exist or has been moved.
        </p>
        <div class="d-flex gap-2 justify-content-center">
            <a href="/" class="btn btn-primary">
                <i class="bi bi-house me-1"></i>Home
            </a>
            <a href="/dashboard" class="btn btn-outline-primary">
                <i class="bi bi-speedometer2 me-1"></i>Dashboard
            </a>
            <button onclick="history.back()" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-1"></i>Go Back
            </button>
        </div>
        <div class="mt-4">
            <small class="text-muted">BASA-PLUS-AI &mdash; Sagay City Division</small>
        </div>
    </div>
</body>
</html>
