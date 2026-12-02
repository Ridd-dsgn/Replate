# Replate

Aplikasi web pengelolaan dan penjualan makanan surplus berbasis **Laravel 13**.

Replate mempertemukan merchant makanan dengan customer untuk menjual dan membeli produk makanan surplus yang masih layak konsumsi dengan harga lebih rendah. Customer memesan lewat aplikasi, lalu mengambil dan membayar langsung di lokasi merchant (bayar saat pickup).

> Replate bukan aplikasi delivery dan tidak memproses pembayaran online.

---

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

---

## Latar Belakang

- Merchant berpotensi mengalami kerugian dari makanan yang tidak terjual.
- Customer tidak selalu mengetahui produk surplus yang tersedia, harga khusus, stok, dan batas waktu pickup.
- Pengelolaan pesanan dan stok secara manual menyulitkan merchant.

## Tujuan

- Menyediakan katalog produk surplus yang mudah diakses.
- Membantu merchant memasang produk dan mengelola pesanan.
- Menjaga stok dan total transaksi tercatat konsisten.
- Menampilkan diskon otomatis dan ringkasan jumlah produk yang berhasil tersalurkan.

## Fitur MVP

**Pengunjung**
- Melihat landing page, katalog, dan detail produk.

**Customer**
- Registrasi, login, dan logout.
- Membuat pesanan (wajib login).
- Melihat daftar dan detail pesanan miliknya.

**Merchant**
- Login dan logout (akun disiapkan melalui seeder).
- CRUD produk miliknya (nama, deskripsi, harga normal, harga surplus, stok, tenggat pickup, kategori, foto opsional).
- Melihat pesanan yang terkait dengan produknya.
- Mengonfirmasi, membatalkan, dan menyelesaikan pesanan.
- Melihat **Impact Dashboard**: jumlah pesanan selesai dan jumlah unit produk tersalurkan.

**Fitur tambahan**
- **Diskon otomatis**: persentase dihitung di server dari harga normal dan harga surplus.
- **Impact Dashboard**: hanya menghitung pesanan berstatus `completed`.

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

Pastikan sudah terpasang:

- PHP **8.3 atau lebih baru** (Laravel 13 mendukung PHP 8.3 sampai 8.5)
- Composer
- Node.js dan NPM
- MySQL
- Git

Cek versi:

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
   git clone https://github.com/USERNAME/replate.git
   cd replate
   ```

   Ganti `USERNAME` dengan username GitHub pemilik repository.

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

   Seeder membuat kategori awal, akun merchant demo, akun customer demo, dan contoh produk.

8. **Buat symbolic link untuk upload gambar**

   ```bash
   php artisan storage:link
   ```

9. **Build asset dan jalankan server**

   ```bash
   npm run build
   php artisan serve
   ```

   Untuk mode pengembangan, gunakan:

   ```bash
   composer run dev
   ```

10. Buka `http://localhost:8000` di browser.

> **Penting:** jangan commit file `.env`. Repository hanya berisi `.env.example`.

## Akun Demo

Akun berikut dibuat oleh seeder dan **khusus untuk demo**. Jangan dipakai di lingkungan produksi.

| Role | Email | Password |
|---|---|---|
| Merchant | `merchant@replate.test` | `password` |
| Customer | `customer@replate.test` | `password` |

> Sesuaikan tabel ini dengan data aktual di `DatabaseSeeder` setelah seeder dibuat.

Registrasi publik hanya membuat akun **customer**. Akun merchant hanya dibuat melalui seeder.

## Alur Aplikasi

**Merchant**
1. Login, lalu buka dashboard dan menu produk.
2. Tambah produk surplus. Produk aktif muncul di katalog publik.
3. Buka daftar pesanan masuk, lalu konfirmasi atau batalkan.
4. Setelah customer mengambil dan membayar di tempat, tandai pesanan **selesai**.

**Customer**
1. Buka katalog dan detail produk.
2. Tekan **Pesan** (jika belum login, diarahkan ke halaman login).
3. Pilih jumlah dan kirim pesanan. Status awal `pending`, stok berkurang.
4. Datang ke lokasi merchant, ambil produk, dan bayar langsung.

**Status pesanan**

```
pending -> confirmed -> completed
   |           |
   +-----------+--> cancelled
```

Transisi yang sah hanya: `pending -> confirmed`, `pending -> cancelled`, `confirmed -> completed`, `confirmed -> cancelled`. Status `completed` dan `cancelled` bersifat final.

Customer tidak memiliki tombol batal pada versi awal. Untuk membatalkan pesanan, customer menghubungi merchant.

## Aturan Bisnis Penting

- Harga normal > 0; harga surplus > 0 dan <= harga normal; stok integer >= 0.
- Diskon dihitung otomatis di server:

  ```
  diskon (%) = ((harga_normal - harga_surplus) / harga_normal) x 100
  ```

  Contoh: normal Rp20.000, surplus Rp12.000, diskon 40%.
