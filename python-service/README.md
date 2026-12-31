# Layanan AI Pengenalan Tulisan Tangan (Tahap Terencana)

Folder ini disiapkan sebagai layanan terpisah untuk modul **Menulis** pada aplikasi **Web Literasi Ceria**.

## Arsitektur yang Direncanakan

```text
Laravel 13  ──►  REST API  ──►  Python FastAPI  ──►  OpenCV  ──►  Vision Transformer (ViT)
```

## Status Saat Ini

- File [`main.py`](main.py) saat ini adalah **kerangka awal (*stub*) FastAPI** untuk verifikasi endpoint dasar.
- Pipeline pra-pemrosesan gambar (**OpenCV**) dan model pengenalan karakter tulisan tangan (**Vision Transformer / ViT**) **belum dilatih maupun diaktifkan**.
- Aplikasi Laravel memeriksa konfigurasi `AI_SERVICE_URL` dan `AI_SERVICE_ENABLED` melalui [`config/ai.php`](../config/ai.php) serta [`HandwritingAiService.php`](../app/Services/HandwritingAiService.php), dan melaporkan status belum aktif secara jujur tanpa menggunakan prediksi palsu.

## Menjalankan Kerangka FastAPI (Opsional)

```bash
pip install fastapi uvicorn
uvicorn main:app --host 127.0.0.1 --port 8001 --reload
```
