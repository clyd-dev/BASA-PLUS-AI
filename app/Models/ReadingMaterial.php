<?php

/**
 * ReadingMaterial Model
 * 
 * Represents grade-level reading passages for assessment.
 */

namespace App\Models;

use Core\Model;

class ReadingMaterial extends Model
{
    protected static string $table = 'reading_materials';
    
    protected array $fillable = [
        'title',
        'content',
        'language',
        'grade_level',
        'difficulty',
        'word_count',
        'category',
        'source',
        'audio_guide',
        'image',
        'is_active'
    ];

    // Language constants
    const LANG_ENGLISH = 'en';
    const LANG_FILIPINO = 'fil';
    const LANG_HILIGAYNON = 'hil';

    // Difficulty levels
    const DIFFICULTY_EASY = 'easy';
    const DIFFICULTY_MEDIUM = 'medium';
    const DIFFICULTY_HARD = 'hard';

    // Categories
    const CATEGORY_NARRATIVE = 'narrative';
    const CATEGORY_EXPOSITORY = 'expository';
    const CATEGORY_POETRY = 'poetry';
    const CATEGORY_DIALOGUE = 'dialogue';

    /**
     * Get language display name
     */
    public function getLanguageName(): string
    {
        $languages = [
            'en' => 'English',
            'fil' => 'Filipino',
            'hil' => 'Hiligaynon'
        ];
        
        return $languages[$this->language] ?? 'Unknown';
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
     * Get difficulty display name
     */
    public function getDifficultyName(): string
    {
        return ucfirst($this->difficulty ?? 'medium');
    }

    /**
     * Get category display name
     */
    public function getCategoryName(): string
    {
        return ucfirst($this->category ?? 'narrative');
    }

    /**
     * Get word array from content
     */
    public function getWords(): array
    {
        return preg_split('/\s+/', trim($this->content), -1, PREG_SPLIT_NO_EMPTY);
    }

    /**
     * Calculate word count
     */
    public function calculateWordCount(): int
    {
        return count($this->getWords());
    }

    /**
     * Get sentences
     */
    public function getSentences(): array
    {
        return preg_split('/[.!?]+/', trim($this->content), -1, PREG_SPLIT_NO_EMPTY);
    }

    /**
     * Update word count
     */
    public function updateWordCount(): void
    {
        $this->word_count = $this->calculateWordCount();
        $this->save();
    }

    /**
     * Check if audio guide exists
     */
    public function hasAudioGuide(): bool
    {
        return $this->audio_guide && file_exists(storage_path('audio/guides/' . $this->audio_guide));
    }

    /**
     * Get audio guide URL
     */
    public function getAudioGuideUrl(): ?string
    {
        if (!$this->hasAudioGuide()) {
            return null;
        }
        return '/storage/audio/guides/' . $this->audio_guide;
    }

    /**
     * Check if image exists
     */
    public function hasImage(): bool
    {
        return $this->image && file_exists(public_path('images/materials/' . $this->image));
    }

    /**
     * Get image URL
     */
    public function getImageUrl(): ?string
    {
        if (!$this->hasImage()) {
            return null;
        }
        return '/images/materials/' . $this->image;
    }

    /**
     * Get materials by filters
     */
    public static function filter(array $filters): array
    {
        $query = self::query();
        
        if (isset($filters['language'])) {
            $query->where('language', $filters['language']);
        }
        
        if (isset($filters['grade_level'])) {
            $query->where('grade_level', $filters['grade_level']);
        }
        
        if (isset($filters['difficulty'])) {
            $query->where('difficulty', $filters['difficulty']);
        }
        
        if (isset($filters['category'])) {
            $query->where('category', $filters['category']);
        }
        
        $query->where('is_active', 1);
        $query->orderBy('grade_level', 'ASC');
        $query->orderBy('title', 'ASC');
        
        return $query->get();
    }

    /**
     * Get random material for practice
     */
    public static function getRandom(string $language, int $gradeLevel): ?self
    {
        $materials = self::filter([
            'language' => $language,
            'grade_level' => $gradeLevel
        ]);
        
        if (empty($materials)) {
            // Try adjacent grade levels
            $materials = self::filter([
                'language' => $language,
                'grade_level' => max(1, $gradeLevel - 1)
            ]);
        }
        
        if (empty($materials)) {
            return null;
        }
        
        return $materials[array_rand($materials)];
    }

    /**
     * Get excerpt (first N words)
     */
    public function getExcerpt(int $words = 30): string
    {
        $wordArray = $this->getWords();
        $excerpt = implode(' ', array_slice($wordArray, 0, $words));
        
        if (count($wordArray) > $words) {
            $excerpt .= '...';
        }
        
        return $excerpt;
    }

    /**
     * Get estimated reading time in seconds
     */
    public function getEstimatedReadingTime(int $wpm = 100): int
    {
        return (int) ceil(($this->word_count / $wpm) * 60);
    }

    /**
     * Get usage statistics
     */
    public function getUsageStats(): array
    {
        $db = \Core\Application::$app->db;
        
        $timesUsed = $db->fetchColumn(
            "SELECT COUNT(*) FROM assessments WHERE material_id = ?",
            [$this->id]
        );
        
        $avgAccuracy = $db->fetchColumn(
            "SELECT AVG(ar.accuracy_rate) 
             FROM assessment_results ar
             JOIN assessments a ON a.id = ar.assessment_id
             WHERE a.material_id = ?",
            [$this->id]
        );
        
        return [
            'times_used' => (int) $timesUsed,
            'average_accuracy' => round((float) $avgAccuracy, 1)
        ];
    }

    /**
     * Create from file
     */
    public static function createFromFile(string $filePath, array $metadata): ?self
    {
        if (!file_exists($filePath)) {
            return null;
        }
        
        $content = file_get_contents($filePath);
        
        $material = new self([
            'title' => $metadata['title'] ?? basename($filePath, '.txt'),
            'content' => trim($content),
            'language' => $metadata['language'] ?? 'en',
            'grade_level' => $metadata['grade_level'] ?? 1,
            'difficulty' => $metadata['difficulty'] ?? 'medium',
            'category' => $metadata['category'] ?? 'narrative',
            'source' => $metadata['source'] ?? null,
            'is_active' => 1
        ]);
        
        $material->word_count = $material->calculateWordCount();
        $material->save();
        
        return $material;
    }
}
