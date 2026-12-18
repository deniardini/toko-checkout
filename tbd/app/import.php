<?php
/* Impor narasi, foto, artikel, dan halaman dari web Blogger lama (sekali jalan, bisa diulang). */
require_once __DIR__ . '/core.php';

function imp_get($url, $timeout = 40) {
  $ch = curl_init($url);
  curl_setopt_array($ch, array(CURLOPT_RETURNTRANSFER => true, CURLOPT_FOLLOWLOCATION => true, CURLOPT_TIMEOUT => $timeout, CURLOPT_ENCODING => '', CURLOPT_USERAGENT => 'Mozilla/5.0 TokoBangDenImport/1.0'));
  $b = curl_exec($ch); $code = curl_getinfo($ch, CURLINFO_HTTP_CODE); $type = curl_getinfo($ch, CURLINFO_CONTENT_TYPE); curl_close($ch);
  return array($code, (string)$b, (string)$type);
}
function imp_big($u) {
  $u = preg_replace('~/(s\d+|w\d+-h\d+[^/]*)(/[^/]+)$~', '/s1600$2', $u);
  return preg_replace('~=(s|w)\d+[^/]*$~', '=s1600', $u);
}
// Unduh foto ke /uploads/impor/, kembalikan URL lokal (atau URL asli bila gagal).
function imp_img($u, &$log) {
  static $done = array(); if (isset($done[$u])) return $done[$u];
  if (strpos($u, '//') === 0) $u = 'https:' . $u;
  list($code, $body, $type) = imp_get(imp_big($u), 60);
  if ($code !== 200 || $body === '' || stripos($type, 'image') === false) { list($code, $body, $type) = imp_get($u, 60); }
  if ($code !== 200 || $body === '' || stripos($type, 'image') === false) { $log[] = 'Foto gagal: ' . $u; return $done[$u] = $u; }
  $ext = stripos($type, 'png') !== false ? 'png' : (stripos($type, 'webp') !== false ? 'webp' : (stripos($type, 'gif') !== false ? 'gif' : 'jpg'));
  $name = slugify(preg_replace('/\.[a-z]+$/i', '', rawurldecode(basename(parse_url($u, PHP_URL_PATH))))); if (strlen($name) < 3) $name = 'foto';
  $dir = upload_dir() . '/impor'; if (!is_dir($dir)) @mkdir($dir, 0755, true);
  $file = substr($name, 0, 40) . '-' . substr(md5($u), 0, 6) . '.' . $ext; file_put_contents("$dir/$file", $body);
  return $done[$u] = '/uploads/impor/' . $file;
}
function imp_rewrite_imgs($html, &$log) {
  return preg_replace_callback('~(<img\b[^>]*\bsrc\s*=\s*["\'])([^"\']+)~i', function ($m) use (&$log) { return $m[1] . (preg_match('~^(https?:)?//~', $m[2]) ? imp_img($m[2], $log) : $m[2]); }, $html);
}
function imp_clean($html) {
  $html = preg_replace('~<script\b.*?</script>~is', '', $html);
  $html = preg_replace('~<p>\s*(Harga|HargaCoret|MinQty|Stok|Status)/[^<]*</p>~i', '', $html);
  $html = preg_replace('~<!--.*?-->~s', '', $html);
  $html = preg_replace('~\s(style|class|id|onclick)\s*=\s*"[^"]*"~i', '', $html);
  $html = preg_replace("~\s(style|class|id|onclick)\s*=\s*'[^']*'~i", '', $html);
  $html = preg_replace('~<(span|font)>(.*?)</\1>~is', '$2', $html);
  $html = preg_replace('~(<br\s*/?>\s*){3,}~i', '<br><br>', $html);
  $html = preg_replace('~<(p|div)>\s*(&nbsp;|\s)*\s*</\1>~i', '', $html);
  return trim($html);
}
function imp_section($html, $from, $to) {
  $a = stripos($html, $from); if ($a === false) return '';
  $a += strlen($from); $b = $to ? stripos($html, $to, $a) : false;
  return $b === false ? substr($html, $a) : substr($html, $a, $b - $a);
}
function imp_redirect($old, $new) { db()->prepare('REPLACE INTO tb_redirects (old_path, new_path) VALUES (?,?)')->execute(array($old, $new)); }

