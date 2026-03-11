<?php

/**
 * AdminController
 * 
 * Handles admin panel functionality.
 */

namespace App\Controllers;

use Core\Controller;
use Core\Application;
use App\Models\User;
use App\Models\School;
use App\Models\Learner;
use App\Models\Intervention;
use App\Models\ReadingMaterial;

class AdminController extends Controller
{
    /**
     * Admin dashboard
     */
    public function index(): string
    {
        $this->requireRole('admin');

        $db = Application::$app->db;

        $stats = [
            'users' => (int) $db->fetchColumn("SELECT COUNT(*) FROM users"),
            'teachers' => (int) $db->fetchColumn("SELECT COUNT(*) FROM users WHERE role = 'teacher'"),
            'parents' => (int) $db->fetchColumn("SELECT COUNT(*) FROM users WHERE role = 'parent'"),
            'learners' => (int) $db->fetchColumn("SELECT COUNT(*) FROM learners"),
            'schools' => (int) $db->fetchColumn("SELECT COUNT(*) FROM schools WHERE is_active = 1"),
            'assessments' => (int) $db->fetchColumn("SELECT COUNT(*) FROM assessments"),
            'materials' => (int) $db->fetchColumn("SELECT COUNT(*) FROM reading_materials WHERE is_active = 1"),
            'interventions' => (int) $db->fetchColumn("SELECT COUNT(*) FROM interventions WHERE is_active = 1"),
            'frustration_learners' => (int) $db->fetchColumn("SELECT COUNT(*) FROM learners WHERE reading_level = 'frustration'")
        ];

        $recentUsers = $db->fetchAll(
            "SELECT * FROM users ORDER BY created_at DESC LIMIT 10"
        );

        return $this->render('admin.index', [
            'pageTitle' => 'Admin Dashboard',
            'stats' => $stats,
            'recentUsers' => $recentUsers
        ]);
    }

    /**
     * User management
     */
    public function users(): string
    {
        $this->requireRole('admin');

        $role = $this->input('role');
        $query = User::query()->orderBy('created_at', 'DESC');

        if ($role) {
            $query->where('role', $role);
        }

        $users = $query->get();

        return $this->render('admin.users', [
            'pageTitle' => 'User Management',
            'users' => $users,
            'selectedRole' => $role
        ]);
    }

    /**
     * School management
     */
    public function schools(): string
    {
        $this->requireRole('admin');

        $schools = School::getActive();

        return $this->render('admin.schools', [
            'pageTitle' => 'School Management',
            'schools' => $schools
        ]);
    }

    /**
     * Intervention library management
     */
    public function interventions(): string
    {
        $this->requireRole('admin');

        $interventions = Intervention::where('is_active', 1)
            ->orderBy('target_weakness', 'ASC')
            ->orderBy('name', 'ASC')
            ->get();

        return $this->render('admin.interventions', [
            'pageTitle' => 'Intervention Management',
            'interventions' => $interventions,
            'weaknessCategories' => config('app.weakness_categories', [])
        ]);
    }

    /**
     * Materials management
     */
    public function materials(): string
    {
        $this->requireRole('admin');

        $materials = ReadingMaterial::where('is_active', 1)
            ->orderBy('grade_level', 'ASC')
            ->orderBy('title', 'ASC')
            ->get();

        return $this->render('admin.materials', [
            'pageTitle' => 'Materials Management',
            'materials' => $materials
        ]);
    }

    /**
     * System settings
     */
    public function settings(): string
    {
        $this->requireRole('admin');

        $db = Application::$app->db;
        $settings = $db->fetchAll("SELECT * FROM system_settings ORDER BY setting_key");

        return $this->render('admin.settings', [
            'pageTitle' => 'System Settings',
            'settings' => $settings
        ]);
    }

    // ================================================
    // USER MANAGEMENT ACTIONS
    // ================================================

    /**
     * Update user role
     */
    public function updateUserRole(string $id): void
    {
        $this->requireRole('admin');

        $user = User::find($id);
        if (!$user) {
            $this->flash('error', 'User not found.');
            $this->redirect('/admin/users');
            return;
        }

        $role = $this->input('role');
        if (!in_array($role, ['admin', 'teacher', 'parent'])) {
            $this->flash('error', 'Invalid role.');
            $this->redirect('/admin/users');
            return;
        }

        $user->role = $role;
        $user->save();

        $this->flash('success', 'Role updated for ' . $user->name . ' to ' . ucfirst($role) . '.');
        $this->redirect('/admin/users');
    }

    /**
     * Activate user
     */
    public function activateUser(string $id): void
    {
        $this->requireRole('admin');

        $user = User::find($id);
        if (!$user) {
            $this->flash('error', 'User not found.');
            $this->redirect('/admin/users');
            return;
        }

        $user->is_active = 1;
        $user->save();

        $this->flash('success', $user->name . ' has been activated.');
        $this->redirect('/admin/users');
    }

    /**
     * Deactivate user
     */
    public function deactivateUser(string $id): void
    {
        $this->requireRole('admin');

        $user = User::find($id);
        if (!$user) {
            $this->flash('error', 'User not found.');
            $this->redirect('/admin/users');
            return;
        }

        // Prevent self-deactivation
        if ($user->id === $this->user()->getId()) {
            $this->flash('error', 'You cannot deactivate your own account.');
            $this->redirect('/admin/users');
            return;
        }

        $user->is_active = 0;
        $user->save();

        $this->flash('success', $user->name . ' has been deactivated.');
        $this->redirect('/admin/users');
    }

