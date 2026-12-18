<?php
/* TokoBangDen — dashboard pengelola toko (/kelola). */
require_once __DIR__ . '/core.php';

function admin_route($p) {
  try { db()->query('SELECT in_menu FROM tb_categories LIMIT 1'); } catch (Exception $e) { db()->exec('ALTER TABLE tb_categories ADD in_menu TINYINT DEFAULT 0'); }
  try { db()->query('SELECT handled_by FROM tb_orders LIMIT 1'); } catch (Exception $e) { db()->exec('ALTER TABLE tb_orders ADD handled_by VARCHAR(80) NULL, ADD handled_at DATETIME NULL, ADD log TEXT NULL'); }
  try { db()->query('SELECT sold_out FROM tb_products LIMIT 1'); } catch (Exception $e) { db()->exec('ALTER TABLE tb_products ADD sold_out TINYINT DEFAULT 0'); }
  header('X-Robots-Tag: noindex, nofollow'); header('Cache-Control: no-store, private');
  $p = $p === '' ? '/' : $p;
  if ($p === '/setup') { a_setup(); return; }
  if ($p === '/keluar') { sess_start(); $_SESSION = array(); session_destroy(); header('Location: /kelola'); return; }
  users_table();
  if (!is_admin()) { a_login(); return; }
  if ($_SERVER['REQUEST_METHOD'] === 'POST' && !csrf_ok()) { json_out(array('ok' => false, 'msg' => 'Sesi kedaluwarsa. Muat ulang halaman.'), 400); return; }
  if (adm_role() === 'cs') {
    if ($p === '/') { header('Location: /kelola/pesanan'); return; }
    if (!in_array($p, array('/pesanan', '/pesanan/status', '/pesanan/csv', '/produk', '/produk/stok', '/akun'), true)) { http_response_code(403); if ($_SERVER['REQUEST_METHOD'] === 'POST') { json_out(array('ok' => false, 'msg' => 'Akun CS tidak punya akses ke bagian ini.'), 403); return; } a_head('Tidak ada akses'); echo '<h1>Tidak ada akses</h1><p class="muted">Akun CS hanya bisa membuka Pesanan dan stok Produk. Minta pemilik toko bila perlu akses lain.</p>'; a_foot(); return; }
  }
  switch ($p) {
    case '/akun': a_account(); return;
    case '/pesanan/csv': a_orders_csv(); return;
    case '/pesanan/hapus': $in = json_decode(file_get_contents('php://input'), true) ?: array(); db()->prepare('DELETE FROM tb_orders WHERE id=?')->execute(array((int)$in['id'])); json_out(array('ok' => true)); return;
    case '/produk/salin': a_product_copy(); return;
    case '/cadangan/db': $in = json_decode(file_get_contents('php://input'), true) ?: array(); list($ok, $r) = backup_make(); json_out($ok ? array('ok' => true, 'f' => $r) : array('ok' => false, 'msg' => $r)); return;
    case '/cadangan/drive': $in = json_decode(file_get_contents('php://input'), true) ?: array();
      if (isset($in['hook'])) { $h = trim((string)$in['hook']); if ($h !== '' && !preg_match('~^https://script\.google\.com/macros/s/[A-Za-z0-9_-]+/exec$~', $h)) { json_out(array('ok' => false, 'msg' => 'Alamat penerima harus berupa link Web App Google Apps Script (…/exec).')); return; } set_setting('drive_hook', $h); if (!empty($in['secret'])) set_setting('drive_secret', preg_replace('/[^A-Za-z0-9]/', '', (string)$in['secret'])); }
      if (!empty($in['send'])) { $l = backup_list(); if (!$l || $l[0]['t'] < time() - 3600) { list($bok, $bn) = backup_make(); if (!$bok) { json_out(array('ok' => false, 'msg' => $bn)); return; } } list($ok, $m) = backup_to_drive(); json_out(array('ok' => $ok, 'msg' => $m)); return; }
      json_out(array('ok' => true)); return;
    case '/cadangan/unduh': $f = basename((string)(isset($_GET['f']) ? $_GET['f'] : '')); $path = backup_dir() . '/' . $f; if (!preg_match('/^db-\d{8}-\d{6}\.sql\.gz$/', $f) || !is_file($path)) { http_response_code(404); echo 'Tidak ada'; return; } header('Content-Type: application/gzip'); header('Content-Disposition: attachment; filename="' . slugify(setting('store_name')) . '-' . $f . '"'); header('Content-Length: ' . filesize($path)); readfile($path); return;
    case '/': a_home(); return;
    case '/pesanan': a_orders(); return;
    case '/pesanan/status': a_order_status(); return;
    case '/produk': a_products(); return;
    case '/produk/ubah': a_product_edit(); return;
    case '/produk/simpan': a_product_save(); return;
    case '/produk/hapus': a_product_delete(); return;
    case '/produk/stok': $in = json_decode(file_get_contents('php://input'), true) ?: array(); db()->prepare('UPDATE tb_products SET sold_out=?, updated=? WHERE id=?')->execute(array(empty($in['ready']) ? 1 : 0, now(), (int)$in['id'])); json_out(array('ok' => true)); return;
    case '/produk/urut': $in = json_decode(file_get_contents('php://input'), true) ?: array(); $u = db()->prepare('UPDATE tb_products SET sort=? WHERE id=?'); foreach (array_values((array)$in['order']) as $i => $pid) $u->execute(array($i + 1, (int)$pid)); json_out(array('ok' => true)); return;
    case '/produk/tayang': $in = json_decode(file_get_contents('php://input'), true) ?: array(); db()->prepare('UPDATE tb_products SET status=?, updated=? WHERE id=?')->execute(array(!empty($in['on']) ? 'published' : 'draft', now(), (int)$in['id'])); json_out(array('ok' => true)); return;
    case '/produk/pindah': $in = json_decode(file_get_contents('php://input'), true) ?: array(); db()->prepare('UPDATE tb_products SET category_id=?, updated=? WHERE id=?')->execute(array((int)$in['cat'], now(), (int)$in['id'])); json_out(array('ok' => true)); return;
    case '/halaman/urut': $in = json_decode(file_get_contents('php://input'), true) ?: array(); $u = db()->prepare('UPDATE tb_pages SET sort=? WHERE id=?'); foreach (array_values((array)$in['order']) as $i => $pid) $u->execute(array($i + 1, (int)$pid)); json_out(array('ok' => true)); return;
    case '/halaman/tayang': $in = json_decode(file_get_contents('php://input'), true) ?: array(); db()->prepare('UPDATE tb_pages SET status=?, updated=? WHERE id=?')->execute(array(!empty($in['on']) ? 'published' : 'draft', now(), (int)$in['id'])); json_out(array('ok' => true)); return;
    case '/kategori': a_categories(); return;
    case '/halaman': a_pages(); return;
    case '/halaman/ubah': a_page_edit(); return;
    case '/pengaturan': a_settings(); return;
    case '/cadangan': a_backup(); return;
    case '/menu': a_menu(); return;
    case '/tampilan': a_design(); return;
    case '/impor': require_once __DIR__ . '/import.php'; $in = json_decode(file_get_contents('php://input'), true) ?: array(); $src = isset($in['src']) ? trim($in['src']) : '';
      if (!preg_match('~^https?://[a-z0-9.-]+$~i', rtrim($src, '/'))) { json_out(array('ok' => false, 'msg' => 'Alamat tidak valid.')); return; }
      json_out(array('ok' => true, 'log' => tb_import($src))); return;
    case '/unggah': list($ok, $r) = save_upload(isset($_FILES['f']) ? $_FILES['f'] : null, isset($_POST['max']) ? max(200, min(2400, (int)$_POST['max'])) : 1600); json_out($ok ? array('ok' => true, 'url' => $r) : array('ok' => false, 'msg' => $r)); return;
  }
  http_response_code(404); a_head('Tidak ditemukan'); echo '<p>Halaman tidak ditemukan.</p>'; a_foot();
}

