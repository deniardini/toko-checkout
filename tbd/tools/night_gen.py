#!/usr/bin/env python3
"""Buat stylesheet mode malam dari stylesheet tema.

Setiap deklarasi warna diterjemahkan sesuai perannya:
- latar (background, shadow): terang -> gelap hangat; warna merek yang jenuh dipertahankan
- garis (border, outline): terang -> coklat gelap halus
- tulisan (color, fill, stroke): gelap -> terang; warna merek jenuh dibuat lebih terang tapi tetap warnanya
var(--x) diganti var(--nt-x) / var(--nb-x) / var(--nl-x) sesuai peran; nilainya disediakan
oleh file ini (untuk var yang didefinisikan di CSS) dan oleh theme.php (untuk warna dari dashboard).
Pemakaian: night_gen.py input.css output.css
"""
import colorsys
import re
import sys

import tinycss2

WARM_H = 30 / 360.0


def clamp(x, a=0.0, b=1.0):
    return max(a, min(b, x))


NAMED = {'white': (255, 255, 255), 'black': (0, 0, 0), '#fff': (255, 255, 255)}


def parse(tok):
    t = tok.strip()
    tl = t.lower()
    if tl in ('white', 'black'):
        return NAMED[tl] + (None,), 'hex'
    m = re.fullmatch(r'#([0-9a-fA-F]{3,8})', t)
    if m:
        h = m.group(1)
        if len(h) in (3, 4):
            h = ''.join(c * 2 for c in h)
        if len(h) not in (6, 8):
            return None, None
        r, g, b = int(h[0:2], 16), int(h[2:4], 16), int(h[4:6], 16)
        a = int(h[6:8], 16) / 255 if len(h) == 8 else None
        return (r, g, b, a), 'hex'
    m = re.fullmatch(r'rgba?\(\s*([\d.]+)[\s,]+([\d.]+)[\s,]+([\d.]+)\s*(?:[,/]\s*([\d.]+%?))?\s*\)', t, re.I)
    if m:
        a = m.group(4)
        if a is not None:
            a = float(a[:-1]) / 100 if a.endswith('%') else float(a)
        return (float(m.group(1)), float(m.group(2)), float(m.group(3)), a), 'rgb'
    return None, None


def fmt(rgb, a):
    r, g, b = (int(round(clamp(v) * 255)) for v in rgb)
    if a is None or a >= 1:
        return '#%02x%02x%02x' % (r, g, b)
    return 'rgba(%d,%d,%d,%s)' % (r, g, b, ('%.3f' % a).rstrip('0').rstrip('.'))


def mapc(c, role):
    r, g, b, a = c
    h, l, s = colorsys.rgb_to_hls(r / 255, g / 255, b / 255)
    brand = s > 0.42 and 0.18 < l < 0.78
    if role == 'bg':
        if brand:
            # warna merek: tetap, sedikit diredam supaya tidak menyilaukan
            l2, s2 = l * 0.92, s * 0.92
        elif l >= 0.45:
            # latar terang -> gelap hangat (putih -> ~#1d1915)
            l2 = 0.095 + (1 - l) * 0.42
            if s < 0.12:
                h, s2 = WARM_H, 0.14
            else:
                s2 = min(s, 0.32)
        else:
            # latar gelap (footer, pita) -> sedikit lebih gelap, rasa tetap
            l2, s2 = l * 0.85, s
            if a is not None and a < 0.5 and l < 0.12:
                return fmt(colorsys.hls_to_rgb(h, l, s), a)  # bayangan hitam: biarkan
    elif role == 'line':
        if brand:
            l2, s2 = l * 0.8, s * 0.7
        elif l >= 0.45:
            l2 = 0.17 + (1 - l) * 0.3
            h, s2 = (WARM_H, 0.14) if s < 0.12 else (h, min(s, 0.3))
        else:
            l2, s2 = 1 - l * 0.6, s * 0.5
    else:  # teks
        if l >= 0.62:
            # teks terang (di atas latar gelap/merek) -> biarkan
            return None
        if s > 0.4 and 8 / 360 <= h <= 48 / 360 and l < 0.42 and s < 0.8:
            # coklat (merek dodol) -> krem keemasan, bukan salem
            h, l2, s2 = 40 / 360, 0.8, 0.55
        elif s > 0.4:
            # teks merek (merah, emas, coklat kemerahan) -> versi terang dengan warna sama
            l2, s2 = clamp(0.62 + (0.62 - l) * 0.25, 0.62, 0.76), min(1, s * 0.85 + 0.05)
        else:
            l2 = 0.9 - l * 0.32
            h, s2 = (WARM_H, 0.18) if s < 0.08 else (h, min(s, 0.35))
    return fmt(colorsys.hls_to_rgb(h, clamp(l2), clamp(s2)), a)


COLOR_RE = re.compile(r'#[0-9a-fA-F]{3,8}\b|rgba?\([^)]*\)|\bwhite\b|\bblack\b', re.I)
BRAND_VAR = re.compile(r'var\(\s*--(btn|btn-h|mn-gold|mn-gold2|mn-gold3|mn-red|mn-star|keycolor|button-color|button-bg)\b')
VAR_RE = re.compile(r'var\(\s*--([A-Za-z0-9_-]+)')

