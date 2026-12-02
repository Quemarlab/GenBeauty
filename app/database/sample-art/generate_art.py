"""
Generates the GenBeauty SAMPLE artwork (illustrated portraits, still lifes, shop fronts) as SVG files.
Run:  python generate_art.py      → writes ./svg/*.svg   (then render_png.ps1 turns them into ./png/*.png)
These are placeholders — the manager replaces them from the admin portal.
"""
import math, os, random

OUT = os.path.join(os.path.dirname(__file__), "svg")
os.makedirs(OUT, exist_ok=True)
GOLD = "#c9a45c"


def mir(x):
    return 800 - x


def star(cx, cy, r, fill="#fff", op=0.9):
    d = f"M{cx} {cy-r} Q{cx} {cy} {cx+r} {cy} Q{cx} {cy} {cx} {cy+r} Q{cx} {cy} {cx-r} {cy} Q{cx} {cy} {cx} {cy-r}Z"
    return f'<path d="{d}" fill="{fill}" opacity="{op}"/>'


def petals(seed, n, w, h, colors):
    rnd = random.Random(seed)
    out = []
    for _ in range(n):
        x, y = rnd.randint(30, w - 30), rnd.randint(30, h - 30)
        r, rot = rnd.randint(8, 22), rnd.randint(0, 180)
        c = rnd.choice(colors)
        out.append(f'<ellipse cx="{x}" cy="{y}" rx="{r}" ry="{r*0.55:.1f}" fill="{c}" opacity="{rnd.uniform(.25,.6):.2f}" transform="rotate({rot} {x} {y})"/>')
    return "".join(out)


