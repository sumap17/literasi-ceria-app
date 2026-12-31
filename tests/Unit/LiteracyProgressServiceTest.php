<?php

namespace Tests\Unit;

use App\Models\Assignment;
use App\Models\PracticeLog;
use App\Services\LiteracyProgressService;
use Database\Seeders\LiterasiCeriaSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class LiteracyProgressServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_streak_badges_leaderboard_and_overdue_sync_calculate_from_database(): void
    {
        $this->seed(LiterasiCeriaSeeder::class);

        // 1. Tugas melewati tenggat harus otomatis menjadi status 'terlambat' + memicu notifikasi
        $overdueTask = Assignment::create([
            'tingkat_kelas' => 2,
            'judul' => 'Tugas Terlambat Uji',
            'jenis_modul' => 'membaca',
            'jumlah_target' => 3,
            'jumlah_selesai' => 0,
            'batas_waktu' => Carbon::yesterday(),
            'status' => 'belum_dikerjakan',
        ]);

        // 2. 2 hari beruntun (kemarin & hari ini) pada 3 modul berbeda
        PracticeLog::create([
            'mode_belajar' => 'kelas',
            'tingkat_kelas' => 1,
            'jenis_modul' => 'membaca',
            'nilai_target' => 'B — Buku',
            'apakah_benar' => true,
            'bintang_didapat' => 1,
            'pesan_umpan_balik' => 'Hebat!',
            'waktu_latihan' => Carbon::yesterday(),
        ]);

        PracticeLog::create([
            'mode_belajar' => 'kelas',
            'tingkat_kelas' => 1,
            'jenis_modul' => 'menulis',
            'nilai_target' => 'D',
            'apakah_benar' => true,
            'bintang_didapat' => 1,
            'pesan_umpan_balik' => 'Hebat!',
            'waktu_latihan' => Carbon::today(),
        ]);

        PracticeLog::create([
            'mode_belajar' => 'bebas',
            'tingkat_kelas' => 3,
            'jenis_modul' => 'game',
            'jenis_game' => 'tangkap_huruf',
            'nilai_target' => 'A',
            'apakah_benar' => true,
            'bintang_didapat' => 1,
            'pesan_umpan_balik' => 'Hebat!',
            'waktu_latihan' => Carbon::today(),
        ]);

        $service = new LiteracyProgressService();
        $summary = $service->summary();

        $this->assertSame(3, $summary['total_stars']);
        $this->assertSame(2, $summary['streak_days']);
        $this->assertSame(3, $summary['mastered_letters_count']);
        $this->assertCount(7, $summary['weekly_stars']);

        $badgesByCode = collect($summary['badges'])->keyBy('code');
        $this->assertTrue($badgesByCode['bintang_pertama']['earned']);
        $this->assertTrue($badgesByCode['pintar_semua']['earned']);
        $this->assertFalse($badgesByCode['pembaca_hebat']['earned']);

        // Verifikasi tugas terlambat otomatis terdeteksi & memicu notifikasi
        $overdueTask->refresh();
        $this->assertSame('terlambat', $overdueTask->status);
        $this->assertDatabaseHas('notifikasi', [
            'tugas_kelas_id' => $overdueTask->id,
            'jenis' => 'terlambat',
        ]);

        // Verifikasi Papan Peringkat Kelas menempatkan Kelas 1 (#1 dengan 2 bintang) di atas Kelas 3 (1 bintang)
        $leaderboard = $service->classLeaderboard();
        $this->assertSame(1, $leaderboard[0]['tingkat_kelas']);
        $this->assertSame(2, $leaderboard[0]['total_bintang']);
        $this->assertSame(3, $leaderboard[1]['tingkat_kelas']);
        $this->assertSame(1, $leaderboard[1]['total_bintang']);
    }
}
