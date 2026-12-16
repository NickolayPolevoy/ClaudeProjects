#!/usr/bin/env python3
"""Локальная копия публичных страниц сайта со стилями, скриптами и картинками.

Нужна, когда встроенный браузер блокирует ресурсы домена Local (ERR_BLOCKED_BY_CLIENT).

Запуск: python -X utf8 snapshot.py <адрес> <папка> [пути...]
        python -X utf8 snapshot.py http://site.ru <scratchpad>/snap / /slug/ "/?s=слово" /no-such-page/
Потом:  python -m http.server 8765 --bind 127.0.0.1 --directory <папка>

Без путей сохраняются главная и 404. Страницы с запросом (?s=…) ложатся в _q1/, _q2/ … — адрес печатается.
Папку задавать вне репозитория и LocalWP: новую, пустую или от прошлого запуска.
"""
import argparse
import html
import pathlib
import re
import sys
import urllib.error
import urllib.parse
import urllib.request

MARK = ".snapshot"


def get(url):
    """Тело ответа и код; 404 тоже нужна как страница."""
    url = urllib.parse.quote(url, safe=":/?&=%#+,;@~!$'()*-._")
    try:
        with urllib.request.urlopen(url, timeout=90) as r:
            return r.read(), r.status
    except urllib.error.HTTPError as e:
        return e.read(), e.code


def main():
    ap = argparse.ArgumentParser()
    ap.add_argument("base")
    ap.add_argument("out")
    ap.add_argument("paths", nargs="*", default=["/", "/no-such-page/"])
    a = ap.parse_args()
    base = a.base.rstrip("/")
    out = pathlib.Path(a.out).resolve()
    if out.exists() and any(out.iterdir()) and not (out / MARK).exists():
        sys.exit(f"Папка не пустая и не от snapshot.py: {out}")
    out.mkdir(parents=True, exist_ok=True)
    (out / MARK).write_text(base + "\n", encoding="utf-8")

    done, failed = set(), []
    asset_url = re.compile(re.escape(base) + r"/(?:wp-content|wp-includes)/[^\s\"'<>()\\]+")

    def local(path):
        target = (out / urllib.parse.unquote(path).lstrip("/")).resolve()
        if out not in target.parents and target != out:
            sys.exit(f"Путь выходит из папки копии: {path}")
        return target

    def asset(url):
        path = urllib.parse.urlsplit(url).path
        if path in done:
            return
        done.add(path)
        body, code = get(base + path)
        if code != 200:
            failed.append(f"{code} {path}")
            return
        if path.endswith(".css"):
            # Шрифты и фоны, на которые CSS ссылается относительным или полным адресом.
            text = body.decode("utf-8", "replace")
            for ref in re.findall(r"url\(\s*['\"]?([^'\")]+)", text):
                full = urllib.parse.urljoin(base + path, ref)
                if full.startswith(base + "/"):
                    asset(full)
            body = text.replace(base, "").encode("utf-8")
        target = local(path)
        target.parent.mkdir(parents=True, exist_ok=True)
        target.write_bytes(body)

    queries = 0
    for page in a.paths:
        if not page.startswith("/"):
            sys.exit(f"Путь должен начинаться с «/»: {page} (в Git Bash — с MSYS_NO_PATHCONV=1)")
        body, code = get(base + page)
        text = body.decode("utf-8", "replace")
        for url in asset_url.findall(text):
            asset(html.unescape(url))
        for bad in ("<b>Warning</b>:", "<b>Notice</b>:", "<b>Fatal error</b>:", "<b>Deprecated</b>:"):
            if bad in text:
                print(f"ВНИМАНИЕ: PHP {bad} на {page}")
        if "?" in page:
            queries += 1
            where = f"/_q{queries}/"
        else:
            where = page if page.endswith("/") else page + "/"
        target = local(where) / "index.html"
        target.parent.mkdir(parents=True, exist_ok=True)
        target.write_text(text.replace(base, ""), encoding="utf-8")
        print(f"{code} {page} -> {where}")

    print(f"страниц {len(a.paths)}, файлов {len(done) - len(failed)}")
    for item in failed:
        print("не скачано:", item)


if __name__ == "__main__":
    main()
