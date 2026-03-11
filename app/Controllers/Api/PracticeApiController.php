<?php

/**
 * PracticeApiController
 * 
 * API endpoints for practice sessions.
 */

namespace App\Controllers\Api;

use Core\Controller;
use Core\Application;
use App\Models\PracticeSession;
use App\Models\User;

class PracticeApiController extends Controller
{
    /**
     * List available practice activities
     */
    public function activities(): string
    {
        $user = $this->getApiUser();
        if (!$user) return $this->error('Unauthenticated', 401);

        $activities = [
            [
                'id' => 'phonemic_awareness',
                'name' => 'Phonemic Awareness',
                'description' => 'Practice identifying and manipulating individual sounds in words.',
                'icon' => 'ear',
                'categories' => [
                    'sound_matching' => 'Sound Matching',
                    'rhyming' => 'Rhyming Words',
                    'syllable_counting' => 'Syllable Counting',
                    'phoneme_blending' => 'Phoneme Blending'
                ]
            ],
            [
                'id' => 'sight_words',
                'name' => 'Sight Words',
                'description' => 'Practice recognizing common sight words by grade level.',
                'icon' => 'eye',
                'categories' => [
                    'pre_primer' => 'Pre-Primer',
                    'primer' => 'Primer',
                    'grade_1' => 'Grade 1',
                    'grade_2' => 'Grade 2',
                    'grade_3' => 'Grade 3'
                ]
            ],
            [
                'id' => 'guided_reading',
                'name' => 'Guided Reading',
                'description' => 'Practice reading passages with adjustable font size and pacing.',
                'icon' => 'book',
                'categories' => [
                    'narrative' => 'Narrative',
                    'informational' => 'Informational',
                    'literary' => 'Literary',
                    'poetry' => 'Poetry'
                ]
            ],
            [
                'id' => 'fluency',
                'name' => 'Oral Reading Fluency',
                'description' => 'Practice reading aloud to improve speed and expression.',
                'icon' => 'mic',
                'categories' => [
                    'timed_reading' => 'Timed Reading',
                    'repeated_reading' => 'Repeated Reading',
                    'echo_reading' => 'Echo Reading'
                ]
            ]
        ];

        return $this->success(['activities' => $activities]);
    }

    /**
     * Start a practice session
     */
    public function startSession(): string
    {
        $user = $this->getApiUser();
        if (!$user) return $this->error('Unauthenticated', 401);

        $errors = $this->validateApi([
            'learner_id' => 'required',
            'activity_type' => 'required'
        ]);

        if ($errors) {
            return $this->error('Validation failed', 422, $errors);
        }

        $session = PracticeSession::create([
            'learner_id' => $this->input('learner_id'),
            'activity_type' => $this->input('activity_type'),
            'activity_category' => $this->input('activity_category'),
            'language' => $this->input('language', 'english'),
            'status' => 'in_progress',
            'started_at' => date('Y-m-d H:i:s'),
            'started_by' => $user->getId()
        ]);

        return $this->json([
            'success' => true,
            'message' => 'Practice session started',
            'data' => [
                'session_id' => $session->id,
                'activity_type' => $session->activity_type,
                'status' => 'in_progress'
            ]
        ], 201);
    }

    /**
     * Complete a practice session
     */
    public function completeSession(string $id): string
    {
        $user = $this->getApiUser();
        if (!$user) return $this->error('Unauthenticated', 401);

        $session = PracticeSession::find($id);
        if (!$session) {
            return $this->error('Practice session not found', 404);
        }

        $session->status = 'completed';
        $session->completed_at = date('Y-m-d H:i:s');
        $session->score = $this->input('score');
        $session->items_completed = $this->input('items_completed');
        $session->items_correct = $this->input('items_correct');
        $session->notes = $this->input('notes');

        // Calculate duration
        if ($session->started_at) {
            $started = strtotime($session->started_at);
            $session->duration_seconds = time() - $started;
        }

        $session->save();

        return $this->success([
            'session_id' => $session->id,
            'status' => 'completed',
            'score' => $session->score,
            'duration_seconds' => $session->duration_seconds
        ], 'Practice session completed');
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
