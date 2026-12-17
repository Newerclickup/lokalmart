# DEPLOYMENT APLIKASI LOKALMART

## 1. Deskripsi

Deployment merupakan proses menjalankan dan mempublikasikan aplikasi agar dapat digunakan oleh pengguna. Aplikasi LokalMart dikembangkan menggunakan Laravel 12 dengan PHP 8.3, MySQL 8.0 sebagai database, serta Docker Compose untuk membantu pengelolaan lingkungan aplikasi.

Aplikasi LokalMart dapat dijalankan pada lingkungan lokal untuk keperluan pengembangan dan pengujian, serta dipublikasikan pada server agar dapat diakses melalui jaringan internet.

## 2. Teknologi yang Digunakan

| Teknologi | Fungsi |
|---|---|
| Laravel 12 | Framework backend aplikasi |
| PHP 8.3 | Bahasa pemrograman backend |
| MySQL 8.0 | Sistem manajemen basis data |
| Docker | Menjalankan aplikasi dalam container |
| Docker Compose | Mengelola container aplikasi dan database |
| Blade | Template halaman aplikasi |
| Tailwind CSS | Pengaturan tampilan antarmuka |

## 3. Persiapan Lingkungan

Sebelum menjalankan aplikasi LokalMart, beberapa perangkat lunak yang perlu disiapkan adalah:

1. Docker Desktop.
2. Git.
3. Web browser.
4. Repository GitHub LokalMart.

Pastikan Docker Desktop sudah berjalan sebelum menjalankan perintah Docker.

## 4. Menjalankan Aplikasi di Lingkungan Lokal

### 4.1 Mengambil Source Code

Clone repository LokalMart menggunakan perintah:

```bash
git clone https://github.com/Newerclickup/lokalmart.git
```

Masuk ke direktori proyek:

```bash
cd lokalmart
```

### 4.2 Konfigurasi Environment

Pastikan file `.env` tersedia dan konfigurasi aplikasi telah disesuaikan dengan lingkungan Docker.

Konfigurasi mencakup:

- APP_ENV
- APP_DEBUG
- APP_URL
- DB_CONNECTION
- DB_HOST
- DB_PORT
- DB_DATABASE
- DB_USERNAME
- DB_PASSWORD

Informasi sensitif seperti password database dan application key tidak boleh dimasukkan ke repository publik.

### 4.3 Menjalankan Docker Compose

Jalankan container menggunakan perintah:

```bash
docker compose up -d --build
```

Periksa kondisi container:

```bash
docker compose ps
```

Pastikan container aplikasi dan database berjalan dengan baik.

### 4.4 Menyiapkan Database

Jalankan migration Laravel untuk membuat struktur tabel database:

```bash
docker exec lokalmart_app php artisan migrate
```

Jika aplikasi memerlukan penyimpanan file publik, jalankan:

```bash
docker exec lokalmart_app php artisan storage:link
```

### 4.5 Mengakses Aplikasi

Setelah container berjalan dan konfigurasi selesai, aplikasi dapat diakses melalui browser pada alamat:

http://localhost:8080

Alamat tersebut digunakan untuk menjalankan aplikasi LokalMart pada lingkungan lokal.

## 5. Deployment ke Server

Aplikasi LokalMart juga telah dipublikasikan agar dapat diakses melalui internet.

Secara umum, proses deployment mencakup beberapa tahapan:

1. Menyiapkan server dan lingkungan Docker.
2. Mengambil source code dari repository GitHub.
3. Mengatur file environment untuk kebutuhan server.
4. Menyiapkan database MySQL.
5. Menjalankan container aplikasi.
6. Menjalankan migration sesuai kondisi database.
7. Mengatur domain dan koneksi HTTPS.
8. Memeriksa aplikasi melalui browser.

Konfigurasi produksi harus menggunakan kredensial database yang aman dan menonaktifkan mode debug.

## 6. Pemeriksaan Setelah Deployment

Setelah aplikasi dijalankan, perlu dilakukan pemeriksaan untuk memastikan aplikasi dapat digunakan dengan baik.

Pemeriksaan meliputi:

1. Halaman utama dapat diakses.
2. Pengguna dapat melakukan registrasi dan login.
3. Katalog produk dapat ditampilkan.
4. Fitur pencarian dan filter dapat digunakan.
5. Keranjang belanja dapat digunakan.
6. Proses checkout dapat dijalankan.
7. Pembayaran simulasi dapat diproses.
8. Administrator dapat mengelola produk dan pesanan.
9. Dashboard dan laporan penjualan dapat ditampilkan.
10. Hak akses pengguna berjalan sesuai perannya.

## 7. Kesimpulan

Deployment aplikasi LokalMart dilakukan dengan memanfaatkan Docker Compose untuk menjalankan lingkungan aplikasi dan database. Penggunaan Docker membantu proses pengelolaan lingkungan pengembangan agar lebih terstruktur.

Selain dijalankan pada lingkungan lokal melalui alamat localhost, aplikasi LokalMart juga telah dipublikasikan sehingga dapat diakses secara online. Pemeriksaan setelah deployment diperlukan untuk memastikan seluruh fungsi aplikasi dapat digunakan sesuai kebutuhan.
