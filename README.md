<p align="center">
  <img src="public/images/logo-literasi-ceria.png" alt="Logo Literasi Ceria" width="160">
</p>

<h1 align="center">Literasi Ceria — Web Pembelajaran Literasi SD (Kelas 1–6)</h1>

<p align="center">
  Aplikasi web responsif pembelajaran <strong>Membaca</strong>, <strong>Menulis</strong>, dan <strong>Mendengarkan</strong> untuk siswa Sekolah Dasar kelas 1–6 sesuai <strong>PRD Literasi Ceria</strong>, dengan antarmuka ramah anak, <strong>Mode Kelas</strong> &amp; <strong>Mode Bebas</strong>, <strong>Web Speech API (TTS &amp; STT)</strong>, gamifikasi bintang/lencana/peringkat, <strong>Akses Orang Tua (View-Only)</strong>, serta <strong>Dashboard Guru</strong>.
</p>

---

## 📌 Gambaran Proyek & Kesesuaian PRD

**Literasi Ceria** dikembangkan untuk mata kuliah **Proyek Perangkat Lunak** (Universitas Nusa Putra). Seluruh fitur disesuaikan dengan **Product Requirements Document (PRD)** serta kebutuhan keamanan bagi siswa SD:

- **Siswa 100% Tanpa Login & Tanpa Daftar Akun Terbuka** — siswa SD langsung masuk ke Beranda tanpa kata sandi dan tidak dapat membuka akun siswa lain secara acak.
- **Autentikasi Khusus Guru (FR-02)** — halaman **Daftar Guru** (`/guru/daftar`) dan **Login Guru** (`/guru/masuk`) untuk mengelola tugas kelas, mengirim pengingat, serta menambah/menghapus materi pembelajaran.
- **Akses Orang Tua View-Only (FR-03)** — tautan khusus per kelas `/orang-tua/{token}` (contoh: `/orang-tua/ORTU-LC-KELAS-1`) agar orang tua dapat memantau bintang, hari beruntun, huruf dikuasai, grafik mingguan, dan status tugas anak tanpa hak ubah data.
- **Dual Mode (FR-04)** — **Mode Kelas** (tugas guru + status `belum_dikerjakan`, `selesai`, `terlambat`) dan **Mode Bebas** (latihan mandiri di rumah).
- **3 Modul Utama + 4 Mini-Games (FR-05, FR-06, FR-07, FR-08)**:
  - **Membaca & Mendengar (`/membaca`)**: 26 materi fonik A–Z (Kelas 1–6), tombol audio contoh (**TTS `id-ID`**), tombol rekam suara (**Web Speech API STT `id-ID`**), dan tombol alternatif `✓ Bisa Baca!` dengan umpan balik otomatis *"Hebat!"* / *"Sedikit lagi!"*.
  - **Menulis (`/menulis`)**: kanvas *tracing* layar sentuh/mouse garis putus-putus A–Z + status transparan layanan AI **Python FastAPI + OpenCV + Vision Transformer (ViT)**.
  - **Main Game (`/game`)**: *Tangkap Huruf*, *Susun Kata*, *Pasangkan*, dan *Tebak Huruf Awal*.
- **Prestasi, Papan Peringkat, Laporan, Notifikasi & Pengaturan (FR-09 s.d. FR-12)**:
  - **Prestasi (`/prestasi`)**: 5 lencana resmi PRD (*Bintang Pertama, Pembaca Hebat, Penulis Cilik, Pintar Semua, Pemain Hebat*) + **Papan Peringkat Kelas (Kelas 1–6)**.
  - **Laporan (`/laporan`)**: 4 KPI, grafik bintang 7 hari terakhir, huruf dikuasai, progres tugas, filter modul/kelas, dan riwayat latihan.
  - **Notifikasi (`/notifikasi`)**: notifikasi *in-app* otomatis untuk tugas baru, pengingat guru, tugas melewati tenggat (`terlambat`), dan tugas selesai (disertai kolom kesiapan `terkirim_fcm` untuk FCM Web Push).
  - **Pengaturan (`/pengaturan`)**: pengaturan suara audio bacaan, kecepatan suara (Pelan/Normal), mode teks besar ramah anak, informasi sekolah, status layanan AI, dan daftar tautan View-Only Orang Tua.

---

## 👥 Tim Pengembang

