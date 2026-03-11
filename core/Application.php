<?php

/**
 * BASA-PLUS-AI Core Application
 * 
 * Main application class that bootstraps the MVC framework.
 * This design is intentionally similar to Laravel for easy migration.
 */

namespace Core;

class Application
{
    public static Application $app;
    public Router $router;
    public Request $request;
    public Response $response;
    public Database $db;
    public ?Controller $controller = null;
    public Session $session;
    public View $view;
    
    public string $rootPath;
    public string $userClass;
    public ?UserInterface $user = null;

    public function __construct(string $rootPath, array $config)
    {
        self::$app = $this;
        $this->rootPath = $rootPath;
        $this->userClass = $config['userClass'] ?? '';
        
        $this->request = new Request();
        $this->response = new Response();
        $this->router = new Router($this->request, $this->response);
        $this->session = new Session();
        $this->view = new View();
        
        // Initialize database connection
        $this->db = new Database($config['db'] ?? []);
        
        // Load authenticated user if exists
        $this->loadUser();
    }

    /**
     * Run the application
     */
    public function run(): void
    {
        try {
            echo $this->router->resolve();
        } catch (\Exception $e) {
            $this->response->setStatusCode($e->getCode() ?: 500);
            echo $this->view->renderError($e);
        }
    }

    /**
     * Load authenticated user from session
     */
    protected function loadUser(): void
    {
        $userId = $this->session->get('user_id');
        if ($userId && $this->userClass) {
            $userClass = $this->userClass;
            $this->user = $userClass::findOne(['id' => $userId]);
        }
    }

    /**
     * Login user
     */
    public function login(UserInterface $user): bool
    {
        $this->user = $user;
        $this->session->set('user_id', $user->getId());
        return true;
    }

    /**
     * Logout user
     */
    public function logout(): void
    {
        $this->user = null;
        $this->session->remove('user_id');
    }

    /**
     * Check if user is authenticated
     */
    public function isGuest(): bool
    {
        return $this->user === null;
    }

    /**
     * Get the current user
     */
    public function getUser(): ?UserInterface
    {
        return $this->user;
    }

    /**
     * Get configuration value
     */
    public static function config(string $key, $default = null)
    {
        $config = require self::$app->rootPath . '/config/app.php';
        return $config[$key] ?? $default;
    }

    /**
     * Get storage path
     */
    public function storagePath(string $path = ''): string
    {
        return $this->rootPath . '/storage/' . ltrim($path, '/');
    }

    /**
     * Get public path
     */
    public function publicPath(string $path = ''): string
    {
        return $this->rootPath . '/public/' . ltrim($path, '/');
    }
}
