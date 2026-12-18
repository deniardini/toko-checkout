<?php
/* Web Cadangan MPOK NINI — penyaji halaman, feed, foto, pesanan, dan dashboard admin. */
require_once __DIR__ . '/lib.php';
require_once __DIR__ . '/overlay.php';
require_once __DIR__ . '/cms.php';

function origin() { $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https'); return ($https ? 'https://' : 'http://') . $_SERVER['HTTP_HOST']; }
function sess_start() {
  if (session_status() === PHP_SESSION_ACTIVE) return;
  session_name('cjsid');
  if (PHP_VERSION_ID >= 70300) session_set_cookie_params(array('lifetime' => 0, 'path' => '/', 'secure' => true, 'httponly' => true, 'samesite' => 'Lax'));
  else session_set_cookie_params(0, '/; samesite=Lax', '', true, true);
  session_save_path(data_dir('sessions')); session_start();
}
function is_admin() {
  if (empty($_COOKIE['cjsid'])) return false; sess_start();
  return !empty($_SESSION['adm']) && isset($_SESSION['exp']) && $_SESSION['exp'] > time() && ($_SESSION['exp'] = time() + 12 * 3600);
}
function csrf() { sess_start(); if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(16)); return $_SESSION['csrf']; }
function csrf_ok() { sess_start(); return !empty($_POST['csrf']) && hash_equals(isset($_SESSION['csrf']) ? $_SESSION['csrf'] : '', $_POST['csrf']); }
function client_ip() { return isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : ''; }
function nocache() { header('Cache-Control: no-store, private'); header('X-Robots-Tag: noindex, nofollow'); }

function cj_handle() {
  $uri = $_SERVER['REQUEST_URI']; $path = parse_url($uri, PHP_URL_PATH); $path = $path ? rawurldecode($path) : '/';
  $qs = isset($_SERVER['QUERY_STRING']) ? $_SERVER['QUERY_STRING'] : '';
  if (strpos($path, '/_cadangan') === 0) { admin_route(substr($path, strlen('/_cadangan'))); return; }
  $mode = setting('mode', 'siaga'); $admin = is_admin();
  if ($mode !== 'aktif' && !$admin) { header('Cache-Control: no-store'); header('Location: ' . rtrim(cfg('source'), '/') . $uri, true, 301); return; }
  $host = strtolower($_SERVER['HTTP_HOST']);
  if ($mode === 'aktif' && $host === preg_replace('/^www\./', '', parse_url(cfg('source'), PHP_URL_HOST))) { header('Location: https://' . parse_url(cfg('source'), PHP_URL_HOST) . $uri, true, 301); return; }
  if ($mode !== 'aktif') header('X-Robots-Tag: noindex, nofollow');
  if (strpos($path, '/media/') === 0) { serve_media($path); return; }
  if (preg_match('~^/feeds/(posts|pages)/(default|summary)(?:/-/(.+?))?(?:/(\d+))?/?$~', $path, $m)) { serve_feed($m[1], $m[2], isset($m[3]) ? $m[3] : '', isset($m[4]) ? $m[4] : ''); return; }
  if ($path === '/search' && isset($_GET['katalog'])) { $e = snap_get('/search?katalog=1'); if ($e) { out_page($e, $mode, $admin, $path); return; } }
  if ($path === '/search' && isset($_GET['q'])) { serve_search((string)$_GET['q'], $mode, $admin); return; }
  if ($qs !== '' && (strpos($path, '/search') === 0 || strpos($path, '/sitemap') === 0)) { $e = snap_get($path . '?' . $qs); if ($e) { out_page($e, $mode, $admin, $path); return; } }
  $ov = ov_page($path, $admin);
  if ($ov && !empty($ov['gone'])) { $e = snap_get('__404'); http_response_code(404); if ($e) { $e['code'] = 404; out_page($e, $mode, $admin, $path); } else echo 'Halaman tidak ditemukan.'; return; }
  if ($ov) { out_page($ov, $mode, $admin, $path); return; }
  $e = snap_get($path);
  if (!$e && $path !== '/' && substr($path, -1) === '/') $e = snap_get(rtrim($path, '/'));
  if (!$e) {
    if (!snap_index()) { nocache(); http_response_code(503); echo '<p style="font:16px sans-serif;padding:40px">Salinan web belum tersedia. Jalankan sinkron dari <a href="/_cadangan/">dashboard</a>.</p>'; return; }
    $e = snap_get('__404'); http_response_code(404);
    if (!$e) { echo 'Halaman tidak ditemukan.'; return; }
  }
  out_page($e, $mode, $admin, $path);
}

