<?php

/**
 * InterventionRecommenderService
 * 
 * Provides intelligent intervention recommendations based on
 * assessment results and learner profile.
 */

namespace App\Services;

use App\Models\Intervention;
use App\Models\AssessmentResult;
use App\Models\Learner;
use Core\Application;

class InterventionRecommenderService
{
    /**
     * Get intervention recommendations for a learner based on assessment
     * 
     * @param AssessmentResult $result Assessment result
     * @param Learner $learner Learner profile
     * @param string|null $userRole User role (teacher/parent) for filtering
     * @return array Prioritized list of recommendations
     */
    public function getRecommendations(
        AssessmentResult $result, 
        Learner $learner, 
        ?string $userRole = null
    ): array {
        $recommendations = [];

        // Get primary weakness interventions
        if ($result->primary_weakness) {
            $primaryInterventions = $this->getInterventionsForWeakness(
                $result->primary_weakness,
                $learner->grade_level,
                $userRole
            );

            foreach ($primaryInterventions as $intervention) {
                $recommendations[] = [
                    'intervention' => $intervention->toArray(),
                    'priority' => 'high',
                    'reason' => $this->generateReason($intervention, $result, 'primary'),
                    'estimated_impact' => $this->estimateImpact($intervention, $result, $learner)
                ];
            }
        }

        // Get secondary weakness interventions
        if ($result->secondary_weakness && $result->secondary_weakness !== $result->primary_weakness) {
            $secondaryInterventions = $this->getInterventionsForWeakness(
                $result->secondary_weakness,
                $learner->grade_level,
                $userRole
            );

            foreach ($secondaryInterventions as $intervention) {
                $recommendations[] = [
                    'intervention' => $intervention->toArray(),
                    'priority' => 'medium',
                    'reason' => $this->generateReason($intervention, $result, 'secondary'),
                    'estimated_impact' => $this->estimateImpact($intervention, $result, $learner)
                ];
            }
        }

        // Add general fluency interventions if low WPM
        if ($result->words_per_minute < 80) {
            $fluencyInterventions = $this->getInterventionsForWeakness(
                3, // Fluency
                $learner->grade_level,
                $userRole
            );

            foreach (array_slice($fluencyInterventions, 0, 2) as $intervention) {
                // Avoid duplicates
                $exists = array_filter($recommendations, function($r) use ($intervention) {
                    return $r['intervention']['id'] === $intervention->id;
                });

                if (empty($exists)) {
                    $recommendations[] = [
                        'intervention' => $intervention->toArray(),
                        'priority' => 'low',
                        'reason' => 'Recommended to improve reading speed and fluency',
                        'estimated_impact' => $this->estimateImpact($intervention, $result, $learner)
                    ];
                }
            }
        }

        // Sort by priority and estimated impact
        usort($recommendations, function($a, $b) {
            $priorityOrder = ['high' => 0, 'medium' => 1, 'low' => 2];
            $priorityDiff = $priorityOrder[$a['priority']] - $priorityOrder[$b['priority']];
            
            if ($priorityDiff !== 0) {
                return $priorityDiff;
            }
            
            return $b['estimated_impact'] - $a['estimated_impact'];
        });

        return array_slice($recommendations, 0, 7); // Max 7 recommendations
    }

    /**
     * Get interventions for a specific weakness
     */
    protected function getInterventionsForWeakness(
        int $weakness, 
        int $gradeLevel, 
        ?string $userRole
    ): array {
        $interventions = Intervention::getByWeakness($weakness, $gradeLevel, $userRole);
        return array_slice($interventions, 0, 3);
    }

    /**
     * Generate human-readable reason for recommendation
     */
    protected function generateReason(
        Intervention $intervention, 
        AssessmentResult $result, 
        string $type
    ): string {
        $weaknessInfo = $intervention->getWeaknessInfo();
        $weaknessName = $weaknessInfo['name'] ?? 'reading skills';

        if ($type === 'primary') {
            $reasons = [
                "Analysis identified {$weaknessName} as the primary area needing support",
                "Based on assessment, this activity targets the main difficulty in {$weaknessName}",
                "Recommended to address primary weakness in {$weaknessName}"
            ];
        } else {
            $reasons = [
                "Additional support for {$weaknessName} will reinforce learning",
                "Targets secondary area of difficulty in {$weaknessName}",
                "Supplementary activity for {$weaknessName}"
            ];
        }

        return $reasons[array_rand($reasons)];
    }

