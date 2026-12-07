# Claire · Toko Perlengkapan Rumah

Website toko online sederhana untuk menjual ember, sapu, baskom, dan gayung, lengkap dengan keranjang, checkout, pembayaran **QRIS** atau **COD**, dan lacak pesanan.

## Isi folder

| File | Fungsi |
|---|---|
| `Index.html` | Halaman utama (tampilan dan tema) |
| `app.js` | Logika toko: keranjang, checkout, QRIS, COD, lacak pesanan |
| `seed_data.json` | Data produk. Edit file ini untuk mengganti produk dan harga |
| `Code.gs` | Backend Google Apps Script (opsional) untuk menyimpan pesanan ke Google Sheets |
| `Claire_Demo_Standalone.html` | Versi satu file, bisa langsung dibuka tanpa server |
| `PANDUAN.md` | Panduan ini |

## 1. Menjalankan di VS Code

1. Buka folder `Claire_v1` di VS Code (**File → Open Folder**).
2. Install ekstensi **Live Server** (Ritwick Dey).
3. Klik kanan `Index.html` → **Open with Live Server**.

Catatan: `Index.html` membaca `seed_data.json` lewat fetch, jadi harus dibuka lewat Live Server. Jika dibuka dengan klik dua kali, produk memakai data cadangan di `app.js`. Untuk demo tanpa server, pakai `Claire_Demo_Standalone.html`.

## 2. Mengganti produk

Edit `seed_data.json`. Contoh satu produk:

```json
{ "id": 9, "n": "Gayung Baru", "c": "Gayung", "e": "🥄", "p": 12000, "d": "Deskripsi singkat.", "bg": "#cdeff5" }
```

`id` harus unik, `p` adalah harga dalam rupiah, `e` adalah emoji, dan `c` adalah kategori (kategori baru otomatis muncul sebagai tab).

## 3. Pengaturan di `app.js`

Bagian atas `app.js` berisi `CONFIG`:

- `WA`: nomor WhatsApp toko, format `62812xxxxxxx`.
- `QRIS_IMG`: nama file gambar QRIS asli, misalnya `"qris.png"` (taruh gambarnya di folder yang sama). Kosong berarti QRIS simulasi.
- `API_URL`: URL Google Apps Script (langkah 4). Kosong berarti mode lokal.

## 4. Menyimpan pesanan ke Google Sheets (opsional)

1. Buat Google Sheet baru, lalu buka **Extensions → Apps Script**.
2. Hapus isi default, tempel seluruh isi `Code.gs`, lalu simpan.
3. Pilih fungsi `setup`, klik **Run**, dan izinkan akses. Sheet `Produk` dan `Pesanan` akan dibuat otomatis.
4. Klik **Deploy → New deployment → Web app**. Isi *Execute as*: **Me** dan *Who has access*: **Anyone**, lalu **Deploy**.
5. Salin URL Web App (berakhiran `/exec`) dan tempel ke `API_URL` di `app.js`.

Setelah itu:
- Produk dibaca dari sheet `Produk`. Ubah harga atau matikan produk lewat kolom `aktif`.
- Setiap pesanan masuk ke sheet `Pesanan`. Status dan kolom `Lunas` diperbarui otomatis.

Jika kode `Code.gs` diubah, buat **New deployment** lagi supaya perubahan aktif.

## 5. Alur pembayaran

- **QRIS**: pembeli scan kode, lalu klik "Saya sudah bayar". Kode di demo hanya simulasi. Untuk transaksi asli, isi `QRIS_IMG` dengan gambar QRIS tokomu, lalu cek mutasi pembayaran secara manual. Konfirmasi otomatis perlu payment gateway.
- **COD**: pesanan langsung dibuat, pembeli bayar tunai saat barang tiba.
- Setelah checkout, pembeli bisa menghubungi toko lewat WhatsApp dengan pesan yang sudah terisi.

## Masalah umum

- **Produk tidak berubah setelah edit `seed_data.json`**: refresh dengan Ctrl+F5.
- **Pesanan tidak masuk ke Sheet**: pastikan deployment diatur *Anyone* dan `API_URL` berakhiran `/exec`.
- **Font terlihat beda**: font memakai Google Fonts, jadi perlu internet.
