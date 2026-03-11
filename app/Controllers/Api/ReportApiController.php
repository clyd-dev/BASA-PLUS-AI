<?php

/**
 * ReportApiController
 * 
 * API endpoints for report data.
 */

namespace App\Controllers\Api;

use Core\Controller;
use Core\Application;
use App\Models\Learner;
use App\Models\User;

class ReportApiController extends Controller
{
    /**
     * Get learner report data
     */
    public function learnerReport(string $id): string
    {
        $user = $this->getApiUser();
        if (!$user) return $this->error('Unauthenticated', 401);

        $learner = Learner::find($id);
        if (!$learner) {
            return $this->error('Learner not found', 404);
        }

        return $this->success([
            'learner' => [
                'id' => $learner->id,
                'name' => $learner->getFullName(),
                'grade_level' => $learner->grade_level,
                'reading_level' => $learner->reading_level
            ],
            'stats' => $learner->getStats(),
            'progress' => $learner->getProgressData(),
            'skill_breakdown' => $learner->getSkillBreakdown(),
            'assessment_results' => $learner->getAssessmentResults(),
            'intervention_logs' => $learner->getInterventionLogs()
        ]);
    }

    /**
     * Get class report data
     */
    public function classReport(string $id): string
    {
        $user = $this->getApiUser();
        if (!$user) return $this->error('Unauthenticated', 401);

        $db = Application::$app->db;

        $classInfo = $db->fetchOne("SELECT * FROM classes WHERE id = ?", [$id]);
        if (!$classInfo) {
            return $this->error('Class not found', 404);
        }

        $learnerRows = $db->fetchAll(
            "SELECT l.*, ar.accuracy_rate, ar.words_per_minute, ar.reading_level as latest_level
             FROM learners l
             LEFT JOIN (
                 SELECT a.learner_id, ar2.accuracy_rate, ar2.words_per_minute, ar2.reading_level
                 FROM assessment_results ar2
                 JOIN assessments a ON a.id = ar2.assessment_id
                 WHERE ar2.id = (
                     SELECT MAX(ar3.id) FROM assessment_results ar3
                     JOIN assessments a2 ON a2.id = ar3.assessment_id
                     WHERE a2.learner_id = a.learner_id
                 )
             ) ar ON ar.learner_id = l.id
             WHERE l.class_id = ?
             ORDER BY l.last_name, l.first_name",
            [$id]
        );

        // Distribution
        $dist = ['independent' => 0, 'instructional' => 0, 'frustration' => 0, 'not_assessed' => 0];
        $totalAccuracy = 0;
        $totalWpm = 0;
        $assessed = 0;

        foreach ($learnerRows as $row) {
            $level = $row->latest_level ?? null;
            if ($level && isset($dist[$level])) {
                $dist[$level]++;
                $assessed++;
            } else {
                $dist['not_assessed']++;
            }
            if ($row->accuracy_rate ?? null) {
                $totalAccuracy += $row->accuracy_rate;
                $totalWpm += ($row->words_per_minute ?? 0);
            }
        }

        return $this->success([
            'class' => $classInfo,
            'total_learners' => count($learnerRows),
            'assessed' => $assessed,
            'distribution' => $dist,
            'avg_accuracy' => $assessed > 0 ? round($totalAccuracy / $assessed, 1) : 0,
            'avg_wpm' => $assessed > 0 ? round($totalWpm / $assessed, 0) : 0,
            'learners' => $learnerRows
        ]);
    }

    /**
     * Dashboard statistics
     */
    public function dashboardStats(): string
    {
        $user = $this->getApiUser();
        if (!$user) return $this->error('Unauthenticated', 401);

        $stats = $user->getStats();
        $learners = $user->getLearners();

        $distribution = ['independent' => 0, 'instructional' => 0, 'frustration' => 0, 'not_assessed' => 0];
        foreach ($learners as $l) {
            $level = $l->reading_level ?? 'not_assessed';
            if (isset($distribution[$level])) {
                $distribution[$level]++;
            } else {
                $distribution['not_assessed']++;
            }
        }

        return $this->success([
            'stats' => $stats,
            'distribution' => $distribution,
            'total_learners' => count($learners)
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
