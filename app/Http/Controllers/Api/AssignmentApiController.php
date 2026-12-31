<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Assignment;
use App\Services\LiteracyProgressService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AssignmentApiController extends Controller
{
    public function index(Request $request, LiteracyProgressService $progressService): JsonResponse
    {
        $progressService->syncOverdueAssignments();

        $query = Assignment::query()
            ->with('teacher:id,nama,nama_sekolah')
            ->orderByRaw("CASE WHEN status = 'terlambat' THEN 0 WHEN status = 'belum_dikerjakan' THEN 1 ELSE 2 END")
            ->orderBy('batas_waktu');

        if ($request->filled('grade') && is_numeric($request->input('grade'))) {
            $query->where('tingkat_kelas', (int) $request->input('grade'));
        }

        if ($request->filled('status')) {
            $query->where('status', (string) $request->input('status'));
        }

        $assignments = $query->get()->map(fn (Assignment $a) => [
            'id' => $a->id,
            'tingkat_kelas' => $a->tingkat_kelas,
            'judul' => $a->judul,
            'deskripsi' => $a->deskripsi,
            'huruf_target' => $a->huruf_target,
            'jenis_modul' => $a->jenis_modul,
            'jumlah_target' => $a->jumlah_target,
            'jumlah_selesai' => $a->jumlah_selesai,
            'persentase_progres' => $a->progressPercent(),
            'batas_waktu' => $a->batas_waktu?->toDateString(),
            'status' => $a->status,
            'label_status' => $a->statusLabel(),
            'terlambat' => $a->isOverdue(),
            'nama_guru' => $a->teacher?->nama,
        ]);

        return response()->json([
            'status' => 'ok',
            'total' => $assignments->count(),
            'data' => $assignments,
        ]);
    }
}
