/*!
 * Toko Checkout v1.0.6
 * Keranjang + checkout WhatsApp untuk toko di Blogger.
 * (c) 2026 Deni Ardini. Seluruh hak cipta dilindungi.
 *
 * Pemasangan: taruh blok window.TOKO_CONFIG di tema (lihat README), lalu
 * <script src="https://cdn.jsdelivr.net/gh/deniardini/toko-checkout@v1.0.0/toko-checkout.js"></script>
 *
 * Format isi postingan produk yang dibaca:
 *   <p>HargaCoret/Rp30000</p>  (opsional)
 *   <p>MinQty/1</p>            (opsional)
 *   <p>Harga/Rp25000</p>
 *   <p>Stok/Habis</p>          (opsional, menandai produk habis)
 *   <p>Pilih Varian:</p><ul class="variations"><li>Merah</li><li>Biru +Rp5000</li></ul>
 *   <p>Tambahan:</p><ul class="addon"><li>Kartu ucapan +Rp3000</li></ul>
 */
(function (w, d) {
  'use strict';
  if (w.TokoCheckout && w.TokoCheckout.version) return;

  var VERSION = '1.0.7';
  var CART_KEY = 'toko-cart';
  var C = {};

  /* ---------------------------------------------------------------- util */
  function $(id) { return d.getElementById(id); }
  function qs(sel, root) { return (root || d).querySelector(sel); }
  function qsa(sel, root) { return Array.prototype.slice.call((root || d).querySelectorAll(sel)); }
  function el(tag, attrs, html) {
    var e = d.createElement(tag);
    if (attrs) for (var k in attrs) {
      if (k === 'class') e.className = attrs[k];
      else if (k === 'text') e.textContent = attrs[k];
      else if (k.indexOf('on') === 0) e.addEventListener(k.slice(2), attrs[k]);
      else e.setAttribute(k, attrs[k]);
    }
    if (html != null) e.innerHTML = html;
    return e;
  }
  // Ikon garis (line icons) — kesan rapi & dewasa, ganti emoji. stroke = currentColor.
  var ICO = {
    delivery: '<path d="M3 7h11v8H3z"/><path d="M14 10h4l3 3v2h-7"/><circle cx="7" cy="17" r="1.8"/><circle cx="17" cy="17" r="1.8"/>',
    takeaway: '<path d="M4 9l1-4h14l1 4"/><path d="M5 9v10h14V9"/><path d="M9 19v-5h6v5"/><path d="M4 9h16"/>',
    ekspedisi: '<path d="M12 3l8 4v10l-8 4-8-4V7z"/><path d="M4 7l8 4 8-4"/><path d="M12 11v10"/>',
    cart: '<path d="M3 4h2l2.4 11h10.2L20 7H6.2"/><circle cx="9" cy="19" r="1.4"/><circle cx="17" cy="19" r="1.4"/>',
    pin: '<path d="M12 21s-6-5.6-6-11a6 6 0 0 1 12 0c0 5.4-6 11-6 11z"/><circle cx="12" cy="10" r="2.2"/>',
    phone: '<rect x="7" y="3" width="10" height="18" rx="2"/><path d="M11 18h2"/>',
    check: '<circle cx="12" cy="12" r="9"/><path d="M8 12.5l2.6 2.6L16 9.5"/>'
  };
  function ico(k, size) { var p = ICO[k]; return p ? '<svg class="tk-ico" width="' + (size || 22) + '" height="' + (size || 22) + '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' + p + '</svg>' : ''; }
  function typeIcon(k, t) { return (C.iconStyle === 'emoji' && t.icon) ? esc(t.icon) : ico(k, 26); }
  function esc(s) { return String(s == null ? '' : s).replace(/[&<>"']/g, function (c) { return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]; }); }
  function rp(n) { return 'Rp' + Math.round(n || 0).toLocaleString('id-ID'); }
  function toNum(s) { if (s == null) return null; var v = String(s).replace(/[^0-9]/g, ''); return v ? parseInt(v, 10) : null; }
  function pick() { for (var i = 0; i < arguments.length; i++) if (arguments[i] !== undefined && arguments[i] !== null && arguments[i] !== '') return arguments[i]; }
  function num() { for (var i = 0; i < arguments.length; i++) { var v = arguments[i]; if (v !== undefined && v !== null && v !== '' && !isNaN(Number(v))) return Number(v); } return 0; }
  function store(k, v) { try { if (v === undefined) return localStorage.getItem(k); if (v === null) localStorage.removeItem(k); else localStorage.setItem(k, v); } catch (e) { return null; } }
  function cleanTitle(t) { return String(t || '').replace(/^\s*MPOK NINI\s*[-–|]\s*/i, '').trim(); }
  function pad(n) { return (n < 10 ? '0' : '') + n; }

  /* -------------------------------------------------------------- config */
  function typeCfg(own, legacy, enabled, def) {
    if (own === false) return null;
    if (own) return Object.assign({}, def, own);
    if (enabled === false) return null;
    return Object.assign({}, def, legacy || {});
  }
  function loadConfig() {
    var t = w.TOKO_CONFIG || {};
    var outlet = t.outlet || w.outletLocation || (w.outletLat ? { lat: Number(w.outletLat), lng: Number(w.outletLng) } : null);
    C = {
      storeName: pick(t.storeName, (d.title.split('|')[0] || '').trim(), 'Toko'),
      wa: String(pick(t.waNumber, w.waNumber, '')).replace(/[^0-9]/g, ''),
      outlet: outlet,
      // Toko lain dalam satu grup: [{ name, url, lat, lng }]. Bila titik antar jauh lebih dekat ke toko lain, pembeli diberi saran.
      // Titik kirim tambahan (stok sama, mis. gudang/pusat): [{ name, lat, lng }]. Ongkir dihitung dari titik terdekat.
      outletName: t.outletName || 'Toko',
      outletAddress: t.outletAddress || '',
      origins: Array.isArray(t.extraOutlets) ? t.extraOutlets.filter(function (x) { return x && isFinite(x.lat) && isFinite(x.lng); }) : [],
      siblings: Array.isArray(t.siblingStores) ? t.siblingStores.filter(function (x) { return x && x.url && isFinite(x.lat) && isFinite(x.lng); }) : [],
      minAddr: num(t.minAddressLength, null, 15),
      flatKm: num(t.flatKm, w.maxDistance, 3),
      flatRate: num(t.flatRate, w.flatRate, 10000),
      perKm: num(t.perKmRate, w.perKMRate, 3000),
      maxKm: num(t.maxDeliveryKm, w.maxDeliveryDistance, 10),
      payments: t.payments || w.paymentMethods || {},
      types: {
        delivery: typeCfg(t.delivery, w.deliveryButton, w.purchaseTypeDelivery, { icon: '🛵', label: 'Antar Express', desc: 'Diantar kurir ke alamat Anda' }),
        takeaway: typeCfg(t.takeaway, w.takeawayButton, w.purchaseTypeTakeaway, { icon: '🏃', label: 'Ambil Sendiri', desc: 'Datang ke toko, pesanan sudah siap' }),
        ekspedisi: typeCfg(t.ekspedisi, w.ekspedisiButton, w.purchaseTypeEkspedisi, { icon: '📦', label: 'Antar Luar Kota', desc: 'Dikirim lewat ekspedisi', note: '(Harga belum termasuk ongkir. Ongkir kami infokan lewat WhatsApp.)' })
      },
      totalDiscount: t.totalDiscount !== undefined ? t.totalDiscount : (w.totalDiscount || null),
      shippingDiscount: t.shippingDiscount !== undefined ? t.shippingDiscount : (w.shippingDiscount || null),
      schedule: Object.assign({ enabled: true, minDateOffset: 0, minTimeOffset: 30, defaultTime: '10:00', note: '' }, w.deliveryFormConfig || {}, t.schedule || {}),
      googleForm: t.googleForm || null,
      googleMapsKey: t.googleMapsKey || '',
      submitLabel: t.submitLabel || 'Pesan Sekarang',
      ongkirEstimate: t.ongkirEstimate !== false,
      payAfterConfirm: t.payAfterConfirm !== false,
      hidePayDetail: t.hidePayDetail !== false,
      ongkirNote: t.ongkirNote || 'Ongkir final mengikuti tarif aktual kurir/ojek online saat pengiriman, dikonfirmasi CS sebelum pembayaran.',
      testMode: !!t.testMode || testFlag(),
      floatingWA: t.floatingWA !== undefined ? t.floatingWA : (w.floatingWAConfig || null),
      related: t.relatedCount === 0 ? 0 : (t.relatedCount || 8),
      hours: t.hours || null,
      refInMessage: t.refInMessage !== false,
      gift: t.giftOption ? Object.assign({ label: 'Kirim sebagai hadiah', hint: 'Penerima berbeda dari pemesan. Alamat di atas diisi alamat penerima.', card: true }, typeof t.giftOption === 'object' ? t.giftOption : {}) : null,
      refDays: num(t.refDays, null, 30),
      titlePrefixRe: t.titlePrefix ? new RegExp('^\\s*' + t.titlePrefix.replace(/[.*+?^${}()|[\]\\]/g, '\\$&') + '\\s*[-\\u2013|]\\s*', 'i') : null
    };
    if (C.titlePrefixRe) cleanTitle = function (s) { return String(s || '').replace(C.titlePrefixRe, '').trim(); };
  }

  // Mode tes per perangkat: buka website dengan ?tes=1 (aktif) atau ?tes=0 (mati).
  function testFlag() {
    try { var q = new URLSearchParams(location.search).get('tes'); if (q === '1') store('tk-test', '1'); if (q === '0') store('tk-test', null); } catch (e) { }
    return store('tk-test') === '1';
  }

  /* ---------------------------------------------------- product parsing */
  function parseText(txt) {
    txt = txt || '';
    var h = txt.match(/(?:^|[^A-Za-z])Harga\/\s*Rp\s*([0-9.,]+)/i);
    var c = txt.match(/HargaCoret\/\s*Rp\s*([0-9.,]+)/i);
    var m = txt.match(/MinQty\/\s*([0-9]+)/i);
    return { price: h ? toNum(h[1]) : null, coret: c ? toNum(c[1]) : null, min: m ? Math.max(1, parseInt(m[1], 10)) : 1, habis: /Stok\/\s*Habis/i.test(txt) };
  }
  function idFromPriceEl(e) { return e && e.id ? e.id.replace(/^price-(coret-)?/, '') : ''; }

  // Cari sumber isi postingan untuk produk tertentu (kartu atau halaman produk).
  function bodyFor(id, fromEl) {
    var v = $('variation-' + id) || $('addon-' + id);
    if (v) {
      // Isi postingan disimpan sebagai teks (data-body / textarea / template), gambar tidak diunduh.
      if (!v._tkBody && (v.tagName === 'TEXTAREA' || v.hasAttribute('data-body'))) {
        var t = d.createElement('template'); t.innerHTML = v.tagName === 'TEXTAREA' ? v.value : v.getAttribute('data-body'); v._tkBody = t.content;
      }
      return v._tkBody || v.content || v;
    }
    var card = fromEl && fromEl.closest ? fromEl.closest('.post') : null;
    if (card) return card;
    var single = fromEl && fromEl.closest ? fromEl.closest('.single-post') : null;
    if (single) return qs('.post-body', single) || single;
    return fromEl || null;
  }

  function parseOptionItem(li, base) {
    var t = (li.textContent || '').replace(/\s+/g, ' ').trim();
    var delta = 0, m;
    if ((m = t.match(/[+\-]\s*Rp\s*([0-9.,]+)/i))) delta = (t.match(/-\s*Rp/i) ? -1 : 1) * toNum(m[1]);
    else if ((m = t.match(/\(\s*Rp\s*([0-9.,]+)\s*\)/i))) delta = toNum(m[1]) - (base || 0);
    var name = t.replace(/\(\s*Rp\s*[0-9.,]+\s*\)/gi, '').replace(/[+\-]\s*Rp\s*[0-9.,]+/gi, '').replace(/\(?\s*habis\s*\)?/i, '').trim();
    return { name: name, delta: delta, habis: /\bhabis\b/i.test(t) };
  }

  function readOptions(root, base) {
    var groups = [];
    if (!root) return groups;
    qsa('ul.variations, ul.variations2, ul.addon', root).forEach(function (ul) {
      var lab = ul.previousElementSibling;
      var label = lab && lab.tagName === 'P' ? lab.textContent.replace(/\s+/g, ' ').trim().replace(/:$/, '') : '';
      var isAddon = ul.classList.contains('addon');
      var items = qsa(':scope > li', ul).map(function (li) { return parseOptionItem(li, base); }).filter(function (o) { return o.name; });
      if (!items.length) return;
      groups.push({ label: label || (isAddon ? 'Tambahan' : 'Pilih Varian'), addon: isAddon, items: items, showAbs: ul.classList.contains('variations2') });
    });
    return groups;
  }

  function productInfo(title, priceId) {
    var id = String(priceId || '').replace(/^price-/, '');
    var pe = $('price-' + id);
    var root = bodyFor(id, pe);
    var src = (root && root.textContent) || (pe && pe.getAttribute('data-raw')) || '';
    var info = parseText(src);
    if (info.price == null && pe && pe.getAttribute('data-price')) info.price = toNum(pe.getAttribute('data-price'));
    if (info.price == null && pe) info.price = toNum(pe.textContent);
    info.id = id; info.title = title; info.groups = readOptions(root, info.price);
    return info;
  }

  /* ------------------------------------------------- price rendering */
  function renderPrices(scope) {
    scope = scope || d;
    qsa('.price-format[id^="price-"], .price-coret-format[id^="price-coret-"]', scope).forEach(function (e) {
      if (e.getAttribute('data-tk')) return;
      var raw = e.textContent;
      if (!/\S/.test(raw)) { var src = bodyFor(e.id.replace(/^price-(coret-)?/, ''), e); raw = (src && src.textContent) || ''; }
      var info = parseText(raw);
      e.setAttribute('data-tk', '1');
      if (info.price == null && info.coret == null && /^\s*Rp\s*[0-9.]+\s*$/.test(raw)) { e.setAttribute('data-price', toNum(raw)); return; }
      e.setAttribute('data-raw', raw.slice(0, 4000));
      var isCoret = e.classList.contains('price-coret-format');
      var val = isCoret ? info.coret : info.price;
      if (val) { e.textContent = rp(val); e.setAttribute('data-price', val); }
      else { e.textContent = ''; e.style.display = 'none'; }
      if (!isCoret) {
        var card = e.closest('.post') || e.closest('.single-post');
        if (card && info.price && info.coret && info.coret > info.price) addBadge(card, Math.round((1 - info.price / info.coret) * 100));
        if (card && info.habis) markHabis(card);
      }
    });
    // Sembunyikan baris kode di halaman produk.
    qsa('.single-post .post-body p, .single-post .post-body div').forEach(function (p) {
      if (p.children.length > 1) return;
      if (/^\s*(Harga|HargaCoret|MinQty|Stok|Status)\/\S*/i.test(p.textContent) && p.textContent.trim().length < 40) p.style.display = 'none';
    });
  }
  function addBadge(card, pct) {
    if (pct <= 0) return;
    var host = qs('.post-image-wrapper', card) || ($('mainImage') && $('mainImage').parentElement);
    if (!host || qs('.discount-badge', host)) return;
    if (getComputedStyle(host).position === 'static') host.style.position = 'relative';
    host.appendChild(el('span', { class: 'discount-badge', text: '-' + pct + '%' }));
  }
  function markHabis(card) {
    qsa('button.cart-button', card).forEach(function (b) {
      if (/keranjang/i.test(b.textContent) || /addToCart/.test(b.getAttribute('onclick') || '')) { b.disabled = true; b.classList.add('tk-habis'); b.textContent = 'Stok Habis'; }
    });
  }

  /* --------------------------------------------------------- cart state */
  var cart = [];
  function loadCart() { try { cart = JSON.parse(store(CART_KEY) || '[]') || []; } catch (e) { cart = []; } if (!Array.isArray(cart)) cart = []; }
  function saveCart() { store(CART_KEY, JSON.stringify(cart)); updateCount(); }
  function subtotal() { return cart.reduce(function (s, i) { return s + i.unit * i.qty; }, 0); }
  function countItems() { return cart.reduce(function (s, i) { return s + i.qty; }, 0); }
  function updateCount() { var c = $('cart-count'); if (c) c.textContent = countItems(); }
  function addItem(info, opts, qty) {
    var label = opts.map(function (o) { return o.name; }).join(', ');
    var unit = (info.price || 0) + opts.reduce(function (s, o) { return s + (o.delta || 0); }, 0);
    var key = info.id + '|' + label;
    var ex = cart.filter(function (i) { return i.key === key; })[0];
    if (ex) ex.qty += qty; else cart.push({ key: key, id: info.id, title: info.title, options: label, unit: unit, qty: qty, min: info.min || 1, note: '' });
    saveCart();
    feedback(cleanTitle(info.title));
  }
  function feedback(name) {
    var ic = $('cart-icon');
    if (ic) { ic.classList.remove('tk-bounce'); void ic.offsetWidth; ic.classList.add('tk-bounce'); }
    var t = $('tk-toast');
    if (!t) { t = el('div', { id: 'tk-toast', role: 'status' }); d.body.appendChild(t); }
    t.innerHTML = '';
    t.appendChild(el('span', { text: '✔ ' + name + ' masuk keranjang' }));
    t.appendChild(el('button', { type: 'button', class: 'tk-toast-btn', text: 'Lihat Keranjang →', onclick: function () { t.classList.remove('show'); showCart(); } }));
    t.classList.add('show', 'tk-toast-act');
    clearTimeout(feedback._t); feedback._t = setTimeout(function () { t.classList.remove('show'); }, 4500);
  }

  /* -------------------------------------------------------- popup (opsi) */
  function overlay(inner, onClose) {
    closeOverlay();
    var o = el('div', { class: 'tk-overlay', id: 'tk-overlay' });
    var box = el('div', { class: 'tk-dialog', role: 'dialog', 'aria-modal': 'true' });
    box.appendChild(inner);
    o.appendChild(box);
    o.addEventListener('click', function (e) { if (e.target === o) { closeOverlay(); if (onClose) onClose(); } });
    d.body.appendChild(o);
    return box;
  }
  function closeOverlay() { var o = $('tk-overlay'); if (o) o.remove(); }

  function optionDialog(info) {
    var wrap = el('div');
    wrap.appendChild(el('h3', { class: 'tk-dlg-title', text: cleanTitle(info.title) }));
    var chosen = {};
    info.groups.forEach(function (g, gi) {
      var box = el('div', { class: 'tk-group' });
      box.appendChild(el('div', { class: 'tk-group-label', text: g.label + (g.addon ? ' (opsional)' : '') }));
      g.items.forEach(function (it, ii) {
        var id = 'tk-o-' + gi + '-' + ii;
        var price = g.showAbs ? ' (' + rp(info.price + it.delta) + ')' : (it.delta ? ' (' + (it.delta > 0 ? '+' : '-') + rp(Math.abs(it.delta)) + ')' : '');
        var row = el('label', { class: 'tk-opt' + (it.habis ? ' tk-dis' : ''), for: id });
        var inp = el('input', { type: g.addon ? 'checkbox' : 'radio', name: 'tk-g' + gi, id: id });
        if (it.habis) inp.disabled = true;
        inp.addEventListener('change', function () {
          if (g.addon) { chosen[gi] = qsa('input[name="tk-g' + gi + '"]', wrap).map(function (x, xi) { return x.checked ? g.items[xi] : null; }).filter(Boolean); }
          else chosen[gi] = [it];
          err.style.display = 'none'; refresh();
        });
        row.appendChild(inp);
        row.appendChild(el('span', { text: it.name + price + (it.habis ? ' — Habis' : '') }));
        box.appendChild(row);
      });
      wrap.appendChild(box);
    });
    var min = info.min || 1, qty = min;
    var qrow = el('div', { class: 'tk-qtyrow' });
    qrow.appendChild(el('span', { text: 'Jumlah' }));
    var qc = qtyControl(qty, min, function (v) { qty = v; refresh(); });
    qrow.appendChild(qc);
    wrap.appendChild(qrow);
    if (min > 1) wrap.appendChild(el('div', { class: 'tk-muted', text: 'Minimal pembelian ' + min + ' pcs' }));
    var tot = el('div', { class: 'tk-total' });
    wrap.appendChild(tot);
    var err = el('div', { class: 'tk-err' });
    wrap.appendChild(err);
    var act = el('div', { class: 'tk-actions' });
    act.appendChild(el('button', { type: 'button', class: 'tk-btn tk-ghost', text: 'Batal', onclick: closeOverlay }));
    act.appendChild(el('button', { type: 'button', class: 'tk-btn tk-primary', text: 'Masukkan Keranjang', onclick: function () {
      var opts = [];
      for (var gi = 0; gi < info.groups.length; gi++) {
        var g = info.groups[gi];
        if (!g.addon && !(chosen[gi] && chosen[gi].length)) { err.textContent = 'Pilih ' + g.label.toLowerCase().replace(/^pilih\s*/, '') + ' dulu ya.'; err.style.display = 'block'; return; }
        (chosen[gi] || []).forEach(function (o) { opts.push(o); });
      }
      closeOverlay(); addItem(info, opts, qty);
    } }));
    wrap.appendChild(act);
    function refresh() {
      var opts = []; Object.keys(chosen).forEach(function (k) { opts = opts.concat(chosen[k]); });
      var unit = info.price + opts.reduce(function (s, o) { return s + o.delta; }, 0);
      tot.textContent = 'Total: ' + rp(unit * qty);
    }
    refresh();
    overlay(wrap);
  }

  function qtyControl(value, min, onChange) {
    var box = el('div', { class: 'tk-qty' });
    var inp = el('input', { type: 'number', min: String(min), value: String(value), inputmode: 'numeric', 'aria-label': 'Jumlah' });
    function set(v) { v = Math.max(min, parseInt(v, 10) || min); inp.value = v; onChange(v); }
    box.appendChild(el('button', { type: 'button', 'aria-label': 'Kurangi', text: '−', onclick: function () { set((parseInt(inp.value, 10) || min) - 1); } }));
    box.appendChild(inp);
    box.appendChild(el('button', { type: 'button', 'aria-label': 'Tambah', text: '+', onclick: function () { set((parseInt(inp.value, 10) || min) + 1); } }));
    inp.addEventListener('change', function () { set(inp.value); });
    return box;
  }

  /* -------------------------------------------------- public: add to cart */
  function addToCart(title, priceId) {
    var info = productInfo(title, priceId);
    if (!info.price) { alertBox('Harga produk ini belum tersedia. Silakan hubungi kami lewat WhatsApp.'); return; }
    if (info.habis) { alertBox('Maaf, stok produk ini sedang habis.'); return; }
    var needDialog = info.groups.length || info.min > 1;
    if (needDialog) optionDialog(info); else addItem(info, [], 1);
  }
  function alertBox(msg) {
    var wrap = el('div');
    wrap.appendChild(el('p', { class: 'tk-msg', text: msg }));
    var act = el('div', { class: 'tk-actions' });
    act.appendChild(el('button', { type: 'button', class: 'tk-btn tk-primary', text: 'OK', onclick: closeOverlay }));
    wrap.appendChild(act);
    overlay(wrap);
  }

  /* --------------------------------------------------------- cart modal */
  var state = { step: 'cart', type: null, payment: null, loc: null, km: null, ongkir: null, ref: '' };
  function modal() { return $('cart-modal'); }
  function area() { return $('cart-items'); }
  function showCart() {
    var m = modal(); if (!m) return;
    loadCart();
    state.step = 'cart';
    m.classList.add('show', 'tk-open');
    m.style.display = 'block';
    d.body.classList.add('tk-noscroll');
    render();
  }
  function hideCart() {
    var m = modal(); if (!m) return;
    m.classList.remove('show', 'tk-open');
    m.style.display = 'none';
    d.body.classList.remove('tk-noscroll');
    destroyMap();
  }
  function render() {
    var a = area(); if (!a) return;
    a.innerHTML = '';
    if (state.step === 'cart') renderCart(a);
    else if (state.step === 'type') renderTypes(a);
    else renderForm(a);
    var box = a.closest('.cart-content'); if (box) box.scrollTop = 0;
  }

  function renderCart(a) {
    if (!cart.length) {
      a.appendChild(el('div', { class: 'tk-empty' }, '<div class="tk-empty-ic">' + ico('cart', 40) + '</div><p>Keranjang masih kosong.</p>'));
      a.appendChild(el('button', { type: 'button', class: 'tk-btn tk-ghost tk-block', text: 'Lanjut Belanja', onclick: hideCart }));
      return;
    }
    cart.forEach(function (it, idx) {
      var row = el('div', { class: 'tk-item' });
      var head = el('div', { class: 'tk-item-head' });
      head.appendChild(el('div', { class: 'tk-item-name' }, esc(cleanTitle(it.title)) + (it.options ? '<small>' + esc(it.options) + '</small>' : '')));
      head.appendChild(el('button', { type: 'button', class: 'tk-x', 'aria-label': 'Hapus', text: '×', onclick: function () { cart.splice(idx, 1); saveCart(); render(); } }));
      row.appendChild(head);
      var line = el('div', { class: 'tk-item-line' });
      line.appendChild(qtyControl(it.qty, it.min || 1, function (v) { it.qty = v; saveCart(); sub.textContent = rp(it.unit * it.qty); totalEl.textContent = rp(subtotal()); }));
      var sub = el('div', { class: 'tk-item-sub', text: rp(it.unit * it.qty) });
      line.appendChild(sub);
      row.appendChild(line);
      row.appendChild(el('div', { class: 'tk-muted', text: rp(it.unit) + ' / pcs' + ((it.min || 1) > 1 ? ' · min. ' + it.min : '') }));
      var note = el('input', { type: 'text', class: 'tk-input tk-note', placeholder: 'Catatan untuk produk ini (opsional)', value: it.note || '' });
      note.addEventListener('input', function () { it.note = note.value; saveCart(); });
      row.appendChild(note);
      a.appendChild(row);
    });
    var tot = el('div', { class: 'tk-sum' });
    tot.appendChild(el('span', { text: 'Total Belanja' }));
    var totalEl = el('strong', { text: rp(subtotal()) });
    tot.appendChild(totalEl);
    a.appendChild(tot);
    var act = el('div', { class: 'tk-actions' });
    act.appendChild(el('button', { type: 'button', class: 'tk-btn tk-ghost', text: 'Lanjut Belanja', onclick: hideCart }));
    act.appendChild(el('button', { type: 'button', class: 'tk-btn tk-primary', text: 'Checkout', onclick: function () { state.step = 'type'; render(); } }));
    a.appendChild(act);
  }

  function renderTypes(a) {
    a.appendChild(el('h4', { class: 'tk-step', text: 'Pilih Cara Pengambilan' }));
    ['delivery', 'takeaway', 'ekspedisi'].forEach(function (k) {
      var t = C.types[k]; if (!t) return;
      var b = el('button', { type: 'button', class: 'tk-type', onclick: function () { state.type = k; state.step = 'form'; state.payment = null; state.pickup = null; render(); } });
      b.innerHTML = '<span class="tk-type-ic">' + typeIcon(k, t) + '</span><span><b>' + esc(t.label) + '</b><small>' + esc(t.desc || '') + '</small></span>';
      a.appendChild(b);
    });
    a.appendChild(el('button', { type: 'button', class: 'tk-btn tk-ghost tk-block', text: '← Kembali ke Keranjang', onclick: function () { state.step = 'cart'; render(); } }));
  }

  /* ----------------------------------------------------------- checkout */
  function field(labelText, input, hint) {
    var f = el('div', { class: 'tk-field' });
    if (labelText) f.appendChild(el('label', { class: 'tk-label', for: input.id, text: labelText }));
    f.appendChild(input);
    if (hint) f.appendChild(el('div', { class: 'tk-muted', text: hint }));
    var er = el('div', { class: 'tk-err', id: input.id + '-err' });
    f.appendChild(er);
    return f;
  }
  function showErr(id, msg) {
    var e = $(id + '-err'), i = $(id);
    if (e) { e.textContent = msg; e.style.display = 'block'; }
    if (i) { i.classList.add('tk-bad'); i.scrollIntoView({ behavior: 'smooth', block: 'center' }); try { i.focus({ preventScroll: true }); } catch (x) { } }
  }
  function clearErr(id) { var e = $(id + '-err'), i = $(id); if (e) e.style.display = 'none'; if (i) i.classList.remove('tk-bad'); }

  function renderForm(a) {
    var t = C.types[state.type];
    a.appendChild(el('h4', { class: 'tk-step' }, '<span class="tk-step-ic">' + typeIcon(state.type, t) + '</span>' + esc(t.label)));
    if (t.note) a.appendChild(el('div', { class: 'tk-note-box', text: t.note }));
    if (closedNow()) a.appendChild(el('div', { class: 'tk-note-box', text: C.hours.closedNote || 'Toko sedang tutup. Pesanan akan diproses pada jam buka berikutnya.' }));

    if (state.type === 'delivery') a.appendChild(locationBlock());

    var name = el('input', { type: 'text', id: 'tk-name', class: 'tk-input', autocomplete: 'name', placeholder: 'Nama lengkap', value: store('tk-name') || '' });
    name.addEventListener('input', function () { clearErr('tk-name'); });
    a.appendChild(field('Nama Lengkap', name));
    var phone = el('input', { type: 'tel', id: 'tk-phone', class: 'tk-input', autocomplete: 'tel', inputmode: 'tel', placeholder: 'cth: 0812xxxxxxx', value: store('tk-phone') || '' });
    phone.addEventListener('input', function () { clearErr('tk-phone'); });
    a.appendChild(field('No. HP / WhatsApp', phone));
    if (state.type !== 'takeaway') {
      var addr = el('textarea', { id: 'tk-addr', class: 'tk-input', rows: '3', autocomplete: 'street-address', placeholder: state.type === 'delivery' ? 'cth: Jl. Melati No. 12, RT 03/05, Kel. Jatimulya' : 'Alamat lengkap + kecamatan, kota, kode pos' });
      addr.value = store('tk-addr-' + state.type) || '';
      addr.addEventListener('input', function () { clearErr('tk-addr'); });
      a.appendChild(field(state.type === 'delivery' ? 'Alamat Lengkap' : 'Alamat Pengiriman', addr));
      if (state.type === 'delivery') {
        var pat = el('input', { type: 'text', id: 'tk-patokan', class: 'tk-input', autocomplete: 'off', placeholder: 'cth: depan masjid, rumah pagar hijau, sebelah warung (opsional)' });
        pat.value = store('tk-patokan') || '';
        a.appendChild(field('Patokan (opsional)', pat));
      }
      if (C.gift) a.appendChild(giftBlock());
    }
    if (state.type === 'takeaway' && C.origins.length) a.appendChild(pickupBlock());
    if (C.schedule.enabled && state.type !== 'ekspedisi') a.appendChild(scheduleBlock());

    a.appendChild(paymentBlock());
    var sum = el('div', { class: 'tk-summary', id: 'tk-summary' });
    a.appendChild(sum);
    updateSummary();

    var act = el('div', { class: 'tk-actions' });
    act.appendChild(el('button', { type: 'button', class: 'tk-btn tk-ghost', text: '← Kembali', onclick: function () { destroyMap(); state.step = 'type'; render(); } }));
    act.appendChild(el('button', { type: 'button', class: 'tk-btn tk-primary', id: 'tk-submit', text: C.submitLabel, onclick: submit }));
    a.appendChild(act);
    if (state.type === 'delivery') setTimeout(initMap, 30);
  }

  // Kirim sebagai hadiah: penerima berbeda + pesan kartu ucapan.
  function giftBlock() {
    var g = C.gift, wrap = el('div', { class: 'tk-field tk-gift' });
    var cb = el('input', { type: 'checkbox', id: 'tk-gift' });
    var lab = el('label', { class: 'tk-gift-t', for: 'tk-gift' });
    lab.appendChild(cb); lab.appendChild(el('span', { text: g.label }));
    wrap.appendChild(lab);
    var box = el('div', { class: 'tk-gift-box', id: 'tk-gift-box', style: 'display:none' });
    box.appendChild(el('div', { class: 'tk-muted', text: g.hint }));
    var rn = el('input', { type: 'text', id: 'tk-gift-name', class: 'tk-input', placeholder: 'Nama penerima' });
    rn.addEventListener('input', function () { clearErr('tk-gift-name'); });
    box.appendChild(field('Nama Penerima', rn));
    box.appendChild(field('No. HP Penerima (opsional)', el('input', { type: 'tel', id: 'tk-gift-phone', class: 'tk-input', inputmode: 'tel', placeholder: 'Untuk koordinasi kurir' })));
    if (g.card) box.appendChild(field('Pesan Kartu Ucapan (opsional)', el('textarea', { id: 'tk-gift-msg', class: 'tk-input', rows: '2', maxlength: '200', placeholder: 'cth: Selamat Idul Fitri, mohon maaf lahir dan batin. Dari keluarga Andi.' })));
    wrap.appendChild(box);
    cb.addEventListener('change', function () { box.style.display = cb.checked ? '' : 'none'; });
    return wrap;
  }

  // Ambil di Toko dengan beberapa lokasi: pembeli memilih toko pengambilan.
  function pickupList() { return [{ name: C.outletName, address: C.outletAddress || '' }].concat(C.origins.map(function (o) { return { name: o.name || 'Toko', address: o.address || '' }; })); }
  function pickupBlock() {
    var list = pickupList(), wrap = el('div', { class: 'tk-field' });
    wrap.appendChild(el('div', { class: 'tk-label', text: 'Ambil di Toko' }));
    var row = el('div', { class: 'tk-pays', id: 'tk-pickup' });
    var info = el('div', { class: 'tk-muted', id: 'tk-pickup-info' });
    list.forEach(function (o, i) {
      var b = el('button', { type: 'button', class: 'tk-pay' + (state.pickup === i ? ' on' : ''), text: o.name, onclick: function () {
        state.pickup = i; clearErr('tk-pickup');
        qsa('.tk-pay', row).forEach(function (x) { x.classList.remove('on'); }); b.classList.add('on');
        info.textContent = o.address || '';
      } });
      row.appendChild(b);
    });
    wrap.appendChild(row); wrap.appendChild(info);
    wrap.appendChild(el('div', { class: 'tk-err', id: 'tk-pickup-err' }));
    if (state.pickup != null && list[state.pickup]) info.textContent = list[state.pickup].address || '';
    return wrap;
  }
  function scheduleBlock() {
    var s = C.schedule, box = el('div', { class: 'tk-row2' });
    var now = new Date(); var min = new Date(now.getTime() + (s.minDateOffset || 0) * 86400000);
    var dmin = min.getFullYear() + '-' + pad(min.getMonth() + 1) + '-' + pad(min.getDate());
    var later = new Date(now.getTime() + (s.minTimeOffset || 0) * 60000);
    var tdef = (s.minDateOffset || 0) === 0 ? pad(later.getHours()) + ':' + pad(later.getMinutes()) : (s.defaultTime || '10:00');
    var dval = dmin, hh = C.hours;
    // Di luar jam operasional: geser ke jam buka (pagi ini) atau besok.
    if (hh && hh.open && hh.close && (s.minDateOffset || 0) === 0) {
      if (tdef > hh.close) { var tm = new Date(now.getTime() + 86400000); dval = tm.getFullYear() + '-' + pad(tm.getMonth() + 1) + '-' + pad(tm.getDate()); tdef = s.defaultTime && s.defaultTime >= hh.open ? s.defaultTime : hh.open; }
      else if (tdef < hh.open) tdef = hh.open;
    }
    var date = el('input', { type: 'date', id: 'tk-date', class: 'tk-input', min: dmin, value: dval });
    var time = el('input', { type: 'time', id: 'tk-time', class: 'tk-input', value: tdef });
    if (hh && hh.open && hh.close) { time.setAttribute('min', hh.open); time.setAttribute('max', hh.close); }
    time.addEventListener('input', function () { clearErr('tk-time'); });
    date.addEventListener('input', function () { clearErr('tk-time'); });
    box.appendChild(field(state.type === 'takeaway' ? 'Tanggal Ambil' : (s.dateLabel || 'Tanggal Kirim'), date));
    box.appendChild(field(state.type === 'takeaway' ? 'Jam Ambil' : (s.timeLabel || 'Jam Kirim'), time));
    var wrap = el('div'); wrap.appendChild(box);
    if (s.note) wrap.appendChild(el('div', { class: 'tk-muted', text: s.note }));
    return wrap;
  }

  function paymentBlock() {
    var wrap = el('div', { class: 'tk-field' });
    wrap.appendChild(el('div', { class: 'tk-label', text: 'Metode Pembayaran' }));
    var row = el('div', { class: 'tk-pays', id: 'tk-pay' });
    var info = el('div', { class: 'tk-payinfo', id: 'tk-payinfo' });
    payKeys().forEach(function (k) {
      var p = C.payments[k];
      var b = el('button', { type: 'button', class: 'tk-pay' + (state.payment === k ? ' on' : ''), text: p.title || k, onclick: function () {
        state.payment = k; clearErr('tk-pay');
        qsa('.tk-pay', row).forEach(function (x) { x.classList.remove('on'); }); b.classList.add('on');
        info.innerHTML = payInfo(p);
      } });
      row.appendChild(b);
    });
    wrap.appendChild(row);
    wrap.appendChild(info);
    wrap.appendChild(el('div', { class: 'tk-err', id: 'tk-pay-err' }));
    if (state.payment && C.payments[state.payment]) info.innerHTML = payInfo(C.payments[state.payment]);
    return wrap;
  }
  // Metode bayar yang berlaku untuk jenis pesanan ini (opsi `types: ['takeaway']` membatasi, mis. Bayar di Toko).
  function payKeys() { return Object.keys(C.payments).filter(function (k) { var t = C.payments[k].types; return !t || t.indexOf(state.type) >= 0; }); }
  function payInfo(p) {
    if (p.onSite) return '<div class="tk-note-box" style="margin:0 0 8px">' + esc(p.note || 'Bayar langsung di kasir saat mengambil pesanan.') + '</div>';
    // Bila bayar setelah konfirmasi CS, detail QRIS/rekening tidak ditampilkan di web: dikirim CS bersama total final.
    if (C.payAfterConfirm && C.hidePayDetail) return '<div class="tk-note-box" style="margin:0 0 8px">' + esc((p.title || 'Pembayaran') + ': detail pembayaran dikirim CS kami lewat WhatsApp bersama total final, setelah stok' + (state.type === 'takeaway' ? '' : ' dan ongkir') + ' dicek. Mohon bayar setelah menerima total final ya.') + '</div>';
    return payNote() + payInstruction(p.instruction || '');
  }
  // Alur bayar: pesan dulu, CS konfirmasi stok & total final, baru bayar.
  function payNote() {
    return C.payAfterConfirm ? '<div class="tk-note-box" style="margin:0 0 8px">Mohon bayar setelah CS kami mengonfirmasi stok dan total final lewat WhatsApp.</div>' : '';
  }
  function payInstruction(txt) {
    txt = String(txt).replace(/%0A/gi, '\n');
    var html = esc(txt).replace(/\[(https?:\/\/[^\]\s]+)\]/g, function (m, u) { return '<img class="tk-qris" alt="QRIS" loading="lazy" src="' + u + '">'; });
    return html.replace(/\n/g, '<br>');
  }

  function totals() {
    var sub = subtotal(), disc = 0, ong = null, ongDisc = 0;
    var td = C.totalDiscount;
    if (td && td.minOrder && td.discount && sub >= td.minOrder) disc = td.discount;
    if (state.type === 'delivery' && state.ongkir != null) {
      ong = state.ongkir;
      var sd = C.shippingDiscount;
      if (sd && sd.minOrder && sd.discount && sub >= sd.minOrder) ongDisc = Math.min(sd.discount, ong);
    }
    var total = sub - disc + (ong || 0) - ongDisc;
    return { sub: sub, disc: disc, ong: ong, ongDisc: ongDisc, total: total };
  }
  function updateSummary() {
    var s = $('tk-summary'); if (!s) return;
    var t = totals(), h = '';
    h += '<div><span>Total Belanja</span><span>' + rp(t.sub) + '</span></div>';
    if (t.disc) h += '<div class="tk-good"><span>Diskon</span><span>-' + rp(t.disc) + '</span></div>';
    else if (C.totalDiscount && C.totalDiscount.minOrder) {
      var kurang = C.totalDiscount.minOrder - t.sub;
      if (kurang > 0) h += '<div class="tk-hint">Belanja ' + rp(kurang) + ' lagi untuk diskon ' + rp(C.totalDiscount.discount) + '</div>';
    }
    if (state.type === 'delivery') {
      h += '<div><span>Estimasi Ongkir' + (state.km != null ? ' (' + String(state.km.toFixed(1)).replace('.', ',') + ' km)' : '') + '</span><span>' + (t.ong == null ? '<em>pasang titik antar</em>' : rp(t.ong)) + '</span></div>';
      if (t.ongDisc) h += '<div class="tk-good"><span>Potongan Ongkir</span><span>-' + rp(t.ongDisc) + '</span></div>';
    } else if (state.type === 'ekspedisi') h += '<div><span>Ongkos Kirim</span><span><em>diinfokan via WA</em></span></div>';
    var est = state.type === 'delivery' && C.ongkirEstimate !== false;
    h += '<div class="tk-grand"><span>' + (est ? 'Estimasi Total' : (state.type === 'ekspedisi' ? 'Total (belum ongkir)' : 'Total Bayar')) + '</span><span>' + rp(t.total) + '</span></div>';
    if (est) h += '<div class="tk-muted" style="display:block;font-size:12px;line-height:1.45;margin-top:6px">' + esc(C.ongkirNote) + '</div>';
    s.innerHTML = h;
  }

  /* ------------------------------------------------------- lokasi & peta */
  var map = null, marker = null, gm = null;
  function locationBlock() {
    var box = el('div', { class: 'tk-loc' });
    box.appendChild(el('div', { class: 'tk-loc-title' }, ico('pin', 18) + '<span>Titik Antar</span>'));
    var row = el('div', { class: 'tk-loc-row' });
    var q = el('input', { type: 'text', id: 'tk-q', class: 'tk-input', placeholder: 'Cari alamat, perumahan, kantor, atau patokan', autocomplete: 'off' });
    var go = el('button', { type: 'button', class: 'tk-btn tk-primary tk-sm', text: 'Cari' });
    row.appendChild(q); row.appendChild(go);
    box.appendChild(row);
    var list = el('div', { class: 'tk-results', id: 'tk-results' });
    box.appendChild(list);
    box.appendChild(el('button', { type: 'button', class: 'tk-btn tk-dark tk-block tk-sm', onclick: myLocation }, ico('pin', 16) + '<span>Pakai Lokasi HP Saya</span>'));
    box.appendChild(el('div', { class: 'tk-muted', text: 'Atau ketuk langsung di peta, lalu geser titiknya bila perlu.' }));
    box.appendChild(el('div', { class: 'tk-locinfo', id: 'tk-locinfo' }));
    box.appendChild(el('div', { class: 'tk-muted tk-locaddr', id: 'tk-locaddr', style: 'display:none' }));
    box.appendChild(el('div', { class: 'tk-note-box tk-sibling', id: 'tk-sibling', style: 'display:none;margin:8px 0' }));
    box.appendChild(el('div', { class: 'tk-map', id: 'tk-map' }));
    box.appendChild(el('button', { type: 'button', class: 'tk-btn tk-green tk-block', id: 'tk-next', text: 'Lanjut Isi Nama & Alamat ↓', onclick: function () { var n = $('tk-name'); if (n) { n.scrollIntoView({ behavior: 'smooth', block: 'center' }); setTimeout(function () { try { n.focus({ preventScroll: true }); } catch (e) { n.focus(); } }, 400); } } }));
    var timer = null;
    function doSearch() { clearTimeout(timer); searchPlaces(q.value, list); }
    go.addEventListener('click', doSearch);
    q.addEventListener('keydown', function (e) { if (e.key === 'Enter') { e.preventDefault(); doSearch(); } });
    q.addEventListener('input', function () { clearTimeout(timer); if (q.value.trim().length >= 3 && C.googleMapsKey) timer = setTimeout(doSearch, 450); });
    return box;
  }
  function locInfo(msg, bad) { var e = $('tk-locinfo'); if (e) { e.textContent = msg; e.className = 'tk-locinfo' + (bad ? ' bad' : ' good'); } }

  function loadScript(src) {
    return new Promise(function (res, rej) {
      if (qs('script[src="' + src + '"]')) { res(); return; }
      var s = el('script', { src: src }); s.onload = res; s.onerror = rej; d.head.appendChild(s);
    });
  }
  function ensureLeaflet() {
    if (w.L && w.L.map) return Promise.resolve();
    if (!qs('link[href*="leaflet"]')) d.head.appendChild(el('link', { rel: 'stylesheet', href: 'https://unpkg.com/leaflet@1.9.4/dist/leaflet.css' }));
    return loadScript('https://unpkg.com/leaflet@1.9.4/dist/leaflet.js');
  }
  function initMap() {
    var host = $('tk-map'); if (!host) return;
    ensureLeaflet().then(function () {
      if (!$('tk-map')) return;
      destroyMap();
      var center = C.outlet ? [C.outlet.lat, C.outlet.lng] : [-6.2, 106.85];
      map = L.map('tk-map', { scrollWheelZoom: false }).setView(center, 12);
      L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { maxZoom: 19, attribution: '&copy; OpenStreetMap' }).addTo(map);
      if (C.outlet) L.circleMarker(center, { radius: 7, color: '#59231E', fillColor: '#FAA819', fillOpacity: 1, weight: 2 }).addTo(map).bindTooltip(C.outletName);
      C.origins.forEach(function (o) { L.circleMarker([+o.lat, +o.lng], { radius: 7, color: '#59231E', fillColor: '#FAA819', fillOpacity: 1, weight: 2 }).addTo(map).bindTooltip(o.name || 'Toko'); });
      map.on('click', function (e) { setPoint(e.latlng.lat, e.latlng.lng); });
      if (state.loc) setPoint(state.loc.lat, state.loc.lng, 16, true);
      else {
        locInfo('Titik antar belum dipasang.', true);
        // Jika izin lokasi sudah pernah diberikan, pakai otomatis tanpa bertanya.
        if (navigator.permissions && navigator.permissions.query) navigator.permissions.query({ name: 'geolocation' }).then(function (p) { if (p.state === 'granted') myLocation(true); }).catch(function () { });
      }
    }).catch(function () { locInfo('Peta gagal dimuat. Tulis alamat lengkap dan patokan, nanti CS kami konfirmasi.', true); });
  }
  function destroyMap() { if (map) { try { map.remove(); } catch (e) { } } map = null; marker = null; }
  function distanceKm(a, b) {
    var R = 6371, toR = Math.PI / 180;
    var dLat = (b.lat - a.lat) * toR, dLng = (b.lng - a.lng) * toR;
    var x = Math.sin(dLat / 2) * Math.sin(dLat / 2) + Math.cos(a.lat * toR) * Math.cos(b.lat * toR) * Math.sin(dLng / 2) * Math.sin(dLng / 2);
    return 2 * R * Math.atan2(Math.sqrt(x), Math.sqrt(1 - x));
  }
  function ongkirFor(km) {
    if (km > C.maxKm) return -1;
    if (km <= C.flatKm) return C.flatRate;
    return C.flatRate + Math.ceil(km - C.flatKm) * C.perKm;
  }
  var revTimer = null, revSeq = 0;
  function showLocAddr() {
    var e = $('tk-locaddr');
    if (e) { e.textContent = state.locAddr ? 'Terbaca di peta: ' + state.locAddr : ''; e.style.display = state.locAddr ? 'block' : 'none'; }
  }
  function uniqJoin(parts) {
    var seen = {}, out = [];
    parts.forEach(function (p) { p = (p || '').trim(); if (p && !seen[p.toLowerCase()]) { seen[p.toLowerCase()] = 1; out.push(p); } });
    return out.join(', ');
  }
  function cityName(c) { return String(c || '').replace(/^(Kota Administrasi|Kota Adm\.?|Kota|Kabupaten|Kab\.?)\s+/i, '').replace(/\s+(City|Regency)$/i, '').trim(); }
  // Plus Code (Open Location Code) versi pendek, mis. "QX4R+443". Ditambah nama kota bisa dicari di Google Maps / GoSend / Grab.
  function plusCode(lat, lng) {
    var A = '23456789CFGHJMPQRVWX', la = Math.min(Math.max(lat, -90), 89.9999999) + 90, ln = ((lng + 180) % 360 + 360) % 360, code = '', r = 20;
    for (var i = 0; i < 5; i++) {
      var dl = Math.floor(la / r), dg = Math.floor(ln / r);
      la -= dl * r; ln -= dg * r;
      code += A.charAt(dl) + A.charAt(dg);
      if (i === 3) code += '+';
      r /= 20;
    }
    // digit ke-11 (grid 4x5, presisi ~3 m) seperti kode di Google Maps
    var row = Math.min(4, Math.floor(la / (r * 20 / 5))), col = Math.min(3, Math.floor(ln / (r * 20 / 4)));
    code += A.charAt(row * 4 + col);
    return code.slice(4);
  }
  function osmReverse(lat, lng) {
    return fetch('https://nominatim.openstreetmap.org/reverse?format=jsonv2&zoom=18&addressdetails=1&accept-language=id&lat=' + lat + '&lon=' + lng).then(function (r) { return r.json(); }).then(function (j) {
      var a = (j && j.address) || {};
      var jalan = [a.road || a.pedestrian || a.residential || '', a.house_number || ''].filter(Boolean).join(' ');
      state.locCity = cityName(a.city || a.town || a.municipality || a.county || '');
      return uniqJoin([a.amenity || a.building || a.shop || '', jalan, a.neighbourhood || a.hamlet || a.quarter || '', a.village || '', a.suburb || '', a.city_district || a.district || '', a.city || a.town || a.municipality || a.county || '']);
    });
  }
  function googleReverse(lat, lng) {
    return googleReady().then(function () { return w.google.maps.importLibrary('geocoding'); }).then(function (lib) {
      return new lib.Geocoder().geocode({ location: { lat: lat, lng: lng }, language: 'id', region: 'id' });
    }).then(function (r) {
      var res = (r && r.results) || [];
      var best = res.find(function (x) { return (x.types || []).some(function (t) { return t === 'street_address' || t === 'premise' || t === 'route'; }); }) || res[0];
      if (!best) return '';
      var ac = (best.address_components || []).find(function (c) { return (c.types || []).indexOf('administrative_area_level_2') >= 0; });
      if (ac) state.locCity = cityName(ac.long_name);
      return best.formatted_address.replace(/^[23456789CFGHJMPQRVWX]{4,8}\+[23456789CFGHJMPQRVWX]{2,3}\s*,?\s*/i, '').replace(/,?\s*(Jawa Barat|Daerah Khusus (Ibukota )?Jakarta|DKI Jakarta|Indonesia)\b/gi, '').replace(/,?\s*\d{5}\b/, '').replace(/,\s*,/g, ',').replace(/[,\s]+$/, '');
    });
  }
  // Baca alamat dari titik peta supaya CS/kurir punya nama jalan & kelurahan, bukan cuma koordinat.
  // Saat geser titik: OpenStreetMap (gratis). Google Geocoding (lebih detail) hanya 1x saat pesanan dikirim, supaya hemat kuota.
  function reverseAddr(lat, lng) {
    state.locAddr = ''; state.locCity = ''; state.geoDone = false; showLocAddr();
    clearTimeout(revTimer);
    var seq = ++revSeq;
    revTimer = setTimeout(function () {
      osmReverse(lat, lng).then(function (txt) { if (seq === revSeq) { state.locAddr = txt || ''; showLocAddr(); } }).catch(function () { });
    }, 600);
  }
  function nearestOrigin(loc) {
    var best = { name: C.outletName, km: distanceKm(C.outlet, loc) };
    C.origins.forEach(function (o) { var k = distanceKm({ lat: +o.lat, lng: +o.lng }, loc); if (k < best.km) best = { name: o.name || 'Toko', km: k }; });
    return best;
  }
  function siblingHint() {
    var box = $('tk-sibling'); if (!box) return;
    box.style.display = 'none'; box.innerHTML = '';
    if (!state.loc || !C.siblings.length || !C.outlet) return;
    var own = distanceKm(C.outlet, state.loc), best = null;
    C.siblings.forEach(function (s) { var k = distanceKm({ lat: +s.lat, lng: +s.lng }, state.loc); if (!best || k < best.km) best = { s: s, km: k }; });
    if (!best || !(best.km + 3 < own && best.km < own * 0.6)) return;
    box.innerHTML = 'Lokasi Abang-Mpok lebih dekat ke <b>' + esc(best.s.name) + '</b> (' + best.km.toFixed(1).replace('.', ',') + ' km, dari toko ini ' + own.toFixed(1).replace('.', ',') + ' km). Ongkir bisa lebih hemat kalau pesan dari sana. <a href="' + esc(best.s.url) + '" target="_blank" rel="noopener" style="font-weight:700;text-decoration:underline">Buka ' + esc(best.s.name) + ' →</a>';
    box.style.display = 'block';
  }
  function setPoint(lat, lng, zoom, silent) {
    state.loc = { lat: lat, lng: lng };
    reverseAddr(lat, lng);
    if (map) {
      if (!marker) {
        marker = L.marker([lat, lng], { draggable: true }).addTo(map);
        marker.on('dragend', function () { var p = marker.getLatLng(); setPoint(p.lat, p.lng); });
      } else marker.setLatLng([lat, lng]);
      if (zoom) map.setView([lat, lng], zoom);
    }
    var nx = $('tk-next');
    if (!C.outlet) { state.km = null; state.ongkir = null; locInfo('Lokasi toko belum diatur, ongkir akan diinfokan via WA.', false); if (nx) nx.style.display = 'block'; updateSummary(); return; }
    var org = nearestOrigin(state.loc), km = org.km, cost = ongkirFor(km);
    state.km = km; state.origin = org.name;
    var dari = C.origins.length ? ' dari ' + org.name : ' dari toko';
    var btn = $('tk-submit');
    if (cost < 0) {
      state.ongkir = null;
      locInfo('Jarak ' + km.toFixed(1).replace('.', ',') + ' km — di luar jangkauan Antar Express (maks ' + C.maxKm + ' km). Silakan pilih ' + ((C.types.ekspedisi && C.types.ekspedisi.label) || 'pengiriman ekspedisi') + '.', true);
      if (btn) btn.disabled = true; if (nx) nx.style.display = 'none';
    } else {
      state.ongkir = cost;
      locInfo('✔ Titik antar terpasang · dikirim' + dari + ' (' + km.toFixed(1).replace('.', ',') + ' km) · estimasi ongkir ' + rp(cost), false);
      if (btn) btn.disabled = false;
      if (nx) { var was = nx.style.display === 'block'; nx.style.display = 'block'; if (!was && !silent) setTimeout(function () { try { nx.scrollIntoView({ behavior: 'smooth', block: 'nearest' }); } catch (e) { } }, 250); }
    }
    siblingHint();
    clearErr('tk-q');
    updateSummary();
  }
  function myLocation(auto) {
    if (!navigator.geolocation) { locInfo('HP ini tidak mendukung lokasi otomatis. Cari alamat atau ketuk peta.', true); return; }
    if (auto !== true) locInfo('Mengambil lokasi HP…', false);
    navigator.geolocation.getCurrentPosition(function (p) { setPoint(p.coords.latitude, p.coords.longitude, 16); }, function () {
      if (auto === true) return;
      locInfo('Lokasi HP tidak bisa diakses. Cari alamat di atas atau ketuk titik di peta.', true);
      locationHelp();
    }, { enableHighAccuracy: true, timeout: 12000, maximumAge: 60000 });
  }
  function locationHelp() {
    var inApp = /FBAN|FBAV|Instagram|Line\/|TikTok|WhatsApp/i.test(navigator.userAgent);
    var wrap = el('div');
    wrap.appendChild(el('h3', { class: 'tk-dlg-title', text: 'Lokasi HP belum diizinkan' }));
    wrap.appendChild(el('p', { class: 'tk-msg' }, inApp ? 'Anda membuka website dari dalam aplikasi (Instagram/Facebook/TikTok). Buka lewat browser (Chrome/Safari) lalu izinkan akses lokasi, <b>atau cukup cari alamat / ketuk titik di peta</b>.' : 'Aktifkan lokasi HP dan izinkan akses lokasi untuk website ini, <b>atau cukup cari alamat / ketuk titik di peta</b>.'));
    var act = el('div', { class: 'tk-actions' });
    act.appendChild(el('button', { type: 'button', class: 'tk-btn tk-primary', text: 'Oke, Mengerti', onclick: closeOverlay }));
    wrap.appendChild(act);
    overlay(wrap);
  }

  // Pencarian lokasi: Google Places (jika ada key) dengan cadangan OpenStreetMap.
  function inArea(lat, lng) {
    var o = C.outlet || { lat: -6.2, lng: 106.85 };
    return distanceKm(o, { lat: lat, lng: lng }) <= Math.max(C.maxKm * 1.6, 60);
  }
  var searchSeq = 0;
  function searchPlaces(raw, list) {
    var seq = ++searchSeq;
    raw = (raw || '').trim(); list.innerHTML = '';
    if (!raw) { locInfo('Ketik alamat atau patokan dulu ya.', true); return; }
    var m = raw.match(/@(-?\d{1,2}\.\d+),(-?\d{2,3}\.\d+)/) || raw.match(/!3d(-?\d{1,2}\.\d+)!4d(-?\d{2,3}\.\d+)/) || raw.match(/(-?\d{1,2}\.\d{3,})\s*,\s*(-?\d{2,3}\.\d{3,})/);
    if (m) { setPoint(parseFloat(m[1]), parseFloat(m[2]), 17); return; }
    if (/^https?:\/\//i.test(raw)) { locInfo('Link pendek Google Maps belum bisa dibaca. Ketik nama tempat/jalan, atau ketuk titik di peta.', true); return; }
    locInfo('Mencari lokasi…', false);
    var p = C.googleMapsKey ? googleSearch(raw).catch(function () { return osmSearch(raw); }) : osmSearch(raw);
    p.then(function (res) {
      if (seq !== searchSeq) return; // hasil pencarian lama, abaikan
      list.innerHTML = '';
      if (!res.length) { locInfo('Lokasi tidak ketemu. Coba nama jalan, perumahan, atau kelurahan — atau ketuk langsung di peta.', true); return; }
      res.slice(0, 5).forEach(function (r, i) {
        var b = el('button', { type: 'button', class: 'tk-res' }, '<b>' + esc(r.name) + '</b>' + (r.addr ? '<small>' + esc(r.addr) + '</small>' : ''));
        b.addEventListener('click', function () {
          qsa('.tk-res', list).forEach(function (x) { x.classList.remove('on'); }); b.classList.add('on');
          if (r.lat != null) setPoint(r.lat, r.lng, 17);
          else if (r.resolve) r.resolve().then(function (ll) { if (ll) setPoint(ll.lat, ll.lng, 17); else locInfo('Detail lokasi gagal diambil, coba pilihan lain.', true); });
        });
        list.appendChild(b);
        if (i === 0 && r.lat != null && res.length === 1) b.click();
      });
      locInfo('Pilih lokasi yang sesuai dari daftar:', false);
    });
  }
  function osmSearch(raw) {
    var q = raw.replace(/\b(kecamatan|kec\.?|kelurahan|kel\.?|desa|kabupaten|kab\.?)\s*/gi, '').replace(/\s+/g, ' ').trim();
    var o = C.outlet || { lat: -6.2, lng: 106.85 };
    var vb = (o.lng - 0.8) + ',' + (o.lat + 0.6) + ',' + (o.lng + 0.8) + ',' + (o.lat - 0.6);
    var nom = fetch('https://nominatim.openstreetmap.org/search?format=json&limit=5&countrycodes=id&viewbox=' + vb + '&q=' + encodeURIComponent(q)).then(function (r) { return r.json(); }).then(function (a) {
      return (a || []).map(function (x) { var parts = x.display_name.split(','); return { lat: +x.lat, lng: +x.lon, name: parts[0], addr: parts.slice(1, 4).join(',').trim() }; });
    }).catch(function () { return []; });
    var pho = fetch('https://photon.komoot.io/api/?limit=6&lat=' + o.lat + '&lon=' + o.lng + '&q=' + encodeURIComponent(q)).then(function (r) { return r.json(); }).then(function (j) {
      return ((j && j.features) || []).map(function (f) { var p = f.properties || {}; return { lat: f.geometry.coordinates[1], lng: f.geometry.coordinates[0], name: p.name || p.street || '', addr: [p.street && p.name ? p.street : '', p.district || p.locality, p.city || p.county].filter(Boolean).join(', ') }; });
    }).catch(function () { return []; });
    return Promise.all([nom, pho]).then(function (rs) {
      var seen = {}, out = [];
      rs[0].concat(rs[1]).forEach(function (c) { if (!c.name || !inArea(c.lat, c.lng)) return; var k = c.lat.toFixed(3) + ',' + c.lng.toFixed(3); if (seen[k]) return; seen[k] = 1; out.push(c); });
      return out;
    });
  }
  var gToken = null;
  function googleReady() {
    if (gm) return gm;
    gm = new Promise(function (res, rej) {
      if (w.google && w.google.maps && w.google.maps.importLibrary) { res(); return; }
      var cb = '__tkGm' + Date.now();
      w[cb] = function () { res(); };
      loadScript('https://maps.googleapis.com/maps/api/js?key=' + encodeURIComponent(C.googleMapsKey) + '&loading=async&language=id&region=ID&callback=' + cb).catch(rej);
      setTimeout(function () { rej(new Error('timeout')); }, 10000);
    }).then(function () { return w.google.maps.importLibrary('places'); });
    gm.catch(function () { gm = null; });
    return gm;
  }
  function googleSearch(raw) {
    return googleReady().then(function (lib) {
      if (!gToken) gToken = new lib.AutocompleteSessionToken();
      var o = C.outlet || { lat: -6.2, lng: 106.85 };
      return lib.AutocompleteSuggestion.fetchAutocompleteSuggestions({
        input: raw, sessionToken: gToken, includedRegionCodes: ['id'], language: 'id', region: 'id',
        locationBias: { center: { lat: o.lat, lng: o.lng }, radius: 50000 }
      }).then(function (r) {
        return (r.suggestions || []).filter(function (s) { return s.placePrediction; }).map(function (s) {
          var pp = s.placePrediction;
          return {
            name: pp.mainText ? pp.mainText.text : pp.text.text, addr: pp.secondaryText ? pp.secondaryText.text : '',
            resolve: function () { var place = pp.toPlace(); return place.fetchFields({ fields: ['location'] }).then(function () { gToken = null; return place.location ? { lat: place.location.lat(), lng: place.location.lng() } : null; }); }
          };
        });
      });
    });
  }

  /* ------------------------------------------------------------ submit */
  function normPhone(s) { s = (s || '').replace(/[^0-9+]/g, ''); if (s.indexOf('+62') === 0) s = '0' + s.slice(3); else if (s.indexOf('62') === 0) s = '0' + s.slice(2); return s; }
  // Format Indonesia: INV-DDMMYY-JJMM-XXX (tanggal-bulan-tahun, jam-menit)
  function invoiceNo() { var n = new Date(); return 'INV-' + pad(n.getDate()) + pad(n.getMonth() + 1) + String(n.getFullYear()).slice(2) + '-' + pad(n.getHours()) + pad(n.getMinutes()) + '-' + Math.random().toString(36).slice(2, 5).toUpperCase(); }
  function fmtDate(v) {
    if (!v) return '';
    var p = v.split('-'); var dt = new Date(+p[0], +p[1] - 1, +p[2]);
    var hari = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'][dt.getDay()];
    var bln = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'][dt.getMonth()];
    return hari + ', ' + dt.getDate() + ' ' + bln + ' ' + dt.getFullYear();
  }
  function submit() {
    var t = C.types[state.type];
    var name = ($('tk-name') || {}).value || '', phone = normPhone(($('tk-phone') || {}).value), addr = ($('tk-addr') || {}).value || '';
    if (state.type === 'delivery' && !state.loc) { locInfo('Pasang titik antar dulu: cari alamat, pakai lokasi HP, atau ketuk peta.', true); var lb = qs('.tk-loc'); if (lb) lb.scrollIntoView({ behavior: 'smooth', block: 'start' }); return; }
    if (state.type === 'delivery' && state.ongkir == null && C.outlet) { locInfo('Titik antar di luar jangkauan. Pilih pengiriman lain.', true); return; }
    if (name.trim().length < 2) { showErr('tk-name', 'Isi nama lengkap ya.'); return; }
    if (!/^08[0-9]{8,12}$/.test(phone)) { showErr('tk-phone', 'Isi No. HP / WhatsApp yang aktif (contoh: 0812xxxxxxx).'); return; }
    if (state.type !== 'takeaway' && addr.trim().length < C.minAddr) { showErr('tk-addr', 'Alamatnya kurang lengkap. Tulis nama jalan/perumahan, nomor rumah, dan RT/RW (cth: Jl. Melati No. 12, RT 03/05).'); return; }
    var gift = (C.gift && state.type !== 'takeaway' && ($('tk-gift') || {}).checked) ? { name: (($('tk-gift-name') || {}).value || '').trim(), phone: normPhone(($('tk-gift-phone') || {}).value), msg: (($('tk-gift-msg') || {}).value || '').trim() } : null;
    if (gift && gift.name.length < 2) { showErr('tk-gift-name', 'Isi nama penerima hadiah ya.'); return; }
    if (state.type === 'takeaway' && C.origins.length && state.pickup == null) { showErr('tk-pickup', 'Pilih toko tempat mengambil pesanan.'); return; }
    if (state.payment && payKeys().indexOf(state.payment) < 0) state.payment = null;
    if (payKeys().length && !state.payment) { showErr('tk-pay', 'Pilih metode pembayaran dulu.'); return; }
    if (state.type === 'delivery' && state.loc && C.googleMapsKey && !state.geoDone) {
      var sb = $('tk-submit'); if (sb) { sb.disabled = true; sb.textContent = 'Menyiapkan pesanan…'; }
      var ll = state.loc;
      Promise.race([googleReverse(ll.lat, ll.lng).catch(function () { return ''; }), new Promise(function (r) { setTimeout(function () { r(''); }, 3000); })]).then(function (g) {
        if (g && state.loc === ll) state.locAddr = g;
        state.geoDone = true;
        if (sb) { sb.disabled = false; sb.textContent = C.submitLabel; }
        submit();
      });
      return;
    }
    var date = ($('tk-date') || {}).value || '', time = ($('tk-time') || {}).value || '';
    if (date && time) {
      var hh = C.hours, now = new Date(), when = new Date(date + 'T' + time + ':00');
      if (when.getTime() < now.getTime() - 5 * 60000) { showErr('tk-time', 'Waktu sudah lewat. Pilih jam yang akan datang ya.'); return; }
      if (hh && hh.open && hh.close && (time < hh.open || time > hh.close)) { showErr('tk-time', 'Pilih jam antara ' + hh.open.replace(':', '.') + '–' + hh.close.replace(':', '.') + ' WIB (jam operasional toko).'); return; }
    }
    var patokan = state.type === 'delivery' ? (($('tk-patokan') || {}).value || '').trim() : '';
    store('tk-name', name.trim()); store('tk-phone', phone); if (addr) store('tk-addr-' + state.type, addr);
    if (state.type === 'delivery') store('tk-patokan', patokan || null);

    var tt = totals(), inv = invoiceNo(), pay = state.payment ? (C.payments[state.payment].title || state.payment) : '-';
    var L = [];
    L.push('*PESANAN BARU — ' + C.storeName + '*');
    L.push('No. Order: ' + inv);
    L.push('Jenis: ' + ((C.iconStyle === 'emoji' && t.icon) ? t.icon + ' ' : '') + t.label);
    if (state.type === 'takeaway' && C.origins.length && state.pickup != null) { var pk = pickupList()[state.pickup]; L.push('Ambil di: *' + pk.name + '*' + (pk.address ? ' (' + pk.address + ')' : '')); }
    L.push('');
    cart.forEach(function (it, i) {
      L.push((i + 1) + '. *' + cleanTitle(it.title) + '*' + (it.options ? ' (' + it.options + ')' : ''));
      L.push('    ' + it.qty + ' x ' + rp(it.unit) + ' = ' + rp(it.qty * it.unit));
      if (it.note) L.push('    Catatan: ' + it.note);
    });
    L.push('');
    L.push('Total Belanja: ' + rp(tt.sub));
    if (tt.disc) L.push('Diskon: -' + rp(tt.disc));
    if (state.type === 'delivery') {
      L.push((C.ongkirEstimate !== false ? 'Estimasi Ongkir (' : 'Ongkir (') + String(state.km != null ? state.km.toFixed(1) : '?').replace('.', ',') + ' km): ' + (tt.ong != null ? rp(tt.ong) : 'dikonfirmasi CS'));
      if (tt.ongDisc) L.push('Potongan Ongkir: -' + rp(tt.ongDisc));
      if (C.origins.length && state.origin) L.push('Dikirim dari: *' + state.origin + '*');
    }
    if (state.type === 'ekspedisi') L.push('Ongkir: dikonfirmasi CS');
    if (state.type === 'delivery' && C.ongkirEstimate !== false) {
      L.push('*Estimasi Total: ' + rp(tt.total) + '*');
      L.push('_' + C.ongkirNote + '_');
    } else if (state.type === 'ekspedisi') L.push('*Total Belanja (belum termasuk ongkir): ' + rp(tt.total) + '*');
    else L.push('*Total Bayar: ' + rp(tt.total) + '*');
    L.push('Pembayaran: ' + pay);
    if (state.payment && C.payments[state.payment] && C.payments[state.payment].onSite) L.push('Status: *BAYAR DI TOKO* saat pengambilan (menunggu konfirmasi CS)');
    else if (C.payAfterConfirm) L.push('Status: *BELUM DIBAYAR* (menunggu konfirmasi CS)');
    L.push('');
    L.push('Nama: ' + name.trim());
    L.push('No. WA: ' + phone);
    if (gift) {
      L.push('');
      L.push('*KIRIM SEBAGAI HADIAH*');
      L.push('Penerima: ' + gift.name + (gift.phone ? ' (' + gift.phone + ')' : ''));
      if (gift.msg) L.push('Pesan kartu ucapan: "' + gift.msg + '"');
    }
    if (addr) L.push((gift ? 'Alamat Penerima: ' : 'Alamat: ') + addr.trim());
    if (patokan) L.push('Patokan: ' + patokan);
    if (date) L.push((state.type === 'takeaway' ? 'Diambil: ' : 'Dikirim: ') + fmtDate(date) + (time ? ' pukul ' + time : ''));
    if (state.ref && C.refInMessage !== false) L.push('Referral: ' + state.ref);
    var coord = state.type === 'delivery' && state.loc ? state.loc.lat.toFixed(6) + ',' + state.loc.lng.toFixed(6) : '';
    var mapLink = coord ? 'https://www.google.com/maps?q=' + coord : '';
    if (coord) {
      L.push('');
      L.push('*Titik Antar*');
      if (state.locAddr) L.push('Perkiraan alamat titik: ' + state.locAddr);
      var pc = plusCode(state.loc.lat, state.loc.lng) + (state.locCity ? ' ' + state.locCity : '');
      L.push('Kode lokasi (salin ke GoSend/Grab): ' + pc);
      L.push('Koordinat: ' + coord);
      L.push('Maps: ' + mapLink);
    }
    var msg = L.join('\n');

    var detail = cart.map(function (it) { return cleanTitle(it.title) + (it.options ? ' (' + it.options + ')' : '') + ' x' + it.qty + ' = ' + rp(it.qty * it.unit) + (it.note ? ' [' + it.note + ']' : ''); }).join('\n');
    if (!C.testMode) sendForm({ invoice: inv, jenis: t.label + (gift ? ' (Hadiah)' : ''), nama: name.trim(), wa: phone, alamat: (state.type === 'takeaway' && state.pickup != null && pickupList()[state.pickup] ? 'Ambil di toko: ' + pickupList()[state.pickup].name : addr.trim()) + (patokan ? ' (Patokan: ' + patokan + ')' : '') + (state.locAddr ? ' [Peta: ' + state.locAddr + ']' : ''), pembayaran: pay, detail: detail, subtotal: tt.sub, diskon: tt.disc, ongkir: tt.ong != null ? tt.ong - tt.ongDisc : '', total: tt.total, lokasi: mapLink, tanggal: date, jam: time, referral: state.ref || '' });

    var sold = cart.slice();
    cart = []; saveCart();
    var url = 'https://wa.me/' + C.wa + '?text=' + encodeURIComponent(msg);
    var a = area();
    if (a) {
      a.innerHTML = '';
      a.appendChild(el('div', { class: 'tk-empty' }, '<div class="tk-empty-ic">' + ico('check', 44) + '</div><p><b>Pesanan siap dikirim!</b><br>WhatsApp akan terbuka. Tekan <b>Kirim</b> di WhatsApp supaya pesanan masuk ke CS kami.</p>' + (C.payAfterConfirm ? '<div class="tk-steps" style="text-align:left;margin:10px auto 0;max-width:340px;font-size:13px;line-height:1.7"><div><b>1.</b> Tekan Kirim di WhatsApp</div><div><b>2.</b> CS cek stok &amp; kirim total final</div><div><b>3.</b> Bayar sesuai total dari CS, kirim bukti bayar</div><div><b>4.</b> Pesanan diproses &amp; dikirim</div></div>' : '')));
      a.appendChild(el('a', { class: 'tk-btn tk-green tk-block', href: url, target: '_blank', rel: 'noopener', text: 'Buka WhatsApp' }));
      a.appendChild(el('button', { type: 'button', class: 'tk-btn tk-ghost tk-block', text: 'Tutup', onclick: hideCart }));
    }
    // Pelacakan (Google Ads dll) hanya untuk pesanan asli, bukan mode tes.
    if (!C.testMode && w.TOKO_CONFIG && typeof w.TOKO_CONFIG.onOrder === 'function') { try { w.TOKO_CONFIG.onOrder({ invoice: inv, total: tt.total, items: sold }); } catch (e) { } }
    if (C.testMode) {
      if (w.console) console.log('[TokoCheckout TEST] Pesan WA ke ' + C.wa + ':\n' + msg);
      if (a) a.insertBefore(el('pre', { class: 'tk-preview', id: 'tk-preview', text: 'MODE TES \u2014 WhatsApp tidak dibuka.\nTujuan: ' + C.wa + '\n\n' + msg }), a.firstChild);
      return;
    }
    // Beri waktu sinyal konversi terkirim sebelum pindah ke WhatsApp.
    setTimeout(function () { w.location.href = url; }, 1000);
  }

  function sendForm(o) {
    var g = C.googleForm; if (!g || !g.formUrl || !g.fields) return;
    var body = new URLSearchParams();
    Object.keys(g.fields).forEach(function (k) { if (o[k] !== undefined && o[k] !== '') body.append(g.fields[k], String(o[k])); });
    try { fetch(g.formUrl, { method: 'POST', mode: 'no-cors', body: body, keepalive: true }); } catch (e) { }
  }

  function closedNow() {
    var h = C.hours; if (!h || !h.open || !h.close) return false;
    var n = new Date(), cur = pad(n.getHours()) + ':' + pad(n.getMinutes());
    var days = ['minggu', 'senin', 'selasa', 'rabu', 'kamis', 'jumat', 'sabtu'];
    if (h.closedDays && h.closedDays.indexOf(days[n.getDay()]) >= 0) return true;
    return cur < h.open || cur > h.close;
  }

  /* --------------------------------------------------- produk terkait */
  function related() {
    var list = $('related-posts-list');
    if (!list || !C.related || list.getAttribute('data-tk')) return;
    if (qsa('.post', list).length) return;
    list.setAttribute('data-tk', '1');
    var crumb = qs('.breadcrumb a[href*="/search/label/"]');
    var label = crumb ? decodeURIComponent(crumb.getAttribute('href').split('/search/label/')[1].split('?')[0]) : '';
    var here = location.href.split('?')[0].split('#')[0];
    var url = '/feeds/posts/default' + (label ? '/-/' + encodeURIComponent(label) : '') + '?alt=json&max-results=' + (C.related + 4);
    fetch(url).then(function (r) { return r.json(); }).then(function (j) {
      var items = ((j.feed && j.feed.entry) || []).map(function (e) {
        var link = (e.link || []).filter(function (l) { return l.rel === 'alternate'; })[0];
        var html = (e.content && e.content.$t) || '';
        var img = (html.match(/<img[^>]+src="([^"]+)"/i) || [])[1] || (e.media$thumbnail && e.media$thumbnail.url) || '';
        var tmp = d.createElement('div'); tmp.innerHTML = html; var info = parseText(tmp.textContent);
        return { url: link ? link.href : '', title: e.title.$t, img: img, price: info.price, coret: info.coret };
      }).filter(function (x) { return x.url && x.url.split('?')[0] !== here && x.price; }).slice(0, C.related);
      if (!items.length) { var box = $('related-posts'); if (box) box.style.display = 'none'; return; }
      items.forEach(function (x) {
        var c = el('div', { class: 'post' });
        var pct = x.coret && x.coret > x.price ? Math.round((1 - x.price / x.coret) * 100) : 0;
        c.innerHTML = '<div class="post-image-wrapper" style="position:relative"><a href="' + esc(x.url) + '"><img class="post-image" loading="lazy" alt="' + esc(cleanTitle(x.title)) + '" src="' + esc(x.img) + '"></a>' + (pct > 0 ? '<span class="discount-badge">-' + pct + '%</span>' : '') + '</div>' +
          '<h3 class="post-title"><a href="' + esc(x.url) + '">' + esc(cleanTitle(x.title)) + '</a></h3>' +
          '<div class="price-tag">' + (x.coret ? '<span class="price-coret-format tk-static">' + rp(x.coret) + '</span>' : '') + '<span class="price-format tk-static">' + rp(x.price) + '</span></div>' +
          '<a class="cart-button detail-button" href="' + esc(x.url) + '">Selengkapnya</a>';
        list.appendChild(c);
      });
    }).catch(function () { });
  }

  /* --------------------------------------------------- tombol WA & share */
  function floatingWA() {
    var f = C.floatingWA; if (!f || f.enabled === false || !(f.waNumber || C.wa) || $('tk-wa-float')) return;
    var href = 'https://wa.me/' + String(f.waNumber || C.wa).replace(/[^0-9]/g, '') + (f.message ? '?text=' + encodeURIComponent(f.message) : '');
    var a = el('a', { id: 'tk-wa-float', href: href, target: '_blank', rel: 'noopener', 'aria-label': 'Chat WhatsApp' }, '<svg viewBox="0 0 32 32" width="28" height="28" fill="#fff" aria-hidden="true"><path d="M16 3C8.8 3 3 8.7 3 15.8c0 2.5.7 4.9 2 7L3 29l6.4-2c2 1.1 4.3 1.7 6.6 1.7 7.2 0 13-5.7 13-12.8S23.2 3 16 3zm0 23.4c-2.1 0-4.1-.6-5.9-1.7l-.4-.3-3.8 1.2 1.2-3.7-.3-.4c-1.2-1.8-1.8-3.8-1.8-5.8C5 9.8 9.9 5 16 5s11 4.8 11 10.8-4.9 10.6-11 10.6zm6-7.9c-.3-.2-2-1-2.3-1.1-.3-.1-.5-.2-.8.2-.2.3-.9 1.1-1.1 1.3-.2.2-.4.2-.7.1-.3-.2-1.4-.5-2.7-1.7-1-.9-1.7-2-1.9-2.3-.2-.3 0-.5.1-.7l.5-.6c.2-.2.2-.3.3-.6.1-.2 0-.4 0-.6l-1-2.5c-.3-.7-.6-.6-.8-.6h-.7c-.2 0-.6.1-.9.4-.3.3-1.2 1.2-1.2 2.9s1.2 3.4 1.4 3.6c.2.2 2.4 3.7 5.9 5.2.8.4 1.5.6 2 .7.8.3 1.6.2 2.2.1.7-.1 2-.8 2.3-1.6.3-.8.3-1.5.2-1.6-.1-.2-.3-.3-.6-.4z"/></svg>');
    d.body.appendChild(a);
  }
  function shareProduct(title, url) {
    url = url || location.href; title = title || d.title;
    if (navigator.share) navigator.share({ title: title, text: 'Cek produk ini: ' + cleanTitle(title), url: url }).catch(function () { });
    else if (navigator.clipboard) navigator.clipboard.writeText(url).then(function () { feedbackText('Link produk disalin'); });
    else w.prompt('Salin link produk ini:', url);
  }
  function feedbackText(s) { var t = $('tk-toast'); if (!t) { t = el('div', { id: 'tk-toast' }); d.body.appendChild(t); } t.textContent = s; t.classList.add('show'); setTimeout(function () { t.classList.remove('show'); }, 2000); }
  function setSliderMargin() {
    var nav = qs('.category-horizontal-nav'), sl = $('promo-slider');
    if (sl) sl.classList.toggle('with-category-menu', !!(nav && getComputedStyle(nav).display !== 'none'));
  }
  // Sumber kunjungan (?ref=...): yang terakhir menang, berlaku refDays hari (default 30).
  function referral() {
    var days = C.refDays || 30, now = Date.now();
    try {
      var r = new URLSearchParams(location.search).get('ref');
      if (r) { r = String(r).toLowerCase().replace(/[^a-z0-9_-]/g, '').slice(0, 40); if (r) store('tk-ref', JSON.stringify({ r: r, t: now })); }
    } catch (e) { }
    var v = store('tk-ref'), o = null;
    try { o = v ? JSON.parse(v) : null; } catch (e) { o = null; }
    if (!o || !o.r || !o.t || now - o.t > days * 864e5) { if (v) store('tk-ref', null); state.ref = ''; }
    else state.ref = o.r;
  }

  /* --------------------------------------------------------------- css */
  function css() {
    if ($('tk-css')) return;
    var c = (w.TOKO_CONFIG && w.TOKO_CONFIG.colors) || {};
    var P = c.primary || '#CC0000', A = c.accent || '#FAA819', D = c.dark || '#59231E', B = c.soft || '#FFF1D8', G = c.green || '#308D44';
    var s = el('style', { id: 'tk-css' });
    s.textContent = [
      '.cart-modal.tk-open{display:block!important;opacity:1!important}',
      'body.tk-noscroll{overflow:hidden}',
      '#cart-items{color:' + D + '}',
      '.tk-btn{display:inline-flex;align-items:center;justify-content:center;gap:6px;border:0;border-radius:10px;padding:11px 14px;font:inherit;font-weight:700;font-size:14px;cursor:pointer;text-decoration:none;line-height:1.2}',
      '.tk-btn:disabled{opacity:.45;cursor:not-allowed}',
      '.tk-primary{background:' + P + ';color:#fff}', '.tk-ghost{background:#fff;color:' + D + ';border:1px solid #e2cdb0}',
      '.tk-dark{background:' + D + ';color:#fff}', '.tk-green{background:' + G + ';color:#fff;box-shadow:0 3px 10px rgba(48,141,68,.3)}',
      '.tk-block{display:flex;width:100%;margin-top:8px}', '.tk-sm{padding:9px 12px;font-size:13px}',
      '.tk-actions{display:flex;gap:8px;margin-top:14px}', '.tk-actions .tk-btn{flex:1}',
      '.tk-item{background:#fff;border:1px solid #f0dfc4;border-radius:12px;padding:10px;margin-bottom:10px}',
      '.tk-item-head{display:flex;justify-content:space-between;gap:8px}', '.tk-item-name{font-weight:700;font-size:14px}', '.tk-item-name small{display:block;font-weight:500;color:#8a6a63;font-size:12px}',
      '.tk-x{background:none;border:0;font-size:22px;line-height:1;color:#b08a80;cursor:pointer}',
      '.tk-item-line{display:flex;justify-content:space-between;align-items:center;margin:8px 0 4px}', '.tk-item-sub{font-weight:700;color:' + P + '}',
      '.tk-qty{display:inline-flex;align-items:center;border:1px solid #e2cdb0;border-radius:10px;overflow:hidden;background:#fff}',
      '.tk-qty button{width:34px;height:34px;border:0;background:' + B + ';font-size:18px;font-weight:700;color:' + D + ';cursor:pointer}',
      '.tk-qty input{width:46px;height:34px;border:0;text-align:center;font:inherit;font-weight:700;-moz-appearance:textfield}', '.tk-qty input::-webkit-inner-spin-button{display:none}',
      '.tk-input{width:100%;box-sizing:border-box;border:1px solid #e2cdb0;border-radius:10px;padding:10px 12px;font:inherit;font-size:15px;background:#fff;color:' + D + '}',
      '.tk-input:focus{outline:0;border-color:' + A + ';box-shadow:0 0 0 3px rgba(250,168,25,.25)}', '.tk-input.tk-bad{border-color:' + P + '}',
      '.tk-note{margin-top:6px;font-size:13px;padding:8px 10px}',
      '.tk-gift{border:1px dashed #E2C98F;border-radius:12px;padding:10px 12px;background:#FFFBF2}', '.tk-gift-t{display:flex;align-items:center;gap:8px;font-weight:600;cursor:pointer}', '.tk-gift-t input{width:18px;height:18px;margin:0}', '.tk-gift-box{margin-top:8px}', '.tk-gift-box .tk-muted{margin-bottom:8px}',
      '.tk-sum{display:flex;justify-content:space-between;align-items:center;padding:10px 2px;font-size:15px}', '.tk-sum strong{color:' + P + ';font-size:17px}',
      '.tk-muted{font-size:12px;color:#8a6a63;margin-top:4px}', '.tk-err{display:none;color:' + P + ';font-size:12.5px;font-weight:600;margin-top:4px}',
      '.tk-step{margin:4px 0 12px;font-size:16px}', '.tk-note-box{background:' + B + ';border-left:3px solid ' + A + ';padding:8px 10px;border-radius:8px;font-size:13px;margin-bottom:10px}',
      '.tk-type{display:flex;gap:12px;align-items:center;width:100%;text-align:left;background:#fff;border:1px solid #f0dfc4;border-radius:12px;padding:12px;margin-bottom:8px;cursor:pointer;font:inherit;color:' + D + '}',
      '.tk-type:hover{border-color:' + A + '}', '.tk-type-ic{font-size:26px;color:' + A + ';display:flex;align-items:center;justify-content:center;width:44px;height:44px;border:1px solid #ecdcc0;border-radius:50%;flex:0 0 44px}', '.tk-step-ic{display:inline-flex;vertical-align:-6px;margin-right:8px;color:' + A + '}', '.tk-step-ic .tk-ico{width:22px;height:22px}', '.tk-empty-ic{color:' + A + '}', '.tk-btn .tk-ico{vertical-align:-3px;margin-right:6px}', '.tk-loc-title{display:flex;align-items:center}', '.tk-ico{display:inline-block;flex:0 0 auto}', '.tk-type b{display:block;font-size:15px}', '.tk-type small{color:#8a6a63;font-size:12.5px}',
      '.tk-field{margin-bottom:12px}', '.tk-label{display:block;font-weight:700;font-size:13px;margin-bottom:5px}',
      '.tk-row2{display:flex;gap:8px}', '.tk-row2 .tk-field{flex:1}',
      '.tk-pays{display:flex;gap:8px;flex-wrap:wrap}', '.tk-pay{flex:1;min-width:110px;background:#fff;border:1px solid #e2cdb0;border-radius:10px;padding:10px;font:inherit;font-weight:700;cursor:pointer;color:' + D + '}',
      '.tk-pay.on{border-color:' + G + ';background:#eef8f0;box-shadow:0 0 0 2px rgba(48,141,68,.2)}',
      '.tk-payinfo{font-size:13px;margin-top:8px;line-height:1.5}', '.tk-qris{display:block;max-width:240px;width:100%;margin:8px auto;border-radius:8px}',
      '.tk-summary{background:#fff;border:1px solid #f0dfc4;border-radius:12px;padding:10px 12px;font-size:14px}', '.tk-summary>div{display:flex;justify-content:space-between;gap:8px;padding:3px 0}',
      '.tk-summary .tk-good{color:' + G + '}', '.tk-summary .tk-hint{display:block;font-size:12px;color:' + P + '}', '.tk-summary .tk-grand{border-top:1px dashed #e2cdb0;margin-top:4px;padding-top:7px;font-weight:800;font-size:16px}',
      '.tk-loc{background:' + B + ';border:1px solid ' + A + ';border-radius:12px;padding:10px;margin-bottom:12px}', '.tk-loc-title{font-weight:800;margin-bottom:8px}',
      '.tk-loc-row{display:flex;gap:6px}', '.tk-loc-row .tk-input{flex:1;min-width:0}',
      '.tk-results{margin-top:6px}', '.tk-res{display:block;width:100%;text-align:left;background:#fff;border:1px solid #e2cdb0;border-radius:9px;padding:8px 10px;margin-bottom:5px;font:inherit;font-size:13px;color:' + D + ';cursor:pointer}',
      '.tk-res small{display:block;color:#8a6a63;font-size:11.5px}', '.tk-res.on{border-color:' + G + ';background:#eef8f0}',
      '.tk-locinfo{font-size:13px;font-weight:700;margin:8px 0 6px}', '.tk-locinfo.good{color:' + G + '}', '.tk-locinfo.bad{color:' + P + '}',
      '.tk-map{height:230px;border-radius:10px;overflow:hidden;border:1px solid #e2cdb0;z-index:0}', '#tk-next{display:none}',
      '.tk-empty{text-align:center;padding:18px 6px}', '.tk-empty-ic{font-size:40px}',
      '.tk-overlay{position:fixed;inset:0;background:rgba(40,20,15,.55);z-index:100000;display:flex;align-items:center;justify-content:center;padding:16px}',
      '.tk-dialog{background:#fffaf2;border-radius:16px;max-width:420px;width:100%;max-height:88vh;overflow:auto;padding:16px;color:' + D + ';box-shadow:0 10px 40px rgba(0,0,0,.25)}',
      '.tk-dlg-title{margin:0 0 10px;font-size:17px}', '.tk-msg{font-size:14px;line-height:1.5}',
      '.tk-group{margin-bottom:10px}', '.tk-group-label{font-weight:800;font-size:13px;margin-bottom:6px}',
      '.tk-opt{display:flex;gap:8px;align-items:center;background:#fff;border:1px solid #e2cdb0;border-radius:9px;padding:9px 10px;margin-bottom:5px;font-size:14px;cursor:pointer}',
      '.tk-opt.tk-dis{opacity:.5;cursor:not-allowed}', '.tk-qtyrow{display:flex;justify-content:space-between;align-items:center;margin-top:8px}', '.tk-total{font-weight:800;color:' + P + ';margin-top:10px;text-align:right}',
      '#tk-toast{position:fixed;left:50%;bottom:90px;transform:translateX(-50%) translateY(20px);background:' + D + ';color:#fff;padding:10px 16px;border-radius:24px;font-size:14px;font-weight:600;opacity:0;pointer-events:none;transition:.25s;z-index:100001;max-width:86vw;text-align:center}',
      '#tk-toast.show{opacity:1;transform:translateX(-50%) translateY(0)}',
      '#tk-toast.tk-toast-act.show{pointer-events:auto}#tk-toast .tk-toast-btn{display:block;margin:8px auto 0;background:#fff;color:' + D + ';border:0;border-radius:18px;padding:7px 16px;font-weight:700;font-size:13px;cursor:pointer}',
      '.tk-bounce{animation:tkb .6s}', '@keyframes tkb{0%,100%{transform:scale(1)}40%{transform:scale(1.25)}}',
      '.tk-habis{background:#bbb!important;color:#fff!important}',
      '#tk-testbadge{position:fixed;top:0;left:50%;transform:translateX(-50%);background:#111;color:#fff;font-size:11px;font-weight:700;padding:3px 10px;border-radius:0 0 8px 8px;z-index:100002;opacity:.85}',
      '.tk-preview{white-space:pre-wrap;font-size:12px;background:#fff;border:1px dashed ' + P + ';border-radius:10px;padding:10px;max-height:260px;overflow:auto}',
      '#tk-wa-float{position:fixed;left:16px;bottom:16px;width:54px;height:54px;border-radius:50%;background:#25D366;display:flex;align-items:center;justify-content:center;box-shadow:0 4px 14px rgba(0,0,0,.25);z-index:9990}',
      '.post-body ul.variations,.post-body ul.variations2,.post-body ul.addon,.post-body p:has(+ul.variations),.post-body p:has(+ul.variations2),.post-body p:has(+ul.addon){display:none!important}',
      '@media (max-width:480px){.tk-row2{flex-direction:column;gap:0}}'
    ].join('\n');
    d.head.appendChild(s);
  }

  /* -------------------------------------------------------------- init */
  function init() {
    loadConfig();
    css();
    loadCart(); updateCount();
    referral();
    renderPrices();
    related();
    floatingWA();
    setSliderMargin();
    if (C.testMode && !$('tk-testbadge')) d.body.appendChild(el('div', { id: 'tk-testbadge', text: 'MODE TES \u2014 pesanan tidak dikirim' }));
    w.addEventListener('resize', setSliderMargin);
    w.addEventListener('storage', function (e) { if (e.key === CART_KEY) { loadCart(); updateCount(); } });
    var m = modal();
    if (m) m.addEventListener('click', function (e) { if (e.target === m) hideCart(); });
    d.addEventListener('keydown', function (e) { if (e.key === 'Escape') { if ($('tk-overlay')) closeOverlay(); else if (m && m.classList.contains('tk-open')) hideCart(); } });
    // Kartu yang dimuat belakangan (mis. halaman Semua Produk) ikut diproses.
    var pend = false;
    try { new MutationObserver(function () { if (pend) return; pend = true; (w.requestAnimationFrame || setTimeout)(function () { pend = false; renderPrices(); }); }).observe(d.body, { childList: true, subtree: true }); } catch (e) { }
  }

  // API publik (nama fungsi lama dipertahankan agar tombol di tema tetap jalan).
  w.addToCartWithVariation = addToCart;
  w.addToCart = function (title, price) { addItem({ id: 'x' + Date.now(), title: title, price: toNum(price) || 0, min: 1 }, [], 1); };
  w.showCart = showCart;
  w.hideCart = hideCart;
  w.shareProduct = shareProduct;
  w.setSliderMargin = setSliderMargin;
  w.updateCartCount = updateCount;
  w.TokoCheckout = { version: VERSION, config: function () { return C; }, cart: function () { return cart.slice(); }, clear: function () { cart = []; saveCart(); }, reload: function () { loadConfig(); renderPrices(); }, setLocation: function (lat, lng) { setPoint(+lat, +lng, 16); } };

  if (d.readyState === 'loading') d.addEventListener('DOMContentLoaded', init); else init();
})(window, document);
