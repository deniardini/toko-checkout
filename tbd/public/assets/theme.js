/* Tema Toko Betawi — interaksi (menu, kategori, tanya jawab, galeri, bar beli, formulir pesanan khusus). */
(function () {
  'use strict';
  function $(s, r) { return (r || document).querySelector(s); }
  function $$(s, r) { return [].slice.call((r || document).querySelectorAll(s)); }
  function rp(n) { return 'Rp' + Math.round(n || 0).toLocaleString('id-ID'); }
  // Pelacakan pesanan (hanya pesanan asli): GA4, Google Ads, Meta, TikTok, GTM
  window.tbTrack = function (kind, d) {
    var v = Math.round(d.total || 0), cur = 'IDR';
    try { (window.dataLayer = window.dataLayer || []).push({ event: kind === 'purchase' ? 'tb_purchase' : 'tb_lead', transaction_id: d.invoice, value: v, currency: cur }); } catch (e) { }
    try { if (window.gtag) { gtag('event', kind === 'purchase' ? 'purchase' : 'generate_lead', { transaction_id: d.invoice, value: v, currency: cur }); var aw = window.TB_TRACK && TB_TRACK.aw; if (aw) gtag('event', 'conversion', { send_to: aw, value: v, currency: cur, transaction_id: d.invoice }); } } catch (e) { }
    try { if (window.fbq) fbq('track', kind === 'purchase' ? 'Purchase' : 'Lead', { value: v, currency: cur }); } catch (e) { }
    try { if (window.ttq) ttq.track(kind === 'purchase' ? 'CompletePayment' : 'SubmitForm', { value: v, currency: cur }); } catch (e) { }
  };
  if (window.TOKO_CONFIG && !TOKO_CONFIG.onOrder) TOKO_CONFIG.onOrder = function (d) { window.tbTrack('purchase', d); };
  // Menu ponsel
  var mt = $('#menuToggle'), nm = $('#navbarMenu');
  if (mt && nm) mt.addEventListener('click', function () { nm.classList.toggle('active'); });
  // Dropdown kategori
  var cb = $('#categoryDropdownBtn'), cl = $('#categoryDropdownList');
  if (cb && cl) { cb.addEventListener('click', function (e) { e.stopPropagation(); cl.classList.toggle('show'); }); document.addEventListener('click', function () { cl.classList.remove('show'); }); }
  // Tanya jawab
  $$('.qna-question').forEach(function (b) { b.addEventListener('click', function () { var on = b.classList.contains('active'); $$('.qna-question').forEach(function (x) { x.classList.remove('active'); x.nextElementSibling.style.display = 'none'; }); if (!on) { b.classList.add('active'); b.nextElementSibling.style.display = 'block'; } }); });
  // Galeri produk
  window.showImage = function (src) { var m = $('#mainImage'); if (m) m.src = src; };
  // Video YouTube ringan
  document.addEventListener('click', function (e) { var b = e.target.closest && e.target.closest('.mn-yt'); if (!b) return; e.preventDefault(); var f = document.createElement('iframe'); f.src = 'https://www.youtube-nocookie.com/embed/' + b.getAttribute('data-yt') + '?autoplay=1&rel=0'; f.allow = 'autoplay; encrypted-media; picture-in-picture'; f.allowFullscreen = true; f.style.cssText = 'position:absolute;inset:0;width:100%;height:100%;border:0'; b.replaceWith(f); });
  // Bar beli di ponsel (halaman produk)
  var buy = $('.mn-buy');
  if (buy && document.body.classList.contains('mn-bar-on')) {
    var pr = $('.price-format', buy), btn = $('.mn-btns .cart-button', buy), h1 = $('.single-post h1');
    var bar = document.createElement('div'); bar.className = 'mn-bar';
    bar.innerHTML = '<div class="mn-bar-i"><small></small><b></b></div><button type="button"></button>';
    $('small', bar).textContent = h1 ? h1.textContent : ''; $('b', bar).innerHTML = pr ? pr.innerHTML : ''; $('button', bar).textContent = btn ? btn.textContent.trim() : 'Pesan';
    $('button', bar).addEventListener('click', function () { if (btn) btn.click(); });
    document.body.appendChild(bar);
  }
  // Formulir pesanan khusus (mis. kualian)
  var f = $('#inq');
  if (f) {
    var tot = $('#inq-total'), dp = +f.dataset.dp || 0;
    var calc = function () { var o = f.ukuran.options[f.ukuran.selectedIndex]; var t = (+o.dataset.price || 0) * Math.max(1, +f.jumlah.value || 1); tot.textContent = 'Perkiraan total ' + rp(t) + (dp ? ' · DP ' + dp + '% = ' + rp(t * dp / 100) : ''); return t; };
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
      window.tbTrack('lead', d);
      try { fetch('/api/inquiry', { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify(d), keepalive: true }); } catch (x) { }
      setTimeout(function () { location.href = url; }, 400);
    });
  }
})();
