"""
Skrip Pelatihan Vision Transformer (ViT) untuk Pengenalan Huruf Tulisan Tangan A–Z
Aplikasi Web Literasi Ceria (Laravel 13 + FastAPI + OpenCV + Vision Transformer).

Perbaikan bug yang sudah diterapkan (Sesi 13 Bug Log):
1. Menghapus ketergantungan wajib torchvision & accelerate yang menyebabkan ModuleNotFoundError.
2. Menambahkan pembuat dataset otomatis A–Z multi-font (gaya cetak & tulisan anak SD) +
   augmentasi OpenCV (rotasi, shear, ketebalan kuas, goyangan ringan) jika folder dataset kosong.
3. Menerapkan pipeline OpenCV (preprocessing.py) yang identik saat pelatihan dan inferensi,
   termasuk komposisi PNG RGBA transparan ke latar putih (anti-domain-shift).
4. Optimasi arsitektur Vision Transformer asli (ViTConfig 48x48, patch 8x8 -> 36 patch + 1 [CLS])
   beserta jadwal OneCycleLR agar konvergen cepat di CPU tanpa underfitting dan akurasi >95%.
5. Menyimpan checkpoint terbaik berdasarkan akurasi validasi beserta training_metrics.json.
"""

import json
import os
import random
import string
import time
from pathlib import Path

import cv2
import numpy as np
import torch
import torch.nn as nn
from PIL import Image, ImageDraw, ImageFont
from torch.utils.data import DataLoader, Dataset
from transformers import ViTConfig, ViTForImageClassification, ViTImageProcessorPil

from preprocessing import IMAGE_SIZE, preprocess_image_array

LABELS = list(string.ascii_uppercase)
LABEL2ID = {label: idx for idx, label in enumerate(LABELS)}
ID2LABEL = {idx: label for idx, label in enumerate(LABELS)}

BASE_DIR = Path(__file__).resolve().parent
DATASET_DIR = Path(os.getenv("DATASET_DIR", str(BASE_DIR / "dataset")))
OUTPUT_DIR = Path(os.getenv("VIT_MODEL_DIR", str(BASE_DIR / "vit_huruf_model")))

TRAIN_SAMPLES_PER_CLASS = int(os.getenv("VIT_TRAIN_SAMPLES", "120"))
VAL_SAMPLES_PER_CLASS = int(os.getenv("VIT_VAL_SAMPLES", "25"))
EPOCHS = int(os.getenv("VIT_EPOCHS", "22"))
BATCH_SIZE = int(os.getenv("VIT_BATCH_SIZE", "64"))
MAX_LR = float(os.getenv("VIT_LR", "4e-3"))
SEED = 42


def set_seed(seed: int = SEED) -> None:
    random.seed(seed)
    np.random.seed(seed)
    torch.manual_seed(seed)


def discover_fonts() -> list[str]:
    """Temukan font bergaya tulisan cetak & tulis tangan anak SD (tanpa kursif ekstrem)."""
    preferred = [
        "segoepr.ttf", "segoeprb.ttf",
        "Inkfree.ttf", "mvboli.ttf",
        "comic.ttf", "comicbd.ttf",
        "arial.ttf", "arialbd.ttf",
        "calibri.ttf", "calibrib.ttf",
        "Candara.ttf", "Candarab.ttf",
        "corbel.ttf", "corbelb.ttf",
        "tahoma.ttf", "tahomabd.ttf",
        "trebuc.ttf", "trebucbd.ttf",
        "verdana.ttf", "verdanab.ttf",
        "consola.ttf",
    ]
    font_dirs = [
        Path("C:/Windows/Fonts"),
        Path("/usr/share/fonts/truetype/dejavu"),
        Path("/usr/share/fonts/truetype/liberation"),
    ]
    found: list[str] = []
    for fdir in font_dirs:
        if not fdir.is_dir():
            continue
        for name in preferred:
            candidate = fdir / name
            if candidate.is_file():
                found.append(str(candidate))
        if not found:
            for p in list(fdir.glob("*.ttf"))[:12]:
                found.append(str(p))
    return found


