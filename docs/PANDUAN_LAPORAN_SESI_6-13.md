# Dokumentasi Implementasi & Pengujian — Web Literasi Ceria (Sesi 6 – Sesi 13)

> [!NOTE]
> Dokumen ini disusun sebagai bahan laporan mata kuliah **Proyek Perangkat Lunak** (Universitas Nusa Putra — Dosen: Anggun Fergina, M.Kom) berdasarkan implementasi nyata pada repository [`sumap17/literasi-ceria-app`](https://github.com/sumap17/literasi-ceria-app).

---

## 1. Sesi 6 — Persiapan Lingkungan Pengembangan

- **Framework & Bahasa:** Laravel `13.49.0`, PHP `8.3.36` (Laragon), Composer `2.11.4`, Blade, HTML5, CSS3, Vanilla JavaScript.
- **Database & Server Lokal:** MySQL `8.4.3` (`127.0.0.1:3306`), nama database `literasi_ceria_web`, server lokal `http://127.0.0.1:8000`.
- **Pengelolaan Versi (Git):** Repository GitHub aktif di `https://github.com/sumap17/literasi-ceria-app`.

---

## 2. Sesi 7 — Implementasi Tahap 1 (Back-End, Autentikasi & REST API)

### A. Modul Autentikasi (Khusus Guru — Siswa Tanpa Login)
- **Register Guru:** `GET/POST /guru/daftar` ([`TeacherAuthController.php`](../app/Http/Controllers/TeacherAuthController.php))
- **Login Guru:** `GET/POST /guru/masuk`
- **Logout Guru:** `POST /guru/keluar`
- **Proteksi Dashboard:** `GET /guru/dashboard` dilindungi middleware `auth` (tamu otomatis diarahkan ke `/guru/masuk`).
- **Akun Guru Seeder:** `guru@literasiceria.sch.id` / `guru1234` (*Ibu Sari Wijaya — SDN 1 Harapan Bangsa*).
- **Siswa SD (Kelas 1–6):** Tetap mengakses Beranda & seluruh modul pembelajaran **tanpa login/register**.

### B. Skema Database MySQL (`literasi_ceria_web`)

File SQL tersedia di [`database/schema.sql`](../database/schema.sql) (struktur tabel) dan [`database/literasi_ceria_web.sql`](../database/literasi_ceria_web.sql) (struktur + data awal), serta migrasi resmi Laravel di [`database/migrations/`](../database/migrations/).

```mermaid
erDiagram
    users ||--o{ assignments : "membuat"
    assignments ||--o{ app_notifications : "memicu"
    assignments ||--o{ practice_logs : "melacak"
    learning_materials ||--o{ practice_logs : "dilatih_pada"

    users {
        bigint id PK
        string name
        string school_name
        string role
        string email UK
        string password
    }
    learning_materials {
        bigint id PK
        tinyint grade_level
        string category
        string letter
        string title
        string content_text
        string phonetic_hint
        string example_sentence
        smallint order_index
    }
    assignments {
        bigint id PK
        bigint teacher_id FK
        tinyint grade_level
        string title
        string target_letters
        string module_type
        tinyint target_count
        tinyint completed_count
        date due_date
        string status
    }
    practice_logs {
        bigint id PK
        bigint learning_material_id FK
        bigint assignment_id FK
        string mode
        tinyint grade_level
        string module_type
        string game_type
        string target_value
        string submitted_value
        boolean is_correct
        tinyint stars_earned
        string feedback_message
        timestamp practiced_at
    }
    badges {
        bigint id PK
        string code UK
        string name
        string description
        string icon
        string requirement_type
        int requirement_value
    }
    app_notifications {
        bigint id PK
        bigint assignment_id FK
        string type
        string title
        string message
        boolean is_read
    }
```

### C. Daftar Endpoint REST API ([`routes/api.php`](../routes/api.php))

| Method | Endpoint | Fungsi |
| :--- | :--- | :--- |
| `GET` | `/api/materi` | Ambil daftar materi fonik A–Z (mendukung filter `?grade=`, `?category=`, `?search=`) |
| `GET` | `/api/materi/{id}` | Ambil detail 1 materi |
| `GET` | `/api/tugas` | Ambil daftar tugas guru (mendukung filter `?grade=`, `?status=`) |
| `POST` | `/api/latihan` | Simpan hasil latihan Membaca/Menulis/Game ke MySQL, perbarui progres tugas, & kembalikan respon *"Hebat!"* / *"Sedikit lagi!"* |
| `GET` | `/api/laporan` | Ambil ringkasan bintang, hari beruntun, huruf dikuasai, grafik 7 hari, & riwayat (mendukung `?module=`, `?grade=`) |
| `GET` | `/api/notifikasi` | Ambil daftar notifikasi & jumlah belum dibaca |
| `PATCH` | `/api/notifikasi/{id}/baca` | Tandai 1 notifikasi sudah dibaca |
| `PATCH` | `/api/notifikasi/baca-semua` | Tandai semua notifikasi sudah dibaca |
| `GET` | `/api/ai/status` | Cek status integrasi layanan AI terencana (`Laravel → REST API → Python FastAPI → OpenCV → ViT`) |

---

## 3. Sesi 11 & Sesi 12 — Front-End Dinamis & Fitur Lanjutan

- **UI Sesuai Mockup Figma (`LC 11`, `LC 12`, `LC 03`, `3-Menulis`):** Sidebar kiri `#2F7F7F`, kanvas `#FFF4E0`, pil `Mode Kelas` & `Mode Bebas` (`#5AA5A5`), 3 kartu modul flat (**📖 Membaca & Mendengar**, **✏️ Menulis**, **🎮 Main Game**), kartu **`🎯 Misi hari ini`**, serta logo resmi.
- **Data Dinamis dari MySQL di Halaman Utama (`/`):** Menampilkan tugas aktif guru, progres bar nyata, jumlah materi tersedia, total bintang `★`, hari beruntun `🔥`, dan lencana angka notifikasi belum dibaca di ikon `🔔`.
- **Fitur Interaktif Pembelajaran:**
  - **Membaca & Mendengar (`/membaca`):** Audio pelafalan otomatis (*Web Speech TTS* `id-ID`) + pencatatan bintang langsung via `POST /api/latihan`.
  - **Menulis (`/menulis`):** Kanvas gambar layar sentuh/mouse dengan panduan huruf A–Z, tombol `↺ Ulangi` & `Cek ✓`, serta status transparan layanan AI ViT.
  - **4 Mini-Games (`/game`):** *Tangkap Huruf*, *Susun Kata*, *Pasangkan*, dan *Tebak Huruf Awal* mengambil materi nyata dari MySQL.
- **Fitur Lanjutan Sesi 12:**
  1. **Filter:** Filter Kelas 1–6 di Beranda & Dashboard Guru; Filter Kelas + Kategori (`Huruf`, `Suku Kata`, `Kata`, `Kalimat`) + Pencarian di `/membaca`; Filter Modul & Kelas di `/laporan`.
  2. **Laporan (`/laporan`):** 4 KPI nyata (*Total Bintang, Hari Beruntun, Huruf Dikuasai, Latihan Benar*), **Grafik Bintang 7 Hari Terakhir**, daftar huruf dikuasai, dan tabel riwayat latihan.
  3. **Notifikasi (`/notifikasi` & ikon `🔔`):** Otomatis bertambah saat guru membuat tugas baru, mengirim tombol **🔔 Ingatkan**, atau saat siswa menuntaskan tugas; dilengkapi tombol *Tandai Dibaca* & *Tandai Semua Dibaca*.
  4. **CRUD Guru (`/guru/dashboard`):** Tambah/hapus Tugas Kelas, kirim Pengingat, dan tambah/hapus Materi Fonik.

---

## 4. Sesi 13 — Pengujian Sistem (Unit Test, Integration Test, UAT & Log Bug)

### A. Hasil Automated Testing (`php artisan test`)
Seluruh **12 skenario pengujian otomatis (97 assertions)** berjalan terisolasi menggunakan SQLite `:memory:` dan **LULUS 100%**:

| Jenis | File Test | Skenario yang Diuji | Hasil |
| :--- | :--- | :--- | :--- |
| **Unit** | [`HandwritingAiServiceTest.php`](../tests/Unit/HandwritingAiServiceTest.php) | Verifikasi status arsitektur AI (FastAPI + OpenCV + ViT) dilaporkan jujur tanpa prediksi palsu | ✅ PASS |
| **Unit** | [`AssignmentProgressTest.php`](../tests/Unit/AssignmentProgressTest.php) | Kalkulasi persentase progres tugas (termasuk pembagi 0) & deteksi keterlambatan (`isOverdue`) | ✅ PASS |
| **Unit** | [`LiteracyProgressServiceTest.php`](../tests/Unit/LiteracyProgressServiceTest.php) | Perhitungan *streak* harian beruntun, huruf dikuasai, grafik 7 hari, & pembukaan 5 lencana | ✅ PASS |
| **Integration** | [`ExampleTest.php`](../tests/Feature/ExampleTest.php) | Beranda `/` merespons HTTP 200 dan menampilkan tugas nyata dari database (`Huruf b dan d`) | ✅ PASS |
| **Integration** | [`TeacherLoginTest.php`](../tests/Feature/TeacherLoginTest.php) | Proteksi tamu, Register Guru, Login/Logout Guru, CRUD Tugas, Notifikasi otomatis, Pengingat, & CRUD Materi | ✅ PASS |
| **Integration** | [`StudentLearningFlowTest.php`](../tests/Feature/StudentLearningFlowTest.php) | Seluruh halaman siswa tanpa login, Filter Kelas/Kategori/Cari, Laporan berfilter, & Notifikasi | ✅ PASS |
| **Integration** | [`RestApiIntegrationTest.php`](../tests/Feature/RestApiIntegrationTest.php) | Endpoint `/api/materi`, `/api/tugas`, `POST /api/latihan` (*Hebat!* & *Sedikit lagi!*), `/api/laporan`, `/api/notifikasi`, & `/api/ai/status` | ✅ PASS |

### B. Tabel Skenario User Acceptance Test (UAT) — Siap Diisi Bersama Dosen / Teman

| Kode | Peran | Skenario Uji | Langkah Pengujian | Hasil yang Diharapkan | Status UAT (Diisi Penguji) |
| :--- | :--- | :--- | :--- | :--- | :--- |
| **UAT-01** | Siswa | Akses Beranda tanpa login | Buka `http://127.0.0.1:8000` | Langsung masuk Beranda, tampil tugas aktif & 3 kartu modul tanpa form login | ☐ Lulus / ☐ Perlu Perbaikan |
| **UAT-02** | Siswa | Pindah Mode Kelas & Mode Bebas | Klik pil `Mode Bebas` lalu `Mode Kelas`, coba filter `Kelas 1`–`Kelas 6` | Tampilan kartu tugas muncul di Mode Kelas & bersih di Mode Bebas | ☐ Lulus / ☐ Perlu Perbaikan |
| **UAT-03** | Siswa | Membaca, Filter, & Audio TTS | Buka `/membaca`, cari `"Buku"`, klik `🔊 Dengar` lalu `✓ Bisa Baca!` | Audio terbaca, muncul pesan `🌟 Hebat! +1 ★`, jumlah bintang bertambah | ☐ Lulus / ☐ Perlu Perbaikan |
| **UAT-04** | Siswa | Kanvas Menulis Layar Sentuh/Mouse | Buka `/menulis`, pilih huruf `B`/`D`, gambar di kanvas, klik `Cek ✓` | Latihan tersimpan, bintang bertambah, tombol `↺ Ulangi` membersihkan kanvas | ☐ Lulus / ☐ Perlu Perbaikan |
| **UAT-05** | Siswa | Bermain 4 Mini-Game | Buka `/game`, coba *Tangkap Huruf, Susun Kata, Pasangkan, Tebak Awal* | Jawaban benar muncul `🌟 Hebat!`, salah muncul `💛 Sedikit lagi!` | ☐ Lulus / ☐ Perlu Perbaikan |
| **UAT-06** | Siswa/Ortu | Cek Prestasi, Laporan & Notifikasi | Buka `/prestasi`, `/laporan` (coba filter modul/kelas), & klik ikon `🔔` | Lencana terbuka otomatis, grafik mingguan & riwayat muncul, notifikasi bisa ditandai dibaca | ☐ Lulus / ☐ Perlu Perbaikan |
| **UAT-07** | Guru | Register, Login & CRUD Tugas/Materi | Klik `👩‍🏫 Login Guru`, daftar/masuk, buat tugas baru, klik `🔔 Ingatkan` | Tugas baru & notifikasi pengingat langsung tampil di Beranda & ikon `🔔` siswa | ☐ Lulus / ☐ Perlu Perbaikan |
| **UAT-08** | Semua | Uji Responsivitas HP/Tablet | Perkecil jendela browser ke ukuran HP Android (`390px`) | Sidebar berubah rapi, tombol besar mudah ditekan, tidak ada overflow horizontal | ☐ Lulus / ☐ Perlu Perbaikan |

### C. Catatan Bug & Perbaikan (Bug Log)

| ID | Temuan Bug / Kendala Awal | Akar Masalah | Perbaikan yang Dilakukan | Status |
| :--- | :--- | :--- | :--- | :--- |
| **BUG-01** | Instalasi Laravel 13 gagal ekstrak paket Composer | Ekstensi PHP `zip` belum aktif di `php.ini` bawaan Laragon | Menjalankan instalasi dengan `-d extension=zip` sehingga instalasi berjalan tanpa merusak konfigurasi komputer | ✅ Selesai |
| **BUG-02** | Risiko menimpa proyek & DB lama (`literasi-ceria`) | Folder & database `literasi_ceria` sudah terpakai proyek Android lama | Memisahkan proyek ke `literasi-ceria-web` dan DB `literasi_ceria_web` | ✅ Selesai |
| **BUG-03** | Daftar profil siswa publik berisiko membuka akun teman lain | Kartu pilihan profil terbuka memungkinkan siswa memilih nama siswa lain | Menghilangkan login/pemilih profil publik siswa agar siswa SD langsung mengakses latihan secara aman | ✅ Selesai |
| **BUG-04** | Logo & tata letak awal belum sama persis dengan mockup Figma | Versi awal memakai top navbar & banner kotak toska | Membangun ulang layout memakai sidebar `#2F7F7F`, kanvas `#FFF4E0`, pil `Mode Kelas/Bebas`, 3 kartu flat, dan logo resmi transparan | ✅ Selesai |
| **BUG-05** | Data halaman utama sebelumnya masih statis | Belum ada migrasi tabel fitur & REST API di proyek baru | Membuat 6 tabel MySQL, `LiterasiCeriaSeeder`, 6 REST API controller, serta integrasi dinamis di seluruh Blade view | ✅ Selesai |
