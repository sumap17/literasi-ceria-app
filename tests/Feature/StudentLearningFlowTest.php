<?php

namespace Tests\Feature;

use App\Models\AppNotification;
use App\Models\Kelas;
use Database\Seeders\LiterasiCeriaSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudentLearningFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_pages_settings_and_parent_view_only_report_work_without_login(): void
    {
        $this->seed(LiterasiCeriaSeeder::class);

        // Beranda Mode Kelas & Mode Bebas + Filter Kelas
        $this->get('/')->assertStatus(200)->assertSee('Huruf b dan d');
        $this->get('/mode-kelas?grade=1')->assertStatus(200)->assertSee('Huruf b dan d');
        $this->get('/mode-bebas')->assertStatus(200)->assertSee('Membaca &amp; Mendengar', false);

        // Membaca dengan Filter Kelas, Kategori, Pencarian, & Tombol Rekam Suara STT
        $this->get('/membaca?grade=1&category=huruf&search=Buku')
            ->assertStatus(200)
            ->assertSee('Buku')
            ->assertSee('Ucapkan')
            ->assertDontSee('Zebra');

        // Menulis, Main Game, Prestasi (+ Papan Peringkat), Laporan, Pengaturan, dan Notifikasi
        $this->get('/menulis?huruf=D')->assertStatus(200)->assertSee('Huruf D');
        $this->get('/game')->assertStatus(200)->assertSee('Tangkap Huruf');
        $this->get('/prestasi')
            ->assertStatus(200)
            ->assertSee('Bintang Pertama')
            ->assertSee('Papan Peringkat Kelas');
        $this->get('/laporan?module=membaca&grade=1')->assertStatus(200)->assertSee('Bintang Minggu Ini');
        $this->get('/pengaturan')->assertStatus(200)->assertSee('Suara Bacaan Otomatis');
        $this->get('/notifikasi')->assertStatus(200)->assertSee('Pemberitahuan');

        // Akses Orang Tua (View-Only) via token valid & tolak token tidak valid (PRD FR-03)
        $kelas1 = Kelas::where('tingkat_kelas', 1)->firstOrFail();
        $this->get("/orang-tua/{$kelas1->token_orang_tua}")
            ->assertStatus(200)
            ->assertSee('Laporan Orang Tua')
            ->assertSee('Mode Lihat Saja (View-Only)');
        $this->get('/orang-tua/TOKEN-TIDAK-VALID')->assertStatus(404);

        // Tandai semua notifikasi dibaca
        $this->assertGreaterThan(0, AppNotification::where('sudah_dibaca', false)->count());
        $this->post('/notifikasi/baca-semua')->assertRedirect();
        $this->assertSame(0, AppNotification::where('sudah_dibaca', false)->count());
    }
}
