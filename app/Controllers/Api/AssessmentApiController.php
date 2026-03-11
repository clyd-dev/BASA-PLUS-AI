<?php

/**
 * AssessmentApiController
 * 
 * API endpoints for assessments: create, upload audio, analyze, get results.
 */

namespace App\Controllers\Api;

use Core\Controller;
use Core\Application;
use App\Models\Assessment;
use App\Models\AssessmentResult;
use App\Models\Learner;
use App\Models\ReadingMaterial;
use App\Models\User;
use App\Services\SpeechToTextService;
use App\Services\ReadingAnalyzerService;
use App\Services\MLClassificationService;
use App\Services\InterventionRecommenderService;

class AssessmentApiController extends Controller
{
    /**
     * List assessments
     */
    public function index(): string
    {
        $user = $this->getApiUser();
        if (!$user) return $this->error('Unauthenticated', 401);

        $db = Application::$app->db;

        $assessments = $db->fetchAll(
            "SELECT a.*, l.first_name, l.last_name, rm.title as material_title
             FROM assessments a
             JOIN learners l ON l.id = a.learner_id
             LEFT JOIN reading_materials rm ON rm.id = a.material_id
             WHERE a.administered_by = ?
             ORDER BY a.created_at DESC
             LIMIT 50",
            [$user->getId()]
        );

        return $this->success(['assessments' => $assessments]);
    }

    /**
     * Create a new assessment session
     */
    public function store(): string
    {
        $user = $this->getApiUser();
        if (!$user) return $this->error('Unauthenticated', 401);

        $errors = $this->validateApi([
            'learner_id' => 'required',
            'material_id' => 'required'
        ]);

        if ($errors) {
            return $this->error('Validation failed', 422, $errors);
        }

        $learner = Learner::find($this->input('learner_id'));
        if (!$learner) {
            return $this->error('Learner not found', 404);
        }

        $material = ReadingMaterial::find($this->input('material_id'));
        if (!$material) {
            return $this->error('Reading material not found', 404);
        }

        $assessment = Assessment::create([
            'learner_id' => $learner->id,
            'material_id' => $material->id,
            'administered_by' => $user->getId(),
            'language' => $this->input('language', $material->language),
            'status' => 'pending',
            'assessment_type' => $this->input('assessment_type', 'oral_reading'),
            'created_at' => date('Y-m-d H:i:s')
        ]);

        return $this->json([
            'success' => true,
            'message' => 'Assessment session created',
            'data' => [
                'assessment_id' => $assessment->id,
                'learner' => $learner->getFullName(),
                'material' => $material->title,
                'status' => 'pending'
            ]
        ], 201);
    }

    /**
     * Show assessment details
     */
    public function show(string $id): string
    {
        $user = $this->getApiUser();
        if (!$user) return $this->error('Unauthenticated', 401);

        $assessment = Assessment::find($id);
        if (!$assessment) {
            return $this->error('Assessment not found', 404);
        }

        $learner = Learner::find($assessment->learner_id);
        $material = ReadingMaterial::find($assessment->material_id);

        return $this->success([
            'assessment' => [
                'id' => $assessment->id,
                'status' => $assessment->status,
                'language' => $assessment->language,
                'assessment_type' => $assessment->assessment_type,
                'created_at' => $assessment->created_at
            ],
            'learner' => $learner ? [
                'id' => $learner->id,
                'name' => $learner->getFullName()
            ] : null,
            'material' => $material ? [
                'id' => $material->id,
                'title' => $material->title,
                'content' => $material->content,
                'word_count' => $material->word_count
            ] : null
        ]);
    }

    /**
     * Upload audio recording for assessment
     */
    public function uploadAudio(string $id): string
    {
        $user = $this->getApiUser();
        if (!$user) return $this->error('Unauthenticated', 401);

        $assessment = Assessment::find($id);
        if (!$assessment) {
            return $this->error('Assessment not found', 404);
        }

        $audioFile = $this->file('audio');
        if (!$audioFile || $audioFile['error'] !== UPLOAD_ERR_OK) {
            return $this->error('Audio file is required', 422);
        }

        // Store the audio file
        $filePath = $this->storeFile('audio', 'audio', 'assessment_' . $id . '_' . time() . '.webm');
        if (!$filePath) {
            return $this->error('Failed to store audio file', 500);
        }

        $assessment->audio_file_path = $filePath;
        $assessment->status = 'audio_uploaded';
        $assessment->save();

        return $this->success([
            'assessment_id' => $id,
            'audio_path' => $filePath,
            'status' => 'audio_uploaded'
        ], 'Audio uploaded successfully');
    }

