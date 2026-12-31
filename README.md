<p align="center">
  <img src="public/images/logo-literasi-ceria.png" alt="Logo Literasi Ceria" width="160">
</p>

<h1 align="center">Literasi Ceria — Web Pembelajaran Literasi SD (Kelas 1–6)</h1>

<p align="center">
  Aplikasi web pembelajaran <strong>Membaca</strong>, <strong>Menulis</strong>, dan <strong>Mendengarkan</strong> untuk siswa Sekolah Dasar kelas 1–6 dengan antarmuka ramah anak, <strong>Mode Kelas</strong> &amp; <strong>Mode Bebas</strong>, gamifikasi bintang/lencana, serta <strong>Dashboard Guru</strong>.
</p>

---

## 📌 Gambaran Proyek

**Literasi Ceria** dikembangkan untuk mata kuliah **Proyek Perangkat Lunak** (Universitas Nusa Putra). Aplikasi ini berfokus pada kemudahan akses bagi siswa SD kelas 1–6:

- **Siswa 100% tanpa login/registrasi** — saat membuka website, siswa langsung masuk ke Beranda dan bisa belajar.
- **Autentikasi khusus Guru** — tersedia halaman **Daftar Guru** (`/guru/daftar`) dan **Login Guru** (`/guru/masuk`) untuk mengelola tugas kelas, mengirim pengingat, serta menambah/menghapus materi pembelajaran.
- **Dua Mode Pembelajaran**:
  - **Mode Kelas**: menampilkan tugas aktif dari guru, filter Kelas 1–6, dan progres penyelesaian.
  - **Mode Bebas**: latihan mandiri di rumah tanpa tugas kelas.
- **Tampilan sesuai Mockup Figma (`LC 11`, `LC 12`, `LC 03`, `3-Menulis`)** dengan desain responsif untuk laptop, tablet, dan smartphone Android.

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
| **Front-End** | Laravel Blade, HTML5, CSS3, Vanilla JavaScript, Web Speech API (`id-ID`) |
| **Database** | MySQL 8.x (`literasi_ceria_web`) |
| **REST API** | Laravel API Routes (`/api/...`) |
| **Layanan AI (Terencana)** | `Laravel → REST API → Python FastAPI → OpenCV → Vision Transformer (ViT)` *(lihat [`python-service/`](python-service/README.md))* |
| **Pengujian Otomatis** | PHPUnit / `php artisan test` (Unit & Integration Tests) |

> **Catatan Jujur Integrasi AI:** Folder [`python-service/`](python-service/) saat ini berisi kerangka awal (*stub*) FastAPI. Model Vision Transformer (ViT) pengenalan tulisan tangan belum dijalankan/dilatih sehingga aplikasi melaporkan status layanan AI secara jujur tanpa prediksi palsu.

---

## ✨ Fitur Utama

1. **Beranda Siswa (`/`)** — Mode Kelas & Mode Bebas, filter Kelas 1–6, progres tugas aktif, Misi Hari Ini, bintang (`★`), hari beruntun (`🔥`), dan lonceng notifikasi (`🔔`).
2. **Membaca & Mendengar (`/membaca`)** — 26 materi fonik A–Z (Kelas 1–6), filter kelas/kategori/pencarian, audio pelafalan bahasa Indonesia (*Web Speech TTS*), dan simpan progres via `POST /api/latihan`.
3. **Menulis (`/menulis`)** — Kanvas tulis interaktif sentuh/mouse untuk huruf A–Z dengan panduan garis, tombol `↺ Ulangi` & `Cek ✓`, serta status kesiapan layanan AI ViT.
4. **Main Game (`/game`)** — 4 mini-game interaktif berbasis data MySQL: *Tangkap Huruf*, *Susun Kata*, *Pasangkan*, dan *Tebak Huruf Awal*.
5. **Prestasi (`/prestasi`)** — 5 lencana gamifikasi (*Bintang Pertama*, *Pembaca Hebat*, *Penulis Cilik*, *Pintar Semua*, *Pemain Hebat*) terbuka otomatis dari progres nyata.
6. **Laporan (`/laporan`)** — 4 KPI ringkasan, grafik batang bintang 7 hari terakhir, filter modul & kelas, daftar huruf dikuasai, dan tabel riwayat latihan.
7. **Notifikasi (`/notifikasi`)** — Daftar notifikasi interaktif (tugas baru, pengingat guru, tugas selesai) dengan fitur *Tandai Dibaca* & *Tandai Semua Dibaca*.
8. **Dashboard Guru (`/guru/dashboard`)** — Register/Login Guru, CRUD Tugas Kelas, tombol **🔔 Ingatkan** (otomatis mengirim notifikasi), dan CRUD Materi Pembelajaran.

