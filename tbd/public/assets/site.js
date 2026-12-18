/* TokoBangDen — interaksi halaman toko */
(function () {
  'use strict';
  function $(s, r) { return (r || document).querySelector(s); }
  function $$(s, r) { return [].slice.call((r || document).querySelectorAll(s)); }
  function rp(n) { return 'Rp' + Math.round(n || 0).toLocaleString('id-ID'); }
  // Galeri foto produk
  $$('.gal-th button').forEach(function (b) { b.addEventListener('click', function () { var m = $('#gal-main'); if (m) m.src = b.dataset.src; $$('.gal-th button').forEach(function (x) { x.classList.remove('on'); }); b.classList.add('on'); }); });
  // Pilihan ukuran: tampilkan harga ukuran yang dipilih
  $$('.vars .var').forEach(function (b) { b.addEventListener('click', function () { if (b.disabled) return; $$('.vars .var').forEach(function (x) { x.classList.remove('on'); }); b.classList.add('on'); var p = $('#pd-price'); if (p) p.textContent = rp(b.dataset.price); var sel = $('#inq select[name=ukuran]'); if (sel) { sel.selectedIndex = +b.dataset.i; sel.dispatchEvent(new Event('change')); } }); });
  // Tutup menu ponsel saat tautan diklik
  $$('.nav a').forEach(function (a) { a.addEventListener('click', function () { document.body.classList.remove('nav-open'); }); });
  // Formulir pesanan khusus (mis. kualian): dicatat lalu dikirim ke WhatsApp
  var f = $('#inq');
  if (f) {
    var tot = $('#inq-total'), dp = +f.dataset.dp || 0;
    function calc() { var o = f.ukuran.options[f.ukuran.selectedIndex]; var t = (+o.dataset.price || 0) * Math.max(1, +f.jumlah.value || 1); tot.textContent = 'Perkiraan total ' + rp(t) + (dp ? ' · DP ' + dp + '% = ' + rp(t * dp / 100) : ''); return t; }
    f.ukuran.addEventListener('change', calc); f.jumlah.addEventListener('input', calc); calc();
    f.addEventListener('submit', function (e) {
      e.preventDefault(); var t = calc();
      var d = { invoice: 'PK-' + new Date().toISOString().slice(2, 10).replace(/-/g, '') + '-' + Math.random().toString(36).slice(2, 6).toUpperCase(), produk: f.dataset.product, ukuran: f.ukuran.value, jumlah: f.jumlah.value, tanggal: f.tanggal.value, nama: f.nama.value, wa: f.wa.value, alamat: f.alamat.value, catatan: f.catatan.value, total: t, jenis: 'Pesanan khusus' };
      var tgl = new Date(d.tanggal + 'T00:00:00').toLocaleDateString('id-ID', { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' });
      var L = ['*PESANAN KHUSUS — ' + f.dataset.store + '*', 'No.: ' + d.invoice, '', 'Produk: *' + d.produk + '*', 'Ukuran: ' + d.ukuran, 'Jumlah: ' + d.jumlah, 'Perkiraan total: ' + rp(t)];
      if (dp) L.push('DP ' + dp + '%: ' + rp(t * dp / 100));
      L.push('', 'Tanggal acara: ' + tgl, 'Lokasi: ' + d.alamat, 'Nama: ' + d.nama, 'No. WA: ' + d.wa); if (d.catatan) L.push('Catatan: ' + d.catatan);
      L.push('', '_Mohon konfirmasi jadwal & total. Pembayaran DP setelah dikonfirmasi CS._');
      var url = 'https://wa.me/' + f.dataset.wa + '?text=' + encodeURIComponent(L.join('\n'));
      var test = false; try { test = localStorage.getItem('tk-test') === '1' || /[?&]tes=1/.test(location.search); } catch (x) { }
      if (test) { alert('MODE TES — tidak dikirim.\n\n' + L.join('\n')); return; }
      try { fetch('/api/inquiry', { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify(d), keepalive: true }); } catch (x) { }
      setTimeout(function () { location.href = url; }, 400);
    });
  }
})();
