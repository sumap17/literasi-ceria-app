<?php

namespace App\Http\Controllers;

use App\Models\Assignment;
use App\Models\LearningMaterial;
use App\Services\LiteracyProgressService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(Request $request, LiteracyProgressService $progressService): View
    {
        return $this->renderHome($request, $progressService, 'kelas');
    }

    public function renderHome(Request $request, LiteracyProgressService $progressService, string $mode): View
    {
        $grade = $request->filled('grade') && is_numeric($request->input('grade'))
            ? max(1, min(6, (int) $request->input('grade')))
            : null;

        $assignments = Assignment::query()
            ->with('teacher:id,name,school_name')
            ->when($grade, fn ($q) => $q->where('grade_level', $grade))
            ->orderByRaw("CASE WHEN status = 'aktif' THEN 0 ELSE 1 END")
            ->orderBy('due_date')
            ->get();

        $activeAssignment = $assignments->first();
        $materialsCount = LearningMaterial::query()
            ->when($grade, fn ($q) => $q->where('grade_level', $grade))
            ->count();

        return view('home', [
            'activeMode' => $mode,
            'selectedGrade' => $grade,
            'assignments' => $assignments,
            'activeAssignment' => $activeAssignment,
            'materialsCount' => $materialsCount,
            'progress' => $progressService->summary(),
        ]);
    }
}
