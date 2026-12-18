<?php
/*
 * Tema "Toko Betawi": tata letak & gaya persis oleholehjakarta.com.
 * Semua isi bagian beranda diatur dari Dashboard → Tampilan (setting 'home', JSON).
 */
require_once __DIR__ . '/icons.php';

function home_defaults() {
  $wa = 'https://wa.me/62818831980?text=' . rawurlencode('Halo Dodol Betawi Jakarta, saya mau tanya produk.');
  return array(
    'visible' => array('testi' => '0', 'video' => '1', 'hero' => '1', 'banners' => '1', 'trust' => '1', 'intro' => '1', 'pick' => '1', 'shelf' => '1', 'gift' => '1', 'b2b' => '1', 'best' => '1', 'kat' => '1', 'grid' => '1', 'articles' => '0', 'story' => '1', 'reviews' => '1', 'steps' => '1', 'metode' => '1', 'markets' => '0', 'tentang' => '0', 'lokasi' => '1', 'faq' => '1', 'end' => '1', 'sosmed' => '1'),
    'hero' => array('chip_show' => '0', 'chip_label' => 'Baru', 'chip_text' => 'Dodol hantaran lamaran & kawinan sudah bisa dipesan', 'chip_link' => '/produk/dodol-betawi-hantaran', 'eyebrow' => 'Oleh-oleh Khas Jakarta · Tradisi Kebanggaan Betawi',
      'title' => 'Dodol Betawi Asli yang Bikin Bangga Dibawa Pulang', 'sub' => 'Kue legendaris dari dapur Betawi dengan resep warisan turun-temurun. 100% gula aren, tanpa pengawet, diantar hari yang sama se-Jabodetabek.',
      'cta' => 'Pilih Dodol', 'cta_link' => '#mnl-pick', 'cta2' => 'Tanya via WhatsApp', 'deco_left' => '', 'deco_right' => '', 'ornament' => '', 'line_show' => '0', 'line_title' => '5 Abad Jakarta', 'line_text' => 'Lima Abad Jakarta, Rasanya Tetap Betawi', 'line_link' => '/produk'),
    'banners' => array(
      array('image' => '', 'eyebrow' => 'Tradisi Betawi', 'title' => 'Dodol Hantaran untuk Lamaran & Kawinan', 'text' => 'Bingkisan 1 kg sampai 3 kg, dikemas rapi dan siap dibawa ke acara keluarga.', 'button' => 'Lihat Hantaran', 'link' => '/produk/dodol-betawi-hantaran', 'product' => 'dodol-betawi-hantaran', 'alt' => 'Dodol Betawi hantaran'),
      array('image' => '', 'eyebrow' => 'Hajatan & Acara', 'title' => 'Pesan Dodol Kualian untuk Hajatan', 'text' => 'Mulai ¼ kuali sampai 1 kuali (±30 kg), dibuat khusus untuk acara Anda.', 'button' => 'Pesan Kualian', 'link' => '/produk/dodol-betawi-kualian', 'product' => 'dodol-betawi-lonjoran', 'alt' => 'Dodol Betawi kualian'),
      array('image' => '', 'eyebrow' => 'Oleh-oleh Khas Jakarta', 'title' => 'Diantar Hari yang Sama se-Jabodetabek', 'text' => 'Pesan pagi, siang, atau sore. Dodol fresh produksi hari ini langsung sampai.', 'button' => 'Pilih Dodol', 'link' => '/produk', 'product' => 'dodol-betawi-lonjor-mini', 'alt' => 'Dodol Betawi lonjor mini')),
    'trust' => array(
      array('icon' => 'award', 'title' => 'Paling Betawi, Paling Jakarta', 'sub' => 'Resep turun-temurun', 'image' => ''),
      array('icon' => 'halal', 'title' => 'Halal Indonesia', 'sub' => 'ID32110000329750522', 'image' => ''),
      array('icon' => 'delivery', 'title' => 'Pesan Antar Ekspres', 'sub' => 'Se-Jabodetabek', 'image' => ''),
      array('icon' => 'box', 'title' => '100% Gula Aren', 'sub' => 'Tanpa bahan pengawet', 'image' => ''),
      array('icon' => 'fresh', 'title' => 'Produksi Tiap Hari', 'sub' => 'Dikirim yang paling baru', 'image' => '')),
    'intro' => array('title' => 'DODOL BETAWI JAKARTA | Oleh-Oleh Jakarta Asli', 'text' => 'Produsen langsung Dodol Betawi "Bang Den": diolah tradisional dengan kayu bakar dan wajan kuningan.',
      'rating' => '5,0', 'rating_text' => 'dari 3 ulasan Google', 'rating_link' => 'https://maps.app.goo.gl/zHgw2a2M6uZDXtSB6'),
    'pick' => array('eyebrow' => 'Biar Nggak Bingung', 'title' => 'Dodol Buat Siapa?', 'sub' => 'Pilih sesuai kebutuhan. Semua sudah rapi dalam kemasan, tinggal bawa.',
      'cards' => array(
        array('icon' => 'home', 'title' => 'Oleh-oleh Keluarga', 'desc' => 'Dodol lonjoran dan toples, pas buat dinikmati satu rumah.', 'image' => '',
          'options' => array(array('product' => 'dodol-betawi-lonjoran', 'variant' => 'Isi 2 (400 gram)', 'label' => 'Dodol Lonjoran', 'sub' => 'isi 2 lonjor'), array('product' => 'dodol-betawi-toples', 'variant' => 'Isi 20 (400 gram)', 'label' => 'Dodol Toples', 'sub' => 'isi 20 potong'))),
        array('icon' => 'gift', 'title' => 'Hantaran & Seserahan', 'desc' => 'Dodol untuk tradisi Betawi: bingkisan, lamaran, hingga kawinan.', 'image' => '',
          'options' => array(array('product' => 'dodol-betawi-hantaran', 'variant' => 'Lamaran (2 kg)', 'label' => 'Hantaran Lamaran', 'sub' => '2 kg'), array('product' => 'dodol-betawi-hantaran', 'variant' => 'Kawinan (3 kg)', 'label' => 'Hantaran Kawinan', 'sub' => '3 kg'))),
        array('icon' => 'briefcase', 'title' => 'Hajatan & Acara', 'desc' => 'Dodol kiloan sampai satu kuali untuk arisan, pengajian, dan hajatan.', 'image' => '',
          'options' => array(array('product' => 'dodol-betawi-kiloan', 'variant' => '1 kg', 'label' => 'Dodol Kiloan', 'sub' => '1 kg'), array('product' => 'dodol-betawi-kualian', 'variant' => '½ kuali (±15 kg)', 'label' => 'Dodol Kualian', 'sub' => '½ kuali'))))),
    'shelf' => array('eyebrow' => 'Umur Simpan Produk', 'title' => 'Tanpa Pengawet, Tetap Aman Dikirim Jauh', 'badges' => array('Tanpa Bahan Pengawet', '100% Gula Aren'), 'text' => 'Aman dibawa mudik atau dikirim ke luar kota, rasanya tetap terjaga sampai di tangan keluarga.', 'items' => array(array('n' => '1', 'unit' => 'bulan', 'label' => 'Dodol lonjoran & mini'), array('n' => '1', 'unit' => 'bulan', 'label' => 'Dodol toples'), array('n' => '1', 'unit' => 'bulan', 'label' => 'Dodol kiloan & hantaran')), 'note' => 'Perkiraan umum bila disimpan di tempat sejuk & kering · tanggal pasti tertera di kemasan'),
    'gift' => array('eyebrow' => 'Kirim sebagai Hadiah', 'title' => 'Tidak Bisa Pulang? Kirim Rasa Betawi Langsung ke Rumah Keluarga',
      'sub' => 'Pesan dari mana saja, kami antar langsung ke alamat orang tua, saudara, atau relasi. Tambahkan pesan untuk kartu ucapan, biar hadiahnya terasa dari hati.',
      'cta' => 'Pilih Dodol Hadiah', 'steps' => array('Pilih dodol, lalu checkout seperti biasa.', 'Centang **Kirim sebagai hadiah**, isi nama dan alamat penerima.', 'Tulis pesan kartu ucapan. Kami antar se-Jabodetabek atau kirim ke luar kota.')),
    'b2b' => array('title' => 'Pesanan Hajatan, Kantor & Acara', 'sub' => 'Produsen langsung · Kualian sampai 30 kg · Kemasan khusus bisa', 'link_text' => 'Konsultasi via WhatsApp ›'),
    'best' => array('eyebrow' => 'Pilihan Favorit', 'title' => 'Best Seller'),
    'kat' => array('eyebrow' => 'Jelajahi', 'title' => 'Belanja per Kategori'),
    'grid' => array('title' => 'Semua Produk', 'limit' => '8', 'more_text' => 'Lihat Semua Produk'),
    'story' => array('image' => '', 'caption' => 'Dodol Betawi Jakarta · "Bang Den"', 'eyebrow' => 'Cerita Kami', 'title' => 'Paling Betawi, Paling Jakarta',
      'text' => "Dodol Betawi Jakarta \"Bang Den\" merupakan kue legendaris dari dapur Betawi dengan resep terbaik warisan turun-temurun.\n\nManis dan legit! Tidak bingung lagi membawa oleh-oleh khas Jakarta, kuliner legendaris dari Tanah Betawi dengan citarasa tradisi kebanggaan orang Betawi sudah bisa kamu coba.",
      'trust' => array(array('icon' => 'medal', 'title' => 'Produsen Langsung', 'sub' => 'Bukan reseller'), array('icon' => 'halal', 'title' => 'Halal Indonesia', 'sub' => 'ID32110000329750522'), array('icon' => 'flame', 'title' => 'Kayu Bakar & Wajan Kuningan', 'sub' => 'Diolah tradisional')),
      'more_text' => 'Baca cerita lengkap', 'more_link' => '/halaman/tentang-kami'),
    'reviews' => array('eyebrow' => 'Kata Mereka', 'title' => 'Dibawa Pulang, Dibilang Enak',
      'sources' => array(array('score' => '5,0', 'name' => 'Google Maps', 'count' => '3 ulasan', 'link' => 'https://maps.app.goo.gl/zHgw2a2M6uZDXtSB6', 'link_text' => 'Lihat ulasan Google ›')),
      'items' => array(array('text' => 'cocok bgt buat bawa oleh-oleh dari jakarta, bersih juga tempatnya. Pokonya bagus dan worth it bgt', 'name' => 'Widiya S.', 'source' => 'Ulasan Google'), array('text' => 'Betawi punya rasaaaa banget!', 'name' => 'Makanan Bekasi', 'source' => 'Ulasan Google')),
      'all_text' => 'Baca semua ulasan di Google Maps ›', 'all_link' => 'https://maps.app.goo.gl/zHgw2a2M6uZDXtSB6'),
    'steps' => array('eyebrow' => 'Mudah dan Cepat', 'title' => 'Cara Pesan', 'items' => array(
      array('icon' => 'cart', 'title' => 'Pilih Produk', 'text' => 'Tekan “Tambah ke Keranjang” di produk yang Anda mau.'),
      array('icon' => 'pin', 'title' => 'Checkout', 'text' => 'Pilih diantar atau ambil di toko, isi nama & alamat.'),
      array('icon' => 'chat', 'title' => 'Konfirmasi via WhatsApp', 'text' => 'Pesanan masuk ke CS kami. Total final dikirim, lalu pesanan diproses.'))),
    'metode' => array('title' => 'Metode Pemesanan'),
    'do' => array('eyebrow' => 'Layanan Antar', 'title' => 'Delivery Order Express', 'intro' => 'Bekasi dan Jakarta padat & sibuk. Waktu terbatas, macet di mana-mana, nyari oleh-oleh pun jadi repot. **Tenang, Dodol BangDen siap bantu!**',
      'items' => array(array('icon' => 'clock', 'title' => 'Antar Hari yang Sama', 'text' => 'Pesan pagi, siang atau sore, langsung kami antar di hari yang sama.'), array('icon' => 'bike', 'title' => 'Kurir Sendiri / Ojek Online', 'text' => 'Layanan Delivery Order Ekspress pakai kurir sendiri atau ojek online.'), array('icon' => 'map', 'title' => 'Kirim Luar Kota', 'text' => 'Bisa juga dikirim luar kota, sampai keesokan harinya.')),
      'footer' => 'Pesan praktis, dodol khas Betawi langsung sampai ke tangan Anda!'),
    'markets' => array('eyebrow' => 'Belanja Online', 'title' => 'Temukan Kami Juga'),
    'testi' => array('eyebrow' => 'Testimoni', 'title' => 'Apa Kata Mereka', 'score' => '5,0', 'text' => 'dari 3 ulasan pembeli di Google Maps Dodol Betawi Jakarta', 'link' => 'https://maps.app.goo.gl/zHgw2a2M6uZDXtSB6', 'link_text' => 'Lihat ulasan di Google ›'),
    'video' => array('eyebrow' => 'Video', 'title' => 'Video Dodol Betawi Jakarta', 'videos' => array(array('yt' => 'https://www.youtube.com/watch?v=9aueiE_isV4', 'title' => 'Video Profil Kami')), 'more_link' => '', 'more_text' => 'Tonton video lainnya'),
    'tentang' => array('eyebrow' => 'Tradisi Kebanggaan Betawi', 'title' => 'Tentang Kami'),
    'lokasi' => array('eyebrow' => 'Kunjungi Kami', 'title' => 'Lokasi Toko'),
    'faq' => array('eyebrow' => 'FAQ', 'title' => 'Tanya Jawab Umum'),
    'end' => array('eyebrow' => 'Paling Betawi, Paling Jakarta', 'title' => 'Siap Bawa Pulang Dodol Betawi?', 'sub' => 'Pilih dodolnya sekarang, kami siapkan dengan rapi. Diantar hari yang sama se-Jabodetabek.', 'cta' => 'Pilih Dodol', 'market_text' => ''),
    'footer' => array('note' => 'Aneka oleh-oleh khas Jakarta lainnya ada di MPOK NINI →', 'note_link' => 'https://www.oleholehjakarta.com/'),
    'sosmed' => array('eyebrow' => 'Media Sosial', 'title' => 'Ikuti Kami'),
  );
}
function home_cfg() {
  static $c = null; if ($c !== null) return $c;
  $c = home_defaults(); $s = json_decode(setting('home', ''), true);
  if (is_array($s) && !isset($s['shelf']) && isset($s['pick']['shelf_title'])) { $p = $s['pick']; $s['shelf'] = array('eyebrow' => $p['shelf_eyebrow'], 'title' => $p['shelf_title'], 'badges' => $p['shelf_badges'], 'text' => $p['shelf_text'], 'items' => $p['shelf_items'], 'note' => $p['shelf_note']); if (isset($p['shelf_show']) && $p['shelf_show'] === '0') $s['visible']['shelf'] = '0'; foreach (array('shelf_show', 'shelf_eyebrow', 'shelf_title', 'shelf_badges', 'shelf_text', 'shelf_items', 'shelf_note') as $x) unset($s['pick'][$x]); }
  if (is_array($s)) foreach ($s as $k => $v) { if (isset($c[$k]) && is_array($c[$k]) && is_array($v) && array_keys($c[$k]) !== range(0, count($c[$k]) - 1)) $c[$k] = array_merge($c[$k], $v); else $c[$k] = $v; }
  return $c;
}
function home_sections() { return array('hero' => 'Bagian pembuka', 'banners' => 'Banner geser', 'trust' => 'Pita kepercayaan', 'intro' => 'Judul toko & rating Google', 'pick' => '"Dodol buat siapa?"', 'shelf' => 'Umur simpan produk', 'gift' => 'Kirim sebagai hadiah', 'b2b' => 'Strip pesanan acara', 'best' => 'Best Seller', 'kat' => 'Belanja per kategori', 'grid' => 'Semua produk', 'articles' => 'Artikel', 'story' => 'Cerita & ulasan', 'steps' => 'Cara pesan & delivery', 'markets' => 'Marketplace', 'testi' => 'Testimoni (rating)', 'tentang' => 'Tentang kami', 'video' => 'Video YouTube', 'lokasi' => 'Lokasi toko', 'faq' => 'Tanya jawab', 'end' => 'Penutup', 'sosmed' => 'Media sosial & footer'); }
function home_order() { $H = home_cfg(); $all = array_keys(home_sections()); $o = isset($H['order']) && is_array($H['order']) ? array_values(array_intersect($H['order'], $all)) : array(); $prev = null; foreach ($all as $k) { if (!in_array($k, $o, true)) { $pos = $prev === null ? 0 : array_search($prev, $o, true) + 1; array_splice($o, $pos, 0, array($k)); } $prev = $k; } return $o; }
function vis($k) { $H = home_cfg(); return !isset($H['visible'][$k]) || $H['visible'][$k] === '1'; }
/* Teks biasa dari dashboard -> HTML aman. **tebal**, baris baru, baris kosong = paragraf baru. HTML lama tetap didukung. */
function tb_plain($s) { $s = (string)$s; if (preg_match('/<(p|br|strong|b|em|i)\b/i', $s)) { $s = preg_replace('#<br\s*/?>#i', "\n", $s); $s = preg_replace('#</p>\s*#i', "\n\n", $s); $s = preg_replace('#</?(strong|b)>#i', '**', $s); $s = html_entity_decode(strip_tags($s), ENT_QUOTES, 'UTF-8'); } return trim($s); }
function tb_inline($s) { $s = h(tb_plain($s)); $s = preg_replace('/\*\*(.+?)\*\*/s', '<strong>$1</strong>', $s); return nl2br($s, false); }
function tb_paras($s, $cls = '') { $out = ''; foreach (preg_split("/\n\s*\n/", tb_plain($s)) as $p) if (trim($p) !== '') $out .= '<p' . ($cls ? ' class="' . $cls . '"' : '') . '>' . tb_inline(trim($p)) . '</p>'; return $out; }
function wa_link($text = '') { $wa = preg_replace('/\D/', '', setting('wa')); return 'https://wa.me/' . $wa . ($text !== '' ? '?text=' . rawurlencode($text) : ''); }
function on($v) { return $v === '1' || $v === 1 || $v === true; }
function eb($t) { return h($t); }

