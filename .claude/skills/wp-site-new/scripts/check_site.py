"""Проверка SEO и гигиены собранного сайта: обход всех URL из карты сайта (brief.md → «Готово», пункт SEO).

Запуск: python -X utf8 check_site.py <адрес сайта> [--admin <логин>] [--lang ru-RU] [--alt /ru/=ru-UA] [--home-paged]

SEO на сайтах печатает Rank Math (стоит на каждом, brief.md → «SEO»): нет его метки в <head> главной или его карты
/sitemap_index.xml — одно замечание и выход, остальное без него не проверяется.
По каждой странице карты: код 200, один JSON-LD и он разбирается, og:title и og:image, один canonical, meta description
(разные у разных страниц), заголовок вкладки ≤ 60, один H1, нет PHP Warning/Notice, generator и эмодзи.
Затем: внутренние ссылки без 404, /page/2/ и /?author=1 — 404 (у 404 нет robots index, заголовка главной и имени
администратора: это значит, что 404 решили поздно и Rank Math успел посчитать своё), архив года — 301 на главную,
адрес записи заглавными — 301, /wp-json/wp/v2/users и /author/<админ>/ — 404, админа нет в карте,
lang, og:locale и inLanguage в JSON-LD.
Главная вида hybrid листается: --home-paged (/page/2/ — 200 с rel=prev, на главной rel=next; без флага /page/2/ — 404).
Несколько языков: --alt /ru/=ru-UA (можно повторять) — lang/og:locale/inLanguage и hreflang главной этого языка,
/ru/page/2/ — 404, карта сайта содержит страницы этого языка.
Код выхода 1, если есть замечания. Запросы без редиректов, браузер не нужен (на «настоящем» домене через hosts
браузеры дают ERR_BLOCKED_BY_CLIENT, urllib — нет).
"""
import argparse
import datetime
import html
import json
import re
import sys
import urllib.error
import urllib.request


class NoRedirect(urllib.request.HTTPRedirectHandler):
    def redirect_request(self, *args, **kwargs):
        return None


OPENER = urllib.request.build_opener(NoRedirect)
TITLE = re.compile(r"<title>(.*?)</title>", re.S)


def get(url):
    req = urllib.request.Request(url, headers={"User-Agent": "check-site"})
    for attempt in range(2):  # сразу после импорта сайт может разово не ответить
        try:
            r = OPENER.open(req, timeout=30)
            return r.status, r.read().decode("utf-8", "replace"), dict(r.headers)
        except urllib.error.HTTPError as e:
            return e.code, e.read().decode("utf-8", "replace"), dict(e.headers)
        except OSError:
            if attempt:
                raise
    return 0, "", {}


def locs(url):
    _, body, _ = get(url)
    return re.findall(r"<loc>(.*?)</loc>", body)