function out_page($e, $mode, $admin, $path = '') {
  if (!empty($e['code']) && $e['code'] != 200) http_response_code($e['code']);
  $ct = $e['ct'] ?: 'text/html; charset=UTF-8'; header('Content-Type: ' . $ct);
  $b = $e['body'];
  if (stripos($ct, 'html') !== false) { if ($path !== '') $b = ov_cards($b, $path); $b = transform_html($b, $mode, $admin); }
  elseif (stripos($ct, 'xml') !== false && strpos($path, '/sitemap') === 0) $b = str_replace(rtrim(cfg('source'), '/'), $mode === 'aktif' ? origin() : rtrim(cfg('source'), '/'), ov_sitemap($b));
  elseif (stripos($ct, 'xml') !== false || stripos($ct, 'text/plain') !== false) $b = str_replace(rtrim(cfg('source'), '/'), $mode === 'aktif' ? origin() : rtrim(cfg('source'), '/'), $b);
  header('Cache-Control: ' . ($mode === 'aktif' && !$admin ? 'public, max-age=300' : 'no-store, private'));
  echo $b;
}

function transform_html($b, $mode, $admin) {
  $o = origin(); $src = rtrim(cfg('source'), '/');
  // Catatan pesanan: arahkan ke penerima milik sendiri (diteruskan juga ke Google Sheet bila masih hidup).
  if (cfg('form_url')) $b = str_replace(cfg('form_url'), '/_cadangan/order', $b);
  // Tautan navigasi tetap di web yang sedang dibuka.
  $hostq = preg_quote(preg_replace('/^www\./', '', parse_url($src, PHP_URL_HOST)), '~');
  if ($o !== $src) $b = preg_replace('~(<a\b[^>]*?\bhref\s*=\s*["\'])(?:https?:)?//(?:www\.)?' . $hostq . '(?=[/"\'?#])~i', '$1' . $o, $b);
  // Gambar pratinjau (WhatsApp/Facebook) butuh alamat lengkap.
  $b = preg_replace('~(<meta\b[^>]*\bcontent\s*=\s*["\'])/media/~i', '$1' . $o . '/media/', $b);
  $b = preg_replace('~(<link\b[^>]*rel\s*=\s*["\']image_src["\'][^>]*href\s*=\s*["\'])/media/~i', '$1' . $o . '/media/', $b);
  if ($mode !== 'aktif') {
    $ids = (array)cfg('analytics_ids', array()); $js = '';
    foreach ($ids as $id) $js .= 'window["ga-disable-' . $id . '"]=true;';
    $inj = '<meta name="robots" content="noindex,nofollow"><script>' . $js . '</script>';
    $b = preg_replace('~<head\b[^>]*>~i', '$0' . $inj, $b, 1);
    // Beranda lama bisa tersimpan di cache browser sebagai pengalihan; pakai alamat pratinjau.
    $b = preg_replace('~(<a\b[^>]*?\bhref\s*=\s*["\'])' . preg_quote($o, '~') . '/(["\'])~i', '$1' . $o . '/?pratinjau=1$2', $b);
    $ix = snap_index();
    $bar = '<div id="cj-bar" style="position:fixed;left:12px;bottom:12px;z-index:2147483647;background:#59231E;color:#fff;font:12px/1.4 Arial,sans-serif;padding:8px 12px;border-radius:8px;box-shadow:0 4px 14px rgba(0,0,0,.25);opacity:.92">'
      . '<b>WEB CADANGAN</b> · pratinjau admin · salinan ' . h($ix ? date('d/m H:i', strtotime($ix['generated'])) : '-') . ' · <a href="/_cadangan/" style="color:#FAA819">Dashboard</a></div>';
    $b = preg_replace('~</body>~i', $bar . '</body>', $b, 1);
  }
  return $b;
}

