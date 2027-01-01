from typing import Optional

import cv2
import numpy as np
from PIL import Image

IMAGE_SIZE = 48


def composite_rgba_on_white(img: np.ndarray) -> np.ndarray:
    if img.ndim == 3 and img.shape[2] == 4:
        alpha = img[:, :, 3:4].astype(np.float32) / 255.0
        bgr = img[:, :, :3].astype(np.float32)
        white = np.full_like(bgr, 255.0)
        composited = bgr * alpha + white * (1.0 - alpha)
        return np.clip(composited, 0, 255).astype(np.uint8)
    return img


def preprocess_image_array(
    img: np.ndarray,
    output_size: int = IMAGE_SIZE,
) -> tuple[Optional[Image.Image], bool]:
    if img is None or img.size == 0:
        raise ValueError("Format gambar tidak valid.")

    img = composite_rgba_on_white(img)
    if img.ndim == 3:
        gray = cv2.cvtColor(img, cv2.COLOR_BGR2GRAY)
    else:
        gray = img.copy()

    if float(np.std(gray)) < 2.0:
        return None, True

    blurred = cv2.GaussianBlur(gray, (3, 3), 0)

    if float(np.mean(blurred)) > 127.0:
        _, thresh = cv2.threshold(blurred, 0, 255, cv2.THRESH_BINARY_INV + cv2.THRESH_OTSU)
    else:
        _, thresh = cv2.threshold(blurred, 0, 255, cv2.THRESH_BINARY + cv2.THRESH_OTSU)

    contours, _ = cv2.findContours(thresh, cv2.RETR_EXTERNAL, cv2.CHAIN_APPROX_SIMPLE)
    total_foreground_pixels = int(cv2.countNonZero(thresh))

    min_pixels = max(25, int(gray.shape[0] * gray.shape[1] * 0.002))
    if not contours or total_foreground_pixels < min_pixels:
        return None, True

    xs, ys, x2s, y2s = [], [], [], []
    for cnt in contours:
        if cv2.contourArea(cnt) >= 8:
            x, y, w, h = cv2.boundingRect(cnt)
            xs.append(x)
            ys.append(y)
            x2s.append(x + w)
            y2s.append(y + h)

    if not xs:
        return None, True

    x_min, y_min, x_max, y_max = min(xs), min(ys), max(x2s), max(y2s)
    cropped = thresh[y_min:y_max, x_min:x_max]

    h_c, w_c = cropped.shape
    side = max(h_c, w_c)
    margin = max(6, int(side * 0.18))
    canvas_side = side + 2 * margin
    square = np.zeros((canvas_side, canvas_side), dtype=np.uint8)
    y_off = (canvas_side - h_c) // 2
    x_off = (canvas_side - w_c) // 2
    square[y_off : y_off + h_c, x_off : x_off + w_c] = cropped

    resized = cv2.resize(square, (output_size, output_size), interpolation=cv2.INTER_AREA)
    _, resized = cv2.threshold(resized, 40, 255, cv2.THRESH_BINARY)
    rgb = cv2.cvtColor(resized, cv2.COLOR_GRAY2RGB)
    return Image.fromarray(rgb), False


def preprocess_with_opencv(
    image_bytes: bytes,
    output_size: int = IMAGE_SIZE,
) -> tuple[Optional[Image.Image], bool]:
    nparr = np.frombuffer(image_bytes, np.uint8)
    img = cv2.imdecode(nparr, cv2.IMREAD_UNCHANGED)
    if img is None:
        raise ValueError("Format gambar tidak valid atau rusak.")
    return preprocess_image_array(img, output_size=output_size)
