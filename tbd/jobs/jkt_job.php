<?php
/* Tugas sekali jalan: siapkan TokoBangDen untuk MPOK NINI Jakarta (impor + isi beranda). Dihapus setelah dipakai. */
define('TB_APP', dirname(__DIR__, 2) . '/oleholehjakarta-app');
require TB_APP . '/core.php';
require TB_APP . '/import.php';
require TB_APP . '/seed.php';
header('Content-Type: application/json; charset=UTF-8');
if (!hash_equals((string)cfg('setup_token'), (string)(isset($_GET['t']) ? $_GET['t'] : ''))) { http_response_code(403); echo '{"ok":false}'; exit; }
if (!setting('seeded')) tb_seed();
$act = isset($_GET['a']) ? $_GET['a'] : '';

if ($act === 'import') {
  $feat = array('Paket Tas Goni Sultan', 'Paket Andalan Premium', 'Paket Blacu Jagoan', 'Paket Kenalan Premium');
  $log = tb_import_shop('https://www.oleholehjakarta.com', array('strip_prefix' => 'MPOK NINI - ', 'featured' => $feat));
  echo jenc(array('ok' => true, 'n' => count($log), 'log' => array_slice($log, 0, 80))); exit;
}

if ($act === 'apply') {
  $R = json_decode(file_get_contents('php://input'), true); if (!$R) { echo '{"ok":false,"msg":"no data"}'; exit; }
  $L = function ($u) use (&$log) { $log = array(); return ($u && preg_match('~^https?://~', $u)) ? imp_img($u, $log) : $u; };
  $rel = function ($u) { if (!$u) return ''; $p = parse_url($u); if (!isset($p['host']) || preg_match('~oleholehjakarta\.com$~', $p['host'])) { $path = isset($p['path']) ? $p['path'] : '/';
      $r = db()->prepare('SELECT new_path FROM tb_redirects WHERE old_path=?'); $r->execute(array(rawurldecode($path))); $n = $r->fetchColumn(); return $n ?: ($path === '/' ? '/' : $path); } return $u; };
  $slugFromHref = function ($href) use ($rel) { $r = $rel($href); return preg_match('~^/produk/([^/?#]+)~', $r, $m) ? $m[1] : ''; };
  $iconBy = function ($t, $d) { $m = array('halal' => 'halal', 'betawi' => 'award', 'antar|ekspres|kirim' => 'delivery', 'ready|stok' => 'box', 'produksi|fresh|segar' => 'fresh', 'keluarga|kampung|rumah' => 'home', 'kantor|relasi' => 'briefcase', 'coba' => 'gift', 'produsen|langsung' => 'medal', 'kayu|masak|tradisional' => 'flame', 'pilih|keranjang' => 'cart', 'checkout|alamat' => 'pin', 'whatsapp|konfirmasi' => 'chat', 'hari yang sama|jam' => 'clock', 'kurir|ojek|motor' => 'bike', 'luar kota|peta' => 'map');
    foreach ($m as $re => $ic) if (preg_match('~' . $re . '~i', $t)) return $ic; return $d; };
  $H = array();
  $H['visible'] = array('hero' => '1', 'banners' => '1', 'trust' => '1', 'intro' => '1', 'pick' => '1', 'shelf' => $R['shelf'] ? '1' : '0', 'gift' => '1', 'b2b' => '1', 'best' => '1', 'kat' => '1', 'grid' => '1', 'articles' => '0', 'story' => '1', 'reviews' => '1', 'steps' => '1', 'metode' => '1', 'markets' => '0', 'testi' => '0', 'tentang' => '0', 'video' => '1', 'lokasi' => '1', 'faq' => '1', 'end' => '1', 'sosmed' => '1');
  $hero = $R['hero']; $hero['cta_link'] = $rel($hero['cta_link']); $hero['chip_link'] = $rel($hero['chip_link']); $hero['line_link'] = $rel($hero['line_link']); $H['hero'] = $hero;
  $H['banners'] = array(); foreach ($R['banners'] as $b) $H['banners'][] = array('image' => $L($b['image']), 'eyebrow' => '', 'title' => '', 'text' => '', 'button' => '', 'link' => $rel($b['link']), 'product' => '', 'alt' => $b['alt']);
  $H['trust'] = array(); foreach ($R['trust'] as $t) $H['trust'][] = array('icon' => $t['icon'] === 'halal' ? 'halal' : $iconBy($t['title'], 'award'), 'title' => $t['title'], 'sub' => $t['sub'], 'image' => '');
  $H['intro'] = $R['intro'];
  $pk = $R['pick']; $cards = array();
  foreach ($pk['cards'] as $c) { $opts = array(); foreach ($c['options'] as $o) { $s = $slugFromHref($o['href']); $opts[] = array('product' => $s, 'variant' => '', 'label' => $o['label'], 'sub' => $o['sub']); }
    $cards[] = array('icon' => $iconBy($c['title'], 'gift'), 'title' => $c['title'], 'desc' => $c['desc'], 'image' => $L($c['image']), 'options' => $opts); }
  $H['pick'] = array('eyebrow' => $pk['eyebrow'], 'title' => $pk['title'], 'sub' => $pk['sub'], 'cards' => $cards);
  if ($R['shelf']) $H['shelf'] = $R['shelf'];
  $H['gift'] = $R['gift']; $H['b2b'] = $R['b2b'];
  $H['best'] = array('eyebrow' => $R['best']['eyebrow'] ?: 'Pilihan Favorit', 'title' => $R['best']['title']);
  $H['kat'] = $R['kat']; $H['grid'] = array('title' => 'Semua Produk', 'limit' => '8', 'more_text' => 'Lihat Semua Produk');
  $st = $R['story']; $st['image'] = $L($st['image']); foreach ($st['trust'] as &$x) $x['icon'] = $x['icon'] === 'halal' ? 'halal' : $iconBy($x['title'], 'medal'); unset($x); $st['more_link'] = $rel($st['more_link']); $H['story'] = $st;
  $H['reviews'] = $R['reviews'];
  $sp = $R['steps']; foreach ($sp['items'] as &$x) $x['icon'] = $iconBy($x['title'], 'cart'); unset($x); $H['steps'] = $sp;
  $H['metode'] = $R['metode'];
  $do = $R['do']; foreach ($do['items'] as &$x) $x['icon'] = $iconBy($x['title'] . ' ' . $x['text'], 'clock'); unset($x); $H['do'] = $do;
  $H['markets'] = $R['markets']; $H['testi'] = $R['testi']; $H['tentang'] = $R['tentang']; $H['video'] = $R['video']; $H['lokasi'] = $R['lokasi']; $H['faq'] = $R['faq'];
  $H['end'] = $R['end']; $H['sosmed'] = $R['sosmed'];
  $note = $R['footer_note'] ? $R['footer_note'][0] : array('', '');
  $H['footer'] = array('note' => $note[0], 'note_link' => $note[1]);
  set_setting('home', jenc($H));
  $soc = array(); foreach ($R['social'] as $s) { $k = strtolower(preg_replace('~\s.*$~', '', $s[0])); if (in_array($k, array('instagram', 'tiktok', 'youtube', 'facebook'), true)) $soc[$k] = $s[1]; }
  foreach ($R['market_links'] as $m) { $k = strtolower($m[0]); if (in_array($k, array('shopee', 'tokopedia'), true)) $soc[$k] = $m[1]; elseif ($k === 'tiktok' && empty($soc['tiktok_shop'])) $soc['tiktok_shop'] = $m[1]; }
  $S = array(
    'store_name' => 'MPOK NINI', 'brand_prefix' => 'MPOK NINI', 'tagline' => 'Betawi Punya Rasa', 'company' => 'PT. DeAR Betawiana Heritage', 'city' => 'Jakarta', 'wa' => '6281808801001', 'email' => '',
    'hours_open' => '07:00', 'hours_close' => '21:00',
    'outlets' => jenc(array(array('name' => 'Mpok Nini Taman Mini', 'address' => "Seberang Pintu Keluar B Green Terrace Taman Mini (TMII)\nJl. Raya Mabes Hankam, Ceger - Cipayung, Jakarta Timur", 'lat' => '-6.3237699', 'lng' => '106.8770175', 'maps' => $R['intro']['rating_link']),
      array('name' => 'Mpok Nini Bekasi', 'address' => 'Terminal DAMRI Kayuringin Kios 1-2, Jalan Tawes Raya - Bekasi Selatan', 'lat' => '-6.2447375', 'lng' => '106.9902969', 'maps' => ''))),
    'type_delivery' => '1', 'type_takeaway' => '1', 'type_ekspedisi' => '1', 'ship_flat_km' => '3', 'ship_flat_rate' => '20000', 'ship_per_km' => '3000', 'ship_max_km' => '75', 'ship_disc_min' => '500000', 'ship_disc_value' => '10000', 'gift_option' => '1',
    'pay_transfer' => '1', 'pay_qris' => '1', 'pay_onsite' => '1',
    'color_primary' => '#C40C0C', 'color_primary_dark' => '#8E0B0B', 'color_accent' => '#F4A51C', 'color_gold' => '#C9A24A', 'color_gold_dark' => '#A8740A', 'color_dark' => '#4A1E19', 'color_soft' => '#FFF5E4', 'color_line' => '#EAD9B8', 'color_bg' => '#FFFBF3', 'color_bg2' => '#FFF5E4',
    'color_button' => '#C40C0C', 'color_button_hover' => '#8E0B0B', 'color_button_text' => '#FFFFFF', 'font_display' => 'Philosopher',
    'order_steps' => preg_replace('~<h4[^>]*>.*?</h4>~is', '', $R['order_steps_html']), 'faq' => jenc($R['faq_items']), 'story_text' => $R['tentang_html'], 'features' => '[]', 'slogan' => '',
    'why_show' => '1', 'why_title' => 'Kenapa MPOK NINI?', 'why_items' => jenc($R['why_items']), 'halal_id' => '', 'halal_badge' => '1',
    'social' => jenc($soc), 'seo_title' => $R['seo_title'], 'seo_desc' => $R['seo_desc'], 'site_mode' => 'private', 'site_url' => 'https://www.oleholehjakarta.co.id',
    'logo' => $L($R['logo']), 'logo_footer' => $L($R['logo_footer']), 'favicon' => $L($R['favicon']));
  foreach ($S as $k => $v) set_setting($k, $v);
  echo jenc(array('ok' => true, 'banners' => count($H['banners']), 'cards' => count($cards))); exit;
}
echo '{"ok":false,"msg":"aksi?"}';
