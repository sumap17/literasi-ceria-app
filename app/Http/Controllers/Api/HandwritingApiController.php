<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\PracticeLog;
use App\Services\HandwritingAiService;
use App\Services\LiteracyProgressService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class HandwritingApiController extends Controller
{
    public function status(HandwritingAiService $aiService): JsonResponse
    {
        return response()->json([
            'status' => 'ok',
            'ai' => $aiService->status(),
        ]);
    }

    /**
     * Terima gambar kanvas PNG base64 dari modul Menulis, teruskan ke
     * Python FastAPI -> OpenCV -> Vision Transformer (ViT), lalu simpan hasilnya ke MySQL.
     */
    public function predict(
        Request $request,
        HandwritingAiService $aiService,
        LiteracyProgressService $progressService
    ): JsonResponse {
        $validated = $request->validate([
            'image_base64' => ['required', 'string', 'min:30'],
            'target_huruf' => ['required', 'string', 'max:5'],
            'materi_belajar_id' => ['nullable', 'integer', 'exists:materi_belajar,id'],
            'tugas_kelas_id' => ['nullable', 'integer', 'exists:tugas_kelas,id'],
            'mode_belajar' => ['nullable', 'in:kelas,bebas'],
            'tingkat_kelas' => ['nullable', 'integer', 'min:1', 'max:6'],
        ]);

        $targetHuruf = strtoupper(trim($validated['target_huruf']));
        $result = $aiService->predict($validated['image_base64'], $targetHuruf);

        if (! ($result['service_available'] ?? false)) {
            return response()->json([
                'status' => 'service_unavailable',
                'model_loaded' => false,
                'headline' => 'Layanan AI Belum Aktif',
                'feedback' => $result['message'] ?? 'Layanan Python FastAPI belum berjalan.',
            ], 503);
        }

        if ($result['is_empty_canvas'] ?? false) {
            return response()->json([
                'status' => 'ok',
                'is_empty_canvas' => true,
                'apakah_benar' => false,
                'headline' => 'Sedikit lagi!',
                'feedback' => $result['feedback'],
                'predicted_char' => null,
                'confidence_percent' => 0,
                'top_predictions' => [],
                'bintang_didapat' => 0,
                'model_loaded' => (bool) ($result['model_loaded'] ?? false),
                'pipeline' => $result['pipeline'] ?? 'OpenCV + Vision Transformer (ViT)',
                'progress' => $progressService->summary(),
            ], 200);
        }

        if (! ($result['model_loaded'] ?? false)) {
            return response()->json([
                'status' => 'model_not_loaded',
                'model_loaded' => false,
                'headline' => 'Model ViT Belum Dimuat',
                'feedback' => $result['feedback'] ?? 'Jalankan train_vit.py untuk melatih model ViT.',
            ], 503);
        }

        $isCorrect = (bool) $result['is_correct'];
        $stars = $isCorrect ? 1 : 0;

        $log = PracticeLog::create([
            'materi_belajar_id' => $validated['materi_belajar_id'] ?? null,
            'tugas_kelas_id' => $validated['tugas_kelas_id'] ?? null,
            'mode_belajar' => $validated['mode_belajar'] ?? 'kelas',
            'tingkat_kelas' => $validated['tingkat_kelas'] ?? 1,
            'jenis_modul' => 'menulis',
            'nilai_target' => $targetHuruf,
            'jawaban_siswa' => $result['predicted_char'] ?? '?',
            'skor_kepercayaan' => $result['confidence_percent'],
            'apakah_benar' => $isCorrect,
            'bintang_didapat' => $stars,
            'pesan_umpan_balik' => $result['feedback'],
            'waktu_latihan' => now(),
        ]);

        if ($isCorrect) {
            $progressService->recordAssignmentProgress(
                $log->tugas_kelas_id,
                'menulis',
                $log->tingkat_kelas
            );
        }

        return response()->json([
            'status' => 'ok',
            'is_empty_canvas' => false,
            'apakah_benar' => $isCorrect,
            'headline' => $isCorrect ? 'Hebat!' : 'Sedikit lagi!',
            'feedback' => $result['feedback'],
            'predicted_char' => $result['predicted_char'],
            'target_huruf' => $targetHuruf,
            'confidence' => $result['confidence'],
            'confidence_percent' => $result['confidence_percent'],
            'top_predictions' => $result['top_predictions'],
            'bintang_didapat' => $stars,
            'log_id' => $log->id,
            'model_loaded' => true,
            'pipeline' => $result['pipeline'],
            'progress' => $progressService->summary(),
        ], 201);
    }
}
