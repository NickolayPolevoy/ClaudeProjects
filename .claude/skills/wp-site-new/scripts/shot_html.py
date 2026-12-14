"""Снимок HTML-макета через установленный Edge или Chrome в headless-режиме.

Запуск: python shot_html.py <файл.html> <префикс вывода> [--widths 1280,492] [--height 4000]
Пишет <префикс>-<ширина>.png для каждой ширины и обрезает пустой низ страницы.
Edge в headless не делает окно уже 492 px — поэтому мобильный вид снимается на 492 (в самом макете есть
блок с рамкой 390 px). Внешние ресурсы в макете запрещены: скрипт падает на http(s)-ссылках в src/href/@import.
Браузер можно указать переменной окружения BROWSER_BIN.
"""
import argparse
import os
import re
import shutil
import subprocess
import tempfile
from pathlib import Path

from PIL import Image, ImageChops

CANDIDATES = [
    os.environ.get("BROWSER_BIN", ""),
    r"C:\Program Files (x86)\Microsoft\Edge\Application\msedge.exe",
    r"C:\Program Files\Microsoft\Edge\Application\msedge.exe",
    r"C:\Program Files\Google\Chrome\Application\chrome.exe",
    r"C:\Program Files (x86)\Google\Chrome\Application\chrome.exe",
]


def browser():
    for c in CANDIDATES:
        if c and Path(c).exists():
            return c
    raise SystemExit("Не найден Edge или Chrome; задайте BROWSER_BIN")


def check_html(text):
    if re.search(r'(src|href)\s*=\s*["\']?(https?:)?//', text, re.I):
        raise SystemExit("В макете внешняя ссылка (src/href на http) — макет должен быть самодостаточным")
    if re.search(r"@import|url\(\s*['\"]?(https?:)?//", text, re.I):
        raise SystemExit("В стилях макета внешний ресурс (@import или url(http…))")


def trim_bottom(img):
    """Обрезать однотонный низ (страница короче окна)."""
    rgb = img.convert("RGB")
    bg = Image.new("RGB", rgb.size, rgb.getpixel((rgb.width - 1, rgb.height - 1)))
    box = ImageChops.difference(rgb, bg).getbbox()
    if box:
        return rgb.crop((0, 0, rgb.width, min(rgb.height, box[3] + 40)))
    return rgb


def shot(bin_path, html, png, width, height):
    profile = tempfile.mkdtemp(prefix="htmlshot-")
    try:
        args = [bin_path, "--headless=new", "--disable-gpu", "--hide-scrollbars", "--no-first-run",
                "--disable-extensions", f"--user-data-dir={profile}", "--force-device-scale-factor=1",
                f"--window-size={width},{height}", f"--screenshot={png}", html.resolve().as_uri()]
        subprocess.run(args, check=True, timeout=90, stdout=subprocess.DEVNULL, stderr=subprocess.DEVNULL)
    finally:
        shutil.rmtree(profile, ignore_errors=True)


def main():
    ap = argparse.ArgumentParser()
    ap.add_argument("html")
    ap.add_argument("out_prefix")
    ap.add_argument("--widths", default="1280,492")
    ap.add_argument("--height", type=int, default=4000)
    a = ap.parse_args()

    html = Path(a.html)
    check_html(html.read_text(encoding="utf-8"))
    bin_path = browser()
    for w in [int(x) for x in a.widths.split(",") if x.strip()]:
        target = Path(f"{a.out_prefix}-{w}.png")
        target.parent.mkdir(parents=True, exist_ok=True)
        with tempfile.TemporaryDirectory() as tmp:
            png = Path(tmp) / "shot.png"
            shot(bin_path, html, png, w, a.height)
            img = Image.open(png)
            img.load()
        img = trim_bottom(img)
        img.save(target, "PNG", optimize=True)
        print("ok", target, f"{img.width}x{img.height}")


main()
