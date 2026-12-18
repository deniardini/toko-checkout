<?php
/* Dashboard Produk & Artikel — mengelola isi web cadangan tanpa Blogger. */
require_once __DIR__ . '/overlay.php';

function cms_route($p) {
  if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_ok() && !(isset($_SERVER['HTTP_X_CSRF']) && hash_equals(csrf(), $_SERVER['HTTP_X_CSRF']))) { http_response_code(400); json_out(array('ok' => false, 'msg' => 'Sesi kedaluwarsa, muat ulang halaman.')); return; }
    if ($p === '/unggah') { cms_upload(); return; }
    if ($p === '/produk/simpan') { cms_save(); return; }
    if ($p === '/produk/hapus') { cms_delete(); return; }
    if ($p === '/produk/pulihkan') { cms_restore(); return; }
    http_response_code(404); return;
  }
  if ($p === '/produk/edit') { cms_edit(); return; }
  cms_list();
}
function json_out($a) { header('Content-Type: application/json; charset=UTF-8'); echo json_encode($a, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES); }
function price_of($html, $k) { return preg_match('~<p>\s*' . $k . '/\s*Rp\s*([\d.]+)\s*</p>~i', $html, $m) ? (int)str_replace('.', '', $m[1]) : null; }
function rp($n) { return $n === null ? '—' : 'Rp' . number_format($n, 0, ',', '.'); }

