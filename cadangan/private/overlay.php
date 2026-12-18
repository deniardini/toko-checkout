<?php
/*
 * Lapisan data milik sendiri di atas salinan Blogger.
 * Baris di cj_posts = produk/artikel yang diubah, ditambah, atau dihapus dari dashboard.
 * Halaman, kartu produk, feed, dan sitemap dibangun dari salinan Blogger lalu "ditukar" isinya.
 */
require_once __DIR__ . '/lib.php';

function ov_schema() {
  $flag = data_dir() . '/.schema_posts_v1';
  if (file_exists($flag)) return;
  db()->exec("CREATE TABLE IF NOT EXISTS cj_posts (id INT AUTO_INCREMENT PRIMARY KEY, blogger_id VARCHAR(32) NULL, template_id VARCHAR(32) NULL,
    path VARCHAR(255) NOT NULL, title VARCHAR(255), content MEDIUMTEXT, labels TEXT, search_desc TEXT, status VARCHAR(16) DEFAULT 'published',
    published DATETIME, updated DATETIME, UNIQUE KEY(path), UNIQUE KEY(blogger_id)) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
  @file_put_contents($flag, date('c'));
}
function ov_rows() {
  static $rows = null; if ($rows !== null) return $rows;
  ov_schema(); $rows = array();
  foreach (db()->query('SELECT * FROM cj_posts')->fetchAll() as $r) { $r['labels'] = json_decode($r['labels'], true) ?: array(); $r['bid'] = $r['blogger_id'] ?: ov_fake_id($r['id']); $rows[] = $r; }
  return $rows;
}
function ov_reset_cache() { /* dipakai setelah simpan */ }
function ov_fake_id($id) { return '9' . str_pad((string)$id, 18, '0', STR_PAD_LEFT); }
function ov_by_path($path) { foreach (ov_rows() as $r) if ($r['path'] === $path) return $r; return null; }
function ov_by_bid($bid) { foreach (ov_rows() as $r) if ($r['bid'] === $bid) return $r; return null; }

/* ---------- Data Blogger dari salinan ---------- */
function entry_bid($e) { return preg_match('/post-(\d+)$/', $e['id']['$t'], $m) ? $m[1] : (preg_match('/page-(\d+)$/', $e['id']['$t'], $m) ? $m[1] : ''); }
function entry_path($e) { foreach ($e['link'] as $l) if ($l['rel'] === 'alternate') { $p = parse_url($l['href'], PHP_URL_PATH); return rawurldecode($p); } return ''; }
function entry_labels($e) { $t = array(); if (!empty($e['category'])) foreach ($e['category'] as $c) $t[] = $c['term']; return $t; }
function base_entries() { $f = feed_load_raw('posts'); return $f ? $f['entry'] : array(); }
function feed_load_raw($kind) { static $c = array(); if (!array_key_exists($kind, $c)) { $f = CJ_DIR . '/data/current/feed-' . $kind . '.json'; $c[$kind] = is_file($f) ? json_decode(file_get_contents($f), true) : null; } return $c[$kind]; }
function base_entry($bid) { foreach (base_entries() as $e) if (entry_bid($e) === (string)$bid) return $e; return null; }
function all_labels() { $s = array(); foreach (base_entries() as $e) foreach (entry_labels($e) as $l) $s[$l] = 1; foreach (ov_rows() as $r) foreach ($r['labels'] as $l) $s[$l] = 1; $s = array_keys($s); sort($s); return $s; }

/* ---------- Penukaran isi ---------- */
function js_esc($s) { return str_replace(array('\\', "'", '"', '/', '<', '>', '&'), array('\\\\', '\\x27', '\\x22', '\\/', '\\x3c', '\\x3e', '\\x26'), $s); }
function first_img($html) { return preg_match('~<img\b[^>]*\bsrc\s*=\s*["\']([^"\']+)~i', $html, $m) ? $m[1] : ''; }
function plain_summary($html, $n = 150) { $t = trim(preg_replace('/\s+/', ' ', html_entity_decode(strip_tags(preg_replace('~<(script|style)\b.*?</\1>~is', ' ', $html)), ENT_QUOTES, 'UTF-8'))); return mb_substr($t, 0, $n); }