# ------------------------------------------------------------------ PORTRAIT
def portrait(name, p):
    """800x1000 stylised beauty portrait. p = palette/feature dict."""
    g = name
    skin, shade, light = p["skin"], p["shade"], p["light"]
    hair, lip, shadow = p["hair"], p["lip"], p["shadow"]
    makeup = p.get("makeup", True)
    style = p.get("style", "long")
    s = []
    s.append(f'<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 800 1000" width="800" height="1000">')
    s.append(f"""<defs>
<linearGradient id="{g}bg" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="{p['bg1']}"/><stop offset=".55" stop-color="{p['bg2']}"/><stop offset="1" stop-color="{p['bg3']}"/></linearGradient>
<linearGradient id="{g}sk" x1="0" y1="0" x2="1" y2="0"><stop offset="0" stop-color="{shade}"/><stop offset=".28" stop-color="{skin}"/><stop offset=".62" stop-color="{light}"/><stop offset="1" stop-color="{skin}"/></linearGradient>
<linearGradient id="{g}nk" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="{shade}"/><stop offset="1" stop-color="{skin}"/></linearGradient>
<linearGradient id="{g}dr" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="{p['dress']}"/><stop offset="1" stop-color="{p['dress2']}"/></linearGradient>
<linearGradient id="{g}gold" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#f1dca4"/><stop offset=".5" stop-color="{GOLD}"/><stop offset="1" stop-color="#8d6a31"/></linearGradient>
<radialGradient id="{g}bl"><stop offset="0" stop-color="{p['blush']}" stop-opacity=".75"/><stop offset="1" stop-color="{p['blush']}" stop-opacity="0"/></radialGradient>
<radialGradient id="{g}hl" cx=".5" cy=".4" r=".6"><stop offset="0" stop-color="#fff" stop-opacity=".28"/><stop offset="1" stop-color="#fff" stop-opacity="0"/></radialGradient>
<radialGradient id="{g}glow" cx=".5" cy=".38" r=".55"><stop offset="0" stop-color="#fff" stop-opacity=".55"/><stop offset="1" stop-color="#fff" stop-opacity="0"/></radialGradient>
<radialGradient id="{g}vg" cx=".5" cy=".5" r=".75"><stop offset=".6" stop-color="#000" stop-opacity="0"/><stop offset="1" stop-color="#000" stop-opacity=".28"/></radialGradient>
</defs>""")
    # background
    s.append(f'<rect width="800" height="1000" fill="url(#{g}bg)"/>')
    s.append(f'<rect width="800" height="1000" fill="url(#{g}glow)"/>')
    s.append(f'<path d="M110 1000 V430 A290 290 0 0 1 690 430 V1000Z" fill="#fff" opacity=".16"/>')
    s.append(f'<path d="M78 1000 V420 A322 322 0 0 1 722 420 V1000" fill="none" stroke="{GOLD}" stroke-width="2.2" opacity=".85"/>')
    s.append(f'<path d="M62 1000 V416 A338 338 0 0 1 738 416 V1000" fill="none" stroke="{GOLD}" stroke-width="1" opacity=".5"/>')
    s.append(petals(sum(map(ord, g)) % 1000, 14, 800, 1000, p["petals"]))
    for (x, y, r) in [(120, 180, 16), (690, 250, 22), (650, 120, 11), (150, 520, 12), (700, 600, 14), (95, 300, 9)]:
        s.append(star(x, y, r, "#fff", .85))
    # ---------- veil (behind face)
    if p.get("accessory") == "veil":
        s.append(f'<path d="M400 140 C210 160 130 380 108 700 C98 820 90 910 80 1000 L720 1000 C710 910 702 820 692 700 C670 380 590 160 400 140Z" fill="#ffffff" opacity=".42" stroke="{GOLD}" stroke-opacity=".9" stroke-width="2"/>')
        s.append(f'<path d="M400 150 C240 175 168 380 150 700 C142 820 136 910 128 1000" fill="none" stroke="#fff" stroke-opacity=".5" stroke-width="2"/>')
        s.append(f'<path d="M400 150 C560 175 632 380 650 700 C658 820 664 910 672 1000" fill="none" stroke="#fff" stroke-opacity=".5" stroke-width="2"/>')
    # ---------- hair (back layer)
    if style == "long":
        s.append(f'<path d="M232 450 C196 240 330 170 400 170 C470 170 604 240 568 450 C592 610 606 770 650 900 L150 900 C194 770 208 610 232 450Z" fill="{hair}"/>')
    elif style == "afro":
        for k in range(22):
            a = k / 22 * 2 * math.pi
            cx, cy = 400 + math.cos(a) * 205, 380 + math.sin(a) * 175
            s.append(f'<circle cx="{cx:.0f}" cy="{cy:.0f}" r="{72 + (k % 3) * 8}" fill="{hair}"/>')
        s.append(f'<ellipse cx="400" cy="380" rx="215" ry="190" fill="{hair}"/>')
    elif style == "bun":
        s.append(f'<circle cx="400" cy="205" r="82" fill="{hair}"/><circle cx="400" cy="205" r="52" fill="none" stroke="#ffffff" stroke-opacity=".08" stroke-width="3"/>')
        s.append(f'<path d="M244 450 C230 300 320 235 400 235 C480 235 570 300 556 450Z" fill="{hair}"/>')
    elif style == "wavy":
        s.append(f'<path d="M228 450 C180 260 320 175 400 175 C480 175 620 260 572 450 C610 560 560 640 600 740 C620 800 570 860 620 930 L180 930 C230 860 180 800 200 740 C240 640 190 560 228 450Z" fill="{hair}"/>')
    # ---------- neck + shoulders + dress
    s.append(f'<path d="M340 620 L340 800 C364 836 438 836 460 800 L460 620Z" fill="url(#{g}nk)"/>')
    s.append(f'<path d="M70 1000 C82 862 230 812 334 794 L466 794 C570 812 718 862 730 1000Z" fill="url(#{g}sk)"/>')
    s.append(f'<path d="M70 1000 C82 890 224 846 330 830 C362 886 438 886 470 830 C576 846 718 890 730 1000Z" fill="url(#{g}dr)"/>')
    s.append(f'<path d="M330 830 C362 886 438 886 470 830" fill="none" stroke="{GOLD}" stroke-width="2.5" opacity=".9"/>')
    s.append(f'<path d="M340 690 C360 740 440 740 460 690 L460 650 L340 650Z" fill="#000" opacity=".16"/>')
    # ---------- face
    face = "M400 285 C500 285 552 370 548 470 C544 584 480 686 400 690 C320 686 256 584 252 470 C248 370 300 285 400 285Z"
    s.append(f'<path d="{face}" fill="url(#{g}sk)"/>')
    s.append(f'<path d="{face}" fill="url(#{g}hl)"/>')
    # ---------- hair front (hairline)
    if style in ("long", "wavy"):
        s.append(f'<path d="M250 480 C236 330 318 258 400 258 C482 258 564 330 550 480 C536 392 478 332 410 330 C360 340 296 380 250 480Z" fill="{hair}"/>')
    elif style == "afro":
        s.append(f'<path d="M254 440 C250 330 322 270 400 270 C478 270 550 330 546 440 C520 366 470 326 400 324 C330 326 280 366 254 440Z" fill="{hair}"/>')
    elif style == "bun":
        s.append(f'<path d="M252 450 C248 330 316 268 400 268 C484 268 552 330 548 450 C520 380 470 336 400 334 C330 336 280 380 252 450Z" fill="{hair}"/>')
    # ---------- gele / headwrap
    if p.get("accessory") == "gele":
        c1, c2 = p["wrap1"], p["wrap2"]
        s.append(f'<path d="M236 372 C196 220 320 120 420 130 C540 112 624 230 566 372 C520 318 288 318 236 372Z" fill="{c1}"/>')
        s.append(f'<path d="M262 330 C260 240 340 170 430 178 C520 168 580 240 544 330" fill="none" stroke="{c2}" stroke-width="16" stroke-linecap="round" opacity=".85"/>')
        s.append(f'<path d="M300 300 C320 230 410 200 470 214" fill="none" stroke="{c2}" stroke-width="12" stroke-linecap="round" opacity=".7"/>')
        s.append(f'<path d="M520 160 C600 90 700 130 660 210 C640 250 560 230 540 190Z" fill="{c1}"/><path d="M546 178 C600 140 650 160 640 200" fill="none" stroke="{c2}" stroke-width="10" stroke-linecap="round" opacity=".8"/>')
    # ---------- flowers
    if p.get("accessory") == "flowers":
        cols = p["flowers"]
        for k in range(11):
            t = k / 10
            cx = 262 + t * 276
            cy = 300 - math.sin(t * math.pi) * 62
            r = 17 + (k % 3) * 5
            c = cols[k % len(cols)]
            for a in range(0, 360, 60):
                px, py = cx + math.cos(math.radians(a)) * r * .8, cy + math.sin(math.radians(a)) * r * .8
                s.append(f'<ellipse cx="{px:.0f}" cy="{py:.0f}" rx="{r*.62:.0f}" ry="{r*.38:.0f}" fill="{c}" transform="rotate({a} {px:.0f} {py:.0f})"/>')
            s.append(f'<circle cx="{cx:.0f}" cy="{cy:.0f}" r="{r*.32:.0f}" fill="#f5d98a"/>')
            if k % 2 == 0:
                s.append(f'<ellipse cx="{cx-12:.0f}" cy="{cy+22:.0f}" rx="16" ry="6" fill="#6f8f6a" transform="rotate(-25 {cx-12:.0f} {cy+22:.0f})"/>')
    # ---------- brows
    brow = hair if style != "afro" else hair
    bo = 0.95 if makeup else 0.65
    s.append(f'<path d="M318 432 Q350 410 388 424" stroke="{brow}" stroke-width="{9 if makeup else 7}" stroke-linecap="round" fill="none" opacity="{bo}"/>')
    s.append(f'<path d="M{mir(318)} 432 Q{mir(350)} 410 {mir(388)} 424" stroke="{brow}" stroke-width="{9 if makeup else 7}" stroke-linecap="round" fill="none" opacity="{bo}"/>')
    # ---------- eyes (closed, serene)
    for side in (1, -1):
        X = (lambda x: x) if side == 1 else mir
        if makeup:
            s.append(f'<path d="M{X(314)} 462 Q{X(350)} 428 {X(390)} 462 Q{X(350)} 484 {X(314)} 462Z" fill="{shadow}" opacity=".92"/>')
            s.append(f'<path d="M{X(326)} 456 Q{X(352)} 440 {X(382)} 458" stroke="#fff" stroke-opacity=".35" stroke-width="4" fill="none" stroke-linecap="round"/>')
        else:
            s.append(f'<path d="M{X(316)} 462 Q{X(350)} 440 {X(388)} 462 Q{X(350) } 478 {X(316)} 462Z" fill="{shade}" opacity=".35"/>')
        wing = p.get("wing", False) and makeup
        end = (X(308), 452) if (side == 1 and wing) else (X(310), 464)
        s.append(f'<path d="M{X(388)} 462 Q{X(350)} 486 {end[0]} {end[1]}" stroke="#1a0f12" stroke-width="{5 if makeup else 3}" fill="none" stroke-linecap="round"/>')
        if wing and side == -1:
            s.append(f'<path d="M{X(388)} 462 Q{X(350)} 486 {X(308)} 452" stroke="#1a0f12" stroke-width="5" fill="none" stroke-linecap="round"/>')
        n = 6 if makeup else 3
        for k in range(n):
            t = k / (n - 1)
            x0 = X(388 - t * 74); y0 = 470 + math.sin(t * math.pi) * 14 - t * 4
            s.append(f'<path d="M{x0:.0f} {y0:.0f} l{(-1 if side==1 else 1) * (3 + t*3):.0f} {6 + (3 if makeup else 0):.0f}" stroke="#1a0f12" stroke-width="{3 if makeup else 2}" stroke-linecap="round"/>')
    # ---------- nose
    s.append(f'<path d="M392 496 C390 538 382 556 374 564 Q400 580 426 564 C418 556 410 538 408 496" fill="none" stroke="{shade}" stroke-width="3" opacity=".55" stroke-linecap="round"/>')
    s.append(f'<ellipse cx="400" cy="470" rx="14" ry="48" fill="#fff" opacity=".10"/>')
    # ---------- blush + contour
    if makeup:
        s.append(f'<ellipse cx="318" cy="548" rx="60" ry="42" fill="url(#{g}bl)"/><ellipse cx="482" cy="548" rx="60" ry="42" fill="url(#{g}bl)"/>')
        s.append(f'<path d="M268 520 Q290 580 340 624" stroke="{shade}" stroke-width="12" opacity=".10" fill="none" stroke-linecap="round"/><path d="M532 520 Q510 580 460 624" stroke="{shade}" stroke-width="12" opacity=".10" fill="none" stroke-linecap="round"/>')
        s.append(f'<ellipse cx="338" cy="520" rx="22" ry="8" fill="#fff" opacity=".22"/><ellipse cx="462" cy="520" rx="22" ry="8" fill="#fff" opacity=".22"/>')
    # ---------- lips
    lipc = lip if makeup else p["lip_bare"]
    s.append(f'<path d="M336 616 C360 598 386 598 400 608 C414 598 440 598 464 616 C442 646 420 656 400 656 C380 656 358 646 336 616Z" fill="{lipc}"/>')
    s.append(f'<path d="M336 616 C364 624 436 624 464 616" stroke="{shade}" stroke-width="2.4" fill="none" opacity=".55"/>')
    if makeup:
        s.append(f'<ellipse cx="400" cy="638" rx="24" ry="6" fill="#fff" opacity=".30"/>')
    # ---------- jewellery
    if p.get("earrings", True):
        for x in (258, mir(258)):
            s.append(f'<circle cx="{x}" cy="528" r="9" fill="url(#{g}gold)"/><path d="M{x} 537 L{x} 566" stroke="{GOLD}" stroke-width="3"/><ellipse cx="{x}" cy="580" rx="10" ry="17" fill="url(#{g}gold)"/>')
    if p.get("necklace", True):
        s.append(f'<path d="M322 816 C352 900 448 900 478 816" fill="none" stroke="url(#{g}gold)" stroke-width="4"/><circle cx="400" cy="896" r="13" fill="url(#{g}gold)"/><circle cx="400" cy="896" r="5" fill="{p["lip"]}"/>')
    s.append(f'<rect width="800" height="1000" fill="url(#{g}vg)"/>')
    s.append("</svg>")
    return "\n".join(s)