function serve_media($path) {
  // Berkas yang ada sudah dilayani langsung oleh server; di sini hanya varian ukuran yang belum tersimpan.
  if (strpos($path, '..') !== false || !preg_match('~^/media/([a-z0-9]+)(/.*)$~', $path, $m)) { http_response_code(404); return; }
  $host = media_host_from_key($m[1]); if (!$host) { http_response_code(404); return; }
  $op = preg_replace('~\.cjx\.[a-z0-9]+$~', '', $m[2]);
  $file = media_dir() . '/' . $m[1] . $m[2];
  $r = http_get('https://' . $host . str_replace('%2F', '/', rawurlencode($op)), 25);
  if ($r['code'] === 200 && $r['body'] !== '') {
    $loc = media_local($host, $op, $r['type']);
    if ($loc) { save_file(media_file($loc), $r['body']); $map = media_map_load(); $map['https://' . $host . $op] = $loc; media_map_save($map); }
    header('Content-Type: ' . ($r['type'] ?: 'application/octet-stream')); header('Cache-Control: public, max-age=2592000'); echo $r['body']; return;
  }
  // Sumber asli tidak bisa dihubungi: pakai varian terbesar dari foto yang sama.
  $ik = image_key($m[1], $op);
  if ($ik) {
    $best = null; $bs = 0;
    foreach (media_map_load() as $u => $loc) { $p = parse_url($u); $k = media_hostkey($p['host']); if ($k && image_key($k, $p['path']) === $ik) { $f = media_file($loc); $s = @filesize($f); if ($s > $bs) { $bs = $s; $best = $f; } } }
    if ($best) { $mt = function_exists('mime_content_type') ? mime_content_type($best) : 'image/jpeg'; header('Content-Type: ' . $mt); header('Cache-Control: public, max-age=86400'); readfile($best); return; }
  }
  http_response_code(404);
}

