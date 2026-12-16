# E-COMMERCE TAS (LUXE) — Sistem Aplikasi E-Commerce Penjualan Tas Berbasis Web

Aplikasi **Sistem Informasi E-Commerce Penjualan Tas (LUXE)** berbasis web yang dibangun menggunakan framework **Laravel** dan database **MySQL**. Aplikasi ini mengelola alur operasional penjualan tas secara menyeluruh, mulai dari registrasi dan eksplorasi katalog oleh pelanggan, pengelolaan keranjang belanja, *checkout* dengan perhitungan ongkir flat, pembaruan status pesanan oleh admin, pencatatan riwayat status dan notifikasi otomatis, pencetakan nota pesanan dengan barcode, hingga laporan rekapitulasi penjualan.

---

## Identitas Proyek

- **Nama Aplikasi:** E-Commerce Tas (LUXE)
- **Alamat Deploy:** https://ecommerce-tas.free.nf/ (InfinityFree)
- **Repository GitHub:** https://github.com/nadatugas/ecommerce-tas
- **Mata Kuliah:** Pemrograman Web
- **Dosen Pengampu:** Muchlis, S.Kom., M.Si
- **Program Studi:** Komputerisasi Akuntansi — Fakultas Ilmu Komputer, Universitas Prabumulih (2026)
- **Kelompok:** Kelompok 3
- **Anggota Kelompok & Pembagian Tugas:**
  - **Adelia Juliani** (`2024220003`) — PPT dan Makalah Bab III & IV
  - **Nada Rosalina** (`2024220010`) — Perancangan Sistem Keseluruhan, Wireframe, ERD, dan Hosting/Deploy
  - **Diah Astriani** (`2024220012`) — Use Case, Activity Diagram, Rancangan Tabel, dan Makalah Bab I & II

---

## Akun Demo

Gunakan akun berikut untuk pengujian sistem sesuai hak akses masing-masing:

### Admin
- **Email:** `admin@ecommerce.test`
- **Password:** `password123`

### Pelanggan
- **Email:** `pelanggan@ecommerce.test`
- **Password:** `password123`

---

## Fitur Utama

- **Autentikasi & Pembatasan Role (`Admin` & `Pelanggan`):** Registrasi pelanggan baru, login dengan validasi kredensial dan pengalihan otomatis sesuai *role*, logout, *password hashing*, proteksi CSRF, serta pembatasan hak akses rute menggunakan `RoleMiddleware`.
- **Halaman Publik & Opening Screen:** Layar pembuka (*opening screen*) pada halaman awal sebelum masuk ke beranda toko, informasi koleksi terbaru, pintasan kategori (*Tote*, *Sling*, *Clutch*, *Ransel*), katalog produk dengan pencarian kata kunci, filter kategori, filter harga maksimal, pengurutan produk, serta halaman detail produk beserta produk terkait.
- **Keranjang Belanja & Checkout Pelanggan:** Penambahan produk ke keranjang, pembaruan jumlah item dengan validasi ketersediaan stok, penghapusan item, perhitungan otomatis subtotal dan ongkir flat (`Rp 15.000`), pengisian alamat pengiriman serta catatan pesanan, pemilihan metode pembayaran (`Transfer`, `E-wallet`, `COD`), pembuatan kode pesanan unik (`ORD-YYMMDD-XXXX`), serta pengurangan stok otomatis menggunakan *database transaction*.
- **Riwayat Pesanan, Notifikasi & Profil Pelanggan:** Pemantauan daftar riwayat transaksi beserta status terkini (`menunggu`, `diproses`, `dikirim`, `selesai`, `dibatalkan`), panel notifikasi perubahan status secara otomatis, serta pengelolaan data diri (nama lengkap, email, nomor HP, alamat) dan pembaruan kata sandi.
- **Dashboard Admin:** Ringkasan metrik pesanan baru (`menunggu`), total pendapatan, jumlah produk dengan stok tipis (`<= 5`), jumlah pelanggan, grafik penjualan harian, serta daftar pesanan terbaru.
- **Manajemen Data Master & Transaksi (Admin):** Pengelolaan kategori tas (*CRUD*), pengelolaan produk tas beserta unggah foto dan pembaruan stok (*CRUD*), pengelolaan data pelanggan, pemrosesan pesanan beserta pencatatan histori perubahan status pada tabel `riwayat_status`, dan pembatalan pesanan yang mengembalikan stok produk secara otomatis.
- **Nota Pesanan dengan Barcode & Laporan Penjualan:** Pencetakan nota per pesanan pada panel admin yang dilengkapi barcode kode pesanan dan barcode item, serta rekapitulasi laporan penjualan berdasarkan rentang tanggal dengan fitur ekspor ke **PDF / Cetak** dan **Excel (CSV)**.

