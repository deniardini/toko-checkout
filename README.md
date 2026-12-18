# Toko Checkout

Keranjang belanja + checkout WhatsApp untuk toko di Blogger. Dibuat sendiri, milik sendiri — tidak bergantung pada skrip pihak lain.

**Fitur**
- Keranjang: tambah/kurang jumlah, catatan per produk, minimal pembelian, varian & tambahan (add-on), produk habis.
- Format harga otomatis + badge diskon (dari `HargaCoret` dan `Harga`).
- Checkout 3 pilihan: **Antar Express** (peta, cari alamat, lokasi HP, ongkir per km, batas jarak), **Ambil Sendiri**, **Antar Luar Kota**.
- Data pembeli: nama, No. HP/WA (wajib, dirapikan otomatis), alamat, jadwal kirim/ambil, metode bayar (transfer/QRIS).
- Pesanan terkirim ke WhatsApp toko dalam format rapi + (opsional) tercatat ke Google Form/Sheet milik sendiri.
- Produk Terkait otomatis, tombol WA melayang, tombol Bagikan, opsi `giftOption: true` (Kirim sebagai hadiah: nama & HP penerima, pesan kartu ucapan), kode referral (`?ref=nama`): sumber terakhir berlaku `refDays` hari (default 30), dikirim ke kolom `referral` Google Form; tampil di pesan WA kecuali `refInMessage: false`.
- Pencarian lokasi Google Maps (jika ada API key) dengan cadangan OpenStreetMap gratis.

## Pemasangan di tema Blogger

1. Hapus/komentari skrip keranjang lama di tema (mis. `WhatsDeliver-v.2.1.0.js`).
2. Tempel sebelum `</body>`:

```html
<script>
//<![CDATA[
window.TOKO_CONFIG = {
  storeName: 'MPOK NINI',
  waNumber: '6281808801001',
  outlet: { lat: -6.3237699, lng: 106.8770175 },  // titik toko
  flatKm: 3, flatRate: 20000, perKmRate: 3000,      // ongkir: Rp20.000 s/d 3 km, lalu Rp3.000/km
  maxDeliveryKm: 75,                                // batas Antar Express
  payments: {
    transfer: { title: 'TRANSFER', instruction: 'Transfer ke MANDIRI 1234567890 a.n. NAMA' },
    qris: { title: 'QRIS', instruction: 'Pindai QRIS berikut:\n[https://link-gambar-qris.jpg]' }
  },
  totalDiscount: { minOrder: 500000, discount: 10000 },   // opsional
  shippingDiscount: { minOrder: 500000, discount: 10000 },// opsional
  googleMapsKey: '',      // opsional, API key Google Maps (Maps JavaScript API + Places API (New))
  googleForm: null,       // opsional, lihat di bawah
  testMode: false         // true = semua pengunjung mode tes. Untuk tes di HP sendiri saja: buka website dengan ?tes=1 (matikan dengan ?tes=0)
};
//]]>
</script>
<script src="https://cdn.jsdelivr.net/gh/deniardini/toko-checkout@v1.0.8/toko-checkout.min.js"></script>
```

Kalau `TOKO_CONFIG` tidak diisi, skrip memakai pengaturan lama dari tema (`waNumber`, `outletLocation`, `flatRate`, `perKMRate`, `maxDeliveryDistance`, `paymentMethods`, dst.), jadi tema lama bisa langsung jalan.


### Catatan v1.0.8
- No. order format Indonesia: `INV-DDMMYY-JJMM-XXX`.
- Antar Express: kolom **Patokan (opsional)**, alamat terbaca dari titik peta (OpenStreetMap saat geser titik; Google Geocoding 1x saat pesanan dikirim bila `googleMapsKey` aktif & Geocoding API diizinkan), koordinat ditulis terpisah.
- Ongkir ditampilkan sebagai **estimasi** (`ongkirEstimate: false` untuk mematikan, `ongkirNote` untuk ganti teks).
- Alur bayar setelah konfirmasi CS + status `BELUM DIBAYAR` di pesan WA (`payAfterConfirm: false` untuk mematikan).

### Pengaturan lain (opsional)
| Kunci | Isi |
|---|---|
| `delivery` / `takeaway` / `ekspedisi` | `{ icon, label, desc, note }` atau `false` untuk mematikan |
| `schedule` | `{ enabled, minDateOffset, minTimeOffset, defaultTime, note }` |
| `hours` | `{ open: '07:00', close: '21:00', closedDays: ['minggu'], closedNote }` |
| `floatingWA` | `{ enabled: true, waNumber, message }` atau `false` |
| `relatedCount` | jumlah Produk Terkait (0 = mati) |
| `submitLabel` | tulisan tombol terakhir di checkout (default `'Pesan Sekarang'`) |
| `titlePrefix` | awalan judul yang disembunyikan di keranjang, mis. `'MPOK NINI'` |
| `colors` | `{ primary, accent, dark, soft, green }` |
| `siblingStores` | `[{ name, url, lat, lng }]` toko lain satu grup; pembeli diberi saran bila titik antarnya jauh lebih dekat ke toko itu |
| `hidePayDetail` | default `true`: QRIS/rekening tidak tampil di web, dikirim CS bersama total final (`false` untuk menampilkan) |
| `payments.<kunci>.onSite` / `.types` | mis. `kasir: { title: 'BAYAR DI TOKO', onSite: true, types: ['takeaway'] }` |
| `outletAddress`, `extraOutlets[].address` | alamat toko; untuk Ambil di Toko dengan beberapa lokasi, pembeli memilih toko & alamat ikut di pesan WA |
| `outletName` / `extraOutlets` | nama titik utama & titik kirim tambahan `[{ name, lat, lng }]`; ongkir otomatis dari titik terdekat, baris *Dikirim dari* di pesan WA |
| `minAddressLength` | minimal karakter alamat (default 15) |

### Google Form (catat pesanan ke Sheet)
```js
googleForm: {
  formUrl: 'https://docs.google.com/forms/d/e/XXXX/formResponse',
  fields: { invoice: 'entry.1', jenis: 'entry.2', nama: 'entry.3', wa: 'entry.4', alamat: 'entry.5',
            pembayaran: 'entry.6', detail: 'entry.7', subtotal: 'entry.8', diskon: 'entry.9',
            ongkir: 'entry.10', total: 'entry.11', lokasi: 'entry.12', tanggal: 'entry.13', jam: 'entry.14', referral: 'entry.15' }
}
```

## Format postingan produk
```html
<p>HargaCoret/Rp30000</p>   <!-- opsional -->
<p>MinQty/1</p>             <!-- opsional -->
<p>Harga/Rp25000</p>
<p>Stok/Habis</p>           <!-- opsional -->
<p>Pilih Varian:</p>
<ul class="variations"><li>Monas</li><li>Kereta +Rp5000</li><li>Kota Tua (Habis)</li></ul>
<p>Tambahan:</p>
<ul class="addon"><li>Kartu ucapan +Rp3000</li></ul>
```

## Versi
Pakai tag versi (`@v1.0.3`) di website supaya perubahan baru tidak langsung mengenai semua website. Setelah versi baru dites, naikkan tag di masing-masing website.

© 2026 Deni Ardini. Seluruh hak cipta dilindungi.
