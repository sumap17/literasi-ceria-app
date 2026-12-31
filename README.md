<p align="center">
  <img src="public/images/logo-literasi-ceria.png" alt="Logo Literasi Ceria" width="160">
</p>

<h1 align="center">Literasi Ceria — Web Pembelajaran Literasi SD (Kelas 1–6)</h1>

<p align="center">
  Aplikasi web responsif pembelajaran <strong>Membaca</strong>, <strong>Menulis</strong>, dan <strong>Mendengarkan</strong> untuk siswa Sekolah Dasar kelas 1–6 sesuai <strong>PRD Literasi Ceria</strong>, memadukan <strong>Laravel 13 + MySQL</strong>, <strong>Web Speech API (TTS &amp; STT)</strong>, serta layanan AI <strong>Python FastAPI + OpenCV + Vision Transformer (ViT)</strong> aktif untuk pengenalan huruf tulisan tangan.
</p>

---

## 📌 Gambaran Proyek & Kesesuaian PRD

**Literasi Ceria** dikembangkan untuk mata kuliah **Proyek Perangkat Lunak** (Universitas Nusa Putra). Seluruh fitur disesuaikan dengan **Product Requirements Document (PRD)** serta kebutuhan keamanan bagi siswa SD:

- **Siswa 100% Tanpa Login & Tanpa Daftar Akun Terbuka** — siswa SD langsung masuk ke Beranda tanpa kata sandi dan tidak dapat membuka akun siswa lain secara acak.
- **Autentikasi Khusus Guru (FR-02)** — halaman **Daftar Guru** (`/guru/daftar`) dan **Login Guru** (`/guru/masuk`) untuk mengelola tugas kelas, mengirim pengingat, serta menambah/menghapus materi pembelajaran.
- **Akses Orang Tua View-Only (FR-03)** — tautan khusus per kelas `/orang-tua/{token}` (contoh: `/orang-tua/ORTU-LC-KELAS-1`) agar orang tua dapat memantau bintang, hari beruntun, huruf dikuasai, grafik mingguan, dan status tugas anak tanpa hak ubah data.
- **Dual Mode (FR-04)** — **Mode Kelas** (tugas guru + status `belum_dikerjakan`, `selesai`, `terlambat`) dan **Mode Bebas** (latihan mandiri di rumah).
- **3 Modul Utama + 4 Mini-Games (FR-05 s.d. FR-08)**:
  - **Membaca & Mendengar (`/membaca`)**: 26 materi fonik A–Z (Kelas 1–6), tombol audio contoh (**TTS `id-ID`**), tombol rekam suara (**Web Speech API STT `id-ID`**), dan tombol alternatif `✓ Bisa Baca!` dengan umpan balik otomatis *"Hebat!"* / *"Sedikit lagi!"*.
  - **Menulis (`/menulis`)**: kanvas *tracing* layar sentuh/mouse garis putus-putus A–Z yang terhubung langsung ke layanan AI **`Python FastAPI → OpenCV → Vision Transformer (ViT)`** (terlatih **96,00%** akurasi validasi, 26 kelas A–Z) melalui endpoint `POST /api/menulis/prediksi`.
  - **Main Game (`/game`)**: *Tangkap Huruf*, *Susun Kata*, *Pasangkan*, dan *Tebak Huruf Awal*.
- **Prestasi, Papan Peringkat, Laporan, Notifikasi & Pengaturan (FR-09 s.d. FR-12)**:
  - **Prestasi (`/prestasi`)**: 5 lencana resmi PRD + **Papan Peringkat Kelas (Kelas 1–6)**.
  - **Laporan (`/laporan`)**: 4 KPI, grafik bintang 7 hari terakhir, huruf dikuasai, progres tugas, filter modul/kelas, dan riwayat latihan.
  - **Notifikasi (`/notifikasi`)**: notifikasi *in-app* otomatis untuk tugas baru, pengingat guru, tugas melewati tenggat (`terlambat`), dan tugas selesai (disertai kolom kesiapan `terkirim_fcm`).
  - **Pengaturan (`/pengaturan`)**: pengaturan suara audio bacaan, kecepatan suara (Pelan/Normal), mode teks besar ramah anak, info sekolah, status live layanan AI ViT, dan tautan View-Only Orang Tua.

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
| **Database** | MySQL 8.x (`literasi_ceria_web` — seluruh 8 tabel & kolom inti berbahasa Indonesia) |
| **REST API** | Laravel API Routes (`/api/...`) |
| **Layanan AI (Aktif)** | `Laravel 13 → REST API → Python FastAPI → OpenCV → Vision Transformer (ViT)` (akurasi validasi **96,00%**, bobot siap pakai di [`python-service/vit_huruf_model/`](python-service/vit_huruf_model/)) |
| **Pengujian Otomatis** | PHPUnit (`14 tests, 133 assertions`) + Python `unittest` (`5 tests`) = **19/19 lulus 100%** |

---

## 🗄️ Struktur Database MySQL Bahasa Indonesia (`literasi_ceria_web`)

Seluruh **8 tabel utama** menggunakan penamaan **Bahasa Indonesia** yang jelas dan mudah dijelaskan saat presentasi:

