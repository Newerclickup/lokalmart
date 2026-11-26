# LokalMart — Marketplace UMKM Nusantara

Aplikasi web e-commerce full-stack untuk toko UMKM tunggal menggunakan **Laravel 12**, **Blade**, **Tailwind CSS (Vite)**, **MySQL 8.0**, dan **Docker (PHP 8.3 + Apache)**.

## Fitur Utama
- **Pelanggan & Publik**: Katalog produk UMKM, pencarian, filter kategori & rentang harga, pengurutan, keranjang belanja, checkout transaksional (`lockForUpdate`), simulasi pembayaran, pelacakan & pembatalan pesanan.
- **Admin Toko**: Dashboard ringkasan omzet & stok menipis, CRUD Kategori, CRUD Produk + upload gambar, pengelolaan pesanan berbasis state machine, dan laporan penjualan.
- **Keamanan**: Anti race condition pada stok, validasi state machine status pesanan di server, anti-IDOR (`403`), middleware role `admin`, proteksi CSRF, dan database MySQL terisolasi di jaringan internal Docker.

## Menjalankan dengan Docker

1. Pastikan file `.env` (root) dan `src/.env` sudah tersedia (sudah disiapkan dari `.env.example`, sesuaikan bila perlu).
2. Build dan jalankan container:
   ```bash
   docker compose up -d --build
   ```
3. Jalankan migrasi database dan seeder data UMKM:
   ```bash
   docker compose exec app php artisan migrate --seed
   ```
4. Buka aplikasi di browser:
   `http://localhost:8080`

## Akun Dummy Seeder
- **Admin Toko**: `admin@lokalmart.test` / `Admin123!`
- **Pelanggan 1**: `budi@lokalmart.test` / `User123!`
- **Pelanggan 2**: `siti@lokalmart.test` / `User123!`
