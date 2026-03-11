<?php

/**
 * SpeechApiController
 * 
 * API endpoints for speech-to-text functionality.
 */

namespace App\Controllers\Api;

use Core\Controller;
use Core\Application;
use App\Models\User;
use App\Services\SpeechToTextService;

class SpeechApiController extends Controller
{
    /**
     * Transcribe uploaded audio
     */
    public function transcribe(): string
    {
        $user = $this->getApiUser();
        if (!$user) return $this->error('Unauthenticated', 401);

        $audioFile = $this->file('audio');
        if (!$audioFile || $audioFile['error'] !== UPLOAD_ERR_OK) {
            return $this->error('Audio file is required', 422);
        }

        $language = $this->input('language', 'english');

        // Store temporarily
        $filePath = $this->storeFile('audio', 'audio', 'stt_' . time() . '_' . uniqid() . '.webm');
        if (!$filePath) {
            return $this->error('Failed to store audio file', 500);
        }

        $fullPath = Application::$app->storagePath($filePath);

        // Transcribe
        $sttService = new SpeechToTextService();
        $result = $sttService->transcribe($fullPath, $language);

        if (!$result['success']) {
            return $this->error('Transcription failed: ' . ($result['error'] ?? 'Unknown error'), 500);
        }

        return $this->success([
            'text' => $result['text'],
            'language' => $language,
            'duration' => $result['duration'] ?? null,
            'confidence' => $result['confidence'] ?? null,
            'mode' => $result['mode'] ?? 'api'
        ], 'Transcription completed');
    }

    /**
     * Get supported languages
     */
    public function languages(): string
    {
        $user = $this->getApiUser();
        if (!$user) return $this->error('Unauthenticated', 401);

        $languages = [
            [
                'code' => 'english',
                'name' => 'English',
                'whisper_code' => 'en',
                'supported' => true
            ],
            [
                'code' => 'filipino',
                'name' => 'Filipino (Tagalog)',
                'whisper_code' => 'tl',
                'supported' => true
            ],
            [
                'code' => 'hiligaynon',
                'name' => 'Hiligaynon',
                'whisper_code' => 'hil',
                'supported' => true,
                'note' => 'Limited Whisper support; may use Filipino model as fallback'
            ]
        ];

        return $this->success(['languages' => $languages]);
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