function feed_load($kind) { static $c = array(); if (!isset($c[$kind])) $c[$kind] = ov_feed($kind); return $c[$kind]; }
function serve_feed($kind, $proj, $labels, $id) {
  $f = feed_load($kind); if (!$f) { http_response_code(404); return; }
  $o = origin(); $src = rtrim(cfg('source'), '/');
  $entries = $f['entry'];
  if ($id !== '') { $entries = array_values(array_filter($entries, function ($e) use ($id) { return preg_match('/post-' . preg_quote($id, '/') . '$|page-' . preg_quote($id, '/') . '$/', $e['id']['$t']); })); }
  if ($labels !== '') {
    $want = array_map('rawurldecode', explode('/', $labels));
    $entries = array_values(array_filter($entries, function ($e) use ($want) { $t = array(); if (!empty($e['category'])) foreach ($e['category'] as $c) $t[] = $c['term']; foreach ($want as $w) if (!in_array($w, $t, true)) return false; return true; }));
  }
  if (!empty($_GET['q'])) { $q = mb_strtolower((string)$_GET['q']); $entries = array_values(array_filter($entries, function ($e) use ($q) { $s = mb_strtolower($e['title']['$t'] . ' ' . (isset($e['content']['$t']) ? strip_tags($e['content']['$t']) : '')); return mb_strpos($s, $q) !== false; })); }
  if (isset($_GET['orderby']) && $_GET['orderby'] === 'updated') usort($entries, function ($a, $b) { return strcmp($b['updated']['$t'], $a['updated']['$t']); });
  if (isset($_GET['orderby']) && $_GET['orderby'] === 'published') usort($entries, function ($a, $b) { return strcmp($b['published']['$t'], $a['published']['$t']); });
  $total = count($entries);
  $start = max(1, (int)(isset($_GET['start-index']) ? $_GET['start-index'] : 1)); $max = (int)(isset($_GET['max-results']) ? $_GET['max-results'] : 25); $max = $max < 0 ? 25 : min($max, 500);
  $entries = array_slice($entries, $start - 1, $max);
  if ($proj === 'summary') foreach ($entries as &$e) { if (isset($e['content'])) { $t = trim(preg_replace('/\s+/', ' ', strip_tags($e['content']['$t']))); $e['summary'] = array('type' => 'text', '$t' => mb_substr($t, 0, 400)); unset($e['content']); } } unset($e);
  $feed = $f['meta'];
  $feed['openSearch$totalResults'] = array('$t' => (string)$total); $feed['openSearch$startIndex'] = array('$t' => (string)$start); $feed['openSearch$itemsPerPage'] = array('$t' => (string)$max);
  $feed['entry'] = $entries;
  $json = json_encode(array('version' => '1.0', 'encoding' => 'UTF-8', 'feed' => $feed), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
  if ($o !== $src) $json = str_replace(array($src, str_replace('https://', 'http://', $src)), $o, $json);
  $alt = isset($_GET['alt']) ? $_GET['alt'] : '';
  header('Access-Control-Allow-Origin: *');
  if ($alt === 'json-in-script') { $cb = isset($_GET['callback']) ? $_GET['callback'] : ''; header('Content-Type: text/javascript; charset=UTF-8'); if (!preg_match('/^[A-Za-z_$][\w.$]*$/', $cb)) $cb = 'console.log'; echo "// API callback\n" . $cb . '(' . $json . ');'; return; }
  header('Content-Type: application/json; charset=UTF-8'); echo $json;
}

function serve_search($q, $mode, $admin) {
  // Halaman pencarian sederhana dari feed (pengganti /search?q= milik Blogger).
  $e = snap_get('__404'); $f = feed_load('posts'); $hits = array(); $ql = mb_strtolower(trim($q));
  if ($f && $ql !== '') foreach ($f['entry'] as $en) { $s = mb_strtolower($en['title']['$t'] . ' ' . strip_tags(isset($en['content']['$t']) ? $en['content']['$t'] : '')); if (mb_strpos($s, $ql) !== false) { foreach ($en['link'] as $l) if ($l['rel'] === 'alternate') $hits[] = array($en['title']['$t'], $l['href']); } }
  $list = '<div style="max-width:760px;margin:30px auto;padding:0 16px;font-family:Arial,sans-serif"><h1 style="color:#59231E;font-size:24px">Hasil pencarian: ' . h($q) . '</h1>';
  $list .= $hits ? '<ul style="line-height:1.9">' . implode('', array_map(function ($x) { return '<li><a href="' . h($x[1]) . '">' . h($x[0]) . '</a></li>'; }, $hits)) . '</ul>' : '<p>Tidak ada hasil. <a href="/">Kembali ke beranda</a></p>';
  $list .= '</div>';
  header('X-Robots-Tag: noindex');
  if ($e) { $b = preg_replace('~(<body\b[^>]*>)~i', '$1', $e['body']); $b = preg_replace('~</header>~i', '</header>' . $list, $b, 1); if (strpos($b, $list) === false) $b = preg_replace('~(<body\b[^>]*>)~i', '$1' . $list, $b, 1); $e['body'] = $b; $e['code'] = 200; out_page($e, $mode, $admin); return; }
  echo $list;
}

/* ---------------- Pesanan ---------------- */
function handle_order() {
  if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); return; }
  if (setting('mode', 'siaga') !== 'aktif' && !is_admin()) { http_response_code(403); return; }
  $raw = file_get_contents('php://input'); if (strlen($raw) > 20000) { http_response_code(413); return; }
  parse_str($raw, $d); $d = array_map(function ($v) { return is_string($v) ? mb_substr($v, 0, 4000) : ''; }, $d);
  $g = function ($k) use ($d) { return isset($d[$k]) ? $d[$k] : ''; };
  db()->prepare('INSERT INTO cj_orders (invoice,jenis,nama,wa,total,data,ip,created) VALUES (?,?,?,?,?,?,?,?)')
    ->execute(array($g('invoice'), $g('jenis'), $g('nama'), $g('wa'), (int)preg_replace('/\D/', '', $g('total')), json_encode($d, JSON_UNESCAPED_UNICODE), client_ip(), now()));
  $id = db()->lastInsertId();
  http_response_code(204); if (function_exists('fastcgi_finish_request')) fastcgi_finish_request();
  if (cfg('form_url') && strpos($g('invoice'), 'TES-') !== 0) {
    $ch = curl_init(cfg('form_url')); curl_setopt_array($ch, array(CURLOPT_POST => true, CURLOPT_POSTFIELDS => $raw, CURLOPT_RETURNTRANSFER => true, CURLOPT_FOLLOWLOCATION => true, CURLOPT_TIMEOUT => 15));
    curl_exec($ch); $code = curl_getinfo($ch, CURLINFO_HTTP_CODE); curl_close($ch);
    if ($code >= 200 && $code < 400) db()->prepare('UPDATE cj_orders SET forwarded=1 WHERE id=?')->execute(array($id));
  }
}