function tb_import($src) {
  @set_time_limit(0); $log = array(); $src = rtrim($src, '/');
  list($c1, $b1) = imp_get($src . '/feeds/posts/default?alt=json&max-results=500');
  list($c2, $b2) = imp_get($src . '/feeds/pages/default?alt=json&max-results=100');
  $posts = $c1 === 200 ? (json_decode($b1, true)['feed']['entry'] ?? array()) : array();
  $pages = $c2 === 200 ? (json_decode($b2, true)['feed']['entry'] ?? array()) : array();
  if (!$posts) return array('Gagal membaca feed posting (HTTP ' . $c1 . ').');
  $path = function ($e) { foreach ($e['link'] as $l) if ($l['rel'] === 'alternate') return rawurldecode(parse_url($l['href'], PHP_URL_PATH)); return ''; };
  $map = array('~lonjoran$~i' => 'dodol-betawi-lonjoran', '~lonjor mini~i' => 'dodol-betawi-lonjor-mini', '~(satu|setengah) kilo|kiloan~i' => 'dodol-betawi-kiloan', '~toples~i' => 'dodol-betawi-toples', '~hantaran|kawinan|lamaran~i' => 'dodol-betawi-hantaran', '~kuali~i' => 'dodol-betawi-kualian');
  $used = array();
  foreach ($posts as $e) {
    $title = $e['title']['$t']; $html = $e['content']['$t']; $old = $path($e);
    $labels = array(); foreach ((isset($e['category']) ? $e['category'] : array()) as $c) $labels[] = $c['term'];
    if (in_array('Blog', $labels, true) || !preg_match('~Harga/~', $html)) {
      $slug = slugify(preg_replace('~\.html$~', '', basename($old)));
      $body = imp_rewrite_imgs(imp_clean($html), $log); $img = preg_match('~<img[^>]+src="([^"]+)~', $body, $m) ? $m[1] : '';
      $pub = date('Y-m-d H:i:s', strtotime($e['published']['$t']));
      db()->prepare('REPLACE INTO tb_pages (kind, slug, title, content, image, status, in_menu, sort, published, updated) VALUES (?,?,?,?,?,?,?,?,?,?)')->execute(array('article', $slug, $title, $body, $img, 'published', 0, 0, $pub, now()));
      imp_redirect($old, '/artikel/' . $slug); $log[] = 'Artikel: ' . $title; continue;
    }
    $target = null; foreach ($map as $re => $slug) if (preg_match($re, $title)) { $target = $slug; break; }
    if (!$target) { imp_redirect($old, '/produk'); $log[] = 'Dilewati (tidak ada di katalog baru): ' . $title; continue; }
    imp_redirect($old, '/produk/' . $target);
    $p = product_by_slug($target); if (!$p) continue;
    // Foto dari galeri produk (sebelum bagian harga)
    $gal = imp_section($html, '', '<!--Harga-->'); $photos = array();
    if (preg_match_all('~<img\b[^>]*\bsrc\s*=\s*["\']([^"\']+)~i', $gal, $mm)) foreach ($mm[1] as $u) { $l = imp_img($u, $log); if (!in_array($l, $photos, true)) $photos[] = $l; }
    $desc = imp_section($html, '<!--Deskripsi Produk-->', '<!--Script Interaktif-->'); if ($desc === '') $desc = imp_section($html, '<!--Harga-->', '<!--Script Interaktif-->');
    $desc = imp_rewrite_imgs(imp_clean($desc), $log);
    $desc = preg_replace('~^\s*<h\d>\s*(<strong>|<b>)?\s*Deskripsi Produk:?\s*(</strong>|</b>)?\s*</h\d>~i', '', $desc);
    $newPhotos = isset($used[$target]) ? array_values(array_unique(array_merge($p['photos'], $photos))) : ($photos ?: $p['photos']);
    $newDesc = isset($used[$target]) ? $p['description'] : ($desc ?: $p['description']);
    db()->prepare('UPDATE tb_products SET photos=?, description=?, updated=? WHERE id=?')->execute(array(jenc($newPhotos), $newDesc, now(), $p['id']));
    $used[$target] = 1; $log[] = 'Produk: ' . $title . ' → ' . $target . ' (' . count($photos) . ' foto)';
  }
  foreach ($pages as $e) {
    $title = $e['title']['$t']; $old = $path($e); $slug = slugify(preg_replace('~\.html$~', '', basename($old)));
    if (preg_match('~galeri|formulir~i', $title)) { imp_redirect($old, preg_match('~galeri~i', $title) ? '/produk' : '/halaman/cara-pesan'); $log[] = 'Halaman dialihkan: ' . $title; continue; }
    $body = imp_rewrite_imgs(imp_clean($e['content']['$t']), $log);
    db()->prepare('REPLACE INTO tb_pages (kind, slug, title, content, status, in_menu, sort, published, updated) VALUES (?,?,?,?,?,?,?,?,?)')->execute(array('page', $slug, $title, $body, 'published', 0, 10, now(), now()));
    imp_redirect($old, '/halaman/' . $slug); $log[] = 'Halaman: ' . $title;
  }
  // Gambar kategori dari kartu di beranda lama
  list($c3, $home) = imp_get($src . '/');
  if ($c3 === 200) {
    $cmap = array('~kawinan|lamaran|hantaran~i' => 'hantaran', '~lonjoran~i' => 'lonjoran', '~kilo~i' => 'kiloan', '~kuali|wajan~i' => 'kualian');
    if (preg_match_all('~<div[^>]*class=["\'][^"\']*product-card[^"\']*["\'][^>]*>(.*?)</div>\s*</div>~is', $home, $cards)) foreach ($cards[1] as $card) {
      if (!preg_match('~<img[^>]+src=["\']([^"\']+)~i', $card, $im)) continue; $txt = strip_tags($card);
      foreach ($cmap as $re => $cs) if (preg_match($re, $txt)) { $c = category_by('slug', $cs); if ($c && !$c['image']) { $u = imp_img($im[1], $log); db()->prepare('UPDATE tb_categories SET image=? WHERE id=?')->execute(array($u, $c['id'])); $log[] = 'Gambar kategori: ' . $cs; } break; }
    }
    if (preg_match('~maps\.app\.goo\.gl/[A-Za-z0-9]+~', $home, $mp)) $log[] = 'Link Google Maps toko lama: https://' . $mp[0];
  }
  if (!setting('hero_image')) { $lj = product_by_slug('dodol-betawi-lonjoran'); if ($lj && $lj['photo']) set_setting('hero_image', $lj['photo']); }
  set_setting('imported', now() . ' dari ' . $src);
  return $log;
}