---

## 🗄️ Database (`literasi_ceria_web`)

Skema database MySQL mencakup 6 tabel inti aplikasi (ditambah tabel bawaan Laravel seperti `migrations`, `sessions`, `cache`, `jobs`):

1. `users` — Akun guru (`name`, `school_name`, `role`, `email`, `password`).
2. `learning_materials` — Materi fonik A–Z untuk Kelas 1–6 (`huruf`, `suku_kata`, `kata`, `kalimat`).
3. `assignments` — Tugas kelas yang dibuat guru beserta progres dan tenggat waktu.
4. `practice_logs` — Riwayat latihan Membaca, Menulis, dan Game beserta bintang & umpan balik.
5. `badges` — Daftar lencana prestasi gamifikasi.
6. `app_notifications` — Notifikasi tugas baru, pengingat guru, dan pencapaian.

Repository ini menyediakan **dua cara** menyiapkan database (pilih salah satu):
- **Cara 1 (Direkomendasikan — Laravel Migration & Seeder):** `php artisan migrate --seed`
- **Cara 2 (Import SQL langsung via phpMyAdmin / HeidiSQL / MySQL CLI):**
  - [`database/literasi_ceria_web.sql`](database/literasi_ceria_web.sql) — Struktur tabel lengkap + data awal (*seeder*) siap pakai.
  - [`database/schema.sql`](database/schema.sql) — Struktur DDL tabel saja tanpa data.

---

## 🚀 Cara Instalasi & Menjalankan di Lokal (Laragon / Windows)

### Prasyarat
- PHP 8.3+ (aktifkan ekstensi `pdo_mysql`, `mbstring`, `openssl`, `fileinfo`, `zip`)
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

4. Buat database MySQL bernama **`literasi_ceria_web`** (via phpMyAdmin / HeidiSQL / Laragon MySQL), lalu sesuaikan `DB_USERNAME` dan `DB_PASSWORD` pada file `.env` jika perlu.

```bash
# 5. Jalankan migrasi & seeder data awal
php artisan migrate --seed

# 6. Jalankan server lokal Laravel
php artisan serve
```

Buka aplikasi di browser: **`http://127.0.0.1:8000`**

### Akun Demo Guru (dari Seeder)
- **URL Login Guru:** `http://127.0.0.1:8000/guru/masuk`
- **Email:** `guru@literasiceria.sch.id`
- **Password:** `guru1234`
- *(Atau daftar akun guru baru melalui `http://127.0.0.1:8000/guru/daftar`)*

---

## 🔌 Daftar Endpoint REST API

Seluruh endpoint berada di [`routes/api.php`](routes/api.php):

| Method | Endpoint | Fungsi |
| :--- | :--- | :--- |
| `GET` | `/api/materi` | Daftar materi pembelajaran (filter `?grade=`, `?category=`, `?search=`) |
| `GET` | `/api/materi/{id}` | Detail 1 materi |
| `GET` | `/api/tugas` | Daftar tugas guru (filter `?grade=`, `?status=`) |
| `POST` | `/api/latihan` | Simpan hasil latihan, perbarui progres tugas, & kirim umpan balik otomatis |
| `GET` | `/api/laporan` | Ringkasan KPI, grafik 7 hari, huruf dikuasai, & riwayat (`?module=`, `?grade=`) |
| `GET` | `/api/notifikasi` | Daftar notifikasi & jumlah belum dibaca |
| `PATCH` | `/api/notifikasi/{id}/baca` | Tandai 1 notifikasi sudah dibaca |
| `PATCH` | `/api/notifikasi/baca-semua` | Tandai semua notifikasi sudah dibaca |
| `GET` | `/api/ai/status` | Status kesiapan layanan AI tulisan tangan (FastAPI + OpenCV + ViT) |

---

## ✅ Pengujian Otomatis (`php artisan test`)

Jalankan pengujian unit & integrasi (menggunakan SQLite `:memory:` sehingga tidak mengganggu database MySQL):

```bash
php artisan test
```

Hasil pengujian mencakup **12 skenario test (97 assertions)** pada folder [`tests/Unit`](tests/Unit) dan [`tests/Feature`](tests/Feature).

---

## 📚 Dokumentasi Tugas

- **Dokumentasi Lengkap Sesi 6–13 (ERD, REST API, Hasil Test, Lembar UAT & Bug Log):** [`docs/PANDUAN_LAPORAN_SESI_6-13.md`](docs/PANDUAN_LAPORAN_SESI_6-13.md)
- **Diagram Use Case:** [`docs/usecase.png`](docs/usecase.png)
- **Kerangka Layanan AI Python:** [`python-service/README.md`](python-service/README.md)
