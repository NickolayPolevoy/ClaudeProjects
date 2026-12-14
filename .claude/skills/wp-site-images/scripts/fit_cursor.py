"""Провайдер cursor: подгонка картинок, сгенерированных агентом Cursor, к формату сайта.

Запуск: python -X utf8 fit_cursor.py <папка сайта> [--only slug1,slug2] [--force]
Берёт images/src/<slug>.cursor.png (или .jpg/.jpeg/.webp) → обрезает по центру до 16:9 →
приводит к 1600x900 → images/<slug>.jpg (JPEG q88 progressive).
Без --force пропускает картинки, у которых JPEG новее исходника.

В конце перечисляет slug, у которых есть images/src/<slug>.prompt.txt, но нет картинки от Cursor,
и выходит с кодом 3: для них нужен откат на провайдер svg. Код 1 — ошибки обработки.
"""
import argparse
import sys
from pathlib import Path

from PIL import Image

W, H = 1600, 900
EXPECTED = (1536, 1024)
EXTS = (".png", ".jpg", ".jpeg", ".webp")
MIN_WIDTH = 1200


def cursor_sources(src):
    """slug → путь к картинке от Cursor (первое найденное расширение из EXTS)."""
    found = {}
    for ext in EXTS:
        for f in sorted(src.glob(f"*.cursor{ext}")):
            slug = f.name[: -len(f".cursor{ext}")]
            found.setdefault(slug, f)
    return found


def crop_16x9(img):
    w, h = img.size
    if w * 9 > h * 16:  # шире 16:9 — режем бока
        nw = h * 16 // 9
        x = (w - nw) // 2
        return img.crop((x, 0, x + nw, h))
    nh = w * 9 // 16  # выше 16:9 — режем верх и низ
    y = (h - nh) // 2
    return img.crop((0, y, w, y + nh))


def main():
    ap = argparse.ArgumentParser()
    ap.add_argument("site_dir")
    ap.add_argument("--only", default="")
    ap.add_argument("--force", action="store_true")
    a = ap.parse_args()

    site = Path(a.site_dir)
    src, out = site / "images" / "src", site / "images"
    if not src.is_dir():
        raise SystemExit(f"нет папки {src}")
    only = {s.strip() for s in a.only.split(",") if s.strip()}
    sources = cursor_sources(src)
    failed = []

    for slug, f in sorted(sources.items()):
        if only and slug not in only:
            continue
        target = out / f"{slug}.jpg"
        if target.exists() and not a.force and target.stat().st_mtime >= f.stat().st_mtime:
            continue
        try:
            img = Image.open(f)
            img.load()
            if img.size != EXPECTED:
                print(f"ВНИМАНИЕ: {f.name} {img.size[0]}x{img.size[1]}, ждали {EXPECTED[0]}x{EXPECTED[1]}")
            img = crop_16x9(img.convert("RGB"))
            if img.size[0] < MIN_WIDTH:
                raise ValueError(f"после обрезки {img.size[0]}x{img.size[1]}, нужно от {MIN_WIDTH} по ширине")
            img = img.resize((W, H), Image.LANCZOS)
            img.save(target, "JPEG", quality=88, optimize=True, progressive=True)
            print("ok", target.name, f"{W}x{H}", "←", f.name)
        except Exception as e:  # noqa: BLE001 — собрать все ошибки и показать списком
            failed.append(f"{slug}: {e}")

    missing = sorted(
        p.name[: -len(".prompt.txt")] for p in src.glob("*.prompt.txt")
        if p.name[: -len(".prompt.txt")] not in sources
        and (not only or p.name[: -len(".prompt.txt")] in only)
    )

    if failed:
        print("Не обработано:\n  " + "\n  ".join(failed))
    if missing:
        print("Нет картинки от Cursor: " + ", ".join(missing))
    if failed:
        sys.exit(1)
    if missing:
        sys.exit(3)


main()
