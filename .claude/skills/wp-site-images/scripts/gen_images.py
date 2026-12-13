"""Провайдер pixel: процедурные иллюстрации 1600x900 JPEG по библиотеке мотивов (стиль ретро-игр).
Подходит сайтам, где пиксель-арт уместен по теме. Для остальных — провайдер svg (render_svg.py).

Запуск: python gen_images.py <sites/<сайт>> [--only slug1,slug2] [--force]
Берёт поле `motif:` из texts/NN-*.txt и пишет images/<slug>.jpg.
Существующие файлы не перезаписывает без --force. Мотив не может повторяться внутри сайта.
Новый мотив = новая функция m_<имя>(r) и запись в MOTIFS. Палитру сайта можно задать в site.json → "palette".
"""
import argparse
import hashlib
import json
import math
import random
from pathlib import Path

from PIL import Image, ImageDraw, ImageFilter, ImageFont

W, H = 1600, 900
PW, PH = 160, 90  # пиксельная сетка, масштаб x10

INK = (21, 23, 28)
INK2 = (38, 42, 52)
PAPER = (243, 239, 230)
SAND = (233, 222, 198)
SIGNAL = (30, 127, 92)
SIGNAL_L = (120, 205, 160)
AMBER = (217, 142, 43)
AMBER_L = (246, 196, 110)
BLUE = (40, 92, 170)
YELLOW = (246, 206, 70)

BAYER = [[0, 8, 2, 10], [12, 4, 14, 6], [3, 11, 1, 9], [15, 7, 13, 5]]


def rng_for(slug):
    return random.Random(int(hashlib.md5(slug.encode()).hexdigest(), 16))


def lerp(a, b, t):
    return tuple(int(a[i] + (b[i] - a[i]) * t) for i in range(3))


def dither_gradient(img, top, bottom, y0=0, y1=None, steps=5):
    """Вертикальный градиент с ditherом, как в старых играх."""
    px = img.load()
    w, h = img.size
    y1 = h if y1 is None else y1
    cols = [lerp(top, bottom, i / (steps - 1)) for i in range(steps)]
    for y in range(y0, y1):
        t = (y - y0) / max(1, (y1 - y0 - 1)) * (steps - 1)
        base = int(t)
        frac = t - base
        for x in range(w):
            thr = (BAYER[y % 4][x % 4] + 0.5) / 16
            idx = min(steps - 1, base + (1 if frac > thr else 0))
            px[x, y] = cols[idx]


def up(img):
    return img.resize((W, H), Image.NEAREST)


def smooth_canvas(bg):
    return Image.new("RGB", (W * 2, H * 2), bg)


def down(img):
    return img.resize((W, H), Image.LANCZOS)


def stars(d, r, n, area, color=(230, 230, 210)):
    x0, y0, x1, y1 = area
    for _ in range(n):
        d.point((r.randint(x0, x1), r.randint(y0, y1)), fill=color)


def hills(d, r, base, amp, color, freq=0.08, w=PW, h=PH):
    ph = r.random() * 6
    for x in range(w):
        y = int(base + math.sin(x * freq + ph) * amp + math.sin(x * freq * 2.7 + ph * 2) * amp * 0.4)
        d.line([(x, y), (x, h)], fill=color)


def grid_lines(d, step, color, w, h, width=1):
    for x in range(0, w, step):
        d.line([(x, 0), (x, h)], fill=color, width=width)
    for y in range(0, h, step):
        d.line([(0, y), (w, y)], fill=color, width=width)


# ---------- пиксельные мотивы ----------

