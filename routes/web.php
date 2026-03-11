<?php

/**
 * BASA-PLUS-AI Web Routes
 * 
 * Define all web routes here.
 */

use Core\Application;

$app = Application::$app;

// ============================================
// PUBLIC ROUTES
// ============================================

// Home/Landing page
$app->router->get('/', function() {
    return view('home');
});

// Authentication Routes
$app->router->get('/login', [\App\Controllers\AuthController::class, 'showLogin']);
$app->router->post('/login', [\App\Controllers\AuthController::class, 'login']);
$app->router->get('/register', [\App\Controllers\AuthController::class, 'showRegister']);
$app->router->post('/register', [\App\Controllers\AuthController::class, 'register']);
$app->router->post('/logout', [\App\Controllers\AuthController::class, 'logout']);
$app->router->get('/forgot-password', [\App\Controllers\AuthController::class, 'showForgotPassword']);
$app->router->post('/forgot-password', [\App\Controllers\AuthController::class, 'forgotPassword']);
$app->router->get('/reset-password/{token}', [\App\Controllers\AuthController::class, 'showResetPassword']);
$app->router->post('/reset-password', [\App\Controllers\AuthController::class, 'resetPassword']);

// ============================================
// AUTHENTICATED ROUTES
// ============================================

// Dashboard
$app->router->get('/dashboard', [\App\Controllers\DashboardController::class, 'index']);

// Learner Management
$app->router->get('/learners', [\App\Controllers\LearnerController::class, 'index']);
$app->router->get('/learners/create', [\App\Controllers\LearnerController::class, 'create']);
$app->router->post('/learners', [\App\Controllers\LearnerController::class, 'store']);
$app->router->get('/learners/{id}', [\App\Controllers\LearnerController::class, 'show']);
$app->router->get('/learners/{id}/edit', [\App\Controllers\LearnerController::class, 'edit']);
$app->router->put('/learners/{id}', [\App\Controllers\LearnerController::class, 'update']);
$app->router->delete('/learners/{id}', [\App\Controllers\LearnerController::class, 'destroy']);
$app->router->get('/learners/{id}/progress', [\App\Controllers\LearnerController::class, 'progress']);

// Reading Materials
$app->router->get('/materials', [\App\Controllers\MaterialController::class, 'index']);
$app->router->get('/materials/create', [\App\Controllers\MaterialController::class, 'create']);
$app->router->post('/materials', [\App\Controllers\MaterialController::class, 'store']);
$app->router->get('/materials/{id}', [\App\Controllers\MaterialController::class, 'show']);
$app->router->get('/materials/{id}/edit', [\App\Controllers\MaterialController::class, 'edit']);
$app->router->put('/materials/{id}', [\App\Controllers\MaterialController::class, 'update']);
$app->router->delete('/materials/{id}', [\App\Controllers\MaterialController::class, 'destroy']);

// Assessments
$app->router->get('/assessments', [\App\Controllers\AssessmentController::class, 'index']);
$app->router->get('/assessments/new', [\App\Controllers\AssessmentController::class, 'create']);
$app->router->get('/assessments/start/{learnerId}', [\App\Controllers\AssessmentController::class, 'start']);
$app->router->post('/assessments', [\App\Controllers\AssessmentController::class, 'store']);
$app->router->get('/assessments/{id}', [\App\Controllers\AssessmentController::class, 'show']);
$app->router->post('/assessments/{id}/upload-audio', [\App\Controllers\AssessmentController::class, 'uploadAudio']);
$app->router->post('/assessments/{id}/analyze', [\App\Controllers\AssessmentController::class, 'analyze']);
$app->router->get('/assessments/{id}/results', [\App\Controllers\AssessmentController::class, 'results']);

