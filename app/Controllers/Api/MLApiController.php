<?php

/**
 * MLApiController
 * 
 * API endpoints for ML classification and analysis.
 */

namespace App\Controllers\Api;

use Core\Controller;
use Core\Application;
use App\Models\User;
use App\Services\MLClassificationService;
use App\Services\ReadingAnalyzerService;

class MLApiController extends Controller
{
    /**
     * Classify reading weakness from assessment features
     */
    public function classify(): string
    {
        $user = $this->getApiUser();
        if (!$user) return $this->error('Unauthenticated', 401);

        $errors = $this->validateApi([
            'accuracy_rate' => 'required|numeric',
            'words_per_minute' => 'required|numeric',
            'error_count' => 'required|numeric'
        ]);

        if ($errors) {
            return $this->error('Validation failed', 422, $errors);
        }

        $features = [
            'accuracy_rate' => (float) $this->input('accuracy_rate'),
            'words_per_minute' => (float) $this->input('words_per_minute'),
            'error_count' => (int) $this->input('error_count'),
            'substitution_count' => (int) $this->input('substitution_count', 0),
            'omission_count' => (int) $this->input('omission_count', 0),
            'insertion_count' => (int) $this->input('insertion_count', 0),
            'self_correction_count' => (int) $this->input('self_correction_count', 0)
        ];

        $mlService = new MLClassificationService();
        $result = $mlService->classify($features);

        $weaknessLabels = [
            1 => 'Phonemic Awareness',
            2 => 'Decoding Accuracy',
            3 => 'Oral Reading Fluency',
            4 => 'Reading Comprehension'
        ];

        return $this->success([
            'primary_weakness' => $result['primary_weakness'] ?? null,
            'weakness_label' => $weaknessLabels[$result['primary_weakness'] ?? 0] ?? 'Unknown',
            'confidence' => $result['confidence'] ?? null,
            'probabilities' => $result['probabilities'] ?? null,
            'method' => $result['method'] ?? 'unknown',
            'features_used' => $features
        ], 'Classification completed');
    }

    /**
     * Full text analysis (compare original vs transcribed)
     */
    public function analyze(): string
    {
        $user = $this->getApiUser();
        if (!$user) return $this->error('Unauthenticated', 401);

        $errors = $this->validateApi([
            'original_text' => 'required',
            'transcribed_text' => 'required'
        ]);

        if ($errors) {
            return $this->error('Validation failed', 422, $errors);
        }

        $originalText = $this->input('original_text');
        $transcribedText = $this->input('transcribed_text');
        $duration = (float) $this->input('duration', 60);

        $analyzer = new ReadingAnalyzerService();
        $analysis = $analyzer->analyze($originalText, $transcribedText, $duration);

        // Determine Phil-IRI reading level
        $accuracyRate = $analysis['accuracy_rate'] ?? 0;
        $readingLevel = 'frustration';
        if ($accuracyRate >= 97) {
            $readingLevel = 'independent';
        } elseif ($accuracyRate >= 90) {
            $readingLevel = 'instructional';
        }

        // Also run ML classification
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

        return $this->success([
            'analysis' => $analysis,
            'reading_level' => $readingLevel,
            'classification' => $classification
        ], 'Analysis completed');
    }

    /**
     * ML service health check
     */
    public function health(): string
    {
        $mlService = new MLClassificationService();

        // Try to reach the Python ML API
        $mlApiUrl = config('services.ml_api_url', 'http://localhost:5000');
        $healthy = false;
        $mlStatus = 'unreachable';
        $mode = 'rule_based_fallback';

        try {
            $ch = curl_init($mlApiUrl . '/health');
            curl_setopt_array($ch, [
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_TIMEOUT => 5,
                CURLOPT_CONNECTTIMEOUT => 3
            ]);
            $response = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);

            if ($httpCode === 200) {
                $healthy = true;
                $mlStatus = 'healthy';
                $mode = 'ml_model';
            }
        } catch (\Exception $e) {
            $mlStatus = 'error: ' . $e->getMessage();
        }

        // Check OpenAI API key
        $hasApiKey = !empty(config('services.openai_api_key', ''));

        return $this->success([
            'status' => 'ok',
            'ml_api' => [
                'url' => $mlApiUrl,
                'status' => $mlStatus,
                'healthy' => $healthy,
                'mode' => $mode
            ],
            'speech_to_text' => [
                'provider' => 'OpenAI Whisper',
                'api_key_configured' => $hasApiKey,
                'mode' => $hasApiKey ? 'api' : 'mock'
            ],
            'php_version' => phpversion(),
            'timestamp' => date('c')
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
