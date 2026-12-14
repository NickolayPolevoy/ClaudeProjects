"""Рендер SVG-иллюстраций в JPEG/PNG через установленный Edge или Chrome в headless-режиме.

Запуск: python render_svg.py <sites/<сайт>> [--only slug1,slug2] [--force]
Берёт images/src/<slug>.svg → images/<slug>.jpg (размер — из width/height SVG, обычно 1600x900).
images/src/_site-icon.svg → images/_site-icon.png 512x512 с прозрачным фоном.
Без --force пропускает картинки, которые новее своего SVG.
Slug с картинкой от Cursor (images/src/<slug>.cursor.*) пропускает: svg там — откат, JPEG делает fit_cursor.py.
С явным --only рендерит и такие.
Браузер можно указать переменной окружения BROWSER_BIN.
"""
import argparse
import os
import re
import shutil
import subprocess
import tempfile
from pathlib import Path

from PIL import Image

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


def svg_size(svg_text):
    root = re.search(r"<svg\b[^>]*>", svg_text, re.S)
    if not root:
        raise ValueError("нет корневого <svg>")
    w = re.search(r'\bwidth="(\d+)', root.group(0))
    h = re.search(r'\bheight="(\d+)', root.group(0))
    if not (w and h):
        raise ValueError('у <svg> нужны width="…" и height="…" в пикселях')
    return int(w.group(1)), int(h.group(1))


def check_svg(svg_text):
    """Внешние ресурсы запрещены: картинка должна быть самодостаточной."""
    if re.search(r'(href|src)\s*=\s*"(https?:)?//', svg_text):
        raise ValueError("внешняя ссылка в SVG (href/src на http)")
    if "@import" in svg_text or "url(http" in svg_text:
        raise ValueError("внешний ресурс в стилях SVG")


def render(bin_path, svg_path, png_path, size, transparent):
    profile = tempfile.mkdtemp(prefix="svgrender-")
    try:
        args = [bin_path, "--headless=new", "--disable-gpu", "--hide-scrollbars", "--no-first-run",
                "--disable-extensions", f"--user-data-dir={profile}", "--force-device-scale-factor=1",
                f"--window-size={size[0]},{size[1]}", f"--screenshot={png_path}"]
        if transparent:
            args.append("--default-background-color=00000000")
        args.append(svg_path.resolve().as_uri())
        subprocess.run(args, check=True, timeout=60, stdout=subprocess.DEVNULL, stderr=subprocess.DEVNULL)
    finally:
        shutil.rmtree(profile, ignore_errors=True)


def main():
    ap = argparse.ArgumentParser()
    ap.add_argument("site_dir")
    ap.add_argument("--only", default="")
    ap.add_argument("--force", action="store_true")
    a = ap.parse_args()

    site = Path(a.site_dir)
    src, out = site / "images" / "src", site / "images"
    only = {s.strip() for s in a.only.split(",") if s.strip()}
    bin_path = browser()
    failed = []

    for svg in sorted(src.glob("*.svg")):
        slug = svg.stem
        if only and slug not in only:
            continue
        if not only and any(src.glob(f"{slug}.cursor.*")):
            print("пропуск", slug, "— есть картинка от Cursor (fit_cursor.py); отрендерить svg: --only", slug)
            continue
        is_icon = slug == "_site-icon"
        target = out / (f"{slug}.png" if is_icon else f"{slug}.jpg")
        if target.exists() and not a.force and target.stat().st_mtime >= svg.stat().st_mtime:
            continue
        try:
            text = svg.read_text(encoding="utf-8")
            check_svg(text)
            size = (512, 512) if is_icon else svg_size(text)
            with tempfile.TemporaryDirectory() as tmp:
                png = Path(tmp) / "shot.png"
                render(bin_path, svg, png, size, is_icon)
                img = Image.open(png)
                img.load()
            if img.size != size:
                img = img.crop((0, 0, size[0], size[1]))
            if is_icon:
                img.convert("RGBA").save(target, "PNG", optimize=True)
            else:
                img.convert("RGB").save(target, "JPEG", quality=88, optimize=True, progressive=True)
            print("ok", target.name, f"{size[0]}x{size[1]}")
        except Exception as e:  # noqa: BLE001 — собрать все ошибки и показать списком
            failed.append(f"{slug}: {e}")

    if failed:
        raise SystemExit("Не отрисовано:\n  " + "\n  ".join(failed))


main()
