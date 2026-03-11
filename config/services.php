<?php

/**
 * BASA-PLUS-AI External Services Configuration
 */

return [
    // OpenAI API Configuration (for Whisper Speech-to-Text)
    'openai' => [
        'api_key' => env('OPENAI_API_KEY', ''),
        'api_url' => 'https://api.openai.com/v1',
        'model' => 'whisper-1',
        'timeout' => 60,
    ],
    
    // Google Cloud Speech-to-Text (alternative)
    'google_speech' => [
        'credentials_path' => env('GOOGLE_APPLICATION_CREDENTIALS', ''),
        'project_id' => env('GOOGLE_PROJECT_ID', ''),
        'languages' => [
            'en' => 'en-PH',
            'fil' => 'fil-PH',
            'hil' => 'fil-PH' // Hiligaynon uses Filipino model
        ],
    ],
    
    // Python ML API Service
    'ml_api' => [
        'url' => env('ML_API_URL', 'http://localhost:5000'),
        'enabled' => env('ML_API_ENABLED', true),
        'timeout' => 30,
        'endpoints' => [
            'classify' => '/api/classify',
            'analyze' => '/api/analyze',
            'health' => '/api/health',
        ],
    ],
    
    // Email Service
    'mail' => [
        'host' => env('MAIL_HOST', 'smtp.gmail.com'),
        'port' => env('MAIL_PORT', 587),
        'username' => env('MAIL_USERNAME', ''),
        'password' => env('MAIL_PASSWORD', ''),
        'encryption' => 'tls',
        'from' => [
            'address' => env('MAIL_FROM_ADDRESS', 'noreply@basa-plus-ai.com'),
            'name' => env('MAIL_FROM_NAME', 'BASA-PLUS-AI'),
        ],
    ],
];
