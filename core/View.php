<?php

/**
 * BASA-PLUS-AI View Engine
 * 
 * Template rendering with layout support.
 * Similar to Laravel Blade but using pure PHP.
 */

namespace Core;

class View
{
    protected string $layout = 'main';
    protected array $data = [];

    /**
     * Render a view with layout
     */
    public function render(string $view, array $params = []): string
    {
        $viewContent = $this->renderView($view, $params);
        $layoutContent = $this->renderLayout();
        
        return str_replace('{{content}}', $viewContent, $layoutContent);
    }

    /**
     * Render view without layout
     */
    public function renderPartial(string $view, array $params = []): string
    {
        return $this->renderView($view, $params);
    }

    /**
     * Render the layout file
     */
    protected function renderLayout(): string
    {
        $layoutPath = Application::$app->rootPath . "/resources/views/layouts/{$this->layout}.php";
        
        if (!file_exists($layoutPath)) {
            throw new \Exception("Layout file not found: {$this->layout}");
        }
        
        ob_start();
        include $layoutPath;
        return ob_get_clean();
    }

    /**
     * Render a view file
     */
    protected function renderView(string $view, array $params = []): string
    {
        // Convert dot notation to path (e.g., 'auth.login' -> 'auth/login')
        $viewPath = str_replace('.', '/', $view);
        $fullPath = Application::$app->rootPath . "/resources/views/{$viewPath}.php";
        
        if (!file_exists($fullPath)) {
            throw new \Exception("View file not found: {$view}");
        }
        
        // Merge with shared data
        $params = array_merge($this->data, $params);
        
        // Extract variables for use in view
        extract($params);
        
        ob_start();
        include $fullPath;
        return ob_get_clean();
    }

    /**
     * Render error page
     */
    public function renderError(\Exception $e): string
    {
        $code = $e->getCode() ?: 500;
        $message = $e->getMessage();
        
        // Check for custom error view
        $errorViewPath = Application::$app->rootPath . "/resources/views/errors/{$code}.php";
        
        if (file_exists($errorViewPath)) {
            return $this->render("errors.{$code}", [
                'code' => $code,
                'message' => $message
            ]);
        }
        
        // Default error display
        return $this->renderDefaultError($code, $message);
    }

    /**
     * Default error template
     */
    protected function renderDefaultError(int $code, string $message): string
    {
        return <<<HTML
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Error {$code} - BASA-PLUS-AI</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        .error-container {
            text-align: center;
            padding: 2rem;
        }
        h1 {
            font-size: 6rem;
            margin: 0;
            opacity: 0.8;
        }
        p {
            font-size: 1.5rem;
            margin: 1rem 0;
        }
        a {
            color: white;
            text-decoration: none;
            padding: 0.75rem 1.5rem;
            border: 2px solid white;
            border-radius: 5px;
            display: inline-block;
            margin-top: 1rem;
            transition: all 0.3s ease;
        }
        a:hover {
            background: white;
            color: #667eea;
        }
    </style>
</head>
<body>
    <div class="error-container">
        <h1>{$code}</h1>
        <p>{$message}</p>
        <a href="/">Go Home</a>
    </div>
</body>
</html>
HTML;
    }

    /**
     * Set layout
     */
    public function setLayout(string $layout): self
    {
        $this->layout = $layout;
        return $this;
    }

    /**
     * Share data across all views
     */
    public function share(string $key, $value): self
    {
        $this->data[$key] = $value;
        return $this;
    }

    /**
     * Include a partial view
     */
    public static function include(string $view, array $params = []): string
    {
        return Application::$app->view->renderPartial($view, $params);
    }

    /**
     * Escape HTML output
     */
    public static function e($value): string
    {
        return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
    }

    /**
     * Format date
     */
    public static function formatDate($date, string $format = 'M d, Y'): string
    {
        if (!$date) return '';
        $timestamp = is_string($date) ? strtotime($date) : $date;
        return date($format, $timestamp);
    }

    /**
     * Generate asset URL
     */
    public static function asset(string $path): string
    {
        $basePath = rtrim($_SERVER['SCRIPT_NAME'], '/index.php');
        return $basePath . '/' . ltrim($path, '/');
    }

    /**
     * Generate URL
     */
    public static function url(string $path): string
    {
        return '/' . ltrim($path, '/');
    }

    /**
     * Check if user has role
     */
    public static function hasRole(string $role): bool
    {
        $user = Application::$app->getUser();
        return $user && $user->role === $role;
    }

    /**
     * Get authenticated user
     */
    public static function auth(): ?UserInterface
    {
        return Application::$app->getUser();
    }

    /**
     * Get old input value (for form repopulation)
     */
    public static function old(string $field, $default = ''): string
    {
        return Application::$app->session->getFlash("old_{$field}") ?? $default;
    }

    /**
     * Get error message for field
     */
    public static function error(string $field): ?string
    {
        $errors = Application::$app->session->getFlash('errors') ?? [];
        return $errors[$field][0] ?? null;
    }

    /**
     * Check if field has error
     */
    public static function hasError(string $field): bool
    {
        $errors = Application::$app->session->getFlash('errors') ?? [];
        return isset($errors[$field]);
    }

    /**
     * Get CSRF token field
     */
    public static function csrf(): string
    {
        $token = Application::$app->session->get('csrf_token');
        if (!$token) {
            $token = bin2hex(random_bytes(32));
            Application::$app->session->set('csrf_token', $token);
        }
        return '<input type="hidden" name="csrf_token" value="' . $token . '">';
    }

    /**
     * Get method field for PUT/DELETE
     */
    public static function method(string $method): string
    {
        return '<input type="hidden" name="_method" value="' . strtoupper($method) . '">';
    }
}
