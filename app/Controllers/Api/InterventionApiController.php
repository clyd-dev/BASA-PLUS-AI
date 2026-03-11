<?php

/**
 * InterventionApiController
 * 
 * API endpoints for interventions and intervention logs.
 */

namespace App\Controllers\Api;

use Core\Controller;
use Core\Application;
use App\Models\Intervention;
use App\Models\InterventionLog;
use App\Models\User;
use App\Services\InterventionRecommenderService;

class InterventionApiController extends Controller
{
    /**
     * List all active interventions
     */
    public function index(): string
    {
        $user = $this->getApiUser();
        if (!$user) return $this->error('Unauthenticated', 401);

        $weakness = $this->input('target_weakness');

        $query = Intervention::where('is_active', 1)->orderBy('target_weakness', 'ASC')->orderBy('name', 'ASC');

        if ($weakness) {
            $query->where('target_weakness', (int) $weakness);
        }

        $interventions = $query->get();

        $data = array_map(function ($i) {
            return [
                'id' => $i->id,
                'name' => $i->name,
                'description' => $i->description,
                'target_weakness' => $i->target_weakness,
                'type' => $i->type,
                'difficulty' => $i->difficulty,
                'duration_minutes' => $i->duration_minutes,
                'instructions' => $i->instructions
            ];
        }, $interventions);

        return $this->success(['interventions' => $data]);
    }

    /**
     * Show intervention details
     */
    public function show(string $id): string
    {
        $user = $this->getApiUser();
        if (!$user) return $this->error('Unauthenticated', 401);

        $intervention = Intervention::find($id);
        if (!$intervention) {
            return $this->error('Intervention not found', 404);
        }

        return $this->success([
            'intervention' => [
                'id' => $intervention->id,
                'name' => $intervention->name,
                'description' => $intervention->description,
                'instructions' => $intervention->instructions,
                'target_weakness' => $intervention->target_weakness,
                'type' => $intervention->type,
                'difficulty' => $intervention->difficulty,
                'duration_minutes' => $intervention->duration_minutes
            ]
        ]);
    }

    /**
     * Assign intervention to learner (create log)
     */
    public function assign(): string
    {
        $user = $this->getApiUser();
        if (!$user) return $this->error('Unauthenticated', 401);

        $errors = $this->validateApi([
            'learner_id' => 'required',
            'intervention_id' => 'required'
        ]);

        if ($errors) {
            return $this->error('Validation failed', 422, $errors);
        }

        $intervention = Intervention::find($this->input('intervention_id'));
        if (!$intervention) {
            return $this->error('Intervention not found', 404);
        }

        $log = InterventionLog::create([
            'learner_id' => $this->input('learner_id'),
            'intervention_id' => $this->input('intervention_id'),
            'assessment_id' => $this->input('assessment_id'),
            'assigned_by' => $user->getId(),
            'status' => 'pending',
            'notes' => $this->input('notes'),
            'assigned_at' => date('Y-m-d H:i:s')
        ]);

        return $this->json([
            'success' => true,
            'message' => 'Intervention assigned successfully',
            'data' => ['log_id' => $log->id, 'status' => 'pending']
        ], 201);
    }

    /**
     * Update intervention log status
     */
    public function updateLog(string $id): string
    {
        $user = $this->getApiUser();
        if (!$user) return $this->error('Unauthenticated', 401);

        $log = InterventionLog::find($id);
        if (!$log) {
            return $this->error('Intervention log not found', 404);
        }

        $status = $this->input('status');
        $validStatuses = ['pending', 'in_progress', 'completed', 'skipped'];

        if (!in_array($status, $validStatuses)) {
            return $this->error('Invalid status. Must be: ' . implode(', ', $validStatuses), 422);
        }

        $log->status = $status;
        $log->notes = $this->input('notes', $log->notes);

        if ($status === 'completed') {
            $log->completed_at = date('Y-m-d H:i:s');
        }

        $log->save();

        return $this->success([
            'log_id' => $log->id,
            'status' => $log->status
        ], 'Intervention log updated');
    }

    /**
     * Get recommendations for a specific assessment
     */
    public function recommendations(string $assessmentId): string
    {
        $user = $this->getApiUser();
        if (!$user) return $this->error('Unauthenticated', 401);

        $db = Application::$app->db;
        $result = $db->fetchOne(
            "SELECT ar.*, a.learner_id FROM assessment_results ar
             JOIN assessments a ON a.id = ar.assessment_id
             WHERE ar.assessment_id = ?
             ORDER BY ar.created_at DESC LIMIT 1",
            [$assessmentId]
        );

        if (!$result) {
            return $this->error('Assessment results not found', 404);
        }

        $learner = \App\Models\Learner::find($result->learner_id);
        $recommender = new InterventionRecommenderService();
        $recommendations = $recommender->recommend(
            $result->primary_weakness ?? 1,
            $result->reading_level ?? 'frustration',
            $learner->grade_level ?? 1
        );

        return $this->success([
            'assessment_id' => $assessmentId,
            'primary_weakness' => $result->primary_weakness,
            'reading_level' => $result->reading_level,
            'recommendations' => $recommendations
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
