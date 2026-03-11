<?php

/**
 * BASA-PLUS-AI Test Bootstrap
 * 
 * Sets up the testing environment.
 */

// Define root path
define('ROOT_PATH', dirname(__DIR__));

// Set testing environment
$_ENV['APP_ENV'] = 'testing';
$_ENV['APP_DEBUG'] = 'true';

// Autoloader
require_once ROOT_PATH . '/core/autoload.php';

// Load test environment variables
loadEnv(ROOT_PATH . '/.env');

// Override with test values
$_ENV['APP_ENV'] = 'testing';
putenv('APP_ENV=testing');

// Load helper functions
require_once ROOT_PATH . '/core/helpers.php';
