<?php
/* TokoBangDen — tampilan toko untuk pembeli. */
require_once __DIR__ . '/core.php';
require_once __DIR__ . '/theme.php';

function tb_handle() {
  $path = rawurldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/');
  if ($path !== '/' && substr($path, -1) === '/') { header('Location: ' . rtrim($path, '/'), true, 301); return; }
  if (strpos($path, '/kelola') === 0) { require_once __DIR__ . '/admin.php'; admin_route(substr($path, 7)); return; }
  if ($path === '/api/order') { api_order('order'); return; }
  if ($path === '/api/inquiry') { api_order('inquiry'); return; }
  if (!setting('seeded')) { require_once __DIR__ . '/seed.php'; tb_seed(); header('Location: ' . $_SERVER['REQUEST_URI']); return; }
  $admin = is_admin();
  if ($path === '/cron/sync' || $path === '/cron/harian') { cron_sync(); return; }
  if (setting('site_mode') === 'standby' && !$admin && setting('standby_url')) {
    $r = db()->prepare('SELECT old_path FROM tb_redirects WHERE new_path=? LIMIT 1'); $r->execute(array($path)); $old = $r->fetchColumn();
    if (!$old && preg_match('~\.html$|^/p/|^/search|^/feeds/|^/(19|20)\d\d/~', $path)) $old = $_SERVER['REQUEST_URI'];
    header('Cache-Control: no-store'); header('X-Robots-Tag: noindex'); header('Location: ' . rtrim(setting('standby_url'), '/') . ($old ?: ($path === '/' ? '/' : '/')), true, 302); return;
  }
  if (setting('site_mode') !== 'public' && !$admin) { header('X-Robots-Tag: noindex, nofollow'); if ($path === '/robots.txt') { header('Content-Type: text/plain'); echo "User-agent: *\nDisallow: /\n"; return; } coming_soon(); return; }
  if (setting('site_mode') !== 'public') header('X-Robots-Tag: noindex, nofollow');
  if ($path === '/robots.txt') { header('Content-Type: text/plain; charset=UTF-8'); echo "User-agent: *\nDisallow: /kelola\nDisallow: /api/\nAllow: /\nSitemap: " . canon_url('/sitemap.xml') . "\n"; return; }
  if ($path === '/sitemap.xml') { sitemap(); return; }
  if ($path === '/') { page_home(); return; }
  if ($path === '/produk') { page_catalog(null); return; }
  if ($path === '/cari') { page_catalog(null, trim((string)(isset($_GET['q']) ? $_GET['q'] : ''))); return; }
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
  $ld = array('@context' => 'https://schema.org', '@type' => 'BreadcrumbList', 'itemListElement' => array()); $html = '<nav class="breadcrumb">'; $i = 1;
  foreach ($items as $it) { $ld['itemListElement'][] = array('@type' => 'ListItem', 'position' => $i++, 'name' => $it[0], 'item' => canon_url($it[1])); $html .= ($i > 2 ? ' <span>/</span> ' : '') . ($i <= count($items) ? '<a href="' . h($it[1]) . '">' . h($it[0]) . '</a>' : '<b>' . h($it[0]) . '</b>'); }
  return array($html . '</nav>', $ld);
}

/* ---------------- Halaman ---------------- */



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




function cron_sync() {
  header('Content-Type: text/plain; charset=UTF-8');
  if (!setting('cron_key') || !hash_equals(setting('cron_key'), (string)(isset($_GET['k']) ? $_GET['k'] : ''))) { http_response_code(403); echo 'no'; return; }
  $bl = setting('backup_last'); if (!$bl || strtotime($bl) < time() - 20 * 3600) { list($bok, $bn) = backup_make(); echo ($bok ? 'cadangan ok ' : 'cadangan gagal ') . $bn . "\n"; if ($bok && setting('drive_hook') && (!setting('drive_ok_at') || strtotime(setting('drive_ok_at')) < time() - 90 * 86400)) { list($dok, $dm) = backup_to_drive($bn); echo $dm . "\n"; } }
  if (setting('sync_auto') !== '1' || !setting('sync_src')) { echo 'skip'; return; }
  if (setting('site_mode') === 'public') { echo 'skip: web sedang aktif, sinkron otomatis dijeda'; return; }
  $every = max(1, (int)setting('sync_every', '90')); $sl = setting('sync_at');
  if ($sl && strtotime($sl) > time() - $every * 86400 + 3600) { echo 'skip: sinkron berikutnya ' . date('Y-m-d', strtotime($sl) + $every * 86400); return; }
  require_once __DIR__ . '/import.php';
  $log = tb_import_shop(setting('sync_src'), array('strip_prefix' => setting('sync_prefix'), 'keep_featured' => true, 'only' => setting('sync_scope', 'all')));
  set_setting('sync_last', now() . ' · otomatis · ' . count($log) . ' item'); set_setting('sync_at', now()); echo 'ok ' . count($log);
}
function coming_soon() {
  http_response_code(200); header('Content-Type: text/html; charset=UTF-8');
  echo '<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="robots" content="noindex,nofollow">' . (function_exists('verify_metas') ? verify_metas() : '') . '<title>' . h(setting('store_name')) . '</title><style>body{margin:0;min-height:100vh;display:grid;place-items:center;background:' . h(setting('color_bg')) . ';color:' . h(setting('color_primary')) . ';font:16px/1.6 Georgia,serif;text-align:center;padding:24px}img{max-width:220px}</style></head><body><div>'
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