// Interventions
$app->router->get('/interventions', [\App\Controllers\InterventionController::class, 'index']);
$app->router->get('/interventions/{id}', [\App\Controllers\InterventionController::class, 'show']);
$app->router->post('/interventions/assign', [\App\Controllers\InterventionController::class, 'assign']);
$app->router->put('/intervention-logs/{id}', [\App\Controllers\InterventionController::class, 'updateLog']);
$app->router->get('/learners/{id}/interventions', [\App\Controllers\InterventionController::class, 'learnerInterventions']);

// Practice Center
$app->router->get('/practice', [\App\Controllers\PracticeController::class, 'index']);
$app->router->get('/practice/phonemic', [\App\Controllers\PracticeController::class, 'phonemic']);
$app->router->get('/practice/sight-words', [\App\Controllers\PracticeController::class, 'sightWords']);
$app->router->get('/practice/reading', [\App\Controllers\PracticeController::class, 'guidedReading']);
$app->router->post('/practice/complete', [\App\Controllers\PracticeController::class, 'complete']);

// Reports
$app->router->get('/reports', [\App\Controllers\ReportController::class, 'index']);
$app->router->get('/reports/learner/{id}', [\App\Controllers\ReportController::class, 'learnerReport']);
$app->router->get('/reports/class/{id}', [\App\Controllers\ReportController::class, 'classReport']);
$app->router->get('/reports/learner/{id}/pdf', [\App\Controllers\ReportController::class, 'downloadPdf']);
$app->router->get('/reports/learner/{id}/print', [\App\Controllers\ReportController::class, 'printReport']);

// ============================================
// ADMIN ROUTES
// ============================================

$app->router->get('/admin', [\App\Controllers\AdminController::class, 'index']);
$app->router->get('/admin/users', [\App\Controllers\AdminController::class, 'users']);
$app->router->post('/admin/users/{id}/role', [\App\Controllers\AdminController::class, 'updateUserRole']);
$app->router->post('/admin/users/{id}/activate', [\App\Controllers\AdminController::class, 'activateUser']);
$app->router->post('/admin/users/{id}/deactivate', [\App\Controllers\AdminController::class, 'deactivateUser']);
$app->router->post('/admin/users/{id}/reset-password', [\App\Controllers\AdminController::class, 'resetUserPassword']);
$app->router->get('/admin/schools', [\App\Controllers\AdminController::class, 'schools']);
$app->router->post('/admin/schools', [\App\Controllers\AdminController::class, 'storeSchool']);
$app->router->post('/admin/schools/{id}/update', [\App\Controllers\AdminController::class, 'updateSchool']);
$app->router->post('/admin/schools/{id}/delete', [\App\Controllers\AdminController::class, 'deleteSchool']);
$app->router->get('/admin/interventions', [\App\Controllers\AdminController::class, 'interventions']);
$app->router->post('/admin/interventions', [\App\Controllers\AdminController::class, 'storeIntervention']);
$app->router->post('/admin/interventions/{id}/update', [\App\Controllers\AdminController::class, 'updateIntervention']);
$app->router->post('/admin/interventions/{id}/delete', [\App\Controllers\AdminController::class, 'deleteIntervention']);
$app->router->get('/admin/materials', [\App\Controllers\AdminController::class, 'materials']);
$app->router->get('/admin/settings', [\App\Controllers\AdminController::class, 'settings']);
$app->router->post('/admin/settings', [\App\Controllers\AdminController::class, 'saveSettings']);

// Reading Materials (POST alternatives for forms without method spoofing)
$app->router->post('/materials/{id}/update', [\App\Controllers\MaterialController::class, 'update']);
$app->router->post('/materials/{id}/delete', [\App\Controllers\MaterialController::class, 'destroy']);

// Profile
$app->router->get('/profile', [\App\Controllers\ProfileController::class, 'show']);
$app->router->post('/profile/update', [\App\Controllers\ProfileController::class, 'update']);
$app->router->post('/profile/password', [\App\Controllers\ProfileController::class, 'updatePassword']);
$app->router->put('/profile', [\App\Controllers\ProfileController::class, 'update']);
$app->router->put('/profile/password', [\App\Controllers\ProfileController::class, 'updatePassword']);
