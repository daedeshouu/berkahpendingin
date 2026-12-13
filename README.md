# Berkah Pendingin
 
Aplikasi web toko suku cadang dan peralatan pendingin (AC, kulkas, freezer) berbasis **Laravel 12**. Pengunjung dapat melihat katalog, pelanggan dapat memesan lewat keranjang, dan admin dapat mengelola produk, kategori, serta pesanan.
 
Proyek ini dibuat untuk memenuhi tugas **UAS Pemrograman Web**.
 
## Daftar Isi
 
- [Berkah Pendingin](#berkah-pendingin)
  - [Daftar Isi](#daftar-isi)
  - [Fitur](#fitur)
    - [Pengunjung (belum login)](#pengunjung-belum-login)
    - [User (pelanggan)](#user-pelanggan)
    - [Admin](#admin)
    - [Fitur umum](#fitur-umum)
  - [Teknologi](#teknologi)
  - [Data Contoh](#data-contoh)
  - [Akun Contoh](#akun-contoh)
  - [Menjalankan di Komputer Lokal](#menjalankan-di-komputer-lokal)
    - [Prasyarat](#prasyarat)
    - [Langkah](#langkah)
    - [Setelah `git pull`](#setelah-git-pull)
  - [Struktur Database](#struktur-database)
    - [Relasi](#relasi)
  - [Daftar Route](#daftar-route)
    - [Publik](#publik)
    - [User (harus login)](#user-harus-login)
    - [Admin (login sebagai admin)](#admin-login-sebagai-admin)
  - [Struktur Folder](#struktur-folder)
  - [Pemecahan Masalah](#pemecahan-masalah)
  - [Screenshot dan ERD](#screenshot-dan-erd)
 
 
## Fitur
 
### Pengunjung (belum login)
 
- **Katalog produk** di halaman utama, 12 produk per halaman.
- **Pencarian** berdasarkan nama produk.
- **Filter**: kategori, rentang harga, dan hanya produk yang stoknya tersedia.
- **Urutkan**: nama A-Z, harga termurah, harga termahal, terbaru.
- **Halaman detail produk**: gambar, harga per satuan, status stok, ketebalan (khusus kawat), deskripsi, dan produk terkait.
- **Register dan login** lewat menu titik tiga (⋮) di navbar, dengan tautan saling terhubung antara halaman login dan register.
- Produk dengan stok habis tampil pudar dan tidak bisa dipesan.
 
### User (pelanggan)
 
- **Memilih jumlah lewat popup** saat menekan tombol **+**, lengkap dengan tombol tambah/kurang, subtotal otomatis, dan batas stok.
- **Jumlah desimal** untuk produk tertentu, misalnya kawat per ons (contoh 5,2 ons) dan pipa per meter (contoh 2,5 meter).
- **Keranjang** dengan jumlah dan subtotal yang berubah otomatis tanpa tombol ubah, serta hapus item.
- **Checkout** dengan alamat pengiriman (wajib) dan catatan (opsional). Stok berkurang otomatis.
- **Pesanan Saya**: riwayat pesanan, status berwarna, dan halaman detail. User hanya dapat melihat pesanannya sendiri.
 
### Admin
 
- **Dashboard**: total produk, total pesanan, pesanan baru, pendapatan (dari pesanan selesai), pesanan terbaru, grafik status pesanan, daftar stok menipis, produk terlaris, produk per kategori, dan tombol aksi cepat.
- **CRUD Kategori**: nama unik, pencarian, pagination. Kategori yang masih memiliki produk tidak dapat dihapus.
- **CRUD Produk**: pencarian, filter kategori, pagination, upload gambar (maksimal 2 MB), validasi ketebalan kawat (0,15 sampai 1,60 mm), dan pengaturan produk yang boleh dibeli desimal. Produk yang sudah ada di data pesanan tidak dapat dihapus.
- **Manajemen Pesanan**: cari berdasarkan kode atau nama pelanggan, filter status, lihat detail, dan ubah status (diproses, dikirim, selesai, dibatalkan). Pembatalan mengembalikan stok, dan pesanan yang sudah dibatalkan tidak dapat diubah lagi.
 
### Fitur umum
 
- Validasi di sisi server dengan pesan kesalahan per kolom.
- Penanda isian wajib (tanda bintang merah) dan keterangan isian opsional.
- Notifikasi berupa popup di tengah atas layar yang hilang otomatis.
- Konfirmasi sebelum menghapus data.
- Tampilan responsif (desktop, tablet, ponsel).
- Proteksi halaman berdasarkan peran (admin dan user) menggunakan middleware.
 
## Teknologi
 
| Komponen | Keterangan |
|----------|------------|
| Framework | Laravel 12 |
| Bahasa | PHP 8.2 atau lebih baru |
| Database | MySQL |
| Tampilan | Blade, Bootstrap 5, Sass |
| Autentikasi | Laravel UI |
| Build aset | Vite (Node.js) |
 
## Data Contoh
 
Data awal dibuat oleh seeder (`php artisan migrate --seed`):
 
- **5 kategori**: Kawat, Komponen AC, Komponen Kulkas & Freezer, Bahan & Perlengkapan Instalasi, Peralatan Teknisi.
- **52 produk**:
  - 30 varian **kawat** dengan ketebalan 0,15 sampai 1,60 mm (kelipatan 0,05), dijual per ons dan boleh desimal.
  - 22 produk lain: Kapasitor AC, Remote AC, Kompresor Kulkas, Timer Defrost, Heater Defrost, Relay Kompresor, Overload Protector, Fan Motor Kulkas, Pipa Kapiler, Pipa Tembaga AC, Selang Pembuangan AC, Bracket Outdoor AC, Duct Tape, Flaring Nut, Isolasi Listrik, Freon R32, Freon R410A, Freon R134a, Manifold Gauge, Vacuum Pump, Pipa Flaring Tool, dan Copper Tube Cutter.
  - Produk yang dijual per meter (Pipa Kapiler, Pipa Tembaga AC, Selang Pembuangan AC) juga boleh dibeli dalam jumlah desimal.
- Harga dan stok pada seeder hanyalah contoh.
 
## Akun Contoh
 
| Peran | Email | Password |
|-------|-------|----------|
| Admin | admin@berkahpendingin.test | password |
| User | user@berkahpendingin.test | password |
 
> Akun ini hanya untuk pengembangan dan penilaian. Ganti password admin jika aplikasi dipakai di luar keperluan tugas.
 
## Menjalankan di Komputer Lokal
 
### Prasyarat
 
- PHP 8.2 atau lebih baru (ekstensi umum Laravel: mbstring, openssl, pdo_mysql, tokenizer, xml, ctype, fileinfo, bcmath)
- Composer
- Node.js dan npm
- MySQL (misalnya lewat Laragon di Windows atau XAMPP di macOS)
- Git
 
### Langkah
 
1. Clone repository lalu masuk ke foldernya.
 
   ```bash
   git clone https://github.com/daedeshouu/berkah-pendingin.git
   cd berkah-pendingin
   ```
 
2. Pasang dependensi PHP dan JavaScript.
 
   ```bash
   composer install
   npm install
   ```
 
3. Salin file environment lalu buat kunci aplikasi.
 
   ```bash
   # macOS / Linux
   cp .env.example .env
 
   # Windows (CMD / PowerShell)
   copy .env.example .env
 
   php artisan key:generate
   ```
 
4. Buat database kosong bernama `berkah_pendingin` di MySQL, lalu sesuaikan bagian database di `.env`.
 
   ```env
   APP_NAME="Berkah Pendingin"
   APP_LOCALE=id
 
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=berkah_pendingin
   DB_USERNAME=root
   DB_PASSWORD=
   ```
 
   Nilai yang mengandung spasi harus diapit tanda kutip. Hapus tanda `#` di depan baris `DB_` jika ada.
 
5. Buat tabel dan isi data contoh.
 
   ```bash
   php artisan migrate --seed
   ```
 
6. Hubungkan folder gambar dan bangun aset tampilan.
 
   ```bash
   php artisan storage:link
   npm run build
   ```
 
   Di Windows, jalankan `storage:link` dari terminal yang dibuka sebagai Administrator.
 
7. Jalankan server, lalu buka http://127.0.0.1:8000.
 
   ```bash
   php artisan serve
   ```
 
### Setelah `git pull`
 
```bash
composer install
npm install
npm run build
php artisan migrate
php artisan optimize:clear
```
 
## Struktur Database
 
Tabel utama aplikasi:
 
| Tabel | Kolom penting |
|-------|---------------|
| `users` | id, name, email, password, **role** (`admin` / `user`) |
| `kategoris` | id, nama (unik), deskripsi |
| `produks` | id, **kategori_id**, nama, ketebalan (khusus kawat), satuan, boleh_desimal, harga, stok (desimal), deskripsi, gambar |
| `pesanans` | id, **user_id**, kode (unik), total, status, alamat_pengiriman, catatan |
| `detail_pesanans` | id, **pesanan_id**, **produk_id**, jumlah (desimal), harga_satuan, subtotal |
 
Tabel bawaan Laravel (`sessions`, `cache`, `jobs`, `migrations`, dan sejenisnya) tidak termasuk dalam skema utama.
 
### Relasi
 
- `kategoris` 1 : N `produks`
- `users` 1 : N `pesanans`
- `pesanans` 1 : N `detail_pesanans`
- `produks` 1 : N `detail_pesanans`
 
Dengan demikian `pesanans` dan `produks` berhubungan banyak-ke-banyak melalui `detail_pesanans`. Keranjang belanja **tidak** disimpan sebagai tabel. Isinya berada di session dan baru dipindahkan ke `pesanans` serta `detail_pesanans` ketika checkout.
 
Status pesanan: `diproses`, `dikirim`, `selesai`, `dibatalkan`.
 
## Daftar Route
 
### Publik
 
| Method | URL | Keterangan |
|--------|-----|------------|
| GET | `/` | Katalog produk |
| GET | `/produk/{produk}` | Detail produk |
| GET | `/login`, `/register` | Halaman masuk dan daftar |
 
### User (harus login)
 
| Method | URL | Keterangan |
|--------|-----|------------|
| GET | `/keranjang` | Lihat keranjang |
| POST | `/keranjang/{produk}` | Tambah ke keranjang |
| PATCH | `/keranjang/{produk}` | Ubah jumlah |
| DELETE | `/keranjang/{produk}` | Hapus dari keranjang |
| POST | `/checkout` | Buat pesanan |
| GET | `/pesanan-saya` | Riwayat pesanan |
| GET | `/pesanan-saya/{pesanan}` | Detail pesanan |
 
### Admin (login sebagai admin)
 
| Method | URL | Keterangan |
|--------|-----|------------|
| GET | `/admin/dashboard` | Dashboard |
| Resource | `/admin/kategori` | CRUD kategori |
| Resource | `/admin/produk` | CRUD produk |
| GET, PUT | `/admin/pesanan`, `/admin/pesanan/{pesanan}` | Daftar, detail, dan ubah status pesanan |
 
## Struktur Folder
 
```text
app/
├── Http/
│   ├── Controllers/
│   │   ├── Admin/            DashboardController, KategoriController,
│   │   │                     ProdukController, PesananController
│   │   ├── HomeController.php        pengalih sesuai peran setelah login
│   │   ├── KatalogController.php     katalog dan detail produk
│   │   ├── KeranjangController.php
│   │   └── PesananController.php     checkout dan riwayat pesanan user
│   └── Middleware/AdminMiddleware.php
├── Models/                   Kategori, Produk, Pesanan, DetailPesanan, User
└── Support/Angka.php         format angka (5,2 / 20)
database/
├── migrations/
└── seeders/                  UserSeeder, KategoriSeeder, ProdukSeeder
resources/
├── sass/app.scss             tema tampilan
└── views/
    ├── layouts/app.blade.php
    ├── admin/                dashboard, kategori, produk, pesanan
    ├── auth/                 login, register
    ├── keranjang/, pesanan/, produk/
    └── katalog.blade.php, _produk_card, _qty_modal, _status
routes/web.php
```

## Pemecahan Masalah
 
| Gejala | Penyebab dan solusi |
|--------|---------------------|
| `Vite manifest not found` | Aset belum dibangun. Jalankan `npm run build`. |
| Gambar produk tidak tampil | Jalankan `php artisan storage:link`, dan pastikan file gambar serta catatannya di database ada. |
| `The environment file is invalid` | Nilai di `.env` yang mengandung spasi harus diberi tanda kutip, misalnya `APP_NAME="Berkah Pendingin"`. |
| Pesan soal database SQLite | Ubah `DB_CONNECTION=mysql` di `.env` dan hapus tanda `#` pada baris `DB_`. Lalu jalankan `php artisan config:clear`. |
| `419 Page Expired` | Muat ulang halaman dengan `Ctrl+Shift+R`, hapus cookie situs, lalu pastikan `APP_URL` sesuai alamat yang dibuka. |
| Error setelah `git pull` | Jalankan `composer install`, `npm install`, `npm run build`, `php artisan migrate`, dan `php artisan optimize:clear`. |
| Tampilan tidak berubah | Jalankan `php artisan view:clear` dan `npm run build`, lalu muat ulang tanpa cache. |
 
## Screenshot dan ERD
 
<!--
Setelah screenshot siap, simpan di folder docs/ lalu hapus tanda komentar pada baris di bawah.
 
### ERD
![ERD Berkah Pendingin](docs/erd.png)
 
### Tampilan Aplikasi
![Katalog](docs/katalog.png)
![Dashboard Admin](docs/dashboard-admin.png)
-->
 
---
 
Dibuat untuk tugas UAS Pemrograman Web.