def m_slice(r):
    img = Image.new("RGB", (PW, PH))
    dither_gradient(img, (16, 20, 40), (40, 70, 90), 0, 40)
    d = ImageDraw.Draw(img)
    stars(d, r, 40, (0, 0, PW, 25))
    ground = 40
    layers = [((70, 150, 70), 3), ((120, 84, 52), 12), ((92, 92, 100), 14), ((60, 60, 72), 30)]
    y = ground
    for col, th in layers:
        d.rectangle([0, y, PW, y + th], fill=col)
        y += th
    for _ in range(80):
        x, yy = r.randint(0, PW), r.randint(ground + 4, PH)
        d.point((x, yy), fill=lerp(INK, (150, 120, 90), r.random()))
    for _ in range(12):
        x, yy = r.randint(5, PW - 5), r.randint(ground + 30, PH - 3)
        d.rectangle([x, yy, x + 1, yy + 1], fill=AMBER_L)
    # трава
    for x in range(0, PW, 2):
        d.point((x, ground - 1), fill=(110, 190, 90))
    # рамка среза
    sx = 58
    d.rectangle([sx, 8, sx + 44, PH - 4], outline=SIGNAL_L)
    d.rectangle([sx + 1, 9, sx + 43, PH - 5], outline=SIGNAL)
    # персонаж
    d.rectangle([78, ground - 7, 81, ground - 1], fill=AMBER)
    d.rectangle([78, ground - 9, 81, ground - 8], fill=(250, 220, 180))
    return up(img)


