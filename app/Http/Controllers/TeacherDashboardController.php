<?php

namespace App\Http\Controllers;

use App\Models\AppNotification;
use App\Models\Assignment;
use App\Models\Kelas;
use App\Models\LearningMaterial;
use App\Services\HandwritingAiService;
use App\Services\LiteracyProgressService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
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
        $progress = $progressService->summary(null, $gradeFilter);

        $assignments = Assignment::query()
            ->when($gradeFilter, fn ($q) => $q->where('tingkat_kelas', $gradeFilter))
            ->latest()
            ->get();

        $materials = LearningMaterial::query()
            ->when($gradeFilter, fn ($q) => $q->where('tingkat_kelas', $gradeFilter))
            ->orderBy('urutan')
            ->get();

        $kelasList = Kelas::query()->orderBy('tingkat_kelas')->get();

        return view('teacher.dashboard', [
            'dbConnected' => $dbConnected,
            'dbName' => $dbName,
            'aiStatus' => $aiService->status(),
            'progress' => $progress,
            'assignments' => $assignments,
            'materials' => $materials,
            'kelasList' => $kelasList,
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

        $kelas = Kelas::query()->where('tingkat_kelas', $validated['grade_level'])->first();
        $dueDate = ! empty($validated['due_date']) ? Carbon::parse($validated['due_date']) : null;
        $status = ($dueDate && $dueDate->isPast() && ! $dueDate->isToday())
            ? 'terlambat'
            : 'belum_dikerjakan';

        $assignment = Assignment::create([
            'kelas_id' => $kelas?->id,
            'guru_id' => $request->user()->id,
            'tingkat_kelas' => $validated['grade_level'],
            'judul' => $validated['title'],
            'deskripsi' => $validated['description'] ?? null,
            'huruf_target' => $validated['target_letters'] ?? null,
            'jenis_modul' => $validated['module_type'],
            'jumlah_target' => $validated['target_count'],
            'jumlah_selesai' => 0,
            'batas_waktu' => $dueDate,
            'status' => $status,
        ]);

        AppNotification::create([
            'tugas_kelas_id' => $assignment->id,
            'penerima' => 'semua',
            'jenis' => 'tugas_baru',
            'judul' => "📌 Tugas Baru Kelas {$assignment->tingkat_kelas}: {$assignment->judul}",
            'pesan' => "{$request->user()->nama} menambahkan tugas baru ({$assignment->jumlah_target} latihan). Yuk kerjakan di Mode Kelas!",
            'sudah_dibaca' => false,
            'terkirim_fcm' => false,
        ]);

        return redirect()->route('guru.dashboard')->with('success', "Tugas \"{$assignment->judul}\" berhasil dibuat dan notifikasi terkirim!");
    }

    public function destroyAssignment(Assignment $assignment): RedirectResponse
    {
        $title = $assignment->judul;
        $assignment->delete();

        return redirect()->route('guru.dashboard')->with('success', "Tugas \"{$title}\" berhasil dihapus.");
    }

    public function sendReminder(Assignment $assignment, Request $request): RedirectResponse
    {
        AppNotification::create([
            'tugas_kelas_id' => $assignment->id,
            'penerima' => 'semua',
            'jenis' => 'pengingat',
            'judul' => "⏰ Pengingat Tugas: {$assignment->judul}",
            'pesan' => "{$request->user()->nama} mengingatkan: ayo selesaikan \"{$assignment->judul}\" ({$assignment->jumlah_selesai} dari {$assignment->jumlah_target})!",
            'sudah_dibaca' => false,
            'terkirim_fcm' => false,
        ]);

        return redirect()->route('guru.dashboard')->with('success', "Pengingat untuk tugas \"{$assignment->judul}\" berhasil dikirim!");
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
        $maxOrder = (int) LearningMaterial::max('urutan');

        LearningMaterial::create([
            'tingkat_kelas' => $validated['grade_level'],
            'kategori' => $validated['category'],
            'huruf' => $letter,
            'judul' => "Huruf {$letter} — {$validated['content_text']}",
            'teks_materi' => $validated['content_text'],
            'cara_baca' => $validated['phonetic_hint'] ?? $validated['content_text'],
            'contoh_kalimat' => $validated['example_sentence'] ?? null,
            'urutan' => $maxOrder + 1,
        ]);

        return redirect()->route('guru.dashboard')->with('success', "Materi \"{$validated['content_text']}\" berhasil ditambahkan!");
    }

    public function destroyMaterial(LearningMaterial $material): RedirectResponse
    {
        $title = $material->judul;
        $material->delete();

        return redirect()->route('guru.dashboard')->with('success', "Materi \"{$title}\" berhasil dihapus.");
    }
}
