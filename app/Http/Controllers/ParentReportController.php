<?php

namespace App\Http\Controllers;

use App\Models\AppNotification;
use App\Models\Assignment;
use App\Models\Kelas;
use App\Models\PracticeLog;
use App\Services\LiteracyProgressService;
use Illuminate\View\View;

class ParentReportController extends Controller
{
    /**
     * Halaman Laporan Khusus Orang Tua (View-Only) via token kelas (PRD FR-03).
     */
    public function show(string $token, LiteracyProgressService $progressService): View
    {
        $kelas = Kelas::query()
            ->with(['sekolah', 'guru:id,nama,email'])
            ->where('token_orang_tua', $token)
            ->firstOrFail();

        $progress = $progressService->summary(null, $kelas->tingkat_kelas);

        $assignments = Assignment::query()
            ->where('tingkat_kelas', $kelas->tingkat_kelas)
            ->orderBy('batas_waktu')
            ->get();

        $recentLogs = PracticeLog::query()
            ->where('tingkat_kelas', $kelas->tingkat_kelas)
            ->latest('waktu_latihan')
            ->limit(10)
            ->get();

        $notifications = AppNotification::query()
            ->whereIn('penerima', ['semua', 'orang_tua', 'siswa'])
            ->latest()
            ->limit(6)
            ->get();

        return view('pages.orang-tua', [
            'kelas' => $kelas,
            'progress' => $progress,
            'assignments' => $assignments,
            'recentLogs' => $recentLogs,
            'notifications' => $notifications,
        ]);
    }
}
