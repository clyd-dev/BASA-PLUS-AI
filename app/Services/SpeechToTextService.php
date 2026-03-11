<?php

/**
 * SpeechToTextService
 * 
 * Handles audio transcription using OpenAI Whisper API.
 * This is the core AI component for converting oral reading to text.
 */

namespace App\Services;

class SpeechToTextService
{
    protected string $apiKey;
    protected string $apiUrl;
    protected int $timeout;

    public function __construct()
    {
        $config = config('services.openai', []);
        $this->apiKey = $config['api_key'] ?? env('OPENAI_API_KEY', '');
        $this->apiUrl = $config['api_url'] ?? 'https://api.openai.com/v1';
        $this->timeout = $config['timeout'] ?? 60;
    }

    /**
     * Transcribe audio file to text
     * 
     * @param string $audioPath Full path to audio file
     * @param string $language Language code (en, fil, hil)
     * @return array Transcription result with text and metadata
     */
    public function transcribe(string $audioPath, string $language = 'en'): array
    {
        if (!file_exists($audioPath)) {
            throw new \Exception("Audio file not found: {$audioPath}");
        }

        // If API key is not configured, use mock transcription for development
        if (empty($this->apiKey)) {
            return $this->mockTranscribe($audioPath, $language);
        }

        return $this->callWhisperApi($audioPath, $language);
    }

    /**
     * Call OpenAI Whisper API
     */
    protected function callWhisperApi(string $audioPath, string $language): array
    {
        $languageMap = [
            'en' => 'en',
            'fil' => 'tl', // Tagalog
            'hil' => 'tl'  // Hiligaynon uses Tagalog model
        ];

        $curl = curl_init();

        $postFields = [
            'file' => new \CURLFile($audioPath),
            'model' => 'whisper-1',
            'language' => $languageMap[$language] ?? 'en',
            'response_format' => 'verbose_json',
            'timestamp_granularities' => ['word']
        ];

        curl_setopt_array($curl, [
            CURLOPT_URL => $this->apiUrl . '/audio/transcriptions',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => $this->timeout,
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => $postFields,
            CURLOPT_HTTPHEADER => [
                'Authorization: Bearer ' . $this->apiKey,
            ],
        ]);

        $response = curl_exec($curl);
        $httpCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);
        $error = curl_error($curl);
        curl_close($curl);

        if ($error) {
            throw new \Exception("API request failed: {$error}");
        }

        if ($httpCode !== 200) {
            $errorData = json_decode($response, true);
            $errorMessage = $errorData['error']['message'] ?? 'Unknown API error';
            throw new \Exception("API error ({$httpCode}): {$errorMessage}");
        }

        $data = json_decode($response, true);