---

## Struktur Basis Data (MySQL)

Database `ecommerce_tas` terdiri dari 9 tabel utama aplikasi (beserta tabel bawaan Laravel seperti `migrations`, `cache`, dan `jobs`):

1. `pengguna` — Menyimpan data akun admin dan pelanggan (`id_pengguna`, `nama_lengkap`, `email`, `password_hash`, `no_hp`, `alamat`, `role`, `created_at`).
2. `kategori` — Menyimpan kategori produk tas (`id_kategori`, `nama_kategori`, `slug`, `deskripsi`).
3. `produk` — Menyimpan katalog produk tas, merek, harga, stok, foto, dan status aktif (`id_produk`, `id_kategori`, `nama_produk`, `merek`, `deskripsi`, `harga`, `stok`, `gambar`, `status_aktif`, `created_at`).
4. `keranjang` — Menyimpan daftar item sementara di keranjang belanja pelanggan (`id_keranjang`, `id_pengguna`, `id_produk`, `jumlah`, `created_at`).
5. `pesanan` — Menyimpan data transaksi checkout pelanggan (`id_pesanan`, `id_pengguna`, `kode_pesanan`, `tanggal_pesanan`, `total_harga`, `alamat_pengiriman`, `status_pesanan`, `catatan`).
6. `detail_pesanan` — Menyimpan rincian item produk pada setiap pesanan (`id_detail`, `id_pesanan`, `id_produk`, `jumlah`, `harga_satuan`, `subtotal`).
7. `pembayaran` — Menyimpan informasi metode dan status pembayaran pesanan (`id_pembayaran`, `id_pesanan`, `metode`, `jumlah_bayar`, `status_bayar`, `tanggal_bayar`).
8. `riwayat_status` — Mencatat rekam jejak perubahan status pesanan oleh admin (`id_riwayat`, `id_pesanan`, `id_admin`, `status_lama`, `status_baru`, `waktu_ubah`).
9. `notifikasi` — Menyimpan pemberitahuan sistem untuk admin dan pelanggan (`id_notif`, `id_pengguna`, `id_pesanan`, `pesan`, `dibaca`, `created_at`).

---

## Kebutuhan Sistem

- **PHP:** >= 8.2 (diuji pada PHP 8.4)
- **Framework:** Laravel (diuji pada Laravel 13)
- **Composer:** Versi terbaru
- **Database:** MySQL / MariaDB
- **Web Server / Environment Lokal:** Laragon (Apache/Nginx + MySQL)
- **Hosting Production:** InfinityFree (PHP & MySQL)
- **Browser:** Google Chrome, Microsoft Edge, atau Firefox versi terbaru

---

## Cara Instalasi

### 1. Instalasi di Lokal (Laragon)

1. Pastikan layanan **Apache** dan **MySQL** pada **Laragon** sudah dijalankan.
2. Buat database baru di MySQL / phpMyAdmin dengan nama `ecommerce_tas`.

### 2. Clone / Siapkan Proyek di Folder Laragon

Buka terminal di direktori `www` Laragon, lalu jalankan:

```bash
git clone [https://github.com/nadatugas/ecommerce-tas.git](https://github.com/nadatugas/ecommerce-tas.git)
cd ecommerce-tas
composer install
