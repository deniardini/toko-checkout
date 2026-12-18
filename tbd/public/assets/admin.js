/* TokoBangDen — skrip dashboard */
(function () {
  'use strict';
  var CS = window.TB_CSRF || '';
  function $(s, r) { return (r || document).querySelector(s); }
  function $$(s, r) { return [].slice.call((r || document).querySelectorAll(s)); }
  function esc(s) { return String(s == null ? '' : s).replace(/[&<>"']/g, function (c) { return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]; }); }
  function post(url, body) { return fetch(url, { method: 'POST', headers: { 'Content-Type': 'application/json', 'X-CSRF': CS }, body: JSON.stringify(body) }).then(function (r) { return r.json(); }); }
  function postForm(url, fd) { fd.append('csrf', CS); return fetch(url, { method: 'POST', body: fd }).then(function (r) { return r.json(); }); }
  function msg(t, ok) { var m = $('#msg'); if (!m) return; m.textContent = t; m.className = ok ? 'ok' : 'bad'; }
  function upload(file, max) { var fd = new FormData(); fd.append('f', file); if (max) fd.append('max', max); return postForm('/kelola/unggah', fd); }
  function rp(n) { return 'Rp' + (parseInt(n, 10) || 0).toLocaleString('id-ID'); }

  /* ---------- Editor teks sederhana ---------- */
  function rte(box) {
    var html = box.innerHTML; box.innerHTML = '';
    var bar = document.createElement('div'); bar.className = 'rte-bar';
    [['bold', '<b>B</b>'], ['italic', '<i>I</i>'], ['h2', 'Judul'], ['h3', 'Subjudul'], ['p', 'Paragraf'], ['insertUnorderedList', '• Daftar'], ['insertOrderedList', '1. Daftar'], ['createLink', 'Tautan'], ['img', 'Foto'], ['removeFormat', 'Hapus format'], ['html', 'HTML']].forEach(function (b) {
      var x = document.createElement('button'); x.type = 'button'; x.innerHTML = b[1]; x.dataset.c = b[0]; bar.appendChild(x);
    });
    var area = document.createElement('div'); area.className = 'rte-area'; area.contentEditable = 'true'; area.innerHTML = html;
    var src = document.createElement('textarea'); src.className = 'rte-src'; src.hidden = true;
    box.appendChild(bar); box.appendChild(area); box.appendChild(src);
    bar.addEventListener('click', function (e) {
      var b = e.target.closest('button'); if (!b) return; var c = b.dataset.c;
      if (c === 'html') { if (src.hidden) { src.value = area.innerHTML; src.hidden = false; area.hidden = true; } else { area.innerHTML = src.value; src.hidden = true; area.hidden = false; } return; }
      area.focus();
      if (c === 'h2' || c === 'h3' || c === 'p') document.execCommand('formatBlock', false, c);
      else if (c === 'createLink') { var u = prompt('Alamat tautan:', 'https://'); if (u) document.execCommand('createLink', false, u); }
      else if (c === 'img') { var f = document.createElement('input'); f.type = 'file'; f.accept = 'image/*'; f.onchange = function () { upload(f.files[0]).then(function (j) { if (j.ok) { area.focus(); document.execCommand('insertHTML', false, '<img src="' + j.url + '" alt="">'); } else alert(j.msg); }); }; f.click(); }
      else document.execCommand(c);
    });
    box._val = function () { return src.hidden ? area.innerHTML : src.value; };
  }
  $$('.rte').forEach(rte);

  /* ---------- Unggah gambar tunggal (pengaturan) ---------- */
  function imageField(val, onchange, max) {
    var w = document.createElement('div'); w.className = 'imgf';
    function draw() { w.innerHTML = (val ? '<img src="' + esc(val) + '">' : '<span class="muted">Belum ada gambar</span>') + '<input type="file" accept="image/*"> ' + (val ? '<button type="button" class="btn s ghost">Hapus</button>' : ''); var inp = $('input', w); inp.onchange = function () { upload(inp.files[0], max).then(function (j) { if (j.ok) { val = j.url; onchange(val); draw(); } else alert(j.msg); }); }; var del = $('button', w); if (del) del.onclick = function () { val = ''; onchange(''); draw(); }; }
    draw(); return w;
  }

  /* ---------- Form produk ---------- */
  var pf = $('#pform');
  if (pf) {
    var vars = JSON.parse($('#vars').dataset.vars || '[]'); if (!vars.length) vars = [{ name: '', price: '' }];
    var photos = JSON.parse($('#photos').dataset.photos || '[]');
    function drawVars() {
      var box = $('#vars'); box.innerHTML = '<div class="vrow vh"><span>Nama ukuran</span><span>Harga (Rp)</span><span>Habis</span><span></span></div>';
      vars.forEach(function (v, i) {
        var r = document.createElement('div'); r.className = 'vrow';
        r.innerHTML = '<input placeholder="cth: Isi 2 (400 gram)" value="' + esc(v.name) + '"><input type="number" min="0" placeholder="50000" value="' + esc(v.price || '') + '"><input type="checkbox"' + (v.habis ? ' checked' : '') + '><button type="button" class="btn s ghost">✕</button>';
        var ins = $$('input', r); ins[0].oninput = function () { v.name = this.value; }; ins[1].oninput = function () { v.price = this.value; }; ins[2].onchange = function () { v.habis = this.checked; };
        $('button', r).onclick = function () { if (vars.length < 2) return alert('Minimal satu ukuran.'); vars.splice(i, 1); drawVars(); };
        box.appendChild(r);
      });
    }
    $('#addvar').onclick = function () { vars.push({ name: '', price: '' }); drawVars(); };
    function drawPhotos() {
      var box = $('#photos'); box.innerHTML = '';
      photos.forEach(function (s, i) {
        var d = document.createElement('div'); d.className = 'ph' + (i ? '' : ' first');
        d.innerHTML = '<img src="' + esc(s) + '"><div><button type="button" data-a="l">←</button><button type="button" data-a="x">✕</button><button type="button" data-a="r">→</button></div>';
        $('div', d).onclick = function (e) { var a = e.target.dataset.a; if (a === 'x') photos.splice(i, 1); if (a === 'l' && i) photos.splice(i - 1, 0, photos.splice(i, 1)[0]); if (a === 'r' && i < photos.length - 1) photos.splice(i + 1, 0, photos.splice(i, 1)[0]); drawPhotos(); };
        box.appendChild(d);
      });
    }
    $('#upl').onchange = function () {
      var fs = [].slice.call(this.files), m = $('#uplmsg'), inp = this; m.textContent = 'Mengunggah ' + fs.length + ' foto…';
      (function next() { var f = fs.shift(); if (!f) { m.textContent = 'Selesai.'; inp.value = ''; drawPhotos(); return; } upload(f).then(function (j) { if (j.ok) photos.push(j.url); else alert(j.msg); next(); }); })();
    };
    drawVars(); drawPhotos();
    pf.onsubmit = function (e) {
      e.preventDefault(); var fd = {}; $$('input[name],select[name],textarea[name]', pf).forEach(function (x) { fd[x.name] = x.type === 'checkbox' ? x.checked : x.value; });
      fd.variants = vars; fd.photos = photos; fd.description = $('.rte', pf)._val();
      msg('Menyimpan…', true);
      post('/kelola/produk/simpan', fd).then(function (j) { if (!j.ok) return msg(j.msg, false); $('input[name=id]', pf).value = j.id; msg('Tersimpan ✓', true); var m = $('#msg'); m.innerHTML = 'Tersimpan ✓ <a href="' + j.url + '" target="_blank">lihat</a>'; if (!/id=/.test(location.search)) history.replaceState(null, '', '?id=' + j.id); }).catch(function () { msg('Gagal menyimpan.', false); });
    };
    var del = $('#delprod'); if (del) del.onclick = function () { if (!confirm('Hapus produk ini? Tindakan ini tidak bisa dibatalkan.')) return; var fd = new FormData(); fd.append('id', del.dataset.id); postForm('/kelola/produk/hapus', fd).then(function () { location.href = '/kelola/produk'; }); };
  }

  /* ---------- Form halaman ---------- */
  var gf = $('#pgform');
  if (gf) {
    gf.onsubmit = function (e) { e.preventDefault(); var fd = {}; $$('input[name],select[name],textarea[name]', gf).forEach(function (x) { fd[x.name] = x.type === 'checkbox' ? x.checked : x.value; }); fd.content = $('.rte', gf)._val(); msg('Menyimpan…', true);
      post('/kelola/halaman/ubah', fd).then(function (j) { if (!j.ok) return msg(j.msg, false); $('input[name=id]', gf).value = j.id; $('#msg').innerHTML = 'Tersimpan ✓ <a href="' + j.url + '" target="_blank">lihat</a>'; }); };
    var dp = $('#delpage'); if (dp) dp.onclick = function () { if (confirm('Hapus halaman ini?')) post('/kelola/halaman/ubah', { delete: dp.dataset.id }).then(function () { location.href = '/kelola/halaman'; }); };
  }

  /* ---------- Kategori ---------- */
  var cb = $('#cats');
  if (cb) {
    var cats = JSON.parse(cb.dataset.cats || '[]');
    function drawCats() {
      cb.innerHTML = '';
      cats.forEach(function (c) {
        var f = document.createElement('form'); f.className = 'a-form catf';
        f.innerHTML = '<div class="g3"><label>Nama<input name="name" value="' + esc(c.name) + '"></label><label>Alamat<input name="slug" value="' + esc(c.slug || '') + '" placeholder="otomatis"></label><label>Urutan<input type="number" name="sort" value="' + esc(c.sort || 0) + '"></label></div><label class="chk"><input type="checkbox" name="in_menu"' + (+c.in_menu ? ' checked' : '') + '> Tampilkan di menu atas</label><label>Pengantar (tampil di atas daftar produk)</label><div class="rte" data-name="intro">' + (c.intro || '') + '</div><label>Deskripsi di Google<input name="seo_desc" maxlength="160" value="' + esc(c.seo_desc || '') + '"></label><label>Gambar kategori</label><div class="imgslot"></div><div class="a-save"><button class="btn s">Simpan</button>' + (c.id ? '<button type="button" class="btn s ghost danger">Hapus</button>' : '') + '<span class="cmsg"></span></div>';
        cb.appendChild(f); rte($('.rte', f));
        $('.imgslot', f).appendChild(imageField(c.image, function (v) { c.image = v; }, 1200));
        f.onsubmit = function (e) { e.preventDefault(); var d = { id: c.id || 0, image: c.image || '', intro: $('.rte', f)._val() }; $$('input[name]', f).forEach(function (x) { d[x.name] = x.type === 'checkbox' ? x.checked : x.value; }); post('/kelola/kategori', d).then(function (j) { $('.cmsg', f).textContent = j.ok ? 'Tersimpan ✓' : j.msg; if (j.ok && !c.id) location.reload(); }); };
        var dl = $('.danger', f); if (dl) dl.onclick = function () { if (confirm('Hapus kategori ini?')) post('/kelola/kategori', { delete: c.id }).then(function (j) { if (j.ok) location.reload(); else alert(j.msg); }); };
      });
    }
    $('#addcat').onclick = function () { cats.push({ name: '', intro: '' }); drawCats(); window.scrollTo(0, document.body.scrollHeight); };
    drawCats();
  }

  /* ---------- Status pesanan ---------- */
  $$('select[data-order]').forEach(function (s) { s.onchange = function () { var fd = new FormData(); fd.append('id', s.dataset.order); fd.append('status', s.value); postForm('/kelola/pesanan/status', fd); }; });

  var ib = $('#impbtn'); if (ib) ib.onclick = function () { ib.disabled = true; $('#implog').textContent = 'Mengimpor… (bisa 1–2 menit)'; post('/kelola/impor', { src: $('#impsrc').value }).then(function (j) { ib.disabled = false; $('#implog').textContent = j.ok ? j.log.join('\n') : j.msg; }).catch(function () { ib.disabled = false; $('#implog').textContent = 'Gagal (koneksi/waktu habis). Coba lagi.'; }); };

  /* ---------- Tampilan (editor beranda bertingkat) ---------- */
  var df = $('#dform');
  if (df) {
    var HOME = JSON.parse(df.dataset.home), COLORS = JSON.parse(df.dataset.colors), PRODS = JSON.parse(df.dataset.products), ICONS = JSON.parse(df.dataset.icons).concat(['halal']), EXTRA = JSON.parse(df.dataset.extra), colOut = {};
    var SEC = { visible: 'Tampilkan / sembunyikan bagian beranda', articles: 'Artikel di beranda', hero: 'Bagian pembuka (paling atas)', banners: 'Banner geser (ukuran 1200×600)', trust: 'Pita kepercayaan', intro: 'Judul toko & rating Google', pick: '"Buat siapa?" (kartu pilihan)', gift: 'Kirim sebagai hadiah', b2b: 'Strip pesanan acara', best: 'Best Seller (produk bertanda Pilihan)', kat: 'Belanja per kategori', grid: 'Daftar produk', story: 'Cerita', reviews: 'Ulasan pelanggan (asli)', steps: 'Cara pesan (3 langkah)', metode: 'Metode pemesanan + Delivery order', do: 'Delivery order (isi)', markets: 'Marketplace', tentang: 'Tentang kami', lokasi: 'Lokasi toko', faq: 'Tanya jawab', end: 'Penutup', sosmed: 'Media sosial' };
    var LBL = { eyebrow: 'Judul kecil', title: 'Judul', sub: 'Kalimat', cta: 'Tombol', cta_link: 'Tautan tombol', cta2: 'Tombol kedua', chip_label: 'Label pita kecil', chip_text: 'Teks pita kecil', chip_link: 'Tautan pita kecil', line_title: 'Baris khusus: judul', line_text: 'Baris khusus: teks', line_link: 'Baris khusus: tautan', image: 'Gambar (kalau diisi, banner pakai gambar ini saja)', button: 'Tombol', link: 'Tautan', alt: 'Keterangan gambar', icon: 'Ikon', text: 'Teks', desc: 'Keterangan', options: 'Pilihan produk', product: 'Produk', variant: 'Ukuran', label: 'Nama tampil', cards: 'Kartu', rating: 'Nilai rating', rating_text: 'Teks rating', rating_link: 'Tautan Google Maps', show: 'Tampilkan', shelf_show: 'Tampilkan kotak umur simpan', shelf_eyebrow: 'Umur simpan: judul kecil', shelf_title: 'Umur simpan: judul', shelf_badges: 'Umur simpan: label', shelf_text: 'Umur simpan: kalimat', shelf_items: 'Umur simpan: daftar', shelf_note: 'Umur simpan: catatan', n: 'Angka', unit: 'Satuan', steps: 'Langkah', link_text: 'Teks tautan', caption: 'Keterangan foto', trust: 'Poin', more_text: 'Tombol selengkapnya', more_link: 'Tautan selengkapnya', sources: 'Sumber rating', score: 'Nilai', name: 'Nama', count: 'Jumlah ulasan', items: 'Daftar', source: 'Sumber', all_text: 'Teks tautan semua ulasan', all_link: 'Tautan semua ulasan', intro: 'Pembuka', footer: 'Penutup', market_text: 'Teks marketplace' };
    var LONG = /^(sub|desc|text|intro|shelf_text|footer)$/;
    var TPL = { banners: { image: '', eyebrow: '', title: '', text: '', button: '', link: '/produk', product: '', alt: '' }, trust: { icon: 'award', title: '', sub: '', image: '' }, cards: { icon: 'home', title: '', desc: '', image: '', options: [] }, options: { product: '', variant: '', label: '', sub: '' }, shelf_items: { n: '1', unit: 'bulan', label: '' }, sources: { score: '5,0', name: 'Google Maps', count: '', link: '', link_text: 'Lihat ulasan ›' }, shelf_badges: '', steps: '' };
    function itemTpl(key, arr) { if (TPL.hasOwnProperty(key)) return JSON.parse(JSON.stringify(TPL[key])); if (arr.length) { var f = JSON.parse(JSON.stringify(arr[0])); if (typeof f === 'string') return ''; Object.keys(f).forEach(function (k) { f[k] = Array.isArray(f[k]) ? [] : (typeof f[k] === 'object' ? f[k] : ''); }); return f; } return ''; }
    function field(obj, key, host, parentKey) {
      var v = obj[key], lab = document.createElement('label');
      if (Array.isArray(v)) {
        var fs = document.createElement('fieldset'); fs.innerHTML = '<legend>' + esc(LBL[key] || key) + '</legend>'; host.appendChild(fs);
        var draw = function () { fs.querySelectorAll(':scope > .li, :scope > .addi').forEach(function (n) { n.remove(); });
          v.forEach(function (it, i) { var row = document.createElement('div'); row.className = 'li';
            if (typeof it === 'object') Object.keys(it).forEach(function (k) { field(it, k, row, key); });
            else { var inp = document.createElement('input'); inp.value = it; inp.oninput = function () { v[i] = inp.value; }; row.appendChild(inp); }
            var tb = document.createElement('div'); tb.className = 'li-tb'; tb.innerHTML = '<button type="button" class="btn s ghost" data-a="u">↑</button><button type="button" class="btn s ghost" data-a="d">↓</button><button type="button" class="btn s ghost danger" data-a="x">Hapus</button>';
            tb.onclick = function (e) { var a = e.target.dataset.a; if (a === 'x') v.splice(i, 1); if (a === 'u' && i) v.splice(i - 1, 0, v.splice(i, 1)[0]); if (a === 'd' && i < v.length - 1) v.splice(i + 1, 0, v.splice(i, 1)[0]); draw(); };
            row.appendChild(tb); fs.appendChild(row); });
          var add = document.createElement('button'); add.type = 'button'; add.className = 'btn s ghost addi'; add.textContent = '+ Tambah'; add.onclick = function () { v.push(itemTpl(key, v)); draw(); }; fs.appendChild(add); };
        draw(); return;
      }
      if (v && typeof v === 'object') { var f2 = document.createElement('fieldset'); f2.innerHTML = '<legend>' + esc(LBL[key] || key) + '</legend>'; Object.keys(v).forEach(function (k) { field(v, k, f2, key); }); host.appendChild(f2); return; }
      lab.textContent = LBL[key] || key; var inp;
      if (parentKey === 'visible') { lab.className = 'chk'; inp = document.createElement('input'); inp.type = 'checkbox'; inp.checked = v === '1'; inp.onchange = function () { obj[key] = inp.checked ? '1' : '0'; }; lab.textContent = ''; lab.appendChild(inp); lab.appendChild(document.createTextNode(' ' + (SEC[key] || key))); host.appendChild(lab); return; }
      if (key === 'show' || /_show$/.test(key)) { lab.className = 'chk'; inp = document.createElement('input'); inp.type = 'checkbox'; inp.checked = v === '1'; inp.onchange = function () { obj[key] = inp.checked ? '1' : '0'; }; lab.textContent = ''; lab.appendChild(inp); lab.appendChild(document.createTextNode(' ' + (LBL[key] || key))); host.appendChild(lab); return; }
      if (key === 'image') { host.appendChild(lab); host.appendChild(imageField(v, function (nv) { obj[key] = nv; }, parentKey === 'banners' ? 1600 : 1200)); return; }
      if (key === 'icon') { inp = document.createElement('select'); ICONS.forEach(function (n) { var o = document.createElement('option'); o.value = n; o.textContent = n; inp.appendChild(o); }); inp.value = v; }
      else if (key === 'product') { inp = document.createElement('select'); [{ slug: '', name: '— tidak ada —' }].concat(PRODS).forEach(function (p) { var o = document.createElement('option'); o.value = p.slug; o.textContent = p.name; inp.appendChild(o); }); inp.value = v; }
      else if (key === 'variant') { inp = document.createElement('input'); inp.setAttribute('list', 'tb-variants'); inp.value = v; }
      else if (LONG.test(key) && !(parentKey === 'trust' || parentKey === 'steps')) { inp = document.createElement('textarea'); inp.rows = 2; inp.value = v; }
      else { inp = document.createElement('input'); inp.value = v; }
      inp.oninput = inp.onchange = function () { obj[key] = inp.value; };
      lab.appendChild(inp); host.appendChild(lab);
    }
    var D = $('#design');
    var dl = document.createElement('datalist'); dl.id = 'tb-variants'; var seen = {}; PRODS.forEach(function (p) { p.variants.forEach(function (n) { if (!seen[n]) { seen[n] = 1; var o = document.createElement('option'); o.value = n; dl.appendChild(o); } }); }); D.appendChild(dl);
    var fc = document.createElement('fieldset'); fc.innerHTML = '<legend>Warna & logo</legend><div class="g3 cols"></div>'; D.appendChild(fc);
    COLORS.forEach(function (c) { var l = document.createElement('label'); l.textContent = c[1]; var i = document.createElement('input'); i.type = 'color'; i.value = c[2] || '#000000'; i.oninput = function () { colOut[c[0]] = i.value; }; l.appendChild(i); $('.cols', fc).appendChild(l); });
    var lf = document.createElement('label'); lf.textContent = 'Logo footer (versi terang, opsional)'; fc.appendChild(lf); fc.appendChild(imageField(EXTRA.logo_footer, function (v) { colOut.logo_footer = v; }, 800));
    var og = document.createElement('label'); og.textContent = 'Gambar saat link dibagikan (WhatsApp/Facebook, 1200×630)'; fc.appendChild(og); fc.appendChild(imageField(EXTRA.og_image, function (v) { colOut.og_image = v; }, 1200));
    var hl = document.createElement('label'); hl.className = 'chk'; hl.innerHTML = '<input type="checkbox"' + (EXTRA.halal_badge === '1' ? ' checked' : '') + '> Tampilkan label "Halal Certified" di kartu produk'; $('input', hl).onchange = function () { colOut.halal_badge = this.checked ? '1' : '0'; }; fc.appendChild(hl);
    Object.keys(HOME).forEach(function (k) {
      var box = document.createElement('details'); box.className = 'dsec' + (k === 'visible' ? ' vis' : ''); if (k === 'visible') box.open = true; box.innerHTML = '<summary>' + esc(SEC[k] || k) + '</summary>' + (k === 'visible' ? '<p class="muted" style="margin:0 0 8px">Centang = tampil di beranda. Isi tiap bagian diubah di kotak-kotak di bawah. Teks Tentang Kami, Tanya Jawab, dan Metode Pemesanan diubah di menu Pengaturan.</p>' : ''); D.appendChild(box);
      var wrap = document.createElement('div'); box.appendChild(wrap);
      if (Array.isArray(HOME[k])) field(HOME, k, wrap, ''); else Object.keys(HOME[k]).forEach(function (kk) { field(HOME[k], kk, wrap, k); });
    });
    df.onsubmit = function (e) { e.preventDefault(); var body = Object.assign({ home: HOME }, colOut); msg('Menyimpan…', true); post('/kelola/tampilan', body).then(function (j) { msg(j.ok ? 'Tersimpan ✓' : 'Gagal', j.ok); }); };
    $('#dreset').onclick = function () { if (confirm('Kembalikan semua isi beranda ke bawaan? Warna tidak berubah.')) post('/kelola/tampilan', { reset: 1 }).then(function () { location.reload(); }); };
  }
  /* ---------- Pengaturan ---------- */
  var sf = $('#sform');
  if (sf) {
    var S = JSON.parse(sf.dataset.s || '{}'), out = {};
    function J(k, d) { try { var v = JSON.parse(S[k] || ''); return v == null ? d : v; } catch (e) { return d; } }
    var SECTIONS = [
      ['Status web', 'tayang', [['site_mode', 'Status', 'select', [['private', 'Belum tayang (hanya admin, tidak diindeks Google)'], ['public', 'TAYANG untuk umum']]], ['site_url', 'Alamat web utama (untuk Google)', 'text', 'https://www.dodolbetawijakarta.com']]],
      ['Identitas toko', 'toko', [['store_name', 'Nama toko'], ['tagline', 'Kalimat pendek di atas judul beranda'], ['company', 'Nama perusahaan (footer)'], ['logo', 'Logo', 'image', 800], ['favicon', 'Ikon tab (favicon, persegi)', 'image', 256], ['wa', 'Nomor WhatsApp (format 62…)'], ['email', 'Email'], ['city', 'Kota'], ['hours_open', 'Jam buka', 'time'], ['hours_close', 'Jam tutup', 'time'], ['hours_note', 'Catatan jam buka'], ['footer_text', 'Teks singkat di footer', 'textarea']]],
      ['Warna & huruf', 'warna', [['color_primary', 'Warna utama', 'color'], ['color_accent', 'Warna aksen (emas)', 'color'], ['color_bg', 'Warna latar', 'color'], ['color_soft', 'Warna latar lembut', 'color'], ['font_head', 'Huruf judul (Google Fonts)'], ['font_body', 'Huruf isi (Google Fonts)']]],
      ['Beranda', 'beranda', [['hero_title', 'Judul besar'], ['hero_sub', 'Kalimat di bawah judul', 'textarea'], ['hero_cta', 'Tulisan tombol'], ['hero_image', 'Gambar utama', 'image', 1600], ['trust', 'Pita kepercayaan (judul + keterangan)', 'list', [['title', 'Judul'], ['sub', 'Keterangan']]], ['story_title', 'Judul cerita'], ['story_text', 'Isi cerita', 'html'], ['story_image', 'Foto cerita', 'image', 1200], ['features', 'Poin keunggulan (satu per baris)', 'lines'], ['slogan', 'Slogan'], ['order_steps', 'Cara pesan', 'html'], ['delivery_text', 'Delivery order', 'html'], ['faq', 'Tanya jawab', 'list', [['q', 'Pertanyaan'], ['a', 'Jawaban', 'textarea']]]]],
      ['Toko & titik kirim', 'lokasi', [['outlets', 'Toko / dapur (yang pertama = titik hitung ongkir)', 'list', [['name', 'Nama'], ['address', 'Alamat'], ['lat', 'Latitude'], ['lng', 'Longitude'], ['maps', 'Link Google Maps']]]]],
      ['Pengiriman & ongkir', 'ongkir', [['type_delivery', 'Antar Express (kurir/ojol)', 'toggle'], ['type_takeaway', 'Ambil di Toko', 'toggle'], ['type_ekspedisi', 'Kirim Luar Kota', 'toggle'], ['ship_flat_km', 'Tarif tetap sampai (km)', 'number'], ['ship_flat_rate', 'Tarif tetap (Rp)', 'number'], ['ship_per_km', 'Tambahan per km (Rp)', 'number'], ['ship_max_km', 'Jarak antar maksimal (km)', 'number'], ['ship_disc_min', 'Potongan ongkir: minimal belanja (Rp, 0 = tidak ada)', 'number'], ['ship_disc_value', 'Potongan ongkir (Rp)', 'number'], ['gift_option', 'Pilihan "Kirim sebagai hadiah" + kartu ucapan', 'toggle']]],
      ['Pembayaran', 'bayar', [['pay_transfer', 'Transfer bank', 'toggle'], ['pay_qris', 'QRIS', 'toggle'], ['pay_onsite', 'Bayar di toko (untuk ambil di toko)', 'toggle'], ['pay_note', 'Catatan untuk CS (tidak tampil di web)', 'textarea']]],
      ['Pesanan khusus (kualian)', 'khusus', [['dp_percent', 'Uang muka / DP (%)', 'number'], ['inquiry_lead_days', 'Pesan paling lambat (hari sebelum acara)', 'number']]],
      ['Media sosial', 'sosmed', [['social', 'Tautan', 'map', [['instagram', 'Instagram'], ['tiktok', 'TikTok'], ['facebook', 'Facebook'], ['youtube', 'YouTube'], ['shopee', 'Shopee'], ['tokopedia', 'Tokopedia']]]]],
      ['SEO', 'seo', [['seo_title', 'Judul beranda di Google'], ['seo_desc', 'Deskripsi beranda di Google', 'textarea'], ['maps_key', 'Google Maps API key (opsional)'], ['sheet_url', 'Teruskan pesanan ke Google Sheet (URL Apps Script, opsional)']]],
      ['Verifikasi situs', 'verifikasi', [['gsc_verify', 'Google Search Console (boleh tempel tag meta utuh atau kodenya saja)', 'text', '<meta name="google-site-verification" content="…">'], ['gmc_verify', 'Google Merchant Center (kalau kodenya beda dari Search Console)', 'text', 'kode verifikasi'], ['bing_verify', 'Bing Webmaster (msvalidate.01)', 'text', 'kode verifikasi'], ['fb_domain_verify', 'Meta / Facebook domain verification', 'text', 'kode verifikasi']]],
      ['Google Analytics & Ads', 'google', [['ga_id', 'Google Analytics 4 — Measurement ID', 'text', 'G-XXXXXXXXXX'], ['gads_id', 'Google Ads — Conversion ID', 'text', 'AW-123456789'], ['gads_label', 'Google Ads — Label konversi pesanan', 'text', 'AbC-D_efG-h12_34-567'], ['gtm_id', 'Google Tag Manager (opsional)', 'text', 'GTM-XXXXXXX']]],
      ['Pixel iklan lain', 'pixel', [['meta_pixel', 'Meta (Facebook/Instagram) Pixel ID', 'text', '1234567890123456'], ['tiktok_pixel', 'TikTok Pixel ID', 'text', 'C1ABCDEF2GHIJK3LMNO']]],
      ['Kode tambahan', 'kodelain', [['custom_head', 'Kode tambahan di <head> (tempel apa adanya)', 'textarea'], ['custom_body', 'Kode tambahan setelah <body>', 'textarea'], ['track_preview', 'Aktifkan pelacakan saat web belum tayang (untuk tes Tag Assistant)', 'toggle']]]
    ];
    var host = $('#sets');
    SECTIONS.forEach(function (sec) {
      var fs = document.createElement('fieldset'); fs.id = sec[1]; fs.innerHTML = '<legend>' + esc(sec[0]) + '</legend>'; host.appendChild(fs);
      sec[2].forEach(function (f) {
        var k = f[0], label = f[1], type = f[2] || 'text', opt = f[3], wrap = document.createElement('label'); wrap.textContent = label; var inp;
        if (type === 'textarea') { inp = document.createElement('textarea'); inp.rows = 3; inp.value = S[k] || ''; }
        else if (type === 'select') { inp = document.createElement('select'); opt.forEach(function (o) { var op = document.createElement('option'); op.value = o[0]; op.textContent = o[1]; inp.appendChild(op); }); inp.value = S[k] || opt[0][0]; }
        else if (type === 'toggle') { wrap.className = 'chk'; inp = document.createElement('input'); inp.type = 'checkbox'; inp.checked = S[k] === '1'; wrap.textContent = ''; wrap.appendChild(inp); wrap.appendChild(document.createTextNode(' ' + label)); inp.onchange = function () { out[k] = inp.checked ? '1' : '0'; }; fs.appendChild(wrap); return; }
        else if (type === 'image') { fs.appendChild(wrap); fs.appendChild(imageField(S[k], function (v) { out[k] = v; }, opt)); return; }
        else if (type === 'html') { fs.appendChild(wrap); var bx = document.createElement('div'); bx.className = 'rte'; bx.innerHTML = S[k] || ''; fs.appendChild(bx); rte(bx); out.__html = out.__html || []; out.__html.push([k, bx]); return; }
        else if (type === 'lines') { inp = document.createElement('textarea'); inp.rows = 6; inp.value = J(k, []).join('\n'); inp.oninput = function () { out[k] = inp.value.split('\n').map(function (x) { return x.trim(); }).filter(Boolean); }; wrap.appendChild(inp); fs.appendChild(wrap); return; }
        else if (type === 'list') { fs.appendChild(wrap); fs.appendChild(listEditor(J(k, []), opt, function (v) { out[k] = v; })); return; }
        else if (type === 'map') { var m = J(k, {}); opt.forEach(function (o) { var l = document.createElement('label'); l.textContent = o[1]; var i = document.createElement('input'); i.value = m[o[0]] || ''; i.placeholder = 'https://'; i.oninput = function () { m[o[0]] = i.value; out[k] = m; }; l.appendChild(i); fs.appendChild(l); }); return; }
        else { inp = document.createElement('input'); inp.type = type; inp.value = S[k] || ''; if (opt && type === 'text') inp.placeholder = opt; }
        inp.oninput = inp.onchange = function () { out[k] = inp.value; };
        wrap.appendChild(inp); fs.appendChild(wrap);
      });
    });
    function listEditor(items, fields, onchange) {
      var box = document.createElement('div'); box.className = 'listed';
      function draw() {
        box.innerHTML = '';
        items.forEach(function (it, i) {
          var row = document.createElement('div'); row.className = 'li';
          fields.forEach(function (f) { var l = document.createElement('label'); l.textContent = f[1]; var x = document.createElement(f[2] === 'textarea' ? 'textarea' : 'input'); if (f[2] === 'textarea') x.rows = 2; x.value = it[f[0]] || ''; x.oninput = function () { it[f[0]] = x.value; onchange(items); }; l.appendChild(x); row.appendChild(l); });
          var b = document.createElement('button'); b.type = 'button'; b.className = 'btn s ghost'; b.textContent = 'Hapus'; b.onclick = function () { items.splice(i, 1); onchange(items); draw(); }; row.appendChild(b);
          box.appendChild(row);
        });
        var add = document.createElement('button'); add.type = 'button'; add.className = 'btn s ghost'; add.textContent = '+ Tambah'; add.onclick = function () { items.push({}); onchange(items); draw(); }; box.appendChild(add);
      }
      draw(); return box;
    }
    sf.onsubmit = function (e) {
      e.preventDefault(); var body = {}; Object.keys(out).forEach(function (k) { if (k !== '__html') body[k] = out[k]; }); (out.__html || []).forEach(function (p) { body[p[0]] = p[1]._val(); });
      msg('Menyimpan…', true); post('/kelola/pengaturan', body).then(function (j) { msg(j.ok ? 'Tersimpan ✓' : 'Gagal', j.ok); });
    };
    if (location.hash) { var t = $(location.hash); if (t) t.scrollIntoView(); }
  }
})();
