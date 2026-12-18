(function () {
  var p = location.pathname;
  if (!(p === '/' || p === '/index.html') || /[?&](q|updated-max)=/.test(location.search)) return;
  if (document.getElementById('mnl-css')) return;
  var WA = 'https://wa.me/6281808801001?text=' + encodeURIComponent('Halo Mpok Nini, saya mau tanya oleh-oleh khas Betawi.');
  var IMG = 'https://down-id.img.susercontent.com/file/';
  var P = {
    andalan: { n: 'Paket Andalan Premium', u: '/2026/12/mpok-nini-paket-andalan-premium.html', d: 'isi 7 jajanan', h: 160000 },
    jawara: { n: 'Paket Jawara Premium', u: '/2026/12/mpok-nini-paket-jawara-premium.html', d: 'isi 9 macam', h: 220000 },
    blacu: { n: 'Paket Blacu Jagoan', u: '/2026/12/mpok-nini-paket-blacu-jagoan.html', d: 'tas blacu', h: 175000 },
    goni: { n: 'Paket Tas Goni Sultan', u: '/2026/12/mpok-nini-paket-tas-goni-sultan.html', d: 'tas goni, isi 9', h: 270000 },
    kenalan: { n: 'Paket Kenalan Premium', u: '/2026/12/mpok-nini-paket-kenalan-premium.html', d: 'isi 4 favorit', h: 105000 },
    dodol: { n: 'Dodol Betawi Gula Aren', u: '/2026/12/mpok-nini-dodol-betawi-gula-aren-200g.html', d: '200 gr', h: 25000 }
  };
  function rp(n) { return 'Rp' + Math.round(n).toLocaleString('id-ID'); }
  function el(h) { var t = document.createElement('div'); t.innerHTML = h.trim(); return t.firstChild; }
  var ICO = {
    home: '<svg viewBox="0 0 24 24"><path d="M3 11l9-7 9 7"/><path d="M5 10v10h14V10"/><path d="M10 20v-6h4v6"/></svg>',
    brief: '<svg viewBox="0 0 24 24"><rect x="3" y="7" width="18" height="13" rx="2"/><path d="M8 7V5a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/><path d="M3 13h18"/></svg>',
    gift: '<svg viewBox="0 0 24 24"><rect x="3" y="9" width="18" height="12" rx="1"/><path d="M12 9v12M3 13h18"/><path d="M12 9c-2-4-6-4-6-1.5S10 9 12 9zm0 0c2-4 6-4 6-1.5S14 9 12 9z"/></svg>',
    cart: '<svg viewBox="0 0 24 24"><circle cx="9" cy="20" r="1.5"/><circle cx="18" cy="20" r="1.5"/><path d="M2 3h3l2.5 12h12L22 7H6.2"/></svg>',
    pin: '<svg viewBox="0 0 24 24"><path d="M12 21s-7-6.2-7-11.5A7 7 0 0 1 19 9.5C19 14.8 12 21 12 21z"/><circle cx="12" cy="9.5" r="2.5"/></svg>',
    chat: '<svg viewBox="0 0 24 24"><path d="M21 12a8 8 0 0 1-11.6 7.1L4 20.5l1.4-5A8 8 0 1 1 21 12z"/><path d="M8.5 12h.01M12 12h.01M15.5 12h.01"/></svg>'
  };

  var css = [
    '.mnl{font-family:Poppins,system-ui,sans-serif;color:#3B1D17}',
    '.mnl *{box-sizing:border-box}',
    '.mnl-wrap{max-width:1100px;margin:0 auto;padding:0 16px}',
    '.mnl-eyebrow{font-size:11px;letter-spacing:.18em;text-transform:uppercase;color:#B8740A;font-weight:600}',
    '.mnl-h{font-family:Philosopher,Georgia,serif;color:#8E0B0B;font-weight:700;line-height:1.2;margin:6px 0 8px}',
    '.mnl-sub{font-size:15px;line-height:1.6;color:#5A3A33;margin:0 auto;max-width:620px}',
    '.mnl-btn,.mnl-btn2{display:inline-flex;align-items:center;justify-content:center;gap:8px;border-radius:999px;padding:12px 22px;font-weight:600;font-size:14px;text-decoration:none!important;transition:.2s}',
    '.mnl-btn{background:#CC0000;color:#fff!important;box-shadow:0 6px 16px rgba(204,0,0,.22)}',
    '.mnl-btn:hover{background:#A80000}',
    '.mnl-btn2{background:#fff;color:#8E0B0B!important;border:1px solid #E7D3B0}',
    '.mnl-btn2 svg,.mnl-btn svg{width:18px;height:18px;fill:none;stroke:currentColor;stroke-width:1.8;stroke-linecap:round;stroke-linejoin:round}',
    /* hero */
    '#mnl-hero{text-align:center;padding:26px 0 18px;background:linear-gradient(180deg,#FFF8EC 0%,rgba(255,248,236,0) 100%)}',
    '#mnl-hero .mnl-h{font-size:clamp(26px,5.4vw,40px)}',
    '#mnl-hero .mnl-cta{display:flex;gap:10px;justify-content:center;flex-wrap:wrap;margin-top:16px}',
    /* picker */
    '#mnl-pick{padding:34px 0 10px;text-align:center}',
    '#mnl-pick .mnl-h{font-size:clamp(24px,4.6vw,32px)}',
    '.mnl-cards{display:grid;grid-template-columns:repeat(3,1fr);gap:16px;margin-top:20px;text-align:left}',
    '.mnl-card{background:#fff;border:1px solid #F0E2C6;border-radius:18px;overflow:hidden;display:flex;flex-direction:column;box-shadow:0 8px 24px rgba(89,35,30,.06)}',
    '.mnl-card-img{aspect-ratio:16/10;background:#F6EBD6 center/cover no-repeat}',
    '.mnl-card-b{padding:16px 16px 18px;display:flex;flex-direction:column;gap:8px;flex:1}',
    '.mnl-card-t{display:flex;align-items:center;gap:10px;font-family:Philosopher,Georgia,serif;font-size:20px;font-weight:700;color:#8E0B0B}',
    '.mnl-card-t svg{width:26px;height:26px;fill:none;stroke:#B8740A;stroke-width:1.6;stroke-linecap:round;stroke-linejoin:round;flex:0 0 26px}',
    '.mnl-card-d{font-size:13.5px;line-height:1.55;color:#6B4E45;margin:0}',
    '.mnl-opt{display:flex;justify-content:space-between;align-items:center;gap:10px;padding:10px 12px;border:1px solid #F0E2C6;border-radius:12px;text-decoration:none!important;color:#3B1D17!important;background:#FFFCF6;transition:.2s}',
    '.mnl-opt:hover{border-color:#CC0000;background:#fff}',
    '.mnl-opt b{display:block;font-size:13.5px;font-weight:600}',
    '.mnl-opt small{display:block;font-size:11.5px;color:#8A6A60}',
    '.mnl-opt span.mnl-pr{font-weight:700;color:#CC0000;font-size:14px;white-space:nowrap}',
    '.mnl-opt span.mnl-pr:after{content:" \\203A";color:#B8740A}',
    /* story */
    '#mnl-story{padding:40px 0}',
    '.mnl-story-in{background:#FFF8EC;border:1px solid #F0E2C6;border-radius:22px;padding:30px 26px;text-align:center;max-width:820px;margin:0 auto}',
    '.mnl-story-in .mnl-h{font-size:clamp(24px,4.6vw,32px)}',
    '.mnl-story-in p.mnl-sub{margin:10px auto 0}',
    '.mnl-facts{display:flex;justify-content:center;gap:10px;flex-wrap:wrap;margin:18px 0 4px}',
    '.mnl-facts span{font-size:12.5px;font-weight:600;color:#8E0B0B;background:#fff;border:1px solid #F0E2C6;border-radius:999px;padding:6px 12px}',
    '.mnl-story-in .mnl-btn2{margin-top:14px}',
    '.mnl-story-in{display:grid;grid-template-columns:240px 1fr;gap:28px;align-items:end;text-align:left;max-width:900px;padding:28px 30px 0}',
    '.mnl-story-ph{align-self:end;position:relative;margin:0}',
    '.mnl-story-ph:before{content:"";position:absolute;left:50%;bottom:0;width:220px;height:220px;transform:translateX(-50%);border-radius:50%;background:radial-gradient(circle,#F3DFB8 0%,rgba(243,223,184,0) 70%)}',
    '.mnl-story-ph img{position:relative;display:block;width:100%;height:auto;max-height:330px;object-fit:contain;object-position:bottom}',
    '.mnl-story-ph figcaption{position:relative;font-size:11.5px;color:#8A6A60;text-align:center;padding:6px 0 12px;border-top:1px solid #F0E2C6;background:#FFF8EC}',
    '.mnl-story-tx{padding-bottom:26px}',
    '.mnl-story-tx p.mnl-sub{margin:10px 0 0;max-width:none}',
    '.mnl-story-tx .mnl-facts{justify-content:flex-start}',
    '#mnl-rev{margin:26px auto 0;max-width:1000px;text-align:center}',
    '#mnl-rev .mnl-h{font-size:clamp(22px,4.2vw,28px)}',
    '.mnl-revs{display:grid;grid-template-columns:repeat(4,1fr);gap:14px;margin-top:16px;text-align:left}',
    '.mnl-rv{background:#fff;border:1px solid #F0E2C6;border-radius:16px;padding:16px;margin:0;display:flex;flex-direction:column;gap:8px}',
    '.mnl-rv .st{color:#E0A100;font-size:13px;letter-spacing:2px}',
    '.mnl-rv blockquote{margin:0;font-size:13.5px;line-height:1.6;color:#4A2E27;flex:1}',
    '.mnl-rv figcaption{font-size:12px;color:#8A6A60}',
    '.mnl-rv figcaption b{color:#8E0B0B;font-weight:600}',
    '.mnl-rev-src{display:inline-block;margin-top:14px;font-size:13px;color:#CC0000!important;font-weight:600}',
    '.mnl-shelf{margin:22px auto 0;max-width:1000px;background:#FFF8EC;border:1px solid #F0E2C6;border-radius:16px;padding:14px 18px;text-align:left}',
    '.mnl-shelf b.t{display:block;font-family:Philosopher,Georgia,serif;color:#8E0B0B;font-size:17px;margin-bottom:8px}',
    '.mnl-shelf ul{list-style:none;margin:0;padding:0;display:flex;flex-wrap:wrap;gap:8px}',
    '.mnl-shelf li{font-size:12.5px;background:#fff;border:1px solid #F0E2C6;border-radius:999px;padding:5px 11px;color:#4A2E27}',
    '.mnl-shelf li span{color:#B8740A;font-weight:600}',
    '.mnl-shelf small{display:block;margin-top:8px;font-size:11.5px;color:#8A6A60}',
    /* steps */
    '#mnl-steps{display:grid;grid-template-columns:repeat(3,1fr);gap:14px;margin:18px auto 22px;max-width:1000px;padding:0 16px}',
    '.mnl-step{background:#fff;border:1px solid #F0E2C6;border-radius:16px;padding:18px 16px;text-align:center;position:relative}',
    '.mnl-step i{position:absolute;top:12px;left:14px;font-style:normal;font-family:Philosopher,Georgia,serif;font-weight:700;font-size:22px;color:#E7C98F}',
    '.mnl-step svg{width:34px;height:34px;fill:none;stroke:#CC0000;stroke-width:1.6;stroke-linecap:round;stroke-linejoin:round;margin:2px auto 8px;display:block}',
    '.mnl-step b{display:block;font-size:15px;color:#8E0B0B;margin-bottom:4px}',
    '.mnl-step p{margin:0;font-size:13px;line-height:1.5;color:#6B4E45}',
    '.mnl-steps-wa{text-align:center;font-size:13.5px;color:#6B4E45;margin:-8px 0 20px}',
    '.mnl-steps-wa a{color:#CC0000!important;font-weight:600}',
    '.visi-misi-section .visi-card{display:none!important}',
    '.visi-misi-section .visi-misi-grid{grid-template-columns:1fr!important;max-width:820px;margin-left:auto;margin-right:auto}',
    '@media(max-width:820px){.mnl-story-in{grid-template-columns:1fr;gap:0;text-align:center;padding:24px 20px 0}.mnl-story-ph{order:2;max-width:240px;margin:14px auto 0}.mnl-story-tx{padding-bottom:0}.mnl-story-tx .mnl-facts{justify-content:center}.mnl-revs{grid-template-columns:1fr 1fr}.mnl-cards{grid-template-columns:1fr;gap:14px}.mnl-card-img{aspect-ratio:16/7}.mnl-card-b{padding:14px}#mnl-steps{grid-template-columns:1fr;gap:10px}.mnl-step{display:grid;grid-template-columns:44px 1fr;text-align:left;gap:4px 12px;align-items:center;padding:14px}.mnl-step svg{margin:0;grid-row:span 2}.mnl-step i{display:none}.mnl-step b{margin:0}}',
    '@media(max-width:420px){.mnl-revs{grid-template-columns:1fr}.mnl-btn,.mnl-btn2{padding:11px 16px;font-size:13.5px}#mnl-hero{padding-top:18px}}'
  ].join('');
  var st = document.createElement('style'); st.id = 'mnl-css'; st.textContent = css; document.head.appendChild(st);

  function opt(k) { var o = P[k]; return '<a class="mnl-opt" data-k="' + k + '" href="' + o.u + '"><span><b>' + o.n + '</b><small>' + o.d + '</small></span><span class="mnl-pr">' + rp(o.h) + '</span></a>'; }
  function card(ic, title, desc, img, a, b) {
    return '<div class="mnl-card"><div class="mnl-card-img" style="background-image:url(' + IMG + img + ')"></div><div class="mnl-card-b"><div class="mnl-card-t">' + ICO[ic] + title + '</div><p class="mnl-card-d">' + desc + '</p>' + opt(a) + opt(b) + '</div></div>';
  }

  /* 1. Pembuka */
  var slider = document.getElementById('promo-slider');
  if (slider && !document.getElementById('mnl-hero')) {
    slider.parentNode.insertBefore(el('<section id="mnl-hero" class="mnl"><div class="mnl-wrap"><div class="mnl-eyebrow">Oleh-oleh Khas Jakarta &middot; Sejak 2011</div><h2 class="mnl-h">Oleh-oleh Jakarta yang Bikin Bangga Dibawa Pulang</h2><p class="mnl-sub">Kue dan jajanan khas Betawi dari dapur Mpok Nini. Diantar hari yang sama se-Jabodetabek, bisa juga dikirim ke luar kota.</p><div class="mnl-cta"><a class="mnl-btn" href="#mnl-pick">' + ICO.gift + 'Pilih Paket Oleh-oleh</a><a class="mnl-btn2" href="' + WA + '" target="_blank" rel="noopener">' + ICO.chat + 'Tanya via WhatsApp</a></div></div></section>'), slider);
    // Jarak di bawah header tetap: pindahkan margin atas slider ke blok pembuka.
    var hero = document.getElementById('mnl-hero'), fix = function () {
      slider.style.removeProperty('margin-top');
      var m = parseFloat(getComputedStyle(slider).marginTop) || 0;
      if (m > 20) { hero.style.marginTop = (m - 12) + 'px'; slider.style.setProperty('margin-top', '6px', 'important'); }
    };
    fix(); window.addEventListener('resize', fix);
  }

  /* 2. Oleh-oleh buat siapa */
  var kat = document.querySelector('.kategori-slider-wrapper');
  if (kat && !document.getElementById('mnl-pick')) {
    kat.parentNode.insertBefore(el('<section id="mnl-pick" class="mnl"><div class="mnl-wrap"><div class="mnl-eyebrow">Biar Nggak Bingung</div><h3 class="mnl-h">Oleh-oleh Buat Siapa?</h3><p class="mnl-sub">Pilih sesuai yang mau dikasih. Semua paket sudah rapi dalam kemasan, tinggal bawa.</p><div class="mnl-cards">' +
      card('home', 'Keluarga di Kampung', 'Paket lengkap aneka jajanan khas Betawi, cukup buat dinikmati satu rumah.', 'id-11134207-81ztj-mvbjkbijcg7e11@resize_w800_nl.webp', 'andalan', 'jawara') +
      card('brief', 'Kantor &amp; Relasi', 'Hampers dalam tas yang bisa dipakai ulang. Berkesan buat atasan, klien, dan rekan kerja.', 'id-11134207-81ztf-mvbj2tn9mvwm8d@resize_w800_nl.webp', 'blacu', 'goni') +
      card('gift', 'Coba Dulu', 'Belum pernah coba? Mulai dari paket kecil atau dodol legendaris kami.', 'id-11134207-81ztq-mvmq9bt4uwhx7e@resize_w800_nl.webp', 'kenalan', 'dodol') +
      '</div><div class="mnl-shelf"><b class="t">Tahan Lama, Aman Dikirim Jauh</b><ul><li>Dodol Betawi <span>&plusmn; 1 bulan</span></li><li>Bir Pletok botol <span>&plusmn; 2 bulan</span></li><li>Bir Pletok bubuk <span>&plusmn; 1 tahun</span></li><li>Jajanan &amp; kue kering <span>&plusmn; 1 tahun</span></li><li>Geplak &amp; kue satu <span>&plusmn; 2 bulan</span></li></ul><small>Perkiraan umum bila disimpan di tempat sejuk &amp; kering. Tanggal pasti tertera di kemasan.</small></div></div></section>'), kat);
  }

  /* 4. Cerita singkat */
  var vm = document.querySelector('.visi-misi-section');
  if (vm && !document.getElementById('mnl-story')) {
    vm.parentNode.insertBefore(el('<section id="mnl-story" class="mnl"><div class="mnl-wrap"><div class="mnl-story-in"><figure class="mnl-story-ph"><img src="https://cdn.jsdelivr.net/gh/deniardini/toko-checkout@9daadaa32a647e478db446175c2180d6a32bdcf6/assets/mpok-nini-ibu-rohani.webp" alt="Mpok Nini (Ibu Rohani), perajin kue tradisional Betawi" width="560" height="742" loading="lazy" decoding="async"><figcaption>Ibu Rohani &middot; &ldquo;Mpok Nini&rdquo;</figcaption></figure><div class="mnl-story-tx"><div class="mnl-eyebrow">Cerita Kami</div><h3 class="mnl-h">Bawa Pulang Rasa Autentik Betawi</h3><p class="mnl-sub">MPOK NINI merupakan nama sapaan akrab Ibu Rohani, seorang perajin kue tradisional Betawi yang mewariskan resep dan cita rasa autentik dari generasi ke generasi.</p><p class="mnl-sub">Didirikan oleh putra pertamanya, nama &ldquo;MPOK NINI&rdquo; diabadikan sebagai bentuk cinta dan penghormatan kepada sang ibu, sekaligus wujud komitmen kami untuk menjaga dan melestarikan warisan &ldquo;BETAWI PUNYA RASA&rdquo;.</p><div class="mnl-facts"><span>Sejak 2011</span><span>Halal BPJPH</span><span>Produksi tiap hari</span></div><a class="mnl-btn2" href="#" id="mnl-story-more">Baca cerita lengkap</a></div></div><div id="mnl-rev"><div class="mnl-eyebrow">Kata Mereka</div><h3 class="mnl-h">Dibawa Pulang, Dibilang Enak</h3><div class="mnl-revs"><figure class="mnl-rv"><div class="st" aria-label="5 dari 5 bintang">&#9733;&#9733;&#9733;&#9733;&#9733;</div><blockquote>Solusi banget yg cari oleh oleh khas Jakarta. Lengkap, affordable, packaging rapih &amp; bagus. Staff ramah. Best!!!</blockquote><figcaption><b>Rosely N.</b> &middot; Ulasan Google</figcaption></figure><figure class="mnl-rv"><div class="st" aria-label="5 dari 5 bintang">&#9733;&#9733;&#9733;&#9733;&#9733;</div><blockquote>&hellip;akar kelapanya enak banget gak keras sama sekali dan malah renyah&hellip; Btw saking sukanya, gua penelitian skripsi pake produk Akar Kelapa Mpok Nini</blockquote><figcaption><b>Dewi H.</b> &middot; Ulasan Google</figcaption></figure><figure class="mnl-rv"><div class="st" aria-label="5 dari 5 bintang">&#9733;&#9733;&#9733;&#9733;&#9733;</div><blockquote>&hellip;gampang cari oleh oleh buat pulkam dan acara kantor. soal rasa gak perlu diragukan lagi the best pokoknya, apalagi packaging nya yg eye catching bgt, gak malu&sup2;in&hellip;</blockquote><figcaption><b>Sopian A.</b> &middot; Ulasan Google</figcaption></figure><figure class="mnl-rv"><div class="st" aria-label="5 dari 5 bintang">&#9733;&#9733;&#9733;&#9733;&#9733;</div><blockquote>&hellip;Kalo mau pesan untuk acara juga bisa banget mau paket yang sesuai atau custome bisa disesuaikan&hellip; Pemesanan dalam jumlah banyak juga bisa banget</blockquote><figcaption><b>Yannis P.</b> &middot; Ulasan Google</figcaption></figure></div><a class="mnl-rev-src" href="https://share.google/il19afbNHrGFcKIjb" target="_blank" rel="noopener">Baca semua ulasan di Google Maps &rsaquo;</a></div></div></section>'), vm);
    var more = document.getElementById('mnl-story-more');
    if (more) more.addEventListener('click', function (e) { e.preventDefault(); var t = document.querySelector('.tentang-kami-container'); if (t) t.scrollIntoView({ behavior: 'smooth', block: 'start' }); });
  }

  /* 6. Cara pesan 3 langkah */
  if (vm && !document.getElementById('mnl-steps')) {
    var grid = vm.querySelector('.visi-misi-grid');
    var steps = el('<div id="mnl-steps" class="mnl">' +
      '<div class="mnl-step"><i>1</i>' + ICO.cart + '<b>Pilih Produk</b><p>Tekan &ldquo;Tambah ke Keranjang&rdquo; di produk yang Anda mau.</p></div>' +
      '<div class="mnl-step"><i>2</i>' + ICO.pin + '<b>Checkout</b><p>Pilih diantar atau ambil di toko, isi nama &amp; alamat.</p></div>' +
      '<div class="mnl-step"><i>3</i>' + ICO.chat + '<b>Konfirmasi via WhatsApp</b><p>Pesanan masuk ke CS kami. Total final dikirim, lalu pesanan diproses.</p></div>' +
      '</div>');
    if (grid) { grid.parentNode.insertBefore(steps, grid); grid.parentNode.insertBefore(el('<p class="mnl-steps-wa mnl">Lebih suka chat langsung? <a href="' + WA + '" target="_blank" rel="noopener">WhatsApp 0818-0880-1001</a></p>'), grid); }
  }

  /* Harga paket selalu ikut data produk terbaru */
  try {
    fetch('/feeds/posts/default?alt=json&max-results=150').then(function (r) { return r.json(); }).then(function (j) {
      var map = {};
      (j.feed.entry || []).forEach(function (e) {
        var link = (e.link || []).filter(function (l) { return l.rel === 'alternate'; })[0];
        var m = (e.content && e.content.$t || '').match(/<p>Harga\/Rp(\d+)<\/p>/);
        if (link && m) map[new URL(link.href).pathname] = +m[1];
      });
      document.querySelectorAll('.mnl-opt').forEach(function (a) {
        var o = P[a.getAttribute('data-k')], v = map[o.u];
        if (v) a.querySelector('.mnl-pr').textContent = rp(v);
      });
    }).catch(function () { });
  } catch (x) { }
})();
