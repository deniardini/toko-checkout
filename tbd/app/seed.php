<?php
/* Data awal Dodol Betawi Jakarta (dijalankan sekali saat toko masih kosong). Semua bisa diubah dari dashboard. */
function tb_seed() {
  $db = db(); $now = now();
  if (cfg('seed') === 'blank') { set_setting('seeded', $now); return; }
  $features = array(
    'Bersertifikat HALAL INDONESIA (ID32110000329750522)',
    'Menggunakan 100% GULA AREN (bukan gula merah/kelapa biasa atau pemanis buatan)',
    'Dodol hanya bertahan 1 bulan karena TANPA BAHAN PENGAWET',
    'Produk yang dikirim selalu terbaru dan segar',
    'Diolah secara tradisional menggunakan perapian kayu bakar, menghadirkan wangi khas',
    'Diproses dengan wajan jumbo berbahan tembaga/kuningan',
    'Kami adalah produsen langsung, bukan reseller',
    'Produksi setiap hari, selalu fresh dan ready stock',
    'Siap kirim dalam & luar negeri dengan pengemasan aman dan cepat',
    'Dikemas rapi menggunakan kardus, bubble wrap dan stiker fragile',
    'Respon cepat setiap pesanan dan pelayanan terbaik adalah prioritas kami');
  $S = array(
    'store_name' => 'Dodol Betawi Jakarta', 'tagline' => 'Tradisi Kebanggaan Betawi', 'slogan' => 'Dodol Betawi Jakarta "Bang Den": Paling BETAWI, Paling JAKARTA!',
    'company' => 'PT. DeAR Betawiana Heritage', 'city' => 'Jakarta', 'wa' => '62818831980',
    'color_primary' => '#3E1F14', 'color_accent' => '#BF8A3E', 'color_bg' => '#FBF6EE', 'color_soft' => '#F2E6D3', 'font_head' => 'Playfair Display', 'font_body' => 'Plus Jakarta Sans',
    'hours_open' => '08:00', 'hours_close' => '20:00',
    'hero_title' => 'Dodol Betawi Jakarta "Bang Den"',
    'hero_sub' => 'Kue legendaris dari dapur Betawi dengan resep terbaik warisan turun-temurun. Manis dan legit! Tidak bingung lagi membawa oleh-oleh khas Jakarta.',
    'hero_cta' => 'Pilih Dodol',
    'trust' => jenc(array(array('title' => 'Halal Indonesia', 'sub' => 'ID32110000329750522'), array('title' => '100% Gula Aren', 'sub' => 'Tanpa pemanis buatan'), array('title' => 'Tanpa Pengawet', 'sub' => 'Produksi setiap hari'), array('title' => 'Kayu Bakar & Wajan Kuningan', 'sub' => 'Diolah secara tradisional'))),
    'story_title' => 'Tentang Kami',
    'story_text' => '<p>Dodol Betawi Jakarta "Bang Den" merupakan kue legendaris dari dapur Betawi dengan resep terbaik warisan turun-temurun.</p><p>Manis dan legit! Tidak bingung lagi membawa oleh-oleh khas Jakarta, kuliner legendaris dari Tanah Betawi dengan citarasa tradisi kebanggaan orang Betawi sudah bisa kamu coba.</p>',
    'features' => jenc($features),
    'order_steps' => '<p>Anda dapat memesan produk dari Dodol Betawi "BangDen" melalui dua cara mudah:</p><p><b>Melalui Website:</b></p><ol><li>Pilih produk yang mau dipesan dengan Tambahkan ke Keranjang</li><li>Cek Keranjang di pojok kanan atas</li><li>Pilih Checkout untuk melanjutkan</li><li>Pilih jenis pengiriman</li><li>Pilih metode pembayaran</li><li>Isi data nama dan alamat lengkap</li><li>Pilih Pesan Sekarang</li><li>Data order Anda akan langsung terhubung ke WhatsApp Official kami.</li></ol><p><b>Melalui WhatsApp:</b><br>Untuk respon cepat dan kemudahan transaksi, silakan hubungi kami langsung: 0818-83-1980. Tim kami siap membantu Anda dengan pelayanan ramah dan profesional.</p>',
    'delivery_text' => '<p>Bekasi dan Jakarta padat &amp; sibuk. Waktu terbatas, macet di mana-mana, nyari oleh-oleh pun jadi repot.</p><p><b>Tenang, Dodol BangDen siap bantu!</b><br>Kami punya layanan Delivery Order Ekspress pakai kurir sendiri / ojek online.</p><ul><li>Pesan pagi, siang atau sore — langsung kami antar di hari yang sama.</li><li>Bisa juga dikirim luar kota – sampai keesokan harinya.</li></ul><p>Pesan praktis, dodol khas Betawi langsung sampai ke tangan Anda!</p>',
    'faq' => jenc(array(
      array('q' => 'Apakah Dodol Betawi Jakarta "BangDen" benar-benar fresh setiap hari?', 'a' => 'Ya! Kami produksi setiap hari secara tradisional, jadi dodol yang Anda terima selalu fresh, tanpa pengawet, dan langsung dari dapur ke tangan Anda.'),
      array('q' => 'Bisa gak beli buat oleh-oleh kalau saya lagi liburan ke Jakarta?', 'a' => 'Bisa banget! Produk kami memang cocok banget buat oleh-oleh khas Jakarta. Bisa ambil langsung atau kami bantu kirim ke hotel/tujuan Anda.'),
      array('q' => 'Saya tinggal di Jakarta, tapi mau kirim dodol ke kampung. Bisa?', 'a' => 'Bisa, Bang! Kami sudah biasa bantu kirim dodol ke berbagai kota bahkan luar negeri. Packaging-nya aman dan tahan perjalanan.'),
      array('q' => 'Kalau saya mau jualan dodol ini, ada program reseller?', 'a' => 'Ada dong! Kami punya program reseller & dropship. Modal ringan, produk ready setiap hari, dan bisa langsung mulai jualan. Hubungi kami via WhatsApp, ya!'),
      array('q' => 'Perusahaan kami butuh oleh-oleh untuk acara besar, bisa pesan custom?', 'a' => 'Tentu bisa! Kami melayani pemesanan dalam jumlah besar untuk event, seminar, ataupun hampers perusahaan. Bisa request kemasan khusus juga.'))),
    'footer_text' => 'Oleh-Oleh Jakarta Asli - Tradisi Kebanggaan Betawi.',
    'seo_title' => 'DODOL BETAWI JAKARTA | Oleh-Oleh Jakarta Asli - Tradisi Kebanggaan Betawi',
    'seo_desc' => 'Dodol Betawi Jakarta BangDen adalah oleh-oleh khas Jakarta yang dibuat dengan 100% gula aren, tanpa pengawet, tiap hari produksi, selalu baru.',
    'social' => jenc(array('tiktok' => 'https://www.tiktok.com/@mpoknini', 'shopee' => 'https://shopee.co.id/mpoknini', 'tokopedia' => 'https://www.tokopedia.com/mpoknini')),
    'dp_percent' => '50', 'inquiry_lead_days' => '7', 'ship_flat_km' => '3', 'ship_flat_rate' => '20000', 'ship_per_km' => '3000', 'ship_max_km' => '60',
  );
  foreach ($S as $k => $v) set_setting($k, $v);

  $cats = array(
    array('lonjoran', 'Dodol Lonjoran', '<p>Dodol Betawi dalam bentuk lonjoran (batang) klasik: praktis dipotong sendiri, pas untuk keluarga dan oleh-oleh.</p>', 'Dodol Betawi lonjoran isi 1, 2, dan 4 (200–800 gram). Legit, kenyal, praktis untuk oleh-oleh khas Jakarta.'),
    array('lonjor-mini', 'Lonjor Mini', '<p>Lonjoran berukuran mini, satu potong pas sekali makan. Cocok untuk suguhan tamu dan bingkisan.</p>', 'Dodol Betawi lonjor mini isi 4 dan isi 8, praktis untuk suguhan dan bingkisan.'),
    array('toples', 'Dodol Toples', '<p>Dodol potong dalam toples, rapi untuk meja tamu saat Lebaran dan acara keluarga.</p>', 'Dodol Betawi toples isi 10 dan isi 20, siap disajikan di meja tamu.'),
    array('kiloan', 'Dodol Kiloan', '<p>Dodol Betawi timbangan untuk kebutuhan lebih banyak: arisan, pengajian, dan acara kantor.</p>', 'Dodol Betawi kiloan ½ kg dan 1 kg untuk arisan, pengajian, dan acara.'),
    array('hantaran', 'Hantaran', '<p>Dodol untuk tradisi seserahan Betawi: bingkisan, lamaran, hingga kawinan. Bisa disertai kartu ucapan.</p>', 'Dodol Betawi hantaran untuk bingkisan, lamaran, dan kawinan (1–3 kg).'),
    array('kualian', 'Kualian (Pesanan Acara)', '<p>Dodol satu kuali untuk hajatan dan acara besar, dibuat khusus sesuai tanggal acara Anda.</p>', 'Pesan dodol Betawi satu kuali (7,5–30 kg) untuk hajatan, dibuat khusus sesuai tanggal acara.'),
  );
  $cid = array(); $i = 0;
  foreach ($cats as $c) { $db->prepare('INSERT INTO tb_categories (slug, name, intro, sort, seo_desc) VALUES (?,?,?,?,?)')->execute(array($c[0], $c[1], $c[2], ++$i, $c[3])); $cid[$c[0]] = (int)$db->lastInsertId(); }

  $base = '<p>Dibuat dari 100% gula aren asli tanpa pengawet, dimasak tradisional dengan kayu bakar dan wajan kuningan – legitnya nempel di lidah!</p><p><b>Komposisi:</b> Tepung Ketan, Gula Aren Murni, Santan Kelapa Segar, Gula Putih, Garam.</p>';
  $store = '<h3>Jaminan Produk</h3><ul><li>HALAL INDONESIA Certified (ID32110000329750522)</li><li>Menggunakan santan segar kelapa pilihan dan 100% GULA AREN asli</li><li>Tanpa bahan pengawet, tahan sekitar 1 bulan</li></ul>';
  $P = array(
    array('dodol-betawi-lonjoran', 'Dodol Betawi Lonjoran', 'lonjoran', 'Lonjoran klasik, tinggal potong sesuai selera', $base . '<p>Tersedia isi 1, 2, dan 4 lonjor (200 gram per lonjor).</p>' . $store,
      array(array('Isi 1 (200 gram)', 25000), array('Isi 2 (400 gram)', 50000), array('Isi 4 (800 gram)', 100000)), 'cart', 'Terlaris', 1),
    array('dodol-betawi-lonjor-mini', 'Dodol Betawi Lonjor Mini', 'lonjor-mini', 'Satu potong pas sekali makan', $base . '<p>Lonjoran mini, praktis disuguhkan tanpa perlu dipotong.</p>' . $store,
      array(array('Isi 4 (200 gram)', 45000), array('Isi 8 (400 gram)', 90000)), 'cart', '', 1),
    array('dodol-betawi-toples', 'Dodol Betawi Toples', 'toples', 'Rapi di meja tamu, enak dibagi', $base . '<p>Dodol potong dalam toples, siap disajikan untuk tamu.</p>' . $store,
      array(array('Isi 10 (200 gram)', 45000), array('Isi 20 (400 gram)', 90000)), 'cart', '', 1),
    array('dodol-betawi-kiloan', 'Dodol Betawi Kiloan', 'kiloan', 'Untuk arisan, pengajian, dan acara', $base . '<p>Dodol Betawi timbangan setengah kilo dan satu kilo.</p>' . $store,
      array(array('½ kg', 60000), array('1 kg', 110000)), 'cart', '', 0),
    array('dodol-betawi-hantaran', 'Dodol Betawi Hantaran', 'hantaran', 'Seserahan khas Betawi untuk momen istimewa', '<p>Dalam tradisi Betawi, dodol adalah bagian penting dari seserahan: lambang manisnya hubungan dua keluarga. Paket hantaran kami dikemas rapi untuk dibawa ke acara bingkisan, lamaran, maupun kawinan.</p><p>Saat checkout, pilih "Kirim sebagai hadiah" bila ingin dikirim langsung ke keluarga tujuan, lengkap dengan kartu ucapan.</p>' . $store,
      array(array('Bingkisan (1 kg)', 110000), array('Lamaran (2 kg)', 220000), array('Kawinan (3 kg)', 330000)), 'cart', 'Hantaran', 1),
    array('dodol-betawi-kualian', 'Dodol Betawi Kualian', 'kualian', 'Satu kuali untuk hajatan dan acara besar', '<p>Dodol dibuat khusus untuk acara Anda, dari seperempat kuali (±7,5 kg) sampai satu kuali penuh (±30 kg). Cocok untuk hajatan, pernikahan, Lebaran keluarga besar, dan acara kantor.</p><h3>Cara pesan</h3><ol><li>Isi formulir: ukuran, jumlah, tanggal acara, dan lokasi.</li><li>Pesan terkirim ke WhatsApp kami; CS mengonfirmasi jadwal produksi dan total.</li><li>Bayar uang muka (DP) untuk mengunci jadwal; pelunasan sebelum dodol dikirim atau diambil.</li></ol>',
      array(array('¼ kuali (±7,5 kg)', 750000), array('½ kuali (±15 kg)', 1500000), array('1 kuali (±30 kg)', 3000000)), 'form', 'Pesanan Acara', 0),
  );
  $i = 0;
  foreach ($P as $p) {
    $vars = array_map(function ($v) { return array('name' => $v[0], 'price' => $v[1], 'habis' => false); }, $p[5]);
    $db->prepare('INSERT INTO tb_products (slug, name, category_id, tagline, description, photos, variants, min_qty, mode, badge, featured, status, sort, shelf_life, created, updated) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)')
      ->execute(array($p[0], $p[1], $cid[$p[2]], $p[3], $p[4], '[]', jenc($vars), 1, $p[6], $p[7], $p[8], 'published', ++$i, $p[6] === 'form' ? '' : '±1 bulan', $now, $now));
  }
  $pages = array(
    array('tentang-kami', 'Tentang Kami', $S['story_text'] . '<ul><li>' . implode('</li><li>', array_map('h', $features)) . '</li></ul><p><b>' . h($S['slogan']) . '</b></p>', 1, 1),
    array('cara-pesan', 'Cara Pesan', $S['order_steps'] . '<h3>Delivery Order</h3>' . $S['delivery_text'] . '<p>Untuk dodol satu kuali, gunakan formulir di halaman <a href="/produk/dodol-betawi-kualian">Dodol Kualian</a>.</p>', 1, 2),
  );
  foreach ($pages as $pg) $db->prepare('INSERT INTO tb_pages (kind, slug, title, content, status, in_menu, sort, published, updated) VALUES (?,?,?,?,?,?,?,?,?)')->execute(array('page', $pg[0], $pg[1], $pg[2], 'published', $pg[3], $pg[4], $now, $now));
  set_setting('seeded', $now);
}
