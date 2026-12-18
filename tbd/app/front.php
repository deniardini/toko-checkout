<?php
/* TokoBangDen — tampilan toko untuk pembeli. */
require_once __DIR__ . '/core.php';

function tb_handle() {
  $path = rawurldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/');
  if ($path !== '/' && substr($path, -1) === '/') { header('Location: ' . rtrim($path, '/'), true, 301); return; }
  if (strpos($path, '/kelola') === 0) { require_once __DIR__ . '/admin.php'; admin_route(substr($path, 7)); return; }
  if ($path === '/api/order') { api_order('order'); return; }
  if ($path === '/api/inquiry') { api_order('inquiry'); return; }
  if (!setting('seeded')) { require_once __DIR__ . '/seed.php'; tb_seed(); header('Location: ' . $_SERVER['REQUEST_URI']); return; }
  $admin = is_admin();
  if (setting('site_mode') !== 'public' && !$admin) { header('X-Robots-Tag: noindex, nofollow'); if ($path === '/robots.txt') { header('Content-Type: text/plain'); echo "User-agent: *\nDisallow: /\n"; return; } coming_soon(); return; }
  if (setting('site_mode') !== 'public') header('X-Robots-Tag: noindex, nofollow');
  if ($path === '/robots.txt') { header('Content-Type: text/plain; charset=UTF-8'); echo "User-agent: *\nDisallow: /kelola\nDisallow: /api/\nAllow: /\nSitemap: " . canon_url('/sitemap.xml') . "\n"; return; }
  if ($path === '/sitemap.xml') { sitemap(); return; }
  if ($path === '/') { page_home(); return; }
  if ($path === '/produk') { page_catalog(null); return; }
  if (preg_match('~^/kategori/([a-z0-9-]+)$~', $path, $m)) { $c = category_by('slug', $m[1]); if ($c) { page_catalog($c); return; } }
  if (preg_match('~^/produk/([a-z0-9-]+)$~', $path, $m)) { $p = product_by_slug($m[1]); if ($p && ($p['status'] === 'published' || $admin)) { page_product($p); return; } }
  if (preg_match('~^/halaman/([a-z0-9-]+)$~', $path, $m)) { $pg = page_by_slug($m[1]); if ($pg && ($pg['status'] === 'published' || $admin)) { page_static($pg); return; } }
  if ($path === '/artikel') { page_articles(); return; }
  if (preg_match('~^/artikel/([a-z0-9-]+)$~', $path, $m)) { $pg = page_by_slug($m[1], 'article'); if ($pg && ($pg['status'] === 'published' || $admin)) { page_static($pg); return; } }
  // Alamat lama (web sebelumnya) dialihkan permanen ke halaman baru yang cocok.
  $r = db()->prepare('SELECT new_path FROM tb_redirects WHERE old_path=?'); $r->execute(array($path)); $to = $r->fetchColumn();
  if ($to) { header('Location: ' . $to, true, 301); return; }
  if (preg_match('~^/search/label/~', $path) || $path === '/search') { header('Location: /produk', true, 301); return; }
  if (preg_match('~^/\d{4}/\d{2}/~', $path) || preg_match('~^/p/~', $path)) { header('Location: /', true, 301); return; }
  page_404();
}

