<?php

/**
 * MLClassificationService
 * 
 * Handles communication with the Python ML API for
 * reading weakness classification.
 */

namespace App\Services;

class MLClassificationService
{
    protected string $apiUrl;
    protected int $timeout;
    protected bool $enabled;

    public function __construct()
    {
        $config = config('services.ml_api', []);
        $this->apiUrl = $config['url'] ?? 'http://localhost:5000';
        $this->timeout = $config['timeout'] ?? 30;
        $this->enabled = $config['enabled'] ?? true;
    }

    /**
     * Classify reading weakness using ML model
     * 
     * @param array $features Analysis features
     * @return array Classification result
     */
    public function classify(array $features): array
    {
        if (!$this->enabled) {
            throw new \Exception('ML service is disabled');
        }

        $endpoint = $this->apiUrl . '/api/classify';

        $response = $this->makeRequest($endpoint, $features);

        return [
            'primary' => $response['primary_weakness'] ?? null,
            'secondary' => $response['secondary_weakness'] ?? null,
            'confidence' => $response['confidence'] ?? 0.5,
            'all_scores' => $response['scores'] ?? []
        ];
    }

    /**
     * Get detailed analysis from ML model
     */
    public function analyze(array $features): array
    {
        if (!$this->enabled) {
            throw new \Exception('ML service is disabled');
        }

        $endpoint = $this->apiUrl . '/api/analyze';

        return $this->makeRequest($endpoint, $features);
    }

    /**
     * Check ML service health
     */
    public function healthCheck(): array
    {
        if (!$this->enabled) {
            return [
                'status' => 'disabled',
                'message' => 'ML service is disabled in configuration'
            ];
        }

        try {
            $endpoint = $this->apiUrl . '/api/health';

            $curl = curl_init();
            curl_setopt_array($curl, [
                CURLOPT_URL => $endpoint,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_TIMEOUT => 5,
            ]);

            $response = curl_exec($curl);
            $httpCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);
            $error = curl_error($curl);
            curl_close($curl);

            if ($error) {
                return [
                    'status' => 'error',
                    'message' => 'Connection failed: ' . $error
                ];
            }

            if ($httpCode === 200) {
                $data = json_decode($response, true);
                return [
                    'status' => 'ok',
                    'message' => 'ML service is running',
                    'model_version' => $data['model_version'] ?? 'unknown'
                ];
            }

            return [
                'status' => 'error',
                'message' => "Service returned HTTP {$httpCode}"
            ];

        } catch (\Exception $e) {
            return [
                'status' => 'error',
                'message' => $e->getMessage()
            ];
        }
    }

    /**
     * Make HTTP request to ML API
     */
    protected function makeRequest(string $url, array $data): array
    {
        $curl = curl_init();

        $jsonData = json_encode($data);

        curl_setopt_array($curl, [
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => $this->timeout,
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => $jsonData,
            CURLOPT_HTTPHEADER => [
                'Content-Type: application/json',
                'Content-Length: ' . strlen($jsonData)
            ],
        ]);

        $response = curl_exec($curl);
        $httpCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);
        $error = curl_error($curl);
        curl_close($curl);

        if ($error) {
            throw new \Exception("ML API request failed: {$error}");
        }

        if ($httpCode !== 200) {
            throw new \Exception("ML API error: HTTP {$httpCode}");
        }

        $result = json_decode($response, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            throw new \Exception("Invalid JSON response from ML API");
        }

        return $result;
    }

    /**
     * Train model with new data (admin function)
     */
    public function submitTrainingData(array $assessmentData, int $correctLabel): bool
    {
        if (!$this->enabled) {
            return false;
        }

        try {
            $endpoint = $this->apiUrl . '/api/training-data';
            
            $data = [
                'features' => $assessmentData,
                'label' => $correctLabel
            ];

            $this->makeRequest($endpoint, $data);
            return true;

        } catch (\Exception $e) {
            error_log("Failed to submit training data: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Get model information
     */
    public function getModelInfo(): array
    {
        try {
            $endpoint = $this->apiUrl . '/api/model-info';

            $curl = curl_init();
            curl_setopt_array($curl, [
                CURLOPT_URL => $endpoint,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_TIMEOUT => 5,
            ]);

            $response = curl_exec($curl);
            $httpCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);
            curl_close($curl);

            if ($httpCode === 200) {
                return json_decode($response, true) ?? [];
            }

            return [];

        } catch (\Exception $e) {
            return [];
        }
    }
}
