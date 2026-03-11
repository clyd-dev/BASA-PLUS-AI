<?php

/**
 * Learner Model
 * 
 * Represents students/learners being assessed.
 */

namespace App\Models;

use Core\Model;
use Core\Application;

class Learner extends Model
{
    protected static string $table = 'learners';
    
    protected array $fillable = [
        'lrn',
        'first_name',
        'last_name',
        'middle_name',
        'birth_date',
        'gender',
        'class_id',
        'school_id',
        'grade_level',
        'reading_level',
        'notes',
        'avatar'
    ];

    // Reading level constants
    const LEVEL_FRUSTRATION = 'frustration';
    const LEVEL_INSTRUCTIONAL = 'instructional';
    const LEVEL_INDEPENDENT = 'independent';

    /**
     * Get full name
     */
    public function getFullName(): string
    {
        $middle = $this->middle_name ? ' ' . substr($this->middle_name, 0, 1) . '.' : '';
        return $this->first_name . $middle . ' ' . $this->last_name;
    }

    /**
     * Get age
     */
    public function getAge(): int
    {
        if (!$this->birth_date) {
            return 0;
        }
        
        $birthDate = new \DateTime($this->birth_date);
        $today = new \DateTime();
        
        return $today->diff($birthDate)->y;
    }

    /**
     * Get grade level display name
     */
    public function getGradeLevelName(): string
    {
        $levels = config('app.grade_levels', []);
        return $levels[$this->grade_level] ?? 'Unknown';
    }

    /**
     * Get reading level info
     */
    public function getReadingLevelInfo(): array
    {
        $levels = config('app.reading_levels', []);
        return $levels[$this->reading_level] ?? [
            'name' => 'Not Assessed',
            'color' => '#6c757d',
            'description' => 'No assessment data available'
        ];
    }

    /**
     * Get all assessments for this learner
     */
    public function getAssessments(int $limit = null): array
    {
        $query = Assessment::where('learner_id', $this->id)
            ->orderBy('created_at', 'DESC');
        
        if ($limit) {
            $query->limit($limit);
        }
        
        return $query->get();
    }

    /**
     * Get latest assessment
     */
    public function getLatestAssessment(): ?Assessment
    {
        return Assessment::where('learner_id', $this->id)
            ->orderBy('created_at', 'DESC')
            ->first();
    }

    /**
     * Get assessment results
     */
    public function getAssessmentResults(): array
    {
        $db = Application::$app->db;
        
        $sql = "SELECT ar.*, a.created_at as assessment_date, rm.title as material_title
                FROM assessment_results ar
                JOIN assessments a ON a.id = ar.assessment_id
                JOIN reading_materials rm ON rm.id = a.material_id
                WHERE a.learner_id = ?
                ORDER BY a.created_at DESC";
        
        return $db->fetchAll($sql, [$this->id]);
    }

    /**
     * Get intervention logs for this learner
     */
    public function getInterventionLogs(): array
    {
        $db = Application::$app->db;
        
        $sql = "SELECT il.*, i.name as intervention_name, i.description, i.target_weakness
                FROM intervention_logs il
                JOIN interventions i ON i.id = il.intervention_id
                WHERE il.learner_id = ?
                ORDER BY il.created_at DESC";
        
        return $db->fetchAll($sql, [$this->id]);
    }

    /**
     * Get pending interventions
     */
    public function getPendingInterventions(): array
    {
        $db = Application::$app->db;
        
        $sql = "SELECT il.*, i.name as intervention_name, i.description, i.target_weakness
                FROM intervention_logs il
                JOIN interventions i ON i.id = il.intervention_id
                WHERE il.learner_id = ? AND il.status = 'pending'
                ORDER BY il.created_at ASC";
        
        return $db->fetchAll($sql, [$this->id]);
    }

    /**
     * Get progress data over time
     */
    public function getProgressData(): array
    {
        $db = Application::$app->db;
        
        $sql = "SELECT 
                    DATE(a.created_at) as date,
                    ar.accuracy_rate,
                    ar.words_per_minute,
                    ar.fluency_score,
                    ar.reading_level
                FROM assessment_results ar
                JOIN assessments a ON a.id = ar.assessment_id
                WHERE a.learner_id = ?
                ORDER BY a.created_at ASC";
        
        return $db->fetchAll($sql, [$this->id]);
    }

