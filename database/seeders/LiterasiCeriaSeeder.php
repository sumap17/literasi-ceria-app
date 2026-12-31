<?php

namespace Database\Seeders;

use App\Models\AppNotification;
use App\Models\Assignment;
use App\Models\Badge;
use App\Models\Kelas;
use App\Models\LearningMaterial;
use App\Models\Sekolah;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Hash;

class LiterasiCeriaSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Data Sekolah Awal (Sesuai PRD)
        $sekolah = Sekolah::firstOrCreate(
            ['nama_sekolah' => 'SDN 1 Harapan Bangsa'],
            [
                'npsn' => '20250001',
                'alamat' => 'Jl. Pendidikan No. 1, Sukabumi',
            ]
        );

        // 2. Akun Guru Contoh (Khusus Guru — Siswa tetap tanpa login)
        $guru = User::firstOrCreate(
            ['email' => 'guru@literasiceria.sch.id'],
            [
                'sekolah_id' => $sekolah->id,
                'nama' => 'Ibu Sari Wijaya',
                'nama_sekolah' => $sekolah->nama_sekolah,
                'peran' => 'guru',
                'password' => Hash::make('guru1234'),
            ]
        );

        // 3. Data Kelas 1–6 SD beserta Token Akses View-Only Orang Tua (Sesuai PRD FR-03)
        $daftarKelas = [];
        for ($tingkat = 1; $tingkat <= 6; $tingkat++) {
            $daftarKelas[$tingkat] = Kelas::firstOrCreate(
                [
                    'sekolah_id' => $sekolah->id,
                    'tingkat_kelas' => $tingkat,
                ],
                [
                    'guru_id' => $guru->id,
                    'nama_kelas' => "Kelas {$tingkat}",
                    'token_orang_tua' => "ORTU-LC-KELAS-{$tingkat}",
                ]
            );
        }

        // 4. Master 5 Lencana Resmi (Sesuai PRD & Mockup Figma LC 44)
        $lencanaList = [
            [
                'kode' => 'bintang_pertama',
                'nama' => 'Bintang Pertama',
                'deskripsi' => 'Selesaikan latihan literasi pertamamu!',
                'ikon' => '★',
                'jenis_syarat' => 'stars',
                'nilai_syarat' => 1,
            ],
            [
                'kode' => 'pembaca_hebat',
                'nama' => 'Pembaca Hebat',
                'deskripsi' => 'Selesaikan 3 latihan Membaca & Mendengar dengan benar.',
                'ikon' => '📖',
                'jenis_syarat' => 'membaca',
                'nilai_syarat' => 3,
            ],
            [
                'kode' => 'penulis_cilik',
                'nama' => 'Penulis Cilik',
                'deskripsi' => 'Selesaikan 3 latihan Menulis huruf di layar.',
                'ikon' => '✏️',
                'jenis_syarat' => 'menulis',
                'nilai_syarat' => 3,
            ],
            [
                'kode' => 'pintar_semua',
                'nama' => 'Pintar Semua',
                'deskripsi' => 'Coba dan selesaikan ketiga modul (Membaca, Menulis, & Game).',
                'ikon' => '🏆',
                'jenis_syarat' => 'all_modules',
                'nilai_syarat' => 3,
            ],
            [
                'kode' => 'pemain_hebat',
                'nama' => 'Pemain Hebat',
                'deskripsi' => 'Selesaikan 3 sesi permainan di Main Game.',
                'ikon' => '🎮',
                'jenis_syarat' => 'game',
                'nilai_syarat' => 3,
            ],
        ];

        foreach ($lencanaList as $item) {
            Badge::updateOrCreate(['kode' => $item['kode']], $item);
        }

        // 5. Materi Kurikulum Fonik A–Z Bahasa Indonesia (Kelas 1–6 SD)
        if (LearningMaterial::count() === 0) {
            $dataAlfabet = [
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

            foreach ($dataAlfabet as $idx => [$huruf, $kata, $caraBaca, $kalimat, $kelas, $kategori]) {
                LearningMaterial::create([
                    'tingkat_kelas' => $kelas,
                    'kategori' => $kategori,
                    'huruf' => $huruf,
                    'judul' => "Huruf {$huruf} — {$kata}",
                    'teks_materi' => $kata,
                    'cara_baca' => $caraBaca,
                    'contoh_kalimat' => $kalimat,
                    'urutan' => $idx + 1,
                ]);
            }
        }

        // 6. Tugas Awal dari Guru (Sesuai Mockup Figma LC 11 & PRD FR-10)
        if (Assignment::count() === 0) {
            $tugas1 = Assignment::create([
                'kelas_id' => $daftarKelas[1]->id,
                'guru_id' => $guru->id,
                'tingkat_kelas' => 1,
                'judul' => 'Huruf b dan d',
                'deskripsi' => 'Latihan membedakan huruf b dan d lewat membaca, menulis, dan main game.',
                'huruf_target' => 'B,D',
                'jenis_modul' => 'semua',
                'jumlah_target' => 3,
                'jumlah_selesai' => 0,
                'batas_waktu' => Carbon::today()->addDays(5),
                'status' => 'belum_dikerjakan',
            ]);

            $tugas2 = Assignment::create([
                'kelas_id' => $daftarKelas[3]->id,
                'guru_id' => $guru->id,
                'tingkat_kelas' => 3,
                'judul' => 'Membaca Kata & Kalimat',
                'deskripsi' => 'Baca 3 kata dasar dengan suara lantang lalu coba permainan susun kata.',
                'huruf_target' => 'B,K,S',
                'jenis_modul' => 'membaca',
                'jumlah_target' => 3,
                'jumlah_selesai' => 0,
                'batas_waktu' => Carbon::today()->addDays(7),
                'status' => 'belum_dikerjakan',
            ]);

            // 7. Notifikasi Awal Terkait Tugas Guru
            AppNotification::create([
                'tugas_kelas_id' => $tugas1->id,
                'penerima' => 'semua',
                'jenis' => 'tugas_baru',
                'judul' => '📌 Tugas Baru dari Ibu Sari Wijaya',
                'pesan' => 'Ayo kerjakan latihan "Huruf b dan d" (0 dari 3) di Mode Kelas!',
                'sudah_dibaca' => false,
                'terkirim_fcm' => false,
            ]);

            AppNotification::create([
                'tugas_kelas_id' => $tugas2->id,
                'penerima' => 'semua',
                'jenis' => 'pengingat',
                'judul' => '🌟 Misi Harian Menunggu',
                'pesan' => 'Kumpulkan 5 bintang hari ini dari Membaca, Menulis, atau Main Game!',
                'sudah_dibaca' => false,
                'terkirim_fcm' => false,
            ]);
        }
    }
}
