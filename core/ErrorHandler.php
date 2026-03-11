<?php

/**
 * BASA-PLUS-AI Error Handler
 * 
 * Centralized error and exception handling.
 * Provides user-friendly error pages in production
 * and detailed error info in development.
 */

namespace Core;

class ErrorHandler
{
    /**
     * Register error and exception handlers
     */
    public static function register(): void
    {
        set_error_handler([self::class, 'handleError']);
        set_exception_handler([self::class, 'handleException']);
        register_shutdown_function([self::class, 'handleShutdown']);
    }

    /**
     * Convert PHP errors to ErrorException
     */
    public static function handleError(int $severity, string $message, string $file, int $line): bool
    {
        if (!(error_reporting() & $severity)) {
            return false;
        }

        throw new \ErrorException($message, 0, $severity, $file, $line);
    }

    /**
     * Handle uncaught exceptions
     */
    public static function handleException(\Throwable $e): void
    {
        $code = $e->getCode();

        // Map exception codes to HTTP status codes
        $httpCode = match (true) {
            $code === 404 => 404,
            $code === 403 => 403,
            $code === 401 => 401,
            $code >= 400 && $code < 600 => $code,
            default => 500
        };

        // Log the error
        self::logError($e);

        // Check if this is an API request
        if (self::isApiRequest()) {
            self::sendJsonError($e, $httpCode);
            return;
        }

        // Send appropriate HTTP response
        http_response_code($httpCode);

        if ($httpCode === 404) {
            self::render404();
        } elseif (self::isDebug()) {
            self::renderDebugError($e, $httpCode);
        } else {
            self::renderProductionError($httpCode);
        }
    }

    /**
     * Handle fatal errors on shutdown
     */
    public static function handleShutdown(): void
    {
        $error = error_get_last();

        if ($error && in_array($error['type'], [E_ERROR, E_CORE_ERROR, E_COMPILE_ERROR, E_PARSE])) {
            $exception = new \ErrorException(
                $error['message'],
                0,
                $error['type'],
                $error['file'],
                $error['line']
            );
            self::handleException($exception);
        }
    }

    /**
     * Log error to file
     */
    private static function logError(\Throwable $e): void
    {
        $logDir = defined('ROOT_PATH') ? ROOT_PATH . '/storage/logs' : __DIR__ . '/../storage/logs';

        if (!is_dir($logDir)) {
            @mkdir($logDir, 0755, true);
        }

        $logFile = $logDir . '/error_' . date('Y-m-d') . '.log';

        $logEntry = sprintf(
            "[%s] %s: %s in %s:%d\nStack trace:\n%s\n\n",
            date('Y-m-d H:i:s'),
            get_class($e),
            $e->getMessage(),
            $e->getFile(),
            $e->getLine(),
            $e->getTraceAsString()
        );

        @file_put_contents($logFile, $logEntry, FILE_APPEND | LOCK_EX);
    }

    /**
     * Check if debug mode is enabled
     */
    private static function isDebug(): bool
    {
        return (defined('ROOT_PATH') && function_exists('env'))
            ? env('APP_DEBUG', false)
            : true;
    }