/* ---------------- Kode Google & pelacakan (masing-masing diisi terpisah di Pengaturan) ---------------- */
function meta_code($k) { $v = trim(setting($k)); if (preg_match('/content=["\']([^"\']+)/i', $v, $m)) $v = $m[1]; return preg_replace('/[^A-Za-z0-9_\-\.=]/', '', $v); }
function track_id($k, $re) { $v = strtoupper(trim(setting($k))); if ($k === 'gads_label') $v = trim(setting($k)); return preg_match($re, $v) ? $v : ''; }
function tracking_on() { return setting('site_mode') === 'public' || setting('track_preview') === '1'; }
function verify_metas() {
  $o = '';
  foreach (array('gsc_verify', 'gmc_verify') as $k) if ($v = meta_code($k)) $o .= '<meta name="google-site-verification" content="' . h($v) . '">' . "\n";
  if ($v = meta_code('bing_verify')) $o .= '<meta name="msvalidate.01" content="' . h($v) . '">' . "\n";
  if ($v = meta_code('fb_domain_verify')) $o .= '<meta name="facebook-domain-verification" content="' . h($v) . '">' . "\n";
  return $o;
}
function tracking_head() {
  if (!tracking_on()) return '';
  $ga = track_id('ga_id', '/^G-[A-Z0-9]{4,15}$/'); $aw = track_id('gads_id', '/^AW-\d{6,15}$/'); $gtm = track_id('gtm_id', '/^GTM-[A-Z0-9]{4,12}$/');
  $mp = preg_match('/^\d{8,20}$/', trim(setting('meta_pixel'))) ? trim(setting('meta_pixel')) : ''; $tt = preg_match('/^[A-Z0-9]{10,30}$/i', trim(setting('tiktok_pixel'))) ? trim(setting('tiktok_pixel')) : '';
  $o = '';
  if ($gtm) $o .= "<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src='https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);})(window,document,'script','dataLayer','" . $gtm . "');</script>\n";
  if ($ga || $aw) { $o .= '<script async src="https://www.googletagmanager.com/gtag/js?id=' . ($ga ?: $aw) . '"></script><script>window.dataLayer=window.dataLayer||[];function gtag(){dataLayer.push(arguments)}gtag("js",new Date());' . ($ga ? 'gtag("config","' . $ga . '");' : '') . ($aw ? 'gtag("config","' . $aw . '");' : '') . "</script>\n"; }
  if ($mp) $o .= "<script>!function(f,b,e,v,n,t,s){if(f.fbq)return;n=f.fbq=function(){n.callMethod?n.callMethod.apply(n,arguments):n.queue.push(arguments)};if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';n.queue=[];t=b.createElement(e);t.async=!0;t.src=v;s=b.getElementsByTagName(e)[0];s.parentNode.insertBefore(t,s)}(window,document,'script','https://connect.facebook.net/en_US/fbevents.js');fbq('init','" . $mp . "');fbq('track','PageView');</script>\n";
  if ($tt) $o .= "<script>!function(w,d,t){w.TiktokAnalyticsObject=t;var ttq=w[t]=w[t]||[];ttq.methods=['page','track','identify','instances','debug','on','off','once','ready','alias','group','enableCookie','disableCookie'];ttq.setAndDefer=function(t,e){t[e]=function(){t.push([e].concat(Array.prototype.slice.call(arguments,0)))}};for(var i=0;i<ttq.methods.length;i++)ttq.setAndDefer(ttq,ttq.methods[i]);ttq.instance=function(t){for(var e=ttq._i[t]||[],n=0;n<ttq.methods.length;n++)ttq.setAndDefer(e,ttq.methods[n]);return e};ttq.load=function(e,n){var i='https://analytics.tiktok.com/i18n/pixel/events.js';ttq._i=ttq._i||{};ttq._i[e]=[];ttq._i[e]._u=i;ttq._t=ttq._t||{};ttq._t[e]=+new Date;ttq._o=ttq._o||{};ttq._o[e]=n||{};var o=d.createElement('script');o.type='text/javascript';o.async=!0;o.src=i+'?sdkid='+e+'&lib='+t;var a=d.getElementsByTagName('script')[0];a.parentNode.insertBefore(o,a)};ttq.load('" . $tt . "');ttq.page();}(window,document,'ttq');</script>\n";
  if (setting('custom_head')) $o .= setting('custom_head') . "\n";
  $lbl = setting('gads_label'); $lbl = preg_match('/^[A-Za-z0-9_\-]{4,40}$/', $lbl) ? $lbl : '';
  $o .= '<script>window.TB_TRACK={aw:' . jenc($aw && $lbl ? $aw . '/' . $lbl : '') . '};</script>' . "\n";
  return $o;
}
function tracking_body() {
  if (!tracking_on()) return '';
  $o = ''; $gtm = track_id('gtm_id', '/^GTM-[A-Z0-9]{4,12}$/');
  if ($gtm) $o .= '<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=' . $gtm . '" height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>';
  if (setting('custom_body')) $o .= setting('custom_body');
  return $o;
}