/* ---------- Impor toko Blogger umum (mis. oleholehjakarta.com): semua produk, kategori, artikel, halaman ---------- */
function tb_import_shop($src, $opt = array()) {
  @set_time_limit(0); $log = array(); $src = rtrim($src, '/');
  $prefix = isset($opt['strip_prefix']) ? $opt['strip_prefix'] : '';
  $featured = isset($opt['featured']) ? array_map('mb_strtolower', $opt['featured']) : array();
  list($c1, $b1) = imp_get($src . '/feeds/posts/default?alt=json&max-results=500');
  list($c2, $b2) = imp_get($src . '/feeds/pages/default?alt=json&max-results=100');
  $posts = $c1 === 200 ? (json_decode($b1, true)['feed']['entry'] ?? array()) : array();
  $pages = $c2 === 200 ? (json_decode($b2, true)['feed']['entry'] ?? array()) : array();
  if (!$posts) return array('Gagal membaca feed posting (HTTP ' . $c1 . ').');
  $path = function ($e) { foreach ($e['link'] as $l) if ($l['rel'] === 'alternate') return rawurldecode(parse_url($l['href'], PHP_URL_PATH)); return ''; };
  $catId = function ($label) { $slug = slugify($label); $q = db()->prepare('SELECT id FROM tb_categories WHERE slug=?'); $q->execute(array($slug)); $id = $q->fetchColumn(); if ($id) return (int)$id;
    $n = (int)db()->query('SELECT COUNT(*) FROM tb_categories')->fetchColumn();
    db()->prepare('INSERT INTO tb_categories (slug, name, intro, sort, seo_desc, in_menu) VALUES (?,?,?,?,?,?)')->execute(array($slug, $label, '', $n + 1, '', 1)); return (int)db()->lastInsertId(); };
  $i = 0;
  foreach ($posts as $e) {
    $title = trim($e['title']['$t']); $html = $e['content']['$t']; $old = $path($e); $i++;
    $labels = array(); foreach ((isset($e['category']) ? $e['category'] : array()) as $c) $labels[] = $c['term'];
    if (in_array('Blog', $labels, true) || !preg_match('~Harga/~', $html)) {
      if (isset($opt['only']) && $opt['only'] === 'products') continue;
      $slug = slugify(preg_replace('~\.html$~', '', basename($old)));
      $body = imp_rewrite_imgs(imp_clean($html), $log); $img = preg_match('~<img[^>]+src="([^"]+)~', $body, $m) ? $m[1] : '';
      $pub = date('Y-m-d H:i:s', strtotime($e['published']['$t']));
      db()->prepare('REPLACE INTO tb_pages (kind, slug, title, content, image, status, in_menu, sort, published, updated) VALUES (?,?,?,?,?,?,?,?,?,?)')->execute(array('article', $slug, $title, $body, $img, 'published', 0, 0, $pub, now()));
      imp_redirect($old, '/artikel/' . $slug); $log[] = 'Artikel: ' . $title; continue;
    }
    $name = ($prefix && stripos($title, $prefix) === 0) ? trim(substr($title, strlen($prefix))) : $title;
    $slug = slugify($name); $label = ''; foreach ($labels as $l) if ($l !== 'Blog') { $label = $l; break; }
    $cid = $label ? $catId($label) : 0;
    $tagline = preg_match('~<h4[^>]*>(.*?)</h4>~is', $html, $m) ? trim(html_entity_decode(strip_tags($m[1]), ENT_QUOTES, 'UTF-8')) : '';
    $gal = imp_section($html, '', '<!--Harga-->'); $photos = array();
    if (preg_match_all('~<img\b[^>]*\bsrc\s*=\s*["\']([^"\']+)~i', $gal, $mm)) foreach ($mm[1] as $u) { $l = imp_img($u, $log); if (!in_array($l, $photos, true)) $photos[] = $l; }
    $price = preg_match('~Harga/Rp\s*([\d.]+)~', $html, $m) ? (int)str_replace('.', '', $m[1]) : 0;
    $coret = preg_match('~HargaCoret/Rp\s*([\d.]+)~', $html, $m) ? (int)str_replace('.', '', $m[1]) : 0;
    $minq = preg_match('~MinQty/(\d+)~', $html, $m) ? max(1, (int)$m[1]) : 1;
    $sold = preg_match('~Stok/Habis~i', $html) ? 1 : 0;
    $vars = array();
    if (preg_match('~<ul[^>]*variations2[^>]*>(.*?)</ul>~is', $html, $vm) && preg_match_all('~<li[^>]*>(.*?)</li>~is', $vm[1], $lis))
      foreach ($lis[1] as $li) { $t = trim(html_entity_decode(strip_tags($li), ENT_QUOTES, 'UTF-8')); if (preg_match('~^(.*?)\s*\(\s*Rp\s*([\d.]+)\s*\)\s*(habis)?~i', $t, $x)) $vars[] = array('name' => trim($x[1]), 'price' => (int)str_replace('.', '', $x[2]), 'coret' => 0, 'habis' => !empty($x[3])); }
    if (!$vars) $vars[] = array('name' => 'Standar', 'price' => $price, 'coret' => $coret > $price ? $coret : 0, 'habis' => false);
    $desc = imp_section($html, '<!--Deskripsi Produk-->', '<!--Script Interaktif-->');
    if ($desc === '') { $desc = imp_section($html, '<!--Harga-->', '<!--Script Interaktif-->'); $desc = preg_replace('~^.*?</blockquote>~is', '', $desc, 1); }
    $desc = imp_rewrite_imgs(imp_clean($desc), $log);
    $desc = preg_replace('~^\s*<h\d>\s*(<strong>|<b>)?\s*Deskripsi Produk:?\s*(</strong>|</b>)?\s*</h\d>~i', '', $desc);
    $f = array('slug' => $slug, 'name' => $name, 'category_id' => $cid, 'tagline' => $tagline, 'description' => $desc, 'photos' => jenc($photos), 'variants' => jenc($vars), 'min_qty' => $minq, 'mode' => 'cart', 'badge' => '',
      'featured' => in_array(mb_strtolower($name), $featured, true) ? 1 : 0, 'status' => 'published', 'sort' => $i, 'sold_out' => $sold, 'shelf_life' => '', 'seo_title' => '', 'seo_desc' => '', 'updated' => now());
    $ex = product_by_slug($slug);
    if ($ex && !empty($opt['keep_featured'])) { $f['featured'] = (int)$ex['featured']; $f['sort'] = (int)$ex['sort']; $f['category_id'] = $cid ?: (int)$ex['category_id']; }
    if ($ex) { $set = implode(',', array_map(function ($k) { return "$k=?"; }, array_keys($f))); db()->prepare("UPDATE tb_products SET $set WHERE id=?")->execute(array_merge(array_values($f), array($ex['id']))); }
    else { $f['created'] = now(); db()->prepare('INSERT INTO tb_products (' . implode(',', array_keys($f)) . ') VALUES (' . implode(',', array_fill(0, count($f), '?')) . ')')->execute(array_values($f)); }
    imp_redirect($old, '/produk/' . $slug); $log[] = 'Produk: ' . $name . ' (' . count($photos) . ' foto, ' . rp($vars[0]['price']) . ')';
  }
  foreach ((isset($opt['only']) && $opt['only'] === 'products') ? array() : $pages as $e) {
    $title = $e['title']['$t']; $old = $path($e); $slug = slugify(preg_replace('~\.html$~', '', basename($old)));
    $body = imp_rewrite_imgs(imp_clean($e['content']['$t']), $log);
    db()->prepare('REPLACE INTO tb_pages (kind, slug, title, content, status, in_menu, sort, published, updated) VALUES (?,?,?,?,?,?,?,?,?)')->execute(array('page', $slug, $title, $body, 'published', 0, 10, now(), now()));
    imp_redirect($old, '/halaman/' . $slug); $log[] = 'Halaman: ' . $title;
  }
  foreach (db()->query('SELECT * FROM tb_categories')->fetchAll() as $c) if (!$c['image']) { $p = db()->prepare("SELECT photos FROM tb_products WHERE category_id=? ORDER BY sort LIMIT 1"); $p->execute(array($c['id'])); $ph = json_decode((string)$p->fetchColumn(), true); if ($ph) db()->prepare('UPDATE tb_categories SET image=? WHERE id=?')->execute(array($ph[0], $c['id'])); }
  set_setting('imported', now() . ' dari ' . $src);
  return $log;
}

