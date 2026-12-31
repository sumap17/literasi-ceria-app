# Dokumentasi Implementasi & Pengujian — Web Literasi Ceria (Sesi 6 – Sesi 13)

> [!NOTE]
> Dokumen ini disusun sebagai bahan laporan mata kuliah **Proyek Perangkat Lunak** (Universitas Nusa Putra — Dosen: Anggun Fergina, M.Kom) berdasarkan implementasi nyata pada repository [`sumap17/literasi-ceria-app`](https://github.com/sumap17/literasi-ceria-app). Seluruh 8 tabel & kolom inti database menggunakan **Bahasa Indonesia**, dan modul **Menulis** kini sudah terintegrasi penuh dengan **OpenCV + Vision Transformer (ViT)** terlatih (**96,00%** akurasi validasi).

---

## 1. Sesi 6 — Persiapan Lingkungan Pengembangan

- **Framework & Bahasa:** Laravel `13.49.0`, PHP `8.3.36` (Laragon), Composer `2.11.4`, Blade, HTML5, CSS3, Vanilla JavaScript, Web Speech API (TTS & STT `id-ID`).
- **Database & Server Lokal:** MySQL `8.4.3` (`127.0.0.1:3306`), nama database `literasi_ceria_web`, server Laravel `http://127.0.0.1:8000`.
- **Layanan AI Python:** Python `3.14.7`, FastAPI `0.168.1`, OpenCV `5.1.0`, PyTorch `2.15.0+cpu`, Hugging Face Transformers `5.27.1` (`ViTForImageClassification`), berjalan di `http://127.0.0.1:8001`.
- **Pengelolaan Versi (Git):** Repository GitHub aktif di `https://github.com/sumap17/literasi-ceria-app`.

---

## 2. Sesi 7 — Implementasi Tahap 1 (Back-End, Autentikasi, Database Bahasa Indonesia & REST API)

### A. Modul Akses & Autentikasi (Sesuai PRD FR-01, FR-02, FR-03)
- **Siswa SD (Kelas 1–6 — FR-01):** Mengakses Beranda & seluruh modul pembelajaran **tanpa login/register** dan tanpa daftar akun siswa terbuka.
- **Guru (FR-02):** Register Guru (`GET/POST /guru/daftar`), Login Guru (`GET/POST /guru/masuk`), Logout (`POST /guru/keluar`), serta Dashboard CRUD (`/guru/dashboard`, dilindungi middleware `auth`) di [`TeacherAuthController.php`](../app/Http/Controllers/TeacherAuthController.php). Akun demo seeder: `guru@literasiceria.sch.id` / `guru1234` (*Ibu Sari Wijaya — SDN 1 Harapan Bangsa*).
- **Orang Tua (FR-03 — View-Only):** Mengakses laporan perkembangan anak secara *lihat saja* melalui tautan bertoken kelas `/orang-tua/{token}` (contoh: `/orang-tua/ORTU-LC-KELAS-1`) di [`ParentReportController.php`](../app/Http/Controllers/ParentReportController.php).

### B. Skema Database MySQL Bahasa Indonesia (`literasi_ceria_web`)

File SQL tersedia di [`database/schema.sql`](../database/schema.sql) dan [`database/literasi_ceria_web.sql`](../database/literasi_ceria_web.sql), serta migrasi resmi Laravel di [`database/migrations/`](../database/migrations/).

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
| `GET` | `/api/materi` | Daftar materi dari `materi_belajar` (filter `?grade=`, `?category=`, `?search=`) |
| `GET` | `/api/materi/{id}` | Detail 1 materi |
| `GET` | `/api/tugas` | Daftar tugas dari `tugas_kelas` (`belum_dikerjakan`/`selesai`/`terlambat`) |
| `POST` | `/api/latihan` | Simpan hasil latihan Membaca/STT & Game ke `riwayat_latihan` |
| `POST` | `/api/menulis/prediksi` | Kirim gambar kanvas PNG base64 ke **FastAPI → OpenCV → Vision Transformer (ViT)**, simpan `jawaban_siswa` & `skor_kepercayaan` ke `riwayat_latihan`, lalu kembalikan umpan balik *"Hebat!"* / *"Sedikit lagi!"* |
| `GET` | `/api/laporan` | Ringkasan KPI, grafik 7 hari, Papan Peringkat Kelas, huruf dikuasai, & riwayat |
| `GET` / `PATCH` | `/api/notifikasi` | Daftar notifikasi & tandai sudah dibaca |
| `GET` | `/api/ai/status` | Cek status live layanan AI (`FastAPI + OpenCV + ViT`) |

---

## 3. Sesi 11 & Sesi 12 — Front-End Dinamis & Integrasi OpenCV + Vision Transformer (ViT)

- **UI Sesuai Mockup Figma (`LC 11`, `LC 12`, `LC 03`, `3-Menulis`):** Sidebar kiri `#2F7F7F`, kanvas `#FFF4E0`, pil `Mode Kelas` & `Mode Bebas`, 3 kartu modul flat, kartu `🎯 Misi hari ini`, dan logo resmi.
- **Satu Fitur Terpadu OpenCV + Vision Transformer (ViT) pada Modul Menulis (`/menulis`):**
  1. Siswa menulis huruf A–Z di kanvas layar sentuh/mouse (`menulis.blade.php`) dan menekan **`Cek ✓`**.
  2. Browser mengekspor `canvas.toDataURL('image/png')` ke Laravel `POST /api/menulis/prediksi`.
  3. Laravel meneruskannya ke Python FastAPI (`POST /api/predict-handwriting`).
  4. **OpenCV (`preprocessing.py`)** melakukan komposisi latar putih untuk PNG RGBA transparan, grayscale, GaussianBlur, binarisasi Otsu, deteksi kanvas kosong, pemotongan bounding box kontur huruf, padding persegi anti-distorsi, dan resize ke `48×48 RGB`.
  5. **Vision Transformer (`ViTForImageClassification`, 430.618 parameter, akurasi validasi 96,00%)** memprediksi huruf A–Z beserta top-3 kandidat dan persentase keyakinan.
  6. Laravel menyimpan hasil ke tabel `riwayat_latihan`, menaikkan progres `tugas_kelas`, dan menampilkan umpan balik otomatis *"Hebat!"* atau *"Sedikit lagi!"*.

---

## 4. Sesi 13 — Pengujian Sistem (Unit Test, Integration Test, UAT & Catatan Bug Pelatihan ViT)

### A. Hasil Automated Testing (Total 19/19 Test Lulus 100%)

#### 1) Pengujian Laravel (`php artisan test`) — **14/14 Lulus (133 Assertions)**
| Jenis | File Test | Skenario yang Diuji | Hasil |
| :--- | :--- | :--- | :--- |
| **Unit** | [`HandwritingAiServiceTest.php`](../tests/Unit/HandwritingAiServiceTest.php) | Status live FastAPI+ViT terhubung (`terhubung: true`) & status jujur saat offline/nonaktif | ✅ PASS |
| **Unit** | [`AssignmentProgressTest.php`](../tests/Unit/AssignmentProgressTest.php) | Persentase progres tugas & deteksi status `belum_dikerjakan`/`selesai`/`terlambat` | ✅ PASS |
| **Unit** | [`LiteracyProgressServiceTest.php`](../tests/Unit/LiteracyProgressServiceTest.php) | Streak harian, huruf dikuasai, grafik 7 hari, 5 lencana, sinkronisasi tugas terlambat, & Papan Peringkat Kelas | ✅ PASS |
| **Integration** | [`ExampleTest.php`](../tests/Feature/ExampleTest.php) | Beranda `/` merespons HTTP 200 dengan tugas nyata dari `tugas_kelas` | ✅ PASS |
| **Integration** | [`TeacherLoginTest.php`](../tests/Feature/TeacherLoginTest.php) | Proteksi tamu, Register/Login/Logout Guru di `pengguna` & `sekolah`, CRUD tugas & materi, notifikasi | ✅ PASS |
| **Integration** | [`StudentLearningFlowTest.php`](../tests/Feature/StudentLearningFlowTest.php) | Seluruh halaman siswa tanpa login, STT, Papan Peringkat, Pengaturan, Orang Tua View-Only (200 & 404), Notifikasi | ✅ PASS |
| **Integration** | [`RestApiIntegrationTest.php`](../tests/Feature/RestApiIntegrationTest.php) | Endpoint `/api/materi`, `/api/tugas`, `/api/latihan`, **`POST /api/menulis/prediksi` (OpenCV+ViT & kanvas kosong)**, `/api/laporan`, `/api/notifikasi`, `/api/ai/status` | ✅ PASS |

#### 2) Pengujian Python AI (`python -m unittest test_ai_service.py -v`) — **5/5 Lulus (0,98 detik)**
| Jenis | Skenario di [`test_ai_service.py`](../python-service/test_ai_service.py) | Hasil |
| :--- | :--- | :--- |
| **Unit (OpenCV)** | Deteksi kanvas PNG RGBA transparan kosong (`is_empty=True`) | ✅ PASS |
| **Unit (OpenCV)** | Komposisi PNG RGBA transparan warna kuas `#2F7F7F` ke latar putih → biner Otsu → `48×48 RGB` | ✅ PASS |
| **Integration (FastAPI)** | `GET /health` mengembalikan `model_loaded: true` dan `val_accuracy_percent: 96.0` | ✅ PASS |
| **Integration (ViT)** | `POST /api/predict-handwriting` mengenali 7 huruf uji (`A, B, D, M, O, S, Z`) dengan `is_correct: true` | ✅ PASS |
| **Integration (Edge Case)** | Gambar huruf `D` untuk target `B` mengembalikan `is_correct: false` (*"Sedikit lagi!"*) & kanvas kosong ditolak rapi | ✅ PASS |

#### 3) Hasil Pelatihan Vision Transformer (`python-service/vit_huruf_model/training_metrics.json`)
- **Dataset:** 3.120 gambar latih & 650 gambar validasi (26 kelas `A–Z`, 21 font cetak/tulisan tangan + augmentasi OpenCV).
- **Arsitektur:** `ViTForImageClassification` (`48×48`, `patch 8×8` = 36 patch + 1 `[CLS]`, 3 Transformer Encoder layer, 4 attention heads, `hidden_size=128`, **430.618 parameter**).
- **Hasil Pelatihan:** 22 epoch dalam 276,37 detik pada CPU → **`train_acc = 99,0%`**, **akurasi validasi terbaik = `96,00%`** (Epoch 18/22).
- **Verifikasi Browser Live (`http://127.0.0.1:8000/menulis?huruf=O`):** Menggambar huruf `O` langsung di kanvas browser memanggil `POST /api/menulis/prediksi` (HTTP 201), OpenCV + ViT mengenali **`O (65,4%)`** (kandidat berikutnya `Q 33,2%`, `C 0,5%`), bintang naik `★ 1 → ★ 2`, dan tercatat nyata di tabel `riwayat_latihan`.

### B. Tabel Skenario User Acceptance Test (UAT) — Siap Diisi Bersama Dosen / Teman

| Kode | Peran | Skenario Uji | Langkah Pengujian | Hasil yang Diharapkan | Status UAT (Diisi Penguji) |
| :--- | :--- | :--- | :--- | :--- | :--- |
| **UAT-01** | Siswa | Akses Beranda tanpa login | Buka `http://127.0.0.1:8000` | Langsung masuk Beranda, tampil tugas aktif `Belum Dikerjakan` & 3 kartu modul | ☐ Lulus / ☐ Perlu Perbaikan |
| **UAT-02** | Siswa | Pindah Mode Kelas & Mode Bebas | Klik `Mode Bebas` lalu `Mode Kelas`, coba filter `Kelas 1`–`Kelas 6` | Kartu tugas tampil di Mode Kelas & bersih di Mode Bebas | ☐ Lulus / ☐ Perlu Perbaikan |
| **UAT-03** | Siswa | Membaca, Audio TTS & Rekam Suara STT | Buka `/membaca`, cari `"Buku"`, klik `🔊 Dengar`, coba `🎙️ Ucapkan` / `✓ Bisa Baca!` | Audio terbaca, muncul `🌟 Hebat! +1 ★` atau `💛 Sedikit lagi!`, bintang bertambah | ☐ Lulus / ☐ Perlu Perbaikan |
| **UAT-04** | Siswa | Menulis dengan AI OpenCV + ViT | Buka `/menulis`, coba klik `Cek ✓` saat kosong lalu gambar huruf target dan klik `Cek ✓` | Kanvas kosong ditolak ramah; huruf benar dikenali AI ViT dengan persentase keyakinan & bintang bertambah | ☐ Lulus / ☐ Perlu Perbaikan |
| **UAT-05** | Siswa | Bermain 4 Mini-Game | Buka `/game`, coba *Tangkap Huruf, Susun Kata, Pasangkan, Tebak Awal* | Jawaban benar muncul `🌟 Hebat!`, salah muncul `💛 Sedikit lagi!` | ☐ Lulus / ☐ Perlu Perbaikan |
| **UAT-06** | Siswa | Cek Prestasi, Peringkat & Pengaturan | Buka `/prestasi` & `/pengaturan` (ubah kecepatan suara & ukuran huruf besar) | 5 lencana & Papan Peringkat Kelas akurat; pengaturan tersimpan & teks membesar | ☐ Lulus / ☐ Perlu Perbaikan |
| **UAT-07** | Orang Tua | Akses Laporan View-Only | Buka `/orang-tua/ORTU-LC-KELAS-1` dari menu Pengaturan/Laporan | Tampil badge `Mode Lihat Saja (View-Only)`, 4 KPI, grafik 7 hari, status tugas | ☐ Lulus / ☐ Perlu Perbaikan |
| **UAT-08** | Guru | Register, Login & CRUD Tugas/Materi | Klik `👩‍🏫 Login Guru`, daftar/masuk, buat tugas baru, klik `🔔 Ingatkan` | Tugas tersimpan di `tugas_kelas` & notifikasi pengingat tampil di `notifikasi` siswa | ☐ Lulus / ☐ Perlu Perbaikan |

### C. Catatan Bug & Perbaikan Pelatihan ViT, OpenCV, & Integrasi (Sesi 13 Bug Log)

| ID | Bagian / File | Temuan Bug | Akar Masalah | Perbaikan yang Dilakukan | Status |
| :--- | :--- | :--- | :--- | :--- | :--- |
| **BUG-VIT-01** | `train_vit.py` | Gagal dijalankan dengan error `ModuleNotFoundError: No module named 'torchvision'` dan peringatan `ViTImageProcessor` butuh `torchvision` serta `Trainer` butuh `accelerate` | Skrip lama mengimpor `torchvision.datasets.ImageFolder` dan `transformers.Trainer`, padahal `venv` Python 3.14 & `requirements.txt` hanya memasang `torch` dan `transformers` tanpa `torchvision`/`accelerate` | Mengganti loader menjadi custom `HandwritingLetterDataset` berbasis PIL + NumPy, memakai `ViTImageProcessorPil`, dan membangun *training loop* PyTorch murni (`AdamW` + `CrossEntropyLoss` + gradient clipping) | ✅ Selesai |
| **BUG-VIT-02** | `train_vit.py` & `main.py` | Error `FileNotFoundError: ./dataset/train` dan **domain shift** antara data latih vs data inferensi | Folder dataset A–Z belum tersedia, dan skrip latih lama hanya memanggil `convert("RGB")` tanpa melewati pra-pemrosesan OpenCV seperti yang dilakukan `main.py` saat inferensi | Membuat modul bersama [`preprocessing.py`](../python-service/preprocessing.py) yang dipakai identik pada `train_vit.py` dan `main.py`, serta menambahkan generator dataset A–Z otomatis (21 font + augmentasi rotasi, shear, elastis, & ketebalan kuas) | ✅ Selesai |
| **BUG-VIT-03** | `main.py` (OpenCV) | Kanvas HTML5 PNG transparan terbaca gelap/kosong oleh OpenCV | `canvas.toDataURL('image/png')` menghasilkan PNG RGBA berlatar transparan `(0,0,0,0)`; `cv2.imdecode(..., cv2.IMREAD_COLOR)` membuang channel alpha sehingga latar berubah menjadi hitam pekat dan goresan hilang saat threshold Otsu | Membaca gambar dengan `cv2.IMREAD_UNCHANGED` dan membuat fungsi `composite_rgba_on_white()` untuk menggabungkan channel alpha ke latar putih `(255,255,255)` sebelum grayscale & Otsu | ✅ Selesai |
| **BUG-VIT-04** | `train_vit.py` (Arsitektur & Optimasi ViT) | Pelatihan `google/vit-base-patch16-224-in21k` (86 juta parameter) terlalu berat/butuh unduh 346 MB di CPU; saat diuji konfigurasi awal `64×64` (65 token) dengan regularisasi tinggi + font kursif ekstrem, pelatihan lambat (~2,5 menit/epoch) dan mengalami **underfitting** (`train_acc 18,3% < val_acc 24,1%` di epoch 5) | Kompleksitas self-attention $O(N^2)$ tinggi pada CPU untuk 65 token, ditambah regularisasi berlebih (`dropout 0.1`, distorsi elastis terlalu kuat, font sambung ekstrem) dan `CosineAnnealingLR` tanpa warmup | Mengoptimalkan ViT asli (`ViTConfig` `48×48`, `patch 8×8` → 37 token, 3 layer, 4 head, 430.618 parameter), memfokuskan 21 font cetak/tulisan anak SD, menurunkan regularisasi berlebih, dan memakai **`OneCycleLR`** → pelatihan tuntas dalam 4,6 menit dengan **akurasi validasi 96,00%** | ✅ Selesai |
| **BUG-VIT-05** | `main.py`, `HandwritingAiService.php`, `menulis.blade.php` | Ketidakcocokan endpoint (`/predict-handwriting` vs `/api/predict-handwriting`), `@app.on_event("startup")` usang di FastAPI, dan kanvas `menulis.blade.php` belum mengirim gambar PNG ke AI | Endpoint di `main.py` tidak memiliki prefix `/api/`, `HandwritingAiService` belum mengirim HTTP `POST`, dan `menulis.blade.php` sebelumnya hanya menghitung jumlah titik goresan di JavaScript | Memperbarui `main.py` ke `lifespan` modern + CORS + endpoint `POST /api/predict-handwriting`, melengkapi `HandwritingAiService::predict()` + `POST /api/menulis/prediksi`, serta menghubungkan `canvas.toDataURL('image/png')` dari `menulis.blade.php` | ✅ Selesai |
| **BUG-VIT-06** | `RestApiIntegrationTest.php` | Tes integrasi ke-2 pada endpoint `/api/menulis/prediksi` sempat gagal (`Expected 200, received 201`) | Pemanggilan `Http::fake()` dua kali dalam satu metode test tetap menggunakan stub pertama | Mengganti menjadi `Http::sequence()` sehingga skenario prediksi benar (`201`) dan kanvas kosong (`200`) teruji berurutan dengan bersih (**14/14 Laravel test lulus**) | ✅ Selesai |