/* ---------------- Admin ---------------- */
function admin_route($p) {
  nocache();
  if ($p === '/order') { handle_order(); return; }
  if ($p === '/cron') { if (!hash_equals((string)cfg('cron_key'), isset($_GET['k']) ? (string)$_GET['k'] : '')) { http_response_code(403); return; } header('Content-Type: text/plain'); $r = run_sync(function ($s) { echo $s, "\n"; @flush(); }); return; }
  if ($p === '/setup') { admin_setup(); return; }
  if ($p === '/logout') { sess_start(); $_SESSION = array(); session_destroy(); header('Location: /_cadangan/'); return; }
  if (!is_admin()) { admin_login(); return; }
  if ($_SERVER['REQUEST_METHOD'] === 'POST' && (strpos($p, '/produk') === 0 || $p === '/unggah')) { cms_route($p); return; }
  if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_ok()) { http_response_code(400); echo 'Sesi kedaluwarsa, muat ulang halaman.'; return; }
    $a = isset($_POST['a']) ? $_POST['a'] : '';
    if ($a === 'sync') { page_head('Sinkron'); echo '<h1>Sinkron berjalan…</h1><pre class="log">'; @ob_end_flush(); run_sync(function ($s) { echo h($s), "\n"; echo str_repeat(' ', 1024); @flush(); }); echo '</pre><p><a class="btn" href="/_cadangan/">Kembali ke dashboard</a></p>'; page_foot(); return; }
    if ($a === 'aktif' && isset($_POST['confirm']) && trim($_POST['confirm']) === 'AKTIFKAN') { set_setting('mode', 'aktif'); set_setting('mode_changed', now()); }
    if ($a === 'siaga') { set_setting('mode', 'siaga'); set_setting('mode_changed', now()); }
    header('Location: /_cadangan/', true, 303); return;
  }
  if ($p === '/pesanan') { admin_orders(); return; }
  if (strpos($p, '/produk') === 0 || $p === '/unggah') { cms_route($p); return; }
  admin_dash();
}
function page_head($t) {
  header('Content-Type: text/html; charset=UTF-8');
  echo '<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="robots" content="noindex,nofollow"><title>' . h($t) . ' · Web Cadangan MPOK NINI</title><style>'
    . 'body{margin:0;background:#FAF7F2;color:#2b2320;font:15px/1.55 Arial,Helvetica,sans-serif}.wrap{max-width:980px;margin:0 auto;padding:24px 18px 60px}'
    . 'header.top{background:#fff;border-bottom:1px solid #eadfcd}header.top .wrap{padding:14px 18px;display:flex;justify-content:space-between;align-items:center}'
    . '.brand{font-weight:700;color:#59231E;letter-spacing:.04em}.brand small{display:block;font-weight:400;color:#8a6a63;letter-spacing:0;font-size:12px}'
    . 'h1{color:#59231E;font-size:24px;margin:8px 0 16px}h2{color:#59231E;font-size:18px;margin:28px 0 10px}'
    . '.grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:12px}.card{background:#fff;border:1px solid #eadfcd;border-radius:10px;padding:14px 16px}'
    . '.card b{display:block;font-size:22px;color:#59231E}.card span{color:#8a6a63;font-size:13px}'
    . '.pill{display:inline-block;padding:3px 10px;border-radius:20px;font-size:12px;font-weight:700}.siaga{background:#eef4ee;color:#2e6b34}.aktif{background:#fdecea;color:#a12a1f}'
    . 'table{width:100%;border-collapse:collapse;background:#fff;border:1px solid #eadfcd;border-radius:10px;overflow:hidden;font-size:14px}th,td{padding:9px 10px;border-bottom:1px solid #f0e8da;text-align:left;vertical-align:top}th{background:#F7F1E6;color:#59231E}'
    . '.btn{display:inline-block;background:#59231E;color:#fff;border:0;border-radius:8px;padding:10px 16px;font:600 14px Arial;cursor:pointer;text-decoration:none}.btn.ghost{background:#fff;color:#59231E;border:1px solid #59231E}.btn.red{background:#a12a1f}'
    . 'input[type=password],input[type=text]{padding:10px 12px;border:1px solid #d8c9b2;border-radius:8px;font-size:15px;width:100%;max-width:320px;box-sizing:border-box}'
    . '.note{background:#F7F1E6;border-left:4px solid #B08D57;padding:12px 14px;border-radius:6px;margin:12px 0}.log{background:#1f1a18;color:#e9e0d2;padding:14px;border-radius:8px;white-space:pre-wrap;font-size:13px}ol li{margin-bottom:6px}a{color:#59231E}'
    . '</style></head><body><header class="top"><div class="wrap"><div class="brand">MPOK NINI · WEB CADANGAN<small>oleholehjakarta.com — salinan siaga di hosting sendiri</small></div>'
    . (is_admin() ? '<div><a href="/_cadangan/">Dashboard</a> · <a href="/_cadangan/produk">Produk</a> · <a href="/_cadangan/pesanan">Pesanan</a> · <a href="/?pratinjau=1" target="_blank">Pratinjau web</a> · <a href="/_cadangan/logout">Keluar</a></div>' : '') . '</div></header><div class="wrap">';
}
function page_foot() { echo '</div></body></html>'; }