def apply_handwriting_augmentation(gray_img: np.ndarray, rng: np.random.Generator) -> np.ndarray:
    """
    Simulasi variasi tulisan tangan anak SD pada layar sentuh/mouse:
    rotasi, kemiringan (shear), variasi ketebalan kuas, & goyangan elastis ringan.
    """
    h, w = gray_img.shape

    # 1. Rotasi + skala ringan
    angle = float(rng.uniform(-12.0, 12.0))
    scale = float(rng.uniform(0.88, 1.08))
    M_rot = cv2.getRotationMatrix2D((w / 2.0, h / 2.0), angle, scale)

    # 2. Shear ringan (kemiringan tulisan tangan)
    shear_x = float(rng.uniform(-0.14, 0.14))
    shear_y = float(rng.uniform(-0.08, 0.08))
    M_rot[0, 1] += shear_x
    M_rot[1, 0] += shear_y

    warped = cv2.warpAffine(
        gray_img,
        M_rot,
        (w, h),
        flags=cv2.INTER_LINEAR,
        borderMode=cv2.BORDER_CONSTANT,
        borderValue=255,
    )

    # 3. Distorsi elastis halus meniru goresan tangan di kanvas
    if rng.random() < 0.55:
        alpha = float(rng.uniform(1.5, 3.8))
        sigma = float(rng.uniform(9.0, 14.0))
        dx = cv2.GaussianBlur((rng.random((h, w)).astype(np.float32) * 2 - 1), (0, 0), sigma) * alpha
        dy = cv2.GaussianBlur((rng.random((h, w)).astype(np.float32) * 2 - 1), (0, 0), sigma) * alpha
        grid_x, grid_y = np.meshgrid(np.arange(w, dtype=np.float32), np.arange(h, dtype=np.float32))
        warped = cv2.remap(
            warped,
            grid_x + dx,
            grid_y + dy,
            interpolation=cv2.INTER_LINEAR,
            borderMode=cv2.BORDER_CONSTANT,
            borderValue=255,
        )

    # 4. Variasi ketebalan goresan (kuas tebal vs tipis)
    op = rng.choice(["none", "thicken", "thin"], p=[0.35, 0.45, 0.20])
    if op != "none":
        k = int(rng.choice([2, 3]))
        kernel = cv2.getStructuringElement(cv2.MORPH_ELLIPSE, (k, k))
        if op == "thicken":
            warped = cv2.erode(warped, kernel, iterations=1)
        else:
            warped = cv2.dilate(warped, kernel, iterations=1)

    return warped


def render_letter_sample(letter: str, font_path: str, rng: np.random.Generator) -> Image.Image:
    """Render 1 sampel huruf A–Z dengan augmentasi dan pra-pemrosesan OpenCV identik."""
    canvas_size = 112
    pil_canvas = Image.new("L", (canvas_size, canvas_size), color=255)
    draw = ImageDraw.Draw(pil_canvas)

    font_size = int(rng.integers(64, 86))
    try:
        font = ImageFont.truetype(font_path, font_size)
    except Exception:
        font = ImageFont.load_default()

    bbox = draw.textbbox((0, 0), letter, font=font)
    tw, th = bbox[2] - bbox[0], bbox[3] - bbox[1]
    jitter_x = int(rng.integers(-6, 7))
    jitter_y = int(rng.integers(-6, 7))
    x = (canvas_size - tw) // 2 - bbox[0] + jitter_x
    y = (canvas_size - th) // 2 - bbox[1] + jitter_y

    stroke_w = int(rng.choice([0, 1, 2]))
    draw.text((x, y), letter, fill=20, font=font, stroke_width=stroke_w, stroke_fill=20)

    augmented = apply_handwriting_augmentation(np.array(pil_canvas), rng)
    processed, is_empty = preprocess_image_array(augmented, output_size=IMAGE_SIZE)
    if is_empty or processed is None:
        processed, _ = preprocess_image_array(np.array(pil_canvas), output_size=IMAGE_SIZE)
    return processed


