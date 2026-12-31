<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\PracticeLog;
use App\Services\LiteracyProgressService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PracticeApiController extends Controller
{
    public function store(Request $request, LiteracyProgressService $progressService): JsonResponse
    {
        $validated = $request->validate([
            'materi_belajar_id' => ['nullable', 'integer', 'exists:materi_belajar,id'],
            'tugas_kelas_id' => ['nullable', 'integer', 'exists:tugas_kelas,id'],
            'mode_belajar' => ['nullable', 'in:kelas,bebas'],
            'tingkat_kelas' => ['nullable', 'integer', 'min:1', 'max:6'],
            'jenis_modul' => ['required', 'in:membaca,menulis,game'],
            'jenis_game' => ['nullable', 'in:tangkap_huruf,susun_kata,pasangkan,tebak_awal'],
            'nilai_target' => ['required', 'string', 'max:120'],
            'jawaban_siswa' => ['nullable', 'string', 'max:120'],
            'skor_kepercayaan' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'apakah_benar' => ['required', 'boolean'],
        ]);

        $isCorrect = (bool) $validated['apakah_benar'];
        $stars = $isCorrect ? 1 : 0;
        $feedback = $isCorrect
            ? "Hebat! Jawaban untuk \"{$validated['nilai_target']}\" sudah tepat!"
            : 'Sedikit lagi! Coba dengarkan contohnya dan ulangi ya, kamu pasti bisa!';

        $log = PracticeLog::create([
            'materi_belajar_id' => $validated['materi_belajar_id'] ?? null,
            'tugas_kelas_id' => $validated['tugas_kelas_id'] ?? null,
            'mode_belajar' => $validated['mode_belajar'] ?? 'bebas',
            'tingkat_kelas' => $validated['tingkat_kelas'] ?? 1,
            'jenis_modul' => $validated['jenis_modul'],
            'jenis_game' => $validated['jenis_game'] ?? null,
            'nilai_target' => $validated['nilai_target'],
            'jawaban_siswa' => $validated['jawaban_siswa'] ?? $validated['nilai_target'],
            'skor_kepercayaan' => $validated['skor_kepercayaan'] ?? null,
            'apakah_benar' => $isCorrect,
            'bintang_didapat' => $stars,
            'pesan_umpan_balik' => $feedback,
            'waktu_latihan' => now(),
        ]);

        if ($isCorrect) {
            $progressService->recordAssignmentProgress(
                $log->tugas_kelas_id,
                $log->jenis_modul,
                $log->tingkat_kelas
            );
        }

        return response()->json([
            'status' => 'ok',
            'apakah_benar' => $isCorrect,
            'headline' => $isCorrect ? 'Hebat!' : 'Sedikit lagi!',
            'feedback' => $feedback,
            'bintang_didapat' => $stars,
            'log_id' => $log->id,
            'progress' => $progressService->summary(),
        ], 201);
    }
}