// Tukar isi pos lama (dari Blogger) dengan isi baru di potongan HTML. $head=true untuk halaman utuh.
function ov_subst($html, $e0, $row, $full) {
  $c0 = $e0['content']['$t']; $t0 = $e0['title']['$t']; $b0 = entry_bid($e0); $p0 = entry_path($e0);
  $c1 = $row['content']; $t1 = $row['title']; $b1 = $row['bid']; $p1 = $row['path'];
  $img0 = first_img($c0); $img1 = first_img($c1);
  // Bagian <head> dan konfigurasi dikerjakan dulu (sebelum isi diganti).
  if ($full) {
    $hp = stripos($html, '</head>');
    if ($hp !== false) {
      $head = substr($html, 0, $hp); $rest = substr($html, $hp);
      $desc = trim((string)$row['search_desc']) !== '' ? $row['search_desc'] : plain_summary($c1);
      $d = htmlspecialchars($desc, ENT_QUOTES, 'UTF-8');
      $head = preg_replace('~(<meta\b[^>]*\b(?:name|property)\s*=\s*["\'](?:description|og:description|twitter:description)["\'][^>]*\bcontent\s*=\s*["\'])[^"\']*~i', '${1}' . str_replace('$', '\\$', $d), $head);
      $head = preg_replace('~(<meta\b[^>]*\bcontent\s*=\s*["\'])[^"\']*(["\'][^>]*\b(?:name|property)\s*=\s*["\'](?:description|og:description|twitter:description)["\'])~i', '${1}' . str_replace('$', '\\$', $d) . '${2}', $head);
      if ($img0 !== '' && $img1 !== '' && $img0 !== $img1) $head = str_replace($img0, $img1, $head);
      $html = $head . $rest;
    }
    if ($img0 !== '' && $img1 !== '' && $img0 !== $img1) $html = str_replace("'postImageUrl': '" . js_esc($img0) . "'", "'postImageUrl': '" . js_esc($img1) . "'", $html);
  }
  // Isi pos
  if ($c0 !== $c1) { $html = str_replace($c0, $c1, $html); $e0h = htmlspecialchars($c0, ENT_QUOTES, 'UTF-8'); if (strpos($html, $e0h) !== false) $html = str_replace($e0h, htmlspecialchars($c1, ENT_QUOTES, 'UTF-8'), $html); }
  // Judul (bentuk biasa, HTML, dan JavaScript)
  if ($t0 !== $t1 && $t0 !== '') {
    $pairs = array();
    $pairs[htmlspecialchars($t0, ENT_QUOTES, 'UTF-8')] = htmlspecialchars($t1, ENT_QUOTES, 'UTF-8');
    $pairs[str_replace("'", '&#39;', htmlspecialchars($t0, ENT_COMPAT, 'UTF-8'))] = str_replace("'", '&#39;', htmlspecialchars($t1, ENT_COMPAT, 'UTF-8'));
    $pairs[js_esc($t0)] = js_esc($t1);
    $pairs[$t0] = htmlspecialchars($t1, ENT_QUOTES, 'UTF-8');
    // Hanya judul utuh (tidak menyentuh judul produk lain yang diawali kata yang sama).
    uksort($pairs, function ($a, $b) { return strlen($b) - strlen($a); });
    $alt = implode('|', array_map(function ($k) { return preg_quote($k, '~'); }, array_keys($pairs)));
    $r = preg_replace_callback('~(?<![\p{L}\p{N}])(?:' . $alt . ')(?![\p{L}\p{N}]|\s[\p{L}\p{N}(])~u', function ($m) use ($pairs) { return $pairs[$m[0]]; }, $html);
    if ($r !== null) $html = $r;
  }
  // ID & alamat (untuk produk baru dari templat)
  if ($b0 !== $b1) $html = str_replace($b0, $b1, $html);
  if ($p0 !== $p1 && $p0 !== '') { $html = str_replace(array($p0, enc_key($p0)), $p1, $html); }
  return $html;
}