/* ---------------- Kerangka ---------------- */
function a_icon($k) {
  $p = array(
    '/' => 'M3 13h8V3H3v10zm0 8h8v-6H3v6zm10 0h8V11h-8v10zm0-18v6h8V3h-8z',
    '/pesanan' => 'M19 3H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V5a2 2 0 0 0-2-2zm-7 14H7v-2h5v2zm5-4H7v-2h10v2zm0-4H7V7h10v2z',
    '/produk' => 'M20 4H4v2h16V4zm1 10v-2l-1-5H4l-1 5v2h1v6h10v-6h4v6h2v-6h1zm-9 4H6v-4h6v4z',
    '/kategori' => 'M12 2 6.5 11h11L12 2zm5.5 11a4.5 4.5 0 1 0 0 9 4.5 4.5 0 0 0 0-9zM3 21.5h8v-8H3v8z',
    '/halaman' => 'M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8l-6-6zm2 16H8v-2h8v2zm0-4H8v-2h8v2zm-3-5V3.5L18.5 9H13z',
    '/tampilan' => 'M3 3h8v8H3V3zm10 0h8v5h-8V3zM3 13h8v8H3v-8zm10-3h8v11h-8V10z',
    '/menu' => 'M3 5h18v2H3V5zm0 6h18v2H3v-2zm0 6h12v2H3v-2z',
    '/akun' => 'M12 12a5 5 0 1 0 0-10 5 5 0 0 0 0 10zm0 2c-4.4 0-8 2.2-8 5v3h16v-3c0-2.8-3.6-5-8-5z',
    '/cadangan' => 'M12 2 4 5v6c0 5.25 3.4 10.2 8 11.5 4.6-1.3 8-6.25 8-11.5V5l-8-3zm-1 14.5-4-4 1.4-1.4 2.6 2.6 5.6-5.6L18 9.5l-7 7z',
    '/pengaturan' => 'M19.4 13a7.6 7.6 0 0 0 0-2l2.1-1.6-2-3.5-2.5 1a7.4 7.4 0 0 0-1.7-1L15 3h-4l-.4 2.7a7.4 7.4 0 0 0-1.7 1l-2.5-1-2 3.5L6.6 11a7.6 7.6 0 0 0 0 2l-2.1 1.6 2 3.5 2.5-1c.5.4 1.1.7 1.7 1L11 21h4l.4-2.7c.6-.3 1.2-.6 1.7-1l2.5 1 2-3.5-2.2-1.6zM13 15.5A3.5 3.5 0 1 1 13 8.5a3.5 3.5 0 0 1 0 7z');
  return '<svg viewBox="0 0 24 24" width="20" height="20" aria-hidden="true"><path fill="currentColor" d="' . (isset($p[$k]) ? $p[$k] : '') . '"/></svg>';
}
function a_head($t, $active = '') {
  header('Content-Type: text/html; charset=UTF-8');
  $menu = array('/' => 'Ringkasan', '/pesanan' => 'Pesanan', '/produk' => 'Produk', '/kategori' => 'Kategori', '/halaman' => 'Halaman & Artikel', '/tampilan' => 'Tampilan', '/menu' => 'Menu Header', '/cadangan' => 'Cadangan & Aktivasi', '/pengaturan' => 'Pengaturan');
  echo '<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="robots" content="noindex,nofollow"><title>' . h($t) . ' · Kelola ' . h(setting('store_name')) . '</title><link rel="stylesheet" href="/assets/admin.css?v=' . h(@filemtime(rtrim(cfg('docroot'), '/') . '/assets/admin.css')) . '"><script>try{if(localStorage.getItem(\'tb_adm_night\')===\'1\')document.documentElement.classList.add(\'night\')}catch(e){}</script></head><body class="' . (is_admin() ? 'adm' : '') . ($active === '/tampilan' ? ' adm-wide' : '') . '">';
  if (is_admin()) {
    $live = setting('site_mode') === 'public'; $stb = setting('site_mode') === 'standby';
    echo '<header class="a-top"><button type="button" class="a-burger" aria-label="Menu" onclick="document.body.classList.toggle(\'nav-open\')">☰</button><a class="a-brand" href="/kelola">' . (setting('logo') ? '<img src="' . h(setting('logo')) . '" alt="">' : '') . '<span>' . h(setting('store_name')) . '</span></a><span class="a-status ' . ($live ? 'live' : 'draft') . '">' . ($live ? 'Tayang' : ($stb ? 'Siaga' : 'Belum tayang')) . '</span><span class="a-sp"></span><button type="button" class="a-night" title="Mode malam / siang" onclick="var d=document.documentElement,n=d.classList.toggle(\'night\');try{localStorage.setItem(\'tb_adm_night\',n?\'1\':\'0\')}catch(e){}"><span class="mn-moon">☾</span><span class="mn-sun">☀</span><b>Mode malam</b><b class="mn-day">Mode siang</b></button><a class="btn s ghost" href="/" target="_blank">Lihat web ↗</a><a class="a-out" href="/kelola/keluar">Keluar</a></header>';
    echo '<aside class="a-side">' . (adm_role() === 'cs' ? '<div class="a-who">Masuk sebagai <b>' . h(adm_name()) . '</b> (CS)</div>' : '<a class="a-new" href="/kelola/produk/ubah">+ Produk baru</a>') . '<nav>';
    if (adm_role() === 'cs') $menu = array('/pesanan' => 'Pesanan', '/produk' => 'Stok produk', '/akun' => 'Akun saya'); else $menu['/akun'] = 'Akun & Keamanan';
    foreach ($menu as $k => $v) echo '<a href="/kelola' . ($k === '/' ? '' : $k) . '"' . ($active === $k ? ' class="on"' : '') . '>' . a_icon($k) . '<span>' . $v . '</span></a>';
    echo '</nav><div class="a-side-ft">TokoBangDen</div></aside>';
  }
  echo '<main class="a-wrap">';
}
function a_foot() { echo '</main><script>window.TB_CSRF=' . jenc(is_admin() ? csrf() : '') . ';</script><script src="/assets/admin.js?v=' . h(@filemtime(rtrim(cfg('docroot'), '/') . '/assets/admin.js')) . '"></script></body></html>'; }
function a_csrf_field() { return '<input type="hidden" name="csrf" value="' . h(csrf()) . '">'; }

/* ---------------- Masuk ---------------- */
function a_setup() {
  $tok = isset($_REQUEST['t']) ? (string)$_REQUEST['t'] : '';
  if (setting('admin_hash') || !cfg('setup_token') || !hash_equals((string)cfg('setup_token'), $tok)) { header('Location: /kelola'); return; }
  $err = '';
  if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $a = (string)$_POST['p1']; $b = (string)$_POST['p2'];
    if (strlen($a) < 10) $err = 'Password minimal 10 karakter.'; elseif ($a !== $b) $err = 'Kedua password tidak sama.';
    else { set_setting('admin_hash', password_hash($a, PASSWORD_DEFAULT)); sess_start(); session_regenerate_id(true); $_SESSION['adm'] = 1; $_SESSION['exp'] = time() + 12 * 3600; header('Location: /kelola', true, 303); return; }
  }
  a_head('Buat password'); echo '<div class="a-login"><h1>Buat password admin</h1><p>Halaman ini hanya bisa dipakai sekali.</p>' . ($err ? '<p class="err">' . h($err) . '</p>' : '') . '<form method="post"><input type="hidden" name="t" value="' . h($tok) . '"><input type="password" name="p1" placeholder="Password baru (min. 10 karakter)" autocomplete="new-password" required><input type="password" name="p2" placeholder="Ulangi password" autocomplete="new-password" required><button class="btn">Simpan & masuk</button></form></div>'; a_foot();
}
function a_login() {
  $err = ''; users_table();
  if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $s = db()->prepare('SELECT COUNT(*) FROM tb_logins WHERE ip=? AND ok=0 AND created>?'); $s->execute(array(client_ip(), date('Y-m-d H:i:s', time() - 900)));
    if ($s->fetchColumn() >= 8) $err = 'Terlalu banyak percobaan. Coba lagi 15 menit lagi.';
    else { $u = strtolower(trim((string)(isset($_POST['u']) ? $_POST['u'] : ''))); $pw = (string)$_POST['p']; $ok = false; $usr = null;
      if ($u === '' || $u === 'admin' || $u === 'pemilik') $ok = setting('admin_hash') && password_verify($pw, setting('admin_hash'));
      else { $q = db()->prepare('SELECT * FROM tb_users WHERE user=? AND active=1'); $q->execute(array($u)); $usr = $q->fetch(); $ok = $usr && password_verify($pw, $usr['hash']); }
      db()->prepare('INSERT INTO tb_logins (ip, ok, created) VALUES (?,?,?)')->execute(array(client_ip(), $ok ? 1 : 0, now()));
      if ($ok) { sess_start(); session_regenerate_id(true); $_SESSION['adm'] = 1; $_SESSION['exp'] = time() + 12 * 3600;
        if ($usr) { $_SESSION['uid'] = (int)$usr['id']; $_SESSION['role'] = $usr['role']; $_SESSION['uname'] = $usr['name']; db()->prepare('UPDATE tb_users SET last_login=? WHERE id=?')->execute(array(now(), $usr['id'])); }
        else { unset($_SESSION['uid']); $_SESSION['role'] = 'owner'; $_SESSION['uname'] = 'Pemilik'; }
        header('Location: ' . (isset($_GET['next']) && strpos($_GET['next'], '/') === 0 && strpos($_GET['next'], '//') !== 0 ? $_GET['next'] : '/kelola'), true, 303); return; }
      sleep(1); $err = 'Nama pengguna atau password salah.'; }
  }
  a_head('Masuk'); echo '<div class="a-login">' . (setting('logo') ? '<img src="' . h(setting('logo')) . '" alt="" class="a-login-logo">' : '') . '<h1>Kelola Toko</h1>' . ($err ? '<p class="err">' . h($err) . '</p>' : '') . '<form method="post"><input type="text" name="u" placeholder="Nama pengguna (kosongkan untuk pemilik)" autocomplete="username" autocapitalize="none"><input type="password" name="p" placeholder="Password" autocomplete="current-password" required autofocus><button class="btn">Masuk</button></form></div>'; a_foot();
}