TEXT_P = {'color', '-webkit-text-fill-color', 'fill', 'stroke', 'caret-color', 'text-decoration-color', '-webkit-text-stroke-color'}
BG_P = {'background', 'background-color', 'background-image', 'box-shadow', 'text-shadow', '-webkit-box-shadow'}


def role_of(prop):
    p = prop.lower()
    if p in TEXT_P:
        return 'text'
    if p in BG_P:
        return 'bg'
    if p.startswith('border') or p.startswith('outline') or p.startswith('column-rule'):
        return 'line'
    return None


PREFIX = {'text': 'nt', 'bg': 'nb', 'line': 'nl'}


def map_value(val, role):
    changed = [False]

    def col(m):
        tok = m.group(0)
        c, _ = parse(tok)
        if not c:
            return tok
        out = mapc(c, role)
        if out is None:
            return tok
        changed[0] = True
        return out

    v = COLOR_RE.sub(col, val)

    def var(m):
        changed[0] = True
        return 'var(--' + PREFIX[role] + '-' + m.group(1)

    v = VAR_RE.sub(var, v)
    return v if changed[0] else None


def night_selector(sel):
    out = []
    for part in sel.split(','):
        p = part.strip()
        if not p:
            continue
        if p in (':root', 'html'):
            out.append('html.tb-night')
        elif p.startswith('html') and not p.startswith('html.tb-night'):
            out.append('html.tb-night' + p[4:])
        elif p.startswith(':root'):
            out.append('html.tb-night' + p[5:])
        else:
            out.append('html.tb-night ' + p)
    return ','.join(out)


def split_sel(prelude):
    # pisah koma di level atas saja (abaikan koma di :is()/:not())
    s, depth, cur, parts = tinycss2.serialize(prelude), 0, '', []
    for ch in s:
        if ch == '(':
            depth += 1
        elif ch == ')':
            depth -= 1
        if ch == ',' and depth == 0:
            parts.append(cur)
            cur = ''
        else:
            cur += ch
    parts.append(cur)
    return ','.join(p.strip() for p in parts)


def do_rules(rules, out):
    for r in rules:
        if r.type == 'qualified-rule':
            decls = tinycss2.parse_declaration_list(r.content, skip_whitespace=True, skip_comments=True)
            res = []
            onbrand = False
            for d in decls:
                if d.type == 'declaration' and d.name.lower() in ('background', 'background-color'):
                    v = tinycss2.serialize(d.value)
                    if 'gradient' in v.lower() or 'url(' in v.lower():
                        continue
                    if BRAND_VAR.search(v):
                        onbrand = True
                    for m in COLOR_RE.finditer(v):
                        c, _ = parse(m.group(0))
                        if c and (c[3] is None or c[3] > 0.6):
                            hh, ll, ss = colorsys.rgb_to_hls(c[0] / 255, c[1] / 255, c[2] / 255)
                            if ss > 0.42 and 0.18 < ll < 0.78:
                                onbrand = True
            for d in decls:
                if d.type != 'declaration':
                    continue
                val = tinycss2.serialize(d.value).strip()
                imp = ' !important' if d.important else ''
                if d.name.startswith('--'):
                    # definisi variabel: siapkan versi per peran
                    name = d.name[2:]
                    for role, pre in PREFIX.items():
                        mv = map_value(val, role)
                        res.append('--%s-%s:%s%s' % (pre, name, mv if mv is not None else val, imp))
                    continue
                role = role_of(d.name)
                if not role or (role == 'text' and onbrand):
                    continue
                mv = map_value(val, role)
                if mv is not None:
                    res.append('%s:%s%s' % (d.name, mv, imp))
            if res:
                sel = split_sel(r.prelude)
                if '@' in sel or not sel:
                    continue
                out.append(night_selector(sel) + '{' + ';'.join(res) + '}')
        elif r.type == 'at-rule' and r.lower_at_keyword in ('media', 'supports') and r.content is not None:
            inner = []
            do_rules(tinycss2.parse_rule_list(r.content, skip_whitespace=True, skip_comments=True), inner)
            if inner:
                out.append('@' + r.at_keyword + ' ' + tinycss2.serialize(r.prelude).strip() + '{' + ''.join(inner) + '}')


def main(src, dst):
    css = open(src, encoding='utf-8').read()
    rules = tinycss2.parse_stylesheet(css, skip_whitespace=True, skip_comments=True)
    out = ['/* Mode malam - dibuat otomatis dari ' + src.split('/')[-1] + ' oleh tools/night_gen.py. Jangan diedit manual. */']
    do_rules(rules, out)
    open(dst, 'w', encoding='utf-8').write('\n'.join(out) + '\n')
    print(dst, len(out) - 1, 'aturan')


if __name__ == '__main__':
    main(sys.argv[1], sys.argv[2])