# ------------------------------------------------------------------ STILL LIFE (landscape)
def still_life(name, v):
    g = name
    W, H = 1600, 1000
    s = [f'<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 {W} {H}" width="{W}" height="{H}">']
    s.append(f"""<defs>
<linearGradient id="{g}bg" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="{v['bg1']}"/><stop offset="1" stop-color="{v['bg2']}"/></linearGradient>
<linearGradient id="{g}gold" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#f1dca4"/><stop offset=".5" stop-color="{GOLD}"/><stop offset="1" stop-color="#8d6a31"/></linearGradient>
<linearGradient id="{g}tb" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="{v['table1']}"/><stop offset="1" stop-color="{v['table2']}"/></linearGradient>
<linearGradient id="{g}lp" x1="0" y1="0" x2="1" y2="0"><stop offset="0" stop-color="{v['lip']}"/><stop offset="1" stop-color="#2a0f18" stop-opacity=".55"/></linearGradient>
<radialGradient id="{g}gl" cx=".35" cy=".3" r=".7"><stop offset="0" stop-color="#fff" stop-opacity=".6"/><stop offset="1" stop-color="#fff" stop-opacity="0"/></radialGradient>
</defs>""")
    s.append(f'<rect width="{W}" height="{H}" fill="url(#{g}bg)"/><rect width="{W}" height="{H}" fill="url(#{g}gl)"/>')
    s.append(f'<path d="M420 760 V420 A380 380 0 0 1 1180 420 V760Z" fill="#fff" opacity=".18"/><path d="M386 760 V420 A414 414 0 0 1 1214 420 V760" fill="none" stroke="{GOLD}" stroke-width="2" opacity=".8"/>')
    s.append(petals(sum(map(ord, g)) % 997, 22, W, 760, v["petals"]))
    for (x, y, r) in [(200, 200, 20), (1400, 260, 26), (1320, 120, 12), (300, 480, 13), (1480, 520, 16)]:
        s.append(star(x, y, r))
    # table
    s.append(f'<rect x="0" y="740" width="{W}" height="260" fill="url(#{g}tb)"/><rect x="0" y="740" width="{W}" height="4" fill="{GOLD}" opacity=".7"/>')
    # shadows
    s.append('<ellipse cx="800" cy="800" rx="600" ry="34" fill="#000" opacity=".14"/>')
    # compact mirror (left)
    cx, cy = 420, 640
    s.append(f'<ellipse cx="{cx}" cy="{cy+112}" rx="150" ry="18" fill="#000" opacity=".18"/>')
    s.append(f'<circle cx="{cx}" cy="{cy}" r="125" fill="url(#{g}gold)"/><circle cx="{cx}" cy="{cy}" r="104" fill="#fbf6ee"/><circle cx="{cx}" cy="{cy}" r="104" fill="url(#{g}gl)"/>')
    s.append(f'<circle cx="{cx}" cy="{cy}" r="60" fill="{v["pan"]}"/><circle cx="{cx}" cy="{cy}" r="38" fill="#fff" opacity=".18"/>')
    # open lid mirror
    s.append(f'<path d="M{cx-120} {cy-40} A125 125 0 0 1 {cx+120} {cy-40} L{cx+100} {cy-250} A110 110 0 0 0 {cx-100} {cy-250}Z" fill="url(#{g}gold)" opacity="0"/>')
    # lipstick (center)
    lx = 870
    s.append(f'<ellipse cx="{lx+10}" cy="800" rx="64" ry="12" fill="#000" opacity=".2"/>')
    s.append(f'<rect x="{lx-44}" y="560" width="88" height="240" rx="12" fill="url(#{g}gold)"/><rect x="{lx-44}" y="560" width="88" height="22" fill="#fff" opacity=".2"/>')
    s.append(f'<rect x="{lx-36}" y="480" width="72" height="90" rx="6" fill="#2b1d24"/><rect x="{lx-36}" y="480" width="72" height="14" fill="url(#{g}gold)"/>')
    s.append(f'<path d="M{lx-32} 480 L{lx-32} 400 Q{lx-32} 350 {lx} 336 L{lx+32} 372 L{lx+32} 480Z" fill="url(#{g}lp)"/><path d="M{lx-22} 470 L{lx-22} 404 Q{lx-22} 372 {lx-6} 362" fill="none" stroke="#fff" stroke-opacity=".4" stroke-width="5" stroke-linecap="round"/>')
    # second lipstick (smaller, tilted)
    s.append(f'<g transform="rotate(12 1050 780)"><rect x="1012" y="590" width="74" height="190" rx="10" fill="url(#{g}gold)"/><rect x="1020" y="520" width="58" height="76" rx="5" fill="#2b1d24"/><path d="M1024 520 L1024 460 Q1024 424 1049 414 L1074 440 L1074 520Z" fill="{v["lip2"]}"/></g>')
    # brushes (right)
    for i, (bx, ang, col) in enumerate([(1180, -10, v["brush"]), (1260, 4, "#2b1d24"), (1340, 16, v["brush"])]):
        s.append(f'<g transform="rotate({ang} {bx} 800)"><rect x="{bx-9}" y="470" width="18" height="330" rx="9" fill="url(#{g}gold)"/><rect x="{bx-10}" y="440" width="20" height="46" fill="#cfcfcf"/><path d="M{bx-24} 440 C{bx-30} 360 {bx-6} 300 {bx} 290 C{bx+6} 300 {bx+30} 360 {bx+24} 440Z" fill="{col}"/><path d="M{bx-10} 436 C{bx-14} 370 {bx-2} 320 {bx} 310" fill="none" stroke="#fff" stroke-opacity=".3" stroke-width="3"/></g>')
    # rose (left-back)
    rx_, ry_ = 165, 760
    for r_, c_ in [(70, v["rose1"]), (56, v["rose2"]), (42, v["rose1"]), (28, v["rose2"]), (14, v["rose1"])]:
        s.append(f'<circle cx="{rx_}" cy="{ry_-90}" r="{r_}" fill="{c_}" stroke="#fff" stroke-opacity=".25" stroke-width="2"/>')
    s.append(f'<path d="M{rx_} {ry_-20} C{rx_-10} {ry_+20} {rx_+10} {ry_+60} {rx_} {ry_+80}" stroke="#58785a" stroke-width="8" fill="none"/>')
    s.append(f'<ellipse cx="{rx_+34}" cy="{ry_+30}" rx="34" ry="14" fill="#6f8f6a" transform="rotate(-30 {rx_+34} {ry_+30})"/>')
    # perfume bottle (back centre-right)
    px = 640
    s.append('<g transform="translate(0,196)">')
    s.append(f'<rect x="{px-6}" y="300" width="56" height="56" rx="8" fill="url(#{g}gold)"/><rect x="{px-26}" y="352" width="96" height="14" fill="url(#{g}gold)"/><rect x="{px-60}" y="366" width="164" height="180" rx="26" fill="#fff" opacity=".55" stroke="#fff" stroke-width="2"/><rect x="{px-40}" y="460" width="124" height="70" rx="14" fill="{v["perfume"]}" opacity=".85"/>')
    s.append(f'<ellipse cx="{px-30}" cy="420" rx="9" ry="36" fill="#fff" opacity=".6"/>')
    s.append('</g>')
    s.append("</svg>")
    return "\n".join(s)