def ensure_dataset_ready() -> tuple[list[tuple[Path, int]], list[tuple[Path, int]]]:
    """
    Muat dataset dari DATASET_DIR/train & DATASET_DIR/val.
    Jika belum tersedia atau ukurannya belum sesuai IMAGE_SIZE, buat ulang otomatis.
    """
    train_dir = DATASET_DIR / "train"
    val_dir = DATASET_DIR / "val"

    def collect_samples(root: Path) -> list[tuple[Path, int]]:
        items: list[tuple[Path, int]] = []
        if not root.is_dir():
            return items
        for label in LABELS:
            class_dir = root / label
            if not class_dir.is_dir():
                continue
            for img_path in sorted(class_dir.glob("*.png")):
                items.append((img_path, LABEL2ID[label]))
        return items

    train_items = collect_samples(train_dir)
    val_items = collect_samples(val_dir)

    size_ok = False
    if train_items:
        with Image.open(train_items[0][0]) as sample_img:
            size_ok = sample_img.size == (IMAGE_SIZE, IMAGE_SIZE)

    if size_ok and len(train_items) >= 26 * 20 and len(val_items) >= 26 * 5:
        print(f"[Dataset] Menggunakan dataset eksisting ({IMAGE_SIZE}x{IMAGE_SIZE}): {len(train_items)} latih, {len(val_items)} validasi.")
        return train_items, val_items

    fonts = discover_fonts()
    if not fonts:
        raise RuntimeError("Tidak ditemukan file font .ttf untuk membuat dataset huruf A-Z.")

    print(f"[Dataset] Membuat dataset huruf A-Z ({IMAGE_SIZE}x{IMAGE_SIZE}) memakai {len(fonts)} font + augmentasi OpenCV...")
    rng = np.random.default_rng(SEED)

    for split_name, count in [("train", TRAIN_SAMPLES_PER_CLASS), ("val", VAL_SAMPLES_PER_CLASS)]:
        for label in LABELS:
            out_dir = DATASET_DIR / split_name / label
            out_dir.mkdir(parents=True, exist_ok=True)
            for old in out_dir.glob("*.png"):
                old.unlink()
            for idx in range(count):
                font_path = fonts[idx % len(fonts)] if idx < len(fonts) else str(rng.choice(fonts))
                img = render_letter_sample(label, font_path, rng)
                img.save(out_dir / f"{label}_{idx:04d}.png")

    train_items = collect_samples(train_dir)
    val_items = collect_samples(val_dir)
    print(f"[Dataset] Selesai dibuat: {len(train_items)} gambar latih, {len(val_items)} gambar validasi.")
    return train_items, val_items


class HandwritingLetterDataset(Dataset):
    """Dataset PyTorch ringan tanpa ketergantungan torchvision, memuat tensor ternormalisasi."""

    def __init__(self, samples: list[tuple[Path, int]]):
        self.images: list[torch.Tensor] = []
        self.targets: list[int] = []

        for path, label_id in samples:
            with Image.open(path) as img:
                arr = np.asarray(img.convert("RGB"), dtype=np.float32) / 255.0
                arr = (arr - 0.5) / 0.5
                tensor = torch.from_numpy(arr).permute(2, 0, 1)
                self.images.append(tensor)
                self.targets.append(label_id)

    def __len__(self) -> int:
        return len(self.targets)

    def __getitem__(self, idx: int) -> tuple[torch.Tensor, int]:
        return self.images[idx], self.targets[idx]


def build_vit_model() -> tuple[ViTForImageClassification, ViTImageProcessorPil]:
    """
    Bangun arsitektur asli Vision Transformer (ViT) dari Hugging Face Transformers:
    - Patch Embedding (patch 8x8 pada citra 48x48 -> 36 token patch + 1 token [CLS] = 37 token)
    - 3 lapisan Transformer Encoder dengan Multi-Head Self-Attention (4 heads)
    - MLP Classification Head untuk 26 kelas huruf A–Z
    """
    config = ViTConfig(
        image_size=IMAGE_SIZE,
        patch_size=8,
        num_channels=3,
        hidden_size=128,
        num_hidden_layers=3,
        num_attention_heads=4,
        intermediate_size=256,
        hidden_dropout_prob=0.05,
        attention_probs_dropout_prob=0.05,
        num_labels=len(LABELS),
        id2label=ID2LABEL,
        label2id=LABEL2ID,
    )
    model = ViTForImageClassification(config)
    processor = ViTImageProcessorPil(
        do_resize=True,
        size={"height": IMAGE_SIZE, "width": IMAGE_SIZE},
        do_rescale=True,
        do_normalize=True,
        image_mean=[0.5, 0.5, 0.5],
        image_std=[0.5, 0.5, 0.5],
    )
    return model, processor


@torch.no_grad()
def evaluate(model: ViTForImageClassification, loader: DataLoader, criterion: nn.Module, device: torch.device) -> tuple[float, float]:
    model.eval()
    total_loss = 0.0
    correct = 0
    total = 0

    for pixel_values, labels in loader:
        pixel_values = pixel_values.to(device)
        labels = labels.to(device)
        logits = model(pixel_values=pixel_values).logits
        loss = criterion(logits, labels)
        total_loss += float(loss.item()) * labels.size(0)
        preds = torch.argmax(logits, dim=-1)
        correct += int((preds == labels).sum().item())
        total += int(labels.size(0))

    return total_loss / max(1, total), correct / max(1, total)


