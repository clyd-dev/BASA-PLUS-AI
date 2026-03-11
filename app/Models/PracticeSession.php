<?php

/**
 * PracticeSession Model
 * 
 * Represents a learner's practice activity session.
 */

namespace App\Models;

use Core\Model;

class PracticeSession extends Model
{
    protected static string $table = 'practice_sessions';
    
    protected array $fillable = [
        'learner_id',
        'material_id',
        'session_type',
        'score',
        'time_spent',
        'details',
        'completed_at'
    ];

    // Session types
    const TYPE_PHONEMIC = 'phonemic';
    const TYPE_SIGHT_WORDS = 'sight_words';
    const TYPE_GUIDED_READING = 'guided_reading';
    const TYPE_COMPREHENSION = 'comprehension';

    /**
     * Get the learner
     */
    public function getLearner(): ?Learner
    {
        return Learner::find($this->learner_id);
    }

    /**
     * Get the reading material (if applicable)
     */
    public function getMaterial(): ?ReadingMaterial
    {
        if (!$this->material_id) return null;
        return ReadingMaterial::find($this->material_id);
    }

    /**
     * Get session type display name
     */
    public function getTypeName(): string
    {
        $types = [
            'phonemic' => 'Phonemic Awareness',
            'sight_words' => 'Sight Words',
            'guided_reading' => 'Guided Reading',
            'comprehension' => 'Reading Comprehension'
        ];

        return $types[$this->session_type] ?? ucfirst($this->session_type);
    }

    /**
     * Get session details as array
     */
    public function getDetails(): array
    {
        if (!$this->details) return [];
        return json_decode($this->details, true) ?? [];
    }

    /**
     * Set session details
     */
    public function setDetails(array $data): void
    {
        $this->details = json_encode($data);
    }

    /**
     * Get time spent in human format
     */
    public function getTimeSpentFormatted(): string
    {
        $seconds = (int) $this->time_spent;

        if ($seconds < 60) {
            return $seconds . 's';
        }

        $minutes = floor($seconds / 60);
        $remaining = $seconds % 60;

        if ($minutes < 60) {
            return $minutes . 'm ' . $remaining . 's';
        }

        $hours = floor($minutes / 60);
        $minutes = $minutes % 60;

        return $hours . 'h ' . $minutes . 'm';
    }

    /**
     * Check if session was completed
     */
    public function isCompleted(): bool
    {
        return $this->completed_at !== null;
    }

    /**
     * Mark session as completed
     */
    public function markCompleted(float $score = null): void
    {
        $this->completed_at = date('Y-m-d H:i:s');
        if ($score !== null) {
            $this->score = $score;
        }
        $this->save();
    }

    /**
     * Get sessions for a learner by type
     */
    public static function getByLearnerAndType(int $learnerId, string $type, int $limit = 10): array
    {
        return self::where('learner_id', $learnerId)
            ->where('session_type', $type)
            ->orderBy('created_at', 'DESC')
            ->limit($limit)
            ->get();
    }

    /**
     * Get recent sessions for a learner
     */
    public static function getRecent(int $learnerId, int $limit = 10): array
    {
        return self::where('learner_id', $learnerId)
            ->orderBy('created_at', 'DESC')
            ->limit($limit)
            ->get();
    }

    /**
     * Get average score for learner by type
     */
    public static function getAverageScore(int $learnerId, string $type = null): float
    {
        $db = \Core\Application::$app->db;

        if ($type) {
            $avg = $db->fetchColumn(
                "SELECT AVG(score) FROM practice_sessions 
                 WHERE learner_id = ? AND session_type = ? AND score IS NOT NULL",
                [$learnerId, $type]
            );
        } else {
            $avg = $db->fetchColumn(
                "SELECT AVG(score) FROM practice_sessions 
                 WHERE learner_id = ? AND score IS NOT NULL",
                [$learnerId]
            );
        }

        return round((float) $avg, 1);
    }
}