/* ---------------- Kerangka ---------------- */
function head_html($o) {
  $name = setting('store_name'); $title = isset($o['title']) && $o['title'] !== '' ? $o['title'] : (setting('seo_title') ?: $name);
  $desc = isset($o['desc']) && $o['desc'] !== '' ? $o['desc'] : setting('seo_desc'); $canon = isset($o['canon']) ? canon_url($o['canon']) : '';
  $img = isset($o['image']) && $o['image'] ? $o['image'] : (setting('og_image') ?: setting('logo')); if ($img && $img[0] === '/') $img = canon_url($img);
  $c = function ($k, $d) { $v = setting($k); return preg_match('/^#[0-9a-fA-F]{3,8}$/', $v) ? $v : $d; };
  ob_start(); ?>
<!DOCTYPE html>
<html lang="id" class="mn-noart">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= h($title) ?></title>
<?php if ($desc): ?><meta name="description" content="<?= h($desc) ?>"><?php endif; ?>
<?php if ($canon): ?><link rel="canonical" href="<?= h($canon) ?>"><?php endif; ?>
<?php if (setting('site_mode') !== 'public'): ?><meta name="robots" content="noindex,nofollow"><?php endif; ?>
<meta property="og:site_name" content="<?= h($name) ?>"><meta property="og:title" content="<?= h($title) ?>"><?php if ($desc): ?><meta property="og:description" content="<?= h($desc) ?>"><?php endif; ?>
<meta property="og:type" content="<?= h(isset($o['og_type']) ? $o['og_type'] : 'website') ?>"><?php if ($canon): ?><meta property="og:url" content="<?= h($canon) ?>"><?php endif; ?><?php if ($img): ?><meta property="og:image" content="<?= h($img) ?>"><?php endif; ?>
<meta name="twitter:card" content="summary_large_image"><meta name="theme-color" content="<?= h($c('color_primary', '#4F2318')) ?>">
<?php if (setting('favicon')): ?><link rel="icon" href="<?= h(setting('favicon')) ?>"><?php endif; ?>
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Philosopher:wght@400;700&family=Playfair+Display:ital,wght@0,700;0,800;1,600&family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Poppins:wght@400;500;600;700&display=swap">
<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<?php $base = setting('base_css') === 'jakarta' ? 'theme-jakarta.css' : 'theme.css'; ?><link rel="stylesheet" href="/assets/<?= $base ?>?v=<?= h(asset_ver($base)) ?>">
<style>:root{--mn-red:<?= h($c('color_primary', '#4F2318')) ?>;--mn-deep:<?= h($c('color_primary_dark', '#2E140C')) ?>;--mn-gold:<?= h($c('color_accent', '#FFC21A')) ?>;--mn-gold2:<?= h($c('color_gold', '#CFA040')) ?>;--mn-gold3:<?= h($c('color_gold_dark', '#A8740A')) ?>;--mn-star:<?= h($c('color_star', '#FBC02D')) ?>;--mn-brown:<?= h($c('color_dark', '#3B1A10')) ?>;--mn-cream:<?= h($c('color_soft', '#FFF5DA')) ?>;--mn-line:<?= h($c('color_line', '#EED9A8')) ?>;--mn-bg:<?= h($c('color_bg', '#FFFBF0')) ?>;--mn-bg2:<?= h($c('color_bg2', '#FFF1CC')) ?>;--btn:<?= h($c('color_button', '#FFC21A')) ?>;--btn-h:<?= h($c('color_button_hover', '#F2B000')) ?>;--btn-t:<?= h($c('color_button_text', '#2E140C')) ?>;<?php $fd = preg_replace('/[^A-Za-z0-9 ]/', '', setting('font_display')); if ($fd): ?>--disp-set:"<?= h($fd) ?>";<?php endif; ?>}</style>
<?php $nm = setting('night_mode', 'off'); if ($nm !== 'off'): ?><script>(function(){var m=<?= json_encode($nm) ?>,d=document.documentElement,q=window.matchMedia?matchMedia('(prefers-color-scheme: dark)'):null,s=null;try{s=localStorage.getItem('tb_night')}catch(e){}function set(on){d.classList.toggle('tb-night',!!on)}d.classList.add('tb-nm-'+m);set(m==='toggle'&&s!==null?s==='1':(q&&q.matches));if(q&&q.addEventListener)q.addEventListener('change',function(e){var t=null;try{t=localStorage.getItem('tb_night')}catch(x){}if(m!=='toggle'||t===null)set(e.matches)});window.tbNight=function(){var on=!d.classList.contains('tb-night');set(on);try{localStorage.setItem('tb_night',on?'1':'0')}catch(e){}};})();</script><?php endif; ?>
<link rel="stylesheet" href="/assets/theme-extra.css?v=<?= h(asset_ver('theme-extra.css')) ?>">
<?php if (setting('skin', 'dodol') === 'dodol'): ?><link rel="stylesheet" href="/assets/skin-dodol.css?v=<?= h(asset_ver('skin-dodol.css')) ?>"><?php endif; ?>
<?php if ($nm !== 'off'): $nb = 'night-' . substr($base, 0, -4) . '.css'; ?><link rel="stylesheet" href="/assets/<?= $nb ?>?v=<?= h(asset_ver($nb)) ?>"><link rel="stylesheet" href="/assets/night-theme-extra.css?v=<?= h(asset_ver('night-theme-extra.css')) ?>"><?php if (setting('skin', 'dodol') === 'dodol'): ?><link rel="stylesheet" href="/assets/night-skin-dodol.css?v=<?= h(asset_ver('night-skin-dodol.css')) ?>"><?php endif; ?><link rel="stylesheet" href="/assets/night-base.css?v=<?= h(asset_ver('night-base.css')) ?>"><style>html.tb-night{<?= night_vars($c) ?>}</style><?php endif; ?>
<?php foreach (isset($o['ld']) ? $o['ld'] : array() as $ld): ?><script type="application/ld+json"><?= json_encode($ld, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) ?></script>
<?php endforeach; ?>
<?= verify_metas() ?><?= tracking_head() ?>
</head>
<body class="<?= h(isset($o['body']) ? $o['body'] : '') ?>"><?= tracking_body() ?>
<?php if (setting('site_mode') !== 'public'): ?><div class="tb-staging">Pratinjau admin — belum tayang untuk umum · <a href="/kelola">Dashboard</a></div><?php endif; ?>
<div class="cart-icon" id="cart-icon" onclick="showCart()"><?= icon('cartw') ?><span class="cart-count" id="cart-count">0</span></div>
<div class="cart-modal" id="cart-modal"><div class="cart-content"><button class="close-cart" onclick="hideCart()">×</button><h3>Rincian Order</h3><div id="cart-items"></div></div></div>
<?= site_header(isset($o['nav']) ? $o['nav'] : '') ?>
<?php return ob_get_clean();
}
function site_header($active) {
  $cats = categories(); $name = setting('store_name');
  $links = array(array('Beranda', '/'), array('Semua Produk', '/produk'));
  foreach ($cats as $c) if (!empty($c['in_menu'])) $links[] = array($c['name'], '/kategori/' . $c['slug']);
  $loc = setting_json('outlets'); $maps = $loc && !empty($loc[0]['maps']) ? $loc[0]['maps'] : '';
  if ($maps) $links[] = array('Lokasi Toko', $maps, true);
  foreach (menu_pages() as $mp) $links[] = array($mp['title'], '/halaman/' . $mp['slug']);
  if (articles(1)) $links[] = array('Artikel', '/artikel');
  $mpc = setting_json('menu_pc'); if ($mpc) { $links = array(); foreach ($mpc as $m) if (!isset($m['on']) || $m['on']) $links[] = array($m['t'], $m['u'], !empty($m['nw'])); }
  $mhp = setting_json('menu_hp');
  ob_start(); ?>
<header class="header"><div class="container"><div class="header-content">
<div class="logo"><div class="section" id="header"><div class="widget Header" id="Header1"><div id="header-inner"><a href="/" style="display: block"><?php if (setting('logo')): ?><img alt="<?= h($name) ?>" id="Header1_headerimg" src="<?= h(setting('logo')) ?>" style="display: block"><?php else: ?><span class="tb-logo-txt"><?= h($name) ?></span><?php endif; ?></a></div></div></div></div>
<nav aria-label="Menu utama" class="mn-dnav"><?php foreach ($links as $l): ?><a<?= $l[1] === $active ? ' class="on"' : '' ?> href="<?= h($l[1]) ?>"<?= !empty($l[2]) ? ' target="_blank" rel="noopener"' : '' ?>><?= h($l[0]) ?></a><?php endforeach; ?></nav>
<div class="search-container"><form action="/cari" class="search-form" method="get"><input class="search-input" name="q" placeholder="Cari produk..." required type="text"><button aria-label="Cari" class="search-btn" type="submit"><?= icon('search') ?></button></form></div>
<?php if (setting('night_mode', 'off') === 'toggle'): ?><button type="button" class="tb-nightbtn" aria-label="Ganti mode siang / malam" title="Mode siang / malam" onclick="window.tbNight&&tbNight()"><svg class="i-moon" viewBox="0 0 24 24" width="18" height="18" aria-hidden="true"><path fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" d="M21 12.8A9 9 0 1 1 11.2 3a7 7 0 0 0 9.8 9.8z"/></svg><svg class="i-sun" viewBox="0 0 24 24" width="18" height="18" aria-hidden="true"><g fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M2 12h2M20 12h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4"/></g></svg></button><?php endif; ?><button aria-label="Toggle Menu" class="mobile-menu-toggle" id="menuToggle"><?= icon('menu') ?></button>
<?php if ($mhp): ?><nav class="navbar-menu" id="navbarMenu"><?= menu_hp_html($mhp) ?></nav><?php else: ?><nav class="navbar-menu" id="navbarMenu"><div class="pages-menu section" id="pages-menu"><div class="widget PageList" id="PageList1"><a class="mn-home-link" href="/">Beranda</a><a class="mn-home-link" href="/produk">Semua Produk</a></div></div>
<div class="bd-menu-extra"><div class="bd-menu-title">Kategori Produk</div><?php foreach ($cats as $c): ?><a href="/kategori/<?= h($c['slug']) ?>"><?= h($c['name']) ?></a><?php endforeach; ?>
<div class="bd-menu-title">Info Toko</div><?php if ($maps): ?><a href="<?= h($maps) ?>" rel="noopener" target="_blank">Lokasi Toko</a><?php endif; ?><?php foreach (db()->query("SELECT slug, title FROM tb_pages WHERE kind='page' AND status='published' ORDER BY sort, id")->fetchAll() as $pg): ?><a href="/halaman/<?= h($pg['slug']) ?>"><?= h($pg['title']) ?></a><?php endforeach; ?><?php if (articles(1)): ?><a href="/artikel">Artikel</a><?php endif; ?></div></nav><?php endif; ?>
</div></div></header>
<?php return ob_get_clean();
}
function cat_dropdown($active = '') { ob_start(); ?>
<div class="category-dropdown"><button class="category-dropdown-btn" id="categoryDropdownBtn" type="button">Kategori Produk ▼</button><div class="category-dropdown-list" id="categoryDropdownList"><a class="<?= $active === '' ? 'active' : '' ?>" href="/produk">SEMUA</a><div class="section" id="LabelMenu"><div class="widget Label" id="Label1"><?php foreach (categories() as $c): ?><a class="<?= $active === $c['slug'] ? 'active' : '' ?>" href="/kategori/<?= h($c['slug']) ?>"><?= h($c['name']) ?></a><?php endforeach; ?></div></div></div></div>
<?php return ob_get_clean(); }

