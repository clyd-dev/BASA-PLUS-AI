<?php

/**
 * BASA-PLUS-AI Autoloader
 * 
 * PSR-4 compatible autoloader.
 */

spl_autoload_register(function ($class) {
    // Define namespace to directory mappings
    $prefixes = [
        'Core\\' => ROOT_PATH . '/core/',
        'App\\Controllers\\' => ROOT_PATH . '/app/Controllers/',
        'App\\Models\\' => ROOT_PATH . '/app/Models/',
        'App\\Services\\' => ROOT_PATH . '/app/Services/',
        'App\\Helpers\\' => ROOT_PATH . '/app/Helpers/',
        'App\\Middleware\\' => ROOT_PATH . '/app/Middleware/',
    ];
    
    foreach ($prefixes as $prefix => $baseDir) {
        // Check if class uses this namespace prefix
        $len = strlen($prefix);
        if (strncmp($prefix, $class, $len) !== 0) {
            continue;
        }
        
        // Get relative class name
        $relativeClass = substr($class, $len);
        
        // Build file path
        $file = $baseDir . str_replace('\\', '/', $relativeClass) . '.php';
        
        // Load file if exists
        if (file_exists($file)) {
            require_once $file;
            return true;
        }
    }
    
    return false;
});

/**
 * Load environment variables from .env file
 */
function loadEnv(string $path): void
{
    if (!file_exists($path)) {
        return;
    }
    
    $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    
    foreach ($lines as $line) {
        // Skip comments
        if (strpos(trim($line), '#') === 0) {
            continue;
        }
        
        // Parse key=value
        if (strpos($line, '=') !== false) {
            list($key, $value) = explode('=', $line, 2);
            $key = trim($key);
            $value = trim($value);
            
            // Remove quotes
            if (preg_match('/^"(.+)"$/', $value, $matches)) {
                $value = $matches[1];
            } elseif (preg_match("/^'(.+)'$/", $value, $matches)) {
                $value = $matches[1];
            }
            
            // Set environment variable
            $_ENV[$key] = $value;
            putenv("{$key}={$value}");
        }
    }
}