        return $this->formatWhisperResponse($data);
    }

    /**
     * Format Whisper API response to standard format
     */
    protected function formatWhisperResponse(array $data): array
    {
        $words = [];
        
        if (isset($data['words'])) {
            foreach ($data['words'] as $word) {
                $words[] = [
                    'word' => $word['word'],
                    'start' => $word['start'],
                    'end' => $word['end'],
                    'confidence' => 1.0 // Whisper doesn't provide word-level confidence
                ];
            }
        }

        return [
            'text' => $data['text'] ?? '',
            'words' => $words,
            'language' => $data['language'] ?? 'en',
            'duration' => $data['duration'] ?? 0,
            'segments' => $data['segments'] ?? [],
            'raw_response' => $data
        ];
    }

    /**
     * Mock transcription for development/testing
     * Returns simulated transcription based on audio file duration
     */
    protected function mockTranscribe(string $audioPath, string $language): array
    {
        // Get audio duration (simplified - in production use getID3 or similar)
        $fileSize = filesize($audioPath);
        $estimatedDuration = $fileSize / 16000; // Rough estimate for audio

        // Mock transcription text based on language
        $mockTexts = [
            'en' => 'I have a dog his name is Max Max is brown he has a long tail Max likes to run he runs in the park I play with Max we play catch Max catches the ball he brings it back to me I love my dog Max',
            'fil' => 'Ako ay may pusa ang pangalan niya ay Muning si Muning ay puti mahaba ang buntot niya mahilig siyang matulog natutulog siya sa ilalim ng mesa pinapakain ko siya binibigyan ko siya ng gatas mahal ko ang pusa ko',
            'hil' => 'May ido ako ang ngalan niya Max si Max kayumanggi mahaba ang ikog niya gusto ni Max magdalagan nagadalagan siya sa park nagahambal ako kay Max nagahampang kami catch ginakuha ni Max ang bola ginabalik niya ini sa akon palangga ko ang ido ko'
        ];

        $text = $mockTexts[$language] ?? $mockTexts['en'];
        $words = explode(' ', $text);
        
        $wordData = [];
        $timePerWord = $estimatedDuration / count($words);
        $currentTime = 0;

        foreach ($words as $word) {
            $wordData[] = [
                'word' => $word,
                'start' => round($currentTime, 2),
                'end' => round($currentTime + $timePerWord, 2),
                'confidence' => rand(85, 99) / 100
            ];
            $currentTime += $timePerWord;
        }

        return [
            'text' => $text,
            'words' => $wordData,
            'language' => $language,
            'duration' => round($estimatedDuration, 2),
            'segments' => [],
            'is_mock' => true
        ];
    }

    /**
     * Get supported languages
     */
    public function getSupportedLanguages(): array
    {
        return [
            'en' => [
                'code' => 'en',
                'name' => 'English',
                'whisper_code' => 'en'
            ],
            'fil' => [
                'code' => 'fil',
                'name' => 'Filipino (Tagalog)',
                'whisper_code' => 'tl'
            ],
            'hil' => [
                'code' => 'hil',
                'name' => 'Hiligaynon',
                'whisper_code' => 'tl'
            ]
        ];
    }

    /**
     * Validate audio file before processing
     */
    public function validateAudioFile(string $audioPath): array
    {
        $errors = [];

        if (!file_exists($audioPath)) {
            $errors[] = 'Audio file not found';
            return $errors;
        }

        $fileSize = filesize($audioPath);
        $maxSize = 25 * 1024 * 1024; // 25MB (Whisper limit)

        if ($fileSize > $maxSize) {
            $errors[] = 'Audio file too large (max 25MB)';
        }

        $extension = strtolower(pathinfo($audioPath, PATHINFO_EXTENSION));
        $allowedExtensions = ['mp3', 'mp4', 'mpeg', 'mpga', 'm4a', 'wav', 'webm', 'ogg'];

        if (!in_array($extension, $allowedExtensions)) {
            $errors[] = 'Unsupported audio format';
        }

        return $errors;
    }

    /**
     * Check if API is configured and reachable
     */
    public function healthCheck(): array
    {
        if (empty($this->apiKey)) {
            return [
                'status' => 'warning',
                'message' => 'API key not configured (using mock mode)',
                'mock_mode' => true
            ];
        }

        try {
            $curl = curl_init();
            curl_setopt_array($curl, [
                CURLOPT_URL => $this->apiUrl . '/models',
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_TIMEOUT => 10,
                CURLOPT_HTTPHEADER => [
                    'Authorization: Bearer ' . $this->apiKey,
                ],
            ]);

            $response = curl_exec($curl);
            $httpCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);
            curl_close($curl);

            if ($httpCode === 200) {
                return [
                    'status' => 'ok',
                    'message' => 'OpenAI API is reachable',
                    'mock_mode' => false
                ];
            }

            return [
                'status' => 'error',
                'message' => "API returned status {$httpCode}",
                'mock_mode' => false
            ];

        } catch (\Exception $e) {
            return [
                'status' => 'error',
                'message' => $e->getMessage(),
                'mock_mode' => false
            ];
        }
    }
}