/* ---------- Halaman pos ---------- */
function ov_page($path, $admin) {
  $row = ov_by_path($path); if (!$row) return null;
  if ($row['status'] === 'deleted' || ($row['status'] === 'draft' && !$admin)) return array('gone' => true);
  $e0 = base_entry($row['blogger_id'] ?: $row['template_id']); if (!$e0) return null;
  $tp = snap_get(entry_path($e0)); if (!$tp) return null;
  $tp['body'] = ov_subst($tp['body'], $e0, $row, true);
  return $tp;
}

/* ---------- Kartu produk di beranda & halaman kategori ---------- */
function find_card($html, $bid, &$start = null, &$end = null) {
  $k = strpos($html, "price-coret-" . $bid . "'"); if ($k === false) $k = strpos($html, 'price-coret-' . $bid . '"'); if ($k === false) return null;
  $s = $k;
  while (true) { $s = strrpos(substr($html, 0, $s), '<div'); if ($s === false) return null; if (preg_match('~^<div\s+class\s*=\s*["\']post["\']~', substr($html, $s, 40))) break; }
  $e = div_end($html, $s); if ($e === null || $e < $k) return null;
  $start = $s; $end = $e; return substr($html, $s, $e - $s);
}
function div_end($html, $s) {
  $depth = 0; $i = $s; $n = strlen($html);
  while ($i < $n && preg_match('~<(/?)div\b~i', $html, $m, PREG_OFFSET_CAPTURE, $i)) {
    $pos = $m[0][1]; $depth += $m[1][0] === '/' ? -1 : 1; $i = $pos + 4;
    if ($depth === 0) { $gt = strpos($html, '>', $pos); return $gt === false ? null : $gt + 1; }
  }
  return null;
}
function template_card($bid) {
  static $cache = array(); if (isset($cache[$bid])) return $cache[$bid];
  $e = base_entry($bid); $keys = array('/');
  if ($e) foreach (entry_labels($e) as $l) $keys[] = '/search/label/' . $l;
  $ix = snap_index(); if ($ix) foreach (array_keys($ix['pages']) as $k) if (strpos($k, '/search/label/') === 0) $keys[] = $k;
  foreach (array_unique($keys) as $k) { $p = snap_get($k); if ($p && ($c = find_card($p['body'], $bid)) !== null) return $cache[$bid] = $c; }
  return $cache[$bid] = null;
}
function ov_cards($html, $path) {
  $rows = ov_rows(); if (!$rows) return $html;
  $label = strpos($path, '/search/label/') === 0 ? rawurldecode(substr($path, 14)) : null;
  $firstPage = $label !== null && (!isset($_SERVER['QUERY_STRING']) || $_SERVER['QUERY_STRING'] === '' || preg_match('/^max-results=\d+$/', $_SERVER['QUERY_STRING']));
  $inject = array();
  foreach ($rows as $row) {
    $bidT = $row['blogger_id'] ?: $row['template_id'];
    $e0 = base_entry($bidT); if (!$e0) continue;
    $gone = $row['status'] !== 'published';
    $inLabel = $label !== null && in_array($label, $row['labels'], true);
    if ($row['blogger_id']) {
      $s = $e = null; $card = find_card($html, $row['blogger_id'], $s, $e);
      if ($card !== null) {
        if ($gone || ($label !== null && !$inLabel)) { $html = substr($html, 0, $s) . substr($html, $e); continue; }
        $html = substr($html, 0, $s) . ov_subst($card, $e0, $row, false) . substr($html, $e); continue;
      }
    }
    if (!$gone && $inLabel && $firstPage) { $tc = template_card($bidT); if ($tc !== null) $inject[] = array($row['published'], ov_subst($tc, $e0, $row, false)); }
  }
  if ($inject) {
    usort($inject, function ($a, $b) { return strcmp($b[0], $a[0]); });
    $grid = preg_match('~<div\s+class\s*=\s*["\']product-grid["\'][^>]*>~i', $html, $m, PREG_OFFSET_CAPTURE);
    if ($grid) { $at = $m[0][1] + strlen($m[0][0]); $html = substr($html, 0, $at) . implode("\n", array_map(function ($x) { return $x[1]; }, $inject)) . substr($html, $at); }
  }
  return $html;
}

