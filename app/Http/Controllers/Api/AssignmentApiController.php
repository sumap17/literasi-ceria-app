<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Assignment;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AssignmentApiController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Assignment::query()
            ->with('teacher:id,name,school_name')
            ->orderByRaw("CASE WHEN status = 'aktif' THEN 0 ELSE 1 END")
            ->orderBy('due_date');

        if ($request->filled('grade') && is_numeric($request->input('grade'))) {
            $query->where('grade_level', (int) $request->input('grade'));
        }

        if ($request->filled('status')) {
            $query->where('status', (string) $request->input('status'));
        }

        $assignments = $query->get()->map(fn (Assignment $a) => [
            'id' => $a->id,
            'grade_level' => $a->grade_level,
            'title' => $a->title,
            'description' => $a->description,
            'target_letters' => $a->target_letters,
            'module_type' => $a->module_type,
            'target_count' => $a->target_count,
            'completed_count' => $a->completed_count,
            'progress_percent' => $a->progressPercent(),
            'due_date' => $a->due_date?->toDateString(),
            'status' => $a->status,
            'is_overdue' => $a->isOverdue(),
            'teacher_name' => $a->teacher?->name,
        ]);

        return response()->json([
            'status' => 'ok',
            'total' => $assignments->count(),
            'data' => $assignments,
        ]);
    }
}
