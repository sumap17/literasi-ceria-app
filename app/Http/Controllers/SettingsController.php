<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use App\Models\Sekolah;
use App\Services\HandwritingAiService;
use App\Services\LiteracyProgressService;
use Illuminate\View\View;

class SettingsController extends Controller
{
    /**
     * Halaman Pengaturan ramah anak & orang tua (PRD Bagian 3.1).
     */
    public function index(HandwritingAiService $aiService, LiteracyProgressService $progressService): View
    {
        return view('pages.pengaturan', [
            'progress' => $progressService->summary(),
            'aiStatus' => $aiService->status(),
            'sekolah' => Sekolah::query()->first(),
            'kelasList' => Kelas::query()->orderBy('tingkat_kelas')->get(),
        ]);
    }
}
