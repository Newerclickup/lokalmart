# ANALISIS SISTEM LOKALMART

## 1. Deskripsi Sistem

LokalMart merupakan aplikasi e-commerce berbasis web yang dikembangkan untuk membantu proses penjualan produk UMKM secara online. Aplikasi ini menyediakan fasilitas bagi pelanggan untuk melihat katalog produk, mencari produk, mengelola keranjang belanja, melakukan checkout, dan melihat riwayat pesanan.

Selain menyediakan fitur untuk pelanggan, LokalMart juga memiliki halaman administrator yang digunakan untuk mengelola kategori, produk, stok, pesanan, dashboard, dan laporan penjualan.

Aplikasi ini dikembangkan menggunakan Laravel 12 sebagai framework backend, PHP 8.3 sebagai bahasa pemrograman, Blade sebagai template halaman, Tailwind CSS untuk tampilan antarmuka, dan MySQL 8.0 sebagai sistem basis data. Docker Compose digunakan untuk membantu menjalankan lingkungan aplikasi dan database.

## 2. Tujuan Sistem

Pengembangan aplikasi LokalMart memiliki beberapa tujuan, yaitu:

1. Memudahkan pelanggan dalam mencari dan melihat produk UMKM secara online.
2. Memudahkan pelanggan melakukan pemesanan produk melalui keranjang belanja dan checkout.
3. Membantu administrator dalam mengelola data kategori, produk, dan stok.
4. Mempermudah administrator dalam memantau pesanan dan memperbarui status transaksi.
5. Menyediakan informasi laporan penjualan untuk membantu pemantauan aktivitas penjualan.
6. Mengelola data pengguna dan transaksi secara terstruktur melalui basis data.

## 3. Aktor Sistem

Dalam aplikasi LokalMart terdapat dua aktor utama yang memiliki hak akses berbeda.

### 3.1 Administrator Toko

Administrator Toko merupakan pengguna yang bertanggung jawab mengelola operasional aplikasi. Administrator memiliki hak akses untuk:

- Login dan logout.
- Melihat dashboard administrator.
- Mengelola data kategori produk.
- Mengelola data produk.
- Mengatur informasi dan stok produk.
- Melihat dan mengelola pesanan pelanggan.
- Memperbarui status pesanan.
- Melihat laporan penjualan.

### 3.2 Pelanggan

Pelanggan merupakan pengguna yang menggunakan aplikasi untuk mencari dan membeli produk UMKM. Pelanggan memiliki hak akses untuk:

- Melakukan registrasi akun.
- Login dan logout.
- Melihat katalog produk.
- Melihat detail produk.
- Mencari dan memfilter produk.
- Menambahkan produk ke keranjang.
- Mengubah jumlah produk dalam keranjang.
- Menghapus produk dari keranjang.
- Melakukan checkout.
- Melakukan pembayaran simulasi.
- Melihat riwayat dan detail pesanan.
- Membatalkan pesanan sesuai ketentuan sistem.

## 4. Kebutuhan Fungsional

Kebutuhan fungsional merupakan kebutuhan yang menjelaskan fungsi atau layanan yang harus disediakan oleh aplikasi LokalMart.

