<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Konfigurasi Layanan AI Pengenalan Tulisan Tangan (Tahap Berikutnya)
    |--------------------------------------------------------------------------
    | Arsitektur yang direncanakan:
    | Laravel -> REST API -> Python FastAPI -> OpenCV -> Vision Transformer (ViT)
    |
    | Pada tahap instalasi & fondasi awal ini, layanan AI belum diaktifkan.
    */
    'enabled' => false,

    'service_url' => env('AI_SERVICE_URL', 'http://127.0.0.1:8001'),

    'timeout' => (int) env('AI_SERVICE_TIMEOUT', 10),

    'architecture' => [
        'client' => 'Laravel 13 (REST API Client)',
        'server' => 'Python FastAPI',
        'preprocessing' => 'OpenCV',
        'model' => 'Vision Transformer (ViT)',
    ],
];
