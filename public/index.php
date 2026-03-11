<?php

/**
 * BASA-PLUS-AI - Entry Point
 * 
 * All requests are routed through this file.
 */

// Define root path
define('ROOT_PATH', dirname(__DIR__));

// Autoloader
require_once ROOT_PATH . '/core/autoload.php';

// Load environment variables
loadEnv(ROOT_PATH . '/.env');

// Load helper functions
require_once ROOT_PATH . '/core/helpers.php';

// Register error handler
\Core\ErrorHandler::register();

// Load configuration
$config = [
    'userClass' => \App\Models\User::class,
    'db' => [
        'host' => env('DB_HOST', 'localhost'),
        'port' => env('DB_PORT', '3306'),
        'database' => env('DB_DATABASE', 'basa_plus_ai'),
        'username' => env('DB_USERNAME', 'root'),
        'password' => env('DB_PASSWORD', ''),
    ]
];

// Initialize application
$app = new \Core\Application(ROOT_PATH, $config);

// Load routes
require_once ROOT_PATH . '/routes/web.php';
require_once ROOT_PATH . '/routes/api.php';

// Run application
$app->run();
