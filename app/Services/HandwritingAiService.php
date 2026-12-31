<?php

namespace App\Services;

/**
 * Fondasi integrasi REST API menuju layanan AI Python.
 *
 * Arsitektur terencana:
 * Laravel -> REST API -> Python FastAPI -> OpenCV -> Vision Transformer (ViT)
 *
 * Catatan:
 * Pada tahap instalasi awal, layanan AI belum diimplementasikan.
 * Kelas ini tidak menghasilkan prediksi palsu.
 */
class HandwritingAiService
{
    public function status(): array
    {
        return [
            'terhubung' => false,
            'status_label' => 'Belum terhubung (menunggu layanan Python FastAPI + OpenCV + ViT)',
            'endpoint_terencana' => rtrim((string) config('ai.service_url'), '/') . '/api/predict-handwriting',
            'arsitektur' => config('ai.architecture'),
        ];
    }
}