# ------------------------------------------------------------------ SHOP FRONT
def shopfront(name, v):
    g = name
    W, H = 1200, 800
    s = [f'<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 {W} {H}" width="{W}" height="{H}">']
    s.append(f"""<defs>
<linearGradient id="{g}sky" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="{v['sky1']}"/><stop offset="1" stop-color="{v['sky2']}"/></linearGradient>
<linearGradient id="{g}gold" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#f1dca4"/><stop offset=".5" stop-color="{GOLD}"/><stop offset="1" stop-color="#8d6a31"/></linearGradient>
<linearGradient id="{g}win" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#fff7e6"/><stop offset="1" stop-color="#f2d7b0"/></linearGradient>
</defs>""")
    s.append(f'<rect width="{W}" height="{H}" fill="url(#{g}sky)"/>')
    s.append(f'<circle cx="980" cy="150" r="70" fill="#fff" opacity=".55"/>')
    for (x, y, w) in [(120, 120, 180), (520, 80, 220), (820, 200, 160)]:
        s.append(f'<ellipse cx="{x}" cy="{y}" rx="{w/2}" ry="26" fill="#fff" opacity=".5"/>')
    # ground
    s.append(f'<rect y="640" width="{W}" height="160" fill="{v["ground"]}"/>')
    # building
    s.append(f'<rect x="180" y="190" width="840" height="470" fill="{v["wall"]}"/><rect x="180" y="190" width="840" height="14" fill="{GOLD}"/>')
    # sign
    s.append(f'<rect x="360" y="226" width="480" height="92" rx="46" fill="{v["sign"]}"/><rect x="368" y="234" width="464" height="76" rx="38" fill="none" stroke="{GOLD}" stroke-width="3"/>')
    s.append(f'<text x="600" y="287" text-anchor="middle" font-family="Georgia, serif" font-size="52" fill="#fff">Gen<tspan font-style="italic" fill="#f1dca4">Beauty</tspan></text>')
    # awning
    for i in range(12):
        c = v["awn1"] if i % 2 == 0 else "#fff"
        s.append(f'<path d="M{200+i*68} 330 h68 l-6 62 q-28 22 -56 0Z" fill="{c}"/>')
    s.append(f'<rect x="200" y="322" width="816" height="12" fill="{GOLD}"/>')
    # windows
    for x in (240, 780):
        s.append(f'<rect x="{x}" y="420" width="190" height="200" rx="95" fill="url(#{g}win)" stroke="{GOLD}" stroke-width="5"/><path d="M{x+95} 420 V620 M{x} 520 H{x+190}" stroke="{GOLD}" stroke-width="3" opacity=".7"/>')
        s.append(f'<ellipse cx="{x+60}" cy="590" rx="16" ry="22" fill="{v["lip"]}"/><rect x="{x+54}" y="545" width="12" height="40" fill="#2b1d24"/><circle cx="{x+120}" cy="580" r="26" fill="{v["rose"]}"/><circle cx="{x+120}" cy="580" r="12" fill="#fff" opacity=".35"/>')
    # door
    s.append(f'<path d="M490 660 V470 A110 110 0 0 1 710 470 V660Z" fill="{v["door"]}" stroke="{GOLD}" stroke-width="6"/><path d="M600 360 V660" stroke="{GOLD}" stroke-width="3"/><circle cx="574" cy="570" r="8" fill="url(#{g}gold)"/><circle cx="626" cy="570" r="8" fill="url(#{g}gold)"/>')
    # steps + plants
    s.append(f'<rect x="470" y="660" width="260" height="14" fill="#e8ddd2"/><rect x="450" y="674" width="300" height="14" fill="#d9cdc0"/>')
    for x in (150, 1010):
        s.append(f'<rect x="{x}" y="590" width="52" height="70" rx="6" fill="#b8734d"/>')
        for a in (-40, -15, 15, 40):
            s.append(f'<ellipse cx="{x+26}" cy="560" rx="14" ry="46" fill="{v["leaf"]}" transform="rotate({a} {x+26} 596)"/>')
    s.append(f'<path d="M0 760 Q300 720 600 750 T1200 740 V800 H0Z" fill="#000" opacity=".08"/>')
    s.append("</svg>")
    return "\n".join(s)


