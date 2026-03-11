<?php

/**
 * AuthController
 * 
 * Handles user authentication (login, register, logout, password reset).
 */

namespace App\Controllers;

use Core\Controller;
use Core\Application;
use App\Models\User;

class AuthController extends Controller
{
    protected string $layout = 'auth';

    /**
     * Show login form
     */
    public function showLogin(): string
    {
        if (!$this->isGuest()) {
            $this->redirect('/dashboard');
        }
        
        return $this->render('auth.login');
    }

    /**
     * Process login
     */
    public function login(): string
    {
        $data = $this->validate([
            'email' => 'required|email',
            'password' => 'required|min:6'
        ]);
        
        $email = $this->input('email');
        $password = $this->input('password');
        $remember = $this->input('remember') === 'on';
        
        $user = User::findByEmail($email);
        
        if (!$user || !$user->verifyPassword($password)) {
            $this->flash('error', 'Invalid email or password.');
            $this->back();
        }
        
        // Login user
        Application::$app->login($user);
        
        // Handle "remember me"
        if ($remember) {
            $token = $user->createRememberToken();
            setcookie('remember_token', $token, time() + (30 * 24 * 60 * 60), '/');
        }
        
        $this->flash('success', 'Welcome back, ' . $user->name . '!');
        $this->redirect('/dashboard');
        
        return '';
    }

    /**
     * Show registration form
     */
    public function showRegister(): string
    {
        if (!$this->isGuest()) {
            $this->redirect('/dashboard');
        }
        
        return $this->render('auth.register');
    }

    /**
     * Process registration
     */
    public function register(): string
    {
        $this->validate([
            'name' => 'required|min:2|max:100',
            'email' => 'required|email',
            'password' => 'required|min:6|confirmed',
            'role' => 'required'
        ]);
        
        $email = $this->input('email');
        
        // Check if email already exists
        if (User::findByEmail($email)) {
            $this->flash('error', 'An account with this email already exists.');
            $this->back();
        }
        
        // Validate role
        $role = $this->input('role');
        $validRoles = ['teacher', 'parent'];
        if (!in_array($role, $validRoles)) {
            $this->flash('error', 'Invalid role selected.');
            $this->back();
        }
        
        // Create user
        $user = new User([
            'name' => $this->input('name'),
            'email' => $email,
            'role' => $role,
            'school_id' => $this->input('school_id'),
            'phone' => $this->input('phone')
        ]);
        
        $user->setPassword($this->input('password'));
        $user->save();
        
        // Login the new user
        Application::$app->login($user);
        
        $this->flash('success', 'Registration successful! Welcome to BASA-PLUS-AI.');
        $this->redirect('/dashboard');
        
        return '';
    }

    /**
     * Logout user
     */
    public function logout(): void
    {
        // Clear remember token
        if (isset($_COOKIE['remember_token'])) {
            $user = $this->user();
            if ($user) {
                $user->remember_token = null;
                $user->save();
            }
            setcookie('remember_token', '', time() - 3600, '/');
        }
        
        Application::$app->logout();
        
        $this->flash('success', 'You have been logged out.');
        $this->redirect('/login');
    }

    /**
     * Show forgot password form
     */
    public function showForgotPassword(): string
    {
        return $this->render('auth.forgot-password');
    }

    /**
     * Process forgot password request
     */
    public function forgotPassword(): void
    {
        $this->validate([
            'email' => 'required|email'
        ]);
        
        $email = $this->input('email');
        $user = User::findByEmail($email);
        
        if ($user) {
            $token = $user->createPasswordResetToken();
            
            // Send email (simplified - in production use proper email service)
            $resetLink = config('app.url') . '/reset-password/' . $token;
            
            // TODO: Send actual email
            // For now, just log it
            error_log("Password reset link for {$email}: {$resetLink}");
        }
        
        // Always show success message (security)
        $this->flash('success', 'If an account with that email exists, we have sent a password reset link.');
        $this->redirect('/login');
    }

    /**
     * Show reset password form
     */
    public function showResetPassword(string $token): string
    {
        $user = User::findByPasswordResetToken($token);
        
        if (!$user) {
            $this->flash('error', 'Invalid or expired password reset link.');
            $this->redirect('/forgot-password');
        }
        
        return $this->render('auth.reset-password', [
            'token' => $token
        ]);
    }

    /**
     * Process password reset
     */
    public function resetPassword(): void
    {
        $this->validate([
            'token' => 'required',
            'password' => 'required|min:6|confirmed'
        ]);
        
        $token = $this->input('token');
        $user = User::findByPasswordResetToken($token);
        
        if (!$user) {
            $this->flash('error', 'Invalid or expired password reset link.');
            $this->redirect('/forgot-password');
        }
        
        // Update password
        $user->setPassword($this->input('password'));
        $user->save();
        
        // Delete reset token
        Application::$app->db->delete('password_resets', ['email' => $user->email]);
        
        $this->flash('success', 'Your password has been reset. Please login with your new password.');
        $this->redirect('/login');
    }
}
