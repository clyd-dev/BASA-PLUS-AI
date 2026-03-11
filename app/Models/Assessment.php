<?php

/**
 * Assessment Model
 * 
 * Represents a reading assessment session.
 */

namespace App\Models;

use Core\Model;
use Core\Application;

class Assessment extends Model
{
    protected static string $table = 'assessments';
    
    protected array $fillable = [
        'learner_id',
        'material_id',
        'assessor_id',
        'audio_file',
        'transcription',
        'status',
        'language',
        'assessed_at',
        'notes'
    ];

    // Status constants
    const STATUS_PENDING = 'pending';
    const STATUS_RECORDING = 'recording';
    const STATUS_PROCESSING = 'processing';
    const STATUS_COMPLETED = 'completed';
    const STATUS_FAILED = 'failed';

    /**
     * Get the learner for this assessment
     */
    public function getLearner(): ?Learner
    {
        return Learner::find($this->learner_id);
    }

    /**
     * Get the reading material for this assessment
     */
    public function getMaterial(): ?ReadingMaterial
    {
        return ReadingMaterial::find($this->material_id);
    }

    /**
     * Get the assessor (teacher/parent) who conducted this assessment
     */
    public function getAssessor(): ?User
    {
        return User::find($this->assessor_id);
    }

    /**
     * Get assessment result
     */
    public function getResult(): ?AssessmentResult
    {
        return AssessmentResult::findOne(['assessment_id' => $this->id]);
    }

    /**
     * Get audio file path
     */
    public function getAudioPath(): string
    {
        return storage_path('audio/' . $this->audio_file);
    }

    /**
     * Get audio URL
     */
    public function getAudioUrl(): string
    {
        return '/storage/audio/' . $this->audio_file;
    }

    /**
     * Check if audio exists
     */
    public function hasAudio(): bool
    {
        return $this->audio_file && file_exists($this->getAudioPath());
    }

    /**
     * Set transcription from speech-to-text
     */
    public function setTranscription(array $transcriptionData): void
    {
        $this->transcription = json_encode($transcriptionData);
        $this->save();
    }

    /**
     * Get transcription as array
     */
    public function getTranscription(): array
    {
        if (!$this->transcription) {
            return [];
        }
        
        return json_decode($this->transcription, true) ?? [];
    }

    /**
     * Get transcribed text as plain string
     */
    public function getTranscribedText(): string
    {
        $transcription = $this->getTranscription();
        
        if (isset($transcription['text'])) {
            return $transcription['text'];
        }
        
        if (isset($transcription['words'])) {
            return implode(' ', array_column($transcription['words'], 'word'));
        }
        
        return '';
    }

    /**
     * Update status
     */
    public function updateStatus(string $status): void
    {
        $this->status = $status;
        $this->save();
    }

    /**
     * Mark as completed
     */
    public function markCompleted(): void
    {
        $this->status = self::STATUS_COMPLETED;
        $this->assessed_at = date('Y-m-d H:i:s');
        $this->save();
    }

    /**
     * Mark as failed
     */
    public function markFailed(string $errorMessage = null): void
    {
        $this->status = self::STATUS_FAILED;
        if ($errorMessage) {
            $this->notes = ($this->notes ? $this->notes . "\n" : '') . "Error: " . $errorMessage;
        }
        $this->save();
    }

    /**
     * Create assessment result from analysis
     */
    public function createResult(array $analysisData): AssessmentResult
    {
        $result = AssessmentResult::create([
            'assessment_id' => $this->id,
            'accuracy_rate' => $analysisData['accuracy_rate'] ?? 0,
            'words_per_minute' => $analysisData['words_per_minute'] ?? 0,
            'error_count' => $analysisData['error_count'] ?? 0,
            'substitutions' => $analysisData['substitutions'] ?? 0,
            'omissions' => $analysisData['omissions'] ?? 0,
            'insertions' => $analysisData['insertions'] ?? 0,
            'fluency_score' => $analysisData['fluency_score'] ?? 0,
            'reading_level' => $analysisData['reading_level'] ?? 'frustration',
            'primary_weakness' => $analysisData['primary_weakness'] ?? null,
            'confidence_score' => $analysisData['confidence_score'] ?? 0,
            'ml_analysis_json' => json_encode($analysisData)
        ]);
        
        // Update learner reading level
        $learner = $this->getLearner();
        if ($learner) {
            $learner->reading_level = $result->reading_level;
            $learner->save();
        }
        
        $this->markCompleted();
        
        return $result;
    }

    /**
     * Get recommended interventions based on this assessment
     */
    public function getRecommendedInterventions(): array
    {
        $result = $this->getResult();
        
        if (!$result || !$result->primary_weakness) {
            return [];
        }
        
        $learner = $this->getLearner();
        
        return Intervention::where('target_weakness', $result->primary_weakness)
            ->where('grade_level_min', '<=', $learner->grade_level)
            ->where('grade_level_max', '>=', $learner->grade_level)
            ->orderBy('effectiveness_score', 'DESC')
            ->limit(5)
            ->get();
    }

    /**
     * Get assessment summary for display
     */
    public function getSummary(): array
    {
        $learner = $this->getLearner();
        $material = $this->getMaterial();
        $result = $this->getResult();
        
        return [
            'id' => $this->id,
            'learner_name' => $learner ? $learner->getFullName() : 'Unknown',
            'material_title' => $material ? $material->title : 'Unknown',
            'language' => $this->language,
            'status' => $this->status,
            'assessed_at' => $this->assessed_at,
            'has_audio' => $this->hasAudio(),
            'result' => $result ? [
                'accuracy_rate' => $result->accuracy_rate,
                'words_per_minute' => $result->words_per_minute,
                'reading_level' => $result->reading_level,
                'primary_weakness' => $result->primary_weakness
            ] : null
        ];
    }

    /**
     * Get assessments for a specific user
     */
    public static function getForUser(int $userId, int $limit = 20): array
    {
        $db = Application::$app->db;
        
        $sql = "SELECT a.*, l.first_name, l.last_name, rm.title as material_title
                FROM assessments a
                JOIN learners l ON l.id = a.learner_id
                JOIN reading_materials rm ON rm.id = a.material_id
                JOIN learner_user lu ON lu.learner_id = l.id
                WHERE lu.user_id = ?
                ORDER BY a.created_at DESC
                LIMIT ?";
        
        return $db->fetchAll($sql, [$userId, $limit]);
    }

    /**
     * Delete assessment and associated files
     */
    public function delete(): bool
    {
        // Delete audio file
        if ($this->hasAudio()) {
            @unlink($this->getAudioPath());
        }
        
        // Delete result
        $result = $this->getResult();
        if ($result) {
            $result->delete();
        }
        
        return parent::delete();
    }
}
