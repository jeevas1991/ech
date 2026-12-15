"""Derive the app colour palette and web-ready logo assets from the brand logo.

Input : ../east-coast-hospitals-logo.png
Output: public/images/logo.png, logo-white.png, mark.png, favicon.png, apple-touch-icon.png
        prints the palette used in resources/css/app.css

Usage: python tools/build_brand_assets.py
"""

from __future__ import annotations

import json
from pathlib import Path

from PIL import Image

BASE = Path(__file__).resolve().parent.parent
SOURCE = BASE.parent / "east-coast-hospitals-logo.png"
OUT = BASE / "public" / "images"


def cluster_mean(pixels: list[tuple[int, int, int]]) -> tuple[int, int, int]:
    if not pixels:
        return (0, 0, 0)

    return tuple(round(sum(channel) / len(pixels)) for channel in zip(*pixels))  # type: ignore[return-value]


def hex_of(rgb: tuple[int, int, int]) -> str:
    return "#{:02X}{:02X}{:02X}".format(*rgb)


def main() -> int:
    image = Image.open(SOURCE).convert("RGBA")
    alpha = image.getchannel("A")
    image = image.crop(alpha.getbbox())  # trim transparent margins
    width, height = image.size

    # Palette: classify opaque pixels into the logo's blue, teal and green families.
    blue, green, teal = [], [], []
    for r, g, b, a in image.getdata():
        if a < 200:
            continue
        if b > r + 45 and b >= g + 10:
            blue.append((r, g, b))
        elif g > r + 40 and g > b + 25:
            green.append((r, g, b))
        elif g > 120 and b > 120 and abs(g - b) < 45 and r < 110:
            teal.append((r, g, b))

    palette = {
        "blue": cluster_mean(blue),
        "green": cluster_mean(green),
        "teal": cluster_mean(teal),
    }

    # Find the gap between the leaf mark and the wordmark using row occupancy.
    rows = []
    for y in range(height):
        row = alpha.crop((0, y, width, y + 1)).crop(image.getbbox())
        rows.append(y)

    occupancy = []
    pixels = image.load()
    for y in range(height):
        count = 0
        for x in range(0, width, 4):
            if pixels[x, y][3] > 60:
                count += 1
        occupancy.append(count)

    # First long empty band starting in the top third separates mark from text.
    gap_start = None
    empty_run = 0
    threshold = max(2, width // 400)
    for y in range(int(height * 0.55)):
        if occupancy[y] <= threshold:
            empty_run += 1
            if empty_run > height * 0.02 and gap_start is None:
                gap_start = y
        else:
            if gap_start is not None:
                break
            empty_run = 0

    mark_height = gap_start if gap_start else int(height * 0.42)

    OUT.mkdir(parents=True, exist_ok=True)

    def save(img: Image.Image, name: str, target_width: int) -> None:
        ratio = target_width / img.width
        resized = img.resize((target_width, max(1, round(img.height * ratio))), Image.LANCZOS)
        resized.save(OUT / name, optimize=True)
        print(f"{name}: {resized.width}x{resized.height}")

    save(image, "logo.png", 1200)

    white = image.copy()
    white.putdata([(255, 255, 255, a) for r, g, b, a in image.getdata()])
    save(white, "logo-white.png", 1200)

    mark = image.crop((0, 0, width, mark_height))
    mark = mark.crop(mark.getchannel("A").getbbox())
    save(mark, "mark.png", 256)
    save(mark, "favicon.png", 64)

    canvas = Image.new("RGBA", (180, 180), (255, 255, 255, 0))
    inner = mark.copy()
    inner.thumbnail((150, 150), Image.LANCZOS)
    canvas.paste(inner, ((180 - inner.width) // 2, (180 - inner.height) // 2), inner)
    canvas.save(OUT / "apple-touch-icon.png", optimize=True)
    print("apple-touch-icon.png: 180x180")

    print(json.dumps({key: hex_of(value) for key, value in palette.items()}, indent=2))

    return 0


if __name__ == "__main__":
    raise SystemExit(main())
