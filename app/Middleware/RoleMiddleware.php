<?php

/**
 * RoleMiddleware
 * 
 * Ensures the authenticated user has the required role.
 */

namespace App\Middleware;

use Core\Middleware;
use Core\Request;
use Core\Application;

class RoleMiddleware extends Middleware
{
    protected array $allowedRoles;

    public function __construct(array $allowedRoles = [])
    {
        $this->allowedRoles = $allowedRoles;
    }

    /**
     * Handle the request
     */
    public function handle(Request $request): void
    {
        // Must be authenticated first
        if (Application::$app->isGuest()) {
            Application::$app->session->setFlash('error', 'Please login to continue.');
            Application::$app->response->redirect('/login');
            return;
        }

        $user = Application::$app->getUser();
        $userRole = $user->role ?? '';

        if (!empty($this->allowedRoles) && !in_array($userRole, $this->allowedRoles)) {
            throw new \Exception('You do not have permission to access this page.', 403);
        }
    }
}
