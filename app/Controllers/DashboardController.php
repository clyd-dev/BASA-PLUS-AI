<?php

/**
 * DashboardController
 * 
 * Displays the main dashboard with stats, recent activity, and quick actions.
 */

namespace App\Controllers;

use Core\Controller;
use App\Models\Assessment;
use App\Models\Learner;

class DashboardController extends Controller
{
    /**
     * Show dashboard
     */
    public function index(): string
    {
        $this->requireAuth();

        $user = $this->user();
        $learners = $user->getLearners();
        $stats = $user->getStats();
        $recentAssessments = Assessment::getForUser($user->getId(), 10);

        return $this->render('dashboard.index', [
            'pageTitle' => 'Dashboard',
            'stats' => $stats,
            'learners' => $learners,
            'recentAssessments' => $recentAssessments
        ]);
    }
}
