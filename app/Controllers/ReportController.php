<?php

/**
 * ReportController
 * 
 * Handles report generation and viewing.
 */

namespace App\Controllers;

use Core\Controller;
use Core\Application;
use App\Models\Learner;
use App\Models\Assessment;

class ReportController extends Controller
{
    /**
     * Reports overview
     */
    public function index(): string
    {
        $this->requireAuth();

        $learners = $this->user()->getLearners();
        $stats = $this->user()->getStats();

        // Reading level distribution
        $distribution = ['independent' => 0, 'instructional' => 0, 'frustration' => 0, 'not_assessed' => 0];
        foreach ($learners as $l) {
            $level = $l->reading_level ?? 'not_assessed';
            if (isset($distribution[$level])) {
                $distribution[$level]++;
            } else {
                $distribution['not_assessed']++;
            }
        }

        return $this->render('reports.index', [
            'pageTitle' => 'Reports',
            'learners' => $learners,
            'stats' => $stats,
            'distribution' => $distribution
        ]);
    }

    /**
     * Individual learner report
     */
    public function learnerReport(string $id): string
    {
        $this->requireAuth();

        $learner = Learner::find($id);
        if (!$learner) {
            $this->flash('error', 'Learner not found.');
            $this->redirect('/reports');
            return '';
        }

        $assessmentResults = $learner->getAssessmentResults();
        $progressData = $learner->getProgressData();
        $interventionLogs = $learner->getInterventionLogs();
        $stats = $learner->getStats();
        $skillBreakdown = $learner->getSkillBreakdown();

        return $this->render('reports.learner', [
            'pageTitle' => $learner->getFullName() . ' - Report',
            'learner' => $learner,
            'assessmentResults' => $assessmentResults,
            'progressData' => $progressData,
            'interventionLogs' => $interventionLogs,
            'stats' => $stats,
            'skillBreakdown' => $skillBreakdown
        ]);
    }

    /**
     * Class-level report
     */
    public function classReport(string $id): string
    {
        $this->requireAuth();

        $db = Application::$app->db;

        // Get class info
        $classInfo = $db->fetchOne("SELECT * FROM classes WHERE id = ?", [$id]);
        if (!$classInfo) {
            $this->flash('error', 'Class not found.');
            $this->redirect('/reports');
            return '';
        }

        // Get learners in this class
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

        return $this->render('reports.class', [
            'pageTitle' => 'Class Report',
            'classInfo' => $classInfo,
            'learnerRows' => $learnerRows
        ]);
    }

    /**
     * Print-friendly learner report
     */
    public function printReport(string $id): string
    {
        $this->requireAuth();

        $learner = Learner::find($id);
        if (!$learner) {
            $this->flash('error', 'Learner not found.');
            $this->redirect('/reports');
            return '';
        }

        $assessmentResults = $learner->getAssessmentResults();
        $stats = $learner->getStats();
        $skillBreakdown = $learner->getSkillBreakdown();

        return $this->renderPartial('reports.print', [
            'learner' => $learner,
            'assessmentResults' => $assessmentResults,
            'stats' => $stats,
            'skillBreakdown' => $skillBreakdown
        ]);
    }

    /**
     * Download PDF report
     */
    public function downloadPdf(string $id): void
    {
        $this->requireAuth();

        // For now, redirect to print view
        // In production, use a PDF library like DOMPDF or TCPDF
        $this->redirect("/reports/learner/{$id}/print");
    }
}
