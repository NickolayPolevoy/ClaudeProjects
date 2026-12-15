"""Схемы пайплайна firstSitesClaude: рендер в PNG и проверка, что они не отстали от скиллов.

Исходники схем — HTML рядом с этим файлом; картинки — docs/pipeline-simple.png и docs/pipeline-detailed.png.
Отпечаток (хэши) всех файлов, по которым нарисованы схемы, хранится в sources.json.

  python -X utf8 docs/pipeline/diagrams.py render        HTML → PNG через headless Edge/Chrome и новый отпечаток
  python -X utf8 docs/pipeline/diagrams.py stamp         только новый отпечаток (правка не меняет схему: опечатка и т. п.)
  python -X utf8 docs/pipeline/diagrams.py check         код 1 и список файлов, если схемы отстали
  python -X utf8 docs/pipeline/diagrams.py check --hook  для Stop-хука Claude Code (.claude/settings.json): код 2,
                                                         текст для Claude в stderr; молчит, если хук уже сработал
Браузер можно указать переменной окружения BROWSER_BIN.
"""
import datetime
import hashlib
import json
import os
import re
import shutil
import subprocess
import sys
import tempfile
from pathlib import Path

HERE = Path(__file__).resolve().parent
ROOT = HERE.parents[1]
MANIFEST = HERE / "sources.json"

# По чему нарисованы схемы: любое изменение здесь = повод сверить схемы.
WATCH = [".claude/skills", "CLAUDE.md", "docs/FAQ.md"]
SKIP_PARTS = {"__pycache__"}
SKIP_SUFFIXES = {".pyc"}

# (исходник, картинка в docs/, ширина окна)
DIAGRAMS = [
    ("pipeline-simple.html", "pipeline-simple.png", 1800),
    ("pipeline-detailed.html", "pipeline-detailed.png", 2400),
]

BROWSERS = [
    os.environ.get("BROWSER_BIN", ""),
    r"C:\Program Files (x86)\Microsoft\Edge\Application\msedge.exe",
    r"C:\Program Files\Microsoft\Edge\Application\msedge.exe",
    r"C:\Program Files\Google\Chrome\Application\chrome.exe",
    r"C:\Program Files (x86)\Google\Chrome\Application\chrome.exe",
]


def file_hash(path):
    data = path.read_bytes().replace(b"\r\n", b"\n")
    return hashlib.sha256(data).hexdigest()[:16]


def watched_files():
    out = {}
    for item in WATCH:
        p = ROOT / item
        files = [p] if p.is_file() else sorted(x for x in p.rglob("*") if x.is_file())
        for f in files:
            if SKIP_PARTS & set(f.parts) or f.suffix in SKIP_SUFFIXES:
                continue
            out[f.relative_to(ROOT).as_posix()] = file_hash(f)
    return out


def diagram_hashes():
    return {src: file_hash(HERE / src) for src, _, _ in DIAGRAMS}


def fingerprint(hashes):
    joined = "\n".join(f"{k} {v}" for k, v in sorted(hashes.items()))
    return hashlib.sha256(joined.encode()).hexdigest()[:8]


def git_head():
    try:
        r = subprocess.run(["git", "-C", str(ROOT), "rev-parse", "--short", "HEAD"],
                           capture_output=True, text=True, timeout=10)
        return r.stdout.strip() or None
    except (OSError, subprocess.SubprocessError):
        return None


def load_manifest():
    if MANIFEST.exists():
        return json.loads(MANIFEST.read_text(encoding="utf-8"))
    return {}


def write_manifest(sources, diagrams):
    data = {
        "stamped": datetime.date.today().isoformat(),
        "commit": git_head(),
        "fingerprint": fingerprint(sources),
        "sources": sources,
        "diagrams": diagrams,
    }
    MANIFEST.write_text(json.dumps(data, ensure_ascii=False, indent=2) + "\n", encoding="utf-8")
    return data


# ---------- render ----------

def browser():
    for c in BROWSERS:
        if c and Path(c).exists():
            return c
    raise SystemExit("Не найден Edge или Chrome; задайте BROWSER_BIN")


def trim_bottom(img):
    from PIL import Image, ImageChops
    rgb = img.convert("RGB")
    bg = Image.new("RGB", rgb.size, rgb.getpixel((rgb.width - 1, rgb.height - 1)))
    box = ImageChops.difference(rgb, bg).getbbox()
    if box:
        return rgb.crop((0, 0, rgb.width, min(rgb.height, box[3] + 36)))
    return rgb


