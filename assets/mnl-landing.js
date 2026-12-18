(function () {
  var p = location.pathname;
  var HOME = (p === '/' || p === '/index.html') && !/[?&](q|updated-max|katalog)=/.test(location.search);
  var ITEM = /^\/\d{4}\/\d{2}\/[^\/]+\.html$/.test(p) && !!document.querySelector('.single-post .post-body');
  if (!HOME && !ITEM) return;
  if (window.__mnlRan) return; window.__mnlRan = 1;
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
    '#mnl-hero{margin-top:48px}#mnl-hero+#promo-slider{margin-top:6px!important}@media(min-width:1024px){#mnl-hero{margin-top:80px}}',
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
    '.mnl-story-in .mnl-btn2{margin-top:14px}',
    '.visi-misi-section .misi-card.mnl-do{background:#fff!important;border:1px solid #F0E2C6!important;border-radius:20px!important;padding:24px 24px 22px!important;box-shadow:0 8px 24px rgba(89,35,30,.06)!important;text-align:left;max-width:1000px;margin:0 auto;position:relative;overflow:hidden}',
    '.mnl-do:before{content:"";position:absolute;left:0;right:0;top:0;height:3px;background:linear-gradient(90deg,#8E0B0B,#B8740A,#8E0B0B)}',
    '.mnl-do:after{display:none!important}',
    '.mnl-do-hd{display:flex;align-items:center;gap:14px}',
    '.mnl-do-hd>i{flex:0 0 52px;width:52px;height:52px;border-radius:50%;background:#FFF4E0;border:1px solid #EAD6AE;display:flex;align-items:center;justify-content:center}',
    '.mnl-do svg{width:24px;height:24px;fill:none;stroke:#CC0000;stroke-width:1.6;stroke-linecap:round;stroke-linejoin:round}',
    '.mnl-do h4{font-family:Philosopher,Georgia,serif!important;font-size:clamp(22px,4.2vw,28px)!important;color:#8E0B0B!important;margin:2px 0 0!important;padding:0!important;border:0!important;line-height:1.2}',
    '.mnl-do h4:before,.mnl-do h4:after{display:none!important}',
    '.mnl-do-intro{margin:14px 0 0!important;font-size:14.5px!important;line-height:1.7!important;color:#5A3A33!important;text-align:left!important}',
    '.mnl-do-intro strong{color:#CC0000}',
    '.mnl-do-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:12px;margin-top:18px}',
    '.mnl-do-grid>div{background:#FFFCF6;border:1px solid #F0E2C6;border-radius:14px;padding:14px}',
    '.mnl-do-grid i{display:flex;width:40px;height:40px;border-radius:12px;background:#fff;border:1px solid #F0E2C6;align-items:center;justify-content:center;margin-bottom:10px}',
    '.mnl-do-grid svg{width:21px;height:21px}',
    '.mnl-do-grid b{display:block;font-size:14px;color:#8E0B0B;margin-bottom:3px}',
    '.mnl-do-grid span{display:block;font-size:12.5px;line-height:1.5;color:#6B4E45}',
    '.mnl-do-ft{display:flex;align-items:center;justify-content:space-between;gap:14px;flex-wrap:wrap;margin-top:18px;padding-top:16px;border-top:1px dashed #EAD6AE}',
    '.mnl-do-ft p{margin:0!important;font-weight:600;color:#3B1D17;font-size:14px}',
    '.mnl-do-ft>div{display:flex;gap:8px;flex-wrap:wrap}',
    '.mnl-trust{display:grid;grid-template-columns:repeat(3,1fr);margin:20px 0 6px;background:#fff;border:1px solid #EAD6AE;border-radius:16px;overflow:hidden;box-shadow:0 6px 18px rgba(142,11,11,.06);position:relative}',
    '.mnl-trust:before{content:"";position:absolute;left:0;right:0;top:0;height:3px;background:linear-gradient(90deg,#8E0B0B,#B8740A,#8E0B0B)}',
    '.mnl-trust>div{display:flex;align-items:center;gap:10px;padding:14px 12px 12px;text-align:left}',
    '.mnl-trust>div+div{border-left:1px solid #F0E2C6}',
    '.mnl-trust i{flex:0 0 38px;width:38px;height:38px;border-radius:50%;background:#FFF4E0;border:1px solid #EAD6AE;display:flex;align-items:center;justify-content:center}',
    '.mnl-trust svg{width:20px;height:20px;fill:none;stroke:#8E0B0B;stroke-width:1.6;stroke-linecap:round;stroke-linejoin:round}',
    '.mnl-trust b{display:block;font-size:13.5px;line-height:1.25;color:#8E0B0B;font-weight:700}',
    '.mnl-trust small{display:block;font-size:11.5px;line-height:1.35;color:#8A6A60;margin-top:2px}',
    '.mnl-shelf{margin:26px auto 0;max-width:1000px;border-radius:22px;padding:24px 22px 18px;text-align:center;color:#FFF3DC;background:radial-gradient(120% 140% at 0% 0%,#A3120F 0%,#7A0A0A 55%,#5A0606 100%);position:relative;overflow:hidden;box-shadow:0 14px 34px rgba(90,6,6,.22)}',
    '.mnl-shelf:before{content:"";position:absolute;inset:8px;border:1px solid rgba(231,201,143,.35);border-radius:16px;pointer-events:none}',
    '.mnl-shelf .ey{font-size:10.5px;letter-spacing:.22em;text-transform:uppercase;color:#E7C98F;font-weight:600;display:flex;align-items:center;justify-content:center;gap:8px}',
    '.mnl-shelf .ey svg{width:16px;height:16px;fill:none;stroke:#E7C98F;stroke-width:1.6;stroke-linecap:round;stroke-linejoin:round}',
    '.mnl-shelf h4{font-family:Philosopher,Georgia,serif;font-size:clamp(22px,4.4vw,28px);font-weight:700;color:#fff;margin:6px 0 4px;line-height:1.2}',
    '.mnl-shelf .q{display:flex;justify-content:center;flex-wrap:wrap;gap:8px;margin:10px 0 10px;position:relative}',
    '.mnl-shelf .q span{display:inline-flex;align-items:center;gap:6px;font-size:12.5px;font-weight:600;color:#5A0606;background:linear-gradient(180deg,#F6DDA8,#E7C98F);border-radius:999px;padding:6px 13px 6px 9px;box-shadow:0 2px 8px rgba(0,0,0,.18)}',
    '.mnl-shelf .q svg{width:15px;height:15px;fill:none;stroke:#8E0B0B;stroke-width:2.4;stroke-linecap:round;stroke-linejoin:round}',
    '.mnl-shelf p.s{margin:0 auto 16px;font-size:13px;color:rgba(255,243,220,.82);max-width:560px}',
    '.mnl-shelf ul{list-style:none;margin:0;padding:0;display:grid;grid-template-columns:repeat(5,1fr);gap:10px;position:relative}',
    '.mnl-shelf li{background:rgba(255,255,255,.06);border:1px solid rgba(231,201,143,.28);border-radius:14px;padding:14px 8px 12px}',
    '.mnl-shelf li em{display:block;font-style:normal;font-family:Philosopher,Georgia,serif;font-size:30px;font-weight:700;line-height:1;color:#F2D49A}',
    '.mnl-shelf li em u{text-decoration:none;font-size:14px;margin-left:3px;font-family:Poppins,system-ui,sans-serif;font-weight:600;color:#E7C98F}',
    '.mnl-shelf li span{display:block;margin-top:8px;font-size:12px;line-height:1.35;color:#FFF3DC}',
    '.mnl-shelf small{display:block;margin-top:14px;font-size:11px;color:rgba(255,243,220,.7);position:relative}',
    '.mnl-story-in{display:grid;grid-template-columns:240px 1fr;gap:28px;align-items:end;text-align:left;max-width:900px;padding:28px 30px 0}',
    '.mnl-story-ph{align-self:end;position:relative;margin:0}',
    '.mnl-story-ph:before{content:"";position:absolute;left:50%;bottom:0;width:220px;height:220px;transform:translateX(-50%);border-radius:50%;background:radial-gradient(circle,#F3DFB8 0%,rgba(243,223,184,0) 70%)}',
    '.mnl-story-ph img{position:relative;display:block;width:100%;height:auto;max-height:330px;object-fit:contain;object-position:bottom}',
    '.mnl-story-ph figcaption{position:relative;font-size:11.5px;color:#8A6A60;text-align:center;padding:6px 0 12px;border-top:1px solid #F0E2C6;background:#FFF8EC}',
    '.mnl-story-tx{padding-bottom:26px}',
    '.mnl-story-tx p.mnl-sub{margin:10px 0 0;max-width:none}',
    '#mnl-rev{margin:26px auto 0;max-width:1000px;text-align:center}',
    '#mnl-rev .mnl-h{font-size:clamp(22px,4.2vw,28px)}',
    '.mnl-revs{display:grid;grid-template-columns:repeat(4,1fr);gap:14px;margin-top:16px;text-align:left}',
    '.mnl-rv{background:#fff;border:1px solid #F0E2C6;border-radius:16px;padding:16px;margin:0;display:flex;flex-direction:column;gap:8px}',
    '.mnl-rv .st{color:#E0A100;font-size:13px;letter-spacing:2px}',
    '.mnl-rv blockquote{margin:0;font-size:13.5px;line-height:1.6;color:#4A2E27;flex:1}',
    '.mnl-rv figcaption{font-size:12px;color:#8A6A60}',
    '.mnl-rv figcaption b{color:#8E0B0B;font-weight:600}',
    '.mnl-rev-src{display:inline-block;margin-top:14px;font-size:13px;color:#CC0000!important;font-weight:600}',
    /* kategori */
    'body.mnl-home .kategori-slider-wrapper{display:none!important}',
    '#mnl-kat{padding:30px 0 16px;text-align:center}',
    '#mnl-kat .mnl-h{font-size:clamp(24px,4.6vw,32px)}',
    '.mnl-kat-g{display:grid;grid-template-columns:repeat(6,1fr);gap:14px;margin:18px auto 0;max-width:1000px}',
    '.mnl-kat-c{display:flex;flex-direction:column;background:#fff;border:1px solid #F0E2C6;border-radius:16px;overflow:hidden;text-decoration:none!important;color:#3B1D17!important;box-shadow:0 6px 18px rgba(89,35,30,.05);transition:transform .2s,box-shadow .2s,border-color .2s}',
    '.mnl-kat-c:hover{transform:translateY(-3px);border-color:#E7C98F;box-shadow:0 12px 26px rgba(89,35,30,.1)}',
    '.mnl-kat-c .im{display:block;aspect-ratio:1/1;background:#F6EBD6;overflow:hidden}',
    '.mnl-kat-c img{width:100%!important;height:100%!important;object-fit:cover;display:block;margin:0!important;border-radius:0!important;max-width:none!important}',
    '.mnl-kat-c b{display:block;padding:10px 8px 0;font-size:13.5px;line-height:1.3;color:#8E0B0B;font-weight:700}',
    '.mnl-kat-c small{display:block;padding:2px 8px 11px;font-size:11.5px;color:#B8740A;font-weight:600}',
    '.mnl-leb-chip{display:inline-flex;align-items:center;gap:8px;margin:0 auto 12px;padding:5px 14px 5px 5px;border-radius:999px;background:#fff;border:1px solid #EAD6AE;font-size:12.5px;font-weight:600;color:#8E0B0B!important;text-decoration:none!important;box-shadow:0 4px 12px rgba(142,11,11,.08)}',
    '.mnl-leb-chip span{background:linear-gradient(90deg,#8E0B0B,#B8740A);color:#fff;border-radius:999px;padding:3px 9px;font-size:10.5px;letter-spacing:.08em;text-transform:uppercase}',
    /* bukti sosial, hadiah, penutup */
    '.sponsor-container,.testi-fade-container,.tentang-kami-container{display:none!important}',
    '.video-box .video-grid>*:nth-child(n+2){display:none!important}',
    '.video-box .video-grid{grid-template-columns:1fr!important;max-width:720px;margin-left:auto;margin-right:auto}',
    '.mnl-yt-more{text-align:center;margin:14px 0 0}',
    '.mnl-proof{display:flex;justify-content:center;flex-wrap:wrap;gap:10px;margin:14px auto 4px;max-width:900px}',
    '.mnl-proof>div{display:flex;align-items:center;gap:10px;background:#fff;border:1px solid #EAD6AE;border-radius:14px;padding:10px 14px;text-align:left;box-shadow:0 4px 14px rgba(142,11,11,.05)}',
    '.mnl-proof b{font-family:Philosopher,Georgia,serif;font-size:26px;line-height:1;color:#8E0B0B}',
    '.mnl-proof .st{color:#E0A100;font-size:12px;letter-spacing:1px;display:block}',
    '.mnl-proof small{display:block;font-size:12px;line-height:1.35;color:#6B4E45}',
    '.mnl-proof small strong{color:#3B1D17}',
    '#mnl-gift{padding:28px 0 6px}',
    '.mnl-gift-in{display:grid;grid-template-columns:1.1fr .9fr;gap:22px;align-items:center;max-width:1000px;margin:0 auto;background:#FFF8EC;border:1px solid #F0E2C6;border-radius:22px;padding:24px 26px;text-align:left}',
    '.mnl-gift-in .mnl-h{font-size:clamp(22px,4.4vw,30px);margin-top:4px}',
    '.mnl-gift-in p.mnl-sub{margin:0;max-width:none}',
    '.mnl-gift-steps{list-style:none;margin:0;padding:0;display:grid;gap:10px}',
    '.mnl-gift-steps li{display:flex;gap:12px;align-items:flex-start;background:#fff;border:1px solid #F0E2C6;border-radius:14px;padding:12px 14px;font-size:13.5px;line-height:1.5;color:#4A2E27}',
    '.mnl-gift-steps li i{flex:0 0 26px;height:26px;border-radius:50%;background:#8E0B0B;color:#fff;font-style:normal;font-weight:700;font-size:13px;display:flex;align-items:center;justify-content:center}',
    '.mnl-gift-cta{display:flex;gap:10px;flex-wrap:wrap;margin-top:16px}',
    '#mnl-end{padding:34px 0 10px}',
    '.mnl-end-in{max-width:900px;margin:0 auto;text-align:center;border-radius:22px;padding:30px 22px 24px;color:#FFF3DC;background:radial-gradient(120% 140% at 0% 0%,#A3120F 0%,#7A0A0A 55%,#5A0606 100%);position:relative;overflow:hidden;box-shadow:0 14px 34px rgba(90,6,6,.22)}',
    '.mnl-end-in:before{content:"";position:absolute;inset:8px;border:1px solid rgba(231,201,143,.35);border-radius:16px;pointer-events:none}',
    '.mnl-end-in .mnl-eyebrow{color:#E7C98F}',
    '.mnl-end-in .mnl-h{color:#fff;font-size:clamp(24px,5vw,34px)}',
    '.mnl-end-in p.mnl-sub{color:rgba(255,243,220,.88);position:relative}',
    '.mnl-end-cta{display:flex;justify-content:center;flex-wrap:wrap;gap:10px;margin-top:16px;position:relative}',
    '.mnl-end-in .mnl-btn{background:#fff;color:#8E0B0B!important}',
    '.mnl-end-in .mnl-btn2{background:transparent;color:#FFF3DC!important;border-color:rgba(231,201,143,.7)}',
    '.mnl-end-mk{position:relative;margin-top:16px;font-size:12px;color:rgba(255,243,220,.7)}',
    /* halaman produk */
    'body.mnl-item .sponsor-container,body.mnl-item .testi-fade-container,body.mnl-item .tentang-kami-container,body.mnl-item .video-box{display:none!important}',
    '#mnl-rate{display:inline-flex;align-items:center;flex-wrap:wrap;gap:6px;margin:6px 0 10px;font-size:13px;color:#5A3A33!important;text-decoration:none!important}',
    '#mnl-rate .s{color:#E0A100;letter-spacing:1px}',
    '#mnl-rate b{color:#3B1D17}',
    '#mnl-rate .l{color:#CC0000;font-weight:600}',
    '#mnl-vid{margin:18px auto 8px;max-width:560px;text-align:center}',
    '#mnl-vid .mnl-eyebrow{margin-bottom:8px}',
    '.mnl-vid-btn{position:relative;display:block;width:100%;aspect-ratio:16/9;padding:0;border:0;border-radius:16px;overflow:hidden;background:#1a0b08;cursor:pointer}',
    '#mnl-vid.sh .mnl-vid-btn,#mnl-vid.sh .mnl-vid-fr{aspect-ratio:9/16;max-width:340px;margin:0 auto}',
    '.mnl-vid-btn img{position:absolute!important;inset:0;width:100%!important;height:100%!important;max-width:none!important;object-fit:cover;display:block;opacity:.92;margin:0!important;border-radius:0!important}',
    '.mnl-vid-btn .pl{position:absolute;left:50%;top:50%;width:64px;height:64px;margin:-32px 0 0 -32px;border-radius:50%;background:rgba(204,0,0,.92);display:flex;align-items:center;justify-content:center;box-shadow:0 8px 22px rgba(0,0,0,.35)}',
    '.mnl-vid-btn .pl svg{width:28px;height:28px;fill:#fff;margin-left:3px}',
    '.mnl-vid-fr{position:relative;width:100%;aspect-ratio:16/9;border-radius:16px;overflow:hidden;background:#000}',
    '.mnl-vid-fr iframe{position:absolute;inset:0;width:100%;height:100%;border:0}',
    '#mnl-rp-all{text-align:center;margin:16px 0 4px}',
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
    '.visi-misi-section .visi-misi-grid{grid-template-columns:1fr!important;max-width:968px;margin-left:auto;margin-right:auto}',
    '@media(max-width:820px){.mnl-gift-in{grid-template-columns:1fr;padding:22px 18px;text-align:center}.mnl-gift-cta{justify-content:center}.mnl-gift-steps li{text-align:left}.mnl-proof>div{flex:1 1 100%}.mnl-kat-g{grid-template-columns:repeat(3,1fr);gap:10px}.mnl-kat-c b{font-size:12.5px;padding:8px 6px 0}.mnl-kat-c small{font-size:11px;padding:2px 6px 9px}#related-posts .product-grid>*:nth-child(n+3){display:none!important}.mnl-do-grid{grid-template-columns:1fr}.mnl-do-grid>div{display:grid;grid-template-columns:40px 1fr;gap:2px 12px;align-items:center}.mnl-do-grid i{margin:0;grid-row:span 2}.visi-misi-section .misi-card.mnl-do{padding:22px 18px 18px!important}.mnl-do-ft{flex-direction:column;align-items:stretch;text-align:center}.mnl-do-ft>div{justify-content:center}.mnl-shelf ul{grid-template-columns:repeat(3,1fr)}.mnl-trust>div{flex-direction:column;justify-content:flex-start;text-align:center;gap:7px;padding:16px 6px 13px}.mnl-trust i{flex:0 0 auto}.mnl-trust b{font-size:12.5px;word-break:normal;overflow-wrap:normal;hyphens:none}.mnl-trust small{font-size:10.5px}.mnl-story-in{grid-template-columns:1fr;gap:0;text-align:center;padding:24px 20px 0}.mnl-story-ph{order:2;max-width:240px;margin:14px auto 0}.mnl-story-tx{padding-bottom:0}.mnl-story-tx .mnl-facts{justify-content:center}.mnl-revs{grid-template-columns:1fr 1fr}.mnl-cards{grid-template-columns:1fr;gap:14px}.mnl-card-img{aspect-ratio:16/7}.mnl-card-b{padding:14px}#mnl-steps{grid-template-columns:1fr;gap:10px}.mnl-step{display:grid;grid-template-columns:44px 1fr;text-align:left;gap:4px 12px;align-items:center;padding:14px}.mnl-step svg{margin:0;grid-row:span 2}.mnl-step i{display:none}.mnl-step b{margin:0}}',
    '@media(max-width:420px){.mnl-shelf{padding:22px 16px 16px}.mnl-shelf ul{grid-template-columns:1fr 1fr;gap:8px}.mnl-shelf li:last-child{grid-column:1/-1}.mnl-shelf li em{font-size:26px}.mnl-revs{grid-template-columns:1fr}.mnl-btn,.mnl-btn2{padding:11px 16px;font-size:13.5px}#mnl-hero{padding-top:18px}}'
  ].join('');
  if (ITEM) document.body.classList.add('mnl-item');
  if (HOME && document.getElementById('mnl-kat')) document.body.classList.add('mnl-home');
  if (!document.getElementById('mnl-css')) { var st = document.createElement('style'); st.id = 'mnl-css'; st.textContent = css; document.head.appendChild(st); }

  function opt(k) { var o = P[k]; return '<a class="mnl-opt" data-k="' + k + '" href="' + o.u + '"><span><b>' + o.n + '</b><small>' + o.d + '</small></span><span class="mnl-pr">' + rp(o.h) + '</span></a>'; }
  function card(ic, title, desc, img, a, b) {
    return '<div class="mnl-card"><div class="mnl-card-img" style="background-image:url(' + IMG + img + ')"></div><div class="mnl-card-b"><div class="mnl-card-t">' + ICO[ic] + title + '</div><p class="mnl-card-d">' + desc + '</p>' + opt(a) + opt(b) + '</div></div>';
  }

  /* 1. Pembuka */
  var slider = document.getElementById('promo-slider');
  if (HOME && slider && !document.getElementById('mnl-hero')) {
    slider.parentNode.insertBefore(el('<section id="mnl-hero" class="mnl"><div class="mnl-wrap"><div class="mnl-eyebrow">Oleh-oleh Khas Jakarta &middot; Sejak 2011</div><h2 class="mnl-h">Oleh-oleh Jakarta yang Bikin Bangga Dibawa Pulang</h2><p class="mnl-sub">Kue dan jajanan khas Betawi dari dapur Mpok Nini. Diantar hari yang sama se-Jabodetabek, bisa juga dikirim ke luar kota.</p><div class="mnl-cta"><a class="mnl-btn" href="#mnl-pick">' + ICO.gift + 'Pilih Paket Oleh-oleh</a><a class="mnl-btn2" href="' + WA + '" target="_blank" rel="noopener">' + ICO.chat + 'Tanya via WhatsApp</a></div></div></section>'), slider);
  }

  /* 2. Oleh-oleh buat siapa */
  var kat = document.querySelector('.kategori-slider-wrapper');
  if (HOME && kat && !document.getElementById('mnl-pick')) {
    kat.parentNode.insertBefore(el('<section id="mnl-pick" class="mnl"><div class="mnl-wrap"><div class="mnl-eyebrow">Biar Nggak Bingung</div><h3 class="mnl-h">Oleh-oleh Buat Siapa?</h3><p class="mnl-sub">Pilih sesuai yang mau dikasih. Semua paket sudah rapi dalam kemasan, tinggal bawa.</p><div class="mnl-cards">' +
      card('home', 'Keluarga di Kampung', 'Paket lengkap aneka jajanan khas Betawi, cukup buat dinikmati satu rumah.', 'id-11134207-81ztj-mvbjkbijcg7e11@resize_w400_nl.webp', 'andalan', 'jawara') +
      card('brief', 'Kantor &amp; Relasi', 'Hampers dalam tas yang bisa dipakai ulang. Berkesan buat atasan, klien, dan rekan kerja.', 'id-11134207-81ztf-mvbj2tn9mvwm8d@resize_w400_nl.webp', 'blacu', 'goni') +
      card('gift', 'Coba Dulu', 'Belum pernah coba? Mulai dari paket kecil atau dodol legendaris kami.', 'id-11134207-81ztq-mvmq9bt4uwhx7e@resize_w400_nl.webp', 'kenalan', 'dodol') +
      '</div><div class="mnl-shelf"><div class="ey"><svg viewBox="0 0 24 24"><path d="M6 2h12M6 22h12M7 2c0 5 5 6 5 10s-5 5-5 10M17 2c0 5-5 6-5 10s5 5 5 10"/></svg>Umur Simpan Produk</div><h4>Tahan Lama, Aman Dikirim Jauh</h4><div class="q"><span><svg viewBox="0 0 24 24"><path d="m5 12.5 4.5 4.5L19 7.5"/></svg>Tanpa Bahan Pengawet</span><span><svg viewBox="0 0 24 24"><path d="m5 12.5 4.5 4.5L19 7.5"/></svg>Bahan Pilihan Berkualitas</span></div><p class="s">Aman dibawa mudik atau dikirim ke luar kota, rasanya tetap terjaga sampai di tangan keluarga.</p><ul><li><em>1<u>bulan</u></em><span>Dodol Betawi</span></li><li><em>2<u>bulan</u></em><span>Bir Pletok botol</span></li><li><em>2<u>bulan</u></em><span>Geplak &amp; kue satu</span></li><li><em>1<u>tahun</u></em><span>Bir Pletok bubuk</span></li><li><em>1<u>tahun</u></em><span>Jajanan &amp; kue kering</span></li></ul><small>Perkiraan umum bila disimpan di tempat sejuk &amp; kering &middot; tanggal pasti tertera di kemasan</small></div></div></section>'), kat);
  }

  /* 4. Cerita singkat */
  var vm = document.querySelector('.visi-misi-section');
  if (HOME && vm && !document.getElementById('mnl-story')) {
    vm.parentNode.insertBefore(el('<section id="mnl-story" class="mnl"><div class="mnl-wrap"><div class="mnl-story-in"><figure class="mnl-story-ph"><img src="https://cdn.jsdelivr.net/gh/deniardini/toko-checkout@9daadaa32a647e478db446175c2180d6a32bdcf6/assets/mpok-nini-ibu-rohani.webp" alt="Mpok Nini (Ibu Rohani), perajin kue tradisional Betawi" width="560" height="742" loading="lazy" decoding="async"><figcaption>Ibu Rohani &middot; &ldquo;Mpok Nini&rdquo;</figcaption></figure><div class="mnl-story-tx"><div class="mnl-eyebrow">Cerita Kami</div><h3 class="mnl-h">Bawa Pulang Rasa Autentik Betawi</h3><p class="mnl-sub">MPOK NINI merupakan nama sapaan akrab Ibu Rohani, seorang perajin kue tradisional Betawi yang mewariskan resep dan cita rasa autentik dari generasi ke generasi.</p><p class="mnl-sub">Didirikan oleh putra pertamanya, nama &ldquo;MPOK NINI&rdquo; diabadikan sebagai bentuk cinta dan penghormatan kepada sang ibu, sekaligus wujud komitmen kami untuk menjaga dan melestarikan warisan &ldquo;BETAWI PUNYA RASA&rdquo;.</p><div class="mnl-trust"><div><i><svg viewBox="0 0 24 24"><circle cx="12" cy="9" r="6"/><path d="M8.5 13.9 7 22l5-3 5 3-1.5-8.1"/><path d="m10 9 1.5 1.5L14.5 7.5"/></svg></i><span><b>Sejak 2011</b><small>15 tahun dipercaya</small></span></div><div><i><svg viewBox="0 0 24 24"><path d="M12 2.5 4 5.5v6c0 5 3.4 8.6 8 10 4.6-1.4 8-5 8-10v-6z"/><path d="m8.5 12 2.5 2.5 4.5-5"/></svg></i><span><b>Halal Indonesia</b><small>Bersertifikat BPJPH</small></span></div><div><i><svg viewBox="0 0 24 24"><path d="M4 11h16v3a7 7 0 0 1-7 7h-2a7 7 0 0 1-7-7z"/><path d="M2 11h20"/><path d="M9 7c0-1.5 1-1.5 1-3M14 7c0-1.5 1-1.5 1-3"/></svg></i><span><b>Produksi Tiap Hari</b><small>Fresh dari dapur kami</small></span></div></div><a class="mnl-btn2" href="#" id="mnl-story-more">Baca cerita lengkap</a></div></div><div id="mnl-rev"><div class="mnl-eyebrow">Kata Mereka</div><h3 class="mnl-h">Dibawa Pulang, Dibilang Enak</h3><div class="mnl-revs"><figure class="mnl-rv"><div class="st" aria-label="5 dari 5 bintang">&#9733;&#9733;&#9733;&#9733;&#9733;</div><blockquote>Solusi banget yg cari oleh oleh khas Jakarta. Lengkap, affordable, packaging rapih &amp; bagus. Staff ramah. Best!!!</blockquote><figcaption><b>Rosely N.</b> &middot; Ulasan Google</figcaption></figure><figure class="mnl-rv"><div class="st" aria-label="5 dari 5 bintang">&#9733;&#9733;&#9733;&#9733;&#9733;</div><blockquote>&hellip;akar kelapanya enak banget gak keras sama sekali dan malah renyah&hellip; Btw saking sukanya, gua penelitian skripsi pake produk Akar Kelapa Mpok Nini</blockquote><figcaption><b>Dewi H.</b> &middot; Ulasan Google</figcaption></figure><figure class="mnl-rv"><div class="st" aria-label="5 dari 5 bintang">&#9733;&#9733;&#9733;&#9733;&#9733;</div><blockquote>&hellip;gampang cari oleh oleh buat pulkam dan acara kantor. soal rasa gak perlu diragukan lagi the best pokoknya, apalagi packaging nya yg eye catching bgt, gak malu&sup2;in&hellip;</blockquote><figcaption><b>Sopian A.</b> &middot; Ulasan Google</figcaption></figure><figure class="mnl-rv"><div class="st" aria-label="5 dari 5 bintang">&#9733;&#9733;&#9733;&#9733;&#9733;</div><blockquote>&hellip;Kalo mau pesan untuk acara juga bisa banget mau paket yang sesuai atau custome bisa disesuaikan&hellip; Pemesanan dalam jumlah banyak juga bisa banget</blockquote><figcaption><b>Yannis P.</b> &middot; Ulasan Google</figcaption></figure></div><a class="mnl-rev-src" href="https://share.google/il19afbNHrGFcKIjb" target="_blank" rel="noopener">Baca semua ulasan di Google Maps &rsaquo;</a></div></div></section>'), vm);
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

  /* 7. Delivery Order: samakan gaya dengan Cara Pesan */
  var dc = vm && vm.querySelector('.misi-card');
  if (dc && !dc.classList.contains('mnl-do')) {
    dc.classList.add('mnl-do', 'mnl');
    var I = {
      truck: '<svg viewBox="0 0 24 24"><path d="M2 6h11v10H2zM13 10h4l4 4v2h-8"/><circle cx="6.5" cy="17.5" r="1.8"/><circle cx="17" cy="17.5" r="1.8"/></svg>',
      clock: '<svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>',
      bike: '<svg viewBox="0 0 24 24"><circle cx="5.5" cy="17" r="3"/><circle cx="18.5" cy="17" r="3"/><path d="M5.5 17 9 9h5l4.5 8M9 9 7.5 6H5M14 9l1.5-3H18"/></svg>',
      map: '<svg viewBox="0 0 24 24"><path d="M9 4 3 6v14l6-2 6 2 6-2V4l-6 2z"/><path d="M9 4v14M15 6v14"/></svg>'
    };
    dc.innerHTML =
      '<div class="mnl-do-hd"><i>' + I.truck + '</i><div><div class="mnl-eyebrow">Layanan Antar</div><h4 id="delivery-title">Delivery Order Express</h4></div></div>' +
      '<p class="mnl-do-intro">Sebagai Ibukota Negara, Jakarta memang kota sibuk. Datang ke sini seringnya buat kerja, bukan wisata. Waktu terbatas, macet di mana-mana, nyari oleh-oleh pun jadi repot. <strong>Tenang, MPOK NINI siap bantu!</strong></p>' +
      '<div class="mnl-do-grid">' +
        '<div><i>' + I.clock + '</i><b>Antar Hari yang Sama</b><span>Pesan pagi, siang atau sore, langsung kami antar di hari yang sama.</span></div>' +
        '<div><i>' + I.bike + '</i><b>Kurir Sendiri / Ojek Online</b><span>Layanan Delivery Order Ekspress pakai kurir kami atau ojek online.</span></div>' +
        '<div><i>' + I.map + '</i><b>Kirim Luar Kota</b><span>Bisa juga dikirim luar kota, sampai keesokan harinya.</span></div>' +
      '</div>' +
      '<div class="mnl-do-ft"><p>Pesan praktis, oleh-oleh khas Jakarta langsung di tangan!</p><div><a class="mnl-btn" href="#mnl-pick">Pesan Sekarang</a><a class="mnl-btn2" href="' + WA + '" target="_blank" rel="noopener">' + ICO.chat + 'Tanya via WhatsApp</a></div></div>';
  }

  /* 8. Halaman produk: fokus beli */
  if (ITEM) {
    var body = document.querySelector('.single-post .post-body');
    /* Video produk: baris "Video/<link YouTube>" di postingan */
    var vid = null, vEl = null;
    [].slice.call(body.querySelectorAll('p,div,span')).some(function (e) {
      if (e.children.length > 1) return false;
      var m = (e.textContent || '').trim().match(/^Video\/(\S+)$/i);
      if (m) { vEl = e; vid = m[1]; return true; }
      return false;
    });
    if (vEl) vEl.style.display = 'none';
    var yid = vid && (vid.match(/(?:youtu\.be\/|v=|shorts\/|embed\/)([A-Za-z0-9_-]{11})/) || [])[1];
    var prev = document.getElementById('previewArea');
    if (yid && prev && !document.getElementById('mnl-vid')) {
      var shorts = /shorts\//.test(vid);
      var title = (document.querySelector('.single-post h1') || {}).textContent || document.title;
      title = title.replace(/\s+/g, ' ').trim();
      var gal = prev.parentElement;
      if (gal.nextElementSibling && gal.nextElementSibling.tagName === 'BLOCKQUOTE') gal = gal.nextElementSibling;
      var vb = el('<div id="mnl-vid" class="mnl' + (shorts ? ' sh' : '') + '"><div class="mnl-eyebrow">Lihat Produknya</div><button type="button" class="mnl-vid-btn" aria-label="Putar video ' + title.replace(/"/g, '') + '"><img src="https://i.ytimg.com/vi/' + yid + '/hqdefault.jpg" alt="Video ' + title.replace(/"/g, '') + '" loading="lazy" decoding="async"><span class="pl"><svg viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg></span></button></div>');
      gal.parentNode.insertBefore(vb, gal.nextSibling);
      vb.querySelector('button').addEventListener('click', function () {
        this.outerHTML = '<div class="mnl-vid-fr"><iframe src="https://www.youtube-nocookie.com/embed/' + yid + '?autoplay=1&playsinline=1&rel=0" title="' + title.replace(/"/g, '') + '" allow="autoplay; encrypted-media; picture-in-picture" allowfullscreen></iframe></div>';
      });
      try {
        var pub = (document.querySelector('meta[property="article:published_time"]') || {}).content || (document.querySelector('time[datetime]') || {}).getAttribute && document.querySelector('time[datetime]').getAttribute('datetime');
        var ld = { '@context': 'https://schema.org', '@type': 'VideoObject', name: title, description: 'Video produk ' + title + ' dari MPOK NINI, oleh-oleh khas Jakarta.', thumbnailUrl: ['https://i.ytimg.com/vi/' + yid + '/hqdefault.jpg'], embedUrl: 'https://www.youtube.com/embed/' + yid, contentUrl: 'https://www.youtube.com/watch?v=' + yid };
        if (pub) ld.uploadDate = pub;
        var sc = document.createElement('script'); sc.type = 'application/ld+json'; sc.textContent = JSON.stringify(ld); document.head.appendChild(sc);
      } catch (x) { }
    }
    /* Rating Google di bawah judul */
    var h1 = document.querySelector('.single-post h1');
    if (h1 && !document.getElementById('mnl-rate')) {
      h1.parentNode.insertBefore(el('<a id="mnl-rate" class="mnl" href="https://share.google/il19afbNHrGFcKIjb" target="_blank" rel="noopener"><span class="s">&#9733;&#9733;&#9733;&#9733;&#9733;</span><b>4,9</b> di Google Maps <span class="l">Lihat ulasan &rsaquo;</span></a>'), h1.nextSibling);
    }
    /* Produk terkait: tombol ke semua produk */
    var rp = document.getElementById('related-posts');
    if (rp && !document.getElementById('mnl-rp-all')) rp.appendChild(el('<div id="mnl-rp-all" class="mnl"><a class="mnl-btn2" href="/search?katalog=1">Lihat Semua Produk &rarr;</a></div>'));
  }

  /* Harga paket selalu ikut data produk terbaru */
  if (HOME) (function () { var run = function () { setTimeout(prices, 2500); }; if (document.readyState === 'complete') run(); else window.addEventListener('load', run); })();
  function prices() { try {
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
  } catch (x) { } }
})();