function admin_setup() {
  $has = setting('admin_hash');
  $tok = isset($_GET['t']) ? (string)$_GET['t'] : (isset($_POST['t']) ? (string)$_POST['t'] : '');
  if ($has || !cfg('setup_token') || !hash_equals((string)cfg('setup_token'), $tok)) { header('Location: /_cadangan/'); return; }
  $err = '';
  if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $p1 = isset($_POST['p1']) ? (string)$_POST['p1'] : ''; $p2 = isset($_POST['p2']) ? (string)$_POST['p2'] : '';
    if (strlen($p1) < 10) $err = 'Password minimal 10 karakter.'; elseif ($p1 !== $p2) $err = 'Kedua password tidak sama.';
    else { set_setting('admin_hash', password_hash($p1, PASSWORD_DEFAULT)); sess_start(); session_regenerate_id(true); $_SESSION['adm'] = 1; $_SESSION['exp'] = time() + 12 * 3600; header('Location: /_cadangan/', true, 303); return; }
  }
  page_head('Buat password');
  echo '<h1>Buat password admin</h1><p>Password ini hanya untuk Abang. Simpan baik-baik; halaman ini hanya bisa dipakai sekali.</p>' . ($err ? '<p style="color:#a12a1f">' . h($err) . '</p>' : '')
    . '<form method="post"><input type="hidden" name="t" value="' . h($tok) . '"><p><input type="password" name="p1" placeholder="Password baru (min. 10 karakter)" autocomplete="new-password" required></p><p><input type="password" name="p2" placeholder="Ulangi password" autocomplete="new-password" required></p><p><button class="btn">Simpan & masuk</button></p></form>';
  page_foot();
}
function admin_login() {
  $err = '';
  if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $ip = client_ip();
    $s = db()->prepare('SELECT COUNT(*) FROM cj_logins WHERE ip=? AND ok=0 AND created > ?'); $s->execute(array($ip, date('Y-m-d H:i:s', time() - 900)));
    if ($s->fetchColumn() >= 8) $err = 'Terlalu banyak percobaan. Coba lagi 15 menit lagi.';
    else {
      $hash = setting('admin_hash'); $ok = $hash && password_verify(isset($_POST['p']) ? (string)$_POST['p'] : '', $hash);
      db()->prepare('INSERT INTO cj_logins (ip,ok,created) VALUES (?,?,?)')->execute(array($ip, $ok ? 1 : 0, now()));
      if ($ok) { sess_start(); session_regenerate_id(true); $_SESSION['adm'] = 1; $_SESSION['exp'] = time() + 12 * 3600; header('Location: /_cadangan/', true, 303); return; }
      sleep(1); $err = 'Password salah.';
    }
  }
  page_head('Masuk');
  echo '<h1>Masuk</h1>' . (setting('admin_hash') ? '' : '<p class="note">Password admin belum dibuat. Gunakan tautan pembuatan password yang diberikan saat pemasangan.</p>') . ($err ? '<p style="color:#a12a1f">' . h($err) . '</p>' : '')
    . '<form method="post"><p><input type="password" name="p" placeholder="Password admin" autocomplete="current-password" required autofocus></p><p><button class="btn">Masuk</button></p></form>';
  page_foot();
}
function admin_dash() {
  $mode = setting('mode', 'siaga'); $ix = snap_index(); $c = csrf();
  $logs = db()->query('SELECT * FROM cj_sync ORDER BY id DESC LIMIT 8')->fetchAll();
  $oc = db()->query('SELECT COUNT(*) FROM cj_orders')->fetchColumn();
  $mcount = count(media_map_load());
  $size = 0; foreach (new RecursiveIteratorIterator(new RecursiveDirectoryIterator(media_dir(), FilesystemIterator::SKIP_DOTS)) as $f) $size += $f->getSize();
  page_head('Dashboard');
  echo '<h1>Dashboard web cadangan</h1>';
  echo '<p>Status: <span class="pill ' . h($mode) . '">' . ($mode === 'aktif' ? 'AKTIF — melayani pengunjung' : 'SIAGA — tersembunyi, pengunjung diarahkan ke web utama') . '</span></p>';
  echo '<div class="grid"><div class="card"><b>' . ($ix ? h(date('d M Y H:i', strtotime($ix['generated']))) : '—') . '</b><span>Salinan terakhir</span></div>'
    . '<div class="card"><b>' . ($ix ? (int)$ix['count_pages'] : 0) . '</b><span>Halaman tersalin</span></div>'
    . '<div class="card"><b>' . ($ix ? (int)$ix['count_entries'] : 0) . '</b><span>Produk & artikel</span></div>'
    . '<div class="card"><b>' . $mcount . '</b><span>Foto & aset (' . round($size / 1048576, 1) . ' MB)</span></div>'
    . '<div class="card"><b>' . (int)$oc . '</b><span>Pesanan tercatat di sini</span></div></div>';
  echo '<h2>Sinkron</h2><p>Salinan diperbarui otomatis tiap malam. Kalau web utama sedang bermasalah, sinkron otomatis menolak menimpa salinan yang bagus.</p>'
    . '<form method="post" style="display:inline"><input type="hidden" name="csrf" value="' . h($c) . '"><input type="hidden" name="a" value="sync"><button class="btn">Sinkron sekarang</button></form> '
    . '<a class="btn ghost" href="/?pratinjau=1" target="_blank">Lihat pratinjau web</a>';
  echo '<table style="margin-top:14px"><tr><th>Mulai</th><th>Status</th><th>Halaman</th><th>Posting</th><th>Foto baru</th><th>Catatan</th></tr>';
  foreach ($logs as $l) echo '<tr><td>' . h($l['started']) . '</td><td>' . h($l['status']) . '</td><td>' . h($l['pages']) . '</td><td>' . h($l['entries']) . '</td><td>' . h($l['media_new']) . '</td><td>' . h($l['note']) . '</td></tr>';
  echo '</table>';
  echo '<h2>Mode Darurat</h2>';
  if ($mode !== 'aktif') {
    echo '<div class="note"><b>Pakai hanya kalau web Blogger benar-benar tidak bisa diakses.</b><ol>'
      . '<li>Ketik <b>AKTIFKAN</b> lalu tekan tombol di bawah. Web cadangan langsung tampil di <b>oleholehjakarta.co.id</b>.</li>'
      . '<li>Di cPanel Niagahoster: tambahkan domain <b>oleholehjakarta.com</b> sebagai alias/addon dengan folder yang sama (<code>public_html/oleholehjakarta.co.id</code>).</li>'
      . '<li>Di Exabytes: ubah DNS oleholehjakarta.com — A record <code>@</code> dan <code>www</code> ke <b>' . h(cfg('server_ip', '45.90.230.40')) . '</b> (hapus CNAME ghs.google.com).</li>'
      . '<li>Tunggu 1–4 jam sampai DNS menyebar, lalu jalankan SSL (AutoSSL) di cPanel. Alamat halaman sama persis, jadi peringkat Google tetap aman.</li></ol></div>'
      . '<form method="post"><input type="hidden" name="csrf" value="' . h($c) . '"><input type="hidden" name="a" value="aktif"><p><input type="text" name="confirm" placeholder="Ketik AKTIFKAN" autocomplete="off"></p><p><button class="btn red">Aktifkan web cadangan</button></p></form>';
  } else {
    echo '<p>Web cadangan sedang melayani pengunjung sejak ' . h(setting('mode_changed')) . '.</p><form method="post"><input type="hidden" name="csrf" value="' . h($c) . '"><input type="hidden" name="a" value="siaga"><button class="btn ghost">Kembali ke mode siaga</button></form>';
  }
  echo '<h2>Jadwal otomatis</h2><p class="note">Perintah cron: <code>' . h((defined('PHP_BINDIR') ? PHP_BINDIR . '/php' : 'php') . ' ' . CJ_DIR . '/sync.php') . '</code><br>PHP ' . h(PHP_VERSION) . '</p>';
  page_foot();
}
function admin_orders() {
  $rows = db()->query('SELECT * FROM cj_orders ORDER BY id DESC LIMIT 200')->fetchAll();
  page_head('Pesanan');
  echo '<h1>Pesanan yang tercatat di web cadangan</h1><p>Pesanan dari web cadangan dicatat di sini dan juga diteruskan ke Google Sheet selama Sheet masih bisa dihubungi.</p>';
  echo '<table><tr><th>Waktu</th><th>Invoice</th><th>Jenis</th><th>Nama / WA</th><th>Total</th><th>Detail</th><th>Sheet</th></tr>';
  foreach ($rows as $r) { $d = json_decode($r['data'], true) ?: array();
    echo '<tr><td>' . h($r['created']) . '</td><td>' . h($r['invoice']) . '</td><td>' . h($r['jenis']) . '</td><td>' . h($r['nama']) . '<br>' . h($r['wa']) . '</td><td>Rp' . number_format((int)$r['total'], 0, ',', '.') . '</td><td style="white-space:pre-wrap;font-size:13px">' . h(isset($d['detail']) ? $d['detail'] : '') . (isset($d['alamat']) ? "\n" . h($d['alamat']) : '') . '</td><td>' . ($r['forwarded'] ? 'terkirim' : '—') . '</td></tr>'; }
  if (!$rows) echo '<tr><td colspan="7">Belum ada pesanan.</td></tr>';
  echo '</table>'; page_foot();
}