/* ---------------- Ringkasan ---------------- */
function a_home() {
  $today = db()->query("SELECT COUNT(*) c, COALESCE(SUM(total),0) t FROM tb_orders WHERE kind='order' AND DATE(created)=CURDATE()")->fetch();
  $week = db()->query("SELECT COUNT(*) c, COALESCE(SUM(total),0) t FROM tb_orders WHERE kind='order' AND created >= DATE_SUB(NOW(), INTERVAL 7 DAY)")->fetch();
  $inq = db()->query("SELECT COUNT(*) FROM tb_orders WHERE kind='inquiry' AND status='baru'")->fetchColumn();
  $np = db()->query("SELECT COUNT(*) FROM tb_products WHERE status='published'")->fetchColumn();
  a_head('Ringkasan', '/');
  echo '<h1>Ringkasan</h1>';
  if (setting('site_mode') !== 'public') echo '<div class="a-note"><b>Web belum tayang untuk umum.</b> Pengunjung melihat halaman "sedang disiapkan" dan Google tidak mengindeks. Ubah di <a href="/kelola/pengaturan#tayang">Pengaturan → Status web</a> saat siap.</div>';
  echo '<div class="a-cards"><div><b>' . (int)$today['c'] . '</b><span>Pesanan hari ini · ' . rp($today['t']) . '</span></div><div><b>' . (int)$week['c'] . '</b><span>Pesanan 7 hari · ' . rp($week['t']) . '</span></div><div><b>' . (int)$inq . '</b><span>Permintaan pesanan khusus baru</span></div><div><b>' . (int)$np . '</b><span>Produk tayang</span></div></div>';
  $cnt = function ($sql) { return (int)db()->query($sql)->fetchColumn(); };
  $nophoto = 0; foreach (products('1=1') as $p) if (!$p['photo']) $nophoto++;
  $steps = array(
    array(setting('logo') && setting('store_name'), 'Identitas toko', 'Nama, logo, WhatsApp, jam buka.', '/kelola/pengaturan#toko'),
    array((bool)setting_json('outlets'), 'Lokasi & ongkir', 'Titik toko untuk hitung ongkir dan peta.', '/kelola/pengaturan#lokasi'),
    array($np > 0 && $nophoto === 0, 'Produk & foto', $nophoto ? $nophoto . ' produk belum ada fotonya.' : 'Semua produk sudah berfoto.', '/kelola/produk'),
    array($cnt("SELECT COUNT(*) FROM tb_categories") > 0, 'Kategori', 'Kelompokkan produk supaya mudah dicari.', '/kelola/kategori'),
    array(setting('home') !== '', 'Tampilan beranda', 'Atur urutan, isi, dan tampil/sembunyi tiap bagian.', '/kelola/tampilan'),
    array($cnt("SELECT COUNT(*) FROM tb_pages WHERE kind='page' AND status='published'") >= 2, 'Halaman penting', 'Tentang Kami, Cara Pesan, Kebijakan Privasi, Syarat & Ketentuan.', '/kelola/halaman'),
    array(setting('gsc_verify') !== '' && setting('ga_id') !== '', 'Kode Google', 'Search Console, Analytics, Ads, Pixel.', '/kelola/pengaturan#verifikasi'),
    array($live = setting('site_mode') === 'public', 'Tayangkan web', 'Ubah status jadi TAYANG setelah semua siap.', '/kelola/pengaturan#tayang'));
  $done = 0; foreach ($steps as $s) if ($s[0]) $done++;
  echo '<div class="a-guide"><div class="a-guide-hd"><div><h2>Panduan menyiapkan toko</h2><span class="muted">' . $done . ' dari ' . count($steps) . ' langkah selesai</span></div><div class="a-prog"><i style="width:' . round($done / count($steps) * 100) . '%"></i></div></div><ol>';
  foreach ($steps as $i => $s) echo '<li class="' . ($s[0] ? 'ok' : '') . '"><span class="n">' . ($s[0] ? '✓' : $i + 1) . '</span><span class="t"><b>' . h($s[1]) . '</b><small>' . h($s[2]) . '</small></span><a class="btn s ' . ($s[0] ? 'ghost' : '') . '" href="' . h($s[3]) . '">' . ($s[0] ? 'Ubah' : 'Atur sekarang') . '</a></li>';
  echo '</ol></div>';
  echo '<h2>Pesanan terbaru</h2>'; a_order_table(db()->query('SELECT * FROM tb_orders ORDER BY id DESC LIMIT 10')->fetchAll());
  a_foot();
}
function ord_status($s) { return in_array($s, array('dikonfirmasi', 'dibayar', 'dikirim'), true) ? 'diproses' : (in_array($s, array('baru', 'diproses', 'selesai', 'batal'), true) ? $s : 'baru'); }
function ord_migrate() { if (setting('ord_v2')) return; db()->exec("UPDATE tb_orders SET status='diproses' WHERE status IN ('dikonfirmasi','dibayar','dikirim')"); set_setting('ord_v2', '1'); }
function a_order_table($rows) {
  $L = array('baru' => 'Baru', 'diproses' => 'Diproses', 'selesai' => 'Selesai', 'batal' => 'Batal'); $store = setting('store_name');
  echo '<div class="od-list">';
  foreach ($rows as $r) { $d = json_decode($r['data'], true) ?: array(); $st = ord_status($r['status']);
    $det = $r['kind'] === 'inquiry' ? 'Pesanan khusus: ' . (isset($d['produk']) ? $d['produk'] : '') . ' · ' . (isset($d['ukuran']) ? $d['ukuran'] : '') . ' × ' . (isset($d['jumlah']) ? $d['jumlah'] : '') . "\nAcara: " . (isset($d['tanggal']) ? $d['tanggal'] : '') . ' · ' . (isset($d['alamat']) ? $d['alamat'] : '') : (isset($d['detail']) ? $d['detail'] : '') . (isset($d['alamat']) && $d['alamat'] ? "\n" . $d['alamat'] : '');
    $wa = preg_replace('/^0/', '62', preg_replace('/\D/', '', $r['wa'])); $first = trim(strtok((string)$r['nama'], ' '));
    $msg = 'Halo Kak ' . $first . ', kami dari ' . $store . ' terkait pesanan ' . $r['invoice'] . '. ';
    $stuck = $st === 'baru' && strtotime($r['created']) < time() - 86400;
    echo '<div class="od od-' . $st . '" data-id="' . (int)$r['id'] . '"><div class="od-l"><b class="od-name">' . h($r['nama'] ?: '(tanpa nama)') . '</b><small>' . h(date('d/m/Y H:i', strtotime($r['created']))) . ' · ' . h($r['invoice']) . ' · ' . h($r['kind'] === 'inquiry' ? 'Pesanan khusus' : ($r['jenis'] ?: 'Pesanan')) . '</small>'
      . (!empty($r['handled_by']) ? '<span class="od-by">Ditangani: <b>' . h($r['handled_by']) . '</b> · dibalas ' . h(ord_mins($r['created'], $r['handled_at'])) . ' setelah masuk</span>' : '')
      . ($stuck ? '<span class="od-stuck">Lebih dari 1 hari belum ditindaklanjuti</span>' : '')
      . '<details class="od-det"><summary>Lihat rincian</summary>' . ord_log_html($r) . ord_detail_html($r, $d, $det) . '</details></div>'
      . '<div class="od-m"><b>' . ($r['total'] ? rp($r['total']) : '—') . '</b><span class="od-pill">' . $L[$st] . '</span></div>'
      . '<div class="od-r">' . ($wa ? '<a class="btn s od-wa" href="https://wa.me/' . h($wa) . '?text=' . rawurlencode($msg) . '" target="_blank" rel="noopener">Chat WA</a>' : '')
      . '<span class="od-acts">';
    foreach (array('diproses' => 'Diproses', 'selesai' => 'Selesai', 'batal' => 'Batal', 'baru' => 'Jadikan Baru') as $k => $v) echo '<button type="button" class="btn s ghost" data-st="' . $k . '"' . ($k === $st || ($k === 'baru' && $st === 'baru') ? ' hidden' : '') . '>' . $v . '</button>';
    echo '</span>' . (adm_role() !== 'cs' ? '<button type="button" class="od-del" title="Hapus pesanan" data-del="1">×</button>' : '') . '</div></div>'; }
  if (!$rows) echo '<p class="muted">Belum ada pesanan.</p>';
  echo '</div>';
}
function ord_log_html($r) {
  $L = array('baru' => 'Baru', 'diproses' => 'Diproses', 'selesai' => 'Selesai', 'batal' => 'Batal'); $log = json_decode((string)(isset($r['log']) ? $r['log'] : ''), true) ?: array();
  $o = '<div class="od-hist"><span>Masuk ' . h(date('d/m H:i', strtotime($r['created']))) . '</span>';
  foreach ($log as $e) $o .= '<i>→</i><span>' . h(isset($L[$e['s']]) ? $L[$e['s']] : $e['s']) . ' oleh <b>' . h($e['by']) . '</b> ' . h(date('d/m H:i', strtotime($e['at']))) . '</span>';
  return $o . '</div>';
}
function ord_detail_html($r, $d, $det) {
  $lab = array('jenis' => 'Pengiriman', 'tanggal' => 'Tanggal kirim', 'jam' => 'Jam kirim', 'alamat' => 'Alamat', 'lokasi' => 'Titik lokasi', 'pembayaran' => 'Pembayaran', 'detail' => 'Rincian pesanan', 'subtotal' => 'Subtotal', 'diskon' => 'Diskon', 'ongkir' => 'Ongkir', 'total' => 'Total', 'referral' => 'Kode referral',
    'produk' => 'Produk', 'ukuran' => 'Ukuran', 'jumlah' => 'Jumlah', 'acara' => 'Acara', 'catatan' => 'Catatan');
  $skip = array('invoice' => 1, 'nama' => 1, 'wa' => 1, 'csrf' => 1);
  $o = '<table class="od-tbl"><tr><th>Nama</th><td>' . h($r['nama']) . '</td></tr><tr><th>WhatsApp</th><td>' . h($r['wa']) . '</td></tr>';
  $rows = array(); foreach ($lab as $k => $v) if (isset($d[$k]) && trim($d[$k]) !== '') $rows[$k] = $v;
  foreach ($d as $k => $v) if (!isset($lab[$k]) && !isset($skip[$k]) && trim((string)$v) !== '') $rows[$k] = ucfirst(str_replace(array('_', '-'), ' ', $k));
  foreach ($rows as $k => $v) {
    $val = (string)$d[$k];
    if ($k === 'lokasi') { $u = preg_match('~^https?://~', $val) ? $val : (preg_match('~^-?\d+\.\d+\s*,\s*-?\d+\.\d+$~', trim($val)) ? 'https://www.google.com/maps?q=' . rawurlencode(trim($val)) : ''); $cell = $u ? '<a href="' . h($u) . '" target="_blank" rel="noopener">Buka di Google Maps ↗</a>' : h($val); }
    elseif (in_array($k, array('subtotal', 'diskon', 'ongkir', 'total'), true) && preg_match('/^\d+$/', $val)) $cell = rp((int)$val);
    else $cell = nl2br(h($val));
    $o .= '<tr><th>' . h($v) . '</th><td>' . $cell . '</td></tr>';
  }
  if (!$rows && $det) $o .= '<tr><th>Rincian</th><td>' . nl2br(h($det)) . '</td></tr>';
  return $o . '</table>';
}
function ord_where($f, $qs) { $w = array(); $a = array(); if ($f) { $w[] = 'status=?'; $a[] = $f; } if ($qs !== '') { $w[] = '(nama LIKE ? OR wa LIKE ? OR invoice LIKE ?)'; $l = '%' . $qs . '%'; $dg = preg_replace('/\D/', '', $qs); array_push($a, $l, $dg !== '' && strlen($dg) >= 4 ? '%' . ltrim(preg_replace('/^62/', '', $dg), '0') . '%' : $l, $l); } return array($w ? ' WHERE ' . implode(' AND ', $w) : '', $a); }
function a_orders_csv() {
  $f = isset($_GET['s']) && in_array($_GET['s'], array('baru', 'diproses', 'selesai', 'batal'), true) ? $_GET['s'] : ''; $qs = trim((string)(isset($_GET['q']) ? $_GET['q'] : ''));
  list($w, $a) = ord_where($f, $qs); $q = db()->prepare('SELECT * FROM tb_orders' . $w . ' ORDER BY id DESC'); $q->execute($a);
  header('Content-Type: text/csv; charset=UTF-8'); header('Content-Disposition: attachment; filename="pesanan-' . slugify(setting('store_name')) . '-' . date('Ymd-Hi') . '.csv"');
  $o = fopen('php://output', 'w'); fwrite($o, "\xEF\xBB\xBF");
  $cols = array('created' => 'Waktu', 'invoice' => 'Invoice', 'status' => 'Status', 'nama' => 'Nama', 'wa' => 'WhatsApp', 'jenis' => 'Pengiriman', 'tanggal' => 'Tanggal kirim', 'jam' => 'Jam kirim', 'alamat' => 'Alamat', 'lokasi' => 'Titik lokasi', 'pembayaran' => 'Pembayaran', 'detail' => 'Rincian', 'subtotal' => 'Subtotal', 'diskon' => 'Diskon', 'ongkir' => 'Ongkir', 'total' => 'Total', 'referral' => 'Referral', 'catatan' => 'Catatan');
  fputcsv($o, array_values($cols), ';');
  while ($r = $q->fetch()) { $d = json_decode($r['data'], true) ?: array(); $row = array();
    foreach ($cols as $k => $v) { if ($k === 'created') $x = date('d/m/Y H:i', strtotime($r['created'])); elseif ($k === 'status') $x = ucfirst(ord_status($r['status'])); elseif (in_array($k, array('invoice', 'nama', 'wa'), true)) $x = $r[$k]; elseif ($k === 'total') $x = (int)$r['total']; elseif ($k === 'jenis') $x = $r['kind'] === 'inquiry' ? 'Pesanan khusus' : $r['jenis']; else $x = isset($d[$k]) ? $d[$k] : ''; if ($k === 'wa') $x = "'" . $x; $row[] = $x; }
    fputcsv($o, $row, ';'); }
  fclose($o);
}
function ord_perf_html() {
  $m = isset($_GET['m']) && preg_match('/^\d{4}-\d{2}$/', $_GET['m']) ? $_GET['m'] : date('Y-m'); $from = $m . '-01'; $to = date('Y-m-01', strtotime($from . ' +1 month'));
  $q = db()->prepare('SELECT status, total, created, handled_by, handled_at FROM tb_orders WHERE created >= ? AND created < ?'); $q->execute(array($from, $to));
  $P = array(); $un = 0;
  foreach ($q->fetchAll() as $r) { $st = ord_status($r['status']); if (!$r['handled_by']) { if ($st === 'baru') $un++; continue; }
    $k = $r['handled_by']; if (!isset($P[$k])) $P[$k] = array('n' => 0, 'selesai' => 0, 'batal' => 0, 'omzet' => 0, 'rt' => array());
    $P[$k]['n']++; if ($st === 'selesai') { $P[$k]['selesai']++; $P[$k]['omzet'] += (int)$r['total']; } if ($st === 'batal') $P[$k]['batal']++;
    if ($r['handled_at']) $P[$k]['rt'][] = max(0, (strtotime($r['handled_at']) - strtotime($r['created'])) / 60); }
  $mn = array('', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember');
  $prev = date('Y-m', strtotime($from . ' -1 month')); $next = date('Y-m', strtotime($from . ' +1 month'));
  $o = '<details class="od-perf"' . (isset($_GET['m']) ? ' open' : '') . '><summary><b>Kinerja CS</b> · ' . $mn[(int)substr($m, 5)] . ' ' . substr($m, 0, 4) . '</summary>';
  $o .= '<div class="od-perf-nav"><a href="/kelola/pesanan?m=' . $prev . '">← Bulan sebelumnya</a>' . ($m < date('Y-m') ? '<a href="/kelola/pesanan?m=' . $next . '">Bulan berikutnya →</a>' : '') . '</div>';
  if (!$P) $o .= '<p class="muted">Belum ada pesanan yang ditangani bulan ini. Pesanan tercatat atas nama CS yang pertama menekan <b>Chat WA</b> atau <b>Diproses</b>.</p>';
  else { uasort($P, function ($a, $b) { return $b['n'] - $a['n']; });
    $o .= '<table class="od-perf-t"><tr><th>CS</th><th>Ditangani</th><th>Selesai</th><th>Batal</th><th>Omzet selesai</th><th>Waktu balas (tengah)</th></tr>';
    foreach ($P as $k => $v) { sort($v['rt']); $md = $v['rt'] ? $v['rt'][(int)floor((count($v['rt']) - 1) / 2)] : null;
      $o .= '<tr><td><b>' . h($k) . '</b></td><td>' . $v['n'] . '</td><td>' . $v['selesai'] . ' <small>(' . ($v['n'] ? round($v['selesai'] / $v['n'] * 100) : 0) . '%)</small></td><td>' . $v['batal'] . '</td><td>' . rp($v['omzet']) . '</td><td>' . ($md === null ? '—' : h(ord_mins('2000-01-01 00:00:00', date('Y-m-d H:i:s', strtotime('2000-01-01 00:00:00') + (int)round($md * 60))))) . '</td></tr>'; }
    $o .= '</table>'; }
  if ($un) $o .= '<p class="od-stuck" style="display:inline-block;margin-top:8px">' . $un . ' pesanan bulan ini belum ditangani siapa pun</p>';
  return $o . '<p class="muted" style="margin:8px 0 0">Waktu balas = jarak dari pesanan masuk sampai CS pertama menekan Chat WA/Diproses (nilai tengah, supaya pesanan malam hari tidak merusak rata-rata).</p></details>';
}
function a_orders() {
  ord_migrate();
  $f = isset($_GET['s']) && in_array($_GET['s'], array('baru', 'diproses', 'selesai', 'batal'), true) ? $_GET['s'] : '';
  $cnt = array('baru' => 0, 'diproses' => 0, 'selesai' => 0, 'batal' => 0); foreach (db()->query('SELECT status, COUNT(*) n FROM tb_orders GROUP BY status') as $r) $cnt[ord_status($r['status'])] += (int)$r['n'];
  $m = db()->query("SELECT COUNT(*) n, COALESCE(SUM(total),0) t FROM tb_orders WHERE status='selesai' AND created >= '" . date('Y-m-01') . "'")->fetch();
  a_head('Pesanan', '/pesanan');
  echo '<h1>Pesanan</h1><p class="muted" style="margin-top:-8px">Pesanan tercatat otomatis saat pembeli menekan "Pesan". Follow-up tetap di WhatsApp; di sini cukup satu klik: <b>Diproses</b> saat CS sudah membalas, <b>Selesai</b> saat sudah dibayar/diterima, <b>Batal</b> bila tidak jadi.</p>';
  echo '<div class="od-sum"><div><small>Bulan ini selesai</small><b>' . (int)$m['n'] . ' pesanan</b><span>' . rp((int)$m['t']) . '</span></div><div class="od-sum-b"><small>Baru (perlu dibalas)</small><b>' . $cnt['baru'] . '</b></div><div><small>Diproses</small><b>' . $cnt['diproses'] . '</b></div><div><small>Selesai (semua)</small><b>' . $cnt['selesai'] . '</b></div><div><small>Batal</small><b>' . $cnt['batal'] . '</b></div></div>';
  if (adm_role() !== 'cs') echo ord_perf_html();
  echo '<nav class="od-tabs"><a href="/kelola/pesanan"' . ($f === '' ? ' class="on"' : '') . '>Semua</a>';
  foreach (array('baru' => 'Baru', 'diproses' => 'Diproses', 'selesai' => 'Selesai', 'batal' => 'Batal') as $k => $v) echo '<a href="/kelola/pesanan?s=' . $k . '"' . ($f === $k ? ' class="on"' : '') . '>' . $v . ' <span>' . $cnt[$k] . '</span></a>';
  echo '</nav>';
  $qs = trim((string)(isset($_GET['q']) ? $_GET['q'] : ''));
  echo '<form class="od-find" method="get" action="/kelola/pesanan">' . ($f ? '<input type="hidden" name="s" value="' . h($f) . '">' : '') . '<input type="search" name="q" value="' . h($qs) . '" placeholder="Cari nama, nomor WA, atau invoice…"><button class="btn s ghost">Cari</button><a class="btn s ghost" href="/kelola/pesanan/csv?' . h(http_build_query(array('s' => $f, 'q' => $qs))) . '">⬇ Unduh Excel (CSV)</a></form>';
  list($w, $a) = ord_where($f, $qs); $q = db()->prepare('SELECT * FROM tb_orders' . $w . ' ORDER BY id DESC LIMIT 300'); $q->execute($a); $rows = $q->fetchAll();
  if ($qs) echo '<p class="muted">' . count($rows) . ' pesanan cocok dengan "' . h($qs) . '" · <a href="/kelola/pesanan' . ($f ? '?s=' . $f : '') . '">hapus pencarian</a></p>';
  a_order_table($rows); a_foot();
}
function a_order_status() {
  $st = (string)$_POST['status']; $id = (int)$_POST['id']; $ok = in_array($st, array('baru', 'diproses', 'selesai', 'batal'), true);
  if (!$ok) { json_out(array('ok' => false)); return; }
  $q = db()->prepare('SELECT status, handled_by, log FROM tb_orders WHERE id=?'); $q->execute(array($id)); $o = $q->fetch(); if (!$o) { json_out(array('ok' => false)); return; }
  $who = adm_name(); $log = json_decode((string)$o['log'], true) ?: array(); if (ord_status($o['status']) !== $st) $log[] = array('s' => $st, 'by' => $who, 'at' => now());
  if (!$o['handled_by'] && $st !== 'baru') db()->prepare('UPDATE tb_orders SET status=?, log=?, handled_by=?, handled_at=? WHERE id=?')->execute(array($st, jenc($log), $who, now(), $id));
  else db()->prepare('UPDATE tb_orders SET status=?, log=? WHERE id=?')->execute(array($st, jenc($log), $id));
  json_out(array('ok' => true, 'by' => $o['handled_by'] ?: ($st !== 'baru' ? $who : '')));
}
function ord_mins($a, $b) { $m = max(0, (int)round((strtotime($b) - strtotime($a)) / 60)); return $m < 60 ? $m . ' menit' : ($m < 1440 ? floor($m / 60) . ' jam ' . ($m % 60 ? $m % 60 . ' menit' : '') : floor($m / 1440) . ' hari'); }

/* ---------------- Produk ---------------- */
function sync_note($what) {
  if (setting('sync_auto') !== '1' || !setting('sync_src')) return '';
  if ($what === 'halaman' && setting('sync_scope', 'all') !== 'all') return '';
  $src = preg_replace('~^https?://(www\.)?~', '', rtrim(setting('sync_src'), '/'));
  if (setting('site_mode') === 'public') return '<div class="sync-note on">Web cadangan sedang <b>AKTIF</b> — sinkron otomatis dari ' . h($src) . ' <b>dijeda</b>. Perubahan ' . $what . ' di sini aman dan tidak akan ditimpa.</div>';
  return '<div class="sync-note">' . ucfirst($what) . ' di web ini <b>disamakan otomatis dengan ' . h($src) . ' secara berkala</b> (atur di Cadangan &amp; Aktivasi). Ubah ' . $what . ' di Blogger, jangan di sini — perubahan di sini akan tertimpa. Status stok (Ready/Habis) juga ikut Blogger. Urutan tampil & Best Seller tetap mengikuti dashboard ini.</div>';
}
function a_products() {
  $cats = array(); foreach (categories() as $c) $cats[] = array('id' => (int)$c['id'], 'name' => $c['name'], 'slug' => $c['slug']);
  $rows = array(); foreach (products('1=1', array(), 'sort, id') as $p) $rows[] = array('id' => (int)$p['id'], 'name' => $p['name'], 'slug' => $p['slug'], 'cat' => (int)$p['category_id'], 'photo' => $p['photo'], 'pmin' => (int)$p['price_min'], 'pmax' => (int)$p['price_max'], 'nvar' => count($p['variants']), 'feat' => (int)$p['featured'], 'form' => $p['mode'] === 'form' ? 1 : 0, 'ready' => empty($p['sold_out']) ? 1 : 0, 'pub' => $p['status'] === 'published' ? 1 : 0);
  a_head('Produk', '/produk');
  echo '<div class="a-bar"><h1>' . (adm_role() === 'cs' ? 'Stok produk' : 'Produk') . '</h1>' . (adm_role() === 'cs' ? '' : '<a class="btn" href="/kelola/produk/ubah">+ Produk baru</a>') . '</div>';
  echo sync_note('produk');
  echo '<div class="pg-tools"><input type="search" id="pgq" placeholder="Cari produk…"><button type="button" class="btn s ghost" id="pgall">Buka semua</button></div>';
  echo '<p class="muted" style="margin:-4px 0 12px">Produk dikelompokkan per kategori. Klik nama kategori untuk membuka. Seret ⠿ atau ↑↓ untuk urutan tampil di web. Saklar <b>Stok</b> = Ready/Habis, saklar <b>Tayang</b> = tampil/draf.</p>';
  echo '<div id="pgroups" data-role="' . h(adm_role()) . '" data-cats="' . h(jenc($cats)) . '" data-prods="' . h(jenc($rows)) . '"></div>'; a_foot();
}
function a_product_copy() {
  $in = json_decode(file_get_contents('php://input'), true) ?: array(); $q = db()->prepare('SELECT * FROM tb_products WHERE id=?'); $q->execute(array((int)$in['id'])); $p = $q->fetch();
  if (!$p) { json_out(array('ok' => false, 'msg' => 'Produk tidak ditemukan.')); return; }
  unset($p['id']); $p['name'] = $p['name'] . ' (salinan)'; $base = slugify($p['name']); $slug = $base; $n = 2; while (product_by_slug($slug)) $slug = $base . '-' . $n++;
  $p['slug'] = $slug; $p['status'] = 'draft'; $p['featured'] = 0; $p['sort'] = (int)$p['sort'] + 1; if (array_key_exists('created', $p)) $p['created'] = now(); if (array_key_exists('updated', $p)) $p['updated'] = now();
  db()->prepare('INSERT INTO tb_products (' . implode(',', array_keys($p)) . ') VALUES (' . implode(',', array_fill(0, count($p), '?')) . ')')->execute(array_values($p));
  json_out(array('ok' => true, 'id' => (int)db()->lastInsertId()));
}
function a_product_edit() {
  $p = isset($_GET['id']) ? product_by_id($_GET['id']) : null;
  if (!$p) $p = array('id' => 0, 'slug' => '', 'name' => '', 'category_id' => !empty($_GET['cat']) ? (int)$_GET['cat'] : (categories() ? categories()[0]['id'] : 0), 'tagline' => '', 'description' => '', 'photos' => array(), 'variants' => array(array('name' => '', 'price' => 0)), 'min_qty' => 1, 'mode' => 'cart', 'badge' => '', 'featured' => 0, 'status' => 'published', 'sort' => 0, 'shelf_life' => '', 'seo_title' => '', 'seo_desc' => '');
  a_head($p['id'] ? 'Ubah produk' : 'Produk baru', '/produk');
  echo '<div class="a-bar"><h1>' . ($p['id'] ? 'Ubah: ' . h($p['name']) : 'Produk baru') . '</h1>' . ($p['id'] ? '<a class="btn ghost" href="/produk/' . h($p['slug']) . '" target="_blank">Lihat di web ↗</a>' : '') . '</div>';
  echo sync_note('produk');
  echo '<form id="pform" class="a-form" data-kind="product"><input type="hidden" name="id" value="' . (int)$p['id'] . '">';
  echo '<div class="g2"><label>Nama produk<input name="name" value="' . h($p['name']) . '" required></label><label>Kategori<select name="category_id">';
  foreach (categories() as $c) echo '<option value="' . (int)$c['id'] . '"' . ((int)$c['id'] === (int)$p['category_id'] ? ' selected' : '') . '>' . h($c['name']) . '</option>';
  echo '</select></label></div>';
  echo '<label>Kalimat singkat (tagline)<input name="tagline" value="' . h($p['tagline']) . '" placeholder="cth: Legit, manis pas, dibuat dari gula aren asli"></label>';
  echo '<fieldset><legend>Ukuran & harga</legend><p class="muted">Satu baris = satu pilihan ukuran. <b>Harga coret</b> diisi hanya kalau sedang diskon (harga normal sebelum diskon); kosongkan kalau tidak diskon. Centang "Habis" bila stok ukuran itu saja yang kosong.</p><div id="vars" data-vars="' . h(jenc($p['variants'])) . '"></div><button type="button" class="btn s ghost" id="addvar">+ Tambah ukuran</button></fieldset>';
  echo '<fieldset><legend>Foto</legend><p class="muted">Foto pertama jadi foto utama. Geser urutan dengan tombol panah.</p><div id="photos" class="photos" data-photos="' . h(jenc($p['photos'])) . '"></div><input type="file" id="upl" accept="image/*" multiple> <span id="uplmsg" class="muted"></span></fieldset>';
  echo '<label>Deskripsi</label><div class="rte" data-name="description">' . $p['description'] . '</div>';
  echo '<div class="g3"><label>Cara pesan<select name="mode"><option value="cart"' . ($p['mode'] === 'cart' ? ' selected' : '') . '>Masuk keranjang (biasa)</option><option value="form"' . ($p['mode'] === 'form' ? ' selected' : '') . '>Formulir pesanan khusus + DP (mis. kualian)</option></select></label>'
    . '<label>Minimal beli<input type="number" name="min_qty" min="1" value="' . (int)$p['min_qty'] . '"></label><label>Tahan berapa lama<input name="shelf_life" value="' . h($p['shelf_life']) . '" placeholder="cth: ±1 bulan"></label></div>';
  echo '<div class="g3"><label>Label kecil di foto<input name="badge" value="' . h($p['badge']) . '" placeholder="cth: Terlaris"></label><label>Urutan<input type="number" name="sort" value="' . (int)$p['sort'] . '"></label><label>Status<select name="status"><option value="published"' . ($p['status'] === 'published' ? ' selected' : '') . '>Tayang</option><option value="draft"' . ($p['status'] !== 'published' ? ' selected' : '') . '>Draf (disembunyikan)</option></select></label></div>';
  echo '<div class="p-stock"><label class="sw"><input type="checkbox" name="ready" value="1"' . (empty($p['sold_out']) ? ' checked' : '') . '><i></i></label><div><b>Stok tersedia (ready)</b><small>Matikan kalau produk sedang kosong. Tombol beli otomatis berubah jadi "Stok Habis", produk tetap tampil.</small></div></div>';
  echo '<label class="chk"><input type="checkbox" name="featured" value="1"' . ($p['featured'] ? ' checked' : '') . '> Tampilkan di "Produk Pilihan" beranda</label>';
  echo '<details><summary>SEO (opsional)</summary><label>Alamat halaman<input name="slug" value="' . h($p['slug']) . '" placeholder="otomatis dari nama"></label><label>Judul di Google<input name="seo_title" value="' . h($p['seo_title']) . '" maxlength="70"></label><label>Deskripsi di Google<textarea name="seo_desc" maxlength="160" rows="2">' . h($p['seo_desc']) . '</textarea></label></details>';
  echo '<div class="a-save"><button class="btn" type="submit">Simpan</button><a class="btn ghost" href="/kelola/produk">Kembali</a>' . ($p['id'] ? '<button type="button" class="btn ghost danger" id="delprod" data-id="' . (int)$p['id'] . '">Hapus produk</button>' : '') . '<span id="msg"></span></div></form>';
  a_foot();
}
function a_product_save() {
  $in = json_decode(file_get_contents('php://input'), true) ?: array();
  $name = trim((string)$in['name']); if ($name === '') { json_out(array('ok' => false, 'msg' => 'Nama wajib diisi.')); return; }
  $vars = array(); foreach ((array)$in['variants'] as $v) { $n = trim((string)$v['name']); $pr = (int)preg_replace('/\D/', '', (string)$v['price']); if ($n === '' && !$pr) continue; $co = isset($v['coret']) ? (int)preg_replace('/\D/', '', (string)$v['coret']) : 0; $vars[] = array('name' => $n ?: 'Standar', 'price' => $pr, 'coret' => $co > $pr ? $co : 0, 'habis' => !empty($v['habis'])); }
  if (!$vars) { json_out(array('ok' => false, 'msg' => 'Isi minimal satu ukuran dan harga.')); return; }
  $photos = array_values(array_filter(array_map('strval', (array)$in['photos'])));
  $id = (int)$in['id']; $slug = slugify(trim((string)$in['slug']) !== '' ? $in['slug'] : $name);
  $s = db()->prepare('SELECT id FROM tb_products WHERE slug=? AND id<>?'); $base = $slug; $n = 2; while (true) { $s->execute(array($slug, $id)); if (!$s->fetchColumn()) break; $slug = $base . '-' . $n++; }
  $f = array('slug' => $slug, 'name' => $name, 'category_id' => (int)$in['category_id'], 'tagline' => trim((string)$in['tagline']), 'description' => (string)$in['description'], 'photos' => jenc($photos), 'variants' => jenc($vars),
    'min_qty' => max(1, (int)$in['min_qty']), 'mode' => $in['mode'] === 'form' ? 'form' : 'cart', 'badge' => trim((string)$in['badge']), 'featured' => !empty($in['featured']) ? 1 : 0, 'sold_out' => empty($in['ready']) ? 1 : 0, 'status' => $in['status'] === 'draft' ? 'draft' : 'published',
    'sort' => (int)$in['sort'], 'shelf_life' => trim((string)$in['shelf_life']), 'seo_title' => trim((string)$in['seo_title']), 'seo_desc' => trim((string)$in['seo_desc']), 'updated' => now());
  if ($id) { $set = implode(',', array_map(function ($k) { return "$k=?"; }, array_keys($f))); db()->prepare("UPDATE tb_products SET $set WHERE id=?")->execute(array_merge(array_values($f), array($id))); }
  else { $f['created'] = now(); db()->prepare('INSERT INTO tb_products (' . implode(',', array_keys($f)) . ') VALUES (' . implode(',', array_fill(0, count($f), '?')) . ')')->execute(array_values($f)); $id = (int)db()->lastInsertId(); }
  json_out(array('ok' => true, 'id' => $id, 'url' => '/produk/' . $slug));
}
function a_product_delete() { db()->prepare('DELETE FROM tb_products WHERE id=?')->execute(array((int)$_POST['id'])); json_out(array('ok' => true)); }

/* ---------------- Kategori ---------------- */
function a_categories() {
  if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $in = json_decode(file_get_contents('php://input'), true) ?: array();
    if (isset($in['order']) && is_array($in['order'])) { $u = db()->prepare('UPDATE tb_categories SET sort=? WHERE id=?'); foreach (array_values($in['order']) as $i => $cid) $u->execute(array($i + 1, (int)$cid)); json_out(array('ok' => true)); return; }
    if (isset($in['menu'])) { db()->prepare('UPDATE tb_categories SET in_menu=? WHERE id=?')->execute(array(!empty($in['on']) ? 1 : 0, (int)$in['menu'])); json_out(array('ok' => true)); return; }
    if (!empty($in['delete'])) { $c = db()->prepare('SELECT COUNT(*) FROM tb_products WHERE category_id=?'); $c->execute(array((int)$in['delete'])); if ($c->fetchColumn()) { json_out(array('ok' => false, 'msg' => 'Kategori masih berisi produk. Pindahkan produknya dulu.')); return; } db()->prepare('DELETE FROM tb_categories WHERE id=?')->execute(array((int)$in['delete'])); json_out(array('ok' => true)); return; }
    $name = trim((string)$in['name']); if ($name === '') { json_out(array('ok' => false, 'msg' => 'Nama wajib diisi.')); return; }
    $id = (int)$in['id']; $slug = slugify($in['slug'] ?: $name);
    $f = array($slug, $name, (string)$in['intro'], (string)$in['image'], (int)$in['sort'], !empty($in['in_menu']) ? 1 : 0, trim((string)$in['seo_desc']));
    if ($id) db()->prepare('UPDATE tb_categories SET slug=?, name=?, intro=?, image=?, sort=?, in_menu=?, seo_desc=? WHERE id=?')->execute(array_merge($f, array($id)));
    else db()->prepare('INSERT INTO tb_categories (slug, name, intro, image, sort, in_menu, seo_desc) VALUES (?,?,?,?,?,?,?)')->execute($f);
    json_out(array('ok' => true)); return;
  }
  $cats = categories(); $cnt = array(); foreach (db()->query('SELECT category_id, COUNT(*) n FROM tb_products GROUP BY category_id') as $r) $cnt[(int)$r['category_id']] = (int)$r['n'];
  foreach ($cats as &$c) $c['n'] = isset($cnt[(int)$c['id']]) ? $cnt[(int)$c['id']] : 0; unset($c);
  a_head('Kategori', '/kategori'); echo '<div class="a-bar"><h1>Kategori</h1><button class="btn" id="addcat">+ Kategori baru</button></div><p class="muted" style="margin:-6px 0 14px">Klik nama kategori untuk membuka isinya. Seret ⠿ atau pakai ↑↓ untuk mengatur urutan di menu. Tombol geser = tampil / sembunyi di menu atas.</p><div id="cats" data-cats="' . h(jenc($cats)) . '"></div>'; a_foot();
}