    /**
     * Analyze assessment (STT + text comparison + ML classification)
     */
    public function analyze(string $id): string
    {
        $user = $this->getApiUser();
        if (!$user) return $this->error('Unauthenticated', 401);

        $assessment = Assessment::find($id);
        if (!$assessment) {
            return $this->error('Assessment not found', 404);
        }

        $material = ReadingMaterial::find($assessment->material_id);
        if (!$material) {
            return $this->error('Associated material not found', 404);
        }

        // Step 1: Speech-to-Text
        $sttService = new SpeechToTextService();
        $audioPath = Application::$app->storagePath($assessment->audio_file_path ?? '');
        $language = $assessment->language ?? 'english';
        $transcription = $sttService->transcribe($audioPath, $language);

        if (!$transcription['success']) {
            return $this->error('Transcription failed: ' . ($transcription['error'] ?? 'Unknown error'), 500);
        }

        $transcribedText = $transcription['text'];
        $duration = $transcription['duration'] ?? 0;

        // Step 2: Reading Analysis
        $analyzer = new ReadingAnalyzerService();
        $analysis = $analyzer->analyze($material->content, $transcribedText, $duration);

        // Step 3: ML Classification
        $mlService = new MLClassificationService();
        $classification = $mlService->classify([
            'accuracy_rate' => $analysis['accuracy_rate'],
            'words_per_minute' => $analysis['words_per_minute'],
            'error_count' => $analysis['error_count'],
            'substitution_count' => $analysis['substitutions'],
            'omission_count' => $analysis['omissions'],
            'insertion_count' => $analysis['insertions'],
            'self_correction_count' => $analysis['self_corrections'] ?? 0
        ]);

        // Step 4: Determine reading level (Phil-IRI)
        $accuracyRate = $analysis['accuracy_rate'];
        $readingLevel = 'frustration';
        if ($accuracyRate >= 97) {
            $readingLevel = 'independent';
        } elseif ($accuracyRate >= 90) {
            $readingLevel = 'instructional';
        }

        // Step 5: Save results
        $result = AssessmentResult::create([
            'assessment_id' => $assessment->id,
            'transcribed_text' => $transcribedText,
            'accuracy_rate' => $analysis['accuracy_rate'],
            'words_per_minute' => $analysis['words_per_minute'],
            'reading_level' => $readingLevel,
            'error_count' => $analysis['error_count'],
            'substitution_count' => $analysis['substitutions'],
            'omission_count' => $analysis['omissions'],
            'insertion_count' => $analysis['insertions'],
            'self_correction_count' => $analysis['self_corrections'] ?? 0,
            'primary_weakness' => $classification['primary_weakness'] ?? null,
            'weakness_confidence' => $classification['confidence'] ?? null,
            'ml_classification_data' => json_encode($classification),
            'word_comparison_data' => json_encode($analysis['word_comparison'] ?? []),
            'duration_seconds' => $duration,
            'created_at' => date('Y-m-d H:i:s')
        ]);

        // Update assessment status
        $assessment->status = 'completed';
        $assessment->completed_at = date('Y-m-d H:i:s');
        $assessment->save();

        // Update learner reading level
        $learner = Learner::find($assessment->learner_id);
        if ($learner) {
            $learner->reading_level = $readingLevel;
            $learner->save();
        }

        // Step 6: Get intervention recommendations
        $recommender = new InterventionRecommenderService();
        $recommendations = $recommender->recommend(
            $classification['primary_weakness'] ?? 1,
            $readingLevel,
            $learner->grade_level ?? 1
        );

        return $this->success([
            'result_id' => $result->id,
            'transcription' => $transcribedText,
            'accuracy_rate' => $analysis['accuracy_rate'],
            'words_per_minute' => $analysis['words_per_minute'],
            'reading_level' => $readingLevel,
            'errors' => [
                'total' => $analysis['error_count'],
                'substitutions' => $analysis['substitutions'],
                'omissions' => $analysis['omissions'],
                'insertions' => $analysis['insertions']
            ],
            'classification' => $classification,
            'recommendations' => $recommendations
        ], 'Analysis completed successfully');
    }

    /**
     * Get assessment results
     */
    public function results(string $id): string
    {
        $user = $this->getApiUser();
        if (!$user) return $this->error('Unauthenticated', 401);

        $assessment = Assessment::find($id);
        if (!$assessment) {
            return $this->error('Assessment not found', 404);
        }

        $db = Application::$app->db;
        $result = $db->fetchOne(
            "SELECT * FROM assessment_results WHERE assessment_id = ? ORDER BY created_at DESC LIMIT 1",
            [$id]
        );

        if (!$result) {
            return $this->error('No results found for this assessment', 404);
        }

        return $this->success([
            'assessment_id' => $id,
            'result' => $result
        ]);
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
