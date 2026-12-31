"""
Layanan AI Pengenalan Huruf Tulisan Tangan (A–Z) — Web Literasi Ceria.
Pipeline: Laravel 13 -> REST API -> Python FastAPI -> OpenCV -> Vision Transformer (ViT).
"""

import base64
import json
import os
from contextlib import asynccontextmanager
from pathlib import Path
from typing import Optional

from fastapi import FastAPI, File, Form, HTTPException, UploadFile
from fastapi.middleware.cors import CORSMiddleware
from PIL import Image
from pydantic import BaseModel

from preprocessing import IMAGE_SIZE, preprocess_with_opencv

try:
    import torch
    from transformers import ViTForImageClassification, ViTImageProcessorPil

    HAS_TORCH = True
except ImportError:
    HAS_TORCH = False

BASE_DIR = Path(__file__).resolve().parent
MODEL_DIR = Path(os.getenv("VIT_MODEL_DIR", str(BASE_DIR / "vit_huruf_model")))
CONFIDENCE_THRESHOLD = float(os.getenv("VIT_CONFIDENCE_THRESHOLD", "0.50"))

processor = None
model = None
model_metrics: dict = {}


def load_vit_model() -> None:
    """Muat model Vision Transformer (ViT) terlatih beserta metrik validasi."""
    global processor, model, model_metrics
    if HAS_TORCH and MODEL_DIR.is_dir() and (MODEL_DIR / "config.json").is_file():
        processor = ViTImageProcessorPil.from_pretrained(str(MODEL_DIR))
        model = ViTForImageClassification.from_pretrained(str(MODEL_DIR))
        model.eval()

        metrics_file = MODEL_DIR / "training_metrics.json"
        if metrics_file.is_file():
            try:
                model_metrics = json.loads(metrics_file.read_text(encoding="utf-8"))
            except Exception:
                model_metrics = {}
    else:
        processor = None
        model = None
        model_metrics = {}


@asynccontextmanager
async def lifespan(_app: FastAPI):
    load_vit_model()
    yield


app = FastAPI(
    title="Literasi Ceria AI Service",
    description="Layanan pengenalan huruf tulisan tangan A–Z menggunakan OpenCV dan Vision Transformer (ViT).",
    version="2.0.0",
    lifespan=lifespan,
)

app.add_middleware(
    CORSMiddleware,
    allow_origins=["*"],
    allow_credentials=False,
    allow_methods=["*"],
    allow_headers=["*"],
)


class Base64PredictRequest(BaseModel):
    image_base64: str
    target_huruf: str


def run_vit_inference(pil_img: Image.Image, target_huruf: str) -> dict:
    target = target_huruf.strip().upper()[:1]

    if model is not None and processor is not None and HAS_TORCH:
        inputs = processor(images=pil_img, return_tensors="pt")
        with torch.no_grad():
            outputs = model(**inputs)
            probs = torch.nn.functional.softmax(outputs.logits, dim=-1)[0]
            top_vals, top_idxs = torch.topk(probs, k=min(3, probs.shape[0]))

            pred_idx = int(top_idxs[0].item())
            confidence = float(top_vals[0].item())
            predicted_char = str(model.config.id2label.get(pred_idx, "?"))

            top_predictions = [
                {
                    "huruf": str(model.config.id2label.get(int(idx.item()), "?")),
                    "confidence": round(float(val.item()), 4),
                    "confidence_percent": round(float(val.item()) * 100, 1),
                }
                for val, idx in zip(top_vals, top_idxs)
            ]

        is_correct = (
            predicted_char.upper() == target
            and confidence >= CONFIDENCE_THRESHOLD
        )
        conf_pct = round(confidence * 100, 1)
        feedback = (
            f'Hebat! AI ViT mengenali huruf "{predicted_char}" ({conf_pct}%).'
            if is_correct
            else f'Sedikit lagi! Terbaca huruf "{predicted_char}" ({conf_pct}%), coba ikuti garis huruf "{target}" ya!'
        )

        return {
            "predicted_char": predicted_char,
            "target_huruf": target,
            "confidence": round(confidence, 4),
            "confidence_percent": conf_pct,
            "top_predictions": top_predictions,
            "is_correct": is_correct,
            "is_empty_canvas": False,
            "feedback": feedback,
            "model_loaded": True,
            "pipeline": "OpenCV + Vision Transformer (ViT)",
        }

    return {
        "predicted_char": None,
        "target_huruf": target,
        "confidence": 0.0,
        "confidence_percent": 0.0,
        "top_predictions": [],
        "is_correct": False,
        "is_empty_canvas": False,
        "feedback": "Model Vision Transformer belum dimuat di server. Jalankan train_vit.py terlebih dahulu.",
        "model_loaded": False,
        "pipeline": "OpenCV + Vision Transformer (ViT)",
    }