/* ---------------- Halaman ---------------- */
function a_pages() {
  $rows = array(); foreach (db()->query('SELECT id, kind, slug, title, status, in_menu, sort, published, image FROM tb_pages ORDER BY sort, published DESC, id')->fetchAll() as $pg) $rows[] = array('id' => (int)$pg['id'], 'k' => $pg['kind'], 'slug' => $pg['slug'], 't' => $pg['title'], 'pub' => $pg['status'] === 'published' ? 1 : 0, 'menu' => (int)$pg['in_menu'], 'd' => $pg['published'] ? substr($pg['published'], 0, 10) : '', 'img' => $pg['image']);
  a_head('Halaman', '/halaman');
  echo '<div class="a-bar"><h1>Halaman & Artikel</h1><span><a class="btn" href="/kelola/halaman/ubah">+ Halaman</a> <a class="btn ghost" href="/kelola/halaman/ubah?kind=article">+ Artikel</a></span></div>';
  echo sync_note('halaman & artikel');
  echo '<div class="pg-tools"><input type="search" id="hgq" placeholder="Cari judul…"></div>';
  echo '<p class="muted" style="margin:-4px 0 12px">Klik kelompok untuk membuka. <b>Halaman</b> = halaman tetap (FAQ, Kontak, Kebijakan…), urutannya bisa diseret ⠿ atau ↑↓. <b>Artikel</b> = tulisan blog, urut dari yang terbaru. Saklar = Tayang / Draf.</p>';
  echo '<div id="hgroups" data-rows="' . h(jenc($rows)) . '"></div>'; a_foot();
}
function a_page_edit() {
  if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $in = json_decode(file_get_contents('php://input'), true) ?: array();
    if (!empty($in['delete'])) { db()->prepare('DELETE FROM tb_pages WHERE id=?')->execute(array((int)$in['delete'])); json_out(array('ok' => true)); return; }
    $t = trim((string)$in['title']); if ($t === '') { json_out(array('ok' => false, 'msg' => 'Judul wajib diisi.')); return; }
    $id = (int)$in['id']; $slug = slugify($in['slug'] ?: $t); $kind = $in['kind'] === 'article' ? 'article' : 'page';
    $s = db()->prepare('SELECT id FROM tb_pages WHERE slug=? AND kind=? AND id<>?'); $s->execute(array($slug, $kind, $id)); if ($s->fetchColumn()) $slug .= '-' . substr(md5(microtime()), 0, 4);
    $img = preg_match('~<img[^>]+src="([^"]+)~', (string)$in['content'], $m) ? $m[1] : '';
    $f = array($kind, $slug, $t, (string)$in['content'], $img, trim((string)$in['seo_desc']), $in['status'] === 'draft' ? 'draft' : 'published', !empty($in['in_menu']) ? 1 : 0, (int)$in['sort'], now());
    if ($id) db()->prepare('UPDATE tb_pages SET kind=?, slug=?, title=?, content=?, image=?, seo_desc=?, status=?, in_menu=?, sort=?, updated=? WHERE id=?')->execute(array_merge($f, array($id)));
    else { db()->prepare('INSERT INTO tb_pages (kind, slug, title, content, image, seo_desc, status, in_menu, sort, updated, published) VALUES (?,?,?,?,?,?,?,?,?,?,NOW())')->execute($f); $id = (int)db()->lastInsertId(); }
    json_out(array('ok' => true, 'id' => $id, 'url' => ($kind === 'article' ? '/artikel/' : '/halaman/') . $slug)); return;
  }
  $pg = null; if (isset($_GET['id'])) { $s = db()->prepare('SELECT * FROM tb_pages WHERE id=?'); $s->execute(array((int)$_GET['id'])); $pg = $s->fetch(); }
  if (!$pg) $pg = array('id' => 0, 'kind' => isset($_GET['kind']) && $_GET['kind'] === 'article' ? 'article' : 'page', 'slug' => '', 'title' => '', 'content' => '', 'seo_desc' => '', 'status' => 'published', 'in_menu' => 0, 'sort' => 0);
  a_head($pg['id'] ? 'Ubah halaman' : 'Halaman baru', '/halaman');
  echo '<h1>' . ($pg['id'] ? 'Ubah: ' . h($pg['title']) : 'Halaman baru') . '</h1><form id="pgform" class="a-form" data-kind="page"><input type="hidden" name="id" value="' . (int)$pg['id'] . '"><input type="hidden" name="kind" value="' . h($pg['kind']) . '"><label>Judul<input name="title" value="' . h($pg['title']) . '" required></label><label>Isi</label><div class="rte" data-name="content">' . $pg['content'] . '</div>'
    . '<div class="g3"><label>Alamat<input name="slug" value="' . h($pg['slug']) . '" placeholder="otomatis"></label><label>Urutan<input type="number" name="sort" value="' . (int)$pg['sort'] . '"></label><label>Status<select name="status"><option value="published">Tayang</option><option value="draft"' . ($pg['status'] !== 'published' ? ' selected' : '') . '>Draf</option></select></label></div>'
    . '<label class="chk"><input type="checkbox" name="in_menu" value="1"' . ($pg['in_menu'] ? ' checked' : '') . '> Tampilkan di menu atas</label><label>Deskripsi di Google<textarea name="seo_desc" rows="2" maxlength="160">' . h($pg['seo_desc']) . '</textarea></label>'
    . '<div class="a-save"><button class="btn">Simpan</button><a class="btn ghost" href="/kelola/halaman">Kembali</a>' . ($pg['id'] ? '<button type="button" class="btn ghost danger" id="delpage" data-id="' . (int)$pg['id'] . '">Hapus</button>' : '') . '<span id="msg"></span></div></form>';
  a_foot();
}

