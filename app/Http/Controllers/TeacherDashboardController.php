<?php

namespace App\Http\Controllers;

use App\Models\AppNotification;
use App\Models\Assignment;
use App\Models\LearningMaterial;
use App\Services\HandwritingAiService;
use App\Services\LiteracyProgressService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Throwable;

class TeacherDashboardController extends Controller
{
    public function index(
        Request $request,
        HandwritingAiService $aiService,
        LiteracyProgressService $progressService
    ): View {
        $dbConnected = false;
        $dbName = (string) config('database.connections.mysql.database');

        try {
            DB::connection()->getPdo();
            $dbConnected = true;
        } catch (Throwable) {
            $dbConnected = false;
        }

        $gradeFilter = $request->filled('grade') ? (int) $request->input('grade') : null;
        $assignments = Assignment::query()
            ->when($gradeFilter, fn ($q) => $q->where('grade_level', $gradeFilter))
            ->latest()
            ->get();

        $materials = LearningMaterial::query()
            ->when($gradeFilter, fn ($q) => $q->where('grade_level', $gradeFilter))
            ->orderBy('order_index')
            ->get();

        return view('teacher.dashboard', [
            'dbConnected' => $dbConnected,
            'dbName' => $dbName,
            'aiStatus' => $aiService->status(),
            'progress' => $progressService->summary(null, $gradeFilter),
            'assignments' => $assignments,
            'materials' => $materials,
            'gradeFilter' => $gradeFilter,
        ]);
    }

    public function storeAssignment(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:120'],
            'grade_level' => ['required', 'integer', 'min:1', 'max:6'],
            'target_letters' => ['nullable', 'string', 'max:40'],
            'module_type' => ['required', 'in:semua,membaca,menulis,game'],
            'target_count' => ['required', 'integer', 'min:1', 'max:20'],
            'due_date' => ['nullable', 'date'],
            'description' => ['nullable', 'string', 'max:300'],
        ], [
            'title.required' => 'Judul tugas wajib diisi.',
        ]);

        $assignment = Assignment::create([
            'teacher_id' => $request->user()->id,
            'grade_level' => $validated['grade_level'],
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'target_letters' => $validated['target_letters'] ?? null,
            'module_type' => $validated['module_type'],
            'target_count' => $validated['target_count'],
            'completed_count' => 0,
            'due_date' => $validated['due_date'] ?? null,
            'status' => 'aktif',
        ]);

        AppNotification::create([
            'assignment_id' => $assignment->id,
            'type' => 'tugas_baru',
            'title' => "📌 Tugas Baru Kelas {$assignment->grade_level}: {$assignment->title}",
            'message' => "{$request->user()->name} menambahkan tugas baru ({$assignment->target_count} latihan). Yuk kerjakan di Mode Kelas!",
            'is_read' => false,
        ]);

        return redirect()->route('guru.dashboard')->with('success', "Tugas \"{$assignment->title}\" berhasil dibuat dan notifikasi terkirim!");
    }

    public function destroyAssignment(Assignment $assignment): RedirectResponse
    {
        $title = $assignment->title;
        $assignment->delete();

        return redirect()->route('guru.dashboard')->with('success', "Tugas \"{$title}\" berhasil dihapus.");
    }

    public function sendReminder(Assignment $assignment, Request $request): RedirectResponse
    {
        AppNotification::create([
            'assignment_id' => $assignment->id,
            'type' => 'pengingat',
            'title' => "⏰ Pengingat Tugas: {$assignment->title}",
            'message' => "{$request->user()->name} mengingatkan: ayo selesaikan \"{$assignment->title}\" ({$assignment->completed_count} dari {$assignment->target_count})!",
            'is_read' => false,
        ]);

        return redirect()->route('guru.dashboard')->with('success', "Pengingat untuk tugas \"{$assignment->title}\" berhasil dikirim!");
    }

    public function storeMaterial(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'grade_level' => ['required', 'integer', 'min:1', 'max:6'],
            'category' => ['required', 'in:huruf,suku_kata,kata,kalimat'],
            'letter' => ['required', 'string', 'max:4'],
            'content_text' => ['required', 'string', 'max:100'],
            'phonetic_hint' => ['nullable', 'string', 'max:100'],
            'example_sentence' => ['nullable', 'string', 'max:180'],
        ], [
            'letter.required' => 'Huruf wajib diisi.',
            'content_text.required' => 'Kata/materi wajib diisi.',
        ]);

        $letter = strtoupper(trim($validated['letter']));
        $maxOrder = (int) LearningMaterial::max('order_index');

        LearningMaterial::create([
            'grade_level' => $validated['grade_level'],
            'category' => $validated['category'],
            'letter' => $letter,
            'title' => "Huruf {$letter} — {$validated['content_text']}",
            'content_text' => $validated['content_text'],
            'phonetic_hint' => $validated['phonetic_hint'] ?? $validated['content_text'],
            'example_sentence' => $validated['example_sentence'] ?? null,
            'order_index' => $maxOrder + 1,
        ]);

        return redirect()->route('guru.dashboard')->with('success', "Materi \"{$validated['content_text']}\" berhasil ditambahkan!");
    }

    public function destroyMaterial(LearningMaterial $material): RedirectResponse
    {
        $title = $material->title;
        $material->delete();

        return redirect()->route('guru.dashboard')->with('success', "Materi \"{$title}\" berhasil dihapus.");
    }
}
