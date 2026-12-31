<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Konfigurasi Layanan AI Pengenalan Tulisan Tangan
    |--------------------------------------------------------------------------
    | Arsitektur:
    | Laravel 13 -> REST API -> Python FastAPI -> OpenCV -> Vision Transformer (ViT)
    */
    'enabled' => filter_var(env('AI_SERVICE_ENABLED', true), FILTER_VALIDATE_BOOLEAN),

    'service_url' => env('AI_SERVICE_URL', 'http://127.0.0.1:8001'),

    'timeout' => (int) env('AI_SERVICE_TIMEOUT', 10),

    'architecture' => [
        'client' => 'Laravel 13 (REST API Client)',
        'server' => 'Python FastAPI',
        'preprocessing' => 'OpenCV',
        'model' => 'Vision Transformer (ViT)',
    ],
];