| No. | Kode | Kebutuhan Fungsional |
|---|---|---|
| 1 | KF-01 | Sistem menyediakan fitur registrasi akun pelanggan. |
| 2 | KF-02 | Sistem menyediakan fitur login dan logout bagi pengguna. |
| 3 | KF-03 | Sistem membedakan hak akses Administrator Toko dan Pelanggan. |
| 4 | KF-04 | Sistem menampilkan katalog dan detail produk. |
| 5 | KF-05 | Sistem menyediakan pencarian dan filter produk berdasarkan kategori dan harga. |
| 6 | KF-06 | Administrator dapat menambah, melihat, mengubah, dan menghapus kategori. |
| 7 | KF-07 | Administrator dapat menambah, melihat, mengubah, dan menghapus produk. |
| 8 | KF-08 | Administrator dapat mengelola stok produk. |
| 9 | KF-09 | Pelanggan dapat menambahkan produk ke keranjang belanja. |
| 10 | KF-10 | Pelanggan dapat mengubah jumlah dan menghapus produk dari keranjang. |
| 11 | KF-11 | Sistem menyediakan proses checkout dan menghitung total pesanan berdasarkan data produk. |
| 12 | KF-12 | Sistem memeriksa ketersediaan stok sebelum menyimpan pesanan. |
| 13 | KF-13 | Sistem menyediakan mekanisme pembayaran simulasi. |
| 14 | KF-14 | Pelanggan dapat melihat riwayat dan detail pesanan. |
| 15 | KF-15 | Pelanggan dapat membatalkan pesanan sesuai ketentuan. |
| 16 | KF-16 | Administrator dapat melihat dan memperbarui status pesanan. |
| 17 | KF-17 | Sistem menyediakan dashboard administrator. |
| 18 | KF-18 | Sistem menyediakan laporan penjualan. |

## 5. Kebutuhan Nonfungsional

Kebutuhan nonfungsional menjelaskan kualitas dan batasan teknis yang harus diperhatikan dalam pengembangan aplikasi.

| No. | Aspek | Kebutuhan |
|---|---|---|
| 1 | Keamanan | Sistem menerapkan autentikasi dan pembatasan hak akses berdasarkan peran pengguna. |
| 2 | Keamanan Data | Sistem melindungi data pengguna dan mencegah akses terhadap data yang bukan hak pengguna. |
| 3 | Validasi | Sistem melakukan validasi terhadap data yang dimasukkan pengguna. |
| 4 | Integritas Data | Sistem menjaga konsistensi data produk, stok, keranjang, dan transaksi. |
| 5 | Responsivitas | Tampilan aplikasi menyesuaikan ukuran layar perangkat. |
| 6 | Basis Data | Sistem menggunakan MySQL 8.0 untuk menyimpan dan mengelola data. |
| 7 | Pemeliharaan | Sistem dikembangkan menggunakan Laravel 12 agar struktur aplikasi lebih terorganisasi. |
| 8 | Deployment | Sistem menggunakan Docker Compose untuk membantu pengelolaan lingkungan aplikasi. |

## 6. Aturan Bisnis

Aturan bisnis merupakan ketentuan yang harus diterapkan dalam proses operasional aplikasi LokalMart.

1. Pengguna harus melakukan registrasi dan login untuk menggunakan fitur yang memerlukan autentikasi.
2. Sistem membedakan akses Administrator Toko dan Pelanggan berdasarkan peran masing-masing.
3. Hanya Administrator Toko yang dapat mengelola kategori, produk, stok, dan pesanan.
4. Pelanggan hanya dapat mengakses keranjang dan pesanan miliknya sendiri.
5. Pelanggan tidak dapat melakukan pemesanan dengan jumlah melebihi stok produk yang tersedia.
6. Total pembayaran dihitung oleh sistem berdasarkan harga dan jumlah produk yang dipesan.
7. Data harga produk saat transaksi disimpan dalam detail pesanan agar riwayat harga pembelian tetap tercatat.
8. Pesanan memiliki status yang digunakan untuk memantau proses transaksi.
9. Pembayaran pada aplikasi menggunakan mekanisme simulasi sesuai implementasi sistem.
10. Pembatalan pesanan mengikuti ketentuan status pesanan yang berlaku pada aplikasi.
11. Perubahan stok harus memperhatikan transaksi pemesanan dan pembatalan agar jumlah stok tetap konsisten.

## 7. Perancangan Use Case Diagram

Use Case Diagram digunakan untuk menggambarkan hubungan antara aktor dengan fungsi-fungsi yang tersedia pada aplikasi LokalMart.

Terdapat dua aktor utama yang berinteraksi dengan sistem, yaitu Administrator Toko dan Pelanggan.