1. `sekolah` — Master data sekolah (`nama_sekolah`, `npsn`, `alamat`).
2. `pengguna` — Akun login khusus guru (`sekolah_id`, `nama`, `nama_sekolah`, `peran`, `email`, `password`).
3. `kelas` — Daftar Kelas 1–6 & `token_orang_tua` untuk akses *View-Only*.
4. `materi_belajar` — 26 materi fonik A–Z (`tingkat_kelas`, `kategori`, `huruf`, `judul`, `teks_materi`, `cara_baca`, `contoh_kalimat`, `urutan`).
5. `tugas_kelas` — Tugas guru (`kelas_id`, `guru_id`, `tingkat_kelas`, `judul`, `huruf_target`, `jenis_modul`, `jumlah_target`, `jumlah_selesai`, `batas_waktu`, `status`).
6. `riwayat_latihan` — Log latihan Membaca/STT, Menulis (OpenCV+ViT), & Game (`nilai_target`, `jawaban_siswa`, `skor_kepercayaan`, `apakah_benar`, `bintang_didapat`, `pesan_umpan_balik`, `waktu_latihan`).
7. `lencana` — Master 5 lencana resmi PRD (`kode`, `nama`, `deskripsi`, `ikon`, `jenis_syarat`, `nilai_syarat`).
8. `notifikasi` — Pemberitahuan *in-app* & kesiapan FCM (`tugas_kelas_id`, `penerima`, `jenis`, `judul`, `pesan`, `sudah_dibaca`, `terkirim_fcm`).

Pilihan setup database:
- **Cara 1 (Laravel Migration & Seeder):** `php artisan migrate --seed`
- **Cara 2 (Import SQL langsung):** [`database/literasi_ceria_web.sql`](database/literasi_ceria_web.sql) (struktur + data awal) atau [`database/schema.sql`](database/schema.sql) (DDL saja).

---

## 🚀 Cara Instalasi & Menjalankan di Lokal (Laragon / Windows)

```bash
# 1. Clone & instal Laravel
git clone https://github.com/sumap17/literasi-ceria-app.git
cd literasi-ceria-app
composer install
cp .env.example .env
php artisan key:generate
# Buat database MySQL `literasi_ceria_web`, lalu:
php artisan migrate --seed

# 2. Jalankan server Laravel (Terminal 1)
php artisan serve

# 3. Jalankan layanan AI OpenCV + Vision Transformer (Terminal 2)
cd python-service
pip install -r requirements.txt
uvicorn main:app --host 127.0.0.1 --port 8001
```

Buka aplikasi di browser: **`http://127.0.0.1:8000`**
- **Login Guru Demo:** `http://127.0.0.1:8000/guru/masuk` (`guru@literasiceria.sch.id` / `guru1234`)
- **Laporan Orang Tua Kelas 1 (View-Only):** `http://127.0.0.1:8000/orang-tua/ORTU-LC-KELAS-1`

---

## 🔌 Daftar Endpoint REST API ([`routes/api.php`](routes/api.php))

| Method | Endpoint | Fungsi |
| :--- | :--- | :--- |
| `GET` | `/api/materi` | Daftar materi dari `materi_belajar` (filter `?grade=`, `?category=`, `?search=`) |
| `GET` | `/api/materi/{id}` | Detail 1 materi belajar |
| `GET` | `/api/tugas` | Daftar tugas dari `tugas_kelas` (`belum_dikerjakan`/`selesai`/`terlambat`) |
| `POST` | `/api/latihan` | Simpan hasil Membaca/STT & Game ke `riwayat_latihan` |
| `POST` | `/api/menulis/prediksi` | Kirim kanvas PNG ke **FastAPI → OpenCV → Vision Transformer (ViT)** & simpan hasil ke `riwayat_latihan` |
| `GET` | `/api/laporan` | Ringkasan KPI, grafik 7 hari, Papan Peringkat Kelas, & riwayat |
| `GET` / `PATCH` | `/api/notifikasi` | Daftar notifikasi & tandai sudah dibaca |
| `GET` | `/api/ai/status` | Cek status live layanan AI OpenCV + Vision Transformer (ViT) |

---

## ✅ Pengujian Otomatis (19/19 Lulus)

```bash
# Pengujian Unit & Integrasi Laravel (14 tests, 133 assertions)
php artisan test

# Pengujian Unit & Integrasi Python OpenCV + ViT + FastAPI (5 tests)
cd python-service
python -m unittest test_ai_service.py -v
```

---

## 📚 Dokumentasi Tugas

- **Dokumentasi Lengkap Sesi 6–13 (Kesesuaian PRD, ERD Bahasa Indonesia, Hasil Test, Lembar UAT & Bug Log Pelatihan ViT):** [`docs/PANDUAN_LAPORAN_SESI_6-13.md`](docs/PANDUAN_LAPORAN_SESI_6-13.md)
- **Diagram Use Case:** [`docs/usecase.png`](docs/usecase.png)
- **Dokumentasi Layanan AI OpenCV + ViT:** [`python-service/README.md`](python-service/README.md)
