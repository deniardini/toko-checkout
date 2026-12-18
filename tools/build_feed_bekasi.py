"""Bangun feed Google Merchant dari produk Blogger oleholehbekasi.com / BangDeni (dijalankan GitHub Actions tiap hari)."""
import json, re, html, urllib.request
SITE = "https://www.oleholehbekasi.com"
OUT = "feeds/oleholehbekasi-google.xml"
JUDUL = {
 "bangdeni-dodol-bekasi-gula-aren-250g": "Dodol Bekasi Gula Aren 250g - Oleh-oleh Khas Bekasi",
 "bangdeni-dodol-bekasi-satu-lonjor": "Dodol Bekasi Satu Lonjor - Dodol Betawi Oleh-oleh Khas Bekasi",
 "bangdeni-bir-pletok-bubuk-khas-bekasi": "Bir Pletok Bubuk Khas Bekasi - Minuman Rempah Betawi",
 "bangdeni-bir-pletok-botol-khas-bekasi": "Bir Pletok Botol 250 ml Khas Bekasi - Minuman Rempah Tanpa Alkohol",
 "bangdeni-paket-andalan-premium": "Paket Oleh-oleh Bekasi - Andalan Premium (Kardus Isi 7 Jajanan Khas Betawi)",
 "bangdeni-paket-jawara-premium": "Paket Oleh-oleh Bekasi - Jawara Premium (Box Premium Jajanan Khas Betawi)",
 "bangdeni-paket-tas-goni-sultan": "Paket Oleh-oleh Bekasi - Goni Sultan (Hampers Tas Goni Isi 9 Jajanan Betawi)",
 "bangdeni-paket-blacu-jagoan": "Paket Oleh-oleh Bekasi - Blacu Jagoan (Hampers Tas Blacu Jajanan Betawi)",
 "bangdeni-paket-kenalan-premium": "Paket Oleh-oleh Bekasi - Kenalan Premium (Box Isi 4 Jajanan Khas Betawi)",
}


def jenis(labels):
    s = "|".join(labels)
    if re.search("Paket", s, re.I): return "paket", "422", "Paket Oleh-oleh Bekasi"
    if re.search("Minuman", s, re.I): return "minum", "413", "Minuman Khas Betawi"
    if re.search("Souvenir", s, re.I): return "souvenir", "", "Souvenir Khas Bekasi"
    if re.search("Dodol", s, re.I): return "dodol", "422", "Dodol Bekasi"
    if re.search("Jajanan", s, re.I): return "jajanan", "422", "Jajanan Khas Betawi"
    return "kue", "422", "Kue Tradisional Betawi"


def judul_auto(nama, k):
    nama = re.sub(r"^BangDeni\s*-\s*", "", nama, flags=re.I).strip()
    if k == "paket": return "Paket Oleh-oleh Bekasi - " + re.sub(r"^Paket\s+", "", nama, flags=re.I)
    if k == "minum": return nama + " - Minuman Rempah Oleh-oleh Bekasi"
    if k == "souvenir": return nama + " - Souvenir Oleh-oleh Bekasi"
    if k == "dodol": return nama + " - Oleh-oleh Khas Bekasi"
    if k == "jajanan": return nama + " - Jajanan Oleh-oleh Bekasi"
    return nama + " - Kue Tradisional Oleh-oleh Bekasi"


def teks(h):
    h = re.sub(r"<(script|style)[\s\S]*?</\1>", " ", h, flags=re.I)
    h = re.sub(r"<br\s*/?>|</(p|div|li|h\d)>", " ", h, flags=re.I)
    return re.sub(r"\s+", " ", html.unescape(re.sub(r"<[^>]+>", " ", h))).strip()


def potong(s, n):
    if len(s) <= n: return s
    t = s[:n]; i = t.rfind(". ")
    return t[:i + 1] if i > 80 else re.sub(r"\s+\S*$", "", t) + "..."


def e(s):
    return html.escape(str(s), quote=False)


req = urllib.request.Request(SITE + "/feeds/posts/default?alt=json&max-results=150",
                             headers={"User-Agent": "Mozilla/5.0 feed-bot"})
data = json.load(urllib.request.urlopen(req, timeout=60))
items = []
for en in data["feed"].get("entry", []):
    labels = [c["term"] for c in en.get("category", [])]
    if "Blog" in labels:
        continue
    h = en.get("content", {}).get("$t", "")
    t = teks(h)
    m = re.search(r"Harga\s*/\s*Rp\s*([\d.]+)", t, re.I)
    if not m:
        continue
    harga = m.group(1).replace(".", "")
    link = next((l["href"] for l in en["link"] if l["rel"] == "alternate"), None)
    mi = re.search(r'<img[^>]+src="([^"]+)"', h, re.I)
    if not link or not mi:
        continue
    slug = link.rsplit("/", 1)[1].replace(".html", "").lower()
    img = mi.group(1)
    if "susercontent.com/file/" in img:
        img = re.sub(r"@resize_[^/]*$", "", img) + "@resize_w800_nl"
    elif "googleusercontent.com/d/" in img:
        img = re.sub(r"=[^/]*$", "", img) + "=w800"
    else:
        img = re.sub(r"/s\d+(-[a-z0-9-]+)?/", "/s800/", img)
    habis = re.search(r"Stok\s*/\s*Habis", t, re.I)
    k, cat, ptype = jenis(labels)
    judul = JUDUL.get(slug) or judul_auto(en["title"]["$t"], k)
    parts = re.split(r"Deskripsi Produk\s*:?", t, maxsplit=1, flags=re.I)
    desk = potong((parts[1] if len(parts) > 1 else t).strip(), 400) + \
        " BangDeni - Oleh-oleh Khas Bekasi. Antar se-Bekasi atau kirim ke luar kota."
    iid = "BD-" + re.sub(r"^bangdeni-", "", slug)[:45]
    x = (f"<item><g:id>{e(iid)}</g:id><g:title>{e(judul[:150])}</g:title><g:description>{e(desk)}</g:description>"
         f"<g:link>{e(link.replace('http:', 'https:', 1))}</g:link>"
         f"<g:image_link>{e(img.replace('http:', 'https:', 1))}</g:image_link>"
         f"<g:availability>{'out_of_stock' if habis else 'in_stock'}</g:availability><g:price>{harga} IDR</g:price>"
         "<g:brand>BangDeni</g:brand><g:condition>new</g:condition><g:identifier_exists>no</g:identifier_exists>"
         f"<g:product_type>{e(ptype)}</g:product_type>"
         + (f"<g:google_product_category>{cat}</g:google_product_category>" if cat else "") + "</item>")
    items.append(x)

if len(items) < 5:
    raise SystemExit("Terlalu sedikit produk (%d), feed tidak ditimpa" % len(items))
xml = ('<?xml version="1.0" encoding="UTF-8"?>\n<rss version="2.0" xmlns:g="http://base.google.com/ns/1.0"><channel>'
       f"<title>BangDeni - Oleh-oleh Khas Bekasi</title><link>{SITE}</link><description>Produk BangDeni</description>\n"
       + "\n".join(items) + "\n</channel></rss>\n")
open(OUT, "w", encoding="utf-8").write(xml)
print(len(items), "produk")