/* ---------- Daftar ---------- */
function cms_items() {
  $items = array(); $seen = array();
  foreach (ov_rows() as $r) {
    $e0 = base_entry($r['blogger_id'] ?: $r['template_id']);
    $items[] = array('key' => $r['blogger_id'] ? 'b' . $r['blogger_id'] : 'l' . $r['id'], 'title' => $r['title'], 'path' => $r['path'], 'content' => $r['content'], 'labels' => $r['labels'],
      'state' => $r['status'] === 'deleted' ? 'dihapus' : ($r['blogger_id'] ? 'diubah' : ($r['status'] === 'draft' ? 'draf' : 'baru')), 'row' => $r, 'published' => $r['published']);
    if ($r['blogger_id']) $seen[$r['blogger_id']] = 1;
  }
  foreach (base_entries() as $e) { $b = entry_bid($e); if (isset($seen[$b])) continue;
    $items[] = array('key' => 'b' . $b, 'title' => $e['title']['$t'], 'path' => entry_path($e), 'content' => $e['content']['$t'], 'labels' => entry_labels($e), 'state' => 'blogger', 'row' => null, 'published' => $e['published']['$t']); }
  usort($items, function ($a, $b) { return strcmp($b['published'], $a['published']); });
  return $items;
}
function cms_list() {
  $items = cms_items(); $c = csrf(); $q = isset($_GET['q']) ? mb_strtolower(trim($_GET['q'])) : ''; $lab = isset($_GET['label']) ? $_GET['label'] : '';
  page_head('Produk');
  echo '<h1>Produk & artikel</h1><p>Ubahan di sini hanya berlaku di web cadangan. Web utama (Blogger) tidak ikut berubah, dan ubahan ini tidak tertimpa sinkron malam.</p>';
  echo '<form method="get" style="display:flex;gap:8px;flex-wrap:wrap;margin:12px 0"><input type="text" name="q" value="' . h($q) . '" placeholder="Cari nama produk…"><select name="label" style="padding:9px;border:1px solid #d8c9b2;border-radius:8px"><option value="">Semua kategori</option>';
  foreach (all_labels() as $l) echo '<option' . ($l === $lab ? ' selected' : '') . '>' . h($l) . '</option>';
  echo '</select><button class="btn ghost">Saring</button></form>';
  echo '<table><tr><th style="width:64px"></th><th>Nama</th><th>Harga</th><th>Kategori</th><th>Status</th><th style="width:220px">Aksi</th></tr>';
  foreach ($items as $it) {
    if ($q !== '' && mb_strpos(mb_strtolower($it['title']), $q) === false) continue;
    if ($lab !== '' && !in_array($lab, $it['labels'], true)) continue;
    $img = first_img($it['content']); $h = price_of($it['content'], 'Harga'); $isProd = $h !== null;
    $badge = array('blogger' => array('#eef4ee', '#2e6b34', 'Sama dengan Blogger'), 'diubah' => array('#fff4e0', '#8a5a00', 'Diubah di sini'), 'baru' => array('#e8f0fb', '#1f4f8a', 'Baru di sini'), 'draf' => array('#f1f1f1', '#555', 'Draf'), 'dihapus' => array('#fdecea', '#a12a1f', 'Dihapus'));
    $bd = $badge[$it['state']];
    echo '<tr><td>' . ($img ? '<img src="' . h($img) . '" style="width:56px;height:56px;object-fit:cover;border-radius:6px">' : '') . '</td><td><b>' . h($it['title']) . '</b><br><a href="' . h(enc_key($it['path'])) . '?pratinjau=1" target="_blank" style="font-size:12px">lihat</a>' . ($isProd ? '' : ' <span style="font-size:12px;color:#8a6a63">· artikel</span>') . '</td>'
      . '<td>' . ($isProd ? rp($h) : '') . '</td><td style="font-size:13px">' . h(implode(', ', $it['labels'])) . '</td>'
      . '<td><span class="pill" style="background:' . $bd[0] . ';color:' . $bd[1] . '">' . $bd[2] . '</span></td><td>';
    if ($it['state'] !== 'dihapus') echo '<a class="btn" style="padding:6px 10px" href="/_cadangan/produk/edit?k=' . h($it['key']) . '">Ubah</a> ';
    if ($isProd && $it['state'] !== 'dihapus') echo '<a class="btn ghost" style="padding:6px 10px" href="/_cadangan/produk/edit?dup=' . h($it['key']) . '">Duplikat</a> ';
    if ($it['state'] === 'diubah') echo '<form method="post" action="/_cadangan/produk/hapus" style="display:inline" onsubmit="return confirm(\'Sembunyikan produk ini dari web cadangan?\')"><input type="hidden" name="csrf" value="' . h($c) . '"><input type="hidden" name="k" value="' . h($it['key']) . '"><button class="btn ghost" style="padding:6px 10px">Hapus</button></form> ';
    echo '<form method="post" action="/_cadangan/produk/' . ($it['state'] === 'blogger' ? 'hapus' : 'pulihkan') . '" style="display:inline" onsubmit="return confirm(this.dataset.q)" data-q="' . h($it['state'] === 'blogger' ? 'Sembunyikan produk ini dari web cadangan?' : ($it['row'] && !$it['row']['blogger_id'] ? 'Hapus produk baru ini?' : 'Buang ubahan dan kembali ke versi Blogger?')) . '">'
      . '<input type="hidden" name="csrf" value="' . h($c) . '"><input type="hidden" name="k" value="' . h($it['key']) . '"><button class="btn ghost" style="padding:6px 10px">' . ($it['state'] === 'blogger' ? 'Hapus' : ($it['row'] && !$it['row']['blogger_id'] ? 'Hapus' : 'Kembalikan')) . '</button></form>';
    echo '</td></tr>';
  }
  echo '</table>'; page_foot();
}

