<?php

namespace Database\Seeders;

use App\Models\AppNotification;
use App\Models\Assignment;
use App\Models\Badge;
use App\Models\LearningMaterial;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Hash;

class LiterasiCeriaSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Guru Contoh (Khusus Guru — Siswa tetap tanpa login)
        $teacher = User::firstOrCreate(
            ['email' => 'guru@literasiceria.sch.id'],
            [
                'name' => 'Ibu Sari Wijaya',
                'school_name' => 'SDN 1 Harapan Bangsa',
                'role' => 'guru',
                'password' => Hash::make('guru1234'),
            ]
        );

        // 2. Master 5 Lencana Resmi (Sesuai PRD & Mockup Figma LC 44)
        $badges = [
            [
                'code' => 'bintang_pertama',
                'name' => 'Bintang Pertama',
                'description' => 'Selesaikan latihan literasi pertamamu!',
                'icon' => '★',
                'requirement_type' => 'stars',
                'requirement_value' => 1,
            ],
            [
                'code' => 'pembaca_hebat',
                'name' => 'Pembaca Hebat',
                'description' => 'Selesaikan 3 latihan Membaca & Mendengar dengan benar.',
                'icon' => '📖',
                'requirement_type' => 'membaca',
                'requirement_value' => 3,
            ],
            [
                'code' => 'penulis_cilik',
                'name' => 'Penulis Cilik',
                'description' => 'Selesaikan 3 latihan Menulis huruf di layar.',
                'icon' => '✏️',
                'requirement_type' => 'menulis',
                'requirement_value' => 3,
            ],
            [
                'code' => 'pintar_semua',
                'name' => 'Pintar Semua',
                'description' => 'Coba dan selesaikan ketiga modul (Membaca, Menulis, & Game).',
                'icon' => '🏆',
                'requirement_type' => 'all_modules',
                'requirement_value' => 3,
            ],
            [
                'code' => 'pemain_hebat',
                'name' => 'Pemain Hebat',
                'description' => 'Selesaikan 3 sesi permainan di Main Game.',
                'icon' => '🎮',
                'requirement_type' => 'game',
                'requirement_value' => 3,
            ],
        ];

        foreach ($badges as $badge) {
            Badge::updateOrCreate(['code' => $badge['code']], $badge);
        }

        // 3. Materi Kurikulum Fonik A–Z Bahasa Indonesia (Kelas 1–6 SD)
        if (LearningMaterial::count() === 0) {
            $alphabetData = [
                ['A', 'Apel', 'A - pel', 'Ani makan apel merah.', 1, 'huruf'],
                ['B', 'Buku', 'Bu - ku', 'Budi baca buku baru.', 1, 'huruf'],
                ['C', 'Ceri', 'Ce - ri', 'Citra suka buah ceri.', 1, 'huruf'],
                ['D', 'Dadu', 'Da - du', 'Dimas main dadu kayu.', 1, 'huruf'],
                ['E', 'Elang', 'E - lang', 'Elang terbang sangat tinggi.', 1, 'huruf'],
                ['F', 'Foto', 'Fo - to', 'Fajar melihat foto kelas.', 1, 'huruf'],
                ['G', 'Gajah', 'Ga - jah', 'Gajah punya belalai panjang.', 1, 'huruf'],
                ['H', 'Hujan', 'Hu - jan', 'Hujan turun pada sore hari.', 1, 'huruf'],
                ['I', 'Ikan', 'I - kan', 'Ikan berenang di kolam.', 2, 'suku_kata'],
                ['J', 'Jari', 'Ja - ri', 'Kita punya sepuluh jari.', 2, 'suku_kata'],
                ['K', 'Kuda', 'Ku - da', 'Kuda berlari di padang.', 2, 'suku_kata'],
                ['L', 'Lampu', 'Lam - pu', 'Lampu kelas menyala terang.', 2, 'suku_kata'],
                ['M', 'Meja', 'Me - ja', 'Buku diletakkan di meja.', 2, 'suku_kata'],
                ['N', 'Nanas', 'Na - nas', 'Nanas rasanya manis segar.', 2, 'suku_kata'],
                ['O', 'Obat', 'O - bat', 'Minum obat agar cepat sehat.', 3, 'kata'],
                ['P', 'Pena', 'Pe - na', 'Putri menulis dengan pena.', 3, 'kata'],
                ['Q', 'Quran', 'Qu - ran', 'Qori membaca dengan lancar.', 3, 'kata'],
                ['R', 'Roda', 'Ro - da', 'Sepeda memiliki dua roda.', 3, 'kata'],
                ['S', 'Susu', 'Su - su', 'Siti minum susu pagi ini.', 3, 'kata'],
                ['T', 'Topi', 'To - pi', 'Tono memakai topi sekolah.', 4, 'kata'],
                ['U', 'Ular', 'U - lar', 'Ular melata di rerumputan.', 4, 'kata'],
                ['V', 'Vas', 'Vas', 'Ibu menaruh bunga di vas.', 4, 'kalimat'],
                ['W', 'Wortel', 'Wor - tel', 'Kelinci suka makan wortel.', 5, 'kalimat'],
                ['X', 'Xilofon', 'Xi - lo - fon', 'Xilofon berbunyi merdu sekali.', 5, 'kalimat'],
                ['Y', 'Yoyo', 'Yo - yo', 'Yusuf bermain yoyo warna biru.', 6, 'kalimat'],
                ['Z', 'Zebra', 'Ze - bra', 'Zebra memiliki belang hitam putih.', 6, 'kalimat'],
            ];

            foreach ($alphabetData as $idx => [$letter, $word, $hint, $sentence, $grade, $category]) {
                LearningMaterial::create([
                    'grade_level' => $grade,
                    'category' => $category,
                    'letter' => $letter,
                    'title' => "Huruf {$letter} — {$word}",
                    'content_text' => $word,
                    'phonetic_hint' => $hint,
                    'example_sentence' => $sentence,
                    'order_index' => $idx + 1,
                ]);
            }
        }

        // 4. Tugas Awal dari Guru (Sesuai Mockup Figma LC 11: "Huruf b dan d")
        if (Assignment::count() === 0) {
            $assignment1 = Assignment::create([
                'teacher_id' => $teacher->id,
                'grade_level' => 1,
                'title' => 'Huruf b dan d',
                'description' => 'Latihan membedakan huruf b dan d lewat membaca, menulis, dan main game.',
                'target_letters' => 'B,D',
                'module_type' => 'semua',
                'target_count' => 3,
                'completed_count' => 0,
                'due_date' => Carbon::today()->addDays(5),
                'status' => 'aktif',
            ]);

            $assignment2 = Assignment::create([
                'teacher_id' => $teacher->id,
                'grade_level' => 3,
                'title' => 'Membaca Kata & Kalimat',
                'description' => 'Baca 3 kata dasar dengan suara lantang lalu coba permainan susun kata.',
                'target_letters' => 'B,K,S',
                'module_type' => 'membaca',
                'target_count' => 3,
                'completed_count' => 0,
                'due_date' => Carbon::today()->addDays(7),
                'status' => 'aktif',
            ]);

            // 5. Notifikasi Awal Terkait Tugas Guru
            AppNotification::create([
                'assignment_id' => $assignment1->id,
                'type' => 'tugas_baru',
                'title' => '📌 Tugas Baru dari Ibu Sari Wijaya',
                'message' => 'Ayo kerjakan latihan "Huruf b dan d" (0 dari 3) di Mode Kelas!',
                'is_read' => false,
            ]);

            AppNotification::create([
                'assignment_id' => $assignment2->id,
                'type' => 'pengingat',
                'title' => '🌟 Misi Harian Menunggu',
                'message' => 'Kumpulkan 5 bintang hari ini dari Membaca, Menulis, atau Main Game!',
                'is_read' => false,
            ]);
        }
    }
}
