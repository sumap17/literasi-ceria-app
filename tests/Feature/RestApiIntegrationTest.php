<?php

namespace Tests\Feature;

use App\Models\AppNotification;
use App\Models\Assignment;
use App\Models\LearningMaterial;
use Database\Seeders\LiterasiCeriaSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RestApiIntegrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_materials_and_assignments_api_return_filtered_database_records(): void
    {
        $this->seed(LiterasiCeriaSeeder::class);

        $this->getJson('/api/materi?grade=1&category=huruf&search=Buku')
            ->assertStatus(200)
            ->assertJsonPath('status', 'ok')
            ->assertJsonPath('total', 1)
            ->assertJsonPath('data.0.teks_materi', 'Buku');

        $this->getJson('/api/tugas?grade=1&status=belum_dikerjakan')
            ->assertStatus(200)
            ->assertJsonPath('data.0.judul', 'Huruf b dan d')
            ->assertJsonPath('data.0.label_status', 'Belum Dikerjakan');
    }

    public function test_practice_api_records_log_updates_assignment_and_returns_report(): void
    {
        $this->seed(LiterasiCeriaSeeder::class);

        $material = LearningMaterial::where('huruf', 'B')->firstOrFail();
        $assignment = Assignment::where('judul', 'Huruf b dan d')->firstOrFail();

        // Jawaban benar (termasuk skor kepercayaan STT/AI) -> "Hebat!" + 1 bintang + progres tugas naik
        $this->postJson('/api/latihan', [
            'materi_belajar_id' => $material->id,
            'tugas_kelas_id' => $assignment->id,
            'mode_belajar' => 'kelas',
            'tingkat_kelas' => 1,
            'jenis_modul' => 'membaca',
            'nilai_target' => 'B — Buku',
            'jawaban_siswa' => 'Buku',
            'skor_kepercayaan' => 94.5,
            'apakah_benar' => true,
        ])
            ->assertStatus(201)
            ->assertJsonPath('headline', 'Hebat!')
            ->assertJsonPath('bintang_didapat', 1)
            ->assertJsonPath('progress.total_stars', 1);

        $assignment->refresh();
        $this->assertSame(1, $assignment->jumlah_selesai);

        // Jawaban belum tepat -> "Sedikit lagi!" + 0 bintang
        $this->postJson('/api/latihan', [
            'mode_belajar' => 'bebas',
            'tingkat_kelas' => 1,
            'jenis_modul' => 'game',
            'jenis_game' => 'tangkap_huruf',
            'nilai_target' => 'D',
            'jawaban_siswa' => 'B',
            'apakah_benar' => false,
        ])
            ->assertStatus(201)
            ->assertJsonPath('headline', 'Sedikit lagi!')
            ->assertJsonPath('bintang_didapat', 0);

        // API Laporan (+ Papan Peringkat) & Notifikasi & AI Status
        $this->getJson('/api/laporan?module=membaca')
            ->assertStatus(200)
            ->assertJsonPath('summary.total_stars', 1)
            ->assertJsonPath('summary.total_correct', 1)
            ->assertJsonCount(6, 'leaderboard');

        $notif = AppNotification::firstOrFail();
        $this->patchJson("/api/notifikasi/{$notif->id}/baca")
            ->assertStatus(200)
            ->assertJsonPath('data.sudah_dibaca', true);

        $this->patchJson('/api/notifikasi/baca-semua')
            ->assertStatus(200)
            ->assertJsonPath('unread_count', 0);

        $this->getJson('/api/ai/status')
            ->assertStatus(200)
            ->assertJsonPath('ai.terhubung', false);
    }
}
