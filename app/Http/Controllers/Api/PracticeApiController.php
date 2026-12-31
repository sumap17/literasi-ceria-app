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
            'learning_material_id' => ['nullable', 'integer', 'exists:learning_materials,id'],
            'assignment_id' => ['nullable', 'integer', 'exists:assignments,id'],
            'mode' => ['nullable', 'in:kelas,bebas'],
            'grade_level' => ['nullable', 'integer', 'min:1', 'max:6'],
            'module_type' => ['required', 'in:membaca,menulis,game'],
            'game_type' => ['nullable', 'in:tangkap_huruf,susun_kata,pasangkan,tebak_awal'],
            'target_value' => ['required', 'string', 'max:120'],
            'submitted_value' => ['nullable', 'string', 'max:120'],
            'is_correct' => ['required', 'boolean'],
        ]);

        $isCorrect = (bool) $validated['is_correct'];
        $stars = $isCorrect ? 1 : 0;
        $feedback = $isCorrect
            ? "Hebat! Jawaban untuk \"{$validated['target_value']}\" sudah tepat!"
            : 'Sedikit lagi! Coba dengarkan contohnya dan ulangi ya, kamu pasti bisa!';

        $log = PracticeLog::create([
            'learning_material_id' => $validated['learning_material_id'] ?? null,
            'assignment_id' => $validated['assignment_id'] ?? null,
            'mode' => $validated['mode'] ?? 'bebas',
            'grade_level' => $validated['grade_level'] ?? 1,
            'module_type' => $validated['module_type'],
            'game_type' => $validated['game_type'] ?? null,
            'target_value' => $validated['target_value'],
            'submitted_value' => $validated['submitted_value'] ?? $validated['target_value'],
            'is_correct' => $isCorrect,
            'stars_earned' => $stars,
            'feedback_message' => $feedback,
            'practiced_at' => now(),
        ]);

        if ($isCorrect) {
            $progressService->recordAssignmentProgress(
                $log->assignment_id,
                $log->module_type,
                $log->grade_level
            );
        }

        return response()->json([
            'status' => 'ok',
            'is_correct' => $isCorrect,
            'headline' => $isCorrect ? 'Hebat!' : 'Sedikit lagi!',
            'feedback' => $feedback,
            'stars_earned' => $stars,
            'log_id' => $log->id,
            'progress' => $progressService->summary(),
        ], 201);
    }
}