# ------------------------------------------------------------------ PALETTES
SKINS = {
    "deep": dict(skin="#8a5a3c", shade="#5f3a25", light="#a8714b"),
    "rich": dict(skin="#6e4630", shade="#4a2b1b", light="#8a5a3c"),
    "mid": dict(skin="#a8704a", shade="#7a4a2e", light="#c28b60"),
    "warm": dict(skin="#b98059", shade="#8a5a3c", light="#d29c74"),
    "ebony": dict(skin="#5b3a29", shade="#3a2216", light="#74492f"),
}

PORTRAITS = {
    "bride": dict(**SKINS["deep"], hair="#1c1214", style="long", accessory="veil", dress="#fbf6ee", dress2="#ead9c4", lip="#9b3f58", lip_bare="#9a5a47",
                  shadow="#d9b777", blush="#d9788a", bg1="#f9e7e3", bg2="#f0cfc9", bg3="#d9a9a8", petals=["#fff", "#f4c7cd", "#e7c98a"]),
    "glam": dict(**SKINS["mid"], hair="#241714", style="afro", dress="#7a2b43", dress2="#4d1627", lip="#b5566b", lip_bare="#a2634b",
                 shadow="#b47a4a", blush="#d77a74", bg1="#f3dfe3", bg2="#e0b5bf", bg3="#b9758a", petals=["#fff", "#f1c9d0", "#d9b06c"]),
    "editorial": dict(**SKINS["ebony"], hair="#150d0f", style="bun", dress="#1e3b34", dress2="#0f211d", lip="#b0182f", lip_bare="#6a3a2c",
                      shadow="#1f6e5a", blush="#9d3a3a", wing=True, bg1="#f0e4cf", bg2="#c9b27a", bg3="#7e6a3b", petals=["#fff", "#e5cf93", "#9fb8a7"]),
    "party": dict(**SKINS["warm"], hair="#2a1a16", style="wavy", dress="#c79a4a", dress2="#8d6a31", lip="#c2306b", lip_bare="#a86a54",
                  shadow="#8a5fa8", blush="#e58aa0", bg1="#efe2f1", bg2="#cdaed6", bg3="#8f6aa8", petals=["#fff", "#f0c4e0", "#e7c98a"]),
    "wrap": dict(**SKINS["rich"], hair="#150d0f", style="bun", accessory="gele", wrap1="#d9603f", wrap2="#f2b14a", dress="#f2b14a", dress2="#c97a22",
                 lip="#c1442e", lip_bare="#6a3a2c", shadow="#e08a3a", blush="#c9553b", bg1="#fbe9d2", bg2="#f3c88f", bg3="#d9904a", petals=["#fff", "#f2b14a", "#d9603f"]),
    "flowers": dict(**SKINS["deep"], hair="#1c1214", style="long", accessory="flowers", flowers=["#ffffff", "#f6c7d0", "#f2e3b8"], dress="#f4dfe0", dress2="#d9b1b8",
                    lip="#a8405a", lip_bare="#9a5a47", shadow="#d4a2a2", blush="#e08a96", bg1="#fbeeea", bg2="#f3d3cf", bg3="#e4a9ad", petals=["#fff", "#f4c7cd", "#e7c98a"]),
    "rose": dict(**SKINS["mid"], hair="#241714", style="long", dress="#e8b9c2", dress2="#c98a99", lip="#a8405a", lip_bare="#a2634b",
                 shadow="#c98a99", blush="#e08a96", bg1="#f9ece9", bg2="#efcfc9", bg3="#d9a3a6", petals=["#fff", "#f4c7cd", "#e7c98a"]),
    "gold": dict(**SKINS["rich"], hair="#150d0f", style="afro", dress="#fbf6ee", dress2="#e3d2b6", lip="#8a2f3f", lip_bare="#6a3a2c",
                 shadow="#c9a45c", blush="#b9604a", bg1="#f6ead2", bg2="#e8cf9c", bg3="#c9a45c", petals=["#fff", "#f1dca4", "#c9a45c"]),
}