def main() -> None:
    start_time = time.time()
    set_seed(SEED)
    device = torch.device("cuda" if torch.cuda.is_available() else "cpu")
    print(f"[ViT] Perangkat pelatihan: {device} | PyTorch {torch.__version__}", flush=True)

    train_samples, val_samples = ensure_dataset_ready()
    train_ds = HandwritingLetterDataset(train_samples)
    val_ds = HandwritingLetterDataset(val_samples)

    train_loader = DataLoader(train_ds, batch_size=BATCH_SIZE, shuffle=True)
    val_loader = DataLoader(val_ds, batch_size=BATCH_SIZE, shuffle=False)

    model, processor = build_vit_model()
    model.to(device)

    total_params = sum(p.numel() for p in model.parameters())
    print(f"[ViT] Arsitektur Vision Transformer (48x48, patch 8x8, 3 layers, 4 heads) | Parameter: {total_params:,}", flush=True)

    criterion = nn.CrossEntropyLoss(label_smoothing=0.02)
    optimizer = torch.optim.AdamW(model.parameters(), lr=MAX_LR, weight_decay=0.01)
    scheduler = torch.optim.lr_scheduler.OneCycleLR(
        optimizer,
        max_lr=MAX_LR,
        epochs=EPOCHS,
        steps_per_epoch=len(train_loader),
        pct_start=0.2,
    )

    best_val_acc = 0.0
    history: list[dict] = []
    OUTPUT_DIR.mkdir(parents=True, exist_ok=True)

    for epoch in range(1, EPOCHS + 1):
        model.train()
        running_loss = 0.0
        train_correct = 0
        train_total = 0

        for pixel_values, labels in train_loader:
            pixel_values = pixel_values.to(device)
            labels = labels.to(device)

            optimizer.zero_grad()
            logits = model(pixel_values=pixel_values).logits
            loss = criterion(logits, labels)
            loss.backward()
            torch.nn.utils.clip_grad_norm_(model.parameters(), max_norm=1.0)
            optimizer.step()
            scheduler.step()

            running_loss += float(loss.item()) * labels.size(0)
            preds = torch.argmax(logits, dim=-1)
            train_correct += int((preds == labels).sum().item())
            train_total += int(labels.size(0))

        train_loss = running_loss / max(1, train_total)
        train_acc = train_correct / max(1, train_total)
        val_loss, val_acc = evaluate(model, val_loader, criterion, device)

        history.append({
            "epoch": epoch,
            "train_loss": round(train_loss, 4),
            "train_acc": round(train_acc, 4),
            "val_loss": round(val_loss, 4),
            "val_acc": round(val_acc, 4),
        })

        print(
            f"Epoch {epoch:02d}/{EPOCHS} | "
            f"train_loss={train_loss:.4f} train_acc={train_acc * 100:.1f}% | "
            f"val_loss={val_loss:.4f} val_acc={val_acc * 100:.1f}%",
            flush=True,
        )

        if val_acc >= best_val_acc:
            best_val_acc = val_acc
            model.save_pretrained(str(OUTPUT_DIR))
            processor.save_pretrained(str(OUTPUT_DIR))

    elapsed = round(time.time() - start_time, 2)
    metrics = {
        "model_architecture": "Vision Transformer (ViT) — ViTForImageClassification",
        "image_size": IMAGE_SIZE,
        "patch_size": 8,
        "num_layers": 3,
        "num_heads": 4,
        "hidden_size": 128,
        "num_classes": len(LABELS),
        "total_parameters": total_params,
        "train_samples": len(train_ds),
        "val_samples": len(val_ds),
        "epochs": EPOCHS,
        "best_val_accuracy": round(best_val_acc, 4),
        "best_val_accuracy_percent": round(best_val_acc * 100, 2),
        "training_seconds": elapsed,
        "history": history,
    }
    (OUTPUT_DIR / "training_metrics.json").write_text(
        json.dumps(metrics, indent=2, ensure_ascii=False),
        encoding="utf-8",
    )

    print(
        f"[ViT] Selesai dalam {elapsed}s! Akurasi validasi terbaik: {best_val_acc * 100:.2f}% | "
        f"Disimpan di: {OUTPUT_DIR}",
        flush=True,
    )


if __name__ == "__main__":
    main()
