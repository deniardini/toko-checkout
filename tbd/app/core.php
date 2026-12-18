<?php
/*
 * TokoBangDen — mesin toko online mandiri (PHP + MySQL).
 * Satu instalasi = satu toko. Semua tampilan & aturan diatur dari dashboard.
 * Kompatibel PHP 7.2+.
 */
if (!defined('TB_APP')) define('TB_APP', __DIR__);
date_default_timezone_set('Asia/Jakarta');
mb_internal_encoding('UTF-8');
$GLOBALS['TB_CFG'] = require TB_APP . '/config.php';

function cfg($k, $d = null) { return isset($GLOBALS['TB_CFG'][$k]) ? $GLOBALS['TB_CFG'][$k] : $d; }
function h($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function now() { return date('Y-m-d H:i:s'); }
function data_dir($sub = '') { $d = TB_APP . '/data' . ($sub ? '/' . $sub : ''); if (!is_dir($d)) @mkdir($d, 0755, true); return $d; }
function upload_dir() { return rtrim(cfg('docroot'), '/') . '/uploads'; }
function rp($n) { return 'Rp' . number_format((int)$n, 0, ',', '.'); }
function slugify($s) { $s = strtolower(trim(preg_replace('/[^A-Za-z0-9]+/', '-', iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', (string)$s)), '-')); return substr($s, 0, 80) ?: 'item'; }
function json_out($a, $code = 200) { http_response_code($code); header('Content-Type: application/json; charset=UTF-8'); echo json_encode($a, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES); }
function jenc($a) { return json_encode($a, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES); }
function client_ip() { return isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : ''; }
function is_https() { return (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https'); }
function base_url() { return (is_https() ? 'https://' : 'http://') . $_SERVER['HTTP_HOST']; }
function canon_url($path) { $b = rtrim(setting('site_url') ?: base_url(), '/'); return $b . $path; }

/* ---------------- Database ---------------- */
function db() {
  static $p = null; if ($p) return $p;
  $p = new PDO('mysql:host=' . cfg('db_host', 'localhost') . ';dbname=' . cfg('db_name') . ';charset=utf8mb4', cfg('db_user'), cfg('db_pass'),
    array(PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC));
  tb_schema($p);
  return $p;
}
function tb_schema($p) {
  $flag = data_dir() . '/.schema_v1'; if (file_exists($flag)) return;
  $E = ' ENGINE=InnoDB DEFAULT CHARSET=utf8mb4';
  $p->exec("CREATE TABLE IF NOT EXISTS tb_settings (k VARCHAR(64) PRIMARY KEY, v MEDIUMTEXT)$E");
  $p->exec("CREATE TABLE IF NOT EXISTS tb_categories (id INT AUTO_INCREMENT PRIMARY KEY, slug VARCHAR(120) UNIQUE, name VARCHAR(160), intro TEXT, image VARCHAR(255), sort INT DEFAULT 0, in_menu TINYINT DEFAULT 0, seo_desc VARCHAR(200))$E");
  $p->exec("CREATE TABLE IF NOT EXISTS tb_products (id INT AUTO_INCREMENT PRIMARY KEY, slug VARCHAR(160) UNIQUE, name VARCHAR(200), category_id INT, tagline VARCHAR(255), description MEDIUMTEXT,
    photos TEXT, variants TEXT, min_qty INT DEFAULT 1, mode VARCHAR(10) DEFAULT 'cart', badge VARCHAR(60), featured TINYINT DEFAULT 0, status VARCHAR(12) DEFAULT 'published',
    sort INT DEFAULT 0, sold_out TINYINT DEFAULT 0, shelf_life VARCHAR(80), seo_title VARCHAR(200), seo_desc VARCHAR(200), created DATETIME, updated DATETIME, KEY(category_id))$E");
  $p->exec("CREATE TABLE IF NOT EXISTS tb_pages (id INT AUTO_INCREMENT PRIMARY KEY, kind VARCHAR(10) DEFAULT 'page', slug VARCHAR(160), title VARCHAR(200), content MEDIUMTEXT, image VARCHAR(255), seo_desc VARCHAR(200), status VARCHAR(12) DEFAULT 'published', in_menu TINYINT DEFAULT 0, sort INT DEFAULT 0, published DATETIME, updated DATETIME, UNIQUE KEY(kind, slug))$E");
  $p->exec("CREATE TABLE IF NOT EXISTS tb_redirects (old_path VARCHAR(255) PRIMARY KEY, new_path VARCHAR(255))$E");
  $p->exec("CREATE TABLE IF NOT EXISTS tb_orders (id INT AUTO_INCREMENT PRIMARY KEY, kind VARCHAR(12) DEFAULT 'order', invoice VARCHAR(40), jenis VARCHAR(80), nama VARCHAR(120), wa VARCHAR(40), total BIGINT, data MEDIUMTEXT, status VARCHAR(20) DEFAULT 'baru', ip VARCHAR(45), created DATETIME, KEY(created))$E");
  $p->exec("CREATE TABLE IF NOT EXISTS tb_logins (id INT AUTO_INCREMENT PRIMARY KEY, ip VARCHAR(45), ok TINYINT, created DATETIME, KEY(ip, created))$E");
  @file_put_contents($flag, date('c'));
}

/* ---------------- Pengaturan ---------------- */
function settings_all() {
  static $s = null; if ($s !== null) return $s;
  $s = tb_default_settings();
  foreach (db()->query('SELECT k, v FROM tb_settings')->fetchAll() as $r) $s[$r['k']] = $r['v'];
  return $s;
}
function setting($k, $d = '') { $s = settings_all(); return isset($s[$k]) && $s[$k] !== null ? $s[$k] : $d; }
function setting_json($k, $d = array()) { $v = json_decode(setting($k, ''), true); return is_array($v) ? $v : $d; }
function set_setting($k, $v) { db()->prepare('REPLACE INTO tb_settings (k, v) VALUES (?, ?)')->execute(array($k, is_array($v) ? jenc($v) : (string)$v)); }
function tb_default_settings() {
  return array(
    'site_mode' => 'private', 'store_name' => 'Toko', 'tagline' => '', 'logo' => '', 'favicon' => '', 'wa' => '', 'email' => '', 'hours_open' => '08:00', 'hours_close' => '20:00', 'hours_note' => '',
    'color_primary' => '#3B1F14', 'color_accent' => '#B8893E', 'color_bg' => '#FBF6EE', 'color_soft' => '#F3E8D6', 'font_head' => 'Playfair Display', 'font_body' => 'Plus Jakarta Sans',
    'outlets' => '[]', 'ship_flat_km' => '3', 'ship_flat_rate' => '15000', 'ship_per_km' => '3000', 'ship_max_km' => '40', 'ship_disc_min' => '0', 'ship_disc_value' => '0',
    'type_delivery' => '1', 'type_takeaway' => '1', 'type_ekspedisi' => '1', 'pay_transfer' => '1', 'pay_qris' => '1', 'pay_onsite' => '1', 'pay_note' => '',
    'gift_option' => '1', 'dp_percent' => '50', 'inquiry_lead_days' => '7',
    'hero_title' => '', 'hero_sub' => '', 'hero_image' => '', 'hero_cta' => 'Lihat Produk', 'trust' => '[]', 'story_title' => '', 'story_text' => '', 'story_image' => '', 'faq' => '[]',
    'color_primary_dark' => '#2E140C', 'color_gold' => '#CFA040', 'color_gold_dark' => '#A8740A', 'color_star' => '#FBC02D', 'color_line' => '#EED9A8', 'color_bg2' => '#FFF1CC', 'color_dark' => '#3B1A10',
    'home' => '', 'base_css' => 'theme', 'skin' => 'dodol', 'icon_style' => 'line', 'font_display' => '', 'night_mode' => 'off', 'halal_logo' => '/assets/logo-halal-indonesia.png', 'halal_id' => 'ID32110000329750522', 'color_button' => '#FFC21A', 'color_button_hover' => '#F2B000', 'color_button_text' => '#2E140C', 'brand_prefix' => 'Bang Den', 'why_show' => '0', 'why_title' => 'Kenapa Dodol Betawi Jakarta "Bang Den"?', 'why_items' => '[]', 'gsc_verify' => '', 'gmc_verify' => '', 'bing_verify' => '', 'fb_domain_verify' => '', 'gtm_id' => '', 'gads_id' => '', 'gads_label' => '', 'meta_pixel' => '', 'tiktok_pixel' => '', 'custom_head' => '', 'custom_body' => '', 'track_preview' => '0', 'halal_badge' => '1', 'logo_footer' => '', 'og_image' => '',
    'social' => '{}', 'order_steps' => '', 'delivery_text' => '', 'features' => '[]', 'slogan' => '', 'testimonials' => '[]', 'maps_embed' => '', 'footer_text' => '', 'company' => '', 'seo_title' => '', 'seo_desc' => '', 'ga_id' => '', 'sheet_url' => '', 'maps_key' => '', 'site_url' => '', 'city' => 'Jakarta',
  );
}

/* ---------------- Sesi admin ---------------- */
function sess_start() {
  if (session_status() === PHP_SESSION_ACTIVE) return;
  session_name('tbsid');
  if (PHP_VERSION_ID >= 70300) session_set_cookie_params(array('lifetime' => 0, 'path' => '/', 'secure' => is_https(), 'httponly' => true, 'samesite' => 'Lax'));
  session_save_path(data_dir('sessions')); session_start();
}
function users_table() { static $ok = false; if ($ok) return; db()->exec("CREATE TABLE IF NOT EXISTS tb_users (id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(80), user VARCHAR(40) UNIQUE, hash VARCHAR(255), role VARCHAR(12) DEFAULT 'cs', active TINYINT DEFAULT 1, created DATETIME, last_login DATETIME) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4"); $ok = true; }
function adm_role() { return isset($_SESSION['role']) ? $_SESSION['role'] : 'owner'; }
function adm_name() { return isset($_SESSION['uname']) ? $_SESSION['uname'] : 'Pemilik'; }
function is_admin() {
  if (empty($_COOKIE['tbsid'])) return false; sess_start();
  if (empty($_SESSION['adm']) || empty($_SESSION['exp']) || $_SESSION['exp'] < time()) return false;
  if (!empty($_SESSION['uid'])) { static $chk = null; if ($chk === null) { users_table(); $q = db()->prepare('SELECT active FROM tb_users WHERE id=?'); $q->execute(array((int)$_SESSION['uid'])); $chk = (int)$q->fetchColumn() === 1; } if (!$chk) return false; }
  $_SESSION['exp'] = time() + 12 * 3600; return true;
}
function csrf() { sess_start(); if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(16)); return $_SESSION['csrf']; }
function csrf_ok() { sess_start(); $t = isset($_POST['csrf']) ? $_POST['csrf'] : (isset($_SERVER['HTTP_X_CSRF']) ? $_SERVER['HTTP_X_CSRF'] : ''); return $t !== '' && hash_equals(isset($_SESSION['csrf']) ? $_SESSION['csrf'] : '', $t); }

/* ---------------- Data toko ---------------- */
function categories() { static $c = null; if ($c === null) $c = db()->query('SELECT * FROM tb_categories ORDER BY sort, id')->fetchAll(); return $c; }
function category_by($k, $v) { foreach (categories() as $c) if ((string)$c[$k] === (string)$v) return $c; return null; }
function product_row($r) {
  if (!$r) return null;
  $r['photos'] = json_decode($r['photos'], true) ?: array(); $r['variants'] = json_decode($r['variants'], true) ?: array();
  $prices = array(); foreach ($r['variants'] as $v) if (empty($v['habis']) && (int)$v['price'] > 0) $prices[] = (int)$v['price'];
  if (!$prices) foreach ($r['variants'] as $v) if ((int)$v['price'] > 0) $prices[] = (int)$v['price'];
  $r['price_min'] = $prices ? min($prices) : 0; $r['price_max'] = $prices ? max($prices) : 0;
  $r['habis'] = !empty($r['sold_out']) || ($r['variants'] && count(array_filter($r['variants'], function ($v) { return empty($v['habis']); })) === 0);
  $r['photo'] = $r['photos'] ? $r['photos'][0] : '';
  return $r;
}
function products($where = "status='published'", $args = array(), $order = 'sort, id') {
  $s = db()->prepare("SELECT * FROM tb_products WHERE $where ORDER BY $order"); $s->execute($args);
  return array_map('product_row', $s->fetchAll());
}
function product_by_slug($slug) { $s = db()->prepare('SELECT * FROM tb_products WHERE slug=?'); $s->execute(array($slug)); return product_row($s->fetch()); }
function product_by_id($id) { $s = db()->prepare('SELECT * FROM tb_products WHERE id=?'); $s->execute(array((int)$id)); return product_row($s->fetch()); }
function page_by_slug($slug, $kind = 'page') { $s = db()->prepare('SELECT * FROM tb_pages WHERE slug=? AND kind=?'); $s->execute(array($slug, $kind)); return $s->fetch() ?: null; }
function menu_pages() { return db()->query("SELECT slug, title FROM tb_pages WHERE kind='page' AND status='published' AND in_menu=1 ORDER BY sort, id")->fetchAll(); }
function articles($limit = 100) { return db()->query("SELECT * FROM tb_pages WHERE kind='article' AND status='published' ORDER BY published DESC, id DESC LIMIT " . (int)$limit)->fetchAll(); }

/* ---------------- Unggah foto ---------------- */
function save_upload($file, $max = 1600) {
  if (empty($file) || $file['error'] !== UPLOAD_ERR_OK) return array(false, 'Unggahan gagal.');
  if ($file['size'] > 15 * 1048576) return array(false, 'Berkas maksimal 15 MB.');
  $info = @getimagesize($file['tmp_name']);
  $isSvg = !$info && preg_match('/\.svg$/i', $file['name']) && stripos(file_get_contents($file['tmp_name'], false, null, 0, 2000), '<svg') !== false;
  if (!$info && !$isSvg) return array(false, 'Format harus JPG, PNG, WEBP, atau SVG.');
  $name = slugify(pathinfo($file['name'], PATHINFO_FILENAME)); $sub = date('Y/m'); $dir = upload_dir() . '/' . $sub; if (!is_dir($dir)) @mkdir($dir, 0755, true);
  $base = substr($name, 0, 40) . '-' . bin2hex(random_bytes(3));
  if ($isSvg) { $svg = file_get_contents($file['tmp_name']); if (preg_match('/<script|on\w+\s*=/i', $svg)) return array(false, 'SVG berisi skrip tidak diizinkan.'); file_put_contents("$dir/$base.svg", $svg); return array(true, "/uploads/$sub/$base.svg"); }
  $type = $info[2]; $keepPng = $type === IMAGETYPE_PNG; // PNG (logo transparan) tetap PNG
  if (function_exists('imagecreatetruecolor') && in_array($type, array(IMAGETYPE_JPEG, IMAGETYPE_PNG, IMAGETYPE_WEBP), true)) {
    $src = $type === IMAGETYPE_JPEG ? @imagecreatefromjpeg($file['tmp_name']) : ($type === IMAGETYPE_PNG ? @imagecreatefrompng($file['tmp_name']) : @imagecreatefromwebp($file['tmp_name']));
    if ($src) {
      if ($type === IMAGETYPE_JPEG && function_exists('exif_read_data')) { $ex = @exif_read_data($file['tmp_name']); $o = isset($ex['Orientation']) ? $ex['Orientation'] : 1; if ($o == 3) $src = imagerotate($src, 180, 0); elseif ($o == 6) $src = imagerotate($src, -90, 0); elseif ($o == 8) $src = imagerotate($src, 90, 0); }
      $w = imagesx($src); $hh = imagesy($src); $sc = min(1, $max / max($w, $hh)); $nw = (int)round($w * $sc); $nh = (int)round($hh * $sc);
      $dst = imagecreatetruecolor($nw, $nh);
      if ($keepPng) { imagealphablending($dst, false); imagesavealpha($dst, true); imagefill($dst, 0, 0, imagecolorallocatealpha($dst, 0, 0, 0, 127)); }
      else imagefill($dst, 0, 0, imagecolorallocate($dst, 255, 255, 255));
      imagecopyresampled($dst, $src, 0, 0, 0, 0, $nw, $nh, $w, $hh);
      $ext = $keepPng ? 'png' : 'jpg';
      $ok = $keepPng ? imagepng($dst, "$dir/$base.png", 8) : imagejpeg($dst, "$dir/$base.jpg", 86);
      if ($ok) return array(true, "/uploads/$sub/$base.$ext");
    }
  }
  $ext = image_type_to_extension($type, false); if (!move_uploaded_file($file['tmp_name'], "$dir/$base.$ext")) return array(false, 'Gagal menyimpan.');
  return array(true, "/uploads/$sub/$base.$ext");
}

/* ---------------- Cadangan database ---------------- */
function backup_dir() { $d = data_dir('backups'); if (!is_file($d . '/.htaccess')) @file_put_contents($d . '/.htaccess', "Require all denied\nDeny from all\n"); return $d; }
function backup_list() { $o = array(); foreach (glob(backup_dir() . '/db-*.sql.gz') ?: array() as $f) $o[] = array('f' => basename($f), 'size' => filesize($f), 't' => filemtime($f)); usort($o, function ($a, $b) { return $b['t'] - $a['t']; }); return $o; }
function backup_make($keep = 14) {
  @set_time_limit(300); $pdo = db(); $name = 'db-' . date('Ymd-His') . '.sql.gz'; $path = backup_dir() . '/' . $name;
  $gz = gzopen($path, 'wb6'); if (!$gz) return array(false, 'Folder cadangan tidak bisa ditulis.');
  gzwrite($gz, "-- Cadangan TokoBangDen " . setting('store_name') . " · " . date('Y-m-d H:i:s') . "\nSET NAMES utf8mb4;\nSET FOREIGN_KEY_CHECKS=0;\n\n");
  foreach ($pdo->query("SHOW TABLES LIKE 'tb\\_%'")->fetchAll(PDO::FETCH_NUM) as $t) { $t = $t[0];
    $c = $pdo->query('SHOW CREATE TABLE `' . $t . '`')->fetch(PDO::FETCH_NUM);
    gzwrite($gz, "DROP TABLE IF EXISTS `$t`;\n" . $c[1] . ";\n");
    $st = $pdo->query('SELECT * FROM `' . $t . '`'); $buf = array();
    while ($r = $st->fetch(PDO::FETCH_NUM)) { $buf[] = '(' . implode(',', array_map(function ($v) use ($pdo) { return $v === null ? 'NULL' : $pdo->quote($v); }, $r)) . ')';
      if (count($buf) >= 100) { gzwrite($gz, "INSERT INTO `$t` VALUES " . implode(",\n", $buf) . ";\n"); $buf = array(); } }
    if ($buf) gzwrite($gz, "INSERT INTO `$t` VALUES " . implode(",\n", $buf) . ";\n");
    gzwrite($gz, "\n"); }
  gzwrite($gz, "SET FOREIGN_KEY_CHECKS=1;\n"); gzclose($gz);
  $all = backup_list(); foreach (array_slice($all, $keep) as $old) @unlink(backup_dir() . '/' . $old['f']);
  set_setting('backup_last', now()); return array(true, $name);
}
function backup_to_drive($name = '') {
  $hook = setting('drive_hook'); if (!$hook || !setting('drive_secret')) return array(false, 'Tujuan Google Drive belum diatur.');
  if ($name === '') { $l = backup_list(); if (!$l) return array(false, 'Belum ada salinan.'); $name = $l[0]['f']; }
  $path = backup_dir() . '/' . basename($name); if (!is_file($path)) return array(false, 'File salinan tidak ditemukan.');
  $site = preg_replace('~^https?://(www\.)?~', '', rtrim(setting('site_url') ?: base_url(), '/'));
  $body = json_encode(array('secret' => setting('drive_secret'), 'site' => $site ?: setting('store_name'), 'name' => slugify(setting('store_name')) . '-' . basename($name), 'data' => base64_encode(file_get_contents($path))));
  $c = curl_init($hook); curl_setopt_array($c, array(CURLOPT_POST => true, CURLOPT_POSTFIELDS => $body, CURLOPT_HTTPHEADER => array('Content-Type: application/json'), CURLOPT_RETURNTRANSFER => true, CURLOPT_FOLLOWLOCATION => true, CURLOPT_TIMEOUT => 60));
  $r = curl_exec($c); $code = curl_getinfo($c, CURLINFO_HTTP_CODE); $err = curl_error($c); curl_close($c);
  $j = json_decode((string)$r, true); $ok = is_array($j) && !empty($j['ok']);
  set_setting('drive_last', now() . ' · ' . ($ok ? 'berhasil · ' . basename($name) : 'gagal')); if ($ok) set_setting('drive_ok_at', now());
  $why = is_array($j) && !empty($j['msg']) ? $j['msg'] : ($err ?: 'kode ' . $code . ($j === null ? ', balasan: ' . substr(strip_tags((string)$r), 0, 140) : ''));
  return array($ok, $ok ? 'Terkirim ke Google Drive.' : 'Gagal mengirim ke Google Drive: ' . $why);
}

