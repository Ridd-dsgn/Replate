# Replate

Aplikasi web penjualan makanan surplus berbasis **Laravel 13**.

Replate mempertemukan merchant makanan dengan customer untuk menjual dan membeli produk makanan surplus yang masih layak konsumsi dengan harga lebih rendah. Customer memesan lewat aplikasi, lalu mengambil dan membayar langsung di lokasi merchant (bayar saat pickup).

> Replate bukan aplikasi delivery dan tidak memproses pembayaran online.

## Daftar Isi

- [Latar Belakang](#latar-belakang)
- [Tujuan](#tujuan)
- [Fitur MVP](#fitur-mvp)
- [Teknologi](#teknologi)
- [Persyaratan](#persyaratan)
- [Instalasi](#instalasi)
- [Akun Demo](#akun-demo)
- [Alur Aplikasi](#alur-aplikasi)
- [Aturan Bisnis Penting](#aturan-bisnis-penting)
- [Struktur Database](#struktur-database)
- [Pengujian](#pengujian)
- [Screenshot](#screenshot)
- [Batasan MVP](#batasan-mvp)
- [Rencana Pengembangan](#rencana-pengembangan)
- [Catatan Keamanan Pangan](#catatan-keamanan-pangan)

## Latar Belakang

- Merchant berpotensi mengalami kerugian dari makanan yang tidak terjual.
- Customer tidak selalu mengetahui produk surplus yang tersedia, harga khusus, stok, dan batas waktu pickup.
- Pengelolaan pesanan dan stok secara manual menyulitkan merchant.

## Tujuan

- Menyediakan katalog produk surplus yang mudah diakses.
- Membantu merchant memasang produk dan mengelola pesanan.
- Menjaga stok dan total transaksi tercatat konsisten.
- Menampilkan diskon otomatis dan ringkasan unit produk yang berhasil tersalurkan.

## Fitur MVP

**Pengunjung**
- Melihat katalog (halaman utama langsung mengarah ke katalog), filter kategori, dan detail produk.

**Customer**
- Registrasi, login, dan logout.
- Membuat pesanan (wajib login), satu produk per pesanan.
- Melihat daftar dan detail pesanan miliknya.

**Merchant**
- Login dan logout (akun disiapkan melalui seeder).
- CRUD produk miliknya (nama, deskripsi, kategori, harga normal, harga surplus, stok, batas pengambilan, status, foto opsional).
- Melihat pesanan yang berisi produknya.
- Mengonfirmasi, membatalkan, dan menyelesaikan pesanan.
- Dashboard analitik dari data nyata: omzet, pesanan selesai, unit tersalurkan, produk terlaris, dan pesanan terbaru, dengan filter minggu, bulan, dan tahun.

**Fitur tambahan**
- **Diskon otomatis**: persentase dihitung di server dari harga normal dan harga surplus.
- **Impact Dashboard**: jumlah unit tersalurkan, hanya dari pesanan berstatus `completed` milik merchant yang bersangkutan.

## Teknologi

| Komponen | Teknologi |
|---|---|
| Framework | Laravel 13 |
| Bahasa | PHP 8.3+ |
| Database | MySQL |
| Tampilan | Blade |
| Styling | Tailwind CSS |
| Build asset | Vite, Node.js, NPM |

## Persyaratan

- PHP **8.3 atau lebih baru**
- Composer
- Node.js dan NPM
- MySQL
- Git

```bash
php -v
composer -V
node -v
npm -v
git --version
```

## Instalasi

1. **Clone repository**

   ```bash
   git clone https://github.com/Ridd-dsgn/replate.git
   cd replate
   ```

   Sesuaikan nama repository jika berbeda.

2. **Install dependency PHP**

   ```bash
   composer install
   ```

3. **Install dependency frontend**

   ```bash
   npm install
   ```

4. **Salin file environment**

   ```bash
   cp .env.example .env
   ```

   Di Windows (PowerShell): `Copy-Item .env.example .env`

5. **Generate application key**

   ```bash
   php artisan key:generate
   ```

6. **Buat database MySQL** bernama `replate`, lalu atur `.env`:

   ```ini
   APP_NAME=Replate
   APP_TIMEZONE=Asia/Jakarta

   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=replate
   DB_USERNAME=root
   DB_PASSWORD=
   ```

   Sesuaikan `DB_USERNAME` dan `DB_PASSWORD` dengan MySQL di komputer Anda.

7. **Jalankan migration dan seeder**

   ```bash
   php artisan migrate --seed
   ```

   Seeder membuat kategori, akun merchant dan customer demo, serta contoh produk.

8. **Buat symbolic link untuk foto produk**

   ```bash
   php artisan storage:link
   ```

9. **Build asset dan jalankan server**

   ```bash
   npm run build
   php artisan serve
   ```

   Untuk mode pengembangan: `composer run dev`.

10. Buka `http://localhost:8000`.

> **Penting:** jangan commit file `.env`. Repository hanya berisi `.env.example`.

## Akun Demo

Akun berikut dibuat oleh seeder dan **khusus untuk demo**.

| Role | Email | Password |
|---|---|---|
| Merchant 1 | `merchant@replate.test` | `password` |
| Merchant 2 | `merchant2@replate.test` | `password` |
| Customer 1 | `customer@replate.test` | `password` |
| Customer 2 | `customer2@replate.test` | `password` |

Dua merchant disediakan untuk memperlihatkan bahwa setiap merchant hanya dapat mengelola produk dan pesanannya sendiri.

Registrasi publik hanya membuat akun **customer**. Akun merchant hanya dibuat melalui seeder.

## Alur Aplikasi

**Merchant**
1. Login, lalu masuk ke dashboard.
2. Tambah produk surplus di menu Produk Saya. Produk aktif muncul di katalog.
3. Buka Pesanan Masuk, lalu konfirmasi atau batalkan.
4. Setelah customer mengambil dan membayar di tempat, tandai pesanan **selesai**.

**Customer**
1. Buka katalog dan detail produk.
2. Tekan **Pesan sekarang** (jika belum login, diarahkan ke login).
3. Pilih jumlah dan kirim pesanan. Status awal `pending`, stok berkurang.
4. Datang ke lokasi merchant, ambil produk, dan bayar langsung.

**Status pesanan**

```
pending -> confirmed -> completed
   |           |
   +-----------+--> cancelled
```

Transisi yang sah hanya: `pending -> confirmed`, `pending -> cancelled`, `confirmed -> completed`, `confirmed -> cancelled`. Status `completed` dan `cancelled` bersifat final. Customer tidak memiliki tombol batal; untuk membatalkan, customer menghubungi merchant.

## Aturan Bisnis Penting

- Harga normal > 0; harga surplus > 0 dan <= harga normal; stok integer >= 0.
- Diskon dihitung otomatis di server:

  ```
  diskon (%) = ((harga_normal - harga_surplus) / harga_normal) x 100
  ```

  Contoh: normal Rp20.000, surplus Rp12.000, diskon 40%.
- Produk tampil di katalog hanya jika `active`, stok > 0, dan batas pengambilan belum lewat.
- Total pesanan dihitung server: `harga_surplus x jumlah`. Harga disimpan sebagai snapshot di `order_items`.
- Satu pesanan hanya untuk satu produk.
- Stok dikurangi saat pesanan dibuat dan dikembalikan **satu kali** jika pesanan dibatalkan.
- Pembuatan pesanan dan perubahan status memakai DB transaction dengan `lockForUpdate()` agar aman dari race condition.
- Produk yang sudah punya riwayat pesanan tidak boleh dihapus, hanya dinonaktifkan.
- Merchant hanya dapat mengelola produk dan pesanan miliknya; customer hanya dapat melihat pesanannya sendiri (dijaga `ProductPolicy` dan `OrderPolicy`).

## Struktur Database

| Tabel | Fungsi |
|---|---|
| `users` | Akun merchant dan customer (kolom `role`, `address`, `phone`) |
| `categories` | Kategori produk (diisi seeder) |
| `products` | Produk surplus milik merchant |
| `orders` | Transaksi customer |
| `order_items` | Rincian produk dan snapshot harga |

```
User (merchant) 1 --- many Product
Category        1 --- many Product
User (customer) 1 --- many Order
Order           1 --- many OrderItem
Product         1 --- many OrderItem
```

## Pengujian

```bash
php artisan test
```

Test berjalan di SQLite in-memory, sehingga database aplikasi tidak tersentuh. Hasil terakhir: **9 test lulus (25 assertion)**.

Skenario yang diuji:

- Pesan mengurangi stok dan membuat order `pending`.
- Pesan melebihi stok ditolak, stok tetap.
- Cancel dua kali berurutan, stok kembali hanya sekali.
- Customer tidak dapat membuka route merchant.
- Merchant lain tidak dapat memproses order merchant ini.
- Dashboard hanya menghitung order `completed` milik merchant bersangkutan.
- Beranda mengarah ke katalog dan katalog dapat dibuka tamu.

Catatan: karena test berjalan di SQLite, `lockForUpdate()` tidak diuji secara paralel. Perilaku dua tab (batal dua kali) diuji manual di MySQL.

## Screenshot

| Halaman | Screenshot |
|---|---|
| Katalog | ![Katalog](docs/screenshots/catalog.png) |
| Detail produk | ![Detail produk](docs/screenshots/product-detail.png) |
| Dashboard merchant | ![Dashboard merchant](docs/screenshots/merchant-dashboard.png) |
| Pesanan masuk | ![Pesanan masuk](docs/screenshots/orders.png) |

## Batasan MVP

- Pembayaran hanya langsung saat pickup; tidak ada payment gateway atau status pembayaran.
- Customer mengambil sendiri; tidak ada kurir, ongkir, peta, atau GPS.
- Tidak ada role admin; akun merchant dan kategori dibuat lewat seeder.
- Customer tidak dapat membatalkan pesanan sendiri.
- Tidak ada job otomatis: pesanan yang melewati batas pengambilan dibatalkan manual oleh merchant.
- Foto produk bersifat opsional (JPG, PNG, WEBP, maks. 2 MB). Produk tanpa foto menampilkan huruf awal nama produk, termasuk produk dari seeder.
- Dashboard tidak mengklaim berat makanan atau dampak lingkungan; hanya jumlah unit dan pesanan selesai.
- Tidak ada chat, review, kupon, notifikasi, atau aplikasi mobile.

## Rencana Pengembangan

| Batasan sekarang | Pengembangan berikutnya |
|---|---|
| Bayar langsung saat pickup | Integrasi QRIS/payment gateway |
| Customer mengambil sendiri | Integrasi kurir dan delivery |
| Katalog sederhana | Peta, lokasi, filter jarak |
| Status pesanan dasar | Tombol batal customer, pembatalan otomatis, notifikasi |
| Impact berupa jumlah unit | Pengukuran berat dan dampak lingkungan dengan metode tervalidasi |
| Tanpa panel admin | Panel admin, pendaftaran merchant, manajemen kategori |
| Web responsive | PWA atau aplikasi mobile |

## Catatan Keamanan Pangan

Kelayakan pangan tetap menjadi tanggung jawab merchant. Produk tidak boleh melewati tanggal kedaluwarsa dan harus ditangani sesuai ketentuan penyimpanan. Sistem MVP ini tidak melakukan sertifikasi keamanan pangan.

---

Dibuat sebagai proyek MVP: **Replate - Aplikasi Web Penjualan Makanan Surplus Berbasis Laravel 13**.