    /**
     * Check if this is an API request
     */
    private static function isApiRequest(): bool
    {
        $uri = $_SERVER['REQUEST_URI'] ?? '';
        $accept = $_SERVER['HTTP_ACCEPT'] ?? '';

        return str_starts_with($uri, '/api/')
            || str_contains($accept, 'application/json')
            || (isset($_SERVER['HTTP_X_REQUESTED_WITH'])
                && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest');
    }

    /**
     * Send JSON error response for API requests
     */
    private static function sendJsonError(\Throwable $e, int $httpCode): void
    {
        header('Content-Type: application/json');
        http_response_code($httpCode);

        $response = [
            'success' => false,
            'message' => $httpCode === 500 && !self::isDebug()
                ? 'Internal server error'
                : $e->getMessage(),
            'error' => [
                'code' => $httpCode
            ]
        ];

        if (self::isDebug()) {
            $response['error']['file'] = $e->getFile();
            $response['error']['line'] = $e->getLine();
            $response['error']['trace'] = explode("\n", $e->getTraceAsString());
        }

        echo json_encode($response, JSON_PRETTY_PRINT);
    }

    /**
     * Render 404 page
     */
    private static function render404(): void
    {
        $errorPage = (defined('ROOT_PATH') ? ROOT_PATH : dirname(__DIR__))
            . '/resources/views/errors/404.php';

        if (file_exists($errorPage)) {
            include $errorPage;
        } else {
            echo '<h1>404 - Page Not Found</h1>';
            echo '<p>The page you are looking for does not exist.</p>';
        }
    }

    /**
     * Render detailed debug error page (development only)
     */
    private static function renderDebugError(\Throwable $e, int $httpCode): void
    {
        ?>
        <!DOCTYPE html>
        <html lang="en">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>Error <?= $httpCode ?> - BASA-PLUS-AI</title>
            <style>
                * { margin: 0; padding: 0; box-sizing: border-box; }
                body { font-family: 'Segoe UI', system-ui, sans-serif; background: #1a1a2e; color: #eee; padding: 2rem; }
                .error-container { max-width: 900px; margin: 0 auto; }
                .error-header { background: #dc3545; padding: 1.5rem; border-radius: 8px 8px 0 0; }
                .error-header h1 { font-size: 1.2rem; font-weight: 600; }
                .error-header .code { font-size: 2rem; font-weight: 900; opacity: 0.7; }
                .error-body { background: #16213e; padding: 1.5rem; border-radius: 0 0 8px 8px; }
                .error-message { font-size: 1.1rem; margin-bottom: 1rem; color: #ff6b6b; font-weight: 600; }
                .error-file { color: #7f8c8d; font-size: 0.9rem; margin-bottom: 1.5rem; }
                .error-file code { color: #f39c12; background: rgba(255,255,255,0.1); padding: 2px 6px; border-radius: 3px; }
                .trace { background: #0f3460; border-radius: 6px; padding: 1rem; overflow-x: auto; }
                .trace h3 { font-size: 0.9rem; margin-bottom: 0.5rem; color: #999; text-transform: uppercase; }
                .trace pre { font-family: 'Consolas', monospace; font-size: 0.8rem; line-height: 1.6; color: #bbb; white-space: pre-wrap; }
                .trace .line { color: #e74c3c; }
                .footer { text-align: center; margin-top: 1.5rem; color: #555; font-size: 0.8rem; }
            </style>
        </head>
        <body>
            <div class="error-container">
                <div class="error-header">
                    <div class="code"><?= $httpCode ?></div>
                    <h1><?= htmlspecialchars(get_class($e)) ?></h1>
                </div>
                <div class="error-body">
                    <div class="error-message"><?= htmlspecialchars($e->getMessage()) ?></div>
                    <div class="error-file">
                        <code><?= htmlspecialchars($e->getFile()) ?></code> on line <code><?= $e->getLine() ?></code>
                    </div>
                    <div class="trace">
                        <h3>Stack Trace</h3>
                        <pre><?= htmlspecialchars($e->getTraceAsString()) ?></pre>
                    </div>
                </div>
                <div class="footer">BASA-PLUS-AI Debug Mode &mdash; Do not expose this in production</div>
            </div>
        </body>
        </html>
        <?php
    }

    /**
     * Render generic production error page
     */
    private static function renderProductionError(int $httpCode): void
    {
        $titles = [
            400 => 'Bad Request',
            401 => 'Unauthorized',
            403 => 'Forbidden',
            404 => 'Not Found',
            405 => 'Method Not Allowed',
            419 => 'Session Expired',
            429 => 'Too Many Requests',
            500 => 'Server Error',
            503 => 'Service Unavailable'
        ];
        $title = $titles[$httpCode] ?? 'Error';
        ?>
        <!DOCTYPE html>
        <html lang="en">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title><?= $title ?> - BASA-PLUS-AI</title>
            <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
            <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.2/font/bootstrap-icons.css" rel="stylesheet">
            <style>
                body { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 100vh; display: flex; align-items: center; justify-content: center; }
                .error-card { background: #fff; border-radius: 16px; padding: 3rem; text-align: center; max-width: 500px; box-shadow: 0 20px 60px rgba(0,0,0,0.2); }
                .error-code { font-size: 5rem; font-weight: 900; color: #dc3545; line-height: 1; }
            </style>
        </head>
        <body>
            <div class="error-card">
                <div class="error-code"><?= $httpCode ?></div>
                <h4 class="fw-bold mt-2 mb-3"><?= htmlspecialchars($title) ?></h4>
                <p class="text-muted mb-4">Something went wrong. Please try again later or contact support.</p>
                <div class="d-flex gap-2 justify-content-center">
                    <a href="/" class="btn btn-primary"><i class="bi bi-house me-1"></i>Home</a>
                    <button onclick="history.back()" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Go Back</button>
                </div>
                <div class="mt-4"><small class="text-muted">BASA-PLUS-AI &mdash; Sagay City Division</small></div>
            </div>
        </body>
        </html>
        <?php
    }
}