/* ---------------- Tampilan (desain beranda & warna) ---------------- */
function a_menu() {
  if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $in = json_decode(file_get_contents('php://input'), true) ?: array(); $act = isset($in['act']) ? $in['act'] : '';
    $clean = function ($L) { $o = array(); foreach ((array)$L as $m) { $t = trim((string)(isset($m['t']) ? $m['t'] : '')); if ($t === '') continue; $x = array('t' => $t, 'on' => !empty($m['on']) ? 1 : 0); if (isset($m['k']) && $m['k'] === 'h') $x['k'] = 'h'; else { $x['u'] = trim((string)(isset($m['u']) ? $m['u'] : '')) ?: '/'; if (!empty($m['nw'])) $x['nw'] = 1; } $o[] = $x; } return $o; };
    if ($act === 'save') { foreach (array('pc', 'hp', 'ft') as $k) set_setting('menu_' . $k, empty($in['auto_' . $k]) ? jenc($clean($in[$k])) : ''); json_out(array('ok' => true)); return; }
    if ($act === 'import') { require_once __DIR__ . '/import.php'; $r = menu_import(setting('sync_src')); json_out($r); return; }
    json_out(array('ok' => false)); return;
  }
  require_once __DIR__ . '/theme.php';
  $auto = menu_auto(); $pc = setting_json('menu_pc'); $hp = setting_json('menu_hp'); $ft = setting_json('menu_ft');
  $data = array('pc' => $pc ?: $auto['pc'], 'hp' => $hp ?: $auto['hp'], 'ft' => $ft ?: $auto['ft'], 'auto_pc' => !$pc, 'auto_hp' => !$hp, 'auto_ft' => !$ft, 'src' => setting('sync_src'));
  a_head('Menu Header', '/menu');
  echo '<div class="a-bar"><h1>Menu Header</h1></div><p class="muted" style="margin:-6px 0 14px">Atur menu di bagian atas web. <b>Menu PC</b> = deretan menu di layar laptop/komputer. <b>Menu HP</b> = isi tombol ☰ di layar HP. <b>Link footer</b> = deretan link kecil di paling bawah web. Klik menu untuk ubah nama & tujuannya, seret ⠿ atau ↑↓ untuk urutan, saklar = tampil/sembunyi.</p>';
  echo '<div id="menued" data-m="' . h(jenc($data)) . '" data-links="' . h(jenc(a_link_choices())) . '"></div>'; a_foot();
}
function a_account() {
  users_table(); $own = adm_role() !== 'cs';
  if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $in = json_decode(file_get_contents('php://input'), true) ?: array(); $act = isset($in['act']) ? $in['act'] : '';
    if ($act === 'pass') { $old = (string)$in['old']; $nw = (string)$in['new'];
      if (strlen($nw) < 8) { json_out(array('ok' => false, 'msg' => 'Password baru minimal 8 karakter.')); return; }
      if ($own) { if (!password_verify($old, setting('admin_hash'))) { json_out(array('ok' => false, 'msg' => 'Password lama salah.')); return; } set_setting('admin_hash', password_hash($nw, PASSWORD_DEFAULT)); }
      else { $q = db()->prepare('SELECT hash FROM tb_users WHERE id=?'); $q->execute(array((int)$_SESSION['uid'])); if (!password_verify($old, (string)$q->fetchColumn())) { json_out(array('ok' => false, 'msg' => 'Password lama salah.')); return; } db()->prepare('UPDATE tb_users SET hash=? WHERE id=?')->execute(array(password_hash($nw, PASSWORD_DEFAULT), (int)$_SESSION['uid'])); }
      json_out(array('ok' => true, 'msg' => 'Password berhasil diganti.')); return; }
    if (!$own) { json_out(array('ok' => false, 'msg' => 'Tidak ada akses.'), 403); return; }
    if ($act === 'add') { $name = trim((string)$in['name']); $u = strtolower(preg_replace('/[^a-z0-9._-]/i', '', (string)$in['user'])); $pw = (string)$in['pass'];
      if ($name === '' || $u === '' || in_array($u, array('admin', 'pemilik'), true)) { json_out(array('ok' => false, 'msg' => 'Isi nama dan nama pengguna (huruf/angka, bukan "admin").')); return; }
      if (strlen($pw) < 8) { json_out(array('ok' => false, 'msg' => 'Password minimal 8 karakter.')); return; }
      $q = db()->prepare('SELECT COUNT(*) FROM tb_users WHERE user=?'); $q->execute(array($u)); if ($q->fetchColumn()) { json_out(array('ok' => false, 'msg' => 'Nama pengguna sudah dipakai.')); return; }
      db()->prepare('INSERT INTO tb_users (name, user, hash, role, active, created) VALUES (?,?,?,?,1,?)')->execute(array($name, $u, password_hash($pw, PASSWORD_DEFAULT), 'cs', now())); json_out(array('ok' => true)); return; }
    if ($act === 'active') { db()->prepare('UPDATE tb_users SET active=? WHERE id=?')->execute(array(!empty($in['on']) ? 1 : 0, (int)$in['id'])); json_out(array('ok' => true)); return; }
    if ($act === 'reset') { $pw = (string)$in['pass']; if (strlen($pw) < 8) { json_out(array('ok' => false, 'msg' => 'Password minimal 8 karakter.')); return; } db()->prepare('UPDATE tb_users SET hash=? WHERE id=?')->execute(array(password_hash($pw, PASSWORD_DEFAULT), (int)$in['id'])); json_out(array('ok' => true, 'msg' => 'Password diganti.')); return; }
    if ($act === 'del') { db()->prepare('DELETE FROM tb_users WHERE id=?')->execute(array((int)$in['id'])); json_out(array('ok' => true)); return; }
    json_out(array('ok' => false)); return;
  }
  $users = $own ? db()->query('SELECT id, name, user, role, active, last_login FROM tb_users ORDER BY id')->fetchAll() : array();
  a_head('Akun', '/akun');
  echo '<h1>' . ($own ? 'Akun & Keamanan' : 'Akun saya') . '</h1>';
  echo '<div id="acct" data-own="' . ($own ? 1 : 0) . '" data-users="' . h(jenc($users)) . '" data-me="' . h(adm_name()) . '"></div>'; a_foot();
}
function a_link_choices() {
  $L = array(array('Beranda', 'Bagian "Dodol buat siapa?"', '#mnl-pick'), array('Beranda', 'Bagian "Kirim sebagai hadiah"', '#mnl-gift'), array('Beranda', 'Bagian "Belanja per kategori"', '#mnl-kat'), array('Halaman', 'Beranda', '/'), array('Halaman', 'Semua produk', '/produk'), array('Halaman', 'Daftar artikel', '/artikel'));
  foreach (categories() as $c) $L[] = array('Kategori', $c['name'], '/kategori/' . $c['slug']);
  foreach (products('1=1') as $p) $L[] = array('Produk', $p['name'], '/produk/' . $p['slug']);
  foreach (db()->query("SELECT slug, title FROM tb_pages WHERE kind='page' ORDER BY sort, id")->fetchAll() as $pg) $L[] = array('Halaman', $pg['title'], '/halaman/' . $pg['slug']);
  return $L;
}
function a_design() {
  require_once __DIR__ . '/theme.php';
  if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $in = json_decode(file_get_contents('php://input'), true) ?: array();
    if (isset($in['reset'])) { set_setting('home', ''); json_out(array('ok' => true)); return; }
    if (isset($in['home']) && is_array($in['home'])) set_setting('home', jenc($in['home']));
    foreach (array('color_button', 'color_button_hover', 'color_button_text', 'color_primary', 'color_primary_dark', 'color_accent', 'color_gold', 'color_gold_dark', 'color_star', 'color_dark', 'color_soft', 'color_line', 'color_bg', 'color_bg2') as $k) if (isset($in[$k]) && preg_match('/^#[0-9a-fA-F]{6}$/', $in[$k])) set_setting($k, $in[$k]);
    foreach (array('logo_footer', 'og_image', 'halal_badge', 'base_css', 'skin', 'icon_style', 'font_display', 'night_mode') as $k) if (isset($in[$k])) set_setting($k, (string)$in[$k]);
    json_out(array('ok' => true)); return;
  }
  $colors = array(); foreach (array('color_button' => 'Tombol utama (Beli, Pilih, Keranjang)', 'color_button_hover' => 'Tombol utama saat disentuh', 'color_button_text' => 'Tulisan di tombol utama', 'color_primary' => 'Warna utama (judul, footer)', 'color_primary_dark' => 'Warna utama gelap', 'color_accent' => 'Warna kuning/aksen', 'color_gold' => 'Emas', 'color_gold_dark' => 'Emas gelap (judul kecil)', 'color_star' => 'Bintang', 'color_dark' => 'Teks coklat tua', 'color_soft' => 'Krem lembut', 'color_line' => 'Garis', 'color_bg' => 'Latar halaman', 'color_bg2' => 'Latar kedua') as $k => $l) $colors[] = array($k, $l, setting($k));
  $products = array_map(function ($p) { return array('slug' => $p['slug'], 'name' => $p['name'], 'variants' => array_map(function ($v) { return $v['name']; }, $p['variants'])); }, products('1=1'));
  a_head('Tampilan', '/tampilan');
  echo '<div class="a-bar"><h1>Tampilan beranda</h1></div>';
  echo '<form id="dform" class="a-form" data-home="' . h(jenc(home_cfg())) . '" data-colors="' . h(jenc($colors)) . '" data-products="' . h(jenc($products)) . '" data-icons="' . h(jenc(array_keys(tb_icons()))) . '" data-iconsvg="' . h(jenc(tb_icons())) . '" data-sections="' . h(jenc(home_sections())) . '" data-links="' . h(jenc(a_link_choices())) . '" data-order="' . h(jenc(home_order())) . '" data-extra="' . h(jenc(array('logo_footer' => setting('logo_footer'), 'og_image' => setting('og_image'), 'halal_badge' => setting('halal_badge', '1'), 'base_css' => setting('base_css', 'theme'), 'skin' => setting('skin', 'dodol'), 'icon_style' => setting('icon_style', 'line'), 'font_display' => setting('font_display'), 'night_mode' => setting('night_mode', 'off')))) . '"><div id="design"></div><div class="a-save"><button class="btn">Simpan tampilan</button><button type="button" class="btn ghost" id="dreset">Kembalikan isi bawaan</button><span id="msg"></span></div></form>';
  a_foot();
}

