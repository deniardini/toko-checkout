<?php
/*
 * Web Cadangan MPOK NINI Jakarta — inti aplikasi.
 * Mode "siaga": pengunjung umum & Google dialihkan 301 ke web utama (Blogger),
 *               hanya admin yang login bisa melihat salinan (noindex).
 * Mode "aktif": salinan disajikan ke semua orang (dipakai saat Blogger bermasalah).
 * Kompatibel PHP 7.2+.
 */
if (!defined('CJ_DIR')) define('CJ_DIR', __DIR__);
date_default_timezone_set('Asia/Jakarta');
$GLOBALS['CJ_CFG'] = require CJ_DIR . '/config.php';

function cfg($k, $d = null) { return isset($GLOBALS['CJ_CFG'][$k]) ? $GLOBALS['CJ_CFG'][$k] : $d; }
function data_dir($sub = '') { $d = CJ_DIR . '/data' . ($sub ? '/' . $sub : ''); if (!is_dir($d)) @mkdir($d, 0755, true); return $d; }
function media_dir() { return rtrim(cfg('docroot'), '/') . '/media'; }
function h($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }

/* ---------------- Database ---------------- */
function db($reset = false) {
  static $p = null;
  if ($reset) $p = null;
  if ($p) return $p;
  $p = new PDO('mysql:host=' . cfg('db_host', 'localhost') . ';dbname=' . cfg('db_name') . ';charset=utf8mb4', cfg('db_user'), cfg('db_pass'),
    array(PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC));
  $flag = data_dir() . '/.schema_v1';
  if (!file_exists($flag)) {
    $p->exec("CREATE TABLE IF NOT EXISTS cj_settings (k VARCHAR(64) NOT NULL PRIMARY KEY, v MEDIUMTEXT) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    $p->exec("CREATE TABLE IF NOT EXISTS cj_orders (id INT AUTO_INCREMENT PRIMARY KEY, invoice VARCHAR(40), jenis VARCHAR(80), nama VARCHAR(120), wa VARCHAR(40), total BIGINT, data MEDIUMTEXT, forwarded TINYINT DEFAULT 0, ip VARCHAR(45), created DATETIME, KEY(invoice), KEY(created)) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    $p->exec("CREATE TABLE IF NOT EXISTS cj_logins (id INT AUTO_INCREMENT PRIMARY KEY, ip VARCHAR(45), ok TINYINT, created DATETIME, KEY(ip, created)) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    $p->exec("CREATE TABLE IF NOT EXISTS cj_sync (id INT AUTO_INCREMENT PRIMARY KEY, started DATETIME, finished DATETIME, status VARCHAR(20), pages INT, entries INT, media INT, media_new INT, note TEXT) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    @file_put_contents($flag, date('c'));
  }
  return $p;
}
function setting($k, $d = null) {
  $s = db()->prepare('SELECT v FROM cj_settings WHERE k=?'); $s->execute(array($k));
  $v = $s->fetchColumn(); return $v === false ? $d : $v;
}
function set_setting($k, $v) { db()->prepare('REPLACE INTO cj_settings (k,v) VALUES (?,?)')->execute(array($k, $v)); }
function now() { return date('Y-m-d H:i:s'); }

/* ---------------- HTTP client ---------------- */
function http_get_many($urls, $conc = 6, $timeout = 30) {
  $out = array(); $queue = array_values(array_unique($urls)); $mh = curl_multi_init(); $active = array();
  $add = function ($u) use ($mh, &$active, $timeout) {
    $ch = curl_init($u);
    curl_setopt_array($ch, array(CURLOPT_RETURNTRANSFER => true, CURLOPT_FOLLOWLOCATION => true, CURLOPT_MAXREDIRS => 5,
      CURLOPT_CONNECTTIMEOUT => 15, CURLOPT_TIMEOUT => $timeout, CURLOPT_ENCODING => '',
      CURLOPT_USERAGENT => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0 Safari/537.36 MpokNiniCadangan/1.0',
      CURLOPT_HTTPHEADER => array('Accept-Language: id-ID,id;q=0.9')));
    curl_multi_add_handle($mh, $ch); $active[(int)$ch] = array($ch, $u);
  };
  while ($queue && count($active) < $conc) $add(array_shift($queue));
  do {
    curl_multi_exec($mh, $running); curl_multi_select($mh, 1.0);
    while ($info = curl_multi_info_read($mh)) {
      $ch = $info['handle']; list(, $u) = $active[(int)$ch];
      $out[$u] = array('code' => (int)curl_getinfo($ch, CURLINFO_HTTP_CODE), 'type' => (string)curl_getinfo($ch, CURLINFO_CONTENT_TYPE),
        'body' => (string)curl_multi_getcontent($ch), 'err' => curl_error($ch));
      curl_multi_remove_handle($mh, $ch); curl_close($ch); unset($active[(int)$ch]);
      if ($queue) $add(array_shift($queue));
    }
  } while ($active);
  curl_multi_close($mh);
  return $out;
}
function http_get($u, $timeout = 30) { $r = http_get_many(array($u), 1, $timeout); return $r[$u]; }

/* ---------------- Media (foto & aset) ---------------- */
function media_hosts() {
  return array('blogger.googleusercontent.com' => 'bgc', 'resources.blogblog.com' => 'bbr', 'www.blogger.com' => 'blg', 'cdn.jsdelivr.net' => 'jsd', 'down-id.img.susercontent.com' => 'shp');
}
function media_hostkey($host) {
  $m = media_hosts(); if (isset($m[$host])) return $m[$host];
  if (preg_match('/^([0-9])\.bp\.blogspot\.com$/', $host, $x)) return 'bp' . $x[1];
  if (preg_match('/^lh([0-9])\.googleusercontent\.com$/', $host, $x)) return 'lh' . $x[1];
  return null;
}
function media_host_from_key($k) {
  $m = array_flip(media_hosts()); if (isset($m[$k])) return $m[$k];
  if (preg_match('/^bp([0-9])$/', $k, $x)) return $x[1] . '.bp.blogspot.com';
  if (preg_match('/^lh([0-9])$/', $k, $x)) return 'lh' . $x[1] . '.googleusercontent.com';
  return null;
}
// Pola URL aset yang disalin ke hosting sendiri (tanpa query string).
function media_regex() {
  return '~(?:https?:)?//((?:blogger\.googleusercontent\.com|[0-9]\.bp\.blogspot\.com|lh[0-9]\.googleusercontent\.com|resources\.blogblog\.com|down-id\.img\.susercontent\.com)(?=/)|www\.blogger\.com(?=/(?:static|img)/)|cdn\.jsdelivr\.net(?=/gh/deniardini/))(/[^\s"\'<>()\\\\?#,]++)(?!\?)~';
}
function known_ext($path) { return (bool)preg_match('/\.(jpe?g|png|gif|webp|avif|svg|ico|js|css|woff2?|ttf|otf|mp4|json)$/i', $path); }
function ext_from_type($t) {
  $t = strtolower(trim(explode(';', $t)[0]));
  $m = array('image/jpeg' => 'jpg', 'image/png' => 'png', 'image/gif' => 'gif', 'image/webp' => 'webp', 'image/avif' => 'avif', 'image/svg+xml' => 'svg',
    'image/x-icon' => 'ico', 'image/vnd.microsoft.icon' => 'ico', 'application/javascript' => 'js', 'text/javascript' => 'js', 'text/css' => 'css', 'font/woff2' => 'woff2');
  return isset($m[$t]) ? $m[$t] : 'bin';
}
// URL lokal untuk URL asli (setelah tahu tipe kontennya).
function media_local($host, $path, $type = '') {
  if (strpos($path, '..') !== false) return null;
  $k = media_hostkey($host); if (!$k) return null;
  $lp = '/media/' . $k . $path;
  if (!known_ext($path)) $lp .= '.cjx.' . ext_from_type($type);
  return $lp;
}
function media_file($local) { return media_dir() . rawurldecode(substr($local, strlen('/media'))); }
function save_file($file, $body) {
  $d = dirname($file); if (!is_dir($d)) @mkdir($d, 0755, true);
  $tmp = $file . '.tmp' . getmypid(); if (@file_put_contents($tmp, $body) === false) return false; return @rename($tmp, $file);
}
function media_map_load() { $f = data_dir() . '/media-map.json'; return is_file($f) ? (json_decode(file_get_contents($f), true) ?: array()) : array(); }
function media_map_save($m) { save_file(data_dir() . '/media-map.json', json_encode($m, JSON_UNESCAPED_SLASHES)); }
// Varian ukuran penuh untuk foto Blogger, supaya selalu ada cadangan resolusi tertinggi.
function full_variant($host, $path) {
  if ($host === 'down-id.img.susercontent.com' && preg_match('~^(/file/[^/]+?)_tn$~', $path, $m)) return $m[1];
  if ($host === 'blogger.googleusercontent.com' || preg_match('/bp\.blogspot\.com$|googleusercontent\.com$/', $host)) {
    if (preg_match('~^(/img/b/[^/]+)/[^/]+/([^/]+)$~', $path, $m)) return $m[1] . '/s1600/' . $m[2];
    if (preg_match('~^(/img/a/[^=/]+)=[^/]*$~', $path, $m)) return $m[1] . '=s1600';
    if (preg_match('~^(/-[^/]+/[^/]+/[^/]+/[^/]+)/[^/]+/([^/]+)$~', $path, $m)) return $m[1] . '/s1600/' . $m[2];
  }
  return null;
}
// Kunci "foto yang sama" (abaikan ukuran) untuk cadangan bila varian ukuran tertentu belum tersimpan.
function image_key($k, $path) {
  if ($k === 'shp' && preg_match('~^/file/([^/_]+(?:-[^/_]+)*)~', $path, $m)) return 'shp:' . $m[1];
  if (preg_match('~^/img/b/([^/]+)/~', $path, $m)) return $k . ':b:' . $m[1];
  if (preg_match('~^/img/a/([^=/]+)~', $path, $m)) return $k . ':a:' . $m[1];
  if (preg_match('~^/(-[^/]+/[^/]+/[^/]+/[^/]+)/~', $path, $m)) return $k . ':o:' . $m[1];
  return null;
}
function collect_media($text, &$set) {
  if (preg_match_all(media_regex(), $text, $mm, PREG_SET_ORDER)) foreach ($mm as $m) { $m[2] = rtrim($m[2], '.'); $set[$m[1] . "\t" . $m[2]] = 1; $fv = full_variant($m[1], $m[2]); if ($fv) $set[$m[1] . "\t" . $fv] = 1; }
}
function download_media($set, &$map, &$stat) {
  $need = array();
  foreach (array_keys($set) as $hp) {
    list($host, $path) = explode("\t", $hp, 2); $orig = 'https://' . $host . $path;
    if (isset($map[$orig]) && is_file(media_file($map[$orig]))) continue;
    if (known_ext($path)) { $loc = media_local($host, $path); if ($loc && is_file(media_file($loc))) { $map[$orig] = $loc; continue; } }
    $need[] = $orig;
  }
  foreach (array_chunk($need, 40) as $chunk) {
    $res = http_get_many($chunk, 8, 60);
    foreach ($res as $u => $r) {
      if ($r['code'] !== 200 || $r['body'] === '' || strlen($r['body']) > 25 * 1048576) { $stat['media_fail']++; continue; }
      $p = parse_url($u); $loc = media_local($p['host'], $p['path'], $r['type']); if (!$loc) continue;
      if (save_file(media_file($loc), $r['body'])) { $map[$u] = $loc; $stat['media_new']++; }
    }
  }
}
function rewrite_media($text, $map) {
  return preg_replace_callback(media_regex(), function ($m) use ($map) {
    $p = rtrim($m[2], '.'); $tail = substr($m[2], strlen($p)); $u = 'https://' . $m[1] . $p; return isset($map[$u]) ? $map[$u] . $tail : $m[0];
  }, $text);
}

/* ---------------- Snapshot ---------------- */
function snap_index($gen = 'current') { static $c = array(); if (isset($c[$gen])) return $c[$gen]; $f = CJ_DIR . '/data/' . $gen . '/index.json'; return $c[$gen] = (is_file($f) ? json_decode(file_get_contents($f), true) : null); }
function snap_get($key) {
  $ix = snap_index(); if (!$ix || !isset($ix['pages'][$key])) return null;
  $e = $ix['pages'][$key]; $e['body'] = @file_get_contents(data_dir('current') . '/pages/' . $e['f']); return $e['body'] === false ? null : $e;
}
function enc_key($k) { $q = ''; if (($i = strpos($k, '?')) !== false) { $q = substr($k, $i); $k = substr($k, 0, $i); } return implode('/', array_map('rawurlencode', explode('/', $k))) . $q; }
function page_key_ok($path) {
  return (bool)preg_match('~^/($|p/[^/]+\.html$|\d{4}/\d{2}/[^/]+\.html$|search/label/[^/]+$|search$)~', $path);
}

/* ---------------- Sinkronisasi ---------------- */
function run_sync($log = null) {
  @set_time_limit(0); @ignore_user_abort(true); @ini_set('memory_limit', '512M');
  $lockf = data_dir() . '/sync.lock'; $lock = fopen($lockf, 'c');
  if (!flock($lock, LOCK_EX | LOCK_NB)) { if ($log) $log('Sinkron lain sedang berjalan.'); return array('status' => 'sibuk'); }
  $say = function ($s) use ($log) { if ($log) $log($s); };
  db()->prepare('INSERT INTO cj_sync (started,status) VALUES (?,?)')->execute(array(now(), 'berjalan'));
  $sid = db()->lastInsertId();
  $stat = array('media_new' => 0, 'media_fail' => 0);
  $src = rtrim(cfg('source'), '/'); $srcHost = parse_url($src, PHP_URL_HOST);
  $fail = function ($why) use ($sid, $say, $lock) {
    db(true)->prepare('UPDATE cj_sync SET finished=?, status=?, note=? WHERE id=?')->execute(array(now(), 'ditolak', $why, $sid));
    $say('DIBATALKAN: ' . $why . ' (salinan lama tetap dipakai)'); flock($lock, LOCK_UN); return array('status' => 'ditolak', 'note' => $why);
  };
  try {
    $prev = snap_index('current');
    // 1. Halaman: beranda + sitemap + tautan internal
    $home = http_get($src . '/');
    if ($home['code'] !== 200 || stripos($home['body'], cfg('health_marker', 'MPOK NINI')) === false) return $fail('Beranda web utama tidak normal (HTTP ' . $home['code'] . ').');
    $pages = array('/' => $home); $queue = array();
    $raw = array();
    foreach (array('/robots.txt', '/sitemap.xml', '/sitemap-pages.xml', '/favicon.ico') as $rp) $raw[$rp] = 1;
    $sm = http_get($src . '/sitemap.xml');
    if ($sm['code'] === 200) {
      if (preg_match_all('~<loc>\s*([^<\s]+)\s*</loc>~', $sm['body'], $m)) foreach ($m[1] as $loc) {
        $loc = html_entity_decode($loc); $p = parse_url($loc);
        if (isset($p['path']) && preg_match('~sitemap~', $p['path'])) { $raw[$p['path'] . (isset($p['query']) ? '?' . $p['query'] : '')] = 1; continue; }
        if (isset($p['path']) && page_key_ok(rawurldecode($p['path']))) $queue[rawurldecode($p['path'])] = 1;
      }
    }
    foreach (array_keys($raw) as $rp) if (strpos($rp, 'sitemap') !== false && $rp !== '/sitemap.xml') {
      $r = http_get($src . $rp); if ($r['code'] === 200 && preg_match_all('~<loc>\s*([^<\s]+)\s*</loc>~', $r['body'], $m)) foreach ($m[1] as $loc) { $p = parse_url(html_entity_decode($loc)); if (isset($p['path']) && page_key_ok(rawurldecode($p['path']))) $queue[rawurldecode($p['path'])] = 1; }
    }
    $linkre = '~href\s*=\s*["\']((?:https?:)?//(?:www\.)?' . preg_quote(preg_replace('/^www\./', '', $srcHost), '~') . ')?(/[^"\'#\s]*)~i';
    $seen = array('/' => 1);
    $extract = function ($html) use ($linkre, &$queue, &$seen) {
      if (preg_match_all($linkre, $html, $m)) foreach ($m[2] as $u) {
        $u = html_entity_decode($u); $p = parse_url($u); if (!isset($p['path'])) continue; $path = rawurldecode($p['path']);
        if (!page_key_ok($path)) continue;
        $q = isset($p['query']) ? $p['query'] : '';
        if ($path === '/search') { if (preg_match('/(?:^|&)katalog=1/', $q)) $q = 'katalog=1'; elseif (!preg_match('/updated-max|max-results|start=/', $q)) continue; }
        elseif (strpos($path, '/search/label/') === 0) { if (!preg_match('/updated-max|max-results|start=/', $q)) $q = ''; }
        else $q = '';
        $key = $path . ($q !== '' ? '?' . $q : '');
        if (!isset($seen[$key])) $queue[$key] = 1;
      }
    };
    $extract($home['body']);
    $maxPages = (int)cfg('max_pages', 600);
    while ($queue && count($pages) < $maxPages) {
      $batch = array(); foreach (array_keys($queue) as $k) { unset($queue[$k]); if (isset($seen[$k])) continue; $seen[$k] = 1; $batch[] = $k; if (count($batch) >= 24) break; }
      if (!$batch) break;
      $urls = array(); foreach ($batch as $k) $urls[$src . enc_key($k)] = $k;
      $say('Mengambil ' . count($batch) . ' halaman... (total ' . count($pages) . ')');
      foreach (http_get_many(array_keys($urls), 6, 40) as $u => $r) {
        $k = $urls[$u];
        if ($r['code'] === 200 && stripos($r['type'], 'html') !== false) { $pages[$k] = $r; $extract($r['body']); }
      }
    }
    // Halaman 404 bertema (untuk alamat yang tidak ada)
    $nf = http_get($src . '/cadangan-cek-404-' . substr(md5(uniqid()), 0, 6) . '.html');
    // File mentah: robots, sitemap, favicon
    $rawres = array(); foreach (array_keys($raw) as $rp) { $r = http_get($src . $rp); if ($r['code'] === 200 && $r['body'] !== '') $rawres[$rp] = $r; }
    // 2. Feed (dipakai JavaScript tema untuk katalog, produk pilihan, artikel terkait)
    $feeds = array();
    foreach (array('posts', 'pages') as $kind) {
      $entries = array(); $meta = null; $start = 1;
      for ($i = 0; $i < 20; $i++) {
        $r = http_get($src . '/feeds/' . $kind . '/default?alt=json&max-results=500&start-index=' . $start, 60);
        if ($r['code'] !== 200) { if ($kind === 'posts') return $fail('Feed posting tidak bisa diambil (HTTP ' . $r['code'] . ').'); break; }
        $j = json_decode($r['body'], true); if (!$j || !isset($j['feed'])) break;
        if (!$meta) { $meta = $j['feed']; unset($meta['entry']); }
        $e = isset($j['feed']['entry']) ? $j['feed']['entry'] : array(); $entries = array_merge($entries, $e);
        if (count($e) < 500) break; $start += 500;
      }
      $feeds[$kind] = array('meta' => $meta, 'entry' => $entries);
    }
    // 3. Pemeriksaan kesehatan: jangan timpa salinan bagus dengan hasil yang jauh berkurang
    $np = count($pages); $ne = count($feeds['posts']['entry']);
    if ($prev) {
      $pp = isset($prev['count_pages']) ? $prev['count_pages'] : 0; $pe = isset($prev['count_entries']) ? $prev['count_entries'] : 0;
      if ($pp && $np < $pp * 0.7) return $fail("Jumlah halaman turun drastis ($np dari sebelumnya $pp).");
      if ($pe && $ne < $pe * 0.7) return $fail("Jumlah posting turun drastis ($ne dari sebelumnya $pe).");
    }
    // 4. Foto & aset
    $set = array();
    foreach ($pages as $r) collect_media($r['body'], $set);
    if ($nf['code'] === 404) collect_media($nf['body'], $set);
    $feedtxt = array(); foreach ($feeds as $kind => $f) { $feedtxt[$kind] = json_encode($f, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE); collect_media($feedtxt[$kind], $set); }
    $say('Menyalin foto & aset: ' . count($set) . ' berkas...');
    $map = media_map_load(); download_media($set, $map, $stat); media_map_save($map);
    // 5. Tulis generasi baru lalu tukar (atomik)
    $next = data_dir('next'); foreach (glob($next . '/pages/*') ?: array() as $f) @unlink($f); data_dir('next/pages');
    $ix = array('generated' => now(), 'source' => $src, 'pages' => array(), 'count_pages' => $np, 'count_entries' => $ne);
    $store = function ($key, $body, $type, $code, $title = '') use (&$ix, $next) {
      $f = sha1($key) . '.dat'; file_put_contents($next . '/pages/' . $f, $body);
      $ix['pages'][$key] = array('f' => $f, 'ct' => $type ?: 'text/html; charset=UTF-8', 'code' => $code, 't' => $title);
    };
    foreach ($pages as $k => $r) { $b = rewrite_media($r['body'], $map); $t = preg_match('~<title>(.*?)</title>~is', $b, $tm) ? trim(html_entity_decode($tm[1])) : ''; $store($k, $b, $r['type'], 200, $t); }
    if ($nf['code'] === 404 && stripos($nf['type'], 'html') !== false) $store('__404', rewrite_media($nf['body'], $map), $nf['type'], 404);
    foreach ($rawres as $k => $r) $store($k, $r['body'], $r['type'], 200);
    foreach ($feedtxt as $kind => $txt) file_put_contents($next . '/feed-' . $kind . '.json', rewrite_media($txt, $map));
    file_put_contents($next . '/index.json', json_encode($ix, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE));
    $cur = data_dir('current'); $old = CJ_DIR . '/data/prev';
    if (is_dir($old)) rrmdir($old);
    @rename($cur, $old); rename($next, $cur);
    $note = 'Foto gagal diambil: ' . $stat['media_fail'];
    db(true)->prepare('UPDATE cj_sync SET finished=?, status=?, pages=?, entries=?, media=?, media_new=?, note=? WHERE id=?')
      ->execute(array(now(), 'berhasil', $np, $ne, count($map), $stat['media_new'], $note, $sid));
    set_setting('last_sync_ok', now());
    $say("SELESAI: $np halaman, $ne posting, " . count($map) . ' foto/aset (' . $stat['media_new'] . ' baru).');
    flock($lock, LOCK_UN);
    return array('status' => 'berhasil', 'pages' => $np, 'entries' => $ne, 'media' => count($map), 'media_new' => $stat['media_new']);
  } catch (Exception $e) {
    return $fail('Galat: ' . $e->getMessage());
  }
}
function rrmdir($d) { foreach (glob($d . '/{,.}[!.,!..]*', GLOB_BRACE) ?: array() as $f) is_dir($f) ? rrmdir($f) : @unlink($f); @rmdir($d); }
