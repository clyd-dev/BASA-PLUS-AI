<?php

/**
 * ProfileController
 * 
 * Handles user profile management.
 */

namespace App\Controllers;

use Core\Controller;
use Core\Application;
use App\Models\User;

class ProfileController extends Controller
{
    /**
     * Show profile page
     */
    public function show(): string
    {
        $this->requireAuth();

        $user = $this->user();
        $school = $user->getSchool();

        return $this->render('profile.show', [
            'pageTitle' => 'My Profile',
            'user' => $user,
            'school' => $school
        ]);
    }

    /**
     * Update profile
     */
    public function update(): void
    {
        $this->requireAuth();

        $this->validate([
            'name' => 'required|min:2|max:100',
            'email' => 'required|email'
        ]);

        $user = $this->user();
        $email = $this->input('email');

        // Check for duplicate email
        if ($email !== $user->email) {
            $existing = User::findByEmail($email);
            if ($existing) {
                $this->flash('error', 'This email is already in use.');
                $this->back();
                return;
            }
        }

        $user->name = $this->input('name');
        $user->email = $email;
        $user->phone = $this->input('phone');
        $user->save();

        $this->flash('success', 'Profile updated successfully.');
        $this->redirect('/profile');
    }

    /**
     * Update password
     */
    public function updatePassword(): void
    {
        $this->requireAuth();

        $this->validate([
            'current_password' => 'required',
            'password' => 'required|min:6|confirmed'
        ]);

        $user = $this->user();

        if (!$user->verifyPassword($this->input('current_password'))) {
            $this->flash('error', 'Current password is incorrect.');
            $this->back();
            return;
        }

        $user->setPassword($this->input('password'));
        $user->save();

        $this->flash('success', 'Password changed successfully.');
        $this->redirect('/profile');
    }
}
