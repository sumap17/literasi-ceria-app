<?php

namespace App\Http\Controllers;

use App\Models\Assignment;
use App\Models\Kelas;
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
            ->when($grade, fn ($q) => $q->where('tingkat_kelas', $grade))
            ->when($category, fn ($q) => $q->where('kategori', $category))
            ->when($search, function ($q) use ($search) {
                $q->where(function ($inner) use ($search) {
                    $inner->where('huruf', 'like', "%{$search}%")
                        ->orWhere('judul', 'like', "%{$search}%")
                        ->orWhere('teks_materi', 'like', "%{$search}%")
                        ->orWhere('contoh_kalimat', 'like', "%{$search}%");
                });
            })
            ->orderBy('urutan')
            ->get();

        return view('activities.membaca', [
            'materials' => $materials,
            'selectedGrade' => $grade,
            'selectedCategory' => $category,
            'search' => $search,
            'progress' => $progressService->summary(),
            'activeAssignment' => Assignment::query()
                ->whereIn('status', ['belum_dikerjakan', 'terlambat'])
                ->orderBy('batas_waktu')
                ->first(),
        ]);
    }

    public function menulis(Request $request, HandwritingAiService $aiService, LiteracyProgressService $progressService): View
    {
        $letters = LearningMaterial::query()
            ->orderBy('urutan')
            ->get();

        $selectedLetter = strtoupper((string) $request->input('huruf', 'B'));
        $currentMaterial = $letters->firstWhere('huruf', $selectedLetter) ?? $letters->first();

        return view('activities.menulis', [
            'letters' => $letters,
            'currentMaterial' => $currentMaterial,
            'aiStatus' => $aiService->status(),
            'progress' => $progressService->summary(),
            'activeAssignment' => Assignment::query()
                ->whereIn('status', ['belum_dikerjakan', 'terlambat'])
                ->orderBy('batas_waktu')
                ->first(),
        ]);
    }

    public function game(Request $request, LiteracyProgressService $progressService): View
    {
        $grade = $request->filled('grade') && is_numeric($request->input('grade'))
            ? (int) $request->input('grade')
            : null;

        $materials = LearningMaterial::query()
            ->when($grade, fn ($q) => $q->where('tingkat_kelas', $grade))
            ->orderBy('urutan')
            ->get();

        if ($materials->count() < 4) {
            $materials = LearningMaterial::query()->orderBy('urutan')->get();
        }

        return view('activities.game', [
            'materials' => $materials,
            'selectedGrade' => $grade,
            'progress' => $progressService->summary(),
            'activeAssignment' => Assignment::query()
                ->whereIn('status', ['belum_dikerjakan', 'terlambat'])
                ->orderBy('batas_waktu')
                ->first(),
        ]);
    }

    public function prestasi(LiteracyProgressService $progressService): View
    {
        return view('pages.prestasi', [
            'progress' => $progressService->summary(),
            'leaderboard' => $progressService->classLeaderboard(),
        ]);
    }

    public function laporan(Request $request, LiteracyProgressService $progressService): View
    {
        $module = $request->filled('module') ? (string) $request->input('module') : null;
        $grade = $request->filled('grade') && is_numeric($request->input('grade'))
            ? (int) $request->input('grade')
            : null;

        $progress = $progressService->summary($module, $grade);

        $recentLogs = PracticeLog::query()
            ->when($module, fn ($q) => $q->where('jenis_modul', $module))
            ->when($grade, fn ($q) => $q->where('tingkat_kelas', $grade))
            ->latest('waktu_latihan')
            ->limit(12)
            ->get();

        $assignments = Assignment::query()
            ->when($grade, fn ($q) => $q->where('tingkat_kelas', $grade))
            ->orderBy('batas_waktu')
            ->get();

        $kelasList = Kelas::query()->orderBy('tingkat_kelas')->get();

        return view('pages.laporan', [
            'progress' => $progress,
            'recentLogs' => $recentLogs,
            'assignments' => $assignments,
            'kelasList' => $kelasList,
            'selectedModule' => $module,
            'selectedGrade' => $grade,
        ]);
    }
}