/* Bagian bawah yang sama di semua halaman (seperti tema Jakarta). */
function sec_steps() {
  $H = home_cfg(); $wa = preg_replace('/\D/', '', setting('wa'));
  if (!vis('steps') && !vis('metode')) return '';
  ob_start(); ?>
<div aria-labelledby="order-title" class="visi-misi-section" role="region">
<?php if (vis('steps')): ?><h3 class="mn-sec-h mn-reveal mn-in" data-eb="<?= eb($H['steps']['eyebrow']) ?>" id="order-title"><?= h($H['steps']['title']) ?></h3>
<div class="mnl" id="mnl-steps"><?php foreach ($H['steps']['items'] as $i => $s): ?><div class="mnl-step"><i><?= $i + 1 ?></i><?= ico($s['icon']) ?><b><?= h($s['title']) ?></b><p><?= h($s['text']) ?></p></div><?php endforeach; ?></div>
<?php if ($wa): ?><p class="mnl-steps-wa mnl">Lebih suka chat langsung? <a href="<?= h(wa_link('Halo ' . setting('store_name') . ', saya mau pesan.')) ?>" rel="noopener" target="_blank">WhatsApp <?= h(fmt_wa($wa)) ?></a></p><?php endif; ?><?php endif; ?>
<?php if (vis('metode')): ?><div class="visi-misi-grid">
<section aria-labelledby="metode-title" class="visi-card"><h4 id="metode-title"><?= h($H['metode']['title']) ?></h4><div class="tb-metode"><?= setting('order_steps') ?></div></section>
<section aria-labelledby="delivery-title" class="misi-card mnl-do mnl"><div class="mnl-do-hd"><i><?= icon('truck') ?></i><div><div class="mnl-eyebrow"><?= h($H['do']['eyebrow']) ?></div><h4 id="delivery-title"><?= h($H['do']['title']) ?></h4></div></div><p class="mnl-do-intro"><?= tb_inline($H['do']['intro']) ?></p><div class="mnl-do-grid"><?php foreach ($H['do']['items'] as $d): ?><div><i><?= ico($d['icon']) ?></i><b><?= h($d['title']) ?></b><span><?= h($d['text']) ?></span></div><?php endforeach; ?></div><div class="mnl-do-ft"><p><?= h($H['do']['footer']) ?></p><div><a class="mnl-btn" href="/produk">Pesan Sekarang</a><?php if ($wa): ?><a class="mnl-btn2" href="<?= h(wa_link('Halo ' . setting('store_name') . ', saya mau pesan delivery.')) ?>" rel="noopener" target="_blank"><?= icon('chat') ?>Tanya via WhatsApp</a><?php endif; ?></div></div></section>
</div><?php endif; ?></div>
<?php return ob_get_clean();
}
function sec_markets() {
  $H = home_cfg(); $soc = setting_json('social');
  $mk = array(); foreach (array('shopee' => 'Shopee', 'tokopedia' => 'Tokopedia', 'tiktok' => 'TikTok') as $k => $lab) if (!empty($soc[$k])) $mk[$k] = $lab;
  $logos = array('shopee' => 'https://upload.wikimedia.org/wikipedia/commons/f/fe/Shopee.svg', 'tokopedia' => 'https://upload.wikimedia.org/wikipedia/commons/a/a7/Tokopedia.svg', 'tiktok' => 'https://upload.wikimedia.org/wikipedia/id/a/a9/TikTok_logo.svg');
  if (!$mk || !vis('markets')) return '';
  ob_start(); ?>
<div class="sponsor-container"><h3 class="mn-sec-h" data-eb="<?= eb($H['markets']['eyebrow']) ?>"><?= h($H['markets']['title']) ?></h3><div class="sponsor-logos"><?php foreach ($mk as $k => $lab): ?><a href="<?= h($soc[$k]) ?>" rel="noopener" target="_blank"><img alt="<?= h(strtoupper($lab)) ?>" src="<?= h($logos[$k]) ?>"></a><?php endforeach; ?></div></div>
<?php return ob_get_clean();
}
function sec_tentang() {
  $H = home_cfg(); if (!vis('tentang')) return ''; $feat = setting_json('features');
  ob_start(); ?>
<div class="tentang-kami-container"><h3 class="mn-sec-h" data-eb="<?= eb($H['tentang']['eyebrow']) ?>"><?= h($H['tentang']['title']) ?></h3><div class="tb-tentang"><?= setting('story_text') ?><?php if ($feat): ?><ul class="mn-why"><?php foreach ($feat as $x): ?><li><?= h($x) ?></li><?php endforeach; ?></ul><?php endif; ?><?php if (setting('slogan')): ?><p><b><?= h(setting('slogan')) ?></b></p><?php endif; ?></div></div>
<?php return ob_get_clean();
}
function sec_lokasi() {
  $H = home_cfg(); $o = setting_json('outlets'); $first = $o ? $o[0] : null; if (!$first || !vis('lokasi')) return '';
  ob_start(); ?>
<div class="lokasi-toko-box"><h3 class="mn-sec-h mn-reveal mn-in" data-eb="<?= eb($H['lokasi']['eyebrow']) ?>"><?= h($H['lokasi']['title']) ?></h3><div class="map-container"><iframe allowfullscreen height="450" loading="lazy" referrerpolicy="no-referrer-when-downgrade" src="https://www.google.com/maps?q=<?= h(rawurlencode($first['lat'] . ',' . $first['lng'])) ?>&amp;z=17&amp;output=embed" style="border:0;" width="600" title="Peta <?= h($first['name']) ?>"></iframe></div><?php if (!empty($first['maps'])): ?><a class="map-link" href="<?= h($first['maps']) ?>" target="_blank" rel="noopener">Lihat di Google Maps</a><?php endif; ?></div>
<?php return ob_get_clean();
}
function sec_faq() {
  $H = home_cfg(); $faq = setting_json('faq'); if (!$faq || !vis('faq')) return '';
  ob_start(); ?>
<div class="qna-box"><h3 class="mn-sec-h mn-reveal mn-in" data-eb="<?= eb($H['faq']['eyebrow']) ?>"><?= h($H['faq']['title']) ?></h3><?php foreach ($faq as $f): ?><div class="qna-item"><button class="qna-question" type="button"><?= h($f['q']) ?></button><div class="qna-answer"><?= nl2br(h($f['a'])) ?></div></div><?php endforeach; ?></div>
<?php return ob_get_clean();
}
function yt_id($s) { $s = trim((string)$s); if (preg_match('~(?:v=|youtu\.be/|embed/|shorts/)([A-Za-z0-9_-]{11})~', $s, $m)) return $m[1]; return preg_match('~^[A-Za-z0-9_-]{11}$~', $s) ? $s : ''; }
function sec_testi() {
  $H = home_cfg(); if (!vis('testi')) return ''; $T = $H['testi'];
  return '<div aria-label="Ulasan Pelanggan" class="testi-fade-container" role="region"><h3 class="testi-title mn-sec-h" data-eb="' . eb($T['eyebrow']) . '">' . h($T['title']) . '</h3><div class="g-review-box"><div class="g-review-score">' . h($T['score']) . '</div><div class="g-stars">★★★★★</div><p>' . h($T['text']) . '</p>' . ($T['link'] ? '<a class="g-review-btn" href="' . h($T['link']) . '" rel="noopener" target="_blank">' . h($T['link_text']) . '</a>' : '') . '</div></div>';
}
function sec_video() {
  $H = home_cfg(); if (!vis('video')) return ''; $V = $H['video']; $o = '';
  foreach ($V['videos'] as $v) { $id = yt_id(isset($v['yt']) ? $v['yt'] : ''); if ($id) $o .= '<div class="video-container"><button aria-label="Putar video: ' . h($v['title']) . '" class="mn-yt" data-yt="' . h($id) . '" style="background-image:url(https://i.ytimg.com/vi/' . h($id) . '/hqdefault.jpg)" type="button"></button></div>'; }
  if ($o === '') return '';
  return '<div class="video-box"><h3 class="mn-sec-h mn-reveal mn-in" data-eb="' . eb($V['eyebrow']) . '">' . h($V['title']) . '</h3><div class="video-grid">' . $o . '</div>' . (!empty($V['more_link']) ? '<p class="mnl-yt-more"><a class="mnl-btn2" href="' . h($V['more_link']) . '" rel="noopener" target="_blank">' . h($V['more_text']) . ' ›</a></p>' : '') . '</div>';
}
function common_bottom($withSteps = true) {
  return ($withSteps ? sec_steps() : '') . sec_markets() . sec_testi() . sec_tentang() . sec_video() . sec_lokasi() . sec_faq();
}
function sosmed_box() {
  $H = home_cfg(); $soc = setting_json('social'); $wa = preg_replace('/\D/', '', setting('wa'));
  $ic = array('instagram' => 'fab fa-instagram', 'tiktok' => 'fab fa-tiktok', 'youtube' => 'fab fa-youtube', 'facebook' => 'fab fa-facebook');
  if (!vis('sosmed')) return ''; $has = false; foreach ($ic as $k => $v) if (!empty($soc[$k])) $has = true; if (!$has && !$wa) return '';
  $o = '<div class="sosmed-box"><h3 class="mn-sec-h mn-reveal mn-in" data-eb="' . eb($H['sosmed']['eyebrow']) . '">' . h($H['sosmed']['title']) . '</h3><div class="sosmed-icons">';
  foreach ($ic as $k => $cls) if (!empty($soc[$k])) $o .= '<a aria-label="' . h(ucfirst($k) . ' ' . setting('store_name')) . '" href="' . h($soc[$k]) . '" rel="noopener" target="_blank"><i class="' . $cls . '"></i></a>';
  if ($wa) $o .= '<a aria-label="WhatsApp" href="https://wa.me/' . h($wa) . '" target="_blank" rel="noopener"><i class="fab fa-whatsapp"></i></a>';
  if (setting('email')) $o .= '<a aria-label="Email" href="mailto:' . h(setting('email')) . '"><i class="fas fa-envelope"></i></a>';
  return $o . '</div></div>';
}
function foot_html($sosmed = true) {
  $o = setting_json('outlets'); $first = $o ? $o[0] : null; $wa = preg_replace('/\D/', '', setting('wa'));
  $pays = array(); if (setting('pay_qris') === '1') $pays[] = 'QRIS'; if (setting('pay_transfer') === '1') $pays[] = 'TRANSFER'; if (setting('pay_onsite') === '1') $pays[] = 'TUNAI DI TOKO';
  ob_start(); ?>
<?= $sosmed ? sosmed_box() : '' ?>
<footer class="footer"><div class="container" style="max-width:1200px;margin:0 auto;text-align:center"><div class="mn-ft">
<?php if (setting('logo')): ?><span class="mn-ft-logo"><img alt="<?= h(setting('store_name')) ?>" src="<?= h(setting('logo_footer') ?: setting('logo')) ?>"></span><?php endif; ?>
<?php if ($first): ?><p><?= nl2br(h($first['address'])) ?></p><?php endif; ?>
<p class="mn-ft-k">Jam Buka</p><p>Setiap hari, <?= h(str_replace(':', '.', setting('hours_open'))) ?> – <?= h(str_replace(':', '.', setting('hours_close'))) ?> WIB</p>
<?php if (setting('halal_badge', '1') === '1'): ?><p class="mn-ft-k">Sertifikat</p><div class="mn-ft-halal"><?= halal_img('hl-ft') ?><span><b>Halal Indonesia</b><?php if (setting('halal_id')): ?><small><?= h(setting('halal_id')) ?></small><?php endif; ?></span></div><?php endif; ?>
<?php if ($pays): ?><p class="mn-ft-k">Pembayaran</p><div class="mn-ft-pay"><?php foreach ($pays as $p): ?><span><?= h($p) ?></span><?php endforeach; ?></div><?php endif; ?>
</div>
<?php $mft = setting_json('menu_ft'); if ($mft): ?><p class="mn-ft-links"><?php $fi = 0; foreach ($mft as $m): if (isset($m['on']) && !$m['on']) continue; ?><?= $fi++ ? '<i>|</i>' : '' ?><a href="<?= h($m['u']) ?>"<?= !empty($m['nw']) ? ' target="_blank" rel="noopener"' : '' ?>><?= h($m['t']) ?></a><?php endforeach; ?></p><?php else: ?><p class="mn-ft-links"><?php $pl = db()->query("SELECT slug, title FROM tb_pages WHERE kind='page' AND status='published' ORDER BY sort, id")->fetchAll(); foreach ($pl as $i => $pg): ?><?= $i ? '<i>|</i>' : '' ?><a href="/halaman/<?= h($pg['slug']) ?>"><?= h($pg['title']) ?></a><?php endforeach; ?><?php if (articles(1)): ?><i>|</i><a href="/artikel">Artikel</a><?php endif; ?></p><?php endif; ?>
<?php $F = home_cfg(); $F = isset($F['footer']) ? $F['footer'] : array(); if (!empty($F['note'])): ?><p class="mn-ft-note"><?php if (!empty($F['note_link'])): ?><a href="<?= h($F['note_link']) ?>" rel="noopener" target="_blank"><?= h($F['note']) ?></a><?php else: ?><?= h($F['note']) ?><?php endif; ?></p><?php endif; ?>
<p class="mn-ft-copy">Copyright © <?= h(setting('company') ?: setting('store_name')) ?></p>
</div></footer>
<?php if ($wa): ?><a aria-label="Chat WhatsApp" href="<?= h(wa_link('Halo ' . setting('store_name') . ', saya mau tanya produk.')) ?>" id="tk-wa-float" rel="noopener" target="_blank"><?= icon('wa') ?></a><?php endif; ?>
<script>window.TOKO_CONFIG=<?= json_encode(toko_config(), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) ?>;</script>
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
<script src="/assets/toko-checkout.js?v=<?= h(asset_ver('toko-checkout.js')) ?>"></script>
<script src="/assets/theme.js?v=<?= h(asset_ver('theme.js')) ?>"></script>
</body></html>
<?php return ob_get_clean();
}

