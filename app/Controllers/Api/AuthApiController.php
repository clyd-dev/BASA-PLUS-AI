<?php

/**
 * AuthApiController
 * 
 * Handles API authentication endpoints.
 */

namespace App\Controllers\Api;

use Core\Controller;
use Core\Application;
use App\Models\User;

class AuthApiController extends Controller
{
    /**
     * Login via API
     */
    public function login(): string
    {
        $errors = $this->validateApi([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        if ($errors) {
            return $this->error('Validation failed', 422, $errors);
        }

        $email = $this->input('email');
        $password = $this->input('password');

        $user = User::findByEmail($email);

        if (!$user || !$user->verifyPassword($password)) {
            return $this->error('Invalid credentials', 401);
        }

        if (!($user->is_active ?? true)) {
            return $this->error('Account is deactivated', 403);
        }

        // Generate API token
        $token = bin2hex(random_bytes(32));
        $user->api_token = hash('sha256', $token);
        $user->save();

        return $this->success([
            'token' => $token,
            'token_type' => 'Bearer',
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role
            ]
        ], 'Login successful');
    }

    /**
     * Register via API
     */
    public function register(): string
    {
        $errors = $this->validateApi([
            'name' => 'required|min:2|max:100',
            'email' => 'required|email',
            'password' => 'required|min:6|confirmed',
            'role' => 'required'
        ]);

        if ($errors) {
            return $this->error('Validation failed', 422, $errors);
        }

        $email = $this->input('email');

        if (User::findByEmail($email)) {
            return $this->error('Email already registered', 409);
        }

        $role = $this->input('role');
        if (!in_array($role, ['teacher', 'parent'])) {
            return $this->error('Invalid role. Must be teacher or parent.', 422);
        }

        $user = User::create([
            'name' => $this->input('name'),
            'email' => $email,
            'password' => password_hash($this->input('password'), PASSWORD_BCRYPT),
            'role' => $role,
            'phone' => $this->input('phone'),
            'school_id' => $this->input('school_id'),
            'is_active' => 1
        ]);

        $token = bin2hex(random_bytes(32));
        $user->api_token = hash('sha256', $token);
        $user->save();

        return $this->success([
            'token' => $token,
            'token_type' => 'Bearer',
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role
            ]
        ], 'Registration successful');
    }

    /**
     * Logout via API
     */
    public function logout(): string
    {
        $user = $this->getApiUser();
        if (!$user) {
            return $this->error('Unauthenticated', 401);
        }

        $user->api_token = null;
        $user->save();

        return $this->success([], 'Logged out successfully');
    }

    /**
     * Get authenticated user info
     */
    public function currentUser(): string
    {
        $user = $this->getApiUser();
        if (!$user) {
            return $this->error('Unauthenticated', 401);
        }

        $school = $user->getSchool();

        return $this->success([
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role,
                'phone' => $user->phone,
                'school' => $school ? [
                    'id' => $school->id,
                    'name' => $school->name
                ] : null,
                'created_at' => $user->created_at
            ]
        ]);
    }

    /**
     * Get authenticated user from Bearer token
     */
    protected function getApiUser(): ?User
    {
        $header = $_SERVER['HTTP_AUTHORIZATION'] ?? '';
        if (preg_match('/Bearer\s+(.+)$/i', $header, $matches)) {
            $tokenHash = hash('sha256', $matches[1]);
            return User::where('api_token', $tokenHash)->first();
        }
        return null;
    }
}