def shoot(bin_path, html_path, png_path, width, height=6000):
    profile = tempfile.mkdtemp(prefix="pipeshot-")
    try:
        args = [bin_path, "--headless=new", "--disable-gpu", "--hide-scrollbars", "--no-first-run",
                "--disable-extensions", f"--user-data-dir={profile}", "--force-device-scale-factor=1",
                f"--window-size={width},{height}", f"--screenshot={png_path}", html_path.resolve().as_uri()]
        subprocess.run(args, check=True, timeout=120, stdout=subprocess.DEVNULL, stderr=subprocess.DEVNULL)
    finally:
        shutil.rmtree(profile, ignore_errors=True)


def render():
    from PIL import Image
    sources = watched_files()
    stamp = (f"Сверено со скиллами {datetime.date.today().isoformat()}"
             f" · коммит {git_head() or '—'} · отпечаток {fingerprint(sources)}")
    bin_path = browser()
    for src, out, width in DIAGRAMS:
        html = (HERE / src).read_text(encoding="utf-8")
        if re.search(r'(src|href)\s*=\s*["\']?(https?:)?//|@import|url\(\s*[\'"]?(https?:)?//', html, re.I):
            raise SystemExit(f"{src}: внешний ресурс (src/href/@import/url) — схема должна быть самодостаточной")
        html = html.replace("<!--STAMP-->", stamp)
        with tempfile.TemporaryDirectory() as tmp:
            page = Path(tmp) / "page.html"
            page.write_text(html, encoding="utf-8")
            png = Path(tmp) / "shot.png"
            shoot(bin_path, page, png, width)
            img = Image.open(png)
            img.load()
        img = trim_bottom(img)
        target = ROOT / "docs" / out
        img.save(target, "PNG", optimize=True)
        print("ok", target.relative_to(ROOT).as_posix(), f"{img.width}x{img.height}")
    data = write_manifest(sources, diagram_hashes())
    print("отпечаток", data["fingerprint"], "записан в", MANIFEST.relative_to(ROOT).as_posix())


# ---------- check ----------

def stale_report():
    m = load_manifest()
    old = m.get("sources", {})
    new = watched_files()
    changed = sorted(k for k in new if k in old and old[k] != new[k])
    added = sorted(k for k in new if k not in old)
    removed = sorted(k for k in old if k not in new)
    old_d = m.get("diagrams", {})
    unrendered = sorted(k for k, v in diagram_hashes().items() if old_d.get(k) != v)
    pngs_missing = [out for _, out, _ in DIAGRAMS if not (ROOT / "docs" / out).exists()]
    return m, changed, added, removed, unrendered, pngs_missing


def check(hook=False):
    if hook:
        try:
            payload = json.loads(sys.stdin.read() or "{}")
        except ValueError:
            payload = {}
        if payload.get("stop_hook_active"):
            return 0  # уже напоминали в этом ходе — не зацикливаться

    m, changed, added, removed, unrendered, missing = stale_report()
    if not (changed or added or removed or unrendered or missing):
        if not hook:
            print("Схемы актуальны, отпечаток", m.get("fingerprint"))
        return 0

    lines = ["Схемы пайплайна (docs/pipeline-simple.png, docs/pipeline-detailed.png) отстали от исходников."]
    for title, items in (("Изменились", changed), ("Новые", added), ("Удалены", removed),
                         ("HTML схем правился, PNG не перерисован", unrendered), ("Нет картинки", missing)):
        if items:
            lines.append(f"{title}: " + ", ".join(items))
    base = m.get("commit")
    if base and (changed or removed):
        lines.append(f"Что поменялось: git diff {base} -- " + " ".join(changed + removed))
    lines.append("Порядок — docs/pipeline/README.md: если правка меняет шаги, скрипты, файлы, режимы или паузы "
                 "человека — поправить docs/pipeline/pipeline-*.html и выполнить "
                 "`python -X utf8 docs/pipeline/diagrams.py render`; если не меняет (опечатка, формулировка) — "
                 "`python -X utf8 docs/pipeline/diagrams.py stamp`. Сказать человеку, что сделано со схемами.")
    print("\n".join(lines), file=sys.stderr if hook else sys.stdout)
    return 2 if hook else 1


def main():
    args = sys.argv[1:]
    cmd = args[0] if args else "check"
    if cmd == "render":
        render()
    elif cmd == "stamp":
        if diagram_hashes() != load_manifest().get("diagrams"):
            raise SystemExit("HTML схем менялся после рендера — нужен render, а не stamp")
        data = write_manifest(watched_files(), diagram_hashes())
        print("отпечаток", data["fingerprint"], "записан (картинки не перерисованы)")
    elif cmd == "check":
        sys.exit(check(hook="--hook" in args))
    else:
        raise SystemExit(__doc__)


if __name__ == "__main__":
    main()