/* ---------------- Kerangka halaman ---------------- */
function head_html($o) {
  $name = setting('store_name'); $title = isset($o['title']) && $o['title'] !== '' ? $o['title'] : (setting('seo_title') ?: $name);
  $desc = isset($o['desc']) && $o['desc'] !== '' ? $o['desc'] : setting('seo_desc'); $canon = isset($o['canon']) ? canon_url($o['canon']) : '';
  $img = isset($o['image']) && $o['image'] ? $o['image'] : (setting('hero_image') ?: setting('logo')); if ($img && $img[0] === '/') $img = canon_url($img);
  $fh = setting('font_head'); $fb = setting('font_body');
  $fonts = 'https://fonts.googleapis.com/css2?family=' . str_replace(' ', '+', $fh) . ':wght@500;600;700&family=' . str_replace(' ', '+', $fb) . ':wght@400;500;600;700&display=swap';
  ob_start(); ?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title><?= h($title) ?></title>
<?php if ($desc): ?><meta name="description" content="<?= h($desc) ?>"><?php endif; ?>
<?php if ($canon): ?><link rel="canonical" href="<?= h($canon) ?>"><?php endif; ?>
<?php if (setting('site_mode') !== 'public'): ?><meta name="robots" content="noindex,nofollow"><?php endif; ?>
<meta property="og:site_name" content="<?= h($name) ?>"><meta property="og:title" content="<?= h($title) ?>"><?php if ($desc): ?><meta property="og:description" content="<?= h($desc) ?>"><?php endif; ?>
<meta property="og:type" content="<?= h(isset($o['og_type']) ? $o['og_type'] : 'website') ?>"><?php if ($canon): ?><meta property="og:url" content="<?= h($canon) ?>"><?php endif; ?><?php if ($img): ?><meta property="og:image" content="<?= h($img) ?>"><?php endif; ?>
<meta name="twitter:card" content="summary_large_image"><meta name="theme-color" content="<?= h(setting('color_primary')) ?>">
<?php if (setting('favicon')): ?><link rel="icon" href="<?= h(setting('favicon')) ?>"><?php endif; ?>
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin><link rel="stylesheet" href="<?= h($fonts) ?>">
<link rel="stylesheet" href="/assets/site.css?v=<?= h(asset_ver('site.css')) ?>">
<style>:root{--c-primary:<?= h(setting('color_primary')) ?>;--c-accent:<?= h(setting('color_accent')) ?>;--c-bg:<?= h(setting('color_bg')) ?>;--c-soft:<?= h(setting('color_soft')) ?>;--f-head:'<?= h($fh) ?>',Georgia,serif;--f-body:'<?= h($fb) ?>',system-ui,sans-serif}</style>
<?php foreach (isset($o['ld']) ? $o['ld'] : array() as $ld): ?><script type="application/ld+json"><?= json_encode($ld, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) ?></script>
<?php endforeach; ?>
<?php if (setting('ga_id') && setting('site_mode') === 'public'): ?><script async src="https://www.googletagmanager.com/gtag/js?id=<?= h(setting('ga_id')) ?>"></script><script>window.dataLayer=window.dataLayer||[];function gtag(){dataLayer.push(arguments)}gtag('js',new Date());gtag('config','<?= h(setting('ga_id')) ?>');</script><?php endif; ?>
</head>
<body class="<?= h(isset($o['body']) ? $o['body'] : '') ?>">
<?php if (setting('site_mode') !== 'public'): ?><div class="tb-staging">Pratinjau admin — belum tayang untuk umum · <a href="/kelola">Dashboard</a></div><?php endif; ?>
<header class="hd"><div class="wrap hd-in">
  <a class="brand" href="/"><?php if (setting('logo')): ?><img src="<?= h(setting('logo')) ?>" alt="<?= h($name) ?>" height="52"><?php else: ?><span><?= h($name) ?></span><?php endif; ?></a>
  <nav class="nav" id="nav">
    <a href="/produk">Semua Produk</a>
    <?php foreach (categories() as $c) if (!empty($c['in_menu'])): ?><a href="/kategori/<?= h($c['slug']) ?>"><?= h($c['name']) ?></a><?php endif; ?>
    <?php foreach (menu_pages() as $mp): ?><a href="/halaman/<?= h($mp['slug']) ?>"><?= h($mp['title']) ?></a><?php endforeach; ?>
    <?php if (articles(1)): ?><a href="/artikel">Artikel</a><?php endif; ?>
  </nav>
  <div class="hd-act">
    <button class="cart-btn" id="cart-icon" onclick="showCart()" aria-label="Keranjang"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M3 4h2l2.4 11h10.2L20 7H6.2"/><circle cx="9" cy="19" r="1.4"/><circle cx="17" cy="19" r="1.4"/></svg><span id="cart-count">0</span></button>
    <button class="menu-btn" onclick="document.body.classList.toggle('nav-open')" aria-label="Menu"><span></span><span></span><span></span></button>
  </div>
</div></header>
<main>
<?php return ob_get_clean();
}
function foot_html() {
  $outlets = setting_json('outlets'); $social = setting_json('social'); $wa = preg_replace('/\D/', '', setting('wa'));
  ob_start(); ?>
</main>
<footer class="ft"><div class="wrap ft-grid">
  <div><?php if (setting('logo')): ?><img src="<?= h(setting('logo')) ?>" alt="<?= h(setting('store_name')) ?>" height="56" class="ft-logo"><?php endif; ?><p><?= nl2br(h(setting('footer_text'))) ?></p>
    <div class="soc"><?php foreach ($social as $k => $u) if ($u): ?><a href="<?= h($u) ?>" target="_blank" rel="noopener"><?= h(ucfirst($k)) ?></a><?php endif; ?></div></div>
  <div><h4>Kunjungi Kami</h4><?php foreach ($outlets as $o): ?><p><b><?= h($o['name']) ?></b><br><?= h($o['address']) ?><?php if (!empty($o['maps'])): ?><br><a href="<?= h($o['maps']) ?>" target="_blank" rel="noopener">Petunjuk arah →</a><?php endif; ?></p><?php endforeach; ?>
    <p>Buka setiap hari <?= h(setting('hours_open')) ?>–<?= h(setting('hours_close')) ?> WIB<?= setting('hours_note') ? '<br>' . h(setting('hours_note')) : '' ?></p></div>
  <div><h4>Belanja</h4><a href="/produk">Semua Produk</a><?php foreach (categories() as $c): ?><a href="/kategori/<?= h($c['slug']) ?>"><?= h($c['name']) ?></a><?php endforeach; ?></div>
  <div><h4>Informasi</h4><?php foreach (db()->query("SELECT slug, title FROM tb_pages WHERE kind='page' AND status='published' ORDER BY sort, id")->fetchAll() as $pg): ?><a href="/halaman/<?= h($pg['slug']) ?>"><?= h($pg['title']) ?></a><?php endforeach; ?>
    <?php if ($wa): ?><a href="https://wa.me/<?= h($wa) ?>" target="_blank" rel="noopener">WhatsApp <?= h(fmt_wa($wa)) ?></a><?php endif; ?></div>
</div><div class="wrap ft-copy">© <?= date('Y') ?> <?= h(setting('company') ?: setting('store_name')) ?></div></footer>
<?php if ($wa): ?><a class="wa-float" href="https://wa.me/<?= h($wa) ?>?text=<?= rawurlencode('Halo ' . setting('store_name') . ', saya mau tanya produk.') ?>" target="_blank" rel="noopener" aria-label="Chat WhatsApp"><svg width="26" height="26" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2a10 10 0 0 0-8.6 15.1L2 22l5-1.3A10 10 0 1 0 12 2zm0 18.2a8.2 8.2 0 0 1-4.2-1.2l-.3-.2-3 .8.8-2.9-.2-.3A8.2 8.2 0 1 1 12 20.2zm4.5-6.1c-.2-.1-1.5-.7-1.7-.8s-.4-.1-.6.1-.7.8-.8 1-.3.2-.5.1a6.7 6.7 0 0 1-3.3-2.9c-.2-.4.2-.4.7-1.3.1-.2 0-.3 0-.4l-.8-1.8c-.2-.5-.4-.4-.6-.4h-.5a1 1 0 0 0-.7.3 3 3 0 0 0-.9 2.2 5.2 5.2 0 0 0 1.1 2.8 11.9 11.9 0 0 0 4.6 4c1.7.7 2.4.8 3.2.7a2.8 2.8 0 0 0 1.8-1.3 2.3 2.3 0 0 0 .2-1.3c-.1-.1-.3-.2-.5-.3z"/></svg></a><?php endif; ?>
<div class="cart-modal" id="cart-modal"><div class="cart-content"><button class="close-cart" onclick="hideCart()" aria-label="Tutup">&times;</button><h3>Rincian Pesanan</h3><div id="cart-items"></div></div></div>
<script>window.TOKO_CONFIG=<?= json_encode(toko_config(), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) ?>;</script>
<script src="/assets/toko-checkout.js?v=<?= h(asset_ver('toko-checkout.js')) ?>"></script>
<script src="/assets/site.js?v=<?= h(asset_ver('site.js')) ?>"></script>
</body></html>
<?php return ob_get_clean();
}
function asset_ver($f) { $p = rtrim(cfg('docroot'), '/') . '/assets/' . $f; return is_file($p) ? (string)filemtime($p) : '1'; }
function fmt_wa($wa) { $l = preg_replace('/^62/', '0', $wa); return trim(preg_replace('/^(\d{4})(\d{4})(\d+)$/', '$1-$2-$3', $l)); }
function toko_config() {
  $o = setting_json('outlets'); $first = $o ? $o[0] : null; $extra = array_slice($o, 1);
  $types = array();
  $c = array('storeName' => setting('store_name'), 'waNumber' => preg_replace('/\D/', '', setting('wa')), 'submitLabel' => 'Pesan Sekarang', 'titlePrefix' => '',
    'flatKm' => (float)setting('ship_flat_km'), 'flatRate' => (int)setting('ship_flat_rate'), 'perKmRate' => (int)setting('ship_per_km'), 'maxDeliveryKm' => (float)setting('ship_max_km'),
    'hours' => array('open' => setting('hours_open'), 'close' => setting('hours_close')), 'giftOption' => setting('gift_option') === '1', 'refInMessage' => false,
    'colors' => array('primary' => setting('color_primary'), 'accent' => setting('color_accent'), 'dark' => setting('color_primary'), 'soft' => setting('color_soft')),
    'googleForm' => array('formUrl' => '/api/order', 'fields' => array('invoice' => 'invoice', 'jenis' => 'jenis', 'nama' => 'nama', 'wa' => 'wa', 'alamat' => 'alamat', 'pembayaran' => 'pembayaran', 'detail' => 'detail', 'subtotal' => 'subtotal', 'diskon' => 'diskon', 'ongkir' => 'ongkir', 'total' => 'total', 'lokasi' => 'lokasi', 'tanggal' => 'tanggal', 'jam' => 'jam', 'referral' => 'referral')),
    'delivery' => setting('type_delivery') === '1' ? array('label' => 'Antar Express', 'desc' => 'Diantar kurir ke alamat Anda') : false,
    'takeaway' => setting('type_takeaway') === '1' && $o ? array('label' => 'Ambil di Toko', 'desc' => 'Pesanan kami siapkan, tinggal diambil') : false,
    'ekspedisi' => setting('type_ekspedisi') === '1' ? array('label' => 'Kirim Luar Kota', 'desc' => 'Dikirim melalui jasa ekspedisi') : false,
    'payments' => array());
  if ($first) { $c['outlet'] = array('lat' => (float)$first['lat'], 'lng' => (float)$first['lng']); $c['outletName'] = $first['name']; $c['outletAddress'] = $first['address']; }
  if ($extra) $c['extraOutlets'] = array_map(function ($x) { return array('name' => $x['name'], 'address' => $x['address'], 'lat' => (float)$x['lat'], 'lng' => (float)$x['lng']); }, $extra);
  if (setting('pay_transfer') === '1') $c['payments']['transfer'] = array('title' => 'TRANSFER');
  if (setting('pay_qris') === '1') $c['payments']['qris'] = array('title' => 'QRIS');
  if (setting('pay_onsite') === '1') $c['payments']['kasir'] = array('title' => 'BAYAR DI TOKO', 'onSite' => true, 'types' => array('takeaway'));
  if ((int)setting('ship_disc_min') > 0 && (int)setting('ship_disc_value') > 0) $c['shippingDiscount'] = array('minOrder' => (int)setting('ship_disc_min'), 'discount' => (int)setting('ship_disc_value'), 'types' => array('delivery'));
  if (setting('maps_key')) $c['googleMapsKey'] = setting('maps_key');
  return $c;
}

