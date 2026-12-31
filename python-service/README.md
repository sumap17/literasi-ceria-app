# Layanan AI Pengenalan Tulisan Tangan (OpenCV + Vision Transformer / ViT)

Folder ini menjalankan layanan AI nyata untuk modul **Menulis** pada aplikasi **Web Literasi Ceria**.

## Arsitektur Aktif

```text
Browser Canvas (menulis.blade.php)
   ──► Laravel 13 (POST /api/menulis/prediksi)
   ──► Python FastAPI (POST /api/predict-handwriting)
   ──► OpenCV (preprocessing.py: RGBA composite -> Otsu -> Contour Crop -> Square Pad 48x48)
   ──► Vision Transformer (ViTForImageClassification, 48x48, patch 8x8, 3 layers, 4 heads, 26 kelas A–Z)
```

## Ringkasan Model Terlatih (`vit_huruf_model/`)

- **Arsitektur:** Hugging Face `ViTForImageClassification` (`ViTConfig`: `image_size=48`, `patch_size=8`, `hidden_size=128`, `num_hidden_layers=3`, `num_attention_heads=4`, `430.618` parameter).
- **Dataset:** 3.120 gambar latih & 650 gambar validasi (26 kelas `A–Z`, 21 font cetak/tulisan tangan + augmentasi OpenCV: rotasi, shear, distorsi elastis halus, dan variasi ketebalan kuas).
- **Akurasi Validasi Terbaik:** **96,00%** (Epoch 18/22, `training_metrics.json`).
- **Bobot Siap Pakai:** Tersimpan di `vit_huruf_model/` (~1,73 MB) sehingga server dapat langsung dijalankan tanpa menunggu pelatihan ulang.

## Cara Menjalankan Server AI

```bash
cd python-service
pip install -r requirements.txt
uvicorn main:app --host 127.0.0.1 --port 8001
```

## Melatih Ulang Model ViT & Menjalankan Unit Test

```bash
# Melatih ulang Vision Transformer (otomatis membuat dataset jika belum ada)
python train_vit.py

# Menjalankan 5 unit & integration test OpenCV + ViT + FastAPI
python -m unittest test_ai_service.py -v
```