/* ---------- Editor ---------- */
function cms_load($key) {
  if (!$key) return null;
  if ($key[0] === 'b') { $bid = substr($key, 1); $r = ov_by_bid($bid);
    if ($r && $r['blogger_id']) return array('row' => $r, 'title' => $r['title'], 'content' => $r['content'], 'labels' => $r['labels'], 'desc' => $r['search_desc'], 'path' => $r['path'], 'bid' => $bid, 'tpl' => $bid);
    $e = base_entry($bid); if (!$e) return null;
    return array('row' => null, 'title' => $e['title']['$t'], 'content' => $e['content']['$t'], 'labels' => entry_labels($e), 'desc' => '', 'path' => entry_path($e), 'bid' => $bid, 'tpl' => $bid); }
  if ($key[0] === 'l') { foreach (ov_rows() as $r) if ((string)$r['id'] === substr($key, 1)) return array('row' => $r, 'title' => $r['title'], 'content' => $r['content'], 'labels' => $r['labels'], 'desc' => $r['search_desc'], 'path' => $r['path'], 'bid' => null, 'tpl' => $r['template_id']); }
  return null;
}
function cms_edit() {
  $dup = isset($_GET['dup']) ? $_GET['dup'] : ''; $key = $dup ?: (isset($_GET['k']) ? $_GET['k'] : '');
  $d = cms_load($key); if (!$d) { page_head('Tidak ditemukan'); echo '<p>Produk tidak ditemukan.</p>'; page_foot(); return; }
  if ($dup) { $d['row'] = null; $d['bid'] = null; $d['title'] = $d['title'] . ' (baru)'; $d['path'] = ''; $d['desc'] = ''; }
  $payload = array('key' => $dup ? '' : $key, 'tpl' => $d['tpl'], 'isNew' => (bool)$dup || ($d['row'] && !$d['row']['blogger_id']), 'title' => $d['title'], 'content' => $d['content'], 'labels' => $d['labels'], 'desc' => (string)$d['desc'], 'path' => $d['path'], 'allLabels' => all_labels(), 'csrf' => csrf(), 'status' => $d['row'] ? $d['row']['status'] : 'published');
  page_head($dup ? 'Produk baru' : 'Ubah produk');
  echo '<h1>' . ($dup ? 'Produk baru (dari duplikat)' : 'Ubah: ' . h($d['title'])) . '</h1><div id="ed"></div>';
  echo '<script>window.CJ=' . json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP) . ';</script>';
  echo '<style>.f{margin:14px 0}.f label{display:block;font-weight:700;color:#59231E;margin-bottom:6px}.f small{color:#8a6a63;font-weight:400}.f input[type=text],.f input[type=number],.f textarea{width:100%;max-width:none;box-sizing:border-box;padding:10px 12px;border:1px solid #d8c9b2;border-radius:8px;font:15px Arial}'
    . '.row3{display:grid;grid-template-columns:repeat(auto-fit,minmax(160px,1fr));gap:12px}.ph{display:flex;flex-wrap:wrap;gap:10px}.ph div{position:relative;width:110px}.ph img{width:110px;height:110px;object-fit:cover;border-radius:8px;border:1px solid #eadfcd;display:block}.ph div.first img{outline:3px solid #B08D57}'
    . '.ph .tb{display:flex;justify-content:space-between;margin-top:4px}.ph .tb button{border:1px solid #d8c9b2;background:#fff;border-radius:6px;cursor:pointer;padding:2px 7px}'
    . '.rte{border:1px solid #d8c9b2;border-radius:8px;background:#fff}.rte .bar{border-bottom:1px solid #eadfcd;padding:6px;display:flex;gap:6px;flex-wrap:wrap}.rte .bar button{border:1px solid #d8c9b2;background:#fff;border-radius:6px;padding:4px 9px;cursor:pointer}.rte .area{min-height:220px;padding:12px 14px;outline:none}'
    . '.labs label{display:inline-flex;gap:6px;align-items:center;margin:0 14px 6px 0;font-weight:400;color:#2b2320}.save{position:sticky;bottom:0;background:#FAF7F2;padding:12px 0;border-top:1px solid #eadfcd;display:flex;gap:10px;align-items:center}#msg{font-weight:700}</style>';
  echo '<script>' . cms_editor_js() . '</script>';
  page_foot();
}
function cms_editor_js() { return <<<'JS'
(function(){
var D=window.CJ, ed=document.getElementById('ed');
var doc=new DOMParser().parseFromString('<body>'+D.content+'</body>','text/html'), B=doc.body;
function pLine(k){var r=null;[].forEach.call(B.querySelectorAll('p'),function(p){if(!r&&new RegExp('^\\s*'+k+'\\s*/','i').test(p.textContent))r=p;});return r;}
var isProd=!!pLine('Harga');
function num(p){return p?parseInt((p.textContent.split('/')[1]||'').replace(/[^0-9]/g,''),10)||'':'';}
function comment(name){var w=doc.createTreeWalker(B,NodeFilter.SHOW_COMMENT),n;while(n=w.nextNode()){if(n.nodeValue.trim().toLowerCase()===name.toLowerCase())return n;}return null;}
var stokP=null;[].forEach.call(B.querySelectorAll('p'),function(p){if(/^\s*Stok\s*\/\s*Habis/i.test(p.textContent))stokP=p;});
var main=B.querySelector('#mainImage'); var thumbs=[].slice.call(B.querySelectorAll('img[onclick*="showImage"]'));
var photos=thumbs.length?thumbs.map(function(i){return i.getAttribute('src');}):(main?[main.getAttribute('src')]:[]);
var mainSrc0=main?main.getAttribute('src'):'';
// bagian deskripsi: antara komentar "Deskripsi Produk" dan komentar berikutnya
var dStart=comment('Deskripsi Produk'), descNodes=[];
if(dStart){var n=dStart.nextSibling;while(n&&n.nodeType!==8){descNodes.push(n);n=n.nextSibling;}}
var descHTML=descNodes.map(function(n){return n.nodeType===1?n.outerHTML:(n.nodeType===3?n.textContent:'');}).join('');
var tag=B.querySelector('h4');var tagline=(tag&&!dStart)||(tag&&dStart&&tag.compareDocumentPosition(dStart)&4)?tag.textContent:'';
function esc(s){return String(s).replace(/[&<>"]/g,function(c){return{'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;'}[c];});}
var H='';
H+='<div class="f"><label>Nama produk</label><input type="text" id="t" value="'+esc(D.title)+'"></div>';
if(D.isNew&&!D.path)H+='<div class="f"><label>Alamat halaman <small>(otomatis dari nama, bisa diubah; tidak bisa diganti setelah disimpan)</small></label><input type="text" id="slug" placeholder="contoh: dodol-betawi-pandan-200g"></div>';
if(isProd){
 H+='<div class="row3"><div class="f"><label>Harga jual (Rp)</label><input type="number" id="h" value="'+num(pLine('Harga'))+'"></div><div class="f"><label>Harga coret (Rp) <small>kosongkan bila tidak ada</small></label><input type="number" id="hc" value="'+num(pLine('HargaCoret'))+'"></div><div class="f"><label>Minimal beli</label><input type="number" id="mq" value="'+(num(pLine('MinQty'))||1)+'"></div></div>';
 H+='<div class="f"><label><input type="checkbox" id="habis"'+(stokP?' checked':'')+'> Stok habis <small>(tombol beli diganti keterangan habis)</small></label></div>';
 if(tag)H+='<div class="f"><label>Tagline <small>(kalimat pendek di atas foto)</small></label><input type="text" id="tg" value="'+esc(tag.textContent)+'"></div>';
 H+='<div class="f"><label>Foto produk <small>— foto pertama (bergaris emas) jadi foto utama</small></label><div class="ph" id="ph"></div><p><input type="file" id="up" accept="image/*" multiple> <span id="upmsg" style="font-size:13px;color:#8a6a63"></span></p></div>';
 H+='<div class="f"><label>Deskripsi produk</label>'+rte('ds')+'</div>';
}else{
 H+='<div class="f"><label>Isi</label>'+rte('ds')+'</div>';
}
H+='<div class="f labs"><label>Kategori</label><div id="labs">'+D.allLabels.map(function(l){return '<label><input type="checkbox" value="'+esc(l)+'"'+(D.labels.indexOf(l)>=0?' checked':'')+'> '+esc(l)+'</label>';}).join('')+'</div></div>';
H+='<div class="f"><label>Deskripsi di Google <small>(maks. 150 karakter; kosongkan untuk otomatis)</small></label><textarea id="sd" rows="2" maxlength="150">'+esc(D.desc||'')+'</textarea></div>';
H+='<details class="f"><summary style="cursor:pointer;color:#59231E;font-weight:700">Lanjutan: ubah HTML lengkap</summary><p style="font-size:13px;color:#8a6a63">Hanya untuk perubahan khusus (varian, tata letak). Kalau kotak ini diubah, isian di atas diabaikan.</p><textarea id="raw" rows="14" style="font:12px monospace"></textarea></details>';
H+='<div class="save"><button class="btn" id="sv">Simpan</button>'+(D.isNew?'<label style="font-weight:400"><input type="checkbox" id="draft"'+(D.status==='draft'?' checked':'')+'> simpan sebagai draf (belum tampil)</label>':'')+'<a class="btn ghost" href="/_cadangan/produk">Batal</a><span id="msg"></span></div>';
ed.innerHTML=H;
function rte(id){return '<div class="rte"><div class="bar"><button type="button" data-c="bold"><b>B</b></button><button type="button" data-c="italic"><i>I</i></button><button type="button" data-c="insertUnorderedList">• Daftar</button><button type="button" data-c="insertOrderedList">1. Daftar</button><button type="button" data-c="h4">Subjudul</button><button type="button" data-c="p">Paragraf</button><button type="button" data-c="createLink">Tautan</button><button type="button" data-c="removeFormat">Hapus format</button></div><div class="area" contenteditable="true" id="'+id+'"></div></div>';}
var area=document.getElementById('ds'); area.innerHTML=isProd?descHTML:D.content;
[].forEach.call(document.querySelectorAll('.rte .bar button'),function(b){b.onclick=function(){var c=b.dataset.c;area.focus();if(c==='h4'||c==='p')document.execCommand('formatBlock',false,c);else if(c==='createLink'){var u=prompt('Alamat tautan:','https://');if(u)document.execCommand('createLink',false,u);}else document.execCommand(c);};});
document.getElementById('raw').value=D.content;
var rawChanged=false;document.getElementById('raw').oninput=function(){rawChanged=true;};
// foto
var ph=document.getElementById('ph');
function drawPh(){if(!ph)return;ph.innerHTML='';photos.forEach(function(s,i){var d=document.createElement('div');if(i===0)d.className='first';d.innerHTML='<img src="'+esc(s)+'"><div class="tb"><button type="button" data-a="l">←</button><button type="button" data-a="x" title="Hapus">✕</button><button type="button" data-a="r">→</button></div>';d.querySelector('.tb').onclick=function(e){var a=e.target.dataset.a;if(a==='x'){if(photos.length<2){alert('Minimal satu foto.');return;}photos.splice(i,1);}if(a==='l'&&i>0){photos.splice(i-1,0,photos.splice(i,1)[0]);}if(a==='r'&&i<photos.length-1){photos.splice(i+1,0,photos.splice(i,1)[0]);}drawPh();};ph.appendChild(d);});}
drawPh();
var up=document.getElementById('up');
if(up)up.onchange=function(){var fs=[].slice.call(up.files);var m=document.getElementById('upmsg');m.textContent='Mengunggah '+fs.length+' foto…';
 (function next(){var f=fs.shift();if(!f){m.textContent='Foto selesai diunggah.';up.value='';drawPh();return;}var fd=new FormData();fd.append('f',f);fd.append('csrf',D.csrf);
  fetch('/_cadangan/unggah',{method:'POST',body:fd}).then(function(r){return r.json();}).then(function(j){if(j.ok)photos.push(j.url);else alert(j.msg||'Gagal unggah');next();}).catch(function(){alert('Gagal unggah');next();});})();};
function big(s){return s.replace(/@resize_w\d+_nl/,'@resize_w800_nl');}
function small(s){return s.replace(/@resize_w\d+_nl/,'@resize_w200_nl');}
function build(){
 if(rawChanged)return document.getElementById('raw').value;
 if(!isProd)return area.innerHTML;
 function setLine(k,v,after){var p=pLine(k);if(v===''||v==null){if(p&&k==='HargaCoret')p.remove();return;}if(!p){p=doc.createElement('p');var a=pLine(after);if(a)a.parentNode.insertBefore(p,a);else{var hp=pLine('Harga');hp.parentNode.insertBefore(p,hp);}}p.textContent=k+'/Rp'+v;}
 setLine('HargaCoret',document.getElementById('hc').value,'MinQty');
 var mq=document.getElementById('mq').value||'1';var mp=pLine('MinQty');if(mp)mp.textContent='MinQty/'+mq;
 setLine('Harga',document.getElementById('h').value,'');
 var hb=document.getElementById('habis').checked;if(hb&&!stokP){stokP=doc.createElement('p');stokP.textContent='Stok/ Habis';var hp=pLine('Harga');hp.parentNode.insertBefore(stokP,hp.nextSibling);}if(!hb&&stokP){stokP.remove();stokP=null;}
 var tg=document.getElementById('tg');if(tg&&tag)tag.textContent=tg.value;
 var title=document.getElementById('t').value.trim();
 if(main&&photos[0]){main.setAttribute('src',big(photos[0]));main.setAttribute('alt',title);}
 if(thumbs.length){var par=thumbs[0].parentNode,proto=thumbs[0];thumbs.forEach(function(t){t.remove();});thumbs=photos.map(function(s){var c=proto.cloneNode(true);c.setAttribute('src',small(s));c.setAttribute('alt',title.replace(/^MPOK NINI\s*-\s*/,''));par.appendChild(c);return c;});}
 if(dStart){descNodes.forEach(function(n){n.remove();});var tmp=doc.createElement('div');tmp.innerHTML=area.innerHTML;var ref=dStart.nextSibling;descNodes=[];while(tmp.firstChild){descNodes.push(tmp.firstChild);dStart.parentNode.insertBefore(tmp.firstChild,ref);}}
 return B.innerHTML;
}
function slugify(s){return s.toLowerCase().replace(/mpok nini\s*-\s*/,'mpok-nini-').normalize('NFD').replace(/[\u0300-\u036f]/g,'').replace(/[^a-z0-9]+/g,'-').replace(/^-|-$/g,'').slice(0,60);}
var ti=document.getElementById('t'),sl=document.getElementById('slug');if(sl){sl.value=slugify(ti.value);var touched=false;sl.oninput=function(){touched=true;};ti.oninput=function(){if(!touched)sl.value=slugify(ti.value);};}
document.getElementById('sv').onclick=function(){
 var msg=document.getElementById('msg');var title=ti.value.trim().replace(/'/g,'\u2019').replace(/"/g,'\u201d');if(!title){alert('Nama produk wajib diisi.');return;}
 if(isProd&&!document.getElementById('h').value){alert('Harga wajib diisi.');return;}
 var labs=[].slice.call(document.querySelectorAll('#labs input:checked')).map(function(i){return i.value;});
 if(!labs.length){alert('Pilih minimal satu kategori.');return;}
 var body={key:D.key,tpl:D.tpl,isNew:D.isNew,title:title,content:build(),labels:labs,desc:document.getElementById('sd').value.trim(),slug:sl?sl.value:'',draft:!!(document.getElementById('draft')&&document.getElementById('draft').checked)};
 msg.textContent='Menyimpan…';this.disabled=true;var btn=this;
 fetch('/_cadangan/produk/simpan',{method:'POST',headers:{'Content-Type':'application/json','X-CSRF':D.csrf},body:JSON.stringify(body)}).then(function(r){return r.json();}).then(function(j){btn.disabled=false;if(!j.ok){msg.style.color='#a12a1f';msg.textContent=j.msg||'Gagal menyimpan';return;}msg.style.color='#2e6b34';msg.innerHTML='Tersimpan. <a href="'+j.view+'" target="_blank">Lihat halaman</a> · <a href="/_cadangan/produk">Kembali ke daftar</a>';if(j.key&&!D.key){D.key=j.key;D.isNew=true;D.path=j.path;if(sl){sl.disabled=true;}}}).catch(function(){btn.disabled=false;msg.textContent='Gagal menyimpan (koneksi).';});
};
})();
JS;
}

/* ---------- Simpan / hapus / pulihkan ---------- */
function cms_save() {
  ov_schema();
  $in = json_decode(file_get_contents('php://input'), true); if (!$in) { json_out(array('ok' => false, 'msg' => 'Data tidak terbaca.')); return; }
  $title = trim(str_replace(array("'", '"'), array("\u{2019}", "\u{201D}"), (string)$in['title'])); $content = (string)$in['content'];
  $labels = array_values(array_filter(array_map('strval', (array)$in['labels'])));
  $desc = mb_substr(trim((string)$in['desc']), 0, 150);
  if ($title === '' || $content === '' || !$labels) { json_out(array('ok' => false, 'msg' => 'Nama, isi, dan kategori wajib diisi.')); return; }
  if (strlen($content) > 400000) { json_out(array('ok' => false, 'msg' => 'Isi terlalu panjang.')); return; }
  $now = now(); $key = (string)$in['key'];
  if ($key !== '' && $key[0] === 'b') {
    $bid = substr($key, 1); $e = base_entry($bid); if (!$e) { json_out(array('ok' => false, 'msg' => 'Produk asal tidak ditemukan di salinan.')); return; }
    $path = entry_path($e); $r = ov_by_bid($bid);
    if ($r) db()->prepare('UPDATE cj_posts SET title=?, content=?, labels=?, search_desc=?, updated=?, status=? WHERE id=?')->execute(array($title, $content, json_encode($labels, JSON_UNESCAPED_UNICODE), $desc, $now, 'published', $r['id']));
    else db()->prepare('INSERT INTO cj_posts (blogger_id, template_id, path, title, content, labels, search_desc, status, published, updated) VALUES (?,?,?,?,?,?,?,?,?,?)')
      ->execute(array($bid, $bid, $path, $title, $content, json_encode($labels, JSON_UNESCAPED_UNICODE), $desc, 'published', date('Y-m-d H:i:s', strtotime($e['published']['$t'])), $now));
    json_out(array('ok' => true, 'key' => $key, 'path' => $path, 'view' => enc_key($path) . '?pratinjau=1')); return;
  }
  $status = !empty($in['draft']) ? 'draft' : 'published';
  if ($key !== '' && $key[0] === 'l') {
    $id = (int)substr($key, 1);
    db()->prepare('UPDATE cj_posts SET title=?, content=?, labels=?, search_desc=?, updated=?, status=? WHERE id=? AND blogger_id IS NULL')->execute(array($title, $content, json_encode($labels, JSON_UNESCAPED_UNICODE), $desc, $now, $status, $id));
    $s = db()->prepare('SELECT path FROM cj_posts WHERE id=?'); $s->execute(array($id)); $path = $s->fetchColumn();
    json_out(array('ok' => true, 'key' => $key, 'path' => $path, 'view' => enc_key($path) . '?pratinjau=1')); return;
  }
  // Produk baru dari templat
  $tpl = (string)$in['tpl']; if (!base_entry($tpl)) { json_out(array('ok' => false, 'msg' => 'Produk templat tidak ditemukan.')); return; }
  $slug = trim(preg_replace('/[^a-z0-9]+/', '-', strtolower((string)$in['slug'])), '-'); if ($slug === '') $slug = 'produk-' . substr(md5($title . microtime()), 0, 6);
  $path = '/' . date('Y/m') . '/' . substr($slug, 0, 70) . '.html';
  $ix = snap_index(); $n = 2; $base = substr($path, 0, -5);
  while (($ix && isset($ix['pages'][$path])) || ov_by_path_db($path)) { $path = $base . '-' . $n++ . '.html'; }
  db()->prepare('INSERT INTO cj_posts (blogger_id, template_id, path, title, content, labels, search_desc, status, published, updated) VALUES (NULL,?,?,?,?,?,?,?,?,?)')
    ->execute(array($tpl, $path, $title, $content, json_encode($labels, JSON_UNESCAPED_UNICODE), $desc, $status, $now, $now));
  $id = db()->lastInsertId();
  json_out(array('ok' => true, 'key' => 'l' . $id, 'path' => $path, 'view' => enc_key($path) . '?pratinjau=1'));
}
function ov_by_path_db($path) { $s = db()->prepare('SELECT id FROM cj_posts WHERE path=?'); $s->execute(array($path)); return (bool)$s->fetchColumn(); }
function cms_delete() {
  ov_schema(); $key = isset($_POST['k']) ? (string)$_POST['k'] : '';
  if ($key !== '' && $key[0] === 'b') { $bid = substr($key, 1); $e = base_entry($bid);
    if ($e && !ov_by_bid($bid)) db()->prepare('INSERT INTO cj_posts (blogger_id, template_id, path, title, content, labels, search_desc, status, published, updated) VALUES (?,?,?,?,?,?,?,?,?,?)')
      ->execute(array($bid, $bid, entry_path($e), $e['title']['$t'], $e['content']['$t'], json_encode(entry_labels($e), JSON_UNESCAPED_UNICODE), '', 'deleted', date('Y-m-d H:i:s', strtotime($e['published']['$t'])), now()));
    elseif ($e) db()->prepare("UPDATE cj_posts SET status='deleted', updated=? WHERE blogger_id=?")->execute(array(now(), $bid)); }
  header('Location: /_cadangan/produk', true, 303);
}
function cms_restore() {
  ov_schema(); $key = isset($_POST['k']) ? (string)$_POST['k'] : '';
  if ($key !== '' && $key[0] === 'b') db()->prepare('DELETE FROM cj_posts WHERE blogger_id=?')->execute(array(substr($key, 1)));
  if ($key !== '' && $key[0] === 'l') db()->prepare('DELETE FROM cj_posts WHERE id=? AND blogger_id IS NULL')->execute(array((int)substr($key, 1)));
  header('Location: /_cadangan/produk', true, 303);
}

/* ---------- Unggah foto ---------- */
function cms_upload() {
  if (empty($_FILES['f']) || $_FILES['f']['error'] !== UPLOAD_ERR_OK) { json_out(array('ok' => false, 'msg' => 'Unggahan gagal.')); return; }
  $tmp = $_FILES['f']['tmp_name']; if ($_FILES['f']['size'] > 15 * 1048576) { json_out(array('ok' => false, 'msg' => 'Foto maksimal 15 MB.')); return; }
  $info = @getimagesize($tmp); if (!$info || !in_array($info[2], array(IMAGETYPE_JPEG, IMAGETYPE_PNG, IMAGETYPE_WEBP), true)) { json_out(array('ok' => false, 'msg' => 'Format harus JPG, PNG, atau WEBP.')); return; }
  $name = trim(preg_replace('/[^a-z0-9]+/', '-', strtolower(pathinfo($_FILES['f']['name'], PATHINFO_FILENAME))), '-') ?: 'foto';
  $rel = '/media/up/' . date('Y/m') . '/' . substr($name, 0, 40) . '-' . substr(bin2hex(random_bytes(4)), 0, 6);
  $dir = media_dir() . '/up/' . date('Y/m'); if (!is_dir($dir)) @mkdir($dir, 0755, true);
  $ok = false;
  if (function_exists('imagecreatetruecolor')) {
    $src = $info[2] === IMAGETYPE_JPEG ? @imagecreatefromjpeg($tmp) : ($info[2] === IMAGETYPE_PNG ? @imagecreatefrompng($tmp) : (function_exists('imagecreatefromwebp') ? @imagecreatefromwebp($tmp) : null));
    if ($src) {
      if ($info[2] === IMAGETYPE_JPEG && function_exists('exif_read_data')) { $ex = @exif_read_data($tmp); $o = isset($ex['Orientation']) ? $ex['Orientation'] : 1; if ($o == 3) $src = imagerotate($src, 180, 0); elseif ($o == 6) $src = imagerotate($src, -90, 0); elseif ($o == 8) $src = imagerotate($src, 90, 0); }
      $w = imagesx($src); $hh = imagesy($src); $max = 1200; $sc = min(1, $max / max($w, $hh)); $nw = (int)round($w * $sc); $nh = (int)round($hh * $sc);
      $dst = imagecreatetruecolor($nw, $nh); imagefill($dst, 0, 0, imagecolorallocate($dst, 255, 255, 255)); imagecopyresampled($dst, $src, 0, 0, 0, 0, $nw, $nh, $w, $hh);
      $ok = imagejpeg($dst, media_dir() . substr($rel, 6) . '.jpg', 86); $rel .= '.jpg';
    }
  }
  if (!$ok) { $ext = $info[2] === IMAGETYPE_PNG ? '.png' : ($info[2] === IMAGETYPE_WEBP ? '.webp' : '.jpg'); $rel .= $ext; $ok = move_uploaded_file($tmp, media_dir() . substr($rel, 6)); }
  json_out($ok ? array('ok' => true, 'url' => $rel) : array('ok' => false, 'msg' => 'Gagal menyimpan foto.'));
}