/* ---------------- Komponen ---------------- */
function variation_body($p) {
  $b = '<p>Harga/Rp' . (int)$p['price_min'] . '</p><p>MinQty/' . max(1, (int)$p['min_qty']) . '</p>' . ($p['habis'] ? '<p>Stok/Habis</p>' : '');
  if (count($p['variants']) > 1) {
    $b .= '<p>Pilih Ukuran</p><ul class="variations2">';
    foreach ($p['variants'] as $v) $b .= '<li>' . h($v['name']) . ' (Rp' . (int)$v['price'] . ')' . (!empty($v['habis']) ? ' habis' : '') . '</li>';
    $b .= '</ul>';
  }
  return '<span id="price-p' . (int)$p['id'] . '" hidden></span><div id="variation-p' . (int)$p['id'] . '" data-body="' . h($b) . '" hidden></div>';
}
function price_label($p) {
  if (!$p['price_min']) return '';
  return ($p['price_max'] > $p['price_min'] ? '<small>mulai</small> ' : '') . rp($p['price_min']);
}
function card($p) {
  $cat = category_by('id', $p['category_id']); $url = '/produk/' . $p['slug'];
  ob_start(); ?>
<article class="card<?= $p['habis'] ? ' is-habis' : '' ?>">
  <a class="card-img" href="<?= h($url) ?>"><?php if ($p['photo']): ?><img src="<?= h($p['photo']) ?>" alt="<?= h($p['name']) ?>" loading="lazy" width="600" height="600"><?php else: echo ph_empty(); endif; ?><?php if ($p['badge']): ?><span class="badge"><?= h($p['badge']) ?></span><?php endif; ?></a>
  <div class="card-body">
    <?php if ($cat): ?><div class="card-cat"><?= h($cat['name']) ?></div><?php endif; ?>
    <h3><a href="<?= h($url) ?>"><?= h($p['name']) ?></a></h3>
    <?php if (count($p['variants']) > 1): ?><div class="card-var"><?= count($p['variants']) ?> pilihan ukuran</div><?php endif; ?>
    <div class="card-foot"><div class="price"><?= price_label($p) ?></div>
    <?php if ($p['mode'] === 'form'): ?><a class="btn-s" href="<?= h($url) ?>">Pesan</a>
    <?php elseif ($p['habis']): ?><span class="btn-s off">Habis</span>
    <?php else: ?><button class="btn-s" onclick="addToCartWithVariation(<?= h(jenc($p['name'])) ?>,'price-p<?= (int)$p['id'] ?>')">+ Keranjang</button><?php endif; ?></div>
  </div><?= $p['mode'] === 'cart' ? variation_body($p) : '' ?>
</article>
<?php return ob_get_clean();
}
function ph_empty($cls = '') { return '<span class="ph-empty ' . $cls . '">' . (setting('logo') ? '<img src="' . h(setting('logo')) . '" alt="">' : '') . '</span>'; }
function trust_ribbon($items) {
  if (!$items) return '';
  $o = '<div class="ribbon">'; foreach ($items as $t) $o .= '<div class="rb-it"><b>' . h($t['title']) . '</b><span>' . h(isset($t['sub']) ? $t['sub'] : '') . '</span></div>'; return $o . '</div>';
}
function store_ld() {
  $o = setting_json('outlets'); $first = $o ? $o[0] : null; $soc = array_values(array_filter(setting_json('social')));
  $ld = array('@context' => 'https://schema.org', '@type' => 'Store', 'name' => setting('store_name'), 'url' => canon_url('/'), 'description' => setting('seo_desc'), 'priceRange' => 'Rp' . number_format(min_price_all(), 0, ',', '.') . '–Rp' . number_format(max_price_all(), 0, ',', '.'));
  if (setting('logo')) $ld['logo'] = canon_url(setting('logo'));
  if (setting('hero_image')) $ld['image'] = canon_url(setting('hero_image'));
  if (setting('wa')) $ld['telephone'] = '+' . preg_replace('/\D/', '', setting('wa'));
  if ($first) { $ld['address'] = array('@type' => 'PostalAddress', 'streetAddress' => $first['address'], 'addressLocality' => setting('city'), 'addressCountry' => 'ID'); if ($first['lat']) $ld['geo'] = array('@type' => 'GeoCoordinates', 'latitude' => (float)$first['lat'], 'longitude' => (float)$first['lng']); }
  $ld['openingHoursSpecification'] = array('@type' => 'OpeningHoursSpecification', 'dayOfWeek' => array('Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'), 'opens' => setting('hours_open'), 'closes' => setting('hours_close'));
  if ($soc) $ld['sameAs'] = $soc;
  return $ld;
}
function min_price_all() { $m = 0; foreach (products() as $p) if ($p['price_min'] && (!$m || $p['price_min'] < $m)) $m = $p['price_min']; return $m; }
function max_price_all() { $m = 0; foreach (products() as $p) if ($p['price_max'] > $m) $m = $p['price_max']; return $m; }
function crumbs($items) {
  $ld = array('@context' => 'https://schema.org', '@type' => 'BreadcrumbList', 'itemListElement' => array()); $html = '<nav class="crumb wrap">'; $i = 1;
  foreach ($items as $it) { $ld['itemListElement'][] = array('@type' => 'ListItem', 'position' => $i++, 'name' => $it[0], 'item' => canon_url($it[1])); $html .= ($i > 2 ? ' <span>/</span> ' : '') . ($i <= count($items) ? '<a href="' . h($it[1]) . '">' . h($it[0]) . '</a>' : '<b>' . h($it[0]) . '</b>'); }
  return array($html . '</nav>', $ld);
}