def handle_base64_prediction(image_base64: str, target_huruf: str) -> dict:
    raw = image_base64.split(",")[-1].strip()
    try:
        image_bytes = base64.b64decode(raw, validate=True)
    except Exception as exc:
        raise HTTPException(status_code=400, detail="Base64 gambar tidak valid.") from exc

    try:
        pil_img, is_empty = preprocess_with_opencv(image_bytes, output_size=IMAGE_SIZE)
    except ValueError as exc:
        raise HTTPException(status_code=400, detail=str(exc)) from exc

    if is_empty or pil_img is None:
        return {
            "predicted_char": None,
            "target_huruf": target_huruf.strip().upper()[:1],
            "confidence": 0.0,
            "confidence_percent": 0.0,
            "top_predictions": [],
            "is_correct": False,
            "is_empty_canvas": True,
            "feedback": "Sedikit lagi! Coba tulis hurufnya lebih jelas di area kotak.",
            "model_loaded": model is not None,
            "pipeline": "OpenCV + Vision Transformer (ViT)",
        }

    return run_vit_inference(pil_img, target_huruf)


@app.get("/")
def halaman_utama():
    return {
        "aplikasi": "Literasi Ceria AI Service",
        "model": "OpenCV + Vision Transformer (ViT)",
        "model_loaded": model is not None,
        "val_accuracy_percent": model_metrics.get("best_val_accuracy_percent"),
        "status": "berjalan",
    }


@app.get("/health")
def health():
    return {
        "status": "ok",
        "model_loaded": model is not None,
        "pipeline": "OpenCV + Vision Transformer (ViT)",
        "num_classes": model_metrics.get("num_classes", 26),
        "val_accuracy_percent": model_metrics.get("best_val_accuracy_percent"),
    }


@app.post("/api/predict-handwriting")
async def api_predict_handwriting(payload: Base64PredictRequest):
    """Endpoint utama yang dipanggil Laravel (HandwritingAiService)."""
    return handle_base64_prediction(payload.image_base64, payload.target_huruf)


@app.post("/predict-handwriting-json")
async def predict_handwriting_json(payload: Base64PredictRequest):
    """Alias kompatibilitas JSON base64."""
    return handle_base64_prediction(payload.image_base64, payload.target_huruf)


@app.post("/predict-handwriting")
async def predict_handwriting(
    target_huruf: str = Form(...),
    image: Optional[UploadFile] = File(None),
    image_base64: Optional[str] = Form(None),
):
    """Endpoint multipart form-data untuk upload file gambar atau base64."""
    if image is not None:
        image_bytes = await image.read()
        try:
            pil_img, is_empty = preprocess_with_opencv(image_bytes, output_size=IMAGE_SIZE)
        except ValueError as exc:
            raise HTTPException(status_code=400, detail=str(exc)) from exc

        if is_empty or pil_img is None:
            return {
                "predicted_char": None,
                "target_huruf": target_huruf.strip().upper()[:1],
                "confidence": 0.0,
                "confidence_percent": 0.0,
                "top_predictions": [],
                "is_correct": False,
                "is_empty_canvas": True,
                "feedback": "Sedikit lagi! Coba tulis hurufnya lebih jelas di area kotak.",
                "model_loaded": model is not None,
                "pipeline": "OpenCV + Vision Transformer (ViT)",
            }

        return run_vit_inference(pil_img, target_huruf)

    if image_base64:
        return handle_base64_prediction(image_base64, target_huruf)

    raise HTTPException(status_code=422, detail="Wajib mengirimkan file image atau image_base64.")
