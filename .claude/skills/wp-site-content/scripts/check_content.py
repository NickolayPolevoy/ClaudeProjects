"""Проверка исходников контента сайта перед импортом.

Запуск: python check_content.py <sites/<сайт>> [--min-words 200]
Порог слов — нижняя граница против «одной фразы»; для новых статей цель 350–600 слов.
Выход с кодом 1, если есть ошибки. Предупреждения не блокируют.
"""
import argparse
import json
import re
from datetime import datetime
from pathlib import Path

from PIL import Image

REQUIRED = {"post": ["title", "slug", "category", "date", "excerpt", "alt"],
            "page": ["title", "slug", "excerpt", "alt"]}
STOP = re.compile(r"lorem|ipsum|здесь будет текст|placeholder|TODO", re.I)


def parse(path):
    raw = path.read_text(encoding="utf-8").replace("\r\n", "\n")
    if "\n---\n" not in raw:
        return None, ""
    head, body = raw.split("\n---\n", 1)
    meta = dict(line.split(": ", 1) for line in head.splitlines() if ": " in line)
    return {k.strip(): v.strip() for k, v in meta.items()}, body.strip()


def main():
    ap = argparse.ArgumentParser()
    ap.add_argument("site_dir")
    ap.add_argument("--min-words", type=int, default=200)
    a = ap.parse_args()
    site = Path(a.site_dir)
    texts, images = site / "texts", site / "images"
    errors, warns = [], []

    lang, provider = "ru", "svg"
    if (site / "site.json").exists():
        manifest = json.loads((site / "site.json").read_text(encoding="utf-8"))
        lang = manifest.get("language", "ru")
        provider = manifest.get("images", {}).get("provider", "svg")

    cats = set(re.findall(r"^slug: (.+)$", (texts / "_categories.txt").read_text(encoding="utf-8"), re.M)) \
        if (texts / "_categories.txt").exists() else set()
    authors = {}
    if (texts / "_authors.json").exists():
        authors = {x["login"]: x for x in json.loads((texts / "_authors.json").read_text(encoding="utf-8"))}

    slugs, motifs, per_cat = {}, {}, {}
    for f in sorted(texts.glob("[0-9]*.txt")):
        meta, body = parse(f)
        if meta is None:
            errors.append(f"{f.name}: нет разделителя ---")
            continue
        kind = meta.get("type", "post")
        for key in REQUIRED.get(kind, []):
            if not meta.get(key):
                errors.append(f"{f.name}: нет поля {key}")
        slug = meta.get("slug", "")
        if not re.fullmatch(r"[a-z0-9-]+", slug):
            errors.append(f"{f.name}: slug '{slug}' не латиница-дефисы")
        if slug in slugs:
            errors.append(f"{f.name}: slug повторяет {slugs[slug]}")
        slugs[slug] = f.name
        if provider == "pixel":
            motif = meta.get("motif")
            if not motif:
                errors.append(f"{f.name}: нет поля motif (провайдер pixel)")
            elif motif in motifs:
                errors.append(f"{f.name}: мотив картинки повторяет {motifs[motif]}")
            motifs[motif] = f.name
        elif provider == "svg" and not (images / "src" / f"{slug}.svg").exists():
            warns.append(f"{f.name}: нет исходника images/src/{slug}.svg")

        if kind == "post":
            cat = meta.get("category", "")
            per_cat[cat] = per_cat.get(cat, 0) + 1
            if cats and cat not in cats:
                errors.append(f"{f.name}: рубрики '{cat}' нет в _categories.txt")
            if authors:
                au = meta.get("author")
                if not au:
                    warns.append(f"{f.name}: автор не указан, импорт выберет автора рубрики")
                elif au not in authors:
                    errors.append(f"{f.name}: автора '{au}' нет в _authors.json")
                elif cat not in authors[au].get("categories", []):
                    warns.append(f"{f.name}: автор {au} не закреплён за рубрикой {cat}")
            try:
                datetime.strptime(meta.get("date", ""), "%Y-%m-%d %H:%M:%S")
            except ValueError:
                errors.append(f"{f.name}: дата не в формате YYYY-MM-DD HH:MM:SS")

        words = len(re.findall(r"\w+", body))
        min_words = a.min_words if kind == "post" else a.min_words // 2
        if words < min_words:
            errors.append(f"{f.name}: {words} слов, нужно от {min_words}")
        if kind == "post" and "\n## " not in "\n" + body:
            errors.append(f"{f.name}: нет подзаголовка ##")
        if STOP.search(body + meta.get("excerpt", "")):
            errors.append(f"{f.name}: похоже на заглушку (lorem/placeholder/TODO)")
        exc = meta.get("excerpt", "")
        if not 60 <= len(exc) <= 260:
            warns.append(f"{f.name}: анонс {len(exc)} знаков, лучше 60–260")
        if lang in ("ru", "uk"):
            letters = re.findall(r"[A-Za-zА-Яа-яЁёЇїЄєІіҐґ]", body)
            cyr = sum(1 for ch in letters if not ch.isascii())
            if letters and cyr / len(letters) < 0.85:
                errors.append(f"{f.name}: текст не похож на {lang} (кириллицы {cyr / len(letters):.0%})")
        if re.search(r"[«\"]\s*[^»\"]{20,}[»\"]\s*,?\s*[—-]\s*(сказал|говорит|отметил|заявил)", body):
            warns.append(f"{f.name}: похоже на цитату с атрибуцией — проверьте, что она не приписана реальному человеку")

        img = images / f"{slug}.jpg"
        if not img.exists():
            errors.append(f"{f.name}: нет картинки images/{slug}.jpg")
        else:
            w, h = Image.open(img).size
            if max(w, h) < 1200:
                errors.append(f"{f.name}: картинка {w}x{h}, нужно от 1200 по широкой стороне")

    for cat in cats:
        if per_cat.get(cat, 0) and per_cat[cat] < 3:
            warns.append(f"рубрика {cat}: {per_cat[cat]} записи, на главной нужно от 3")
    if (site / "site.json").exists() and not (images / "_site-icon.png").exists():
        warns.append("нет images/_site-icon.png (скилл wp-site-images)")

    for w in warns:
        print("ВНИМАНИЕ:", w)
    for e in errors:
        print("ОШИБКА:", e)
    print(f"файлов: {len(slugs)}, ошибок: {len(errors)}, предупреждений: {len(warns)}")
    raise SystemExit(1 if errors else 0)


main()