- Produk tampil di katalog hanya jika `active`, stok > 0, dan tenggat pickup belum lewat.
- Total pesanan dihitung server: `harga_surplus x jumlah`. Harga disimpan sebagai snapshot di `order_items`.
- Satu pesanan hanya untuk satu produk.
- Stok dikurangi saat pesanan dibuat dan dikembalikan **satu kali** jika pesanan dibatalkan.
- Pembuatan pesanan dan perubahan status memakai DB transaction dengan `lockForUpdate()` agar aman dari race condition.
- Produk yang sudah memiliki riwayat pesanan harus dinonaktifkan, tidak boleh dihapus.
- Merchant hanya dapat mengelola produk dan pesanan miliknya; customer hanya dapat melihat pesanannya sendiri.

## Struktur Database

Lima tabel inti:

| Tabel | Fungsi |
|---|---|
| `users` | Akun merchant dan customer (kolom `role`, `address`, `phone`) |
| `categories` | Kategori produk (diisi seeder) |
| `products` | Produk surplus milik merchant |
| `orders` | Transaksi customer |
| `order_items` | Rincian produk dan snapshot harga |

Relasi:

```
User (merchant) 1 --- many Product
Category        1 --- many Product
User (customer) 1 --- many Order
Order           1 --- many OrderItem
Product         1 --- many OrderItem
```

## Pengujian

Jalankan seluruh test:

```bash
php artisan test
```

Skenario utama yang diuji:

- Registrasi customer dan penolakan field `role` dari input pengguna.
- Customer tidak dapat mengakses route merchant.
- Merchant membuat produk valid; harga surplus lebih tinggi dari normal ditolak.
- Merchant tidak dapat mengubah produk atau memproses pesanan milik merchant lain.
- Pesan tanpa login dialihkan ke login.
- Pesan dengan stok tersedia mengurangi stok; pesan melebihi stok ditolak.
- Konfirmasi, penyelesaian, dan pembatalan pesanan; stok kembali tepat satu kali.
- Pesanan `completed` tidak dapat dibatalkan.
- Produk dengan riwayat pesanan tidak dapat dihapus.
- Impact Dashboard hanya menghitung pesanan `completed` milik merchant bersangkutan.

## Screenshot

> Tambahkan screenshot setelah aplikasi selesai. Simpan gambar di folder `docs/screenshots/`.

| Halaman | Screenshot |
|---|---|
| Halaman utama | `![Halaman utama](docs/screenshots/home.png)` |
| Katalog | `![Katalog](docs/screenshots/catalog.png)` |
| Detail produk | `![Detail produk](docs/screenshots/product-detail.png)` |
| Dashboard merchant | `![Dashboard merchant](docs/screenshots/merchant-dashboard.png)` |
| Daftar pesanan | `![Pesanan](docs/screenshots/orders.png)` |

## Batasan MVP

- Pembayaran hanya langsung saat pickup; tidak ada payment gateway atau status pembayaran.
- Customer mengambil sendiri; tidak ada kurir, ongkir, peta, atau GPS.
- Tidak ada role admin; akun merchant dan kategori dibuat lewat seeder.
- Customer tidak dapat membatalkan pesanan sendiri.
- Tidak ada job otomatis: pesanan yang melewati tenggat pickup dibatalkan manual oleh merchant.
- Impact Dashboard hanya menampilkan jumlah pesanan selesai dan unit tersalurkan; tidak ada klaim berat sampah atau emisi karbon.
- Tidak ada chat, review, kupon, notifikasi, AI, atau aplikasi mobile.

## Rencana Pengembangan

| Batasan sekarang | Pengembangan berikutnya |
|---|---|
| Bayar langsung saat pickup | Integrasi QRIS/payment gateway |
| Customer mengambil sendiri | Integrasi kurir dan delivery |
| Katalog sederhana | Peta, lokasi, filter jarak |
| Status pesanan dasar | Tombol batal customer, pembatalan otomatis, notifikasi, riwayat lengkap |
| Impact berupa jumlah unit | Pengukuran berat dan dampak lingkungan dengan metode tervalidasi |
| Tanpa panel admin | Panel admin, pendaftaran merchant, manajemen kategori |
| Tanpa prediksi | Analitik dan prediksi surplus |
| Web responsive | PWA atau aplikasi mobile |

## Catatan Keamanan Pangan

Kelayakan pangan tetap menjadi tanggung jawab merchant. Produk tidak boleh melewati tanggal kedaluwarsa dan harus ditangani sesuai ketentuan penyimpanan. Sistem MVP ini tidak melakukan sertifikasi keamanan pangan.

---

Dibuat sebagai proyek MVP: **Replate - Rancang Bangun Aplikasi Web Pengelolaan dan Penjualan Makanan Surplus Berbasis Laravel 13**.