/* ---------------- Cadangan & Aktivasi ---------------- */
function a_backup() {
  if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $in = json_decode(file_get_contents('php://input'), true) ?: array(); $act = isset($in['act']) ? $in['act'] : '';
    if ($act === 'mode' && in_array($in['mode'], array('private', 'public', 'standby'), true)) { set_setting('site_mode', $in['mode']); json_out(array('ok' => true)); return; }
    if ($act === 'save') { foreach (array('standby_url', 'sync_src', 'sync_prefix', 'sync_auto', 'sync_scope', 'sync_every') as $k) if (isset($in[$k])) set_setting($k, trim((string)$in[$k])); if (!setting('cron_key')) set_setting('cron_key', bin2hex(random_bytes(12))); json_out(array('ok' => true)); return; }
    if ($act === 'sync') { if (!setting('sync_src')) { json_out(array('ok' => false, 'msg' => 'Isi dulu alamat web sumber.')); return; }
      if (setting('site_mode') === 'public' && empty($in['force'])) { json_out(array('ok' => false, 'ask' => 1, 'msg' => 'Web cadangan sedang AKTIF. Memperbarui dari Blogger akan menimpa harga, foto & deskripsi produk yang diubah selama mode darurat. Tetap lanjutkan?')); return; } require_once __DIR__ . '/import.php'; @set_time_limit(0);
      $log = tb_import_shop(setting('sync_src'), array('strip_prefix' => setting('sync_prefix'), 'keep_featured' => true, 'only' => setting('sync_scope', 'all'))); set_setting('sync_last', now() . ' · manual · ' . count($log) . ' item'); set_setting('sync_at', now()); json_out(array('ok' => true, 'n' => count($log), 'log' => array_slice($log, 0, 60))); return; }
    json_out(array('ok' => false)); return;
  }
  $m = setting('site_mode', 'private');
  $lab = array('standby' => array('SIAGA', 'Pengunjung otomatis dialihkan ke web utama. Web ini menunggu, isinya tetap disiapkan & diperbarui.', '#8a5a00', '#FFF1D6'), 'public' => array('AKTIF / TAYANG', 'Web ini sedang melayani pengunjung & pesanan secara langsung.', '#2e6b34', '#E3F2E5'), 'private' => array('BELUM TAYANG', 'Pengunjung melihat halaman "sedang disiapkan". Hanya admin yang bisa melihat isi web.', '#6b5a50', '#F1E8DA'));
  $L = $lab[isset($lab[$m]) ? $m : 'private'];
  $cron = setting('cron_key') ? canon_url('/cron/sync?k=' . setting('cron_key')) : '';
  a_head('Cadangan & Aktivasi', '/cadangan');
  echo '<h1>Cadangan & Aktivasi</h1><div class="bk-status" style="background:' . $L[3] . ';border-color:' . $L[2] . '33"><span class="bk-dot" style="background:' . $L[2] . '"></span><div><small>Status web sekarang</small><b style="color:' . $L[2] . '">' . $L[0] . '</b><p>' . h($L[1]) . '</p></div></div>';
  echo '<div class="bk-grid">';
  echo '<div class="bk-card' . ($m === 'standby' ? ' on' : '') . '"><b>Siaga (cadangan)</b><p>Semua pengunjung dialihkan ke web utama. Pakai ini selama web utama normal.</p><button class="btn ghost" data-mode="standby">Jadikan siaga</button></div>';
  echo '<div class="bk-card danger' . ($m === 'public' ? ' on' : '') . '"><b>Aktifkan (mode darurat)</b><p>Web ini langsung melayani pengunjung & pesanan. Pakai saat web utama bermasalah (mis. Blogger diblokir).</p><button class="btn" data-mode="public">Aktifkan sekarang</button></div>';
  echo '<div class="bk-card' . ($m === 'private' ? ' on' : '') . '"><b>Belum tayang</b><p>Untuk masa persiapan: pengunjung melihat halaman "sedang disiapkan".</p><button class="btn ghost" data-mode="private">Set belum tayang</button></div>';
  echo '</div>';
  echo '<form id="bkform" class="a-form"><h2 style="margin-top:0">Pengaturan cadangan</h2>';
  echo '<label>Web utama (tujuan pengalihan saat siaga)<input name="standby_url" value="' . h(setting('standby_url')) . '" placeholder="https://www.oleholehjakarta.com"></label>';
  echo '<label>Sumber data untuk diperbarui (web Blogger)<input name="sync_src" value="' . h(setting('sync_src')) . '" placeholder="https://www.oleholehjakarta.com"><small class="hint">Produk, harga, foto, artikel & halaman disalin dari web ini.</small></label>';
  echo '<label>Awalan nama produk yang dibuang (opsional)<input name="sync_prefix" value="' . h(setting('sync_prefix')) . '" placeholder="MPOK NINI - "></label>';
  echo '<label>Yang diperbarui<select name="sync_scope"><option value="all"' . (setting('sync_scope', 'all') === 'all' ? ' selected' : '') . '>Semua (produk, harga, foto, artikel, halaman)</option><option value="products"' . (setting('sync_scope') === 'products' ? ' selected' : '') . '>Produk & harga saja</option></select></label>';
  echo '<label class="chk"><input type="checkbox" name="sync_auto" value="1"' . (setting('sync_auto') === '1' ? ' checked' : '') . '> Perbarui otomatis</label><label>Seberapa sering<select name="sync_every">' . implode('', array_map(function ($d) { $l = array(1 => 'Setiap hari', 7 => 'Seminggu sekali', 30 => 'Sebulan sekali', 90 => '3 bulan sekali'); return '<option value="' . $d . '"' . ((int)setting('sync_every', '90') === $d ? ' selected' : '') . '>' . $l[$d] . '</option>'; }, array(1, 7, 30, 90))) . '</select><small class="hint">Berjalan pukul 02.30 WIB. Sinkron berikutnya: <b>' . h(setting('sync_at') ? date('d/m/Y', strtotime(setting('sync_at')) + max(1, (int)setting('sync_every', '90')) * 86400) : 'malam ini') . '</b>. Kalau ada perubahan harga/produk besar di Blogger, tekan <b>Perbarui sekarang</b> supaya langsung sama.</small></label><p class="muted" style="margin-top:-4px">Saat status <b>Aktifkan (mode darurat)</b>, pembaruan otomatis <b>dijeda sendiri</b> supaya perubahan yang dibuat selama darurat tidak tertimpa. Berjalan lagi saat status kembali ke Siaga.</p>';
  echo '<p class="muted">Terakhir diperbarui: <b>' . h(setting('sync_last') ?: 'belum pernah') . '</b>. Catatan: pembaruan menimpa nama, harga, foto & deskripsi produk dengan isi web sumber. Tampilan beranda, warna & pengaturan tidak ikut berubah.</p>';
  echo '<div class="a-save"><button class="btn" type="submit">Simpan pengaturan</button><button class="btn ghost" type="button" id="bksync">Perbarui sekarang dari web sumber</button><span id="msg"></span></div><pre id="bklog" class="muted" style="white-space:pre-wrap"></pre></form>';
  $bl = backup_list(); $kb = function ($n) { return $n > 1048576 ? number_format($n / 1048576, 1, ',', '.') . ' MB' : max(1, round($n / 1024)) . ' KB'; };
  echo '<div class="a-form" id="dbbk"><h2 style="margin-top:0">Salinan data (database)</h2><p class="muted">Semua data toko — pesanan, produk, kategori, halaman, pengaturan — disalin otomatis <b>setiap malam</b> di server dan disimpan <b>14 hari terakhir</b> (folder aman, tidak bisa dibuka dari web). Salinan di server ini kecil & tidak mengganggu apa pun.</p>';
  echo '<div class="bk-files">'; foreach (array_slice($bl, 0, 14) as $b) echo '<div><span>' . h(date('d/m/Y H:i', $b['t'])) . '</span><small>' . $kb($b['size']) . '</small><a class="btn s ghost" href="/kelola/cadangan/unduh?f=' . h(rawurlencode($b['f'])) . '">⬇ Unduh</a></div>';
  if (!$bl) echo '<p class="muted">Belum ada salinan. Tekan tombol di bawah untuk membuat yang pertama.</p>';
  echo '</div><div class="a-save"><button class="btn ghost" type="button" id="dbnow">Buat salinan sekarang</button><span id="dbmsg"></span></div>';
  echo '<h3 class="ac-h3">Kirim otomatis ke Google Drive</h3><p class="muted">' . (setting('drive_hook') ? 'Aktif — <b>setiap 3 bulan</b> salinan terbaru otomatis dikirim ke folder <b>Cadangan Web Toko</b> di Google Drive (disimpan 8 kiriman terakhir). Bisa juga kirim kapan saja dengan tombol di bawah. Terakhir: <b>' . h(setting('drive_last') ?: 'belum pernah') . '</b>' : 'Belum diatur. Hubungkan ke Google Drive supaya salinan juga tersimpan di luar server.') . '</p>';
  echo '<label>Alamat penerima (Google Apps Script Web App)<input id="drvhook" value="' . h(setting('drive_hook')) . '" placeholder="https://script.google.com/macros/s/…/exec"></label><div class="a-save"><button class="btn ghost" type="button" id="drvsave">Simpan</button><button class="btn" type="button" id="drvsend"' . (setting('drive_hook') ? '' : ' disabled') . '>Kirim ke Drive sekarang</button><span id="drvmsg"></span></div></div>';
  a_foot();
}