/* ---------------- Halaman ---------------- */
function page_home() {
  $feat = products("status='published' AND featured=1"); if (!$feat) $feat = array_slice(products(), 0, 8);
  $faq = setting_json('faq'); $ld = array(store_ld(), array('@context' => 'https://schema.org', '@type' => 'WebSite', 'name' => setting('store_name'), 'url' => canon_url('/')));
  if ($faq) $ld[] = array('@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => array_map(function ($f) { return array('@type' => 'Question', 'name' => $f['q'], 'acceptedAnswer' => array('@type' => 'Answer', 'text' => $f['a'])); }, $faq));
  echo head_html(array('canon' => '/', 'ld' => $ld, 'body' => 'home'));
  $hero = setting('hero_image'); ?>
<section class="hero<?= $hero ? '' : ' no-img' ?>"><div class="wrap hero-in">
  <div class="hero-txt"><div class="eyebrow"><?= h(setting('tagline')) ?></div><h1><?= h(setting('hero_title') ?: setting('store_name')) ?></h1><p><?= h(setting('hero_sub')) ?></p>
    <div class="hero-cta"><a class="btn" href="/produk"><?= h(setting('hero_cta') ?: 'Lihat Produk') ?></a><?php if (setting('wa')): ?><a class="btn ghost" href="https://wa.me/<?= h(preg_replace('/\D/', '', setting('wa'))) ?>" target="_blank" rel="noopener">Tanya via WhatsApp</a><?php endif; ?></div></div>
  <?php if ($hero): ?><div class="hero-img"><img src="<?= h($hero) ?>" alt="<?= h(setting('hero_title') ?: setting('store_name')) ?>" fetchpriority="high"></div><?php endif; ?>
</div></section>
<div class="wrap"><?= trust_ribbon(setting_json('trust')) ?></div>
<section class="sec"><div class="wrap"><div class="sec-h"><span class="eyebrow">Pilih Sesuai Kebutuhan</span><h2>Kategori</h2></div><div class="cats">
<?php foreach (categories() as $c): $first = products("status='published' AND category_id=?", array($c['id'])); $img = $c['image'] ?: ($first ? $first[0]['photo'] : ''); ?>
  <a class="cat" href="/kategori/<?= h($c['slug']) ?>"><?php if ($img): ?><img src="<?= h($img) ?>" alt="<?= h($c['name']) ?>" loading="lazy"><?php else: echo ph_empty('cat-ph'); endif; ?><div><b><?= h($c['name']) ?></b><span><?= h(mb_strimwidth(strip_tags($c['intro']), 0, 70, '…')) ?></span></div></a>
<?php endforeach; ?></div></div></section>
<section class="sec soft"><div class="wrap"><div class="sec-h"><span class="eyebrow">Favorit Pelanggan</span><h2>Produk Pilihan</h2></div><div class="grid"><?php foreach ($feat as $p) echo card($p); ?></div><p class="center"><a class="btn ghost" href="/produk">Lihat semua produk</a></p></div></section>
<?php if (setting('story_text')): $feat = setting_json('features'); ?><section class="sec"><div class="wrap story<?= setting('story_image') ? '' : ' no-img' ?>"><?php if (setting('story_image')): ?><img src="<?= h(setting('story_image')) ?>" alt="<?= h(setting('story_title')) ?>" loading="lazy"><?php endif; ?><div><span class="eyebrow"><?= h(setting('tagline')) ?></span><h2><?= h(setting('story_title')) ?></h2><div class="prose"><?= setting('story_text') ?></div>
  <?php if ($feat): ?><ul class="feats"><?php foreach ($feat as $x): ?><li><?= h($x) ?></li><?php endforeach; ?></ul><?php endif; ?><?php if (setting('slogan')): ?><p class="slogan"><?= h(setting('slogan')) ?></p><?php endif; ?></div></div></section><?php endif; ?>
<?php if (setting('order_steps') || setting('delivery_text')): ?><section class="sec soft"><div class="wrap two-col"><?php if (setting('order_steps')): ?><div class="panel"><span class="eyebrow">Cara Pesan</span><h2>Metode Pemesanan</h2><div class="prose"><?= setting('order_steps') ?></div></div><?php endif; ?><?php if (setting('delivery_text')): ?><div class="panel"><span class="eyebrow">Antar Hari Ini</span><h2>Delivery Order</h2><div class="prose"><?= setting('delivery_text') ?></div></div><?php endif; ?></div></section><?php endif; ?>
<?php $arts = articles(3); if ($arts): ?><section class="sec"><div class="wrap"><div class="sec-h"><span class="eyebrow">Cerita & Tips</span><h2>Artikel</h2></div><div class="arts"><?php foreach ($arts as $a) echo art_card($a); ?></div></div></section><?php endif; ?>
<?php if ($faq): ?><section class="sec"><div class="wrap narrow"><div class="sec-h"><span class="eyebrow">Tanya Jawab</span><h2>Pertanyaan yang Sering Ditanyakan</h2></div><?php foreach ($faq as $f): ?><details class="faq"><summary><?= h($f['q']) ?></summary><p><?= nl2br(h($f['a'])) ?></p></details><?php endforeach; ?></div></section><?php endif; ?>
<?php echo foot_html();
}
function page_catalog($cat) {
  $list = $cat ? products("status='published' AND category_id=?", array($cat['id'])) : products();
  $title = $cat ? $cat['name'] . ' — ' . setting('store_name') : 'Semua Produk — ' . setting('store_name');
  $desc = $cat ? ($cat['seo_desc'] ?: mb_substr(strip_tags($cat['intro']), 0, 155)) : setting('seo_desc');
  list($cr, $cld) = crumbs($cat ? array(array('Beranda', '/'), array('Produk', '/produk'), array($cat['name'], '/kategori/' . $cat['slug'])) : array(array('Beranda', '/'), array('Semua Produk', '/produk')));
  $il = array('@context' => 'https://schema.org', '@type' => 'ItemList', 'itemListElement' => array()); $i = 1; foreach ($list as $p) $il['itemListElement'][] = array('@type' => 'ListItem', 'position' => $i++, 'url' => canon_url('/produk/' . $p['slug']), 'name' => $p['name']);
  echo head_html(array('title' => $title, 'desc' => $desc, 'canon' => $cat ? '/kategori/' . $cat['slug'] : '/produk', 'ld' => array($cld, $il), 'image' => $cat ? $cat['image'] : '')); echo $cr; ?>
<section class="sec top"><div class="wrap"><div class="sec-h left"><h1><?= h($cat ? $cat['name'] : 'Semua Produk') ?></h1><?php if ($cat && $cat['intro']): ?><div class="prose intro"><?= $cat['intro'] ?></div><?php endif; ?></div>
<?php if (!$cat): ?><div class="chips"><?php foreach (categories() as $c): ?><a href="/kategori/<?= h($c['slug']) ?>"><?= h($c['name']) ?></a><?php endforeach; ?></div><?php endif; ?>
<?php if ($cat): ?><div class="grid"><?php foreach ($list as $p) echo card($p); ?></div>
<?php else: foreach (categories() as $c): $items = array_filter($list, function ($p) use ($c) { return (int)$p['category_id'] === (int)$c['id']; }); if (!$items) continue; ?>
  <div class="cat-block"><div class="cat-head"><h2><?= h($c['name']) ?></h2><a href="/kategori/<?= h($c['slug']) ?>">Lihat kategori →</a></div><div class="grid"><?php foreach ($items as $p) echo card($p); ?></div></div>
<?php endforeach; endif; ?>
<?php if (!$list): ?><p>Belum ada produk.</p><?php endif; ?></div></section>
<?php echo foot_html();
}
function page_product($p) {
  $cat = category_by('id', $p['category_id']); $url = '/produk/' . $p['slug'];
  $desc = $p['seo_desc'] ?: mb_substr(trim(preg_replace('/\s+/', ' ', strip_tags($p['tagline'] . ' ' . $p['description']))), 0, 155);
  list($cr, $cld) = crumbs(array_values(array_filter(array(array('Beranda', '/'), $cat ? array($cat['name'], '/kategori/' . $cat['slug']) : null, array($p['name'], $url)))));
  $imgs = array_map('canon_url', $p['photos']);
  $avail = $p['habis'] ? 'https://schema.org/OutOfStock' : ($p['mode'] === 'form' ? 'https://schema.org/PreOrder' : 'https://schema.org/InStock');
  $offers = count($p['variants']) > 1 ? array('@type' => 'AggregateOffer', 'priceCurrency' => 'IDR', 'lowPrice' => $p['price_min'], 'highPrice' => $p['price_max'], 'offerCount' => count($p['variants']), 'availability' => $avail, 'url' => canon_url($url))
    : array('@type' => 'Offer', 'priceCurrency' => 'IDR', 'price' => $p['price_min'], 'availability' => $avail, 'url' => canon_url($url), 'itemCondition' => 'https://schema.org/NewCondition');
  $ld = array('@context' => 'https://schema.org', '@type' => 'Product', 'name' => $p['name'], 'description' => $desc, 'sku' => 'P' . $p['id'], 'brand' => array('@type' => 'Brand', 'name' => setting('store_name')), 'offers' => $offers);
  if ($imgs) $ld['image'] = $imgs;
  if ($cat) $ld['category'] = $cat['name'];
  echo head_html(array('title' => ($p['seo_title'] ?: $p['name'] . ' — ' . setting('store_name')), 'desc' => $desc, 'canon' => $url, 'image' => $p['photo'], 'og_type' => 'product', 'ld' => array($ld, $cld), 'body' => 'product'));
  echo $cr;
  $wa = preg_replace('/\D/', '', setting('wa')); ?>
<section class="sec top"><div class="wrap pd">
  <div class="gal"><div class="gal-main"><?php if ($p['photo']): ?><img id="gal-main" src="<?= h($p['photo']) ?>" alt="<?= h($p['name']) ?>" width="800" height="800" fetchpriority="high"><?php else: echo ph_empty(); endif; ?><?php if ($p['badge']): ?><span class="badge"><?= h($p['badge']) ?></span><?php endif; ?></div>
    <?php if (count($p['photos']) > 1): ?><div class="gal-th"><?php foreach ($p['photos'] as $i => $ph): ?><button type="button" class="<?= $i ? '' : 'on' ?>" data-src="<?= h($ph) ?>"><img src="<?= h($ph) ?>" alt="<?= h($p['name']) ?> foto <?= $i + 1 ?>" loading="lazy"></button><?php endforeach; ?></div><?php endif; ?></div>
  <div class="pd-info">
    <?php if ($cat): ?><a class="eyebrow" href="/kategori/<?= h($cat['slug']) ?>"><?= h($cat['name']) ?></a><?php endif; ?>
    <h1><?= h($p['name']) ?></h1><?php if ($p['tagline']): ?><p class="tagline"><?= h($p['tagline']) ?></p><?php endif; ?>
    <div class="pd-price" id="pd-price"><?= price_label($p) ?></div>
    <?php if ($p['variants']): ?><div class="vars" role="radiogroup" aria-label="Pilihan ukuran"><?php foreach ($p['variants'] as $i => $v): ?>
      <button type="button" class="var<?= !empty($v['habis']) ? ' off' : '' ?>" data-i="<?= $i ?>" data-price="<?= (int)$v['price'] ?>" <?= !empty($v['habis']) ? 'disabled' : '' ?>><b><?= h($v['name']) ?></b><span><?= rp($v['price']) ?><?= !empty($v['habis']) ? ' · habis' : '' ?></span></button>
    <?php endforeach; ?></div><?php endif; ?>
    <?php if ($p['mode'] === 'form'): echo inquiry_form($p); else: ?>
      <div class="pd-act"><?php if ($p['habis']): ?><button class="btn" disabled>Stok Habis</button><?php else: ?><button class="btn" onclick="addToCartWithVariation(<?= h(jenc($p['name'])) ?>,'price-p<?= (int)$p['id'] ?>')">Tambah ke Keranjang</button><?php endif; ?>
      <?php if ($wa): ?><a class="btn ghost" target="_blank" rel="noopener" href="https://wa.me/<?= h($wa) ?>?text=<?= rawurlencode('Halo ' . setting('store_name') . ', saya mau tanya tentang ' . $p['name'] . ' (' . canon_url($url) . ')') ?>">Tanya via WhatsApp</a><?php endif; ?></div>
      <?= variation_body($p) ?>
    <?php endif; ?>
    <?= trust_ribbon(array_values(array_filter(array($p['shelf_life'] ? array('title' => 'Tahan ' . $p['shelf_life'], 'sub' => 'Simpan di tempat sejuk & kering') : null, array('title' => 'Produksi Sendiri', 'sub' => 'Dibuat di dapur kami'), $p['min_qty'] > 1 ? array('title' => 'Min. ' . (int)$p['min_qty'] . ' pcs', 'sub' => 'Pembelian minimal') : null)))) ?>
  </div>
</div></section>
<section class="sec pd-desc"><div class="wrap narrow"><h2>Tentang Produk</h2><div class="prose"><?= $p['description'] ?></div></div></section>
<?php $rel = array_values(array_filter(products("status='published' AND category_id=? AND id<>?", array($p['category_id'], $p['id'])))); if (!$rel) $rel = array_slice(array_values(array_filter(products(), function ($x) use ($p) { return $x['id'] != $p['id']; })), 0, 4);
if ($rel): ?><section class="sec soft"><div class="wrap"><div class="sec-h"><h2>Mungkin Anda Juga Suka</h2></div><div class="grid"><?php foreach (array_slice($rel, 0, 4) as $r) echo card($r); ?></div></div></section><?php endif;
  echo foot_html();
}
function inquiry_form($p) {
  $dp = (int)setting('dp_percent'); $lead = (int)setting('inquiry_lead_days'); $min = date('Y-m-d', strtotime('+' . max(0, $lead) . ' days'));
  ob_start(); ?>
<form class="inq" id="inq" data-product="<?= h($p['name']) ?>" data-wa="<?= h(preg_replace('/\D/', '', setting('wa'))) ?>" data-store="<?= h(setting('store_name')) ?>" data-dp="<?= $dp ?>">
  <div class="note">Pesanan dibuat khusus untuk acara Anda. Pesan paling lambat <b><?= $lead ?> hari</b> sebelum acara<?= $dp ? ', dengan uang muka (DP) <b>' . $dp . '%</b>' : '' ?>. CS kami akan mengonfirmasi jadwal dan total lewat WhatsApp.</div>
  <label>Ukuran<select name="ukuran" required><?php foreach ($p['variants'] as $v): ?><option value="<?= h($v['name']) ?>" data-price="<?= (int)$v['price'] ?>"><?= h($v['name']) ?> — <?= rp($v['price']) ?></option><?php endforeach; ?></select></label>
  <div class="two"><label>Jumlah<input type="number" name="jumlah" min="1" value="1" required></label><label>Tanggal acara<input type="date" name="tanggal" min="<?= $min ?>" required></label></div>
  <label>Nama<input name="nama" required autocomplete="name"></label>
  <label>No. WhatsApp<input name="wa" type="tel" required placeholder="08xxxxxxxxxx" autocomplete="tel"></label>
  <label>Kota / alamat acara<input name="alamat" required></label>
  <label>Catatan (opsional)<textarea name="catatan" rows="2" placeholder="cth: untuk hajatan, minta dipotong-potong"></textarea></label>
  <div class="inq-total" id="inq-total"></div>
  <button class="btn" type="submit">Kirim Pesanan via WhatsApp</button>
</form>
<?php return ob_get_clean();
}
function page_static($pg) {
  $isArt = $pg['kind'] === 'article'; $url = ($isArt ? '/artikel/' : '/halaman/') . $pg['slug'];
  list($cr, $cld) = crumbs($isArt ? array(array('Beranda', '/'), array('Artikel', '/artikel'), array($pg['title'], $url)) : array(array('Beranda', '/'), array($pg['title'], $url)));
  $desc = $pg['seo_desc'] ?: mb_substr(trim(preg_replace('/\s+/', ' ', strip_tags($pg['content']))), 0, 155); $ld = array($cld);
  if ($isArt) $ld[] = array('@context' => 'https://schema.org', '@type' => 'Article', 'headline' => $pg['title'], 'description' => $desc, 'datePublished' => date('c', strtotime($pg['published'] ?: $pg['updated'])), 'dateModified' => date('c', strtotime($pg['updated'])), 'image' => $pg['image'] ? array(canon_url($pg['image'])) : array(), 'author' => array('@type' => 'Organization', 'name' => setting('store_name')), 'publisher' => array('@type' => 'Organization', 'name' => setting('store_name')), 'mainEntityOfPage' => canon_url($url));
  echo head_html(array('title' => $pg['title'] . ' — ' . setting('store_name'), 'desc' => $desc, 'canon' => $url, 'ld' => $ld, 'image' => $pg['image'], 'og_type' => $isArt ? 'article' : 'website'));
  echo $cr; ?><section class="sec top"><div class="wrap narrow"><h1><?= h($pg['title']) ?></h1><div class="prose"><?= $pg['content'] ?></div></div></section><?php echo foot_html();
}
function art_card($a) { return '<a class="art" href="/artikel/' . h($a['slug']) . '">' . ($a['image'] ? '<img src="' . h($a['image']) . '" alt="' . h($a['title']) . '" loading="lazy">' : '') . '<div><b>' . h($a['title']) . '</b><span>' . h(mb_strimwidth(trim(preg_replace('/\s+/', ' ', strip_tags($a['content']))), 0, 120, '…')) . '</span></div></a>'; }
function page_articles() {
  list($cr, $cld) = crumbs(array(array('Beranda', '/'), array('Artikel', '/artikel')));
  echo head_html(array('title' => 'Artikel — ' . setting('store_name'), 'desc' => 'Cerita, tips, dan tradisi seputar dodol Betawi dari ' . setting('store_name') . '.', 'canon' => '/artikel', 'ld' => array($cld))); echo $cr;
  echo '<section class="sec top"><div class="wrap"><div class="sec-h left"><h1>Artikel</h1></div><div class="arts">'; foreach (articles() as $a) echo art_card($a); echo '</div></div></section>'; echo foot_html();
}
function page_404() {
  http_response_code(404); echo head_html(array('title' => 'Halaman tidak ditemukan — ' . setting('store_name')));
  ?><section class="sec top"><div class="wrap narrow center"><h1>Halaman tidak ditemukan</h1><p>Mungkin alamatnya berubah. Silakan lihat produk kami.</p><p><a class="btn" href="/produk">Lihat Semua Produk</a> <a class="btn ghost" href="/">Beranda</a></p></div></section><?php echo foot_html();
}
function coming_soon() {
  http_response_code(200); header('Content-Type: text/html; charset=UTF-8');
  echo '<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="robots" content="noindex,nofollow"><title>' . h(setting('store_name')) . '</title><style>body{margin:0;min-height:100vh;display:grid;place-items:center;background:' . h(setting('color_bg')) . ';color:' . h(setting('color_primary')) . ';font:16px/1.6 Georgia,serif;text-align:center;padding:24px}img{max-width:220px}</style></head><body><div>'
    . (setting('logo') ? '<img src="' . h(setting('logo')) . '" alt="' . h(setting('store_name')) . '">' : '<h1>' . h(setting('store_name')) . '</h1>') . '<p>Website kami sedang disiapkan.</p>' . (setting('wa') ? '<p><a style="color:inherit" href="https://wa.me/' . h(preg_replace('/\D/', '', setting('wa'))) . '">Pesan lewat WhatsApp</a></p>' : '') . '</div></body></html>';
}
function sitemap() {
  header('Content-Type: application/xml; charset=UTF-8');
  $u = array(array('/', date('Y-m-d')), array('/produk', date('Y-m-d')));
  foreach (categories() as $c) $u[] = array('/kategori/' . $c['slug'], date('Y-m-d'));
  foreach (products() as $p) $u[] = array('/produk/' . $p['slug'], substr($p['updated'], 0, 10));
  foreach (db()->query("SELECT kind, slug, updated FROM tb_pages WHERE status='published'")->fetchAll() as $pg) $u[] = array(($pg['kind'] === 'article' ? '/artikel/' : '/halaman/') . $pg['slug'], substr($pg['updated'], 0, 10));
  if (articles(1)) $u[] = array('/artikel', date('Y-m-d'));
  echo '<?xml version="1.0" encoding="UTF-8"?><urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';
  foreach ($u as $x) echo '<url><loc>' . h(canon_url($x[0])) . '</loc>' . ($x[1] ? '<lastmod>' . h($x[1]) . '</lastmod>' : '') . '</url>';
  echo '</urlset>';
}

/* ---------------- Catatan pesanan ---------------- */
function api_order($kind) {
  if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); return; }
  if (setting('site_mode') !== 'public' && !is_admin()) { http_response_code(403); return; }
  $raw = file_get_contents('php://input'); if (strlen($raw) > 20000) { http_response_code(413); return; }
  $ct = isset($_SERVER['CONTENT_TYPE']) ? $_SERVER['CONTENT_TYPE'] : '';
  if (stripos($ct, 'json') !== false) $d = json_decode($raw, true) ?: array(); else parse_str($raw, $d);
  $d = array_map(function ($v) { return is_scalar($v) ? mb_substr((string)$v, 0, 4000) : ''; }, $d);
  $g = function ($k) use ($d) { return isset($d[$k]) ? $d[$k] : ''; };
  // Batas sederhana: maksimal 20 catatan per IP per jam.
  $s = db()->prepare('SELECT COUNT(*) FROM tb_orders WHERE ip=? AND created > ?'); $s->execute(array(client_ip(), date('Y-m-d H:i:s', time() - 3600)));
  if ($s->fetchColumn() > 20) { http_response_code(429); return; }
  db()->prepare('INSERT INTO tb_orders (kind, invoice, jenis, nama, wa, total, data, ip, created) VALUES (?,?,?,?,?,?,?,?,?)')
    ->execute(array($kind, $g('invoice'), $g('jenis'), $g('nama'), $g('wa'), (int)preg_replace('/\D/', '', $g('total')), jenc($d), client_ip(), now()));
  if (setting('sheet_url') && strpos($g('invoice'), 'TES-') !== 0) {
    $ch = curl_init(setting('sheet_url')); curl_setopt_array($ch, array(CURLOPT_POST => true, CURLOPT_POSTFIELDS => http_build_query($d), CURLOPT_RETURNTRANSFER => true, CURLOPT_FOLLOWLOCATION => true, CURLOPT_TIMEOUT => 10)); curl_exec($ch); curl_close($ch);
  }
  http_response_code(204);
}