/* ---------- Ambil menu header dari web sumber (Blogger) ---------- */
function menu_map_url($u, $host) {
  $u = trim(html_entity_decode($u, ENT_QUOTES, 'UTF-8')); $p = parse_url($u);
  if (!$p) return array($u, 0);
  $h = isset($p['host']) ? preg_replace('/^www\./', '', strtolower($p['host'])) : $host;
  if ($h !== $host) return array($u, 1);
  $path = isset($p['path']) ? rawurldecode($p['path']) : '/'; $q = isset($p['query']) ? $p['query'] : '';
  if ($path === '' || $path === '/') return array('/', 0);
  if (preg_match('~^/search/label/(.+)$~', $path, $m)) { $c = category_by('slug', slugify($m[1])); return array($c ? '/kategori/' . $c['slug'] : '/produk', 0); }
  if ($path === '/search') return array('/produk', 0);
  $r = db()->prepare('SELECT new_path FROM tb_redirects WHERE old_path=?'); $r->execute(array($path)); $to = $r->fetchColumn();
  if ($to) return array($to, 0);
  return array($path . ($q ? '?' . $q : ''), 0);
}
function menu_import($src) {
  if (!$src) return array('ok' => false, 'msg' => 'Isi dulu alamat web sumber di menu Cadangan & Aktivasi.');
  $html = imp_get(rtrim($src, '/') . '/');
  if (!$html) return array('ok' => false, 'msg' => 'Web sumber tidak bisa dibuka.');
  $host = preg_replace('/^www\./', '', strtolower(parse_url($src, PHP_URL_HOST)));
  $d = new DOMDocument(); libxml_use_internal_errors(true); $d->loadHTML('<?xml encoding="utf-8"?>' . $html); libxml_clear_errors(); $x = new DOMXPath($d);
  $txt = function ($n) { return trim(preg_replace('/\s+/u', ' ', $n->textContent)); };
  $pc = array(); foreach ($x->query("//nav[contains(concat(' ',normalize-space(@class),' '),' mn-dnav ')]//a") as $a) { list($u, $nw) = menu_map_url($a->getAttribute('href'), $host); $pc[] = array('t' => $txt($a), 'u' => $u, 'nw' => $nw, 'on' => 1); }
  $hp = array(); $nav = $x->query("//*[@id='navbarMenu']")->item(0);
  if ($nav) foreach ($x->query(".//a | .//*[contains(concat(' ',normalize-space(@class),' '),' bd-menu-title ')]", $nav) as $n) {
    if ($n->nodeName === 'a') { list($u, $nw) = menu_map_url($n->getAttribute('href'), $host); $hp[] = array('t' => $txt($n), 'u' => $u, 'nw' => $nw, 'on' => 1); }
    else $hp[] = array('k' => 'h', 't' => $txt($n), 'on' => 1);
  }
  if (!$pc && !$hp) return array('ok' => false, 'msg' => 'Menu tidak ditemukan di web sumber.');
  return array('ok' => true, 'pc' => $pc, 'hp' => $hp);
}

