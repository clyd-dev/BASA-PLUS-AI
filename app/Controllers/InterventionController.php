<?php

/**
 * InterventionController
 * 
 * Handles intervention viewing, assignment, and logging.
 */

namespace App\Controllers;

use Core\Controller;
use App\Models\Intervention;
use App\Models\InterventionLog;
use App\Models\Learner;
use App\Models\AssessmentResult;

class InterventionController extends Controller
{
    /**
     * List all interventions
     */
    public function index(): string
    {
        $this->requireAuth();

        $weakness = $this->input('weakness');
        $type = $this->input('type');

        $query = Intervention::where('is_active', 1);

        if ($weakness) {
            $query->where('target_weakness', (int) $weakness);
        }
        if ($type) {
            $query->where('activity_type', $type);
        }

        $interventions = $query->orderBy('target_weakness', 'ASC')
            ->orderBy('effectiveness_score', 'DESC')
            ->get();

        return $this->render('intervention.index', [
            'pageTitle' => 'Interventions',
            'interventions' => $interventions,
            'weaknessCategories' => config('app.weakness_categories', []),
            'selectedWeakness' => $weakness,
            'selectedType' => $type
        ]);
    }

    /**
     * Show intervention details
     */
    public function show(string $id): string
    {
        $this->requireAuth();

        $intervention = Intervention::find($id);
        if (!$intervention) {
            $this->flash('error', 'Intervention not found.');
            $this->redirect('/interventions');
            return '';
        }

        $stats = $intervention->getStats();

        return $this->render('intervention.show', [
            'pageTitle' => $intervention->name,
            'intervention' => $intervention,
            'stats' => $stats
        ]);
    }

    /**
     * Assign intervention to learner
     */
    public function assign(): void
    {
        $this->requireAuth();

        $this->validate([
            'intervention_id' => 'required',
            'learner_id' => 'required'
        ]);

        $intervention = Intervention::find($this->input('intervention_id'));
        $learner = Learner::find($this->input('learner_id'));

        if (!$intervention || !$learner) {
            $this->flash('error', 'Invalid intervention or learner.');
            $this->back();
            return;
        }

        InterventionLog::create([
            'intervention_id' => $intervention->id,
            'learner_id' => $learner->id,
            'assigned_by' => $this->user()->getId(),
            'assessment_result_id' => $this->input('assessment_result_id') ?: null,
            'status' => InterventionLog::STATUS_PENDING,
            'notes' => $this->input('notes')
        ]);

        $this->flash('success', 'Intervention "' . $intervention->name . '" assigned to ' . $learner->getFullName() . '.');

        // Redirect back to wherever the user came from
        $redirect = $this->input('redirect_url') ?: '/learners/' . $learner->id;
        $this->redirect($redirect);
    }

    /**
     * Update intervention log (start, complete, skip)
     */
    public function updateLog(string $id): void
    {
        $this->requireAuth();

        $log = InterventionLog::find($id);
        if (!$log) {
            $this->flash('error', 'Intervention log not found.');
            $this->back();
            return;
        }

        $action = $this->input('action');

        switch ($action) {
            case 'start':
                $log->start();
                $this->flash('info', 'Intervention started.');
                break;

            case 'complete':
                $log->complete(
                    $this->input('effectiveness_rating') ? (int) $this->input('effectiveness_rating') : null,
                    $this->input('notes')
                );
                $this->flash('success', 'Intervention marked as completed.');
                break;

            case 'skip':
                $log->skip($this->input('notes'));
                $this->flash('info', 'Intervention skipped.');
                break;

            default:
                $this->flash('error', 'Invalid action.');
        }

        $this->back();
    }

    /**
     * Show interventions for a specific learner
     */
    public function learnerInterventions(string $id): string
    {
        $this->requireAuth();

        $learner = Learner::find($id);
        if (!$learner) {
            $this->flash('error', 'Learner not found.');
            $this->redirect('/learners');
            return '';
        }

        $logs = InterventionLog::getForLearner($learner->id);
        $pendingLogs = InterventionLog::getForLearner($learner->id, 'pending');
        $allInterventions = Intervention::where('is_active', 1)
            ->orderBy('target_weakness', 'ASC')
            ->get();

        return $this->render('intervention.learner', [
            'pageTitle' => $learner->getFullName() . ' - Interventions',
            'learner' => $learner,
            'logs' => $logs,
            'pendingLogs' => $pendingLogs,
            'allInterventions' => $allInterventions,
            'weaknessCategories' => config('app.weakness_categories', [])
        ]);
    }
}