- **Project Manager:** Zarfan Azka
- **Finance & Marketing Officer:** Ikhsanuril Al Fayadh
- **System Analyst & Database Developer:** Sukma Sumap Praja
- **UI/UX Designer & Software Tester:** Moh Rizki Muslim
- **Developer & AI/ML Developer:** Faisal Arif Sulistyo

---

## 🛠️ Teknologi yang Digunakan

| Lapisan | Teknologi |
| :--- | :--- |
| **Framework Utama** | Laravel 13 (`laravel/framework ^13`) + PHP 8.3+ |
| **Front-End** | Laravel Blade, HTML5, CSS3, Vanilla JavaScript, Web Speech API (TTS & STT `id-ID`) |
| **Database** | MySQL 8.x (`literasi_ceria_web` — seluruh tabel & kolom inti berbahasa Indonesia) |
| **REST API** | Laravel API Routes (`/api/...`) |
| **Layanan AI (Terencana)** | `Laravel → REST API → Python FastAPI → OpenCV → Vision Transformer (ViT)` *(lihat [`python-service/`](python-service/README.md))* |
| **Pengujian Otomatis** | PHPUnit / `php artisan test` (Unit & Integration Tests — 12 tests, 118 assertions) |

> **Catatan Jujur Integrasi AI & FCM:** Folder [`python-service/`](python-service/) berisi kerangka awal (*stub*) FastAPI (model ViT belum dilatih/diaktifkan sehingga aplikasi menampilkan status belum aktif secara jujur tanpa prediksi palsu). Notifikasi *in-app* berjalan penuh di database dan kolom `terkirim_fcm` disiapkan untuk konfigurasi Firebase Cloud Messaging (FCM) pada tahap produksi.

---

## 🗄️ Struktur Database MySQL Bahasa Indonesia (`literasi_ceria_web`)

Seluruh 8 tabel utama aplikasi menggunakan penamaan **Bahasa Indonesia** yang jelas dan mudah dijelaskan saat presentasi:

| No | Nama Tabel | Fungsi Utama | Kolom Utama |
| :--- | :--- | :--- | :--- |
| 1 | `sekolah` | Master data sekolah dasar | `id`, `nama_sekolah`, `npsn`, `alamat` |
| 2 | `pengguna` | Akun login khusus guru | `id`, `sekolah_id`, `nama`, `nama_sekolah`, `peran`, `email`, `password` |
| 3 | `kelas` | Daftar Kelas 1–6 & token View-Only Orang Tua | `id`, `sekolah_id`, `guru_id`, `nama_kelas`, `tingkat_kelas`, `token_orang_tua` |
| 4 | `materi_belajar` | 26 materi fonik A–Z (huruf, suku kata, kata, kalimat) | `id`, `tingkat_kelas`, `kategori`, `huruf`, `judul`, `teks_materi`, `cara_baca`, `contoh_kalimat`, `urutan` |
| 5 | `tugas_kelas` | Tugas guru dengan status PRD | `id`, `kelas_id`, `guru_id`, `tingkat_kelas`, `judul`, `deskripsi`, `huruf_target`, `jenis_modul`, `jumlah_target`, `jumlah_selesai`, `batas_waktu`, `status` (`belum_dikerjakan`/`selesai`/`terlambat`) |
| 6 | `riwayat_latihan` | Log hasil Membaca/STT, Menulis, & Game | `id`, `materi_belajar_id`, `tugas_kelas_id`, `mode_belajar`, `tingkat_kelas`, `jenis_modul`, `jenis_game`, `nilai_target`, `jawaban_siswa`, `skor_kepercayaan`, `apakah_benar`, `bintang_didapat`, `pesan_umpan_balik`, `waktu_latihan` |
| 7 | `lencana` | Master 5 lencana resmi PRD | `id`, `kode`, `nama`, `deskripsi`, `ikon`, `jenis_syarat`, `nilai_syarat` |
| 8 | `notifikasi` | Pemberitahuan in-app & kesiapan FCM | `id`, `tugas_kelas_id`, `penerima`, `jenis`, `judul`, `pesan`, `sudah_dibaca`, `terkirim_fcm` |

*(Selain 8 tabel inti tersebut, terdapat tabel sistem bawaan Laravel seperti `migrations`, `sessions`, `cache`, dan `jobs`.)*