/* ---------- Feed gabungan ---------- */
function ov_entry($row) {
  $e0 = base_entry($row['blogger_id'] ?: $row['template_id']); if (!$e0) return null;
  $e = $e0; $src = rtrim(cfg('source'), '/');
  $e['title'] = array('type' => 'text', '$t' => $row['title']);
  $e['content'] = array('type' => 'html', '$t' => $row['content']);
  $cat = array(); foreach ($row['labels'] as $l) $cat[] = array('scheme' => 'http://www.blogger.com/atom/ns#', 'term' => $l); $e['category'] = $cat;
  if (!$row['blogger_id']) {
    $e['id']['$t'] = preg_replace('/post-\d+$/', 'post-' . $row['bid'], $e0['id']['$t']);
    $e['published']['$t'] = date('Y-m-d\TH:i:s.000P', strtotime($row['published']));
    $p0 = entry_path($e0);
    foreach ($e['link'] as &$l) { if (isset($l['href'])) $l['href'] = str_replace(array($src . enc_key($p0), $src . $p0), $src . enc_key($row['path']), str_replace(entry_bid($e0), $row['bid'], $l['href'])); if (isset($l['title'])) $l['title'] = $row['title']; } unset($l);
  } else {
    foreach ($e['link'] as &$l) if (isset($l['title'])) $l['title'] = $row['title']; unset($l);
  }
  $e['updated']['$t'] = date('Y-m-d\TH:i:s.000P', strtotime($row['updated']));
  $img = first_img($row['content']);
  if ($img && isset($e['media$thumbnail'])) $e['media$thumbnail']['url'] = $img;
  return $e;
}
function ov_feed($kind) {
  $f = feed_load_raw($kind); if (!$f || $kind !== 'posts') return $f;
  $rows = ov_rows(); if (!$rows) return $f;
  $byBid = array(); foreach ($rows as $r) if ($r['blogger_id']) $byBid[$r['blogger_id']] = $r;
  $out = array();
  foreach ($f['entry'] as $e) {
    $b = entry_bid($e);
    if (isset($byBid[$b])) { $r = $byBid[$b]; if ($r['status'] !== 'published') continue; $ne = ov_entry($r); if ($ne) $out[] = $ne; continue; }
    $out[] = $e;
  }
  foreach ($rows as $r) if (!$r['blogger_id'] && $r['status'] === 'published') { $ne = ov_entry($r); if ($ne) $out[] = $ne; }
  usort($out, function ($a, $b) { return strcmp($b['published']['$t'], $a['published']['$t']); });
  $f['entry'] = $out; return $f;
}

/* ---------- Sitemap ---------- */
function ov_sitemap($xml) {
  if (strpos($xml, '<urlset') === false) return $xml;
  $src = rtrim(cfg('source'), '/');
  foreach (ov_rows() as $r) {
    if ($r['status'] !== 'published') $xml = preg_replace('~<url>\s*<loc>' . preg_quote($src . enc_key($r['path']), '~') . '</loc>.*?</url>~s', '', $xml);
  }
  if (strpos($xml, '/20') !== false) { // sitemap pos (bukan halaman statis)
    $add = '';
    foreach (ov_rows() as $r) if (!$r['blogger_id'] && $r['status'] === 'published' && strpos($xml, $src . enc_key($r['path'])) === false)
      $add .= '<url><loc>' . htmlspecialchars($src . enc_key($r['path'])) . '</loc><lastmod>' . date('Y-m-d\TH:i:s\Z', strtotime($r['updated'])) . '</lastmod></url>';
    if ($add) $xml = str_replace('</urlset>', $add . '</urlset>', $xml);
  }
  return $xml;
}