Administrator Toko memiliki hak akses untuk mengelola dashboard, kategori, produk, stok, pesanan, dan laporan penjualan.

Pelanggan dapat melakukan registrasi, login, melihat katalog, mencari produk, mengelola keranjang belanja, melakukan checkout, melakukan pembayaran simulasi, serta melihat dan membatalkan pesanan sesuai ketentuan sistem.

### Gambar 7.1 Use Case Diagram LokalMart

![Use Case Diagram](images/Use%20Case%20Diagram.png)

## 8. Perancangan Flowchart Sistem

Flowchart digunakan untuk menggambarkan urutan proses dan alur kerja pada aplikasi LokalMart. Diagram ini membantu menjelaskan proses yang dilakukan oleh masing-masing aktor serta interaksi antara pengguna dengan sistem.

Flowchart dibagi menjadi lima proses utama, yaitu tiga proses dari sisi pelanggan dan dua proses dari sisi Administrator Toko.

### 8.1 Flowchart Login dan Registrasi Pelanggan

Flowchart ini menggambarkan proses pelanggan melakukan registrasi akun atau login ke dalam aplikasi. Sistem memeriksa data autentikasi sebelum memberikan akses ke halaman pelanggan.

![Registrasi dan Login](images/Gambar_1_Registrasi_dan_Login.png)

**Gambar 8.1 Flowchart Login dan Registrasi Pelanggan**

### 8.2 Flowchart Belanja dan Keranjang Pelanggan

Flowchart ini menggambarkan proses pelanggan melihat katalog, memilih produk, menambahkan produk ke keranjang, serta mengubah atau menghapus jumlah produk yang dipilih.

![CRUD Keranjang Belanja](images/Gambar_2_CRUD_Keranjang_Belanja.png)

**Gambar 8.2 Flowchart Belanja dan Keranjang Pelanggan**

### 8.3 Flowchart Checkout dan Pembayaran

Flowchart ini menggambarkan proses pelanggan melakukan checkout. Sistem memeriksa ketersediaan stok, menghitung total pesanan, menyimpan transaksi, dan melanjutkan proses pembayaran simulasi.

![Katalog dan Checkout](images/Gambar_3_Katalog_dan_Checkout.png)

**Gambar 8.3 Flowchart Checkout dan Pembayaran**

### 8.4 Flowchart Pengelolaan Produk dan Kategori Administrator

Flowchart ini menggambarkan proses Administrator Toko mengelola data kategori dan produk, mulai dari melihat data, menambahkan data baru, mengubah informasi, hingga menghapus data sesuai ketentuan sistem.

![Pembayaran dan Pembatalan Pesanan](images/Gambar_4_Pembayaran_dan_Pembatalan_Pesanan.png)

**Gambar 8.4 Flowchart Pengelolaan Produk dan Kategori**

### 8.5 Flowchart Pengelolaan Status Pesanan Administrator

Flowchart ini menggambarkan proses Administrator Toko melihat pesanan pelanggan, memeriksa detail transaksi, dan memperbarui status pesanan sesuai alur yang telah ditentukan sistem.

![CRUD Kategori](images/Gambar_6_CRUD_Kategori.png)

**Gambar 8.5 Flowchart Pengelolaan Status Pesanan**

## 9. Kesimpulan

Berdasarkan hasil analisis, aplikasi LokalMart dirancang untuk mendukung proses penjualan produk UMKM secara online melalui dua jenis pengguna, yaitu Administrator Toko dan Pelanggan.

Sistem menyediakan fitur pengelolaan produk, kategori, stok, katalog, keranjang belanja, checkout, pembayaran simulasi, pengelolaan pesanan, dashboard, dan laporan penjualan.

Perancangan kebutuhan fungsional, kebutuhan nonfungsional, aturan bisnis, Use Case Diagram, dan Flowchart menjadi dasar dalam pengembangan aplikasi agar fungsi yang tersedia dapat berjalan sesuai kebutuhan sistem.
