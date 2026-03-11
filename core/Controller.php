<?php

/**
 * BASA-PLUS-AI Base Controller
 * 
 * Base controller class with common functionality.
 */

namespace Core;

abstract class Controller
{
    protected string $layout = 'main';
    protected array $middlewares = [];
    protected Request $request;
    protected Response $response;

    public function __construct()
    {
        $this->request = Application::$app->request;
        $this->response = Application::$app->response;
    }

    /**
     * Set the layout for this controller
     */
    public function setLayout(string $layout): void
    {
        $this->layout = $layout;
    }

    /**
     * Render a view
     */
    protected function render(string $view, array $params = []): string
    {
        Application::$app->view->setLayout($this->layout);
        return Application::$app->view->render($view, $params);
    }

    /**
     * Render partial view (without layout)
     */
    protected function renderPartial(string $view, array $params = []): string
    {
        return Application::$app->view->renderPartial($view, $params);
    }

    /**
     * Return JSON response
     */
    protected function json(array $data, int $statusCode = 200): string
    {
        return $this->response->json($data, $statusCode);
    }

    /**
     * Return success JSON response
     */
    protected function success(array $data = [], string $message = 'Success'): string
    {
        return $this->response->success($data, $message);
    }

    /**
     * Return error JSON response
     */
    protected function error(string $message, int $statusCode = 400, array $errors = []): string
    {
        return $this->response->error($message, $statusCode, $errors);
    }

    /**
     * Redirect to URL
     */
    protected function redirect(string $url): void
    {
        $this->response->redirect($url);
    }

    /**
     * Redirect back
     */
    protected function back(): void
    {
        $this->response->back();
    }

    /**
     * Redirect with flash message
     */
    protected function redirectWith(string $url, string $key, $value): void
    {
        Application::$app->session->setFlash($key, $value);
        $this->redirect($url);
    }

    /**
     * Get authenticated user
     */
    protected function user(): ?UserInterface
    {
        return Application::$app->getUser();
    }

    /**
     * Check if user is guest
     */
    protected function isGuest(): bool
    {
        return Application::$app->isGuest();
    }

    /**
     * Require authentication
     */
    protected function requireAuth(): void
    {
        if ($this->isGuest()) {
            Application::$app->session->setFlash('error', 'Please login to continue.');
            $this->redirect('/login');
        }
    }

    /**
     * Require specific role
     */
    protected function requireRole(string|array $roles): void
    {
        $this->requireAuth();
        
        $roles = is_array($roles) ? $roles : [$roles];
        $userRole = $this->user()->role ?? '';
        
        if (!in_array($userRole, $roles)) {
            throw new \Exception('Unauthorized access', 403);
        }
    }

    /**
     * Add middleware
     */
    protected function middleware(Middleware $middleware): void
    {
        $this->middlewares[] = $middleware;
    }

    /**
     * Get middlewares
     */
    public function getMiddlewares(): array
    {
        return $this->middlewares;
    }

    /**
     * Validate request and redirect back with errors if fails
     */
    protected function validate(array $rules): array
    {
        $errors = $this->request->validate($rules);
        
        if (!empty($errors)) {
            // Store old input
            foreach ($this->request->getBody() as $key => $value) {
                Application::$app->session->setFlash("old_{$key}", $value);
            }
            
            Application::$app->session->setFlash('errors', $errors);
            $this->back();
        }
        
        return $this->request->getBody();
    }

    /**
     * Validate for API (returns errors instead of redirecting)
     */
    protected function validateApi(array $rules): ?array
    {
        $errors = $this->request->validate($rules);
        return empty($errors) ? null : $errors;
    }

    /**
     * Set flash message
     */
    protected function flash(string $type, string $message): void
    {
        Application::$app->session->setFlash($type, $message);
    }

    /**
     * Get input value
     */
    protected function input(string $key, $default = null)
    {
        return $this->request->input($key, $default);
    }

    /**
     * Get all input
     */
    protected function all(): array
    {
        return $this->request->getBody();
    }

    /**
     * Check if request is AJAX
     */
    protected function isAjax(): bool
    {
        return $this->request->isAjax();
    }

    /**
     * Get uploaded file
     */
    protected function file(string $key): ?array
    {
        return $this->request->file($key);
    }

    /**
     * Store uploaded file
     */
    protected function storeFile(string $key, string $directory, ?string $filename = null): ?string
    {
        $file = $this->file($key);
        
        if (!$file || $file['error'] !== UPLOAD_ERR_OK) {
            return null;
        }
        
        $storagePath = Application::$app->storagePath($directory);
        
        if (!is_dir($storagePath)) {
            mkdir($storagePath, 0755, true);
        }
        
        $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
        $filename = $filename ?? uniqid() . '_' . time() . '.' . $extension;
        $fullPath = $storagePath . '/' . $filename;
        
        if (move_uploaded_file($file['tmp_name'], $fullPath)) {
            return $directory . '/' . $filename;
        }
        
        return null;
    }
}
