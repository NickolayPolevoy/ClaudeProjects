"""Контакт-лист всех картинок сайта для визуальной проверки (открыть результат через Read).

Запуск: python contact_sheet.py <sites/<сайт>> <выходной.jpg> [--only slug1,slug2]
"""
import argparse
from pathlib import Path

from PIL import Image, ImageDraw

TW, TH, COLS = 400, 225, 4


def main():
    ap = argparse.ArgumentParser()
    ap.add_argument("site_dir")
    ap.add_argument("out")
    ap.add_argument("--only", default="")
    a = ap.parse_args()
    only = {s.strip() for s in a.only.split(",") if s.strip()}
    files = [f for f in sorted(Path(a.site_dir, "images").glob("*.jpg")) if not only or f.stem in only]
    icon = Path(a.site_dir, "images", "_site-icon.png")
    if not files and not icon.exists():
        raise SystemExit("нет картинок")
    rows = (len(files) + (1 if icon.exists() else 0) + COLS - 1) // COLS
    sheet = Image.new("RGB", (COLS * TW, rows * (TH + 22)), "white")
    d = ImageDraw.Draw(sheet)
    i = 0
    for f in files:
        x, y = (i % COLS) * TW, (i // COLS) * (TH + 22)
        sheet.paste(Image.open(f).convert("RGB").resize((TW - 4, TH)), (x + 2, y))
        d.text((x + 4, y + TH + 4), f.stem[:48], fill="black")
        i += 1
    if icon.exists():
        x, y = (i % COLS) * TW, (i // COLS) * (TH + 22)
        ic = Image.open(icon).convert("RGBA").resize((TH, TH))
        sheet.paste(ic, (x + (TW - TH) // 2, y), ic)
        d.text((x + 4, y + TH + 4), "_site-icon", fill="black")
    sheet.save(a.out, quality=85)
    print("ok", a.out, len(files), "images")


main()