STILL = {
    "blush": dict(bg1="#fbeeea", bg2="#efc9c8", table1="#f6e3dc", table2="#e8c9c0", lip="#a8405a", lip2="#d9788a", pan="#e3a3ad", brush="#d9b777", rose1="#c9566f", rose2="#e58aa0", perfume="#e8b4bd", petals=["#fff", "#f4c7cd", "#e7c98a"]),
    "gold": dict(bg1="#f6ead2", bg2="#e5c98f", table1="#f1e2c4", table2="#d9bc86", lip="#8a2f3f", lip2="#c1442e", pan="#c9a45c", brush="#9b3f58", rose1="#9b3f58", rose2="#c9566f", perfume="#d9b06c", petals=["#fff", "#f1dca4", "#c9a45c"]),
    "wine": dict(bg1="#ead8dc", bg2="#b9798a", table1="#d9b8bf", table2="#a9677a", lip="#7a2b43", lip2="#b5566b", pan="#8a4a62", brush="#e7c98a", rose1="#7a2b43", rose2="#b5566b", perfume="#c98a99", petals=["#fff", "#f1c9d0", "#e7c98a"]),
}

SHOPS = {
    "kimihurura": dict(sky1="#fbeee6", sky2="#f4d7cf", ground="#d9cdc0", wall="#f7ece3", sign="#9b3f58", awn1="#c9566f", lip="#a8405a", rose="#d9788a", door="#7a2b43", leaf="#6f8f6a"),
    "nyamirambo": dict(sky1="#e9f0ee", sky2="#cfe0dc", ground="#d6cfc2", wall="#f2e7d4", sign="#2f5d52", awn1="#c9a45c", lip="#b5566b", rose="#e8b4bd", door="#2f5d52", leaf="#5d8a68"),
    "popup": dict(sky1="#f1e8f3", sky2="#dcc7e4", ground="#d8cfd6", wall="#f6ebf0", sign="#6a3f78", awn1="#b6809f", lip="#8a5fa8", rose="#e58aa0", door="#6a3f78", leaf="#6f8f6a"),
}


def write(fname, content):
    with open(os.path.join(OUT, fname + ".svg"), "w", encoding="utf-8") as f:
        f.write(content)


if __name__ == "__main__":
    for k, p in PORTRAITS.items():
        write(f"portrait-{k}", portrait("p" + k, p))
    # before/after pair for the gallery slider (same base person, with / without make-up)
    base = dict(PORTRAITS["rose"])
    write("portrait-rose-before", portrait("prb", {**base, "makeup": False, "earrings": False, "necklace": False}))
    for k, v in STILL.items():
        write(f"still-{k}", still_life("s" + k, v))
    for k, v in SHOPS.items():
        write(f"shop-{k}", shopfront("sh" + k, v))
    print("wrote", len(os.listdir(OUT)), "svg files to", OUT)
