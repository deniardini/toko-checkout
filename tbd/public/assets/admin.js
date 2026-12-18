/* TokoBangDen — skrip dashboard */
(function () {
  'use strict';
  var CS = window.TB_CSRF || '';
  function $(s, r) { return (r || document).querySelector(s); }
  function $$(s, r) { return [].slice.call((r || document).querySelectorAll(s)); }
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
      var box = $('#vars'); box.innerHTML = '<div class="vrow vh"><span>Nama ukuran</span><span>Harga (Rp)</span><span>Harga coret (opsional)</span><span>Habis</span><span></span></div>';
      vars.forEach(function (v, i) {
        var r = document.createElement('div'); r.className = 'vrow';
        r.innerHTML = '<input placeholder="cth: Isi 2 (400 gram)" value="' + esc(v.name) + '"><input type="number" min="0" placeholder="50000" value="' + esc(v.price || '') + '"><input type="number" min="0" placeholder="kosongkan" value="' + esc(v.coret || '') + '"><input type="checkbox"' + (v.habis ? ' checked' : '') + '><button type="button" class="btn s ghost">✕</button>';
        var ins = $$('input', r); ins[0].oninput = function () { v.name = this.value; }; ins[1].oninput = function () { v.price = this.value; }; ins[2].oninput = function () { v.coret = this.value; }; ins[3].onchange = function () { v.habis = this.checked; };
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

  /* ---------- Cadangan & Aktivasi ---------- */
  var bk = $('#bkform');
  if (bk) {
    $$('[data-mode]').forEach(function (b) { b.onclick = function () { var m = b.dataset.mode; var t = { standby: 'Jadikan web ini SIAGA? Pengunjung akan dialihkan ke web utama.', public: 'AKTIFKAN web ini sekarang? Pengunjung & pesanan akan dilayani dari web ini.', private: 'Set web ini BELUM TAYANG?' }[m]; if (!confirm(t)) return; post('/kelola/cadangan', { act: 'mode', mode: m }).then(function (j) { if (j.ok) location.reload(); }); }; });
    var collect = function () { var o = { act: 'save' }; $$('input[name],select[name]', bk).forEach(function (x) { o[x.name] = x.type === 'checkbox' ? (x.checked ? '1' : '0') : x.value; }); return o; };
    bk.onsubmit = function (e) { e.preventDefault(); msg('Menyimpan…', true); post('/kelola/cadangan', collect()).then(function (j) { msg(j.ok ? 'Tersimpan ✓' : 'Gagal', j.ok); }); };
    $('#bksync').onclick = function () { var b = this; b.disabled = true; msg('Memperbarui dari web sumber… (bisa 1–2 menit)', true); post('/kelola/cadangan', collect()).then(function () { return post('/kelola/cadangan', { act: 'sync' }); }).then(function (j) { if (j.ask) { if (!confirm(j.msg)) return { ok: false, msg: 'Dibatalkan.' }; return post('/kelola/cadangan', { act: 'sync', force: 1 }); } return j; }).then(function (j) { b.disabled = false; msg(j.ok ? 'Selesai ✓ ' + j.n + ' item diperbarui' : (j.msg || 'Gagal'), j.ok); if (j.log) $('#bklog').textContent = j.log.join('\n'); }).catch(function () { b.disabled = false; msg('Gagal / waktu habis. Coba lagi.', false); }); };
  }

  /* ---------- Saklar stok di daftar produk ---------- */
  $$('input[data-stock]').forEach(function (cb) { cb.onchange = function () { var l = cb.closest('td').querySelector('.stk-l'); l.textContent = 'Menyimpan…'; post('/kelola/produk/stok', { id: cb.dataset.stock, ready: cb.checked }).then(function (j) { l.textContent = j.ok ? (cb.checked ? 'Ready' : 'Habis') : 'Gagal'; }); }; });

  /* ---------- Form halaman ---------- */
  var gf = $('#pgform');
  if (gf) {
    gf.onsubmit = function (e) { e.preventDefault(); var fd = {}; $$('input[name],select[name],textarea[name]', gf).forEach(function (x) { fd[x.name] = x.type === 'checkbox' ? x.checked : x.value; }); fd.content = $('.rte', gf)._val(); msg('Menyimpan…', true);
      post('/kelola/halaman/ubah', fd).then(function (j) { if (!j.ok) return msg(j.msg, false); $('input[name=id]', gf).value = j.id; $('#msg').innerHTML = 'Tersimpan ✓ <a href="' + j.url + '" target="_blank">lihat</a>'; }); };
    var dp = $('#delpage'); if (dp) dp.onclick = function () { if (confirm('Hapus halaman ini?')) post('/kelola/halaman/ubah', { delete: dp.dataset.id }).then(function () { location.href = '/kelola/halaman'; }); };
  }

  /* ---------- Halaman & Artikel (lipat) ---------- */
  var hg = $('#hgroups');
  if (hg) {
    var HR = JSON.parse(hg.dataset.rows || '[]'), HO = {}, hq = '';
    try { HO = JSON.parse(localStorage.getItem('tb_hg_open') || '{}'); } catch (x) {}
    var HG = [{ k: 'page', n: 'Halaman', add: '/kelola/halaman/ubah', sort: true }, { k: 'article', n: 'Artikel', add: '/kelola/halaman/ubah?kind=article', sort: false }];
    var hrows = function (g) { var L = HR.filter(function (r) { return r.k === g.k; }); if (!g.sort) L.sort(function (a, b) { return (b.d || '').localeCompare(a.d || '') || b.id - a.id; }); return L; };
    function drawHG() {
      hg.innerHTML = '';
      HG.forEach(function (g) {
        var L = hrows(g), shown = hq ? L.filter(function (r) { return r.t.toLowerCase().indexOf(hq) > -1; }) : L;
        if (hq && !shown.length) return;
        var open = hq ? true : !!HO[g.k], pub = L.filter(function (r) { return r.pub; }).length;
        var card = document.createElement('div'); card.className = 'sc pg' + (open ? ' open' : '');
        card.innerHTML = '<div class="sc-hd"><span class="pg-chev">' + (open ? '▾' : '▸') + '</span><span class="sc-t"><b>' + g.n + ' <span class="pg-cnt">' + L.length + '</span></b><small>' + pub + ' tayang' + (L.length - pub ? ' · ' + (L.length - pub) + ' draf' : '') + '</small></span><a class="btn s ghost" href="' + g.add + '">+ ' + g.n + '</a></div><div class="sc-bd"></div>';
        hg.appendChild(card);
        $('.sc-hd', card).onclick = function (e) { if (e.target.closest('a')) return; HO[g.k] = !open; try { localStorage.setItem('tb_hg_open', JSON.stringify(HO)); } catch (x) {} drawHG(); };
        if (!open) return;
        var bd = $('.sc-bd', card);
        if (!L.length) bd.innerHTML = '<p class="muted">Belum ada ' + g.n.toLowerCase() + '.</p>';
        shown.forEach(function (r) {
          var url = '/' + (g.k === 'article' ? 'artikel' : 'halaman') + '/' + r.slug;
          var row = document.createElement('div'); row.className = 'pr' + (r.pub ? '' : ' draft');
          row.innerHTML = (g.sort ? '<span class="sc-h" draggable="true" title="Seret untuk pindah urutan">⠿</span>' : '') + (g.k === 'article' ? (r.img ? '<img class="pr-img" src="' + esc(r.img) + '" alt="">' : '<span class="pr-img"></span>') : '') +
            '<div class="pr-t"><b>' + esc(r.t) + '</b><small>' + esc(url) + (g.k === 'article' && r.d ? ' · ' + esc(r.d) : '') + '</small></div>' +
            '<label class="pr-sw" title="Tayang / Draf"><span class="sw"><input type="checkbox"' + (r.pub ? ' checked' : '') + '><i></i></span><small>' + (r.pub ? 'Tayang' : 'Draf') + '</small></label>' +
            (g.sort ? '<span class="sc-ar"><button type="button" data-a="u" title="Naik">↑</button><button type="button" data-a="d" title="Turun">↓</button></span>' : '') +
            '<a class="btn s" href="/kelola/halaman/ubah?id=' + r.id + '">Ubah</a><a class="btn s ghost" href="' + esc(url) + '" target="_blank" title="Lihat di web">↗</a>';
          bd.appendChild(row);
          $('.pr-sw input', row).onchange = function () { r.pub = this.checked ? 1 : 0; post('/kelola/halaman/tayang', { id: r.id, on: this.checked }); drawHG(); };
          if (!g.sort) return;
          var save = function () { post('/kelola/halaman/urut', { order: hrows(g).map(function (x) { return x.id; }) }); };
          $('.sc-ar', row).onclick = function (e) { var a = e.target.dataset.a; if (!a) return; var LL = hrows(g), i = LL.indexOf(r), j = a === 'u' ? i - 1 : i + 1; if (j < 0 || j >= LL.length) return; var o = LL[j], ia = HR.indexOf(r), ib = HR.indexOf(o); HR[ia] = o; HR[ib] = r; drawHG(); save(); };
          var h = $('.sc-h', row);
          h.addEventListener('dragstart', function (e) { e.dataTransfer.effectAllowed = 'move'; e.dataTransfer.setData('text/plain', String(r.id)); row.classList.add('drag'); });
          h.addEventListener('dragend', function () { row.classList.remove('drag'); });
          row.addEventListener('dragover', function (e) { e.preventDefault(); row.classList.add('over'); });
          row.addEventListener('dragleave', function () { row.classList.remove('over'); });
          row.addEventListener('drop', function (e) { e.preventDefault(); row.classList.remove('over'); var id = +e.dataTransfer.getData('text/plain'), m = HR.filter(function (x) { return x.id === id; })[0]; if (!m || m === r || m.k !== r.k) return; HR.splice(HR.indexOf(m), 1); HR.splice(HR.indexOf(r), 0, m); drawHG(); save(); });
        });
      });
      if (!hg.children.length) hg.innerHTML = '<p class="muted">Tidak ada yang cocok.</p>';
    }
    $('#hgq').oninput = function () { hq = this.value.trim().toLowerCase(); drawHG(); };
    drawHG();
  }

  /* ---------- Pesanan: hapus ---------- */
  $$('.od-del').forEach(function (b) { b.onclick = function () { var od = b.closest('.od'), nm = $('.od-name', od).textContent; if (!confirm('Hapus pesanan "' + nm + '"? Data pesanan ini hilang permanen dan tidak bisa dikembalikan.')) return; post('/kelola/pesanan/hapus', { id: od.dataset.id }).then(function (j) { if (j.ok) { od.style.transition = 'opacity .25s'; od.style.opacity = '0'; setTimeout(function () { od.remove(); }, 260); } }); }; });

  /* ---------- Salinan database ---------- */
  var dvs = $('#drvsave'); if (dvs) dvs.onclick = function () { post('/kelola/cadangan/drive', { hook: $('#drvhook').value.trim() }).then(function (j) { $('#drvmsg').textContent = j.ok ? 'Tersimpan ✓' : (j.msg || 'Gagal'); if (j.ok) $('#drvsend').disabled = !$('#drvhook').value.trim(); }); };
  var dvn = $('#drvsend'); if (dvn) dvn.onclick = function () { dvn.disabled = true; $('#drvmsg').textContent = 'Mengirim ke Google Drive…'; post('/kelola/cadangan/drive', { send: 1 }).then(function (j) { dvn.disabled = false; $('#drvmsg').textContent = j.msg || (j.ok ? 'Terkirim ✓' : 'Gagal'); }); };
  var dbn = $('#dbnow'); if (dbn) dbn.onclick = function () { dbn.disabled = true; $('#dbmsg').textContent = 'Membuat salinan…'; post('/kelola/cadangan/db', {}).then(function (j) { dbn.disabled = false; $('#dbmsg').textContent = j.ok ? 'Selesai ✓' : (j.msg || 'Gagal'); if (j.ok) setTimeout(function () { location.reload(); }, 600); }); };

  /* ---------- Akun & keamanan ---------- */
  var ac = $('#acct');
  if (ac) {
    var OWN = ac.dataset.own === '1', US = JSON.parse(ac.dataset.users || '[]');
    var h1 = '<div class="a-form ac-card"><h2>Ganti password ' + (OWN ? 'pemilik' : 'saya') + '</h2><p class="muted">' + (OWN ? 'Login pemilik: kolom nama pengguna dikosongkan, cukup isi password.' : 'Masuk sebagai <b>' + esc(ac.dataset.me) + '</b>.') + ' Password minimal 8 karakter.</p><div class="g3"><label>Password lama<input type="password" id="pw0" autocomplete="current-password"></label><label>Password baru<input type="password" id="pw1" autocomplete="new-password"></label><label>Ulangi password baru<input type="password" id="pw2" autocomplete="new-password"></label></div><div class="a-save"><button class="btn" type="button" id="pwsave">Ganti password</button><span id="pwmsg"></span></div></div>';
    var h2 = OWN ? '<div class="a-form ac-card"><h2>Akun tim (CS)</h2><p class="muted">Akun CS hanya bisa membuka <b>Pesanan</b> (lihat, ubah status, Chat WA, unduh Excel) dan <b>Stok produk</b> (Ready/Habis). Tidak bisa mengubah harga, tampilan, atau pengaturan. Login di alamat yang sama dengan nama pengguna + password masing-masing.</p><div id="uslist"></div><h3 class="ac-h3">Tambah akun CS</h3><div class="g3"><label>Nama<input id="nu-name" placeholder="cth: Rina CS"></label><label>Nama pengguna<input id="nu-user" placeholder="cth: rina" autocapitalize="none"></label><label>Password awal<input id="nu-pass" type="text" placeholder="min. 8 karakter"></label></div><div class="a-save"><button class="btn" type="button" id="nuadd">+ Tambah akun</button><span id="numsg"></span></div></div>' : '';
    ac.innerHTML = h1 + h2;
    $('#pwsave').onclick = function () { var a = $('#pw0').value, b = $('#pw1').value, c = $('#pw2').value; if (b !== c) return $('#pwmsg').textContent = 'Password baru dan ulangannya belum sama.'; post('/kelola/akun', { act: 'pass', old: a, 'new': b }).then(function (j) { $('#pwmsg').textContent = j.msg || (j.ok ? 'Tersimpan ✓' : 'Gagal'); if (j.ok) { $('#pw0').value = $('#pw1').value = $('#pw2').value = ''; } }); };
    function drawUsers() {
      var l = $('#uslist'); if (!l) return;
      l.innerHTML = US.length ? '' : '<p class="muted">Belum ada akun CS.</p>';
      US.forEach(function (u) {
        var r = document.createElement('div'); r.className = 'pr' + (+u.active ? '' : ' draft');
        r.innerHTML = '<div class="pr-t"><b>' + esc(u.name) + '</b><small>Nama pengguna: ' + esc(u.user) + ' · ' + (u.last_login ? 'terakhir masuk ' + esc(u.last_login.slice(0, 16)) : 'belum pernah masuk') + '</small></div><label class="pr-sw" title="Aktif / nonaktif"><span class="sw"><input type="checkbox"' + (+u.active ? ' checked' : '') + '><i></i></span><small>' + (+u.active ? 'Aktif' : 'Nonaktif') + '</small></label><button type="button" class="btn s ghost" data-a="reset">Ganti password</button><button type="button" class="btn s ghost danger" data-a="del">Hapus</button>';
        l.appendChild(r);
        $('input', r).onchange = function () { u.active = this.checked ? 1 : 0; post('/kelola/akun', { act: 'active', id: u.id, on: this.checked }); drawUsers(); };
        r.onclick = function (e) { var a = e.target.dataset.a; if (!a) return;
          if (a === 'reset') { var np = prompt('Password baru untuk ' + u.name + ' (min. 8 karakter):'); if (np) post('/kelola/akun', { act: 'reset', id: u.id, pass: np }).then(function (j) { alert(j.msg || (j.ok ? 'Tersimpan' : 'Gagal')); }); }
          if (a === 'del' && confirm('Hapus akun ' + u.name + '? Orang ini tidak bisa masuk lagi.')) post('/kelola/akun', { act: 'del', id: u.id }).then(function () { US.splice(US.indexOf(u), 1); drawUsers(); }); };
      });
    }
    drawUsers();
    var na = $('#nuadd'); if (na) na.onclick = function () { post('/kelola/akun', { act: 'add', name: $('#nu-name').value, user: $('#nu-user').value, pass: $('#nu-pass').value }).then(function (j) { if (!j.ok) return $('#numsg').textContent = j.msg || 'Gagal'; location.reload(); }); };
  }

  /* ---------- Menu header ---------- */
  var me = $('#menued');
  if (me) {
    var M = JSON.parse(me.dataset.m), ML = JSON.parse(me.dataset.links || '[]'), openM = {}, mdirty = false;
    function mLink(val, onchange) {
      var w = document.createElement('div'); w.className = 'lnk'; var sel = document.createElement('select'), inp = document.createElement('input'); inp.placeholder = 'Ketik alamat, mis. /halaman/faq atau https://…';
      var groups = {}; ML.forEach(function (l) { if (!groups[l[0]]) { groups[l[0]] = document.createElement('optgroup'); groups[l[0]].label = l[0]; sel.appendChild(groups[l[0]]); } var o = document.createElement('option'); o.value = l[2]; o.textContent = l[1]; groups[l[0]].appendChild(o); });
      var oth = document.createElement('option'); oth.value = '__lain'; oth.textContent = 'Alamat lain (ketik sendiri)…'; sel.appendChild(oth);
      if (ML.some(function (l) { return l[2] === val; })) { sel.value = val; inp.hidden = true; } else { sel.value = '__lain'; inp.value = val || ''; }
      sel.onchange = function () { if (sel.value === '__lain') { inp.hidden = false; inp.focus(); onchange(inp.value); } else { inp.hidden = true; onchange(sel.value); } };
      inp.oninput = function () { onchange(inp.value); };
      w.appendChild(sel); w.appendChild(inp); return w;
    }
    function mDirty(v) { mdirty = v; var d = $('#mdirty'); if (d) d.hidden = !v; }
    window.addEventListener('beforeunload', function (e) { if (mdirty) { e.preventDefault(); e.returnValue = ''; } });
    me.innerHTML = '<div class="mn-tools"><button type="button" class="btn s ghost" id="mimp">⟳ Ambil dari web sumber</button><span class="muted">' + (M.src ? 'Sumber: ' + esc(M.src) : 'Web sumber belum diisi (menu Cadangan & Aktivasi)') + '</span></div><div class="mn-cols"><div class="mn-col" data-k="pc"></div><div class="mn-col" data-k="hp"></div><div class="mn-col" data-k="ft"></div></div><div class="a-save mn-save"><button type="button" class="btn" id="msave">Simpan menu</button><span id="mdirty" class="tb-dirty" hidden>● Ada perubahan belum disimpan</span><span id="mmsg"></span></div>';
    var TITLE = { pc: ['Menu PC', 'Deretan menu di atas, layar laptop/komputer'], hp: ['Menu HP', 'Isi tombol ☰ di layar HP. Bisa pakai judul grup.'], ft: ['Link footer', 'Link kecil di paling bawah web, dipisah garis tegak'] };
    function drawCol(k) {
      var col = $('.mn-col[data-k="' + k + '"]', me), L = M[k], auto = M['auto_' + k];
      col.innerHTML = '<div class="mn-hd"><div><b>' + TITLE[k][0] + '</b><small>' + TITLE[k][1] + '</small></div><label class="mn-auto"><span class="sw"><input type="checkbox"' + (auto ? ' checked' : '') + '><i></i></span><small>Otomatis</small></label></div>' + (auto ? '<p class="sc-note">Menu dibuat otomatis dari kategori & halaman. Matikan "Otomatis" untuk mengatur sendiri.</p>' : '') + '<div class="mn-list"></div>' + (auto ? '' : '<div class="mn-add"><button type="button" class="btn s ghost" data-add="l">+ Menu</button>' + (k === 'hp' ? '<button type="button" class="btn s ghost" data-add="h">+ Judul grup</button>' : '') + '</div>');
      $('.mn-auto input', col).onchange = function () { M['auto_' + k] = this.checked; mDirty(true); drawCol(k); };
      var add = $('.mn-add', col); if (add) add.onclick = function (e) { var a = e.target.dataset.add; if (!a) return; var n = a === 'h' ? { k: 'h', t: 'Judul grup', on: 1 } : { t: 'Menu baru', u: '/', on: 1 }; L.push(n); openM[k] = n; mDirty(true); drawCol(k); };
      var list = $('.mn-list', col);
      L.forEach(function (m, idx) {
        var isH = m.k === 'h', on = +m.on !== 0, isOpen = openM[k] === m;
        var c = document.createElement('div'); c.className = 'sc mn-it' + (isH ? ' mn-h' : '') + (on ? '' : ' off') + (isOpen ? ' open' : '') + (auto ? ' ro' : '');
        c.innerHTML = '<div class="sc-hd">' + (auto ? '' : '<span class="sc-h" draggable="true" title="Seret untuk pindah urutan">⠿</span>') + '<span class="sc-t"><b>' + esc(m.t) + '</b>' + (isH ? '<small>Judul grup</small>' : '<small>' + esc(m.u || '') + (m.nw ? ' · tab baru' : '') + '</small>') + '</span>' + (auto ? '' : '<span class="sc-ar"><button type="button" data-a="u" title="Naik">↑</button><button type="button" data-a="d" title="Turun">↓</button></span><label class="sw" title="Tampil / sembunyi"><input type="checkbox"' + (on ? ' checked' : '') + '><i></i></label>') + '</div><div class="sc-bd"></div>';
        list.appendChild(c);
        if (auto) return;
        var hd = $('.sc-hd', c);
        $('.sw input', hd).onchange = function () { m.on = this.checked ? 1 : 0; mDirty(true); drawCol(k); };
        $('.sc-ar', hd).onclick = function (e) { var a = e.target.dataset.a; if (!a) return; e.stopPropagation(); var j = a === 'u' ? idx - 1 : idx + 1; if (j < 0 || j >= L.length) return; L.splice(j, 0, L.splice(idx, 1)[0]); mDirty(true); drawCol(k); };
        hd.onclick = function (e) { if (e.target.closest('.sw') || e.target.closest('.sc-ar') || e.target.closest('.sc-h')) return; openM[k] = isOpen ? null : m; drawCol(k); };
        var h = $('.sc-h', hd);
        h.addEventListener('dragstart', function (e) { e.dataTransfer.effectAllowed = 'move'; e.dataTransfer.setData('text/plain', k + ':' + idx); c.classList.add('drag'); });
        h.addEventListener('dragend', function () { c.classList.remove('drag'); });
        c.addEventListener('dragover', function (e) { e.preventDefault(); c.classList.add('over'); });
        c.addEventListener('dragleave', function () { c.classList.remove('over'); });
        c.addEventListener('drop', function (e) { e.preventDefault(); c.classList.remove('over'); var d = e.dataTransfer.getData('text/plain').split(':'); if (d[0] !== k) return; var from = +d[1]; if (from === idx) return; var x = L.splice(from, 1)[0]; L.splice(L.indexOf(m) + (from < idx ? 1 : 0), 0, x); mDirty(true); drawCol(k); });
        if (!isOpen) return;
        var bd = $('.sc-bd', c), f = document.createElement('div'); f.className = 'a-form';
        f.innerHTML = '<label>' + (isH ? 'Judul grup' : 'Nama menu') + '<input class="mt" value="' + esc(m.t) + '"></label>' + (isH ? '' : '<label>Tujuan</label><div class="mu"></div><label class="chk"><input type="checkbox" class="mnw"' + (m.nw ? ' checked' : '') + '> Buka di tab baru (untuk link ke luar web, mis. Google Maps)</label>') + '<div class="mn-act"><button type="button" class="btn s ghost danger">Hapus</button><button type="button" class="btn s" data-done>Selesai</button></div>';
        bd.appendChild(f);
        $('.mt', f).oninput = function () { m.t = this.value; $('.sc-t b', c).textContent = this.value; mDirty(true); };
        if (!isH) { $('.mu', f).appendChild(mLink(m.u, function (v) { m.u = v; mDirty(true); })); $('.mnw', f).onchange = function () { m.nw = this.checked ? 1 : 0; mDirty(true); }; }
        $('.danger', f).onclick = function () { if (!confirm('Hapus menu "' + m.t + '"?')) return; L.splice(L.indexOf(m), 1); openM[k] = null; mDirty(true); drawCol(k); };
        $('[data-done]', f).onclick = function () { openM[k] = null; drawCol(k); };
      });
    }
    drawCol('pc'); drawCol('hp'); drawCol('ft');
    $('#msave').onclick = function () { $('#mmsg').textContent = 'Menyimpan…'; post('/kelola/menu', { act: 'save', pc: M.pc, hp: M.hp, ft: M.ft, auto_pc: M.auto_pc, auto_hp: M.auto_hp, auto_ft: M.auto_ft }).then(function (j) { $('#mmsg').textContent = j.ok ? 'Tersimpan ✓' : 'Gagal menyimpan'; if (j.ok) mDirty(false); }); };
    $('#mimp').onclick = function () { if (!confirm('Ambil menu PC & HP dari web sumber? Menu di layar ini akan diganti (belum tersimpan sampai Abang tekan Simpan).')) return; var b = this; b.disabled = true; b.textContent = 'Mengambil…'; post('/kelola/menu', { act: 'import' }).then(function (j) { b.disabled = false; b.textContent = '⟳ Ambil dari web sumber'; if (!j.ok) return alert(j.msg || 'Gagal'); M.pc = j.pc; M.hp = j.hp; M.auto_pc = false; M.auto_hp = false; mDirty(true); drawCol('pc'); drawCol('hp'); $('#mmsg').textContent = 'Menu terambil: ' + j.pc.length + ' menu PC, ' + j.hp.length + ' baris menu HP. Cek lalu tekan Simpan.'; }); };
  }

  /* ---------- Produk per kategori ---------- */
  var pg = $('#pgroups');
  if (pg) {
    var PC = JSON.parse(pg.dataset.cats || '[]'), PP = JSON.parse(pg.dataset.prods || '[]'), OPEN = {}, CSR = pg.dataset.role === 'cs';
    if (CSR) document.body.classList.add('role-cs');
    try { OPEN = JSON.parse(localStorage.getItem('tb_pg_open') || '{}'); } catch (x) {}
    function keepOpen() { try { localStorage.setItem('tb_pg_open', JSON.stringify(OPEN)); } catch (x) {} }
    var rpf = function (n) { return 'Rp' + (+n || 0).toLocaleString('id-ID'); };
    var groups = PC.map(function (c) { return { id: c.id, name: c.name }; });
    if (PP.some(function (p) { return !PC.some(function (c) { return c.id === p.cat; }); })) groups.push({ id: 0, name: 'Tanpa kategori' });
    var q = '';
    function inG(g) { return PP.filter(function (p) { return (g.id ? p.cat === g.id : !PC.some(function (c) { return c.id === p.cat; })); }); }
    function saveOrd(g) { post('/kelola/produk/urut', { order: inG(g).map(function (p) { return p.id; }) }); }
    function drawPG() {
      pg.innerHTML = '';
      groups.forEach(function (g) {
        var list = inG(g), shown = q ? list.filter(function (p) { return p.name.toLowerCase().indexOf(q) > -1; }) : list;
        if (q && !shown.length) return;
        var open = q ? true : !!OPEN[g.id], ready = list.filter(function (p) { return p.ready; }).length, pub = list.filter(function (p) { return p.pub; }).length;
        var card = document.createElement('div'); card.className = 'sc pg' + (open ? ' open' : '');
        card.innerHTML = '<div class="sc-hd"><span class="pg-chev">' + (open ? '▾' : '▸') + '</span><span class="sc-t"><b>' + esc(g.name) + ' <span class="pg-cnt">' + list.length + '</span></b><small>' + pub + ' tayang · ' + ready + ' ready' + (list.length - ready ? ' · ' + (list.length - ready) + ' habis' : '') + '</small></span>' + (g.id ? '<a class="btn s ghost" href="/kelola/produk/ubah?cat=' + g.id + '">+ Produk</a>' : '') + '</div><div class="sc-bd"></div>';
        pg.appendChild(card);
        $('.sc-hd', card).onclick = function (e) { if (e.target.closest('a')) return; OPEN[g.id] = !open; keepOpen(); drawPG(); };
        if (!open) return;
        var bd = $('.sc-bd', card);
        if (!list.length) bd.innerHTML = '<p class="muted">Belum ada produk di kategori ini.</p>';
        shown.forEach(function (p) {
          var r = document.createElement('div'); r.className = 'pr' + (p.pub ? '' : ' draft');
          var opts = PC.map(function (c) { return '<option value="' + c.id + '"' + (c.id === p.cat ? ' selected' : '') + '>' + esc(c.name) + '</option>'; }).join('');
          r.innerHTML = '<span class="sc-h" draggable="true" title="Seret untuk pindah urutan">⠿</span>' + (p.photo ? '<img class="pr-img" src="' + esc(p.photo) + '" alt="">' : '<span class="pr-img"></span>') +
            '<div class="pr-t"><b>' + esc(p.name) + '</b>' + (p.feat ? ' <span class="pill">Pilihan</span>' : '') + (p.form ? ' <span class="pill">Formulir</span>' : '') + '<small>' + (p.pmax > p.pmin ? rpf(p.pmin) + ' – ' + rpf(p.pmax) : rpf(p.pmin)) + ' · ' + p.nvar + ' ukuran</small></div>' +
            '<select class="pr-cat" title="Pindah kategori">' + opts + '</select>' +
            '<label class="pr-sw" title="Ready / Habis"><span class="sw"><input type="checkbox" data-k="ready"' + (p.ready ? ' checked' : '') + '><i></i></span><small>' + (p.ready ? 'Ready' : 'Habis') + '</small></label>' +
            '<label class="pr-sw" title="Tayang / Draf"><span class="sw"><input type="checkbox" data-k="pub"' + (p.pub ? ' checked' : '') + '><i></i></span><small>' + (p.pub ? 'Tayang' : 'Draf') + '</small></label>' +
            '<span class="sc-ar"><button type="button" data-a="u" title="Naik">↑</button><button type="button" data-a="d" title="Turun">↓</button></span>' +
                        (CSR ? '<a class="btn s ghost" href="/produk/' + esc(p.slug) + '" target="_blank" title="Lihat di web">↗</a>' : '<button type="button" class="btn s ghost pr-copy" title="Salin jadi produk baru">Salin</button><a class="btn s" href="/kelola/produk/ubah?id=' + p.id + '">Ubah</a><a class="btn s ghost" href="/produk/' + esc(p.slug) + '" target="_blank" title="Lihat di web">↗</a>');
          bd.appendChild(r);
          var cp = $('.pr-copy', r); if (cp) cp.onclick = function () { if (!confirm('Salin "' + p.name + '" jadi produk baru (status Draf)?')) return; cp.disabled = true; post('/kelola/produk/salin', { id: p.id }).then(function (j) { if (j.ok) location.href = '/kelola/produk/ubah?id=' + j.id; else { cp.disabled = false; alert(j.msg || 'Gagal'); } }); };
          $$('input[data-k]', r).forEach(function (cb) { cb.onchange = function () { var on = cb.checked; if (cb.dataset.k === 'ready') { p.ready = on ? 1 : 0; post('/kelola/produk/stok', { id: p.id, ready: on }); } else { p.pub = on ? 1 : 0; post('/kelola/produk/tayang', { id: p.id, on: on }); } drawPG(); }; });
          $('.pr-cat', r).onchange = function () { var to = +this.value; p.cat = to; OPEN[to] = true; keepOpen(); post('/kelola/produk/pindah', { id: p.id, cat: to }).then(function () { saveOrd(groups.filter(function (x) { return x.id === to; })[0] || g); }); drawPG(); };
          $('.sc-ar', r).onclick = function (e) { var a = e.target.dataset.a; if (!a) return; var L = inG(g), i = L.indexOf(p), j = a === 'u' ? i - 1 : i + 1; if (j < 0 || j >= L.length) return; var other = L[j], ia = PP.indexOf(p), ib = PP.indexOf(other); PP[ia] = other; PP[ib] = p; drawPG(); saveOrd(g); };
          var h = $('.sc-h', r);
          h.addEventListener('dragstart', function (e) { e.dataTransfer.effectAllowed = 'move'; e.dataTransfer.setData('text/plain', String(p.id)); r.classList.add('drag'); });
          h.addEventListener('dragend', function () { r.classList.remove('drag'); });
          r.addEventListener('dragover', function (e) { e.preventDefault(); r.classList.add('over'); });
          r.addEventListener('dragleave', function () { r.classList.remove('over'); });
          r.addEventListener('drop', function (e) { e.preventDefault(); r.classList.remove('over'); var id = +e.dataTransfer.getData('text/plain'), m = PP.filter(function (x) { return x.id === id; })[0]; if (!m || m === p) return; var moved = m.cat !== p.cat; PP.splice(PP.indexOf(m), 1); PP.splice(PP.indexOf(p), 0, m); if (moved) { m.cat = p.cat; post('/kelola/produk/pindah', { id: m.id, cat: p.cat }); } drawPG(); saveOrd(g); });
        });
      });
      if (!pg.children.length) pg.innerHTML = '<p class="muted">Tidak ada produk yang cocok.</p>';
    }
    $('#pgq').oninput = function () { q = this.value.trim().toLowerCase(); drawPG(); };
    $('#pgall').onclick = function () { var all = groups.every(function (g) { return OPEN[g.id]; }); groups.forEach(function (g) { OPEN[g.id] = !all; }); keepOpen(); this.textContent = all ? 'Buka semua' : 'Tutup semua'; drawPG(); };
    drawPG();
  }

  /* ---------- Kategori ---------- */
  var cb = $('#cats');
  if (cb) {
    var cats = JSON.parse(cb.dataset.cats || '[]');
    var openC = null;
    function saveOrder() { post('/kelola/kategori', { order: cats.filter(function (c) { return c.id; }).map(function (c) { return c.id; }) }); }
    function drawCats() {
      cb.innerHTML = '';
      cats.forEach(function (c, idx) {
        var on = +c.in_menu === 1, isOpen = openC === c;
        var card = document.createElement('div'); card.className = 'sc' + (on ? '' : ' off') + (isOpen ? ' open' : '');
        card.innerHTML = '<div class="sc-hd"><span class="sc-h" draggable="true" title="Seret untuk pindah urutan">⠿</span><span class="sc-n">' + (idx + 1) + '</span><span class="sc-t"><b>' + esc(c.name || 'Kategori baru') + '</b><small>' + (c.id ? esc((c.n || 0) + ' produk · /kategori/' + (c.slug || '') + (on ? '' : ' · tidak tampil di menu')) : 'Belum disimpan') + '</small></span><span class="sc-ar"><button type="button" data-a="u" title="Naik">↑</button><button type="button" data-a="d" title="Turun">↓</button></span>' + (c.id ? '<label class="sw" title="Tampil / sembunyi di menu atas"><input type="checkbox"' + (on ? ' checked' : '') + '><i></i></label>' : '') + '</div><div class="sc-bd"></div>';
        cb.appendChild(card);
        var hd = $('.sc-hd', card), bd = $('.sc-bd', card);
        var sw = $('.sw input', hd); if (sw) sw.onchange = function () { c.in_menu = this.checked ? 1 : 0; post('/kelola/kategori', { menu: c.id, on: this.checked }); drawCats(); };
        $('.sc-ar', hd).onclick = function (e) { var a = e.target.dataset.a; if (!a) return; e.stopPropagation(); var i = cats.indexOf(c), j = a === 'u' ? i - 1 : i + 1; if (j < 0 || j >= cats.length) return; cats.splice(j, 0, cats.splice(i, 1)[0]); drawCats(); saveOrder(); };
        hd.onclick = function (e) { if (e.target.closest('.sw') || e.target.closest('.sc-ar') || e.target.closest('.sc-h')) return; openC = isOpen ? null : c; drawCats(); };
        var hdl = $('.sc-h', hd);
        hdl.addEventListener('dragstart', function (e) { e.dataTransfer.effectAllowed = 'move'; e.dataTransfer.setData('text/plain', String(idx)); card.classList.add('drag'); });
        hdl.addEventListener('dragend', function () { card.classList.remove('drag'); });
        card.addEventListener('dragover', function (e) { e.preventDefault(); card.classList.add('over'); });
        card.addEventListener('dragleave', function () { card.classList.remove('over'); });
        card.addEventListener('drop', function (e) { e.preventDefault(); card.classList.remove('over'); var from = +e.dataTransfer.getData('text/plain'); if (isNaN(from) || cats[from] === c) return; var m = cats.splice(from, 1)[0]; cats.splice(cats.indexOf(c), 0, m); drawCats(); saveOrder(); });
        if (!isOpen) return;
        var f = document.createElement('form'); f.className = 'a-form catf';
        f.innerHTML = '<div class="g3"><label>Nama<input name="name" value="' + esc(c.name) + '"></label><label>Alamat<input name="slug" value="' + esc(c.slug || '') + '" placeholder="otomatis"></label></div><label class="chk"><input type="checkbox" name="in_menu"' + (+c.in_menu ? ' checked' : '') + '> Tampilkan di menu atas</label><label>Pengantar (tampil di atas daftar produk)</label><div class="rte" data-name="intro">' + (c.intro || '') + '</div><label>Deskripsi di Google<input name="seo_desc" maxlength="160" value="' + esc(c.seo_desc || '') + '"></label><label>Gambar kategori</label><div class="imgslot"></div><div class="a-save sc-save"><button class="btn s">Simpan</button>' + (c.id ? '<button type="button" class="btn s ghost danger">Hapus</button>' : '') + '<span class="cmsg"></span></div>';
        bd.appendChild(f); rte($('.rte', f));
        $('.imgslot', f).appendChild(imageField(c.image, function (v) { c.image = v; }, 1200));
        f.onsubmit = function (e) { e.preventDefault(); var d = { id: c.id || 0, image: c.image || '', intro: $('.rte', f)._val(), sort: cats.indexOf(c) + 1 }; $$('input[name]', f).forEach(function (x) { d[x.name] = x.type === 'checkbox' ? x.checked : x.value; }); post('/kelola/kategori', d).then(function (j) { $('.cmsg', f).textContent = j.ok ? 'Tersimpan ✓' : j.msg; if (j.ok) { if (!c.id) return location.reload(); c.name = d.name; c.slug = d.slug || c.slug; c.in_menu = d.in_menu ? 1 : 0; c.intro = d.intro; c.seo_desc = d.seo_desc; $('.sc-t b', card).textContent = d.name; } }); };
        var dl = $('.danger', f); if (dl) dl.onclick = function () { if (confirm('Hapus kategori ini?')) post('/kelola/kategori', { delete: c.id }).then(function (j) { if (j.ok) location.reload(); else alert(j.msg); }); };
      });
    }
    $('#addcat').onclick = function () { var n = { name: '', intro: '', in_menu: 1 }; cats.push(n); openC = n; drawCats(); window.scrollTo(0, document.body.scrollHeight); };
    drawCats();
  }

  /* ---------- Status pesanan ---------- */
  $$('select[data-order]').forEach(function (s) { s.onchange = function () { var fd = new FormData(); fd.append('id', s.dataset.order); fd.append('status', s.value); postForm('/kelola/pesanan/status', fd); }; });
  var OL = { baru: 'Baru', diproses: 'Diproses', selesai: 'Selesai', batal: 'Batal' };
  $$('.od [data-st]').forEach(function (b) { b.onclick = function () { var od = b.closest('.od'), st = b.dataset.st; if (st === 'batal' && !confirm('Tandai pesanan ini Batal?')) return; var fd = new FormData(); fd.append('id', od.dataset.id); fd.append('status', st); b.disabled = true; postForm('/kelola/pesanan/status', fd).then(function (j) { b.disabled = false; od.className = 'od od-' + st; if (j && j.by && !$('.od-by', od)) $('.od-name', od).insertAdjacentHTML('afterend', '<span class="od-by">Ditangani: <b>' + esc(j.by) + '</b> · baru saja</span>'); $('.od-pill', od).textContent = OL[st]; var sk = $('.od-stuck', od); if (sk && st !== 'baru') sk.remove(); $$('[data-st]', od).forEach(function (x) { x.hidden = x.dataset.st === st; }); }); }; });
  $$('.od-wa').forEach(function (a) { a.addEventListener('click', function () { var od = a.closest('.od'); if (od.classList.contains('od-baru')) { var b = $('[data-st="diproses"]', od); if (b) b.click(); } }); });

  var ib = $('#impbtn'); if (ib) ib.onclick = function () { ib.disabled = true; $('#implog').textContent = 'Mengimpor… (bisa 1–2 menit)'; post('/kelola/impor', { src: $('#impsrc').value }).then(function (j) { ib.disabled = false; $('#implog').textContent = j.ok ? j.log.join('\n') : j.msg; }).catch(function () { ib.disabled = false; $('#implog').textContent = 'Gagal (koneksi/waktu habis). Coba lagi.'; }); };

  /* ---------- Tampilan (editor beranda bertingkat) ---------- */
  var df = $('#dform');
  if (df) {
    var HOME = JSON.parse(df.dataset.home), COLORS = JSON.parse(df.dataset.colors), PRODS = JSON.parse(df.dataset.products), ICONS = JSON.parse(df.dataset.icons).concat(['halal']), EXTRA = JSON.parse(df.dataset.extra), colOut = {};
    var SEC = { visible: 'Tampilkan / sembunyikan bagian beranda', articles: 'Artikel di beranda', hero: 'Bagian pembuka (paling atas)', banners: 'Banner geser (ukuran 1200×600)', trust: 'Pita kepercayaan', intro: 'Judul toko & rating Google', pick: '"Buat siapa?" (kartu pilihan)', gift: 'Kirim sebagai hadiah', b2b: 'Strip pesanan acara', best: 'Best Seller (produk bertanda Pilihan)', kat: 'Belanja per kategori', grid: 'Daftar produk', story: 'Cerita', reviews: 'Ulasan pelanggan (asli)', steps: 'Cara pesan (3 langkah)', metode: 'Metode pemesanan + Delivery order', do: 'Delivery order (isi)', markets: 'Marketplace', tentang: 'Tentang kami', lokasi: 'Lokasi toko', faq: 'Tanya jawab', end: 'Penutup', sosmed: 'Media sosial' };
    var LBL = { eyebrow: 'Judul kecil', title: 'Judul', sub: 'Kalimat', cta: 'Tombol', cta_link: 'Tautan tombol', cta2: 'Tombol kedua', chip_label: 'Label pita kecil', chip_text: 'Teks pita kecil', chip_link: 'Tautan pita kecil', line_title: 'Baris khusus: judul', line_text: 'Baris khusus: teks', line_link: 'Baris khusus: tautan', image: 'Gambar', button: 'Tombol', link: 'Tautan', alt: 'Keterangan gambar', icon: 'Ikon', text: 'Teks', desc: 'Keterangan', options: 'Pilihan produk', product: 'Produk', variant: 'Ukuran', label: 'Nama tampil', cards: 'Kartu', rating: 'Nilai rating', rating_text: 'Teks rating', rating_link: 'Tautan Google Maps', show: 'Tampilkan', shelf_show: 'Tampilkan kotak umur simpan', shelf_eyebrow: 'Umur simpan: judul kecil', shelf_title: 'Umur simpan: judul', shelf_badges: 'Umur simpan: label', shelf_text: 'Umur simpan: kalimat', shelf_items: 'Umur simpan: daftar', shelf_note: 'Umur simpan: catatan', n: 'Angka', unit: 'Satuan', steps: 'Langkah', link_text: 'Teks tautan', caption: 'Keterangan foto', trust: 'Poin', more_text: 'Tombol selengkapnya', more_link: 'Tautan selengkapnya', sources: 'Sumber rating', score: 'Nilai', name: 'Nama', count: 'Jumlah ulasan', items: 'Daftar', source: 'Sumber', all_text: 'Teks tautan semua ulasan', all_link: 'Tautan semua ulasan', intro: 'Pembuka', footer: 'Penutup', market_text: 'Teks marketplace', note: 'Catatan kecil (kosongkan kalau tidak perlu)', badges: 'Label kecil', n: 'Angka', unit: 'Satuan', yt: 'Link YouTube', videos: 'Daftar video', score: 'Nilai rating', limit: 'Jumlah produk di beranda', more_text: 'Tulisan tombol di bawah daftar', note_link: 'Tautan catatan' };
    var LONG = /^(sub|desc|text|intro|shelf_text|footer)$/;
    LBL.deco_left = 'Gambar hiasan kiri'; LBL.chip_show = 'Tampilkan pita kecil (promo/kampanye) di atas judul'; LBL.line_show = 'Tampilkan baris kampanye di bawah tombol (mis. 5 Abad Jakarta)'; LBL.deco_right = 'Gambar hiasan kanan'; LBL.ornament = 'Ornamen kecil di atas';
    var HINT = {
      chip_label: 'Pita kecil di atas judul (mis. "Baru" / "Promo"). Kosongkan kalau tidak dipakai.', chip_text: 'Isi pita kecil, mis. "Hantaran Lebaran sudah bisa dipesan". Kosongkan = pita tidak muncul.', chip_link: 'Halaman tujuan saat pita diklik, mis. /produk/dodol-betawi-hantaran.',
      eyebrow: 'Tulisan kecil berhuruf kapital di atas judul.', title: 'Judul utama bagian ini.', sub: 'Kalimat penjelas di bawah judul (1–2 kalimat).', desc: 'Kalimat penjelas singkat.', text: 'Tulis biasa saja. Tekan Enter 2x untuk paragraf baru. Apit kata dengan **bintang dua** supaya tebal.', intro: 'Tulis biasa. Apit kata dengan **bintang dua** supaya tebal.', steps: '',
      cta: 'Tulisan tombol utama.', cta_link: 'Pilih ke mana tombol mengarah: bagian di beranda, kategori, produk, atau halaman.', cta2: 'Tulisan tombol kedua (otomatis membuka WhatsApp toko).',
      line_title: 'Baris khusus di bawah tombol, mis. tema kampanye. Kosongkan kalau tidak dipakai.', line_text: 'Teks pendek di sebelah judul baris khusus.', line_link: 'Tujuan saat baris khusus diklik.',
      deco_left: 'Mis. ondel-ondel laki-laki. Kosongkan supaya tidak tampil.', deco_right: 'Mis. ondel-ondel perempuan. Kosongkan supaya tidak tampil.', ornament: 'Hiasan kecil di puncak lengkung. Kosongkan supaya tidak tampil.',
      button: 'Tulisan tombol di banner.', link: 'Halaman tujuan saat diklik.', alt: 'Keterangan gambar untuk Google & tunanetra (tidak terlihat).', product: 'Foto produk ini yang dipakai.', variant: 'Ukuran yang harganya ditampilkan.', label: 'Nama yang tampil (boleh beda dari nama produk).',
      icon: 'Pilih ikon kecil.', rating: 'Nilai rating Google, mis. 5,0. Kosongkan untuk menyembunyikan.', rating_text: 'Mis. "dari 3 ulasan Google".', rating_link: 'Link Google Maps toko.',
      yt: 'Tempel link video YouTube, mis. https://www.youtube.com/watch?v=… atau https://youtu.be/…', more_link: 'Tujuan tombol (mis. channel YouTube). Kosongkan untuk menyembunyikan tombol.', limit: 'Berapa produk yang tampil di beranda. 0 = semua.', more_text: 'Tombol ke halaman semua produk. Kosongkan untuk menyembunyikan.', note: 'Baris kecil keterangan. Kosongkan kalau tidak perlu.', note_link: 'Tujuan saat catatan diklik.', link_text: 'Tulisan tautan.', caption: 'Keterangan di bawah foto.', more_text: 'Tulisan tombol "selengkapnya".', more_link: 'Tujuan tombol selengkapnya.'
    };
    var TPL = { videos: { yt: '', title: '' }, banners: { image: '', eyebrow: '', title: '', text: '', button: '', link: '/produk', product: '', alt: '' }, trust: { icon: 'award', title: '', sub: '', image: '' }, cards: { icon: 'home', title: '', desc: '', image: '', options: [] }, options: { product: '', variant: '', label: '', sub: '' }, shelf_items: { n: '1', unit: 'bulan', label: '' }, sources: { score: '5,0', name: 'Google Maps', count: '', link: '', link_text: 'Lihat ulasan ›' }, shelf_badges: '', steps: '' };
    function itemTpl(key, arr) { if (TPL.hasOwnProperty(key)) return JSON.parse(JSON.stringify(TPL[key])); if (arr.length) { var f = JSON.parse(JSON.stringify(arr[0])); if (typeof f === 'string') return ''; Object.keys(f).forEach(function (k) { f[k] = Array.isArray(f[k]) ? [] : (typeof f[k] === 'object' ? f[k] : ''); }); return f; } return ''; }
    function field(obj, key, host, parentKey) {
      var v = obj[key], lab = document.createElement('label');
      if (Array.isArray(v)) {
        var fs = document.createElement('fieldset'); fs.innerHTML = '<legend>' + esc(LBL[key] || key) + '</legend>' + (key === 'steps' && parentKey === 'gift' ? '<small class="hint">Satu langkah per kotak. Apit kata dengan **bintang dua** supaya tebal.</small>' : '') + (key === 'banners' ? '<small class="hint">Urutan kotak = urutan banner. Pakai ↑↓ untuk menggeser, Hapus untuk membuang.</small>' : ''); host.appendChild(fs);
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
      var hint = HINT[key] ? '<small class="hint">' + esc(HINT[key]) + '</small>' : '';
      if (hint) lab.insertAdjacentHTML('beforeend', hint);
      if (key === 'image' || key === 'deco_left' || key === 'deco_right' || key === 'ornament') { if (key === 'image' && parentKey === 'banners') lab.insertAdjacentHTML('beforeend', '<small class="hint">Kalau diisi, banner pakai gambar ini saja (ukuran 1200×600). Kosongkan untuk banner otomatis dari judul + foto produk.</small>'); host.appendChild(lab); host.appendChild(imageField(v, function (nv) { obj[key] = nv; setDirty(true); }, key === 'image' && parentKey === 'banners' ? 2400 : 1200)); return; }
      if (/^(cta_link|link|more_link|chip_link|line_link|note_link)$/.test(key)) { host.appendChild(lab); lab.appendChild(linkField(v, function (nv) { obj[key] = nv; setDirty(true); })); return; }
      if (key === 'icon') { var ISV = JSON.parse(df.dataset.iconsvg || '{}'); ISV.halal = '<img src="/assets/logo-halal-indonesia.png" style="height:24px" alt="">'; var IN = { gift: 'Kado', chat: 'Chat', award: 'Penghargaan', delivery: 'Antar', box: 'Kotak', fresh: 'Segar', home: 'Rumah', briefcase: 'Kantor', hourglass: 'Waktu', check: 'Centang', boxes: 'Banyak kotak', medal: 'Medali', shield: 'Perisai', bowl: 'Masak', flame: 'Api / kayu bakar', star: 'Bintang', heart: 'Hati', phone: 'Telepon', cart: 'Keranjang', pin: 'Lokasi', truck: 'Truk', clock: 'Jam', bike: 'Motor', map: 'Peta', shieldcheck: 'Terjamin', halal: 'Logo Halal Indonesia', wa: 'WhatsApp' };
        var cur = document.createElement('button'); cur.type = 'button'; cur.className = 'icp-cur'; var paint = function (n) { cur.innerHTML = (ISV[n] || '') + '<span>' + esc(IN[n] || n) + '</span><em>Ganti ikon ▾</em>'; }; paint(v);
        var pk = document.createElement('div'); pk.className = 'icp'; pk.hidden = true; cur.onclick = function () { pk.hidden = !pk.hidden; }; Object.keys(IN).forEach(function (n) { if (!ISV[n]) return; var b = document.createElement('button'); b.type = 'button'; b.title = IN[n]; b.className = n === v ? 'on' : ''; b.innerHTML = ISV[n] + '<span>' + IN[n] + '</span>'; b.onclick = function () { obj[key] = n; setDirty(true); $$('button', pk).forEach(function (x) { x.classList.remove('on'); }); b.classList.add('on'); paint(n); pk.hidden = true; }; pk.appendChild(b); }); lab.appendChild(cur); lab.appendChild(pk); host.appendChild(lab); return; }
      else if (key === 'product') { inp = document.createElement('select'); [{ slug: '', name: '— tidak ada —' }].concat(PRODS).forEach(function (p) { var o = document.createElement('option'); o.value = p.slug; o.textContent = p.name; inp.appendChild(o); }); inp.value = v; }
      else if (key === 'variant') { inp = document.createElement('input'); inp.setAttribute('list', 'tb-variants'); inp.value = v; }
      else if (LONG.test(key) && !(parentKey === 'trust' || parentKey === 'steps')) { inp = document.createElement('textarea'); inp.rows = 2; inp.value = v; }
      else { inp = document.createElement('input'); inp.value = v; }
      inp.oninput = inp.onchange = function () { obj[key] = inp.value; };
      lab.appendChild(inp); host.appendChild(lab);
    }
    var LINKS = JSON.parse(df.dataset.links || '[]');
    function toPlain(s) { s = String(s || ''); if (!/<(p|br|strong|b|em|i)\b/i.test(s)) return s; s = s.replace(/<br\s*\/?>/gi, '\n').replace(/<\/p>\s*/gi, '\n\n').replace(/<\/?(strong|b)>/gi, '**').replace(/<[^>]+>/g, ''); var t = document.createElement('textarea'); t.innerHTML = s; return t.value.trim(); }
    if (HOME.story) HOME.story.text = toPlain(HOME.story.text);
    if (HOME.do) HOME.do.intro = toPlain(HOME.do.intro);
    if (HOME.gift && HOME.gift.steps) HOME.gift.steps = HOME.gift.steps.map(toPlain);
    function linkField(val, onchange) {
      var w = document.createElement('div'); w.className = 'lnk'; var sel = document.createElement('select'), inp = document.createElement('input'); inp.placeholder = 'Ketik alamat, mis. /produk/dodol-betawi-hantaran atau https://…';
      var groups = {}; LINKS.forEach(function (l) { if (!groups[l[0]]) { groups[l[0]] = document.createElement('optgroup'); groups[l[0]].label = l[0]; sel.appendChild(groups[l[0]]); } var o = document.createElement('option'); o.value = l[2]; o.textContent = l[1]; groups[l[0]].appendChild(o); });
      var oth = document.createElement('option'); oth.value = '__lain'; oth.textContent = 'Alamat lain (ketik sendiri)…'; sel.appendChild(oth);
      var known = LINKS.some(function (l) { return l[2] === val; });
      if (known) { sel.value = val; inp.hidden = true; } else if (val) { sel.value = '__lain'; inp.value = val; } else { sel.value = '__lain'; }
      sel.onchange = function () { if (sel.value === '__lain') { inp.hidden = false; inp.focus(); onchange(inp.value); } else { inp.hidden = true; onchange(sel.value); } };
      inp.oninput = function () { onchange(inp.value); };
      w.appendChild(sel); w.appendChild(inp); return w;
    }
    var D = $('#design');
    var dl = document.createElement('datalist'); dl.id = 'tb-variants'; var seen = {}; PRODS.forEach(function (p) { p.variants.forEach(function (n) { if (!seen[n]) { seen[n] = 1; var o = document.createElement('option'); o.value = n; dl.appendChild(o); } }); }); D.appendChild(dl);
    var SECS = JSON.parse(df.dataset.sections), ORDER = JSON.parse(df.dataset.order);
    var MAP = { hero: ['hero'], banners: ['banners'], trust: ['trust'], intro: ['intro'], pick: ['pick'], shelf: ['shelf'], gift: ['gift'], b2b: ['b2b'], best: ['best'], kat: ['kat'], grid: ['grid'], articles: [], story: ['story', 'reviews'], steps: ['steps', 'metode', 'do'], markets: ['markets'], testi: ['testi'], video: ['video'], tentang: ['tentang'], lokasi: ['lokasi'], faq: ['faq'], end: ['end'], sosmed: ['sosmed', 'footer'] };
    var NOTE = { hero: 'Judul besar, kalimat, tombol, dan ornamen di bagian paling atas.', banners: 'Upload gambar 1200×600, atau isi judul + pilih produk untuk banner otomatis.', best: 'Produk yang tampil = produk yang dicentang "Pilihan" di menu Produk.', kat: 'Daftar kategori & fotonya diatur di menu Kategori.', grid: 'Daftar produk diatur di menu Produk.', articles: 'Isi artikel diatur di menu Halaman → Artikel. Di sini cukup tampil/sembunyi & urutan.', story: 'Cerita singkat brand + ulasan pelanggan asli.', steps: 'Teks "Metode Pemesanan" diatur di menu Pengaturan.', markets: 'Tautan Shopee/Tokopedia/TikTok diatur di Pengaturan → Media sosial.', tentang: 'Isi teks & keunggulan diatur di Pengaturan → Tentang kami.', testi: 'Kotak rating pembeli (seperti di oleholehjakarta.com). Isi hanya dengan rating asli.', video: 'Video YouTube. Tempel link YouTube-nya saja, tidak perlu kode.', lokasi: 'Alamat & titik peta diatur di Pengaturan → Toko & titik kirim.', faq: 'Daftar pertanyaan diatur di menu Pengaturan.', sosmed: 'Ikon media sosial + catatan kecil di footer. Tautan akun diatur di Pengaturan → Media sosial; alamat, jam buka & pembayaran ikut Pengaturan.', shelf: 'Kotak coklat "Tanpa Pengawet, Tetap Aman Dikirim Jauh" berisi lama simpan tiap produk.', intro: 'Judul utama toko (penting untuk Google) + rating.' };
    var SUB = { story: [['reviews', 'Tampilkan ulasan pelanggan']], steps: [['metode', 'Tampilkan Metode Pemesanan + Delivery Order']] };
    HOME.visible = HOME.visible || {};
    D.insertAdjacentHTML('beforeend', '<div class="tb-builder"><div class="tb-side"><div class="tb-tabs"><button type="button" class="on" data-t="sec">Urutan & isi bagian</button><button type="button" data-t="warna">Warna & logo</button></div><div class="tb-help">① Klik nama bagian untuk edit isinya &nbsp;② Saklar = tampil/sembunyi &nbsp;③ Seret <b>⠿</b> atau pakai panah untuk ubah urutan. Saklar & urutan langsung tersimpan.</div><div id="tb-list"></div><div id="tb-warna" hidden></div></div><div class="tb-prev"><div class="tb-prev-bar"><b>Pratinjau langsung</b><span class="sp"></span><button type="button" class="on" data-w="pc">Komputer</button><button type="button" data-w="hp">HP</button><a href="/" target="_blank" class="btn s ghost">Buka ↗</a></div><div class="tb-frame"><iframe id="tb-frame" src="/?pv=1" title="Pratinjau beranda"></iframe></div></div></div>');
    var list = $('#tb-list'), frame = $('#tb-frame'), active = null, dirty = false;
    function setDirty(v) { dirty = v; var b = $('#tb-dirty'); if (b) b.hidden = !v; }
    df.addEventListener('input', function () { setDirty(true); }); df.addEventListener('change', function (e) { if (!e.target.closest('.sc-hd')) setDirty(true); });
    window.addEventListener('beforeunload', function (e) { if (dirty) { e.preventDefault(); e.returnValue = ''; } });
    function goto(k) { try { var d = frame.contentDocument, a = d && d.getElementById('sec-' + k); if (a) { var y = a.getBoundingClientRect().top + frame.contentWindow.scrollY - 90; frame.contentWindow.scrollTo({ top: y, behavior: 'smooth' }); var nx = a.nextElementSibling; if (nx) { nx.style.transition = 'box-shadow .3s'; nx.style.boxShadow = '0 0 0 3px #CFA040'; setTimeout(function () { nx.style.boxShadow = ''; }, 1400); } return true; } } catch (x) { } return false; }
    frame.addEventListener('load', function () { if (active) setTimeout(function () { goto(active); }, 150); });
    function reloadFrame() { try { frame.contentWindow.location.reload(); } catch (x) { frame.src = '/?pv=' + Date.now(); } }
    function save(quiet) { HOME.order = ORDER.slice(); var body = Object.assign({ home: HOME }, colOut); msg('Menyimpan…', true); return post('/kelola/tampilan', body).then(function (j) { msg(j.ok ? 'Tersimpan ✓' : 'Gagal menyimpan', j.ok); if (j.ok) { setDirty(false); reloadFrame(); } return j; }); }
    function render() {
      list.innerHTML = '';
      ORDER.forEach(function (k, idx) {
        var on = HOME.visible[k] !== '0';
        var c = document.createElement('div'); c.className = 'sc' + (on ? '' : ' off') + (active === k ? ' open' : ''); c.dataset.k = k;
        c.innerHTML = '<div class="sc-hd"><span class="sc-h" draggable="true" title="Seret untuk pindah urutan">⠿</span><span class="sc-n">' + (idx + 1) + '</span><span class="sc-t"><b>' + esc(SECS[k] || k) + '</b><small>' + esc(on ? (NOTE[k] || '') : 'Disembunyikan dari beranda') + '</small></span><span class="sc-ar"><button type="button" data-a="u" title="Naik">↑</button><button type="button" data-a="d" title="Turun">↓</button></span><label class="sw" title="Tampil / sembunyi"><input type="checkbox"' + (on ? ' checked' : '') + '><i></i></label></div><div class="sc-bd"></div>';
        list.appendChild(c);
        var hd = $('.sc-hd', c), bd = $('.sc-bd', c);
        $('input', hd).onchange = function () { HOME.visible[k] = this.checked ? '1' : '0'; active = k; render(); save(); };
        $('.sc-ar', hd).onclick = function (e) { var a = e.target.dataset.a; if (!a) return; e.stopPropagation(); var i = ORDER.indexOf(k), j = a === 'u' ? i - 1 : i + 1; if (j < 0 || j >= ORDER.length) return; ORDER.splice(j, 0, ORDER.splice(i, 1)[0]); active = k; render(); save(); };
        hd.onclick = function (e) { if (e.target.closest('.sw') || e.target.closest('.sc-ar') || e.target.closest('.sc-h')) return; active = active === k ? null : k; render(); if (active && !goto(k) && HOME.visible[k] === '0') msg('Bagian ini sedang disembunyikan, jadi tidak terlihat di pratinjau.', false); };
        var hdl = $('.sc-h', hd);
        hdl.addEventListener('dragstart', function (e) { e.dataTransfer.effectAllowed = 'move'; e.dataTransfer.setData('text/plain', k); c.classList.add('drag'); });
        hdl.addEventListener('dragend', function () { c.classList.remove('drag'); });
        c.addEventListener('dragover', function (e) { e.preventDefault(); c.classList.add('over'); });
        c.addEventListener('dragleave', function () { c.classList.remove('over'); });
        c.addEventListener('drop', function (e) { e.preventDefault(); c.classList.remove('over'); var from = e.dataTransfer.getData('text/plain'); if (!from || from === k) return; var i = ORDER.indexOf(from); ORDER.splice(i, 1); ORDER.splice(ORDER.indexOf(k), 0, from); active = from; render(); save(); });
        if (active === k) {
          var GO = { tentang: ['/kelola/pengaturan#tentang', 'Edit isi Tentang Kami'], faq: ['/kelola/pengaturan#faq', 'Edit daftar pertanyaan'], steps: ['/kelola/pengaturan#metode', 'Edit Metode Pemesanan'], markets: ['/kelola/pengaturan#sosmed', 'Edit tautan marketplace'], sosmed: ['/kelola/pengaturan#sosmed', 'Edit tautan media sosial'], lokasi: ['/kelola/pengaturan#lokasi', 'Edit alamat & peta'], best: ['/kelola/produk', 'Pilih produk Best Seller'], grid: ['/kelola/produk', 'Kelola produk'], kat: ['/kelola/kategori', 'Kelola kategori'], articles: ['/kelola/halaman', 'Kelola artikel'], intro: ['/kelola/pengaturan#seo', 'Judul di Google (SEO)'] };
          var GO2 = { sosmed: ['/kelola/pengaturan#toko', 'Edit jam buka & logo'], steps: ['/kelola/pengaturan#ongkir', 'Edit ongkir'] };
          if (NOTE[k]) bd.insertAdjacentHTML('beforeend', '<div class="sc-note">' + esc(NOTE[k]) + (GO[k] ? '<div class="sc-go"><a class="btn s" href="' + GO[k][0] + '" target="_blank">' + esc(GO[k][1]) + ' ↗</a>' + (GO2[k] ? '<a class="btn s ghost" href="' + GO2[k][0] + '" target="_blank">' + esc(GO2[k][1]) + ' ↗</a>' : '') + '</div>' : '') + '</div>');
          (SUB[k] || []).forEach(function (s) { var l = document.createElement('label'); l.className = 'chk'; l.innerHTML = '<input type="checkbox"' + (HOME.visible[s[0]] !== '0' ? ' checked' : '') + '> ' + esc(s[1]); $('input', l).onchange = function () { HOME.visible[s[0]] = this.checked ? '1' : '0'; setDirty(true); }; bd.appendChild(l); });
          MAP[k].forEach(function (ck) { if (HOME[ck] === undefined) return; if (MAP[k].length > 1) { var h = document.createElement('div'); h.className = 'sc-sub'; h.textContent = ({ footer: 'Footer (catatan kecil di bawah)', reviews: 'Ulasan pelanggan', metode: 'Metode pemesanan', do: 'Delivery order', story: 'Cerita', steps: 'Cara pesan (3 langkah)', sosmed: 'Media sosial' }[ck] || SECS[ck] || ck); bd.appendChild(h); }
            if (Array.isArray(HOME[ck])) field(HOME, ck, bd, ''); else Object.keys(HOME[ck]).forEach(function (kk) { field(HOME[ck], kk, bd, ck); }); });
          if (!MAP[k].length) bd.insertAdjacentHTML('beforeend', '<p class="muted">' + esc(NOTE[k] || '') + '</p>');
          var sv = document.createElement('div'); sv.className = 'sc-save'; sv.innerHTML = '<button class="btn">Simpan & lihat hasil</button>'; bd.appendChild(sv);
        }
      });
    }
    render();
    // Tab warna
    var W = $('#tb-warna'); var fc = document.createElement('fieldset'); fc.innerHTML = '<legend>Warna</legend><div class="cols"></div>'; W.appendChild(fc);
    COLORS.forEach(function (c) { var l = document.createElement('label'); l.textContent = c[1]; var i = document.createElement('input'); i.type = 'color'; i.value = c[2] || '#000000'; i.oninput = function () { colOut[c[0]] = i.value; try { frame.contentDocument.documentElement.style.setProperty({ color_button: '--btn', color_button_hover: '--btn-h', color_button_text: '--btn-t', color_primary: '--mn-red', color_primary_dark: '--mn-deep', color_accent: '--mn-gold', color_gold: '--mn-gold2', color_gold_dark: '--mn-gold3', color_star: '--mn-star', color_dark: '--mn-brown', color_soft: '--mn-cream', color_line: '--mn-line', color_bg: '--mn-bg', color_bg2: '--mn-bg2' }[c[0]], i.value); } catch (x) { } setDirty(true); }; l.appendChild(i); $('.cols', fc).appendChild(l); });
    var fl = document.createElement('fieldset'); fl.innerHTML = '<legend>Logo & gambar</legend>'; W.appendChild(fl);
    var lf = document.createElement('label'); lf.textContent = 'Logo footer (versi terang, opsional)'; fl.appendChild(lf); fl.appendChild(imageField(EXTRA.logo_footer, function (v) { colOut.logo_footer = v; setDirty(true); }, 800));
    var og = document.createElement('label'); og.textContent = 'Gambar saat link dibagikan (WhatsApp/Facebook, 1200×630)'; fl.appendChild(og); fl.appendChild(imageField(EXTRA.og_image, function (v) { colOut.og_image = v; setDirty(true); }, 1200));
    var hl = document.createElement('label'); hl.className = 'chk'; hl.innerHTML = '<input type="checkbox"' + (EXTRA.halal_badge === '1' ? ' checked' : '') + '> Tampilkan label "Halal Certified" di kartu produk'; $('input', hl).onchange = function () { colOut.halal_badge = this.checked ? '1' : '0'; setDirty(true); }; fl.appendChild(hl);
    var fg = document.createElement('fieldset'); fg.innerHTML = '<legend>Gaya tampilan</legend>'; W.appendChild(fg);
    [['base_css', 'Dasar tampilan', [['theme', 'Standar (warna ikut pilihan di atas)'], ['jakarta', 'Asli oleholehjakarta.com (persis)']]], ['skin', 'Kulit merek', [['dodol', 'Dodol Betawi Jakarta (krem-coklat, tombol kuning)'], ['none', 'Tanpa kulit (polos sesuai dasar)']]], ['icon_style', 'Gaya ikon', [['line', 'Garis tipis seragam'], ['jakarta', 'Ikon asli oleholehjakarta.com']]], ['font_display', 'Huruf judul', [['', 'Bawaan'], ['Philosopher', 'Philosopher (MPOK NINI)'], ['Playfair Display', 'Playfair Display (Dodol)']]], ['night_mode', 'Mode malam untuk pengunjung', [['off', 'Mati (selalu terang)'], ['auto', 'Ikut pengaturan HP/laptop pengunjung'], ['toggle', 'Tombol ☾ di web (awalnya ikut HP pengunjung)']]]].forEach(function (o) { var l = document.createElement('label'); l.textContent = o[1]; var s = document.createElement('select'); o[2].forEach(function (x) { var op = document.createElement('option'); op.value = x[0]; op.textContent = x[1]; s.appendChild(op); }); s.value = EXTRA[o[0]] || o[2][0][0]; s.onchange = function () { colOut[o[0]] = s.value; setDirty(true); }; l.appendChild(s); fg.appendChild(l); });
    W.insertAdjacentHTML('beforeend', '<p class="muted">Warna langsung terlihat di pratinjau saat digeser. Tekan Simpan supaya permanen. Logo utama & favicon ada di Pengaturan → Identitas toko.</p>');
    $('.tb-tabs').onclick = function (e) { var t = e.target.dataset.t; if (!t) return; $$('.tb-tabs button').forEach(function (b) { b.classList.toggle('on', b.dataset.t === t); }); list.hidden = t !== 'sec'; W.hidden = t !== 'warna'; $('.tb-help').hidden = t !== 'sec'; };
    $('.tb-prev-bar').onclick = function (e) { var w = e.target.dataset.w; if (!w) return; $$('.tb-prev-bar [data-w]').forEach(function (b) { b.classList.toggle('on', b.dataset.w === w); }); $('.tb-frame').classList.toggle('hp', w === 'hp'); };
    $('.a-save').insertAdjacentHTML('beforeend', '<span id="tb-dirty" class="tb-dirty" hidden>● Ada perubahan belum disimpan</span>');
    df.onsubmit = function (e) { e.preventDefault(); save(); };
    document.addEventListener('keydown', function (e) { if ((e.ctrlKey || e.metaKey) && e.key === 's') { e.preventDefault(); save(); } });
    $('#dreset').onclick = function () { if (confirm('Kembalikan semua isi beranda ke bawaan? Warna tidak berubah.')) post('/kelola/tampilan', { reset: 1 }).then(function () { dirty = false; location.reload(); }); };
  }

  /* ---------- Pengaturan ---------- */
  var sf = $('#sform');
  if (sf) {
    var S = JSON.parse(sf.dataset.s || '{}'), out = {};
    if ((!S.why_items || S.why_items === '[]') && S.features) S.why_items = S.features;
    function J(k, d) { try { var v = JSON.parse(S[k] || ''); return v == null ? d : v; } catch (e) { return d; } }
    var SECTIONS = [
      ['Status web', 'tayang', [['site_mode', 'Status', 'select', [['private', 'Belum tayang (hanya admin, tidak diindeks Google)'], ['public', 'TAYANG untuk umum'], ['standby', 'SIAGA: alihkan pengunjung ke web utama (atur di Cadangan & Aktivasi)']]], ['site_url', 'Alamat web utama (untuk Google)', 'text', 'https://www.dodolbetawijakarta.com']]],
      ['Identitas toko', 'toko', [['store_name', 'Nama toko'], ['halal_id', 'Nomor sertifikat Halal Indonesia (tampil di footer & halaman produk)'], ['tagline', 'Kalimat pendek di atas judul beranda'], ['company', 'Nama perusahaan (footer)'], ['logo', 'Logo', 'image', 800], ['favicon', 'Ikon tab (favicon, persegi)', 'image', 256], ['wa', 'Nomor WhatsApp (format 62…)'], ['email', 'Email'], ['city', 'Kota'], ['hours_open', 'Jam buka', 'time'], ['hours_close', 'Jam tutup', 'time'], ['hours_note', 'Catatan jam buka'], ['footer_text', 'Teks singkat di footer', 'textarea']]],
      ['Halaman produk', 'produkpage', [['brand_prefix', 'Merek kecil di atas nama produk (mis. Bang Den). Kosongkan untuk menyembunyikan.'], ['why_show', 'Tampilkan daftar "Kenapa …?" di halaman produk', 'toggle'], ['why_title', 'Judul daftar'], ['why_items', 'Isi daftar (satu poin per baris)', 'lines']]],
      ['Tentang kami', 'tentang', [['story_text', 'Isi Tentang Kami', 'html'], ['features', 'Poin keunggulan (satu per baris)', 'lines'], ['slogan', 'Slogan (tampil di bawah Tentang Kami)']]],
      ['Metode pemesanan', 'metode', [['order_steps', 'Metode pemesanan (tampil di beranda & halaman produk)', 'html']]],
      ['Tanya jawab', 'faq', [['faq', 'Daftar pertanyaan', 'list', [['q', 'Pertanyaan'], ['a', 'Jawaban', 'textarea']]]]],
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
    var GROUPS = [['Umum', ['tayang', 'toko']], ['Toko & pesanan', ['lokasi', 'ongkir', 'bayar', 'khusus']], ['Isi web', ['produkpage', 'tentang', 'metode', 'faq', 'sosmed']], ['Google & iklan', ['seo', 'verifikasi', 'google', 'pixel', 'kodelain']], ['Lainnya', ['impor']]];
    var DESC = { tayang: 'Atur apakah web sudah bisa dilihat umum & diindeks Google.', toko: 'Nama, logo, WhatsApp, email, dan jam buka.', lokasi: 'Alamat toko & titik peta (dipakai untuk hitung ongkir dan footer).', ongkir: 'Cara kirim yang tersedia dan tarif ongkir.', bayar: 'Pilihan pembayaran yang tampil di checkout & footer.', khusus: 'Aturan pesanan khusus seperti Kualian.', produkpage: 'Merek di judul produk dan daftar keunggulan "Kenapa …?" (seperti "Kenapa MPOK NINI?" di oleholehjakarta.com).', tentang: 'Isi bagian "Tentang Kami" di beranda.', metode: 'Isi kotak "Metode Pemesanan" di beranda & halaman produk.', faq: 'Pertanyaan yang tampil di bagian Tanya Jawab (juga dibaca Google).', sosmed: 'Tautan akun media sosial & marketplace.', seo: 'Judul & deskripsi beranda di hasil pencarian Google.', verifikasi: 'Kode verifikasi Search Console, Merchant Center, Bing, Meta.', google: 'Google Analytics, Google Ads, Tag Manager.', pixel: 'Pixel iklan Meta & TikTok.', kodelain: 'Kode tambahan dari pihak lain.', impor: 'Salin ulang isi dari web Blogger lama.' };
    (function () {
      var imp = document.querySelector('#impbtn') && document.querySelector('#impbtn').closest('.a-form');
      if (imp) { var fi = document.createElement('fieldset'); fi.id = 'impor'; fi.innerHTML = '<legend>Impor dari web lama</legend>'; imp.classList.remove('a-form'); fi.appendChild(imp); host.appendChild(fi); }
      var lay = document.createElement('div'); lay.className = 'st-layout'; host.parentNode.insertBefore(lay, host);
      var nv = document.createElement('nav'); nv.className = 'st-nav'; lay.appendChild(nv); lay.appendChild(host);
      var names = {}; $$('fieldset', host).forEach(function (f) { if (f.id) { var lg = f.querySelector('legend'); names[f.id] = lg ? lg.textContent : f.id; if (DESC[f.id] && lg) lg.insertAdjacentHTML('afterend', '<p class="st-desc">' + esc(DESC[f.id]) + '</p>'); } });
      GROUPS.forEach(function (g) { nv.insertAdjacentHTML('beforeend', '<b>' + esc(g[0]) + '</b>'); g[1].forEach(function (id) { if (names[id]) nv.insertAdjacentHTML('beforeend', '<a href="#' + id + '" data-id="' + id + '">' + esc(names[id]) + '</a>'); }); });
      function show(id) { if (!names[id]) id = 'tayang'; $$('fieldset', host).forEach(function (f) { if (f.parentNode === host) f.hidden = f.id !== id; }); $$('a', nv).forEach(function (a) { a.classList.toggle('on', a.dataset.id === id); }); var sv = sf.querySelector('.a-save'); if (sv) sv.hidden = id === 'impor'; }
      nv.onclick = function (e) { var a = e.target.closest('a'); if (!a) return; e.preventDefault(); history.replaceState(null, '', '#' + a.dataset.id); show(a.dataset.id); window.scrollTo(0, 0); };
      window.addEventListener('hashchange', function () { show(location.hash.slice(1)); });
      show(location.hash.slice(1));
    })();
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
