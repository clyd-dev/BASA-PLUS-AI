<?php

/**
 * InterventionLog Model
 * 
 * Represents an assigned intervention for a specific learner.
 */

namespace App\Models;

use Core\Model;

class InterventionLog extends Model
{
    protected static string $table = 'intervention_logs';
    
    protected array $fillable = [
        'assessment_result_id',
        'intervention_id',
        'learner_id',
        'assigned_by',
        'status',
        'started_at',
        'completed_at',
        'effectiveness_rating',
        'notes'
    ];

    // Status constants
    const STATUS_PENDING = 'pending';
    const STATUS_IN_PROGRESS = 'in_progress';
    const STATUS_COMPLETED = 'completed';
    const STATUS_SKIPPED = 'skipped';

    /**
     * Get the intervention
     */
    public function getIntervention(): ?Intervention
    {
        return Intervention::find($this->intervention_id);
    }

    /**
     * Get the learner
     */
    public function getLearner(): ?Learner
    {
        return Learner::find($this->learner_id);
    }

    /**
     * Get the user who assigned this intervention
     */
    public function getAssigner(): ?User
    {
        return User::find($this->assigned_by);
    }

    /**
     * Get the assessment result that triggered this intervention
     */
    public function getAssessmentResult(): ?AssessmentResult
    {
        if (!$this->assessment_result_id) return null;
        return AssessmentResult::find($this->assessment_result_id);
    }

    /**
     * Get status display
     */
    public function getStatusDisplay(): string
    {
        $statuses = [
            'pending' => 'Pending',
            'in_progress' => 'In Progress',
            'completed' => 'Completed',
            'skipped' => 'Skipped'
        ];

        return $statuses[$this->status] ?? ucfirst($this->status);
    }

    /**
     * Get status color class
     */
    public function getStatusColor(): string
    {
        $colors = [
            'pending' => 'secondary',
            'in_progress' => 'primary',
            'completed' => 'success',
            'skipped' => 'warning'
        ];

        return $colors[$this->status] ?? 'secondary';
    }

    /**
     * Start the intervention
     */
    public function start(): void
    {
        $this->status = self::STATUS_IN_PROGRESS;
        $this->started_at = date('Y-m-d H:i:s');
        $this->save();
    }

    /**
     * Complete the intervention
     */
    public function complete(int $effectivenessRating = null, string $notes = null): void
    {
        $this->status = self::STATUS_COMPLETED;
        $this->completed_at = date('Y-m-d H:i:s');

        if ($effectivenessRating !== null) {
            $this->effectiveness_rating = min(10, max(1, $effectivenessRating));
        }

        if ($notes !== null) {
            $this->notes = $notes;
        }

        $this->save();

        // Update intervention effectiveness score
        $intervention = $this->getIntervention();
        if ($intervention) {
            $intervention->updateEffectivenessScore();
        }
    }

    /**
     * Skip the intervention
     */
    public function skip(string $reason = null): void
    {
        $this->status = self::STATUS_SKIPPED;
        if ($reason) {
            $this->notes = $reason;
        }
        $this->save();
    }

    /**
     * Get logs for a learner
     */
    public static function getForLearner(int $learnerId, string $status = null, int $limit = 20): array
    {
        $db = \Core\Application::$app->db;

        $sql = "SELECT il.*, i.name as intervention_name, i.description, 
                       i.target_weakness, i.activity_type, i.estimated_duration,
                       u.name as assigned_by_name
                FROM intervention_logs il
                JOIN interventions i ON i.id = il.intervention_id
                JOIN users u ON u.id = il.assigned_by
                WHERE il.learner_id = ?";
        $params = [$learnerId];

        if ($status) {
            $sql .= " AND il.status = ?";
            $params[] = $status;
        }

        $sql .= " ORDER BY il.created_at DESC LIMIT ?";
        $params[] = $limit;

        return $db->fetchAll($sql, $params);
    }

    /**
     * Get pending count for a learner
     */
    public static function getPendingCount(int $learnerId): int
    {
        return self::count([
            'learner_id' => $learnerId,
            'status' => self::STATUS_PENDING
        ]);
    }
}
