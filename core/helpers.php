<?php

/**
 * BASA-PLUS-AI Helper Functions
 * 
 * Global helper functions available throughout the application.
 */

if (!function_exists('env')) {
    /**
     * Get environment variable value
     */
    function env(string $key, $default = null)
    {
        $value = $_ENV[$key] ?? getenv($key);
        
        if ($value === false) {
            return $default;
        }
        
        // Convert string booleans
        switch (strtolower($value)) {
            case 'true':
            case '(true)':
                return true;
            case 'false':
            case '(false)':
                return false;
            case 'null':
            case '(null)':
                return null;
            case 'empty':
            case '(empty)':
                return '';
        }
        
        return $value;
    }
}

if (!function_exists('app')) {
    /**
     * Get application instance
     */
    function app(): \Core\Application
    {
        return \Core\Application::$app;
    }
}

if (!function_exists('config')) {
    /**
     * Get configuration value
     */
    function config(string $key, $default = null)
    {
        static $configs = [];
        
        $parts = explode('.', $key);
        $file = array_shift($parts);
        
        if (!isset($configs[$file])) {
            $path = ROOT_PATH . "/config/{$file}.php";
            if (file_exists($path)) {
                $configs[$file] = require $path;
            } else {
                return $default;
            }
        }
        
        $value = $configs[$file];
        
        foreach ($parts as $part) {
            if (is_array($value) && isset($value[$part])) {
                $value = $value[$part];
            } else {
                return $default;
            }
        }
        
        return $value;
    }
}

if (!function_exists('view')) {
    /**
     * Render a view
     */
    function view(string $view, array $params = []): string
    {
        return app()->view->render($view, $params);
    }
}

if (!function_exists('redirect')) {
    /**
     * Redirect to URL
     */
    function redirect(string $url): void
    {
        app()->response->redirect($url);
    }
}

if (!function_exists('url')) {
    /**
     * Generate URL
     */
    function url(string $path): string
    {
        return '/' . ltrim($path, '/');
    }
}

if (!function_exists('asset')) {
    /**
     * Generate asset URL
     */
    function asset(string $path): string
    {
        return '/' . ltrim($path, '/');
    }
}

if (!function_exists('auth')) {
    /**
     * Get authenticated user
     */
    function auth(): ?\Core\UserInterface
    {
        return app()->getUser();
    }
}

if (!function_exists('session')) {
    /**
     * Get session instance or value
     */
    function session(?string $key = null, $default = null)
    {
        if ($key === null) {
            return app()->session;
        }
        
        return app()->session->get($key, $default);
    }
}

if (!function_exists('flash')) {
    /**
     * Set or get flash message
     */
    function flash(string $key, $value = null)
    {
        if ($value !== null) {
            app()->session->setFlash($key, $value);
            return null;
        }
        
        return app()->session->getFlash($key);
    }
}

if (!function_exists('old')) {
    /**
     * Get old input value
     */
    function old(string $field, $default = ''): string
    {
        return flash("old_{$field}") ?? $default;
    }
}

if (!function_exists('csrf_token')) {
    /**
     * Get CSRF token
     */
    function csrf_token(): string
    {
        $token = session('csrf_token');
        if (!$token) {
            $token = bin2hex(random_bytes(32));
            app()->session->set('csrf_token', $token);
        }
        return $token;
    }
}

if (!function_exists('csrf_field')) {
    /**
     * Generate CSRF field HTML
     */
    function csrf_field(): string
    {
        return '<input type="hidden" name="csrf_token" value="' . csrf_token() . '">';
    }
}

if (!function_exists('method_field')) {
    /**
     * Generate method field for PUT/DELETE
     */
    function method_field(string $method): string
    {
        return '<input type="hidden" name="_method" value="' . strtoupper($method) . '">';
    }
}

if (!function_exists('e')) {
    /**
     * Escape HTML
     */
    function e($value): string
    {
        return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
    }
}

if (!function_exists('dd')) {
    /**
     * Dump and die
     */
    function dd(...$vars): void
    {
        echo '<pre>';
        foreach ($vars as $var) {
            var_dump($var);
        }
        echo '</pre>';
        die();
    }
}

if (!function_exists('dump')) {
    /**
     * Dump variable
     */
    function dump(...$vars): void
    {
        echo '<pre>';
        foreach ($vars as $var) {
            var_dump($var);
        }
        echo '</pre>';
    }
}

if (!function_exists('now')) {
    /**
     * Get current datetime
     */
    function now(): string
    {
        return date('Y-m-d H:i:s');
    }
}

if (!function_exists('storage_path')) {
    /**
     * Get storage path
     */
    function storage_path(string $path = ''): string
    {
        return app()->storagePath($path);
    }
}

if (!function_exists('public_path')) {
    /**
     * Get public path
     */
    function public_path(string $path = ''): string
    {
        return app()->publicPath($path);
    }
}

if (!function_exists('format_date')) {
    /**
     * Format date
     */
    function format_date($date, string $format = 'M d, Y'): string
    {
        if (!$date) return '';
        $timestamp = is_string($date) ? strtotime($date) : $date;
        return date($format, $timestamp);
    }
}

if (!function_exists('json_response')) {
    /**
     * Return JSON response
     */
    function json_response(array $data, int $statusCode = 200): string
    {
        return app()->response->json($data, $statusCode);
    }
}

if (!function_exists('calculate_reading_level')) {
    /**
     * Calculate reading level based on accuracy
     */
    function calculate_reading_level(float $accuracy): string
    {
        if ($accuracy >= 97) {
            return 'independent';
        } elseif ($accuracy >= 90) {
            return 'instructional';
        } else {
            return 'frustration';
        }
    }
}

if (!function_exists('calculate_wpm')) {
    /**
     * Calculate words per minute
     */
    function calculate_wpm(int $wordCount, float $seconds): float
    {
        if ($seconds <= 0) return 0;
        return round(($wordCount / $seconds) * 60, 1);
    }
}