def main():
    ap = argparse.ArgumentParser()
    ap.add_argument("base")
    ap.add_argument("--admin", help="логин администратора (регистр не важен): его архив гостю должен быть 404")
    ap.add_argument("--home-paged", action="store_true",
                    help="главная листается (home_layout: hybrid): /page/2/ — 200 с rel=prev, на главной rel=next на неё")
    ap.add_argument("--lang", help="ожидаемый lang (site.json → locale), например ru-RU")
    ap.add_argument("--alt", action="append", default=[], metavar="/ru/=ru-UA",
                    help="главная другого языка и её ожидаемый lang (для сайта с несколькими языками)")
    a = ap.parse_args()
    base = a.base.rstrip("/")

    sitemap = "/sitemap_index.xml"
    home_body = get(base + "/")[1]
    if "rank-math" not in home_body or get(base + sitemap)[0] != 200:
        print("ЗАМЕЧАНИЕ: Rank Math не активен (нет его разметки на главной или /sitemap_index.xml). Поставить: "
              "wpx.ps1 -Site <сайт> plugin install seo-by-rank-math --activate, rewrite flush, импорт wp-site-content. "
              "Плагин уже активен — wpx.ps1 -Site <сайт> option update rank_math_registration_skip 1, rewrite flush.")
        sys.exit(1)
    urls = []
    for sm in locs(base + sitemap):
        urls += locs(sm) if sm.endswith(".xml") else [sm]
    urls = list(dict.fromkeys(urls))  # Rank Math может перечислить главную дважды
    print(f"карта сайта {sitemap}: {len(urls)} адресов")
    if not urls:
        print("ЗАМЕЧАНИЕ: карта пустая (после установки Rank Math — wpx … rewrite flush)")

    problems, descs, links = [], {}, set()
    for u in urls:
        st, b, _ = get(u)
        errs = []
        title = re.search(r"<title>(.*?)</title>", b, re.S)
        title = html.unescape(title.group(1).strip()) if title else ""
        ld = re.findall(r'<script type="application/ld\+json"[^>]*>(.*?)</script>', b, re.S)
        desc = re.search(r'<meta name="description" content="([^"]*)"', b)
        if st != 200:
            errs.append(f"код {st}")
        if len(ld) != 1:
            errs.append(f"JSON-LD x{len(ld)}")
        else:
            try:
                json.loads(ld[0])
            except ValueError:
                errs.append("JSON-LD не разбирается")
        canon = len(re.findall(r'<link rel=["\']canonical["\']', b))
        if canon != 1:
            errs.append(f"canonical x{canon}")
        if not desc:
            errs.append("нет description")
        else:
            descs.setdefault(desc.group(1), []).append(u)
        if 'og:title' not in b or 'og:image' not in b:
            errs.append("нет og:title/og:image")
        if len(title) > 60:
            errs.append(f"вкладка {len(title)} зн.: {title}")
        h1 = len(re.findall(r"<h1[\s>]", b))
        if h1 != 1:
            errs.append(f"H1 x{h1}")
        if re.search(r"(Warning|Notice|Deprecated|Fatal error)</b>:", b):
            errs.append("PHP Warning/Notice")
        if 'name="generator"' in b:
            errs.append("generator")
        if "wp-emoji" in b:
            errs.append("эмодзи")
        links.update(re.findall(r'href="(' + re.escape(base) + r'/[^"#?]*)"', b))
        if errs:
            problems.append(f"{u}: {', '.join(errs)}")
    for d, us in descs.items():
        if len(us) > 1:
            problems.append(f"одинаковый description: {', '.join(us)}")

    bad = []
    for link in sorted(links):
        if "/wp-content/" in link or "/wp-json/" in link or link.endswith(".xml"):
            continue
        st = get(link)[0]
        if st not in (200, 301):
            bad.append(f"{st} {link}")
    print(f"внутренних ссылок: {len(links)}, битых: {len(bad)}")
    problems += [f"битая ссылка: {x}" for x in bad]

    year = datetime.date.today().year
    first_post = next((u for u in urls if re.match(re.escape(base) + r"/[a-z0-9-]+/$", u) and "/category/" not in u), None)
    # Главная-гибрид (home_layout: hybrid) листается: /page/2/ существует. У лент из секций и флагмана это 404.
    checks = [("/page/2/", {200} if a.home_paged else {404}), ("/?author=1", {404}), ("/wp-json/wp/v2/users", {404})]
    if first_post:
        checks.append((first_post[len(base):].upper(), {301}))
    # В адресе автора WordPress берёт user_nicename — логин строчными (иначе тема отдаст 301 на строчный адрес).
    admin_slug = re.sub(r"[^a-z0-9_-]+", "-", a.admin.lower()).strip("-") if a.admin else ""
    if admin_slug:
        checks.append((f"/author/{admin_slug}/", {404}))
        if any(f"/author/{admin_slug}/" in u for u in urls):
            problems.append("администратор в карте сайта")
    home_title = TITLE.search(home_body)
    home_title = html.unescape(home_title.group(1)).strip() if home_title else ""
    for path, want in checks:
        st, b, _ = get(base + path)
        print(f"{path}: {st}")
        if st not in want:
            problems.append(f"{path}: {st}, ожидалось {sorted(want)}")
        if st == 404 and "<html" in b:
            # 404 решают в pre_handle_404: в template_redirect поздно — Rank Math уже посчитал заголовок и robots.
            t = TITLE.search(b)
            t = html.unescape(t.group(1)).strip() if t else ""
            r = re.search(r"<meta name=['\"]robots['\"] content=['\"]([^'\"]*)", b)
            if r and re.search(r"(^|[\s,])index\b", r.group(1)):
                problems.append(f"{path}: 404 с robots «{r.group(1)}»")
            if home_title and t == home_title and path != "/":
                problems.append(f"{path}: у 404 заголовок главной")
            if a.admin and re.search(re.escape(a.admin), t, re.I):
                problems.append(f"{path}: у 404 в заголовке имя администратора: {t}")
    st, b, h = get(f"{base}/{year}/")
    print(f"/{year}/: {st} {h.get('Location', '')}")
    if st != 301:  # архивы по датам Rank Math отключает редиректом на главную
        problems.append(f"/{year}/: {st}, ожидалось 301 (Rank Math → Заголовки и мета → Разное: архивы по датам)")

    b = home_body
    lang = re.search(r'<html[^>]*\blang="([^"]+)"', b)
    og_locale = re.search(r'og:locale" content="([^"]+)"', b)
    lang, og_locale = (lang.group(1) if lang else None), (og_locale.group(1) if og_locale else None)
    # inLanguage Rank Math берёт из локали админки — тема поправляет фильтром rank_math/schema/language.
    in_lang = sorted(set(re.findall(r'"inLanguage":"([^"]+)"', b)))
    print(f"lang: {lang}, og:locale: {og_locale}, inLanguage: {', '.join(in_lang)}")
    if a.lang and (lang != a.lang or og_locale != a.lang.replace("-", "_")):
        problems.append(f"lang/og:locale не {a.lang}")
    if a.lang and in_lang != [a.lang]:
        problems.append(f"inLanguage в JSON-LD {in_lang}, а не {a.lang} (фильтр rank_math/schema/language)")
    has_next = re.search(r'rel=["\']next["\'][^>]*/page/2/|/page/2/["\'][^>]*rel=["\']next', b)
    if a.home_paged:
        if not has_next:
            problems.append('на главной нет rel="next" на /page/2/ (его отдаёт Rank Math)')
        p2 = get(base + "/page/2/")[1]
        if not re.search(r'rel=["\']prev["\']', p2):
            problems.append('на /page/2/ нет rel="prev"')
        if re.search(r'class=["\']hero["\']', p2):
            problems.append("на /page/2/ показан герой главной")
    elif has_next:
        problems.append('на главной rel="next" на /page/2/ (это 404)')

    for spec in a.alt:
        prefix, _, want = spec.partition("=")
        prefix = "/" + prefix.strip("/") + "/"
        st, b, _ = get(base + prefix)
        if st != 200:
            problems.append(f"{prefix}: {st}")
            continue
        got = re.search(r'<html[^>]*\blang="([^"]+)"', b)
        got = got.group(1) if got else None
        og = re.search(r'og:locale" content="([^"]+)"', b)
        og = og.group(1) if og else None
        in_alt = sorted(set(re.findall(r'"inLanguage":"([^"]+)"', b)))
        print(f"{prefix}: lang {got}, og:locale {og}, inLanguage {', '.join(in_alt)}")
        if want and (got != want or og != want.replace("-", "_") or in_alt != [want]):
            problems.append(f"{prefix}: lang/og:locale/inLanguage не {want}")
        for label, body in (("/", home_body), (prefix, b)):
            tags = set(re.findall(r'hreflang="([^"]+)"', " ".join(re.findall(r'<link rel="alternate"[^>]*>', body))))
            if len(tags - {"x-default"}) < 2:
                problems.append(f"{label}: нет пары hreflang ({sorted(tags)})")
        if not any(u.startswith(base + prefix) for u in urls):
            problems.append(f"в карте сайта нет страниц {prefix}")
        title = TITLE.search(b)
        if title and html.unescape(title.group(1)).strip() == home_title:
            problems.append(f"{prefix}: заголовок вкладки тот же, что у главной языка по умолчанию")
        st = get(base + prefix + "page/2/")[0]
        print(f"{prefix}page/2/: {st}")
        if st != 404:
            problems.append(f"{prefix}page/2/: {st}, ожидалось 404")

    for p in problems:
        print("ЗАМЕЧАНИЕ:", p)
    print("замечаний:", len(problems))
    sys.exit(1 if problems else 0)


if __name__ == "__main__":
    main()
