<?php

namespace Tests\Feature;

use App\Models\AppNotification;
use Database\Seeders\LiterasiCeriaSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudentLearningFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_pages_are_accessible_without_login_and_support_filters(): void
    {
        $this->seed(LiterasiCeriaSeeder::class);

        // Beranda Mode Kelas & Mode Bebas + Filter Kelas
        $this->get('/')->assertStatus(200)->assertSee('Huruf b dan d');
        $this->get('/mode-kelas?grade=1')->assertStatus(200)->assertSee('Huruf b dan d');
        $this->get('/mode-bebas')->assertStatus(200)->assertSee('Membaca &amp; Mendengar', false);

        // Membaca dengan Filter Kelas, Kategori, & Pencarian (Sesi 12)
        $this->get('/membaca?grade=1&category=huruf&search=Buku')
            ->assertStatus(200)
            ->assertSee('Buku')
            ->assertDontSee('Zebra');

        // Menulis, Main Game, Prestasi, Laporan (dengan filter), dan Notifikasi
        $this->get('/menulis?huruf=D')->assertStatus(200)->assertSee('Huruf D');
        $this->get('/game')->assertStatus(200)->assertSee('Tangkap Huruf');
        $this->get('/prestasi')->assertStatus(200)->assertSee('Bintang Pertama');
        $this->get('/laporan?module=membaca&grade=1')->assertStatus(200)->assertSee('Bintang Minggu Ini');
        $this->get('/notifikasi')->assertStatus(200)->assertSee('Pemberitahuan');

        // Tandai semua notifikasi dibaca
        $this->assertGreaterThan(0, AppNotification::where('is_read', false)->count());
        $this->post('/notifikasi/baca-semua')->assertRedirect();
        $this->assertSame(0, AppNotification::where('is_read', false)->count());
    }
}
