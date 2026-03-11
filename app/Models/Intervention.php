<?php

/**
 * Intervention Model
 * 
 * Represents intervention activities for reading difficulties.
 */

namespace App\Models;

use Core\Model;

class Intervention extends Model
{
    protected static string $table = 'interventions';
    
    protected array $fillable = [
        'name',
        'description',
        'target_weakness',
        'activity_type',
        'materials_needed',
        'instructions',
        'for_teacher',
        'for_parent',
        'grade_level_min',
        'grade_level_max',
        'estimated_duration',
        'effectiveness_score',
        'is_active'
    ];

    // Weakness targets
    const TARGET_PHONEMIC = 1;
    const TARGET_DECODING = 2;
    const TARGET_FLUENCY = 3;
    const TARGET_COMPREHENSION = 4;

    // Activity types
    const TYPE_GAME = 'game';
    const TYPE_DRILL = 'drill';
    const TYPE_READING = 'reading';
    const TYPE_WRITING = 'writing';
    const TYPE_AUDIO = 'audio';
    const TYPE_VISUAL = 'visual';

    /**
     * Get target weakness info
     */
    public function getWeaknessInfo(): array
    {
        $categories = config('app.weakness_categories', []);
        return $categories[$this->target_weakness] ?? [
            'name' => 'General',
            'code' => 'GENERAL',
            'description' => 'General reading intervention'
        ];
    }

    /**
     * Get activity type display name
     */
    public function getActivityTypeName(): string
    {
        $types = [
            'game' => 'Interactive Game',
            'drill' => 'Practice Drill',
            'reading' => 'Reading Activity',
            'writing' => 'Writing Activity',
            'audio' => 'Audio-Based',
            'visual' => 'Visual Activity'
        ];
        
        return $types[$this->activity_type] ?? ucfirst($this->activity_type);
    }

    /**
     * Get grade level range display
     */
    public function getGradeLevelRange(): string
    {
        if ($this->grade_level_min === $this->grade_level_max) {
            return "Grade {$this->grade_level_min}";
        }
        return "Grades {$this->grade_level_min}-{$this->grade_level_max}";
    }

    /**
     * Get duration display
     */
    public function getDurationDisplay(): string
    {
        if ($this->estimated_duration < 60) {
            return "{$this->estimated_duration} minutes";
        }
        
        $hours = floor($this->estimated_duration / 60);
        $minutes = $this->estimated_duration % 60;
        
        if ($minutes === 0) {
            return "{$hours} hour" . ($hours > 1 ? 's' : '');
        }
        
        return "{$hours}h {$minutes}m";
    }

    /**
     * Check if suitable for teacher
     */
    public function isForTeacher(): bool
    {
        return (bool) $this->for_teacher;
    }

    /**
     * Check if suitable for parent
     */
    public function isForParent(): bool
    {
        return (bool) $this->for_parent;
    }

    /**
     * Check if suitable for grade level
     */
    public function isSuitableForGrade(int $gradeLevel): bool
    {
        return $gradeLevel >= $this->grade_level_min && 
               $gradeLevel <= $this->grade_level_max;
    }

    /**
     * Get interventions by weakness
     */
    public static function getByWeakness(int $weakness, ?int $gradeLevel = null, ?string $userRole = null): array
    {
        $query = self::where('target_weakness', $weakness)
            ->where('is_active', 1);
        
        if ($gradeLevel) {
            $query->where('grade_level_min', '<=', $gradeLevel)
                  ->where('grade_level_max', '>=', $gradeLevel);
        }
        
        $interventions = $query->orderBy('effectiveness_score', 'DESC')->get();
        
        // Filter by user role if specified
        if ($userRole) {
            $interventions = array_filter($interventions, function($i) use ($userRole) {
                if ($userRole === 'teacher') {
                    return $i->for_teacher;
                } elseif ($userRole === 'parent') {
                    return $i->for_parent;
                }
                return true;
            });
        }
        
        return array_values($interventions);
    }

    /**
     * Get recommended interventions for assessment result
     */
    public static function getRecommendations(AssessmentResult $result, Learner $learner, ?string $userRole = null): array
    {
        $recommendations = [];
        
        // Primary weakness interventions
        if ($result->primary_weakness) {
            $primary = self::getByWeakness(
                $result->primary_weakness, 
                $learner->grade_level, 
                $userRole
            );
            
            foreach (array_slice($primary, 0, 3) as $intervention) {
                $recommendations[] = [
                    'intervention' => $intervention,
                    'priority' => 'high',
                    'reason' => 'Addresses primary weakness: ' . $intervention->getWeaknessInfo()['name']
                ];
            }
        }
        
        // Secondary weakness interventions
        if ($result->secondary_weakness && $result->secondary_weakness !== $result->primary_weakness) {
            $secondary = self::getByWeakness(
                $result->secondary_weakness, 
                $learner->grade_level, 
                $userRole
            );
            
            foreach (array_slice($secondary, 0, 2) as $intervention) {
                $recommendations[] = [
                    'intervention' => $intervention,
                    'priority' => 'medium',
                    'reason' => 'Addresses secondary weakness: ' . $intervention->getWeaknessInfo()['name']
                ];
            }
        }
        
        return $recommendations;
    }

    /**
     * Get usage statistics
     */
    public function getStats(): array
    {
        $db = \Core\Application::$app->db;
        
        $timesAssigned = $db->fetchColumn(
            "SELECT COUNT(*) FROM intervention_logs WHERE intervention_id = ?",
            [$this->id]
        );
        
        $completionRate = $db->fetchColumn(
            "SELECT (COUNT(CASE WHEN status = 'completed' THEN 1 END) * 100.0 / NULLIF(COUNT(*), 0))
             FROM intervention_logs WHERE intervention_id = ?",
            [$this->id]
        );
        
        $avgEffectiveness = $db->fetchColumn(
            "SELECT AVG(effectiveness_rating) 
             FROM intervention_logs 
             WHERE intervention_id = ? AND effectiveness_rating IS NOT NULL",
            [$this->id]
        );
        
        return [
            'times_assigned' => (int) $timesAssigned,
            'completion_rate' => round((float) $completionRate, 1),
            'average_effectiveness' => round((float) $avgEffectiveness, 1)
        ];
    }

    /**
     * Update effectiveness score based on feedback
     */
    public function updateEffectivenessScore(): void
    {
        $stats = $this->getStats();
        
        if ($stats['times_assigned'] > 0 && $stats['average_effectiveness'] > 0) {
            // Weighted score: 70% user rating, 30% completion rate
            $this->effectiveness_score = round(
                ($stats['average_effectiveness'] * 0.7) + 
                (($stats['completion_rate'] / 10) * 0.3),
                2
            );
            $this->save();
        }
    }
}