/* ---------------- Kartu produk (persis kartu Jakarta) ---------------- */
function card($p) {
  $url = '/produk/' . $p['slug']; $id = 'p' . (int)$p['id'];
  $coret = 0; foreach ($p['variants'] as $v) if (!empty($v['coret']) && (int)$v['price'] === (int)$p['price_min']) $coret = (int)$v['coret'];
  $disc = $coret > $p['price_min'] ? round((1 - $p['price_min'] / $coret) * 100) : 0;
  ob_start(); ?>
<div class="post mn-reveal mn-in<?= $p['habis'] ? ' tb-habis' : '' ?>">
<div class="post-image-wrapper"><a href="<?= h($url) ?>" title="Buka halaman produk"><img alt="<?= h($p['name']) ?>" class="post-image" decoding="async" loading="lazy" src="<?= h($p['photo'] ?: setting('logo')) ?>"<?= $p['photo'] ? '' : ' style="object-fit:contain;padding:18%;background:var(--mn-gold)"' ?>></a><?php if ($disc): ?><span class="discount-badge">-<?= $disc ?>%</span><?php elseif ($p['badge']): ?><span class="discount-badge tb-badge"><?= h($p['badge']) ?></span><?php endif; ?></div>
<h3 class="post-title"><a href="<?= h($url) ?>"><?= h($p['name']) ?></a></h3>
<div class="meta-box"><?php if (setting('type_delivery') === '1' && $p['mode'] === 'cart'): ?><span class="badge-icon gratis-ongkir-icon"><svg viewBox="0 0 24 24"><path d="M3 6h13v9H3V6zm15 0h3a1 1 0 0 1 1 1v5h-4V6zm0 7h4v2a1 1 0 0 1-1 1h-3v-3zM5.5 20a1.5 1.5 0 1 0 0-3 1.5 1.5 0 0 0 0 3zm11 0a1.5 1.5 0 1 0 0-3 1.5 1.5 0 0 0 0 3z"></path></svg> Antar Express</span><?php endif; ?>
<?php if (setting('halal_badge', '1') === '1'): ?><span class="badge-icon halal-certified"><?= halal_img('hl-badge') ?> Halal Indonesia</span><?php endif; ?>
<?php if (count($p['variants']) > 1): ?><span class="rating-info"><span class="sold"><?= count($p['variants']) ?> pilihan ukuran</span></span><?php endif; ?></div>
<div class="price-tag"><?php if ($coret > $p['price_min']): ?><span class="price-coret-format" data-tk="1"><?= rp($coret) ?></span><?php endif; ?><span class="price-format" data-tk="1"><?= ($p['price_max'] > $p['price_min'] ? '<small class="tb-mulai">mulai </small>' : '') . rp($p['price_min']) ?></span></div>
<?php if ($p['mode'] === 'form'): ?><a class="cart-button" href="<?= h($url) ?>"><span class="lbl-full">Pesan Sekarang</span><span class="lbl-short">Pesan</span></a>
<?php elseif ($p['habis']): ?><button class="cart-button tk-habis" disabled>Stok Habis</button>
<?php else: ?><button class="cart-button" onclick="addToCartWithVariation(<?= h(jenc($p['name'])) ?>, 'price-<?= $id ?>')"><span class="lbl-full">Tambah ke Keranjang</span><span class="lbl-short">+ Keranjang</span></button><?php endif; ?>
<a class="cart-button detail-button" href="<?= h($url) ?>">Detail Produk</a>
<?= $p['mode'] === 'cart' ? variation_body($p) : '' ?>
</div>
<?php return ob_get_clean();
}
function product_grid($list, $cls = 'product-grid mn-home-grid') {
  $o = '<div class="' . $cls . '">'; foreach ($list as $p) $o .= card($p); return $o . '</div>';
}
function halal_img($cls = 'hl-ic') { return '<img alt="Logo Halal Indonesia" class="' . $cls . '" loading="lazy" src="' . h(setting('halal_logo') ?: '/assets/logo-halal-indonesia.png') . '">'; }
function ico($k) { return $k === 'halal' ? halal_img() : icon($k); }
function trust_icon($t) {
  if (!empty($t['image'])) return '<img alt="' . h($t['title']) . '" class="lhi" height="70" loading="lazy" src="' . h($t['image']) . '" width="40">';
  if ($t['icon'] === 'halal') return halal_img('lhi');
  return ico($t['icon']);
}

