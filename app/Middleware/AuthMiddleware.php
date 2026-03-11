<?php

/**
 * AuthMiddleware
 * 
 * Ensures the user is authenticated before accessing protected routes.
 */

namespace App\Middleware;

use Core\Middleware;
use Core\Request;
use Core\Application;

class AuthMiddleware extends Middleware
{
    /**
     * Handle the request
     */
    public function handle(Request $request): void
    {
        if (Application::$app->isGuest()) {
            Application::$app->session->setFlash('error', 'Please login to continue.');
            Application::$app->response->redirect('/login');
        }
    }
}