Repository ini menyediakan **dua cara** menyiapkan database (pilih salah satu):
- **Cara 1 (Direkomendasikan — Laravel Migration & Seeder):** `php artisan migrate --seed`
- **Cara 2 (Import SQL langsung via phpMyAdmin / HeidiSQL / MySQL CLI):**
  - [`database/literasi_ceria_web.sql`](database/literasi_ceria_web.sql) — Struktur tabel Bahasa Indonesia lengkap + data awal (*seeder*) siap pakai.
  - [`database/schema.sql`](database/schema.sql) — Struktur DDL tabel Bahasa Indonesia saja tanpa data.

---

## 🚀 Cara Instalasi & Menjalankan di Lokal (Laragon / Windows)

### Prasyarat
- PHP 8.3+ (ekstensi `pdo_mysql`, `mbstring`, `openssl`, `fileinfo`, `zip`)
- Composer 2.x
- MySQL 8.x / Laragon

### Langkah Instalasi

```bash
# 1. Clone repository
git clone https://github.com/sumap17/literasi-ceria-app.git
cd literasi-ceria-app

# 2. Instal dependency PHP
composer install

# 3. Salin konfigurasi lingkungan & buat APP_KEY
cp .env.example .env
php artisan key:generate
```

4. Buat database MySQL bernama **`literasi_ceria_web`** (via phpMyAdmin / HeidiSQL / Laragon MySQL), lalu sesuaikan `DB_USERNAME` dan `DB_PASSWORD` di `.env` jika perlu.

```bash
# 5. Jalankan migrasi & seeder data awal
php artisan migrate --seed

# 6. Jalankan server lokal Laravel
php artisan serve
```

Buka aplikasi di browser: **`http://127.0.0.1:8000`**

### Akun Demo & Tautan Cepat (dari Seeder)
- **Beranda Siswa (Tanpa Login):** `http://127.0.0.1:8000`
- **Login Guru:** `http://127.0.0.1:8000/guru/masuk` (`guru@literasiceria.sch.id` / `guru1234`)
- **Laporan Orang Tua Kelas 1 (View-Only):** `http://127.0.0.1:8000/orang-tua/ORTU-LC-KELAS-1` *(tersedia `KELAS-1` s.d. `KELAS-6`)*

---

## 🔌 Daftar Endpoint REST API

Seluruh endpoint berada di [`routes/api.php`](routes/api.php):

| Method | Endpoint | Fungsi |
| :--- | :--- | :--- |
| `GET` | `/api/materi` | Daftar materi dari tabel `materi_belajar` (filter `?grade=`, `?category=`, `?search=`) |
| `GET` | `/api/materi/{id}` | Detail 1 materi belajar |
| `GET` | `/api/tugas` | Daftar tugas dari `tugas_kelas` beserta status otomatis `belum_dikerjakan`/`selesai`/`terlambat` |
| `POST` | `/api/latihan` | Simpan hasil latihan (+ `skor_kepercayaan` STT/AI) ke `riwayat_latihan`, perbarui progres tugas, & kirim umpan balik *"Hebat!"* / *"Sedikit lagi!"* |
| `GET` | `/api/laporan` | Ringkasan KPI, grafik 7 hari, **Papan Peringkat Kelas**, huruf dikuasai, & riwayat (`?module=`, `?grade=`) |
| `GET` | `/api/notifikasi` | Daftar notifikasi dari tabel `notifikasi` & jumlah belum dibaca |
| `PATCH` | `/api/notifikasi/{id}/baca` | Tandai 1 notifikasi sudah dibaca |
| `PATCH` | `/api/notifikasi/baca-semua` | Tandai semua notifikasi sudah dibaca |
| `GET` | `/api/ai/status` | Status kesiapan layanan AI tulisan tangan (`FastAPI + OpenCV + ViT`) |

---

## ✅ Pengujian Otomatis (`php artisan test`)

```bash
php artisan test
```

Seluruh **12 skenario pengujian otomatis (118 assertions)** pada [`tests/Unit`](tests/Unit) dan [`tests/Feature`](tests/Feature) lulus 100% menggunakan SQLite `:memory:`.

---

## 📚 Dokumentasi Tugas

- **Dokumentasi Lengkap Sesi 6–13 (Kesesuaian PRD, ERD Bahasa Indonesia, REST API, Hasil Test, Lembar UAT & Bug Log):** [`docs/PANDUAN_LAPORAN_SESI_6-13.md`](docs/PANDUAN_LAPORAN_SESI_6-13.md)
- **Diagram Use Case:** [`docs/usecase.png`](docs/usecase.png)
- **Kerangka Layanan AI Python:** [`python-service/README.md`](python-service/README.md)