/* ---------------- Beranda ---------------- */
function page_home() {
  $H = home_cfg(); $wa = preg_replace('/\D/', '', setting('wa'));
  $faq = setting_json('faq'); $ld = array(store_ld(), array('@context' => 'https://schema.org', '@type' => 'WebSite', 'name' => setting('store_name'), 'url' => canon_url('/')));
  if ($faq) $ld[] = array('@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => array_map(function ($f) { return array('@type' => 'Question', 'name' => $f['q'], 'acceptedAnswer' => array('@type' => 'Answer', 'text' => $f['a'])); }, $faq));
  $all = products(); $bySlug = array(); foreach ($all as $p) $bySlug[$p['slug']] = $p;
  echo head_html(array('canon' => '/', 'ld' => $ld, 'body' => 'mnl-home', 'nav' => '/'));
  $S = array(); $cut = function ($k) use (&$S) { $S[$k] = ob_get_clean(); ob_start(); }; ob_start();
  $hero = $H['hero']; if (vis('hero')): ?>
<section class="mnl" id="mnl-hero"><div class="mnl-wrap<?= !empty($hero['ornament']) ? ' has-orn' : '' ?>"><?php if (!empty($hero['ornament'])): ?><img alt="" aria-hidden="true" class="tb-orn" src="<?= h($hero['ornament']) ?>"><?php endif; ?><?php if (!empty($hero['deco_left'])): ?><img alt="Ondel-ondel" class="tb-deco l" src="<?= h($hero['deco_left']) ?>"><?php endif; ?><?php if (!empty($hero['deco_right'])): ?><img alt="Ondel-ondel" class="tb-deco r" src="<?= h($hero['deco_right']) ?>"><?php endif; ?><?php if ($hero['chip_text'] && (!isset($hero['chip_show']) || $hero['chip_show'] === '1')): ?><a class="mnl-leb-chip" href="<?= h($hero['chip_link'] ?: '#') ?>"><?php if ($hero['chip_label']): ?><span><?= h($hero['chip_label']) ?></span><?php endif; ?><?= h($hero['chip_text']) ?> ›</a><?php endif; ?>
<div class="mnl-eyebrow"><?= h($hero['eyebrow']) ?></div><h2 class="mnl-h"><?= h($hero['title']) ?></h2><p class="mnl-sub"><?= h($hero['sub']) ?></p>
<div class="mnl-cta"><a class="mnl-btn" href="<?= h($hero['cta_link'] ?: '/produk') ?>"><?= icon('gift') ?><?= h($hero['cta']) ?></a><?php if ($wa): ?><a class="mnl-btn2" href="<?= h(wa_link('Halo ' . setting('store_name') . ', saya mau tanya produk.')) ?>" rel="noopener" target="_blank"><?= icon('chat') ?><?= h($hero['cta2']) ?></a><?php endif; ?></div>
<?php if ($hero['line_title'] && (!isset($hero['line_show']) || $hero['line_show'] === '1')): ?><a class="mnl-5a-line" href="<?= h($hero['line_link'] ?: '#') ?>"><b><?= h($hero['line_title']) ?></b><i><?= h($hero['line_text']) ?> ›</i></a><?php endif; ?></div></section><?php endif; ?>
<?php $cut('hero'); $bn = array_values(array_filter($H['banners'], function ($b) { return !empty($b['image']) || !empty($b['title']); })); $composed = false; foreach ($bn as $b) if (empty($b['image'])) $composed = true; if (!vis('banners')) $bn = array(); if ($bn): ?>
<div class="carousel slide<?= $composed ? ' tb-composed' : '' ?>" data-ride="carousel" data-interval="5000" id="promo-slider"><div class="carousel-inner"><?php foreach ($bn as $i => $b): ?><div class="carousel-item<?= $i ? '' : ' active' ?>">
<?php if (!empty($b['image'])): ?><a aria-label="<?= h($b['alt']) ?>" href="<?= h($b['link'] ?: '/produk') ?>"><img alt="<?= h($b['alt']) ?>" class="d-block w-100" src="<?= h($b['image']) ?>"<?= $i ? ' loading="lazy"' : ' fetchpriority="high"' ?>></a>
<?php else: $bp = !empty($b['product']) && isset($bySlug[$b['product']]) ? $bySlug[$b['product']]['photo'] : ''; ?><a class="tb-slide" href="<?= h($b['link'] ?: '/produk') ?>"><span class="tb-slide-tx"><?php if (!empty($b['eyebrow'])): ?><span class="eb"><?= h($b['eyebrow']) ?></span><?php endif; ?><b><?= h($b['title']) ?></b><?php if (!empty($b['text'])): ?><span class="tx"><?= h($b['text']) ?></span><?php endif; ?><?php if (!empty($b['button'])): ?><span class="bt"><?= h($b['button']) ?> ›</span><?php endif; ?></span><span class="tb-slide-ph"><img alt="<?= h($b['alt'] ?: $b['title']) ?>" src="<?= h($bp ?: setting('logo')) ?>"<?= $i ? ' loading="lazy"' : '' ?><?= $bp ? '' : ' class="lg"' ?>></span></a><?php endif; ?>
</div><?php endforeach; ?></div>
<?php if (count($bn) > 1): ?><a class="carousel-control-prev" data-slide="prev" href="#promo-slider" role="button"><span class="carousel-control-prev-icon"></span><span class="sr-only">Sebelumnya</span></a><a class="carousel-control-next" data-slide="next" href="#promo-slider" role="button"><span class="carousel-control-next-icon"></span><span class="sr-only">Berikutnya</span></a><?php endif; ?></div>
<?php endif; ?>
<?php $cut('banners'); if ($H['trust'] && vis('trust')): ?><div class="mn-trust<?= $bn ? '' : ' tb-nobanner' ?>"><?php foreach ($H['trust'] as $t): ?><div><?= trust_icon($t) ?><span><b><?= h($t['title']) ?></b><small><?= h($t['sub']) ?></small></span></div><?php endforeach; ?></div><?php endif; ?>
<?php $cut('trust'); ?><div class="home-intro"<?= vis('intro') ? '' : ' style="position:absolute;width:1px;height:1px;overflow:hidden;clip:rect(0 0 0 0)"' ?>><h1><?= h($H['intro']['title']) ?></h1><p><?= h($H['intro']['text']) ?></p><?php if ($H['intro']['rating']): ?><a class="g-rating" href="<?= h($H['intro']['rating_link']) ?>" rel="noopener" target="_blank"><span class="g-stars">★★★★★</span><span class="g-text"><b><?= h($H['intro']['rating']) ?></b> <?= h($H['intro']['rating_text']) ?></span><span class="g-link">Lihat di Google Maps ›</span></a><?php endif; ?></div>
<?php $cut('intro'); $pk = $H['pick']; if (vis('pick')): ?>
<section class="mnl" id="mnl-pick"><div class="mnl-wrap"><div class="mnl-eyebrow"><?= h($pk['eyebrow']) ?></div><h3 class="mnl-h"><?= h($pk['title']) ?></h3><p class="mnl-sub"><?= h($pk['sub']) ?></p>
<div class="mnl-cards"><?php foreach ($pk['cards'] as $cd):
  $img = $cd['image']; if (!$img) foreach ($cd['options'] as $op) if (isset($bySlug[$op['product']]) && $bySlug[$op['product']]['photo']) { $img = $bySlug[$op['product']]['photo']; break; } ?>
<div class="mnl-card"><div class="mnl-card-img" style="background-image:url(<?= h($img ?: setting('logo')) ?>)<?= $img ? '' : ';background-size:50%;background-repeat:no-repeat;background-position:center;background-color:var(--mn-gold)' ?>"></div><div class="mnl-card-b"><div class="mnl-card-t"><?= ico($cd['icon']) ?><?= h($cd['title']) ?></div><p class="mnl-card-d"><?= h($cd['desc']) ?></p>
<?php foreach ($cd['options'] as $op): $pp = isset($bySlug[$op['product']]) ? $bySlug[$op['product']] : null; if (!$pp) continue; $price = $pp['price_min']; foreach ($pp['variants'] as $v) if ($v['name'] === $op['variant']) $price = (int)$v['price']; ?>
<a class="mnl-opt" href="/produk/<?= h($pp['slug']) ?>"><span><b><?= h($op['label'] ?: $pp['name']) ?></b><small><?= h($op['sub']) ?></small></span><span class="mnl-pr"><?= rp($price) ?></span></a><?php endforeach; ?></div></div>
<?php endforeach; ?></div>

</div></section><?php endif; ?>
<?php $cut('pick'); $sh = $H['shelf']; if (vis('shelf')): ?><section class="mnl" id="mnl-shelfsec"><div class="mnl-wrap"><div class="mnl-shelf"><div class="ey"><?= icon('hourglass') ?><?= h($sh['eyebrow']) ?></div><h4><?= h($sh['title']) ?></h4><div class="q"><?php foreach ($sh['badges'] as $b): ?><span><?= icon('check') ?><?= h($b) ?></span><?php endforeach; ?></div><p class="s"><?= h($sh['text']) ?></p><ul><?php foreach ($sh['items'] as $it): ?><li><em><?= h($it['n']) ?><u><?= h($it['unit']) ?></u></em><span><?= h($it['label']) ?></span></li><?php endforeach; ?></ul><small><?= h($sh['note']) ?></small></div></div></section><?php endif; ?>
<?php $cut('shelf'); $g = $H['gift']; if (vis('gift')): ?>
<section class="mnl" id="mnl-gift"><div class="mnl-wrap"><div class="mnl-gift-in"><div><div class="mnl-eyebrow"><?= h($g['eyebrow']) ?></div><h3 class="mnl-h"><?= h($g['title']) ?></h3><p class="mnl-sub"><?= h($g['sub']) ?></p><div class="mnl-gift-cta"><a class="mnl-btn" href="#mnl-pick"><?= h($g['cta']) ?></a><?php if ($wa): ?><a class="mnl-btn2" href="<?= h(wa_link('Halo ' . setting('store_name') . ', saya mau kirim dodol sebagai hadiah.')) ?>" rel="noopener" target="_blank">Tanya via WhatsApp</a><?php endif; ?></div></div><ol class="mnl-gift-steps"><?php foreach ($g['steps'] as $i => $s): ?><li><i><?= $i + 1 ?></i><span><?= tb_inline($s) ?></span></li><?php endforeach; ?></ol></div></div></section>
<?php endif; $cut('gift'); $b = $H['b2b']; if (vis('b2b') && $wa): ?>
<div class="mnl-b2b"><div class="mnl-b2b-in"><span aria-hidden="true" class="mnl-b2b-ic"><?= icon('boxes') ?></span><div class="mnl-b2b-t"><b><?= h($b['title']) ?></b><span><?= h($b['sub']) ?></span></div><a class="mnl-b2b-a" href="<?= h(wa_link('Halo ' . setting('store_name') . ', saya mau konsultasi pesanan acara.')) ?>" rel="noopener" target="_blank"><?= h($b['link_text']) ?></a></div></div>
<?php endif; $cut('b2b'); $best = array_values(array_filter($all, function ($p) { return (int)$p['featured'] === 1; })); if (vis('best') && $best): ?>
<div class="produk-unggulan-container"><h3 class="mn-sec-h mn-reveal mn-in" data-eb="<?= eb($H['best']['eyebrow']) ?>"><?= h($H['best']['title']) ?></h3><div class="slider-wrapper" id="sliderProduk"><?php foreach ($best as $p): ?><div class="product-card"><div class="img-wrapper"><img alt="<?= h($p['name']) ?>" decoding="async" height="400" loading="lazy" src="<?= h($p['photo'] ?: setting('logo')) ?>" width="400"></div><h4><?= h($p['name']) ?></h4><p><?= h($p['tagline']) ?></p><a href="/produk/<?= h($p['slug']) ?>">Detail Produk</a></div><?php endforeach; ?></div></div>
<?php endif; ?>
<?php $cut('best'); if (vis('kat')): ?><section class="mnl" id="mnl-kat"><div class="mnl-wrap"><div class="mnl-eyebrow"><?= h($H['kat']['eyebrow']) ?></div><h3 class="mnl-h"><?= h($H['kat']['title']) ?></h3><div class="mnl-kat-g"><?php foreach (categories() as $c): $items = array_filter($all, function ($p) use ($c) { return (int)$p['category_id'] === (int)$c['id']; }); $first = reset($items); $img = $c['image'] ?: ($first ? $first['photo'] : ''); ?>
<a class="mnl-kat-c" href="/kategori/<?= h($c['slug']) ?>"><span class="im"><img alt="<?= h($c['name']) ?>" decoding="async" height="400" loading="lazy" src="<?= h($img ?: setting('logo')) ?>" width="400"<?= $img ? '' : ' style="object-fit:contain;padding:16%"' ?>></span><b><?= h($c['name']) ?></b><small><?= count($items) ?> produk ›</small></a><?php endforeach; ?></div></div></section><?php endif; ?>
<?php $cut('kat'); ?><?= cat_dropdown() ?>
<div class="main section" id="main"><div class="widget Blog" id="Blog1"><div class="container"><?php if (vis('grid')): ?><h2 class="tb-grid-h"><?= h($H['grid']['title']) ?></h2><?php $lim = max(0, (int)(isset($H['grid']['limit']) ? $H['grid']['limit'] : 8)); ?><?= product_grid($lim ? array_slice($all, 0, $lim) : $all) ?><?php if (!empty($H['grid']['more_text'])): ?><div class="tb-more"><a class="mnl-btn" href="/produk"><?= h($H['grid']['more_text']) ?> <span aria-hidden="true">›</span></a><small><?= count($all) ?> produk dodol Betawi</small></div><?php endif; ?><?php endif; ?>
</div></div></div>
<?php $cut('grid'); $arts = vis('articles') ? articles(4) : array(); if ($arts): ?><div class="container"><div class="blog-article-list"><h3 class="mn-sec-h" data-eb="Artikel">Cerita &amp; Tips</h3><?php foreach ($arts as $a): ?><a class="tb-art" href="/artikel/<?= h($a['slug']) ?>"><?php if ($a['image']): ?><img src="<?= h($a['image']) ?>" alt="<?= h($a['title']) ?>" loading="lazy"><?php endif; ?><span><b><?= h($a['title']) ?></b><small><?= h(mb_strimwidth(trim(preg_replace('/\s+/', ' ', strip_tags($a['content']))), 0, 110, '…')) ?></small></span></a><?php endforeach; ?></div></div><?php endif; ?>
<?php $cut('articles'); ?>
<?php $st = $H['story']; $rv = $H['reviews']; $simg = $st['image'] ?: (isset($bySlug['dodol-betawi-lonjoran']) ? $bySlug['dodol-betawi-lonjoran']['photo'] : ''); ?>
<?php if (vis('story') || vis('reviews')): ?><section class="mnl" id="mnl-story"><div class="mnl-wrap"><?php if (vis('story')): ?><div class="mnl-story-in"><figure class="mnl-story-ph"><img alt="<?= h($st['caption']) ?>" decoding="async" loading="lazy" src="<?= h($simg ?: setting('logo')) ?>"><figcaption><?= h($st['caption']) ?></figcaption></figure><div class="mnl-story-tx"><div class="mnl-eyebrow"><?= h($st['eyebrow']) ?></div><h3 class="mnl-h"><?= h($st['title']) ?></h3><?= tb_paras($st['text'], 'mnl-sub') ?>
<div class="mnl-trust"><?php foreach ($st['trust'] as $t): ?><div><i><?= ico($t['icon']) ?></i><span><b><?= h($t['title']) ?></b><small><?= h($t['sub']) ?></small></span></div><?php endforeach; ?></div><?php if ($st['more_link']): ?><a class="mnl-btn2" href="<?= h($st['more_link']) ?>" id="mnl-story-more"><?= h($st['more_text']) ?></a><?php endif; ?></div></div><?php endif; ?>
<?php if (vis('reviews')): ?><div id="mnl-rev"><div class="mnl-eyebrow"><?= h($rv['eyebrow']) ?></div><h3 class="mnl-h"><?= h($rv['title']) ?></h3><div class="mnl-proof"><?php foreach ($rv['sources'] as $s): ?><div><b><?= h($s['score']) ?></b><span><span class="st">★★★★★</span><small><strong><?= h($s['name']) ?></strong> · <?= h($s['count']) ?></small><?php if ($s['link']): ?><a class="mnl-proof-a" href="<?= h($s['link']) ?>" rel="noopener" target="_blank"><?= h($s['link_text']) ?></a><?php endif; ?></span></div><?php endforeach; ?></div>
<div class="mnl-revs"><?php foreach ($rv['items'] as $r): ?><figure class="mnl-rv"><div aria-label="5 dari 5 bintang" class="st">★★★★★</div><blockquote><?= h($r['text']) ?></blockquote><figcaption><b><?= h($r['name']) ?></b> · <?= h($r['source']) ?></figcaption></figure><?php endforeach; ?></div><?php if ($rv['all_link']): ?><a class="mnl-rev-src" href="<?= h($rv['all_link']) ?>" rel="noopener" target="_blank"><?= h($rv['all_text']) ?></a><?php endif; ?></div><?php endif; ?>
</div></section><?php endif; ?>
<?php $cut('story'); echo sec_steps(); $cut('steps'); echo sec_markets(); $cut('markets'); echo sec_testi(); $cut('testi'); echo sec_tentang(); $cut('tentang'); echo sec_video(); $cut('video'); echo sec_lokasi(); $cut('lokasi'); echo sec_faq(); $cut('faq'); $e = $H['end']; if (vis('end')): ?>
<section class="mnl" id="mnl-end"><div class="mnl-wrap"><div class="mnl-end-in"><div class="mnl-eyebrow"><?= h($e['eyebrow']) ?></div><h3 class="mnl-h"><?= h($e['title']) ?></h3><p class="mnl-sub"><?= h($e['sub']) ?></p><div class="mnl-end-cta"><a class="mnl-btn" href="#mnl-pick"><?= h($e['cta']) ?></a><?php if ($wa): ?><a class="mnl-btn2" href="<?= h(wa_link('Halo ' . setting('store_name') . ', saya mau pesan.')) ?>" rel="noopener" target="_blank">Tanya via WhatsApp</a><?php endif; ?></div><?php if ($e['market_text']): ?><p class="mnl-end-mk"><?= h($e['market_text']) ?></p><?php endif; ?></div></div></section><?php endif; ?>
<?php $cut('end'); echo sosmed_box(); $S['sosmed'] = ob_get_clean();
  foreach (home_order() as $k) if (isset($S[$k]) && trim($S[$k]) !== '') echo '<span class="tb-sec-a" id="sec-' . h($k) . '"></span>' . $S[$k];
  echo foot_html(false);
}

/* ---------------- Katalog & kategori ---------------- */
function page_catalog($cat, $q = '') {
  $list = $q !== '' ? array_values(array_filter(products(), function ($p) use ($q) { return mb_stripos($p['name'] . ' ' . strip_tags($p['description']) . ' ' . $p['tagline'], $q) !== false; })) : ($cat ? products("status='published' AND category_id=?", array($cat['id'])) : products());
  $title = $q !== '' ? 'Hasil pencarian "' . $q . '" — ' . setting('store_name') : ($cat ? $cat['name'] . ' — ' . setting('store_name') : 'Semua Produk — ' . setting('store_name'));
  $desc = $cat ? ($cat['seo_desc'] ?: mb_substr(strip_tags($cat['intro']), 0, 155)) : setting('seo_desc');
  list($cr, $cld) = crumbs($cat ? array(array('Beranda', '/'), array($cat['name'], '/kategori/' . $cat['slug'])) : array(array('Beranda', '/'), array('Semua Produk', '/produk')));
  $il = array('@context' => 'https://schema.org', '@type' => 'ItemList', 'itemListElement' => array()); $i = 1; foreach ($list as $p) $il['itemListElement'][] = array('@type' => 'ListItem', 'position' => $i++, 'url' => canon_url('/produk/' . $p['slug']), 'name' => $p['name']);
  echo head_html(array('title' => $title, 'desc' => $desc, 'canon' => $cat ? '/kategori/' . $cat['slug'] : '/produk', 'ld' => array($cld, $il), 'image' => $cat ? $cat['image'] : '', 'body' => 'label mn-page', 'nav' => $cat ? '/kategori/' . $cat['slug'] : '/produk'));
  echo cat_dropdown($cat ? $cat['slug'] : ''); ?>
<div class="main section" id="main"><div class="widget Blog" id="Blog1"><div class="container"><?= $cr ?>
<div class="tb-cat-head"><h1 class="mn-kat-h1"><?= h($q !== '' ? 'Hasil pencarian: ' . $q : ($cat ? $cat['name'] : 'Semua Produk')) ?></h1><?php if ($cat && $cat['intro']): ?><div class="tb-cat-intro"><?= $cat['intro'] ?></div><?php endif; ?></div>
<?php if ($cat || $q !== ''): ?><?= product_grid($list, 'product-grid') ?><?php if (!$list): ?><p class="tb-empty">Produk tidak ditemukan. <a href="/produk">Lihat semua produk</a></p><?php endif; ?>
<?php else: ?><div class="mn-katalog"><?php foreach (categories() as $c): $items = array_values(array_filter($list, function ($p) use ($c) { return (int)$p['category_id'] === (int)$c['id']; })); if (!$items) continue; ?>
<section class="mn-kat-sec"><div class="mn-kat-head"><h2><?= h($c['name']) ?></h2><span><?= count($items) ?> produk</span></div><?= product_grid($items, 'product-grid') ?></section><?php endforeach; ?></div><?php endif; ?>
</div></div></div>
<?= common_bottom(true) ?>
<?php echo foot_html();
}

/* ---------------- Produk ---------------- */
function page_product($p) {
  $cat = category_by('id', $p['category_id']); $url = '/produk/' . $p['slug']; $id = 'p' . (int)$p['id'];
  $desc = $p['seo_desc'] ?: mb_substr(trim(preg_replace('/\s+/', ' ', strip_tags($p['tagline'] . ' ' . $p['description']))), 0, 155);
  list($cr, $cld) = crumbs(array_values(array_filter(array(array('Beranda', '/'), $cat ? array($cat['name'], '/kategori/' . $cat['slug']) : null, array($p['name'], $url)))));
  $imgs = array_map('canon_url', $p['photos']);
  $avail = $p['habis'] ? 'https://schema.org/OutOfStock' : ($p['mode'] === 'form' ? 'https://schema.org/PreOrder' : 'https://schema.org/InStock');
  $offers = count($p['variants']) > 1 ? array('@type' => 'AggregateOffer', 'priceCurrency' => 'IDR', 'lowPrice' => $p['price_min'], 'highPrice' => $p['price_max'], 'offerCount' => count($p['variants']), 'availability' => $avail, 'url' => canon_url($url))
    : array('@type' => 'Offer', 'priceCurrency' => 'IDR', 'price' => $p['price_min'], 'availability' => $avail, 'url' => canon_url($url), 'itemCondition' => 'https://schema.org/NewCondition');
  $ld = array('@context' => 'https://schema.org', '@type' => 'Product', 'name' => $p['name'], 'description' => $desc, 'sku' => 'P' . $p['id'], 'brand' => array('@type' => 'Brand', 'name' => setting('store_name')), 'offers' => $offers);
  if ($imgs) $ld['image'] = $imgs; if ($cat) $ld['category'] = $cat['name'];
  echo head_html(array('title' => ($p['seo_title'] ?: $p['name'] . ' | ' . setting('store_name')), 'desc' => $desc, 'canon' => $url, 'image' => $p['photo'], 'og_type' => 'product', 'ld' => array($ld, $cld), 'body' => 'mnl-item mn-bar-on single-item'));
  echo cat_dropdown($cat ? $cat['slug'] : '');
  $H = home_cfg(); $rate = $H['intro']['rating'];
  $coret = 0; foreach ($p['variants'] as $v) if (!empty($v['coret']) && (int)$v['price'] === (int)$p['price_min']) $coret = (int)$v['coret'];
  $info = array(); if ($p['shelf_life']) $info[] = array('clock', 'Umur Simpan ' . $p['shelf_life'], 'Simpan di tempat sejuk & kering');
  if (setting('halal_badge', '1') === '1') $info[] = array('halal', 'Halal Indonesia', setting('halal_id') ?: 'Bersertifikat BPJPH'); $info[] = array('bowl', 'Produksi Sendiri', 'Fresh dari dapur kami'); ?>
<div class="main section" id="main"><div class="widget Blog" id="Blog1"><div class="container"><?= $cr ?>
<div class="container single-post-center"><div class="single-post" data-mn="1">
<h1><?php if (setting('brand_prefix')): ?><span class="mn-eb"><?= h(setting('brand_prefix')) ?></span><span class="mn-sep"> - </span><?php endif; ?><?= h($p['name']) ?></h1><?php if ($rate): ?><a class="mnl" href="<?= h($H['intro']['rating_link']) ?>" id="mnl-rate" rel="noopener" target="_blank"><span class="s">★★★★★</span><b><?= h($rate) ?></b> di Google Maps <span class="l">Lihat ulasan ›</span></a><?php endif; ?>
<div class="post-body">
<?php if ($p['tagline']): ?><h4 style="text-align:left;"><?= h($p['tagline']) ?></h4><?php endif; ?>
<div><div style="align-items:center;display:flex;flex-direction:column;margin:auto;max-width:500px;">
<div id="previewArea" style="background:#fff;border:1px solid #ddd;padding:10px;width:100%;"><img alt="<?= h($p['name']) ?>" fetchpriority="high" id="mainImage" src="<?= h($p['photo'] ?: setting('logo')) ?>" style="height:auto;width:100%;"><?php if ($coret > $p['price_min']): ?><span class="discount-badge">-<?= round((1 - $p['price_min'] / $coret) * 100) ?>%</span><?php endif; ?></div>
<?php if (count($p['photos']) > 1): ?><div style="display:flex;flex-wrap:wrap;gap:10px;justify-content:center;margin-top:10px;"><?php foreach ($p['photos'] as $ph): ?><img alt="<?= h($p['name']) ?>" onclick="showImage(this.src)" src="<?= h($ph) ?>" style="border:1px solid #ccc;cursor:pointer;height:auto;padding:2px;width:60px;"><?php endforeach; ?></div><?php endif; ?>
</div>
<blockquote><b><?= h(setting('store_name')) ?> - <?= h(setting('tagline')) ?></b></blockquote>
<div><div class="mnl" id="mn-item-info"><div class="mnl-trust"><?php foreach ($info as $t): ?><div><i><?= ico($t[0]) ?></i><span><b><?= h($t[1]) ?></b><small><?= h($t[2]) ?></small></span></div><?php endforeach; ?></div></div>
<?php if (count($p['variants']) > 1): ?><h4><strong>Pilihan Ukuran</strong></h4><div class="tb-vars"><?php foreach ($p['variants'] as $v): ?><span class="tb-var<?= !empty($v['habis']) ? ' off' : '' ?>"><b><?= h($v['name']) ?></b><i><?= rp($v['price']) ?><?= !empty($v['habis']) ? ' · habis' : '' ?></i></span><?php endforeach; ?></div><?php endif; ?>
<?php if ($p['mode'] === 'form') echo inquiry_form($p); ?>
<h4><strong>Deskripsi Produk</strong></h4><div class="tb-desc"><?= preg_replace('#^\s*(<div[^>]*>\s*)?<(h[1-6]|p|b|strong)[^>]*>\s*(<[^>]+>\s*)*Deskripsi Produk:?\s*(<[^>]+>\s*)*</\2>#iu', '$1', $p['description'], 1) ?></div>
<?php $why = setting_json('why_items'); if (!$why) $why = setting_json('features'); if (setting('why_show') === '1' && $why): ?><h4><strong><?= h(setting('why_title')) ?></strong></h4><ul class="mn-why"><?php foreach ($why as $w) if (trim($w) !== ''): ?><li><?= h($w) ?></li><?php endif; ?></ul><?php endif; ?>
</div></div></div>
<div class="mn-buy"><div class="price-tag"><?php if ($coret > $p['price_min']): ?><span class="price-coret-format" data-tk="1"><?= rp($coret) ?></span><?php endif; ?><span class="price-format" data-tk="1"><?= ($p['price_max'] > $p['price_min'] ? '<small class="tb-mulai">mulai </small>' : '') . rp($p['price_min']) ?></span></div>
<div class="mn-btns"><?php if ($p['mode'] === 'form'): ?><a class="cart-button" href="#inq">Isi Formulir Pesanan</a><?php elseif ($p['habis']): ?><button class="cart-button tk-habis" disabled>Stok Habis</button><?php else: ?><button class="cart-button" onclick="addToCartWithVariation(<?= h(jenc($p['name'])) ?>, 'price-<?= $id ?>')">Tambah ke Keranjang</button><?php endif; ?>
<button class="cart-button" onclick="shareProduct(<?= h(jenc($p['name'])) ?>, <?= h(jenc(canon_url($url))) ?>)" style="margin-top:8px;background:#2196f3;">Bagikan</button></div></div>
<?= $p['mode'] === 'cart' ? variation_body($p) : '' ?>
<?php $rel = products("status='published' AND category_id=? AND id<>?", array($p['category_id'], $p['id'])); if (!$rel) $rel = array_slice(array_values(array_filter(products(), function ($x) use ($p) { return $x['id'] != $p['id']; })), 0, 4);
if ($rel): ?><div id="related-posts" style="margin:40px 0 0 0;"><h3 style="font-size:1.2em;margin-bottom:16px;">Produk Terkait</h3><?= product_grid(array_slice($rel, 0, 4), 'product-grid') ?></div><?php endif; ?>
</div></div>
</div></div></div>
<?= common_bottom(true) ?>
<?php echo foot_html();
}

/* ---------------- Halaman & artikel ---------------- */
function page_static($pg) {
  $isArt = $pg['kind'] === 'article'; $url = ($isArt ? '/artikel/' : '/halaman/') . $pg['slug'];
  list($cr, $cld) = crumbs($isArt ? array(array('Beranda', '/'), array('Artikel', '/artikel'), array($pg['title'], $url)) : array(array('Beranda', '/'), array($pg['title'], $url)));
  $desc = $pg['seo_desc'] ?: mb_substr(trim(preg_replace('/\s+/', ' ', strip_tags($pg['content']))), 0, 155); $ld = array($cld);
  if ($isArt) $ld[] = array('@context' => 'https://schema.org', '@type' => 'Article', 'headline' => $pg['title'], 'description' => $desc, 'datePublished' => date('c', strtotime($pg['published'] ?: $pg['updated'])), 'dateModified' => date('c', strtotime($pg['updated'])), 'image' => $pg['image'] ? array(canon_url($pg['image'])) : array(), 'author' => array('@type' => 'Organization', 'name' => setting('store_name')), 'publisher' => array('@type' => 'Organization', 'name' => setting('store_name')), 'mainEntityOfPage' => canon_url($url));
  echo head_html(array('title' => $pg['title'] . ' | ' . setting('store_name'), 'desc' => $desc, 'canon' => $url, 'ld' => $ld, 'image' => $pg['image'], 'og_type' => $isArt ? 'article' : 'website', 'body' => 'mn-page', 'nav' => $url));
  echo cat_dropdown(); ?>
<div class="main section" id="main"><div class="widget Blog" id="Blog1"><div class="container"><?= $cr ?><div class="container single-post-center"><div class="single-post tb-page"><h1><?= h($pg['title']) ?></h1><div class="post-body"><?= $pg['content'] ?></div></div></div></div></div></div>
<?= common_bottom($isArt) ?>
<?php echo foot_html();
}
function page_articles() {
  list($cr, $cld) = crumbs(array(array('Beranda', '/'), array('Artikel', '/artikel')));
  echo head_html(array('title' => 'Artikel | ' . setting('store_name'), 'desc' => 'Cerita, tips, dan tradisi seputar dodol Betawi dari ' . setting('store_name') . '.', 'canon' => '/artikel', 'ld' => array($cld), 'body' => 'mn-page', 'nav' => '/artikel'));
  echo cat_dropdown(); echo '<div class="main section" id="main"><div class="widget Blog" id="Blog1"><div class="container">' . $cr . '<h1 class="mn-kat-h1">Artikel</h1><div class="blog-article-list">';
  foreach (articles() as $a) echo '<a class="tb-art" href="/artikel/' . h($a['slug']) . '">' . ($a['image'] ? '<img src="' . h($a['image']) . '" alt="' . h($a['title']) . '" loading="lazy">' : '') . '<span><b>' . h($a['title']) . '</b><small>' . h(mb_strimwidth(trim(preg_replace('/\s+/', ' ', strip_tags($a['content']))), 0, 140, '…')) . '</small></span></a>';
  echo '</div></div></div></div>' . common_bottom(false) . foot_html();
}
function page_404() {
  http_response_code(404); echo head_html(array('title' => 'Halaman tidak ditemukan | ' . setting('store_name'), 'body' => 'mn-page'));
  echo '<section class="mnl" id="mnl-404"><div class="mnl-wrap" style="text-align:center;padding:120px 16px 60px"><div class="mnl-eyebrow">404</div><h2 class="mnl-h">Halaman tidak ditemukan</h2><p class="mnl-sub">Mungkin alamatnya berubah. Silakan lihat produk kami.</p><div class="mnl-cta" style="justify-content:center"><a class="mnl-btn" href="/produk">Lihat Semua Produk</a><a class="mnl-btn2" href="/">Beranda</a></div></div></section>';
  echo common_bottom(false) . foot_html();
}

/* ---------- Mode malam: terjemahan warna dari dashboard (sama dengan tools/night_gen.py) ---------- */
function night_rgb($hex) { $h = ltrim(trim($hex), '#'); if (strlen($h) === 3) $h = $h[0] . $h[0] . $h[1] . $h[1] . $h[2] . $h[2]; if (!preg_match('/^[0-9a-f]{6}$/i', $h)) return null; return array(hexdec(substr($h, 0, 2)) / 255, hexdec(substr($h, 2, 2)) / 255, hexdec(substr($h, 4, 2)) / 255); }
function night_hls($r, $g, $b) { $mx = max($r, $g, $b); $mn = min($r, $g, $b); $l = ($mx + $mn) / 2; if ($mx == $mn) return array(0, $l, 0); $d = $mx - $mn; $s = $l <= .5 ? $d / ($mx + $mn) : $d / (2 - $mx - $mn); if ($mx == $r) $h = ($g - $b) / $d + ($g < $b ? 6 : 0); elseif ($mx == $g) $h = ($b - $r) / $d + 2; else $h = ($r - $g) / $d + 4; return array($h / 6, $l, $s); }
function night_hex($h, $l, $s) { $l = max(0, min(1, $l)); $s = max(0, min(1, $s)); if ($s == 0) { $r = $g = $b = $l; } else { $q = $l < .5 ? $l * (1 + $s) : $l + $s - $l * $s; $p = 2 * $l - $q; $f = function ($t) use ($p, $q) { if ($t < 0) $t += 1; if ($t > 1) $t -= 1; if ($t < 1 / 6) return $p + ($q - $p) * 6 * $t; if ($t < .5) return $q; if ($t < 2 / 3) return $p + ($q - $p) * (2 / 3 - $t) * 6; return $p; }; $r = $f($h + 1 / 3); $g = $f($h); $b = $f($h - 1 / 3); } return sprintf('#%02x%02x%02x', round($r * 255), round($g * 255), round($b * 255)); }
function night_col($hex, $role) {
  $c = night_rgb($hex); if (!$c) return $hex; list($h, $l, $s) = night_hls($c[0], $c[1], $c[2]); $W = 30 / 360; $brand = $s > .42 && $l > .18 && $l < .78;
  if ($role === 'bg') { if ($brand) { $l2 = $l * .92; $s2 = $s * .92; } elseif ($l >= .45) { $l2 = .095 + (1 - $l) * .42; if ($s < .12) { $h = $W; $s2 = .14; } else $s2 = min($s, .32); } else { $l2 = $l * .85; $s2 = $s; } }
  elseif ($role === 'line') { if ($brand) { $l2 = $l * .8; $s2 = $s * .7; } elseif ($l >= .45) { $l2 = .17 + (1 - $l) * .3; if ($s < .12) { $h = $W; $s2 = .14; } else $s2 = min($s, .3); } else { $l2 = 1 - $l * .6; $s2 = $s * .5; } }
  else { if ($l >= .62) return $hex; if ($s > .4 && $h >= 8 / 360 && $h <= 48 / 360 && $l < .42 && $s < .8) { $h = 40 / 360; $l2 = .8; $s2 = .55; } elseif ($s > .4) { $l2 = max(.62, min(.76, .62 + (.62 - $l) * .25)); $s2 = min(1, $s * .85 + .05); } else { $l2 = .9 - $l * .32; if ($s < .08) { $h = $W; $s2 = .18; } else $s2 = min($s, .35); } }
  return night_hex($h, $l2, $s2);
}
function night_vars($c) {
  $v = array('mn-red' => array('color_primary', '#4F2318'), 'mn-deep' => array('color_primary_dark', '#2E140C'), 'mn-gold' => array('color_accent', '#FFC21A'), 'mn-gold2' => array('color_gold', '#CFA040'), 'mn-gold3' => array('color_gold_dark', '#A8740A'), 'mn-star' => array('color_star', '#FBC02D'), 'mn-brown' => array('color_dark', '#3B1A10'), 'mn-cream' => array('color_soft', '#FFF5DA'), 'mn-line' => array('color_line', '#EED9A8'), 'mn-bg' => array('color_bg', '#FFFBF0'), 'mn-bg2' => array('color_bg2', '#FFF1CC'), 'btn' => array('color_button', '#FFC21A'), 'btn-h' => array('color_button_hover', '#F2B000'), 'btn-t' => array('color_button_text', '#2E140C'));
  $o = ''; foreach ($v as $k => $d) { $x = $c($d[0], $d[1]); $o .= '--nt-' . $k . ':' . night_col($x, 'text') . ';--nb-' . $k . ':' . night_col($x, 'bg') . ';--nl-' . $k . ':' . night_col($x, 'line') . ';'; }
  $o .= '--nt-btn-t:' . h($c('color_button_text', '#2E140C')) . ';'; // teks tombol tetap kontras di atas tombol berwarna
  return $o;
}

/* ---------- Menu header buatan sendiri ---------- */
function menu_hp_html($items) {
  $top = ''; $rest = ''; $seenH = false;
  foreach ($items as $m) {
    if (isset($m['on']) && !$m['on']) continue;
    if (isset($m['k']) && $m['k'] === 'h') { $seenH = true; $rest .= '<div class="bd-menu-title">' . h($m['t']) . '</div>'; continue; }
    $a = '<a' . (!$seenH ? ' class="mn-home-link"' : '') . ' href="' . h($m['u']) . '"' . (!empty($m['nw']) ? ' target="_blank" rel="noopener"' : '') . '>' . h($m['t']) . '</a>';
    if ($seenH) $rest .= $a; else $top .= $a;
  }
  return '<div class="pages-menu section" id="pages-menu"><div class="widget PageList" id="PageList1">' . $top . '</div></div>' . ($rest ? '<div class="bd-menu-extra">' . $rest . '</div>' : '');
}
function menu_auto() {
  $pc = array(array('t' => 'Beranda', 'u' => '/'), array('t' => 'Semua Produk', 'u' => '/produk'));
  foreach (categories() as $c) if (!empty($c['in_menu'])) $pc[] = array('t' => $c['name'], 'u' => '/kategori/' . $c['slug']);
  $loc = setting_json('outlets'); $maps = $loc && !empty($loc[0]['maps']) ? $loc[0]['maps'] : '';
  if ($maps) $pc[] = array('t' => 'Lokasi Toko', 'u' => $maps, 'nw' => 1);
  foreach (menu_pages() as $mp) $pc[] = array('t' => $mp['title'], 'u' => '/halaman/' . $mp['slug']);
  if (articles(1)) $pc[] = array('t' => 'Artikel', 'u' => '/artikel');
  $hp = array(array('t' => 'Beranda', 'u' => '/'), array('t' => 'Semua Produk', 'u' => '/produk'), array('k' => 'h', 't' => 'Kategori Produk'));
  foreach (categories() as $c) $hp[] = array('t' => $c['name'], 'u' => '/kategori/' . $c['slug']);
  $hp[] = array('k' => 'h', 't' => 'Info Toko');
  if ($maps) $hp[] = array('t' => 'Lokasi Toko', 'u' => $maps, 'nw' => 1);
  foreach (db()->query("SELECT slug, title FROM tb_pages WHERE kind='page' AND status='published' ORDER BY sort, id")->fetchAll() as $pg) $hp[] = array('t' => $pg['title'], 'u' => '/halaman/' . $pg['slug']);
  if (articles(1)) $hp[] = array('t' => 'Artikel', 'u' => '/artikel');
  $ft = array(); foreach (db()->query("SELECT slug, title FROM tb_pages WHERE kind='page' AND status='published' ORDER BY sort, id")->fetchAll() as $pg) $ft[] = array('t' => $pg['title'], 'u' => '/halaman/' . $pg['slug']);
  if (articles(1)) $ft[] = array('t' => 'Artikel', 'u' => '/artikel');
  foreach (array(&$pc, &$hp, &$ft) as &$L) foreach ($L as &$m) $m['on'] = 1;
  return array('pc' => $pc, 'hp' => $hp, 'ft' => $ft);
}