    /**
     * Estimate potential impact of intervention (0-100)
     */
    protected function estimateImpact(
        Intervention $intervention, 
        AssessmentResult $result, 
        Learner $learner
    ): int {
        $impact = 50; // Base score

        // Higher impact if intervention matches primary weakness exactly
        if ($intervention->target_weakness === $result->primary_weakness) {
            $impact += 20;
        }

        // Adjust based on intervention effectiveness score
        $impact += ($intervention->effectiveness_score ?? 5) * 2;

        // Adjust based on grade level match
        $gradeMatch = ($intervention->grade_level_min <= $learner->grade_level) &&
                      ($intervention->grade_level_max >= $learner->grade_level);
        if ($gradeMatch) {
            $impact += 10;
        }

        // Check learner's history with similar interventions
        $previousSuccess = $this->checkPreviousSuccess($learner, $intervention);
        $impact += $previousSuccess * 5;

        return min(100, max(0, $impact));
    }

    /**
     * Check if learner had success with similar interventions
     */
    protected function checkPreviousSuccess(Learner $learner, Intervention $intervention): int
    {
        $db = Application::$app->db;

        $sql = "SELECT AVG(effectiveness_rating) as avg_rating
                FROM intervention_logs il
                JOIN interventions i ON i.id = il.intervention_id
                WHERE il.learner_id = ?
                AND i.target_weakness = ?
                AND il.effectiveness_rating IS NOT NULL";

        $result = $db->fetchOne($sql, [
            $learner->id,
            $intervention->target_weakness
        ]);

        if ($result && $result['avg_rating']) {
            return (int) round($result['avg_rating']);
        }

        return 0; // No history
    }

    /**
     * Get all available interventions for browsing
     */
    public function getAllInterventions(array $filters = []): array
    {
        $query = Intervention::query()->where('is_active', 1);

        if (isset($filters['weakness'])) {
            $query->where('target_weakness', $filters['weakness']);
        }

        if (isset($filters['grade_level'])) {
            $query->where('grade_level_min', '<=', $filters['grade_level'])
                  ->where('grade_level_max', '>=', $filters['grade_level']);
        }

        if (isset($filters['activity_type'])) {
            $query->where('activity_type', $filters['activity_type']);
        }

        return $query->orderBy('effectiveness_score', 'DESC')->get();
    }

    /**
     * Get intervention categories summary
     */
    public function getCategorySummary(): array
    {
        $categories = config('app.weakness_categories', []);
        $summary = [];

        foreach ($categories as $id => $info) {
            $count = Intervention::count([
                'target_weakness' => $id,
                'is_active' => 1
            ]);

            $summary[] = [
                'id' => $id,
                'name' => $info['name'],
                'code' => $info['code'],
                'description' => $info['description'],
                'intervention_count' => $count
            ];
        }

        return $summary;
    }

    /**
     * Get activity types
     */
    public function getActivityTypes(): array
    {
        return [
            'game' => 'Interactive Game',
            'drill' => 'Practice Drill',
            'reading' => 'Reading Activity',
            'writing' => 'Writing Activity',
            'audio' => 'Audio-Based',
            'visual' => 'Visual Activity'
        ];
    }

    /**
     * Generate printable intervention plan
     */
    public function generateInterventionPlan(
        Learner $learner, 
        array $recommendations, 
        int $weeksCount = 4
    ): array {
        $plan = [
            'learner' => [
                'name' => $learner->getFullName(),
                'grade' => $learner->getGradeLevelName(),
                'reading_level' => $learner->reading_level
            ],
            'created_at' => date('Y-m-d'),
            'duration_weeks' => $weeksCount,
            'weekly_schedule' => []
        ];

        // Distribute high-priority interventions across weeks
        $highPriority = array_filter($recommendations, fn($r) => $r['priority'] === 'high');
        $mediumPriority = array_filter($recommendations, fn($r) => $r['priority'] === 'medium');

        for ($week = 1; $week <= $weeksCount; $week++) {
            $weekPlan = [
                'week' => $week,
                'activities' => []
            ];

            // Add 2-3 activities per week
            $activitiesThisWeek = [];

            // Rotate high priority
            if (!empty($highPriority)) {
                $index = ($week - 1) % count($highPriority);
                $activitiesThisWeek[] = array_values($highPriority)[$index];
            }

            // Add medium priority
            if (!empty($mediumPriority)) {
                $index = ($week - 1) % count($mediumPriority);
                $activitiesThisWeek[] = array_values($mediumPriority)[$index];
            }

            foreach ($activitiesThisWeek as $activity) {
                $weekPlan['activities'][] = [
                    'name' => $activity['intervention']['name'],
                    'description' => $activity['intervention']['description'],
                    'duration' => $activity['intervention']['estimated_duration'] . ' minutes',
                    'frequency' => 'Daily or as needed',
                    'materials' => $activity['intervention']['materials_needed'] ?? 'None'
                ];
            }

            $plan['weekly_schedule'][] = $weekPlan;
        }

        return $plan;
    }
}
