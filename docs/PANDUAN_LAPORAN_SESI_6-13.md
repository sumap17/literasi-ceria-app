# Dokumentasi Implementasi & Pengujian — Web Literasi Ceria (Sesi 6 – Sesi 13)

> [!NOTE]
> Dokumen ini disusun sebagai bahan laporan mata kuliah **Proyek Perangkat Lunak** (Universitas Nusa Putra — Dosen: Anggun Fergina, M.Kom) berdasarkan implementasi nyata pada repository [`sumap17/literasi-ceria-app`](https://github.com/sumap17/literasi-ceria-app). Seluruh tabel & kolom inti database menggunakan **Bahasa Indonesia** agar mudah dijelaskan saat presentasi.

---

## 1. Sesi 6 — Persiapan Lingkungan Pengembangan

- **Framework & Bahasa:** Laravel `13.49.0`, PHP `8.3.36` (Laragon), Composer `2.11.4`, Blade, HTML5, CSS3, Vanilla JavaScript, Web Speech API (TTS & STT `id-ID`).
- **Database & Server Lokal:** MySQL `8.4.3` (`127.0.0.1:3306`), nama database `literasi_ceria_web`, server lokal `http://127.0.0.1:8000`.
- **Pengelolaan Versi (Git):** Repository GitHub aktif di `https://github.com/sumap17/literasi-ceria-app`.

---

## 2. Sesi 7 — Implementasi Tahap 1 (Back-End, Autentikasi, Database Bahasa Indonesia & REST API)

### A. Modul Akses & Autentikasi (Sesuai PRD FR-01, FR-02, FR-03)
- **Siswa SD (Kelas 1–6 — FR-01):** Mengakses Beranda & seluruh modul pembelajaran **tanpa login/register** dan tanpa daftar akun siswa terbuka (mencegah siswa membuka akun siswa lain).
- **Guru (FR-02):** Register Guru (`GET/POST /guru/daftar`), Login Guru (`GET/POST /guru/masuk`), Logout (`POST /guru/keluar`), serta Dashboard CRUD (`/guru/dashboard`, dilindungi middleware `auth`) di [`TeacherAuthController.php`](../app/Http/Controllers/TeacherAuthController.php). Akun demo seeder: `guru@literasiceria.sch.id` / `guru1234` (*Ibu Sari Wijaya — SDN 1 Harapan Bangsa*).
- **Orang Tua (FR-03 — View-Only):** Mengakses laporan perkembangan anak secara *lihat saja* melalui tautan bertoken kelas `/orang-tua/{token}` (contoh: `/orang-tua/ORTU-LC-KELAS-1`) di [`ParentReportController.php`](../app/Http/Controllers/ParentReportController.php) tanpa tombol ubah/hapus data.

### B. Skema Database MySQL Bahasa Indonesia (`literasi_ceria_web`)

File SQL tersedia di [`database/schema.sql`](../database/schema.sql) (struktur DDL) dan [`database/literasi_ceria_web.sql`](../database/literasi_ceria_web.sql) (struktur + data awal), serta migrasi resmi Laravel di [`database/migrations/`](../database/migrations/).

```mermaid
erDiagram
    sekolah ||--o{ pengguna : "memiliki"
    sekolah ||--o{ kelas : "memiliki"
    pengguna ||--o{ kelas : "mengampu"
    pengguna ||--o{ tugas_kelas : "membuat"
    kelas ||--o{ tugas_kelas : "menerima"
    tugas_kelas ||--o{ notifikasi : "memicu"
    tugas_kelas ||--o{ riwayat_latihan : "melacak"
    materi_belajar ||--o{ riwayat_latihan : "dilatih_pada"

    sekolah {
        bigint id PK
        string nama_sekolah
        string npsn
        string alamat
    }
    pengguna {
        bigint id PK
        bigint sekolah_id FK
        string nama
        string nama_sekolah
        string peran
        string email UK
        string password
    }
    kelas {
        bigint id PK
        bigint sekolah_id FK
        bigint guru_id FK
        string nama_kelas
        tinyint tingkat_kelas
        string token_orang_tua UK
    }
    materi_belajar {
        bigint id PK
        tinyint tingkat_kelas
        string kategori
        string huruf
        string judul
        string teks_materi
        string cara_baca
        text contoh_kalimat
        smallint urutan
    }
    tugas_kelas {
        bigint id PK
        bigint kelas_id FK
        bigint guru_id FK
        tinyint tingkat_kelas
        string judul
        text deskripsi
        string huruf_target
        string jenis_modul
        tinyint jumlah_target
        tinyint jumlah_selesai
        date batas_waktu
        string status
    }
    riwayat_latihan {
        bigint id PK
        bigint materi_belajar_id FK
        bigint tugas_kelas_id FK
        string mode_belajar
        tinyint tingkat_kelas
        string jenis_modul
        string jenis_game
        string nilai_target
        string jawaban_siswa
        decimal skor_kepercayaan
        boolean apakah_benar
        tinyint bintang_didapat
        string pesan_umpan_balik
        timestamp waktu_latihan
    }
    lencana {
        bigint id PK
        string kode UK
        string nama
        string deskripsi
        string ikon
        string jenis_syarat
        int nilai_syarat
    }
    notifikasi {
        bigint id PK
        bigint tugas_kelas_id FK
        string penerima
        string jenis
        string judul
        string pesan
        boolean sudah_dibaca
        boolean terkirim_fcm
    }
```

### C. Daftar Endpoint REST API ([`routes/api.php`](../routes/api.php))

| Method | Endpoint | Fungsi |
| :--- | :--- | :--- |
| `GET` | `/api/materi` | Ambil daftar materi dari `materi_belajar` (filter `?grade=`, `?category=`, `?search=`) |
| `GET` | `/api/materi/{id}` | Ambil detail 1 materi |
| `GET` | `/api/tugas` | Ambil daftar tugas dari `tugas_kelas` beserta status otomatis `belum_dikerjakan`/`selesai`/`terlambat` |
| `POST` | `/api/latihan` | Simpan hasil latihan (+ `skor_kepercayaan` STT/AI) ke `riwayat_latihan`, perbarui progres tugas, & kirim umpan balik *"Hebat!"* / *"Sedikit lagi!"* |
| `GET` | `/api/laporan` | Ambil ringkasan KPI, grafik 7 hari, **Papan Peringkat Kelas**, huruf dikuasai, & riwayat (`?module=`, `?grade=`) |
| `GET` | `/api/notifikasi` | Ambil daftar notifikasi dari `notifikasi` & jumlah belum dibaca |
| `PATCH` | `/api/notifikasi/{id}/baca` | Tandai 1 notifikasi sudah dibaca |
| `PATCH` | `/api/notifikasi/baca-semua` | Tandai semua notifikasi sudah dibaca |
| `GET` | `/api/ai/status` | Cek status integrasi layanan AI terencana (`Laravel → REST API → Python FastAPI → OpenCV → ViT`) |

---

## 3. Sesi 11 & Sesi 12 — Front-End Dinamis & Kesesuaian Fitur PRD

- **UI Sesuai Mockup Figma (`LC 11`, `LC 12`, `LC 03`, `3-Menulis`):** Sidebar kiri `#2F7F7F`, kanvas `#FFF4E0`, pil `Mode Kelas` & `Mode Bebas` (`#5AA5A5`), 3 kartu modul flat (**📖 Membaca & Mendengar**, **✏️ Menulis**, **🎮 Main Game**), kartu **`🎯 Misi hari ini`**, serta logo resmi.
- **Kesesuaian Seluruh Kebutuhan PRD:**
  1. **FR-01 s.d. FR-04:** Siswa tanpa login, Guru Login/Register, Orang Tua *View-Only* (`/orang-tua/{token}`), serta Dual Mode (`Mode Kelas` & `Mode Bebas`).
  2. **FR-05 (Membaca & Mendengar):** Audio pelafalan otomatis (**TTS `id-ID`**) + **Rekam Suara (`🎙️ Ucapkan`)** memakai **Web Speech API STT (`id-ID`)** + tombol alternatif `✓ Bisa Baca!`.
  3. **FR-06 (Menulis):** Kanvas *tracing* layar sentuh/mouse A–Z + status transparan kesiapan layanan AI `Python FastAPI + OpenCV + Vision Transformer (ViT)`.
  4. **FR-07 & FR-08 (Game & Umpan Balik):** 4 Mini-Games (*Tangkap Huruf, Susun Kata, Pasangkan, Tebak Huruf Awal*) dengan umpan balik *"Hebat!"* (+1 ★) dan *"Sedikit lagi!"* (+ tombol dengar contoh).
  5. **FR-09 (Prestasi & Peringkat):** 5 lencana resmi PRD + **Papan Peringkat Kelas (Kelas 1–6)** dari data nyata `riwayat_latihan`.
  6. **FR-10 & FR-11 (Tugas & Notifikasi):** Status tugas otomatis **`belum_dikerjakan`**, **`selesai`**, dan **`terlambat`** (otomatis memicu notifikasi `terlambat`), ditambah notifikasi tugas baru, pengingat guru (`🔔 Ingatkan`), serta kolom kesiapan `terkirim_fcm`.
  7. **FR-12 & Pengaturan (PRD 3.1):** Laporan lengkap (4 KPI, grafik 7 hari, huruf dikuasai, progres tugas, riwayat latihan, filter modul/kelas) serta halaman **Pengaturan (`/pengaturan`)** untuk suara audio, kecepatan bacaan, ukuran teks besar ramah anak, dan tautan View-Only Orang Tua.

---

## 4. Sesi 13 — Pengujian Sistem (Unit Test, Integration Test, UAT & Log Bug)

### A. Hasil Automated Testing (`php artisan test`)
Seluruh **12 skenario pengujian otomatis (118 assertions)** berjalan terisolasi menggunakan SQLite `:memory:` dan **LULUS 100%**:

| Jenis | File Test | Skenario yang Diuji | Hasil |
| :--- | :--- | :--- | :--- |
| **Unit** | [`HandwritingAiServiceTest.php`](../tests/Unit/HandwritingAiServiceTest.php) | Verifikasi status arsitektur AI (`FastAPI + OpenCV + ViT`) dilaporkan jujur tanpa prediksi palsu | ✅ PASS |
| **Unit** | [`AssignmentProgressTest.php`](../tests/Unit/AssignmentProgressTest.php) | Kalkulasi persentase progres tugas, status `belum_dikerjakan`/`selesai`/`terlambat`, & deteksi lewat tenggat | ✅ PASS |
| **Unit** | [`LiteracyProgressServiceTest.php`](../tests/Unit/LiteracyProgressServiceTest.php) | *Streak* harian, huruf dikuasai, grafik 7 hari, 5 lencana, sinkronisasi tugas terlambat + notifikasi, & Papan Peringkat Kelas | ✅ PASS |
| **Integration** | [`ExampleTest.php`](../tests/Feature/ExampleTest.php) | Beranda `/` merespons HTTP 200 dan menampilkan tugas nyata dari tabel `tugas_kelas` (`Huruf b dan d`) | ✅ PASS |
| **Integration** | [`TeacherLoginTest.php`](../tests/Feature/TeacherLoginTest.php) | Proteksi tamu, Register/Login/Logout Guru di tabel `pengguna` & `sekolah`, CRUD `tugas_kelas` & `materi_belajar`, serta notifikasi otomatis | ✅ PASS |
| **Integration** | [`StudentLearningFlowTest.php`](../tests/Feature/StudentLearningFlowTest.php) | Seluruh halaman siswa tanpa login, tombol STT `Ucapkan`, Papan Peringkat Kelas, Pengaturan, Laporan Orang Tua View-Only (token valid 200 & tidak valid 404), serta Notifikasi | ✅ PASS |
| **Integration** | [`RestApiIntegrationTest.php`](../tests/Feature/RestApiIntegrationTest.php) | Endpoint `/api/materi`, `/api/tugas`, `POST /api/latihan` (+ `skor_kepercayaan`), `/api/laporan` (+ `leaderboard`), `/api/notifikasi`, & `/api/ai/status` | ✅ PASS |

### B. Tabel Skenario User Acceptance Test (UAT) — Siap Diisi Bersama Dosen / Teman

| Kode | Peran | Skenario Uji | Langkah Pengujian | Hasil yang Diharapkan | Status UAT (Diisi Penguji) |
| :--- | :--- | :--- | :--- | :--- | :--- |
| **UAT-01** | Siswa | Akses Beranda tanpa login | Buka `http://127.0.0.1:8000` | Langsung masuk Beranda, tampil tugas aktif berstatus `Belum Dikerjakan` & 3 kartu modul tanpa login | ☐ Lulus / ☐ Perlu Perbaikan |
| **UAT-02** | Siswa | Pindah Mode Kelas & Mode Bebas | Klik pil `Mode Bebas` lalu `Mode Kelas`, coba filter `Kelas 1`–`Kelas 6` | Tampilan kartu tugas muncul di Mode Kelas & bersih di Mode Bebas | ☐ Lulus / ☐ Perlu Perbaikan |
| **UAT-03** | Siswa | Membaca, Audio TTS & Rekam Suara STT | Buka `/membaca`, cari `"Buku"`, klik `🔊 Dengar`, coba `🎙️ Ucapkan` / `✓ Bisa Baca!` | Audio terbaca, muncul pesan `🌟 Hebat! +1 ★` atau `💛 Sedikit lagi!`, bintang bertambah | ☐ Lulus / ☐ Perlu Perbaikan |
| **UAT-04** | Siswa | Kanvas Menulis Layar Sentuh/Mouse | Buka `/menulis`, pilih huruf `B`/`D`, gambar di kanvas, klik `Cek ✓` | Latihan tersimpan di `riwayat_latihan`, bintang bertambah, `↺ Ulangi` membersihkan kanvas | ☐ Lulus / ☐ Perlu Perbaikan |
| **UAT-05** | Siswa | Bermain 4 Mini-Game | Buka `/game`, coba *Tangkap Huruf, Susun Kata, Pasangkan, Tebak Awal* | Jawaban benar muncul `🌟 Hebat!`, salah muncul `💛 Sedikit lagi!` | ☐ Lulus / ☐ Perlu Perbaikan |
| **UAT-06** | Siswa | Cek Prestasi, Peringkat & Pengaturan | Buka `/prestasi` & `/pengaturan` (ubah kecepatan suara & ukuran huruf besar) | 5 lencana & Papan Peringkat Kelas tampil akurat; pengaturan tersimpan & teks membesar | ☐ Lulus / ☐ Perlu Perbaikan |
| **UAT-07** | Orang Tua | Akses Laporan View-Only | Buka `/orang-tua/ORTU-LC-KELAS-1` dari menu Pengaturan/Laporan | Tampil badge `Mode Lihat Saja (View-Only)`, 4 KPI, grafik 7 hari, status tugas, tanpa tombol ubah | ☐ Lulus / ☐ Perlu Perbaikan |
| **UAT-08** | Guru | Register, Login & CRUD Tugas/Materi | Klik `👩‍🏫 Login Guru`, daftar/masuk, buat tugas baru, klik `🔔 Ingatkan` | Tugas tersimpan di `tugas_kelas` & notifikasi pengingat tampil di `notifikasi` siswa | ☐ Lulus / ☐ Perlu Perbaikan |

### C. Catatan Bug & Perbaikan (Bug Log)

| ID | Temuan Bug / Kendala Awal | Akar Masalah | Perbaikan yang Dilakukan | Status |
| :--- | :--- | :--- | :--- | :--- |
| **BUG-01** | Instalasi Laravel 13 gagal ekstrak paket Composer | Ekstensi PHP `zip` belum aktif di `php.ini` bawaan Laragon | Menjalankan instalasi dengan `-d extension=zip` tanpa mengubah konfigurasi sistem | ✅ Selesai |
| **BUG-02** | Risiko menimpa proyek & DB lama (`literasi-ceria`) | Folder & database `literasi_ceria` sudah terpakai proyek lama | Memisahkan proyek ke `literasi-ceria-web` dan DB `literasi_ceria_web` | ✅ Selesai |
| **BUG-03** | Daftar profil siswa publik berisiko membuka akun teman lain | Kartu pilihan profil terbuka memungkinkan siswa memilih nama siswa lain | Menghilangkan login/pemilih profil publik siswa agar siswa SD langsung mengakses latihan secara aman | ✅ Selesai |
| **BUG-04** | Halaman Pengaturan sempat error `array given` saat render info AI | Kunci `arsitektur` pada `HandwritingAiService` bertipe array | Merender array dengan `implode(' → ', ...)` dan memverifikasi ulang 12/12 automated test lulus | ✅ Selesai |
| **BUG-05** | Nama tabel & kolom awal masih berbahasa Inggris dan beberapa fitur PRD belum lengkap | Skema awal memakai konvensi Inggris (`assignments`, `practice_logs`, dll.) | Mengubah seluruh 8 tabel inti & kolom ke Bahasa Indonesia serta melengkapi STT, Papan Peringkat Kelas, Pengaturan, Status Terlambat, dan Laporan Orang Tua View-Only | ✅ Selesai |
