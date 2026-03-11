<?php

/**
 * AssessmentResult Model
 * 
 * Stores the analyzed results of a reading assessment.
 */

namespace App\Models;

use Core\Model;

class AssessmentResult extends Model
{
    protected static string $table = 'assessment_results';
    
    protected array $fillable = [
        'assessment_id',
        'accuracy_rate',
        'words_per_minute',
        'error_count',
        'substitutions',
        'omissions',
        'insertions',
        'repetitions',
        'self_corrections',
        'fluency_score',
        'prosody_score',
        'reading_level',
        'primary_weakness',
        'secondary_weakness',
        'confidence_score',
        'ml_analysis_json'
    ];

    /**
     * Get the assessment
     */
    public function getAssessment(): ?Assessment
    {
        return Assessment::find($this->assessment_id);
    }

    /**
     * Get reading level info
     */
    public function getReadingLevelInfo(): array
    {
        $levels = config('app.reading_levels', []);
        return $levels[$this->reading_level] ?? [
            'name' => 'Unknown',
            'color' => '#6c757d',
            'description' => 'Level not determined'
        ];
    }

    /**
     * Get primary weakness info
     */
    public function getPrimaryWeaknessInfo(): ?array
    {
        if (!$this->primary_weakness) {
            return null;
        }
        
        $categories = config('app.weakness_categories', []);
        return $categories[$this->primary_weakness] ?? null;
    }

    /**
     * Get ML analysis data
     */
    public function getMLAnalysis(): array
    {
        if (!$this->ml_analysis_json) {
            return [];
        }
        
        return json_decode($this->ml_analysis_json, true) ?? [];
    }

    /**
     * Get error breakdown
     */
    public function getErrorBreakdown(): array
    {
        return [
            'substitutions' => $this->substitutions ?? 0,
            'omissions' => $this->omissions ?? 0,
            'insertions' => $this->insertions ?? 0,
            'repetitions' => $this->repetitions ?? 0,
            'self_corrections' => $this->self_corrections ?? 0,
            'total' => $this->error_count ?? 0
        ];
    }

    /**
     * Get score interpretation
     */
    public function getScoreInterpretation(): string
    {
        $accuracy = $this->accuracy_rate;
        
        if ($accuracy >= 97) {
            return 'Excellent! The learner can read this material independently.';
        } elseif ($accuracy >= 90) {
            return 'Good progress. The learner can benefit from guided instruction at this level.';
        } elseif ($accuracy >= 80) {
            return 'The material is challenging. Consider providing more support or easier materials.';
        } else {
            return 'The material is too difficult. Recommend using lower-level reading materials.';
        }
    }

    /**
     * Get WPM interpretation based on grade level
     */
    public function getWPMInterpretation(int $gradeLevel): string
    {
        $benchmarks = config('app.wpm_benchmarks', []);
        $benchmark = $benchmarks[$gradeLevel] ?? $benchmarks[1];
        
        $wpm = $this->words_per_minute;
        
        if ($wpm >= $benchmark['advanced']) {
            return 'Advanced fluency for this grade level';
        } elseif ($wpm >= $benchmark['target']) {
            return 'On target for this grade level';
        } elseif ($wpm >= $benchmark['min']) {
            return 'Approaching grade level fluency';
        } else {
            return 'Below grade level fluency - needs intervention';
        }
    }

    /**
     * Calculate overall score (0-100)
     */
    public function calculateOverallScore(): float
    {
        // Weighted formula: 40% accuracy, 30% fluency, 30% WPM (normalized)
        $accuracyWeight = 0.40;
        $fluencyWeight = 0.30;
        $wpmWeight = 0.30;
        
        $accuracyScore = $this->accuracy_rate;
        $fluencyScore = ($this->fluency_score ?? 0) * 10; // Assuming 0-10 scale, convert to 0-100
        
        // Normalize WPM (assuming max 200 WPM)
        $wpmScore = min(($this->words_per_minute / 200) * 100, 100);
        
        return round(
            ($accuracyScore * $accuracyWeight) +
            ($fluencyScore * $fluencyWeight) +
            ($wpmScore * $wpmWeight),
            1
        );
    }

    /**
     * Get skill scores for radar chart
     */
    public function getSkillScores(): array
    {
        $mlAnalysis = $this->getMLAnalysis();
        
        return [
            'accuracy' => $this->accuracy_rate,
            'fluency' => ($this->fluency_score ?? 0) * 10,
            'phonemic' => $mlAnalysis['skill_scores']['phonemic'] ?? 50,
            'comprehension' => $mlAnalysis['skill_scores']['comprehension'] ?? 50,
            'prosody' => ($this->prosody_score ?? 5) * 10
        ];
    }

    /**
     * Get comparison with previous assessment
     */
    public function getComparisonWithPrevious(): ?array
    {
        $assessment = $this->getAssessment();
        if (!$assessment) {
            return null;
        }
        
        $db = \Core\Application::$app->db;
        
        // Find previous assessment for this learner
        $sql = "SELECT ar.* FROM assessment_results ar
                JOIN assessments a ON a.id = ar.assessment_id
                WHERE a.learner_id = ? AND a.id < ?
                ORDER BY a.created_at DESC
                LIMIT 1";
        
        $previous = $db->fetchOne($sql, [
            $assessment->learner_id,
            $assessment->id
        ]);
        
        if (!$previous) {
            return null;
        }
        
        return [
            'accuracy_change' => $this->accuracy_rate - $previous['accuracy_rate'],
            'wpm_change' => $this->words_per_minute - $previous['words_per_minute'],
            'fluency_change' => ($this->fluency_score ?? 0) - ($previous['fluency_score'] ?? 0),
            'level_changed' => $this->reading_level !== $previous['reading_level'],
            'previous_level' => $previous['reading_level']
        ];
    }
}
