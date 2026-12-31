<?php

namespace App\Http\Controllers;

use App\Models\Assignment;
use App\Models\LearningMaterial;
use App\Models\PracticeLog;
use App\Services\HandwritingAiService;
use App\Services\LiteracyProgressService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ActivityController extends Controller
{
    public function membaca(Request $request, LiteracyProgressService $progressService): View
    {
        $grade = $request->filled('grade') && is_numeric($request->input('grade'))
            ? (int) $request->input('grade')
            : null;
        $category = $request->filled('category') ? (string) $request->input('category') : null;
        $search = $request->filled('search') ? trim((string) $request->input('search')) : null;

        $materials = LearningMaterial::query()
            ->when($grade, fn ($q) => $q->where('grade_level', $grade))
            ->when($category, fn ($q) => $q->where('category', $category))
            ->when($search, function ($q) use ($search) {
                $q->where(function ($inner) use ($search) {
                    $inner->where('letter', 'like', "%{$search}%")
                        ->orWhere('title', 'like', "%{$search}%")
                        ->orWhere('content_text', 'like', "%{$search}%")
                        ->orWhere('example_sentence', 'like', "%{$search}%");
                });
            })
            ->orderBy('order_index')
            ->get();

        return view('activities.membaca', [
            'materials' => $materials,
            'selectedGrade' => $grade,
            'selectedCategory' => $category,
            'search' => $search,
            'progress' => $progressService->summary(),
            'activeAssignment' => Assignment::query()->where('status', 'aktif')->orderBy('due_date')->first(),
        ]);
    }

    public function menulis(Request $request, HandwritingAiService $aiService, LiteracyProgressService $progressService): View
    {
        $letters = LearningMaterial::query()
            ->orderBy('order_index')
            ->get();

        $selectedLetter = strtoupper((string) $request->input('huruf', 'B'));
        $currentMaterial = $letters->firstWhere('letter', $selectedLetter) ?? $letters->first();

        return view('activities.menulis', [
            'letters' => $letters,
            'currentMaterial' => $currentMaterial,
            'aiStatus' => $aiService->status(),
            'progress' => $progressService->summary(),
            'activeAssignment' => Assignment::query()->where('status', 'aktif')->orderBy('due_date')->first(),
        ]);
    }

    public function game(Request $request, LiteracyProgressService $progressService): View
    {
        $grade = $request->filled('grade') && is_numeric($request->input('grade'))
            ? (int) $request->input('grade')
            : null;

        $materials = LearningMaterial::query()
            ->when($grade, fn ($q) => $q->where('grade_level', $grade))
            ->orderBy('order_index')
            ->get();

        if ($materials->count() < 4) {
            $materials = LearningMaterial::query()->orderBy('order_index')->get();
        }

        return view('activities.game', [
            'materials' => $materials,
            'selectedGrade' => $grade,
            'progress' => $progressService->summary(),
            'activeAssignment' => Assignment::query()->where('status', 'aktif')->orderBy('due_date')->first(),
        ]);
    }

    public function prestasi(LiteracyProgressService $progressService): View
    {
        return view('pages.prestasi', [
            'progress' => $progressService->summary(),
        ]);
    }

    public function laporan(Request $request, LiteracyProgressService $progressService): View
    {
        $module = $request->filled('module') ? (string) $request->input('module') : null;
        $grade = $request->filled('grade') && is_numeric($request->input('grade'))
            ? (int) $request->input('grade')
            : null;

        $recentLogs = PracticeLog::query()
            ->when($module, fn ($q) => $q->where('module_type', $module))
            ->when($grade, fn ($q) => $q->where('grade_level', $grade))
            ->latest('practiced_at')
            ->limit(12)
            ->get();

        $assignments = Assignment::query()
            ->when($grade, fn ($q) => $q->where('grade_level', $grade))
            ->orderBy('due_date')
            ->get();

        return view('pages.laporan', [
            'progress' => $progressService->summary($module, $grade),
            'recentLogs' => $recentLogs,
            'assignments' => $assignments,
            'selectedModule' => $module,
            'selectedGrade' => $grade,
        ]);
    }
}
