<?php

namespace App\Http\Controllers;

use App\Models\Assignment;
use App\Models\LearningMaterial;
use App\Models\Sekolah;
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

        $progress = $progressService->summary();

        $assignments = Assignment::query()
            ->with('teacher:id,nama,nama_sekolah')
            ->when($grade, fn ($q) => $q->where('tingkat_kelas', $grade))
            ->orderByRaw("CASE WHEN status = 'terlambat' THEN 0 WHEN status = 'belum_dikerjakan' THEN 1 ELSE 2 END")
            ->orderBy('batas_waktu')
            ->get();

        $activeAssignment = $assignments->first();
        $materialsCount = LearningMaterial::query()
            ->when($grade, fn ($q) => $q->where('tingkat_kelas', $grade))
            ->count();

        return view('home', [
            'activeMode' => $mode,
            'selectedGrade' => $grade,
            'assignments' => $assignments,
            'activeAssignment' => $activeAssignment,
            'materialsCount' => $materialsCount,
            'sekolah' => Sekolah::query()->first(),
            'progress' => $progress,
        ]);
    }
}
