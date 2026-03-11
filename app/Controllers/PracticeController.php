<?php

/**
 * PracticeController
 * 
 * Handles the Practice Center for learners.
 */

namespace App\Controllers;

use Core\Controller;
use App\Models\Learner;
use App\Models\ReadingMaterial;
use App\Models\PracticeSession;

class PracticeController extends Controller
{
    /**
     * Practice center home
     */
    public function index(): string
    {
        $this->requireAuth();

        $learners = $this->user()->getLearners();

        return $this->render('practice.index', [
            'pageTitle' => 'Practice Center',
            'learners' => $learners
        ]);
    }

    /**
     * Phonemic awareness practice
     */
    public function phonemic(): string
    {
        $this->requireAuth();

        $learners = $this->user()->getLearners();

        // Sample phonemic activities
        $activities = [
            [
                'name' => 'Sound Matching',
                'description' => 'Match words that start with the same sound.',
                'difficulty' => 'easy',
                'icon' => 'bi-volume-up'
            ],
            [
                'name' => 'Syllable Counting',
                'description' => 'Count the number of syllables in each word.',
                'difficulty' => 'easy',
                'icon' => 'bi-hash'
            ],
            [
                'name' => 'Rhyming Words',
                'description' => 'Identify words that rhyme with the given word.',
                'difficulty' => 'medium',
                'icon' => 'bi-music-note'
            ],
            [
                'name' => 'Sound Blending',
                'description' => 'Blend individual sounds to form a word.',
                'difficulty' => 'hard',
                'icon' => 'bi-puzzle'
            ]
        ];

        return $this->render('practice.phonemic', [
            'pageTitle' => 'Phonemic Awareness Practice',
            'learners' => $learners,
            'activities' => $activities
        ]);
    }

    /**
     * Sight words practice
     */
    public function sightWords(): string
    {
        $this->requireAuth();

        $learners = $this->user()->getLearners();

        // Dolch sight words by grade
        $sightWords = [
            1 => ['the', 'and', 'is', 'it', 'to', 'in', 'he', 'was', 'said', 'his',
                  'that', 'she', 'for', 'on', 'are', 'but', 'they', 'had', 'at', 'him'],
            2 => ['about', 'after', 'again', 'an', 'any', 'as', 'ask', 'by', 'could', 'every',
                  'fly', 'from', 'give', 'going', 'has', 'her', 'how', 'just', 'know', 'let'],
            3 => ['always', 'around', 'because', 'been', 'before', 'best', 'both', 'buy', 'call', 'cold',
                  'does', 'don\'t', 'fast', 'first', 'five', 'found', 'gave', 'goes', 'green', 'its']
        ];

        return $this->render('practice.sight-words', [
            'pageTitle' => 'Sight Words Practice',
            'learners' => $learners,
            'sightWords' => $sightWords
        ]);
    }

    /**
     * Guided reading practice
     */
    public function guidedReading(): string
    {
        $this->requireAuth();

        $learners = $this->user()->getLearners();
        $gradeLevel = (int) $this->input('grade', 1);
        $language = $this->input('language', 'en');

        $materials = ReadingMaterial::filter([
            'language' => $language,
            'grade_level' => $gradeLevel
        ]);

        return $this->render('practice.guided-reading', [
            'pageTitle' => 'Guided Reading Practice',
            'learners' => $learners,
            'materials' => $materials,
            'selectedGrade' => $gradeLevel,
            'selectedLanguage' => $language
        ]);
    }

    /**
     * Complete a practice session
     */
    public function complete(): string
    {
        $this->requireAuth();

        $this->validate([
            'learner_id' => 'required',
            'session_type' => 'required'
        ]);

        $session = PracticeSession::create([
            'learner_id' => (int) $this->input('learner_id'),
            'material_id' => $this->input('material_id') ?: null,
            'session_type' => $this->input('session_type'),
            'score' => $this->input('score') ? (float) $this->input('score') : null,
            'time_spent' => (int) $this->input('time_spent', 0),
            'details' => $this->input('details') ? json_encode($this->input('details')) : null,
            'completed_at' => now()
        ]);

        if ($this->isAjax()) {
            return $this->success([
                'session_id' => $session->id
            ], 'Practice session completed!');
        }

        $this->flash('success', 'Practice session completed!');
        $this->redirect('/practice');
        return '';
    }
}
