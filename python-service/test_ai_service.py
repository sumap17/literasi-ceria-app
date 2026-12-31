"""
Unit Test & Integration Test untuk Layanan AI OpenCV + Vision Transformer (ViT).
Jalankan dengan:
  python -m unittest test_ai_service.py -v
"""

import base64
import io
import unittest

import numpy as np
from fastapi.testclient import TestClient
from PIL import Image, ImageDraw, ImageFont

from main import app, load_vit_model
from preprocessing import IMAGE_SIZE, preprocess_with_opencv


def make_transparent_canvas_png(letter: str = "B", draw_stroke: bool = True) -> bytes:
    """Buat PNG RGBA transparan persis seperti output HTML5 canvas.toDataURL('image/png')."""
    img = Image.new("RGBA", (440, 290), (0, 0, 0, 0))
    if draw_stroke:
        draw = ImageDraw.Draw(img)
        try:
            font = ImageFont.truetype("C:/Windows/Fonts/arialbd.ttf", 190)
        except Exception:
            font = ImageFont.load_default()
        bbox = draw.textbbox((0, 0), letter, font=font)
        x = (440 - (bbox[2] - bbox[0])) // 2 - bbox[0]
        y = (290 - (bbox[3] - bbox[1])) // 2 - bbox[1]
        # Warna teal (#2F7F7F) persis seperti warna kuas pada menulis.blade.php
        draw.text((x, y), letter, fill=(47, 127, 127, 255), font=font)
    buf = io.BytesIO()
    img.save(buf, format="PNG")
    return buf.getvalue()


class TestOpenCvAndVitService(unittest.TestCase):
    @classmethod
    def setUpClass(cls):
        load_vit_model()
        cls.client = TestClient(app)

    def test_opencv_detects_empty_transparent_canvas(self):
        blank_bytes = make_transparent_canvas_png(draw_stroke=False)
        pil_img, is_empty = preprocess_with_opencv(blank_bytes)
        self.assertTrue(is_empty)
        self.assertIsNone(pil_img)

    def test_opencv_handles_rgba_transparent_canvas_correctly(self):
        png_bytes = make_transparent_canvas_png("B", draw_stroke=True)
        pil_img, is_empty = preprocess_with_opencv(png_bytes)
        self.assertFalse(is_empty)
        self.assertIsNotNone(pil_img)
        self.assertEqual(pil_img.size, (IMAGE_SIZE, IMAGE_SIZE))
        self.assertEqual(pil_img.mode, "RGB")
        # Pastikan ada piksel foreground putih (goresan huruf) & latar belakang hitam
        arr = np.asarray(pil_img)
        self.assertGreater(int(np.count_nonzero(arr > 200)), 50)
        self.assertGreater(int(np.count_nonzero(arr < 20)), 50)

    def test_health_endpoint_reports_loaded_vit_model(self):
        res = self.client.get("/health")
        self.assertEqual(res.status_code, 200)
        data = res.json()
        self.assertEqual(data["status"], "ok")
        self.assertTrue(data["model_loaded"], "Model ViT harus termuat setelah menjalankan train_vit.py")
        self.assertGreaterEqual(data["val_accuracy_percent"], 85.0)

    def test_api_predict_handwriting_recognizes_target_letters(self):
        for letter in ["A", "B", "D", "M", "O", "S", "Z"]:
            png_bytes = make_transparent_canvas_png(letter, draw_stroke=True)
            b64 = "data:image/png;base64," + base64.b64encode(png_bytes).decode("ascii")
            res = self.client.post(
                "/api/predict-handwriting",
                json={"image_base64": b64, "target_huruf": letter},
            )
            self.assertEqual(res.status_code, 200)
            body = res.json()
            self.assertTrue(body["model_loaded"])
            self.assertFalse(body["is_empty_canvas"])
            self.assertEqual(
                body["predicted_char"],
                letter,
                f"ViT seharusnya mengenali '{letter}', hasil: {body}",
            )
            self.assertTrue(body["is_correct"])
            self.assertGreaterEqual(body["confidence_percent"], 50.0)

    def test_api_predict_handwriting_handles_mismatch_and_empty_canvas(self):
        # Gambar huruf D dikirim untuk target B -> harus is_correct=False ("Sedikit lagi!")
        png_d = make_transparent_canvas_png("D", draw_stroke=True)
        b64_d = "data:image/png;base64," + base64.b64encode(png_d).decode("ascii")
        res = self.client.post(
            "/api/predict-handwriting",
            json={"image_base64": b64_d, "target_huruf": "B"},
        )
        self.assertEqual(res.status_code, 200)
        body = res.json()
        self.assertEqual(body["predicted_char"], "D")
        self.assertFalse(body["is_correct"])
        self.assertIn("Sedikit lagi", body["feedback"])

        # Kanvas kosong -> is_empty_canvas=True
        blank = make_transparent_canvas_png(draw_stroke=False)
        b64_blank = "data:image/png;base64," + base64.b64encode(blank).decode("ascii")
        res_blank = self.client.post(
            "/api/predict-handwriting",
            json={"image_base64": b64_blank, "target_huruf": "B"},
        )
        self.assertEqual(res_blank.status_code, 200)
        self.assertTrue(res_blank.json()["is_empty_canvas"])
        self.assertFalse(res_blank.json()["is_correct"])


if __name__ == "__main__":
    unittest.main()
