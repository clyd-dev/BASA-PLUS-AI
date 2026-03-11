<?php

/**
 * AssessmentController
 * 
 * Handles reading assessment workflows.
 */

namespace App\Controllers;

use Core\Controller;
use App\Models\Assessment;
use App\Models\Learner;
use App\Models\ReadingMaterial;
use App\Models\AssessmentResult;
use App\Services\SpeechToTextService;
use App\Services\ReadingAnalyzerService;
use App\Services\InterventionRecommenderService;

class AssessmentController extends Controller
{
    /**
     * List assessments
     */
    public function index(): string
    {
        $this->requireAuth();
        
        $assessments = Assessment::getForUser($this->user()->getId(), 50);
        
        return $this->render('assessment.index', [
            'assessments' => $assessments
        ]);
    }

    /**
     * Create new assessment - select learner
     */
    public function create(): string
    {
        $this->requireAuth();
        
        $learners = $this->user()->getLearners();
        
        return $this->render('assessment.create', [
            'learners' => $learners
        ]);
    }

    /**
     * Start assessment - select material and record
     */
    public function start(string $learnerId): string
    {
        $this->requireAuth();
        
        $learner = Learner::find($learnerId);
        
        if (!$learner) {
            $this->flash('error', 'Learner not found.');
            $this->redirect('/assessments/new');
        }
        
        // Get materials appropriate for learner's grade
        $materials = ReadingMaterial::filter([
            'grade_level' => $learner->grade_level
        ]);
        
        // Also get materials from adjacent grades
        $easierMaterials = ReadingMaterial::filter([
            'grade_level' => max(1, $learner->grade_level - 1)
        ]);
        
        return $this->render('assessment.start', [
            'learner' => $learner,
            'materials' => $materials,
            'easierMaterials' => $easierMaterials,
            'languages' => [
                'en' => 'English',
                'fil' => 'Filipino',
                'hil' => 'Hiligaynon'
            ]
        ]);
    }

    /**
     * Store new assessment (create record before recording)
     */
    public function store(): string
    {
        $this->requireAuth();
        
        $this->validate([
            'learner_id' => 'required',
            'material_id' => 'required'
        ]);
        
        $material = ReadingMaterial::find($this->input('material_id'));
        
        if (!$material) {
            return $this->error('Reading material not found.');
        }
        
        $assessment = Assessment::create([
            'learner_id' => $this->input('learner_id'),
            'material_id' => $this->input('material_id'),
            'assessor_id' => $this->user()->getId(),
            'language' => $material->language,
            'status' => Assessment::STATUS_PENDING
        ]);
        
        if ($this->isAjax()) {
            return $this->success([
                'assessment_id' => $assessment->id,
                'material' => [
                    'title' => $material->title,
                    'content' => $material->content,
                    'word_count' => $material->word_count
                ]
            ], 'Assessment created. Ready to record.');
        }
        
        $this->redirect("/assessments/{$assessment->id}");
        return '';
    }

    /**
     * Show assessment recording interface
     */
    public function show(string $id): string
    {
        $this->requireAuth();
        
        $assessment = Assessment::find($id);
        
        if (!$assessment) {
            $this->flash('error', 'Assessment not found.');
            $this->redirect('/assessments');
        }
        
        $learner = $assessment->getLearner();
        $material = $assessment->getMaterial();
        
        return $this->render('assessment.show', [
            'assessment' => $assessment,
            'learner' => $learner,
            'material' => $material
        ]);
    }

    /**
     * Upload audio recording
     */
    public function uploadAudio(string $id): string
    {
        $this->requireAuth();
        
        $assessment = Assessment::find($id);
        
        if (!$assessment) {
            return $this->error('Assessment not found.', 404);
        }
        
        if (!$this->request->hasFile('audio')) {
            return $this->error('No audio file uploaded.');
        }
        
        $audioFile = $this->file('audio');
        
        // Validate file type
        $allowedTypes = ['audio/mp3', 'audio/mpeg', 'audio/wav', 'audio/webm', 'audio/ogg'];
        if (!in_array($audioFile['type'], $allowedTypes)) {
            return $this->error('Invalid audio file type.');
        }
        
        // Generate unique filename
        $extension = pathinfo($audioFile['name'], PATHINFO_EXTENSION) ?: 'webm';
        $filename = "assessment_{$id}_" . time() . ".{$extension}";
        
        // Save file
        $storagePath = storage_path('audio');
        if (!is_dir($storagePath)) {
            mkdir($storagePath, 0755, true);
        }
        
        $filePath = $storagePath . '/' . $filename;
        
        if (!move_uploaded_file($audioFile['tmp_name'], $filePath)) {
            return $this->error('Failed to save audio file.');
        }
        
        // Update assessment
        $assessment->audio_file = $filename;
        $assessment->status = Assessment::STATUS_RECORDING;
        $assessment->save();
        
        return $this->success([
            'audio_file' => $filename
        ], 'Audio uploaded successfully.');
    }

    /**
     * Analyze assessment (trigger AI processing)
     */
    public function analyze(string $id): string
    {
        $this->requireAuth();
        
        $assessment = Assessment::find($id);
        
        if (!$assessment) {
            return $this->error('Assessment not found.', 404);
        }
        
        if (!$assessment->hasAudio()) {
            return $this->error('No audio recording found.');
        }
        
        $assessment->updateStatus(Assessment::STATUS_PROCESSING);
        
        try {
            // Step 1: Transcribe audio using Speech-to-Text
            $sttService = new SpeechToTextService();
            $transcription = $sttService->transcribe(
                $assessment->getAudioPath(),
                $assessment->language
            );
            
            $assessment->setTranscription($transcription);
            
            // Step 2: Analyze reading performance
            $material = $assessment->getMaterial();
            $analyzer = new ReadingAnalyzerService();
            
            $analysis = $analyzer->analyze(
                $transcription,
                $material->content,
                $transcription['duration'] ?? 60
            );
            
            // Step 3: Create assessment result
            $result = $assessment->createResult($analysis);
            
            // Step 4: Get intervention recommendations
            $learner = $assessment->getLearner();
            $recommender = new InterventionRecommenderService();
            $recommendations = $recommender->getRecommendations($result, $learner);
            
            return $this->success([
                'result' => $result->toArray(),
                'recommendations' => $recommendations,
                'redirect_url' => "/assessments/{$id}/results"
            ], 'Analysis complete!');
            
        } catch (\Exception $e) {
            $assessment->markFailed($e->getMessage());
            return $this->error('Analysis failed: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Show assessment results
     */
    public function results(string $id): string
    {
        $this->requireAuth();
        
        $assessment = Assessment::find($id);
        
        if (!$assessment) {
            $this->flash('error', 'Assessment not found.');
            $this->redirect('/assessments');
        }
        
        $result = $assessment->getResult();
        
        if (!$result) {
            $this->flash('error', 'Assessment results not available yet.');
            $this->redirect("/assessments/{$id}");
        }
        
        $learner = $assessment->getLearner();
        $material = $assessment->getMaterial();
        
        // Get recommended interventions
        $recommendations = $assessment->getRecommendedInterventions();
        
        // Get comparison with previous assessment
        $comparison = $result->getComparisonWithPrevious();
        
        return $this->render('assessment.results', [
            'assessment' => $assessment,
            'result' => $result,
            'learner' => $learner,
            'material' => $material,
            'recommendations' => $recommendations,
            'comparison' => $comparison,
            'readingLevelInfo' => $result->getReadingLevelInfo(),
            'errorBreakdown' => $result->getErrorBreakdown(),
            'skillScores' => $result->getSkillScores()
        ]);
    }
}