    /**
     * Get skill breakdown
     */
    public function getSkillBreakdown(): array
    {
        $db = Application::$app->db;
        
        // Get latest assessment result
        $sql = "SELECT ar.*
                FROM assessment_results ar
                JOIN assessments a ON a.id = ar.assessment_id
                WHERE a.learner_id = ?
                ORDER BY a.created_at DESC
                LIMIT 1";
        
        $result = $db->fetchOne($sql, [$this->id]);
        
        if (!$result) {
            return [
                'phonemic_awareness' => null,
                'decoding' => null,
                'fluency' => null,
                'comprehension' => null
            ];
        }
        
        // Parse ML analysis JSON if available
        $mlAnalysis = $result['ml_analysis_json'] 
            ? json_decode($result['ml_analysis_json'], true) 
            : [];
        
        return [
            'phonemic_awareness' => $mlAnalysis['skill_scores']['phonemic'] ?? null,
            'decoding' => $result['accuracy_rate'] ?? null,
            'fluency' => $result['fluency_score'] ?? null,
            'comprehension' => $mlAnalysis['skill_scores']['comprehension'] ?? null
        ];
    }

    /**
     * Get users associated with this learner (teachers/parents)
     */
    public function getUsers(): array
    {
        $db = Application::$app->db;
        
        $sql = "SELECT u.*, lu.relationship
                FROM users u
                JOIN learner_user lu ON u.id = lu.user_id
                WHERE lu.learner_id = ?";
        
        $results = $db->fetchAll($sql, [$this->id]);
        
        return array_map(function($row) {
            $user = new User($row);
            $user->relationship = $row['relationship'];
            $user->exists = true;
            return $user;
        }, $results);
    }

    /**
     * Associate user with learner
     */
    public function attachUser(int $userId, string $relationship = 'teacher'): bool
    {
        $db = Application::$app->db;
        
        try {
            $db->insert('learner_user', [
                'learner_id' => $this->id,
                'user_id' => $userId,
                'relationship' => $relationship,
                'created_at' => date('Y-m-d H:i:s')
            ]);
            return true;
        } catch (\Exception $e) {
            return false;
        }
    }

    /**
     * Remove user association
     */
    public function detachUser(int $userId): bool
    {
        $db = Application::$app->db;
        return $db->delete('learner_user', [
            'learner_id' => $this->id,
            'user_id' => $userId
        ]) > 0;
    }

    /**
     * Get practice sessions
     */
    public function getPracticeSessions(int $limit = 10): array
    {
        return PracticeSession::where('learner_id', $this->id)
            ->orderBy('created_at', 'DESC')
            ->limit($limit)
            ->get();
    }

    /**
     * Update reading level based on latest assessment
     */
    public function updateReadingLevel(): void
    {
        $latestAssessment = $this->getLatestAssessment();
        
        if ($latestAssessment) {
            $result = AssessmentResult::findOne(['assessment_id' => $latestAssessment->id]);
            
            if ($result) {
                $this->reading_level = $result->reading_level;
                $this->save();
            }
        }
    }

    /**
     * Get statistics summary
     */
    public function getStats(): array
    {
        $db = Application::$app->db;
        
        $totalAssessments = Assessment::count(['learner_id' => $this->id]);
        
        $avgAccuracy = $db->fetchColumn(
            "SELECT AVG(ar.accuracy_rate) 
             FROM assessment_results ar
             JOIN assessments a ON a.id = ar.assessment_id
             WHERE a.learner_id = ?",
            [$this->id]
        );
        
        $completedInterventions = $db->fetchColumn(
            "SELECT COUNT(*) FROM intervention_logs 
             WHERE learner_id = ? AND status = 'completed'",
            [$this->id]
        );
        
        $practiceSessions = PracticeSession::count(['learner_id' => $this->id]);
        
        return [
            'total_assessments' => (int) $totalAssessments,
            'average_accuracy' => round((float) $avgAccuracy, 1),
            'completed_interventions' => (int) $completedInterventions,
            'practice_sessions' => (int) $practiceSessions
        ];
    }
}
