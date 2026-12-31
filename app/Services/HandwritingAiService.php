<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Throwable;

/**
 * Klien REST API menuju layanan AI Python (FastAPI + OpenCV + Vision Transformer).
 *
 * Arsitektur:
 * Laravel 13 -> REST API -> Python FastAPI -> OpenCV -> Vision Transformer (ViT)
 */
class HandwritingAiService
{
    public function status(): array
    {
        $baseUrl = rtrim((string) config('ai.service_url'), '/');
        $enabled = (bool) config('ai.enabled', true);

        $connected = false;
        $modelLoaded = false;
        $valAccuracy = null;

        if ($enabled && $baseUrl !== '') {
            try {
                $response = Http::timeout(2)->acceptJson()->get("{$baseUrl}/health");
                if ($response->successful()) {
                    $payload = $response->json();
                    $connected = ($payload['status'] ?? null) === 'ok';
                    $modelLoaded = (bool) ($payload['model_loaded'] ?? false);
                    $valAccuracy = $payload['val_accuracy_percent'] ?? null;
                }
            } catch (Throwable) {
                $connected = false;
            }
        }

        if ($connected && $modelLoaded) {
            $accText = $valAccuracy !== null ? " · akurasi validasi {$valAccuracy}%" : '';
            $label = "Aktif & Terhubung (OpenCV + Vision Transformer / ViT{$accText})";
        } elseif ($connected) {
            $label = 'FastAPI berjalan, namun bobot model ViT belum dimuat (jalankan train_vit.py)';
        } else {
            $label = 'Belum terhubung (jalankan server Python FastAPI di ' . $baseUrl . ')';
        }

        return [
            'terhubung' => $connected && $modelLoaded,
            'server_aktif' => $connected,
            'model_loaded' => $modelLoaded,
            'val_accuracy_percent' => $valAccuracy,
            'status_label' => $label,
            'endpoint_terencana' => "{$baseUrl}/api/predict-handwriting",
            'arsitektur' => config('ai.architecture'),
        ];
    }

    /**
     * Kirim gambar kanvas (PNG base64) ke FastAPI -> OpenCV -> Vision Transformer (ViT).
     */
    public function predict(string $imageBase64, string $targetHuruf): array
    {
        $baseUrl = rtrim((string) config('ai.service_url'), '/');
        $timeout = max(2, (int) config('ai.timeout', 10));

        if (! (bool) config('ai.enabled', true) || $baseUrl === '') {
            return [
                'service_available' => false,
                'model_loaded' => false,
                'message' => 'Layanan AI dinonaktifkan pada konfigurasi (AI_SERVICE_ENABLED=false).',
            ];
        }

        try {
            $response = Http::timeout($timeout)
                ->acceptJson()
                ->post("{$baseUrl}/api/predict-handwriting", [
                    'image_base64' => $imageBase64,
                    'target_huruf' => strtoupper(trim($targetHuruf)),
                ]);

            if (! $response->successful()) {
                return [
                    'service_available' => false,
                    'model_loaded' => false,
                    'message' => 'Layanan AI mengembalikan status HTTP ' . $response->status() . '.',
                ];
            }

            $data = $response->json();

            return [
                'service_available' => true,
                'model_loaded' => (bool) ($data['model_loaded'] ?? false),
                'predicted_char' => $data['predicted_char'] ?? null,
                'target_huruf' => $data['target_huruf'] ?? strtoupper(trim($targetHuruf)),
                'confidence' => (float) ($data['confidence'] ?? 0),
                'confidence_percent' => (float) ($data['confidence_percent'] ?? round(((float) ($data['confidence'] ?? 0)) * 100, 1)),
                'top_predictions' => $data['top_predictions'] ?? [],
                'is_correct' => (bool) ($data['is_correct'] ?? false),
                'is_empty_canvas' => (bool) ($data['is_empty_canvas'] ?? false),
                'feedback' => (string) ($data['feedback'] ?? 'Hasil pemeriksaan AI diterima.'),
                'pipeline' => (string) ($data['pipeline'] ?? 'OpenCV + Vision Transformer (ViT)'),
            ];
        } catch (Throwable) {
            return [
                'service_available' => false,
                'model_loaded' => false,
                'message' => "Layanan AI Python FastAPI belum berjalan di {$baseUrl}. Jalankan uvicorn main:app --port 8001.",
            ];
        }
    }
}