def m_coins(r):
    img = Image.new("RGB", (PW, PH))
    dither_gradient(img, (245, 230, 196), (220, 196, 150))
    d = ImageDraw.Draw(img)
    d.rectangle([0, 70, PW, PH], fill=(196, 160, 110))
    for i, x in enumerate(range(18, 150, 22)):
        hgt = r.randint(4, 14)
        for k in range(hgt):
            yy = 68 - k * 3
            d.ellipse([x, yy, x + 16, yy + 5], fill=AMBER, outline=(140, 80, 20))
        top = 68 - (hgt - 1) * 3
        d.ellipse([x, top, x + 16, top + 5], fill=AMBER_L, outline=(140, 80, 20))
    # шестерни
    for cx, cy, rad in [(40, 18, 9), (120, 22, 12)]:
        for a in range(0, 360, 45):
            ax = cx + math.cos(math.radians(a)) * (rad + 2)
            ay = cy + math.sin(math.radians(a)) * (rad + 2)
            d.rectangle([ax - 1, ay - 1, ax + 1, ay + 1], fill=INK2)
        d.ellipse([cx - rad, cy - rad, cx + rad, cy + rad], fill=INK2)
        d.ellipse([cx - rad // 3, cy - rad // 3, cx + rad // 3, cy + rad // 3], fill=(245, 230, 196))
    return up(img)


def m_glyphs(r):
    img = Image.new("RGB", (PW, PH), (22, 40, 80))
    d = ImageDraw.Draw(img)
    d.fontmode = "1"
    try:
        font = ImageFont.truetype("C:/Windows/Fonts/consolab.ttf", 11)
    except OSError:
        font = ImageFont.load_default()
    chars = "ЇЄҐІЙЖЩЯїєґіAБВГДЬЮabcSЦЧШЭ"
    for gy in range(0, PH, 15):
        for gx in range(0, PW, 12):
            ch = r.choice(chars)
            col = r.choice([YELLOW, (90, 140, 210), (200, 215, 235), YELLOW, BLUE])
            if r.random() < 0.18:
                d.rectangle([gx, gy, gx + 11, gy + 14], fill=YELLOW)
                col = (22, 40, 80)
            d.text((gx + 2, gy + 1), ch, font=font, fill=col)
    return up(img)


def m_roads(r):
    img = Image.new("RGB", (PW, PH))
    dither_gradient(img, (250, 200, 120), (240, 140, 90), 0, 45)
    d = ImageDraw.Draw(img)
    d.ellipse([70, 22, 90, 42], fill=(255, 236, 170))
    d.rectangle([0, 40, PW, PH], fill=(90, 140, 80))
    hills(d, r, 40, 2, (70, 118, 70))
    fork_y = 70
    # общий участок от нижнего края до развилки
    for y in range(fork_y, PH):
        t = (y - fork_y) / (PH - fork_y)
        half = 7 + t * 7
        d.line([(80 - half, y), (80 + half, y)], fill=(200, 180, 140))
        if y % 6 < 3:
            d.point((80, y), fill=(250, 240, 210))
    # две дороги расходятся к разным точкам горизонта
    for hx in (30, 132):
        for y in range(42, fork_y + 1):
            t = (y - 42) / (fork_y - 42)
            cx = hx + (80 - hx) * t
            half = 0.6 + t * 6
            d.line([(cx - half, y), (cx + half, y)], fill=(200, 180, 140))
            if y % 5 < 2:
                d.point((int(cx), y), fill=(250, 240, 210))
    for _ in range(30):
        x = r.randint(0, PW)
        y = r.randint(48, PH - 1)
        d.point((x, y), fill=(60, 100, 60))
    return up(img)


def m_pad(r):
    img = Image.new("RGB", (PW, PH), (24, 60, 48))
    d = ImageDraw.Draw(img)
    grid_lines(d, 8, (32, 78, 62), PW, PH)
    for _ in range(26):
        x, y = r.randint(4, PW - 6), r.randint(4, PH - 6)
        d.rectangle([x, y, x + 2, y + 2], fill=r.choice([AMBER_L, SIGNAL_L, PAPER]))
    # геймпад
    d.rounded_rectangle([46, 30, 114, 62], radius=10, fill=INK, outline=PAPER)
    d.ellipse([40, 44, 66, 70], fill=INK, outline=PAPER)
    d.ellipse([94, 44, 120, 70], fill=INK, outline=PAPER)
    d.rectangle([47, 45, 65, 61], fill=INK)
    d.rectangle([95, 45, 113, 61], fill=INK)
    d.rectangle([55, 41, 57, 51], fill=PAPER)
    d.rectangle([51, 45, 61, 47], fill=PAPER)
    for (bx, by, c) in [(100, 40, AMBER), (105, 45, SIGNAL_L), (95, 45, YELLOW), (100, 50, (220, 90, 80))]:
        d.rectangle([bx, by, bx + 3, by + 3], fill=c)
    d.rectangle([75, 44, 78, 45], fill=PAPER)
    d.rectangle([82, 44, 85, 45], fill=PAPER)
    return up(img)


def m_path(r):
    img = Image.new("RGB", (PW, PH))
    dither_gradient(img, (10, 14, 26), (24, 46, 46))
    d = ImageDraw.Draw(img)
    stars(d, r, 25, (0, 0, PW, 30))
    for layer, col in enumerate([(18, 40, 36), (14, 30, 28), (10, 22, 20)]):
        for _ in range(16):
            x = r.randint(-5, PW + 5)
            base = 50 + layer * 12 + r.randint(-3, 3)
            hgt = r.randint(16, 30)
            d.polygon([(x, base - hgt), (x - 8, base), (x + 8, base)], fill=col)
            d.rectangle([x - 1, base, x + 1, base + 3], fill=(30, 22, 18))
    for i in range(14):
        t = i / 13
        y = int(PH - 4 - t * 40)
        x = int(80 + math.sin(t * 5) * 18 * (1 - t))
        s = int(7 - t * 5)
        glow = lerp(SIGNAL_L, (200, 255, 220), 1 - t)
        d.rectangle([x - s, y - max(1, s // 2), x + s, y + max(1, s // 2)], fill=glow)
    return up(img)


def m_bars(r):
    img = Image.new("RGB", (PW, PH), PAPER)
    d = ImageDraw.Draw(img)
    grid_lines(d, 10, (226, 218, 200), PW, PH)
    vals = []
    v = 10
    for i in range(10):
        v = max(6, min(64, v + r.randint(-2, 9)))
        vals.append(v)
    for i, v in enumerate(vals):
        x = 14 + i * 14
        d.rectangle([x, 78 - v, x + 9, 78], fill=SIGNAL if i % 3 else AMBER)
        d.rectangle([x, 78 - v, x + 9, 78 - v + 1], fill=INK)
    pts = [(18 + i * 14, 78 - v - 5) for i, v in enumerate(vals)]
    d.line(pts, fill=INK, width=1)
    for p in pts:
        d.rectangle([p[0] - 1, p[1] - 1, p[0] + 1, p[1] + 1], fill=INK)
    d.rectangle([0, 78, PW, PH], fill=INK)
    return up(img)


def m_pixelscape(r):
    img = Image.new("RGB", (PW, PH))
    dither_gradient(img, (60, 40, 90), (245, 150, 90), 0, 55, steps=6)
    d = ImageDraw.Draw(img)
    d.ellipse([96, 34, 122, 60], fill=(255, 220, 140))
    hills(d, r, 52, 4, (120, 70, 100), 0.05)
    hills(d, r, 62, 4, (80, 50, 80), 0.07)
    hills(d, r, 72, 3, (40, 30, 56), 0.11)
    for _ in range(5):
        x = r.randint(5, 150)
        d.line([(x, 8 + r.randint(0, 10)), (x + 3, 8 + r.randint(0, 10))], fill=(250, 200, 170))
    return up(img)


def m_stairs(r):
    img = Image.new("RGB", (PW, PH))
    dither_gradient(img, (30, 60, 110), (120, 180, 210))
    d = ImageDraw.Draw(img)
    for _ in range(4):
        cx, cy = r.randint(0, PW), r.randint(5, 30)
        for k in range(3):
            d.ellipse([cx + k * 6, cy, cx + k * 6 + 10, cy + 5], fill=(235, 240, 245))
    for i in range(7):
        x = 6 + i * 21
        y = 80 - i * 10
        d.rectangle([x, y, x + 16, y + 4], fill=(110, 80, 50))
        d.rectangle([x, y, x + 16, y + 1], fill=(110, 190, 90))
    d.line([(150, 4), (150, 16)], fill=PAPER)
    d.polygon([(151, 4), (158, 7), (151, 10)], fill=AMBER)
    d.rectangle([28, 64, 30, 69], fill=AMBER)
    d.rectangle([28, 62, 30, 63], fill=(250, 220, 180))
    return up(img)


def m_checklist(r):
    img = Image.new("RGB", (PW, PH), (232, 226, 212))
    d = ImageDraw.Draw(img)
    for y in range(0, PH, 2):
        if y % 4 == 0:
            d.line([(0, y), (PW, y)], fill=(226, 219, 204))
    d.rectangle([48, 6, 112, 86], fill=(160, 120, 80))
    d.rectangle([52, 12, 108, 82], fill=(252, 250, 244))
    d.rectangle([70, 4, 90, 10], fill=(120, 124, 132))
    for i in range(6):
        y = 20 + i * 10
        d.rectangle([57, y, 62, y + 5], outline=INK)
        if i < 4 or r.random() < 0.3:
            d.line([(58, y + 3), (59, y + 4), (62, y)], fill=SIGNAL)
        d.line([(66, y + 3), (66 + r.randint(20, 36), y + 3)], fill=(150, 150, 150))
    return up(img)


def m_city(r):
    img = Image.new("RGB", (PW, PH))
    dither_gradient(img, (24, 30, 60), (200, 110, 90))
    d = ImageDraw.Draw(img)
    stars(d, r, 20, (0, 0, PW, 20))
    x = 0
    while x < PW:
        bw = r.randint(10, 20)
        bh = r.randint(20, 60)
        col = r.choice([(30, 32, 44), (40, 44, 58), (26, 28, 38)])
        d.rectangle([x, PH - bh, x + bw, PH], fill=col)
        for wy in range(PH - bh + 3, PH - 3, 5):
            for wx in range(x + 2, x + bw - 2, 4):
                if r.random() < 0.45:
                    d.rectangle([wx, wy, wx + 1, wy + 2], fill=r.choice([AMBER_L, YELLOW, (240, 230, 200)]))
        x += bw + r.randint(0, 2)
    return up(img)


def m_paper(r):
    img = Image.new("RGB", (PW, PH), (32, 96, 72))
    d = ImageDraw.Draw(img)
    for gy in range(0, PH, 6):
        for gx in range(0, PW, 6):
            if (gx // 6 + gy // 6) % 2 == 0:
                d.rectangle([gx, gy, gx + 5, gy + 5], fill=(36, 106, 80))
    d.polygon([(46, 12), (104, 8), (110, 82), (52, 86)], fill=(250, 246, 236))
    for i in range(9):
        y = 20 + i * 7
        d.line([(56, y + 1), (56 + r.randint(30, 44), y)], fill=(150, 150, 150))
    d.line([(118, 10), (92, 60)], fill=PAPER, width=2)
    d.polygon([(118, 10), (130, 6), (124, 22)], fill=AMBER_L)
    d.point((92, 61), fill=INK)
    return up(img)


def m_envelope(r):
    img = Image.new("RGB", (PW, PH), (18, 62, 48))
    d = ImageDraw.Draw(img)
    for k in range(1, 6):
        rad = 14 + k * 9
        col = lerp(SIGNAL_L, (18, 62, 48), k / 6)
        d.arc([104 - rad, 30 - rad, 104 + rad, 30 + rad], 300, 30, fill=col, width=1)
    d.rectangle([40, 34, 100, 72], fill=PAPER, outline=INK)
    d.line([(40, 34), (70, 56), (100, 34)], fill=INK)
    d.line([(40, 72), (62, 52)], fill=(200, 196, 186))
    d.line([(100, 72), (78, 52)], fill=(200, 196, 186))
    d.rectangle([86, 38, 95, 46], fill=AMBER)
    return up(img)


def m_lock(r):
    """Щит с навесным замком на фоне рассыпанных битов данных (приватность)."""
    bg = (16, 40, 34)
    img = Image.new("RGB", (PW, PH), bg)
    d = ImageDraw.Draw(img)
    for _ in range(140):
        x, y = r.randrange(0, PW, 3), r.randrange(0, PH, 3)
        d.rectangle([x, y, x + 1, y + 1], fill=lerp(bg, SIGNAL, 0.25 + r.random() * 0.35))
    shield = [(50, 12), (80, 5), (110, 12), (110, 44), (80, 84), (50, 44)]
    d.polygon(shield, fill=INK2, outline=SIGNAL_L)
    d.polygon([(54, 15), (80, 9), (106, 15), (106, 43), (80, 78), (54, 43)], outline=SIGNAL)
    d.line([(55, 16), (55, 42)], fill=lerp(INK2, SIGNAL_L, 0.5))  # блик слева: свет сверху слева
    d.rectangle([70, 25, 72, 40], fill=PAPER)  # дужка
    d.rectangle([88, 25, 90, 40], fill=PAPER)
    d.rectangle([72, 22, 88, 24], fill=PAPER)
    d.rectangle([66, 38, 94, 62], fill=AMBER, outline=INK)
    d.rectangle([67, 39, 93, 41], fill=AMBER_L)
    d.rectangle([78, 46, 82, 50], fill=INK)  # замочная скважина
    d.rectangle([79, 51, 81, 56], fill=INK)
    return up(img)


# ---------- гладкие мотивы ----------

def m_graph(r):
    img = smooth_canvas((16, 20, 28))
    d = ImageDraw.Draw(img)
    grid_lines(d, 80, (26, 32, 42), W * 2, H * 2, 2)
    main_y = 900
    xs = list(range(180, W * 2 - 100, 190))
    nodes = [(x, main_y) for x in xs]
    d.line([(100, main_y), (W * 2 - 60, main_y)], fill=SIGNAL, width=12)
    branches = [(1, 4, 480, AMBER), (3, 7, 1320, SIGNAL_L), (8, 12, 520, (110, 150, 230)), (10, 14, 1300, AMBER_L)]
    for start, end, by, col in branches:
        end = min(end, len(xs) - 1)
        a, b = xs[start], xs[end]
        pts = [(a, main_y)] + [(x, by) for x in xs[start + 1:end]] + [(b, main_y)]
        d.line(pts, fill=col, width=10, joint="curve")
        nodes += [(x, by) for x in xs[start + 1:end]]
    for n in nodes:
        for g in range(5, 0, -1):
            d.ellipse([n[0] - 18 - g * 8, n[1] - 18 - g * 8, n[0] + 18 + g * 8, n[1] + 18 + g * 8], fill=lerp((16, 20, 28), SIGNAL, 0.12 * (6 - g)))
        d.ellipse([n[0] - 22, n[1] - 22, n[0] + 22, n[1] + 22], fill=r.choice([SIGNAL_L, AMBER_L, PAPER]), outline=INK, width=4)
    return down(img)


def m_wire(r):
    img = smooth_canvas((26, 104, 76))
    d = ImageDraw.Draw(img)
    for i in range(9):
        hgt = r.randint(200, 900)
        x = 1900 + i * 130
        d.rectangle([x, 1700 - hgt, x + 90, 1700], outline=SIGNAL_L, width=6)
    cx, cy = 1000, 900
    pts = [(cx - 330, cy - 620), (cx + 330, cy - 620), (cx + 330, cy + 620), (cx - 330, cy + 620)]
    d.rounded_rectangle([pts[0], pts[2]], radius=70, outline=PAPER, width=10)
    for k in range(1, 8):
        y = cy - 620 + k * 155
        d.line([(cx - 330, y), (cx + 330, y + r.randint(-40, 40))], fill=SIGNAL_L, width=4)
    for k in range(1, 4):
        x = cx - 330 + k * 165
        d.line([(x, cy - 620), (x + r.randint(-30, 30), cy + 620)], fill=SIGNAL_L, width=4)
    for _ in range(14):
        a = (r.randint(cx - 320, cx + 320), r.randint(cy - 600, cy + 600))
        b = (r.randint(cx - 320, cx + 320), r.randint(cy - 600, cy + 600))
        d.line([a, b], fill=(160, 220, 190), width=3)
    d.ellipse([cx - 30, cy + 520, cx + 30, cy + 580], outline=PAPER, width=6)
    return down(img)


def m_crystal(r):
    img = smooth_canvas((18, 20, 30))
    d = ImageDraw.Draw(img)
    cx, cy = W, H
    for _ in range(60):
        x, y = r.randint(0, W * 2), r.randint(0, H * 2)
        d.ellipse([x - 3, y - 3, x + 3, y + 3], fill=(60, 70, 90))
    top = (cx, cy - 820)
    bottom = (cx, cy + 820)
    ring = []
    for i in range(7):
        a = i / 7 * math.tau + r.random() * 0.3
        ring.append((cx + math.cos(a) * 620, cy - 160 + math.sin(a) * 210))
    for i, p in enumerate(ring):
        q = ring[(i + 1) % len(ring)]
        shade = 0.3 + 0.7 * (0.5 + 0.5 * math.cos(i))
        d.polygon([top, p, q], fill=lerp((18, 20, 30), SIGNAL, shade * 0.55))
        d.polygon([bottom, p, q], fill=lerp((18, 20, 30), (40, 70, 110), shade * 0.6))
    for i, p in enumerate(ring):
        q = ring[(i + 1) % len(ring)]
        for a, b in [(top, p), (bottom, p), (p, q)]:
            d.line([a, b], fill=SIGNAL_L, width=5)
    for p in ring + [top, bottom]:
        d.ellipse([p[0] - 12, p[1] - 12, p[0] + 12, p[1] + 12], fill=AMBER_L)
    img = img.filter(ImageFilter.SMOOTH)
    return down(img)


def m_wave(r):
    img = smooth_canvas(INK)
    d = ImageDraw.Draw(img)
    for k, col in enumerate([SIGNAL_L, SIGNAL, AMBER, AMBER_L]):
        amp = 160 + k * 60
        f = 0.004 + k * 0.0015
        ph = r.random() * 6
        pts = [(x, 700 + math.sin(x * f + ph) * amp * math.sin(x / (W * 2) * math.pi)) for x in range(0, W * 2, 8)]
        d.line(pts, fill=col, width=8)
    for i in range(48):
        x = 80 + i * 66
        hgt = int(abs(math.sin(i * 0.37 + r.random())) * 420 + 40)
        d.rectangle([x, 1720 - hgt, x + 44, 1720], fill=SIGNAL if i % 5 else AMBER)
    return down(img)


def m_network(r):
    img = smooth_canvas((14, 22, 30))
    d = ImageDraw.Draw(img)
    # условная карта из точек
    for y in range(40, H * 2, 40):
        for x in range(40, W * 2, 40):
            v = math.sin(x * 0.002 + 1.3) + math.cos(y * 0.003 - 0.4) + math.sin((x + y) * 0.0015)
            if v > 0.6:
                d.ellipse([x - 5, y - 5, x + 5, y + 5], fill=(36, 52, 62))
    nodes = [(r.randint(300, W * 2 - 300), r.randint(250, H * 2 - 250)) for _ in range(7)]
    for i, a in enumerate(nodes):
        for b in nodes[i + 1:]:
            if r.random() < 0.55:
                d.line([a, b], fill=(60, 140, 110), width=5)
    for n in nodes:
        for g in range(6, 0, -1):
            rad = 20 + g * 14
            d.ellipse([n[0] - rad, n[1] - rad, n[0] + rad, n[1] + rad], fill=lerp((14, 22, 30), SIGNAL, 0.1 * (7 - g)))
        d.ellipse([n[0] - 22, n[1] - 22, n[0] + 22, n[1] + 22], fill=AMBER_L)
    return down(img)


MOTIFS = {
    "slice": m_slice, "coins": m_coins, "glyphs": m_glyphs, "roads": m_roads, "pad": m_pad,
    "path": m_path, "bars": m_bars, "pixelscape": m_pixelscape, "stairs": m_stairs,
    "checklist": m_checklist, "city": m_city, "paper": m_paper, "envelope": m_envelope,
    "lock": m_lock, "graph": m_graph, "wire": m_wire, "crystal": m_crystal, "wave": m_wave, "network": m_network,
}


def hex_rgb(value):
    value = value.lstrip("#")
    return tuple(int(value[i:i + 2], 16) for i in (0, 2, 4))


def apply_palette(site_dir):
    """Переопределяет базовые цвета из site.json → palette (ink, paper, signal, amber...)."""
    manifest = site_dir / "site.json"
    if not manifest.exists():
        return
    palette = json.loads(manifest.read_text(encoding="utf-8")).get("palette", {})
    names = {"ink": "INK", "paper": "PAPER", "signal": "SIGNAL", "signal_light": "SIGNAL_L",
             "amber": "AMBER", "amber_light": "AMBER_L", "blue": "BLUE", "yellow": "YELLOW"}
    for key, const in names.items():
        if key in palette:
            globals()[const] = hex_rgb(palette[key])


def main():
    ap = argparse.ArgumentParser()
    ap.add_argument("site_dir")
    ap.add_argument("--only", default="")
    ap.add_argument("--force", action="store_true")
    a = ap.parse_args()

    site_dir = Path(a.site_dir)
    texts, out = site_dir / "texts", site_dir / "images"
    out.mkdir(parents=True, exist_ok=True)
    apply_palette(site_dir)
    only = {s.strip() for s in a.only.split(",") if s.strip()}

    seen, missing = {}, []
    for f in sorted(texts.glob("[0-9]*.txt")):
        head = f.read_text(encoding="utf-8").split("\n---\n", 1)[0]
        meta = dict(line.split(": ", 1) for line in head.splitlines() if ": " in line)
        slug, motif = meta["slug"], meta.get("motif", "")
        if motif in seen:
            raise SystemExit(f"Мотив {motif} повторяется: {seen[motif]} и {slug}")
        seen[motif] = slug
        if only and slug not in only:
            continue
        target = out / f"{slug}.jpg"
        if target.exists() and not a.force:
            continue
        if motif not in MOTIFS:
            missing.append(f"{slug} (мотив '{motif}' не реализован)")
            continue
        img = MOTIFS[motif](rng_for(slug))
        assert img.size == (W, H)
        img.save(target, "JPEG", quality=88, optimize=True, progressive=True)
        print("ok", slug, motif)
    if missing:
        raise SystemExit("Нет картинки: " + ", ".join(missing))


main()