/* ---------------- Pengaturan ---------------- */
function a_settings() {
  if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $in = json_decode(file_get_contents('php://input'), true) ?: array(); $allowed = array_keys(tb_default_settings());
    foreach ($in as $k => $v) if (in_array($k, $allowed, true)) set_setting($k, is_array($v) ? jenc($v) : trim((string)$v));
    json_out(array('ok' => true)); return;
  }
  $s = settings_all(); unset($s['admin_hash']);
  a_head('Pengaturan', '/pengaturan');
  echo '<h1>Pengaturan</h1><div class="a-form"><b>Impor dari web Blogger lama</b><p class="muted">Menyalin deskripsi & foto produk, artikel, dan halaman dari web lama, sekaligus menyiapkan pengalihan alamat lama (aman untuk SEO). ' . (setting('imported') ? 'Terakhir: ' . h(setting('imported')) : '') . '</p><div style="display:flex;gap:8px;flex-wrap:wrap"><input id="impsrc" value="https://www.dodolbetawijakarta.com" style="flex:1;min-width:240px"><button type="button" class="btn" id="impbtn">Impor</button></div><pre id="implog" class="muted" style="white-space:pre-wrap"></pre></div><form id="sform" class="a-form" data-kind="settings" data-s="' . h(jenc($s)) . '"><div id="sets"></div><div class="a-save"><button class="btn">Simpan pengaturan</button><span id="msg"></span></div></form>';
  a_foot();
}
