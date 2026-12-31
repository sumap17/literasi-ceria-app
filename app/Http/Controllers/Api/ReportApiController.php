<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\PracticeLog;
use App\Services\LiteracyProgressService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ReportApiController extends Controller
{
    public function summary(Request $request, LiteracyProgressService $progressService): JsonResponse
    {
        $module = $request->filled('module') ? (string) $request->input('module') : null;
        $grade = $request->filled('grade') && is_numeric($request->input('grade'))
            ? (int) $request->input('grade')
            : null;

        $recent = PracticeLog::query()
            ->when($module, fn ($q) => $q->where('module_type', $module))
            ->when($grade, fn ($q) => $q->where('grade_level', $grade))
            ->latest('practiced_at')
            ->limit(15)
            ->get();

        return response()->json([
            'status' => 'ok',
            'filters' => [
                'module' => $module,
                'grade' => $grade,
            ],
            'summary' => $progressService->summary($module, $grade),
            'recent_logs' => $recent,
        ]);
    }
}
