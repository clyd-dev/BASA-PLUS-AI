<?php

/**
 * BASA-PLUS-AI Router
 * 
 * Handles routing of HTTP requests to controllers.
 * Similar to Laravel's routing but simplified.
 */

namespace Core;

class Router
{
    protected Request $request;
    protected Response $response;
    protected array $routes = [];
    protected array $middlewares = [];

    public function __construct(Request $request, Response $response)
    {
        $this->request = $request;
        $this->response = $response;
    }

    /**
     * Register a GET route
     */
    public function get(string $path, $callback): self
    {
        $this->routes['get'][$path] = $callback;
        return $this;
    }

    /**
     * Register a POST route
     */
    public function post(string $path, $callback): self
    {
        $this->routes['post'][$path] = $callback;
        return $this;
    }

    /**
     * Register a PUT route
     */
    public function put(string $path, $callback): self
    {
        $this->routes['put'][$path] = $callback;
        return $this;
    }

    /**
     * Register a DELETE route
     */
    public function delete(string $path, $callback): self
    {
        $this->routes['delete'][$path] = $callback;
        return $this;
    }

    /**
     * Add middleware to route
     */
    public function middleware(string $middleware): self
    {
        // Get the last registered route
        $method = array_key_last($this->routes);
        $path = array_key_last($this->routes[$method]);
        $this->middlewares[$method][$path][] = $middleware;
        return $this;
    }

    /**
     * Resolve the current request
     */
    public function resolve()
    {
        $path = $this->request->getPath();
        $method = $this->request->getMethod();
        
        // Check for exact match first
        $callback = $this->routes[$method][$path] ?? false;
        $params = [];
        
        // If no exact match, try pattern matching
        if ($callback === false) {
            $callback = $this->matchRoute($method, $path, $params);
        }
        
        if ($callback === false) {
            throw new \Exception('Page Not Found', 404);
        }

        // Execute middlewares
        if (isset($this->middlewares[$method][$path])) {
            foreach ($this->middlewares[$method][$path] as $middleware) {
                $middlewareClass = "App\\Middleware\\{$middleware}";
                if (class_exists($middlewareClass)) {
                    $middlewareInstance = new $middlewareClass();
                    $middlewareInstance->handle($this->request);
                }
            }
        }

        // Handle callback types
        if (is_string($callback)) {
            return Application::$app->view->render($callback);
        }

        if (is_array($callback)) {
            $controller = new $callback[0]();
            Application::$app->controller = $controller;
            $callback[0] = $controller;
            $method = $callback[1];
            
            // Execute controller middlewares
            foreach ($controller->getMiddlewares() as $middleware) {
                $middleware->handle($this->request);
            }
            
            return call_user_func_array($callback, $params);
        }

        return call_user_func_array($callback, $params);
    }

    /**
     * Match route with parameters
     */
    protected function matchRoute(string $method, string $path, array &$params): mixed
    {
        foreach ($this->routes[$method] ?? [] as $route => $callback) {
            // Convert route pattern to regex
            $pattern = preg_replace('/\{([a-zA-Z]+)\}/', '(?P<$1>[^/]+)', $route);
            $pattern = "#^{$pattern}$#";
            
            if (preg_match($pattern, $path, $matches)) {
                // Extract named parameters
                foreach ($matches as $key => $value) {
                    if (is_string($key)) {
                        $params[] = $value;
                    }
                }
                return $callback;
            }
        }
        
        return false;
    }

    /**
     * Generate URL for named route
     */
    public function url(string $name, array $params = []): string
    {
        // Simple URL generation - can be enhanced with named routes
        $url = $name;
        foreach ($params as $key => $value) {
            $url = str_replace("{{$key}}", $value, $url);
        }
        return $url;
    }

    /**
     * Group routes with common prefix/middleware
     */
    public function group(array $attributes, callable $callback): void
    {
        $prefix = $attributes['prefix'] ?? '';
        $middleware = $attributes['middleware'] ?? null;
        
        // Store current routes count
        $beforeRoutes = [];
        foreach ($this->routes as $method => $routes) {
            $beforeRoutes[$method] = count($routes);
        }
        
        // Execute callback to register routes
        $callback($this);
        
        // Apply prefix and middleware to new routes
        foreach ($this->routes as $method => $routes) {
            $existingCount = $beforeRoutes[$method] ?? 0;
            $routeKeys = array_keys($routes);
            
            for ($i = $existingCount; $i < count($routeKeys); $i++) {
                $oldPath = $routeKeys[$i];
                $newPath = $prefix . $oldPath;
                
                // Move route to new path
                $this->routes[$method][$newPath] = $this->routes[$method][$oldPath];
                unset($this->routes[$method][$oldPath]);
                
                // Apply middleware
                if ($middleware) {
                    $this->middlewares[$method][$newPath][] = $middleware;
                }
            }
        }
    }
}
