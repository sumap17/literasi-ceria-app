<?php

namespace Tests\Feature;

use App\Models\Assignment;
use App\Models\LearningMaterial;
use App\Models\User;
use Database\Seeders\LiterasiCeriaSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TeacherLoginTest extends TestCase
{
    use RefreshDatabase;

    public function test_teacher_login_and_register_pages_render(): void
    {
        $this->get('/guru/masuk')->assertStatus(200)->assertSee('Masuk Guru');
        $this->get('/guru/daftar')->assertStatus(200)->assertSee('Daftar Guru');
    }

    public function test_teacher_dashboard_redirects_guest_to_teacher_login(): void
    {
        $this->get('/guru/dashboard')->assertRedirect('/guru/masuk');
    }

    public function test_teacher_can_register_login_and_manage_assignments_and_materials(): void
    {
        $this->seed(LiterasiCeriaSeeder::class);

        // 1. Register guru baru (tersimpan di tabel pengguna & sekolah)
        $reg = $this->post('/guru/daftar', [
            'name' => 'Pak Budi Guru',
            'school_name' => 'SDN 2 Tunas Ceria',
            'email' => 'pakbudi@sekolah.sch.id',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ]);
        $reg->assertRedirect('/guru/dashboard');
        $this->assertAuthenticated();
        $this->assertDatabaseHas('pengguna', ['email' => 'pakbudi@sekolah.sch.id', 'nama' => 'Pak Budi Guru']);

        // 2. Guru membuat tugas baru -> otomatis menambah notifikasi di tabel notifikasi
        $this->post('/guru/tugas', [
            'title' => 'Latihan Huruf M dan N',
            'grade_level' => 2,
            'target_letters' => 'M,N',
            'module_type' => 'membaca',
            'target_count' => 4,
            'due_date' => now()->addDays(3)->toDateString(),
        ])->assertRedirect('/guru/dashboard');

        $assignment = Assignment::where('judul', 'Latihan Huruf M dan N')->first();
        $this->assertNotNull($assignment);
        $this->assertSame('belum_dikerjakan', $assignment->status);
        $this->assertDatabaseHas('notifikasi', [
            'tugas_kelas_id' => $assignment->id,
            'jenis' => 'tugas_baru',
        ]);

        // 3. Guru kirim pengingat
        $this->post("/guru/tugas/{$assignment->id}/ingatkan")->assertRedirect('/guru/dashboard');
        $this->assertDatabaseHas('notifikasi', [
            'tugas_kelas_id' => $assignment->id,
            'jenis' => 'pengingat',
        ]);

        // 4. Guru tambah & hapus materi (tabel materi_belajar)
        $this->post('/guru/materi', [
            'grade_level' => 1,
            'category' => 'kata',
            'letter' => 'B',
            'content_text' => 'Bola',
            'phonetic_hint' => 'Bo - la',
            'example_sentence' => 'Budi main bola.',
        ])->assertRedirect('/guru/dashboard');

        $material = LearningMaterial::where('teks_materi', 'Bola')->first();
        $this->assertNotNull($material);

        $this->delete("/guru/materi/{$material->id}")->assertRedirect('/guru/dashboard');
        $this->assertDatabaseMissing('materi_belajar', ['id' => $material->id]);

        // 5. Guru hapus tugas & logout
        $this->delete("/guru/tugas/{$assignment->id}")->assertRedirect('/guru/dashboard');
        $this->post('/guru/keluar')->assertRedirect('/');
        $this->assertGuest();

        // 6. Login ulang dengan akun hasil register
        $this->post('/guru/masuk', [
            'email' => 'pakbudi@sekolah.sch.id',
            'password' => 'rahasia123',
        ])->assertRedirect('/guru/dashboard');
        $this->assertAuthenticatedAs(User::where('email', 'pakbudi@sekolah.sch.id')->first());
    }
}
