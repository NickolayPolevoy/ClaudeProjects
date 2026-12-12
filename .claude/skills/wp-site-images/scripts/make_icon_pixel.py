"""Иконка сайта 512x512 PNG из пиксельного рисунка 16x16, описанного в site.json → "icon".
Для стиля pixel. В остальных стилях иконка рисуется как images/src/_site-icon.svg и рендерится render_svg.py.

Запуск: python make_icon_pixel.py <sites/<сайт>>
Пишет images/_site-icon.png. Формат в site.json:
  "icon": {
    "background": "#15171C",          фон (квадрат со скруглёнными углами)
    "radius": 96,                      скругление в пикселях итоговой картинки, 0 — без скругления
    "colors": {"#": "#F3EFE6", "g": "#1E7F5C"},
    "pattern": ["................", ... 16 строк по 16 символов; '.' — прозрачно ...]
  }
Рисунок подбирается под тематику сайта: на 16x16 он остаётся читаемым и во вкладке браузера (32 px).
"""
import json
import sys
from pathlib import Path

from PIL import Image, ImageDraw

SIZE, GRID = 512, 16
CELL = SIZE // GRID


def rgb(value):
    value = value.lstrip("#")
    return tuple(int(value[i:i + 2], 16) for i in (0, 2, 4))


def main():
    site_dir = Path(sys.argv[1])
    spec = json.loads((site_dir / "site.json").read_text(encoding="utf-8"))["icon"]
    pattern = spec["pattern"]
    if len(pattern) != GRID or any(len(row) != GRID for row in pattern):
        raise SystemExit("pattern должен быть 16 строк по 16 символов")

    img = Image.new("RGBA", (SIZE, SIZE), (0, 0, 0, 0))
    d = ImageDraw.Draw(img)
    d.rounded_rectangle([0, 0, SIZE - 1, SIZE - 1], radius=int(spec.get("radius", 96)), fill=rgb(spec["background"]))
    colors = {k: rgb(v) for k, v in spec["colors"].items()}
    for y, row in enumerate(pattern):
        for x, ch in enumerate(row):
            if ch == ".":
                continue
            if ch not in colors:
                raise SystemExit(f"Символ '{ch}' в строке {y} не описан в colors")
            d.rectangle([x * CELL, y * CELL, (x + 1) * CELL - 1, (y + 1) * CELL - 1], fill=colors[ch])

    out = site_dir / "images" / "_site-icon.png"
    out.parent.mkdir(parents=True, exist_ok=True)
    img.save(out, "PNG", optimize=True)
    print("ok", out)


main()