    /**
     * Reset user password
     */
    public function resetUserPassword(string $id): void
    {
        $this->requireRole('admin');

        $user = User::find($id);
        if (!$user) {
            $this->flash('error', 'User not found.');
            $this->redirect('/admin/users');
            return;
        }

        // Reset to default password
        $user->setPassword('admin123');
        $user->save();

        $this->flash('success', 'Password for ' . $user->name . ' has been reset to the default password.');
        $this->redirect('/admin/users');
    }

    // ================================================
    // SCHOOL MANAGEMENT ACTIONS
    // ================================================

    /**
     * Store new school
     */
    public function storeSchool(): void
    {
        $this->requireRole('admin');

        $this->validate([
            'name' => 'required|min:3'
        ]);

        School::create([
            'name' => $this->input('name'),
            'address' => $this->input('address'),
            'district' => $this->input('district'),
            'type' => $this->input('type', 'elementary'),
            'is_active' => 1
        ]);

        $this->flash('success', 'School "' . $this->input('name') . '" has been added.');
        $this->redirect('/admin/schools');
    }

    /**
     * Update school
     */
    public function updateSchool(string $id): void
    {
        $this->requireRole('admin');

        $school = School::find($id);
        if (!$school) {
            $this->flash('error', 'School not found.');
            $this->redirect('/admin/schools');
            return;
        }

        $this->validate([
            'name' => 'required|min:3'
        ]);

        $school->fill([
            'name' => $this->input('name'),
            'address' => $this->input('address'),
            'district' => $this->input('district'),
            'type' => $this->input('type', 'elementary')
        ]);
        $school->save();

        $this->flash('success', 'School "' . $school->name . '" has been updated.');
        $this->redirect('/admin/schools');
    }

    /**
     * Delete (deactivate) school
     */
    public function deleteSchool(string $id): void
    {
        $this->requireRole('admin');

        $school = School::find($id);
        if (!$school) {
            $this->flash('error', 'School not found.');
            $this->redirect('/admin/schools');
            return;
        }

        $name = $school->name;
        $school->is_active = 0;
        $school->save();

        $this->flash('success', 'School "' . $name . '" has been deactivated.');
        $this->redirect('/admin/schools');
    }

    // ================================================
    // INTERVENTION MANAGEMENT ACTIONS
    // ================================================

    /**
     * Store new intervention
     */
    public function storeIntervention(): void
    {
        $this->requireRole('admin');

        $this->validate([
            'name' => 'required|min:3',
            'description' => 'required|min:10',
            'target_weakness' => 'required|numeric'
        ]);

        Intervention::create([
            'name' => $this->input('name'),
            'description' => $this->input('description'),
            'instructions' => $this->input('instructions'),
            'target_weakness' => (int) $this->input('target_weakness'),
            'type' => $this->input('type', 'activity'),
            'difficulty' => $this->input('difficulty', 'medium'),
            'duration_minutes' => (int) $this->input('duration_minutes', 15),
            'is_active' => 1
        ]);

        $this->flash('success', 'Intervention "' . $this->input('name') . '" has been added.');
        $this->redirect('/admin/interventions');
    }

    /**
     * Update intervention
     */
    public function updateIntervention(string $id): void
    {
        $this->requireRole('admin');

        $intervention = Intervention::find($id);
        if (!$intervention) {
            $this->flash('error', 'Intervention not found.');
            $this->redirect('/admin/interventions');
            return;
        }

        $this->validate([
            'name' => 'required|min:3',
            'description' => 'required|min:10'
        ]);

        $intervention->fill([
            'name' => $this->input('name'),
            'description' => $this->input('description'),
            'target_weakness' => (int) $this->input('target_weakness'),
            'type' => $this->input('type', 'activity'),
            'difficulty' => $this->input('difficulty', 'medium'),
            'duration_minutes' => (int) $this->input('duration_minutes', 15)
        ]);
        $intervention->save();

        $this->flash('success', 'Intervention "' . $intervention->name . '" has been updated.');
        $this->redirect('/admin/interventions');
    }

    /**
     * Delete (deactivate) intervention
     */
    public function deleteIntervention(string $id): void
    {
        $this->requireRole('admin');

        $intervention = Intervention::find($id);
        if (!$intervention) {
            $this->flash('error', 'Intervention not found.');
            $this->redirect('/admin/interventions');
            return;
        }

        $name = $intervention->name;
        $intervention->is_active = 0;
        $intervention->save();

        $this->flash('success', 'Intervention "' . $name . '" has been deactivated.');
        $this->redirect('/admin/interventions');
    }

    // ================================================
    // SETTINGS ACTIONS
    // ================================================

    /**
     * Save system settings
     */
    public function saveSettings(): void
    {
        $this->requireRole('admin');

        $db = Application::$app->db;
        $group = $this->input('group');
        $body = $this->all();

        // Remove non-setting fields
        unset($body['csrf_token'], $body['group']);

        foreach ($body as $key => $value) {
            // Upsert setting
            $existing = $db->fetchOne(
                "SELECT id FROM system_settings WHERE setting_key = ?",
                [$key]
            );

            if ($existing) {
                $db->query(
                    "UPDATE system_settings SET setting_value = ?, updated_at = NOW() WHERE setting_key = ?",
                    [$value, $key]
                );
            } else {
                $db->query(
                    "INSERT INTO system_settings (setting_key, setting_value, setting_group, created_at, updated_at)
                     VALUES (?, ?, ?, NOW(), NOW())",
                    [$key, $value, $group ?? 'general']
                );
            }
        }

        $this->flash('success', 'Settings saved successfully.');
        $this->redirect('/admin/settings');
    }
}
