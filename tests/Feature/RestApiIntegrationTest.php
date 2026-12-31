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
            ->assertJsonPath('data.0.content_text', 'Buku');

        $this->getJson('/api/tugas?grade=1&status=aktif')
            ->assertStatus(200)
            ->assertJsonPath('data.0.title', 'Huruf b dan d');
    }

    public function test_practice_api_records_log_updates_assignment_and_returns_report(): void
    {
        $this->seed(LiterasiCeriaSeeder::class);

        $material = LearningMaterial::where('letter', 'B')->firstOrFail();
        $assignment = Assignment::where('title', 'Huruf b dan d')->firstOrFail();

        // Jawaban benar -> "Hebat!" + 1 bintang + progres tugas naik
        $this->postJson('/api/latihan', [
            'learning_material_id' => $material->id,
            'assignment_id' => $assignment->id,
            'mode' => 'kelas',
            'grade_level' => 1,
            'module_type' => 'membaca',
            'target_value' => 'B — Buku',
            'submitted_value' => 'B — Buku',
            'is_correct' => true,
        ])
            ->assertStatus(201)
            ->assertJsonPath('headline', 'Hebat!')
            ->assertJsonPath('stars_earned', 1)
            ->assertJsonPath('progress.total_stars', 1);

        $assignment->refresh();
        $this->assertSame(1, $assignment->completed_count);

        // Jawaban belum tepat -> "Sedikit lagi!" + 0 bintang
        $this->postJson('/api/latihan', [
            'mode' => 'bebas',
            'grade_level' => 1,
            'module_type' => 'game',
            'game_type' => 'tangkap_huruf',
            'target_value' => 'D',
            'submitted_value' => 'B',
            'is_correct' => false,
        ])
            ->assertStatus(201)
            ->assertJsonPath('headline', 'Sedikit lagi!')
            ->assertJsonPath('stars_earned', 0);

        // API Laporan & Notifikasi & AI Status
        $this->getJson('/api/laporan?module=membaca')
            ->assertStatus(200)
            ->assertJsonPath('summary.total_stars', 1)
            ->assertJsonPath('summary.total_correct', 1);

        $notif = AppNotification::firstOrFail();
        $this->patchJson("/api/notifikasi/{$notif->id}/baca")
            ->assertStatus(200)
            ->assertJsonPath('data.is_read', true);

        $this->patchJson('/api/notifikasi/baca-semua')
            ->assertStatus(200)
            ->assertJsonPath('unread_count', 0);

        $this->getJson('/api/ai/status')
            ->assertStatus(200)
            ->assertJsonPath('ai.terhubung', false);
    }
}
