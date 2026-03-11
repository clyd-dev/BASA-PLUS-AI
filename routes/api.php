<?php

/**
 * BASA-PLUS-AI API Routes
 * 
 * Define all API routes here.
 * All routes are prefixed with /api
 */

use Core\Application;

$app = Application::$app;

// API routes group
$app->router->group(['prefix' => '/api'], function($router) {
    
    // ============================================
    // AUTHENTICATION API
    // ============================================
    
    $router->post('/auth/login', [\App\Controllers\Api\AuthApiController::class, 'login']);
    $router->post('/auth/register', [\App\Controllers\Api\AuthApiController::class, 'register']);
    $router->post('/auth/logout', [\App\Controllers\Api\AuthApiController::class, 'logout']);
    $router->get('/auth/user', [\App\Controllers\Api\AuthApiController::class, 'currentUser']);
    
    // ============================================
    // LEARNERS API
    // ============================================
    
    $router->get('/learners', [\App\Controllers\Api\LearnerApiController::class, 'index']);
    $router->post('/learners', [\App\Controllers\Api\LearnerApiController::class, 'store']);
    $router->get('/learners/{id}', [\App\Controllers\Api\LearnerApiController::class, 'show']);
    $router->put('/learners/{id}', [\App\Controllers\Api\LearnerApiController::class, 'update']);
    $router->delete('/learners/{id}', [\App\Controllers\Api\LearnerApiController::class, 'destroy']);
    $router->get('/learners/{id}/progress', [\App\Controllers\Api\LearnerApiController::class, 'progress']);
    $router->get('/learners/{id}/assessments', [\App\Controllers\Api\LearnerApiController::class, 'assessments']);
    
    // ============================================
    // READING MATERIALS API
    // ============================================
    
    $router->get('/materials', [\App\Controllers\Api\MaterialApiController::class, 'index']);
    $router->get('/materials/{id}', [\App\Controllers\Api\MaterialApiController::class, 'show']);
    $router->post('/materials', [\App\Controllers\Api\MaterialApiController::class, 'store']);
    $router->put('/materials/{id}', [\App\Controllers\Api\MaterialApiController::class, 'update']);
    $router->delete('/materials/{id}', [\App\Controllers\Api\MaterialApiController::class, 'destroy']);
    
    // ============================================
    // ASSESSMENTS API
    // ============================================
    
    $router->get('/assessments', [\App\Controllers\Api\AssessmentApiController::class, 'index']);
    $router->post('/assessments', [\App\Controllers\Api\AssessmentApiController::class, 'store']);
    $router->get('/assessments/{id}', [\App\Controllers\Api\AssessmentApiController::class, 'show']);
    $router->post('/assessments/{id}/audio', [\App\Controllers\Api\AssessmentApiController::class, 'uploadAudio']);
    $router->post('/assessments/{id}/analyze', [\App\Controllers\Api\AssessmentApiController::class, 'analyze']);
    $router->get('/assessments/{id}/results', [\App\Controllers\Api\AssessmentApiController::class, 'results']);
    
    // ============================================
    // INTERVENTIONS API
    // ============================================
    
    $router->get('/interventions', [\App\Controllers\Api\InterventionApiController::class, 'index']);
    $router->get('/interventions/{id}', [\App\Controllers\Api\InterventionApiController::class, 'show']);
    $router->post('/intervention-logs', [\App\Controllers\Api\InterventionApiController::class, 'assign']);
    $router->put('/intervention-logs/{id}', [\App\Controllers\Api\InterventionApiController::class, 'updateLog']);
    $router->get('/recommendations/{assessmentId}', [\App\Controllers\Api\InterventionApiController::class, 'recommendations']);
    
    // ============================================
    // PRACTICE API
    // ============================================
    
    $router->get('/practice/activities', [\App\Controllers\Api\PracticeApiController::class, 'activities']);
    $router->post('/practice/sessions', [\App\Controllers\Api\PracticeApiController::class, 'startSession']);
    $router->post('/practice/sessions/{id}/complete', [\App\Controllers\Api\PracticeApiController::class, 'completeSession']);
    
    // ============================================
    // REPORTS API
    // ============================================
    
    $router->get('/reports/learner/{id}', [\App\Controllers\Api\ReportApiController::class, 'learnerReport']);
    $router->get('/reports/class/{id}', [\App\Controllers\Api\ReportApiController::class, 'classReport']);
    $router->get('/reports/dashboard', [\App\Controllers\Api\ReportApiController::class, 'dashboardStats']);
    
    // ============================================
    // SPEECH-TO-TEXT API
    // ============================================
    
    $router->post('/speech/transcribe', [\App\Controllers\Api\SpeechApiController::class, 'transcribe']);
    $router->get('/speech/languages', [\App\Controllers\Api\SpeechApiController::class, 'languages']);
    
    // ============================================
    // ML ANALYSIS API
    // ============================================
    
    $router->post('/ml/classify', [\App\Controllers\Api\MLApiController::class, 'classify']);
    $router->post('/ml/analyze', [\App\Controllers\Api\MLApiController::class, 'analyze']);
    $router->get('/ml/health', [\App\Controllers\Api\MLApiController::class, 'health']);
});
