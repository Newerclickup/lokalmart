# GAP ANALYSIS LOKALMART

## 1. Tujuan

Gap Analysis dilakukan untuk mengetahui kesesuaian antara kebutuhan sistem dengan fitur yang telah dikembangkan pada aplikasi LokalMart. Analisis ini bertujuan untuk mengidentifikasi fitur yang sudah tersedia, fitur yang masih perlu diverifikasi, serta bagian dokumentasi dan pengujian yang perlu dilengkapi.

Hasil analisis digunakan sebagai acuan dalam proses pengembangan dan penyempurnaan aplikasi agar sesuai dengan kebutuhan sistem e-commerce UMKM.

## 2. Ruang Lingkup Analisis

Analisis dilakukan terhadap aplikasi LokalMart yang merupakan platform e-commerce berbasis web untuk membantu proses penjualan produk UMKM secara online.

Pemeriksaan mencakup beberapa aspek berikut:

1. Autentikasi dan hak akses pengguna.
2. Katalog, pencarian, dan filter produk.
3. Pengelolaan kategori dan produk.
4. Keranjang belanja dan checkout.
5. Pembayaran dan pengelolaan pesanan.
6. Dashboard dan laporan penjualan.
7. Keamanan sistem.
8. Struktur basis data.
9. Pengujian aplikasi.
10. Dokumentasi dan deployment.

Sumber pemeriksaan meliputi source code repository GitHub, README, dokumentasi pada folder `docs`, serta tampilan aplikasi LokalMart yang telah di-deploy.

## 3. Hasil Gap Analysis

| No. | Kebutuhan/Fitur | Kondisi pada Proyek | Status | Tindak Lanjut |
|---|---|---|---|---|
| 1 | Registrasi dan login | Sistem menyediakan halaman masuk, pendaftaran akun, dan logout untuk pengguna. | Tersedia | Memastikan proses autentikasi berjalan dengan benar. |
| 2 | Hak akses pengguna | Sistem membedakan Administrator Toko dan Pelanggan menggunakan middleware autentikasi dan role admin. | Tersedia | Memastikan setiap role hanya dapat mengakses halaman sesuai haknya. |
| 3 | Katalog produk | Halaman utama menampilkan katalog produk UMKM beserta nama, kategori, harga, gambar, dan stok. | Tersedia | Memastikan seluruh detail produk ditampilkan dengan benar. |
| 4 | Detail produk | Pengguna dapat membuka halaman detail produk melalui katalog. | Tersedia pada kode | Memeriksa informasi produk dan kondisi produk tidak ditemukan. |
| 5 | Pencarian produk | Halaman katalog menyediakan fasilitas pencarian produk. | Tersedia | Memastikan pencarian berdasarkan kata kunci memberikan hasil yang sesuai. |
| 6 | Filter dan pengurutan | Tersedia filter kategori, rentang harga, dan pilihan pengurutan produk. | Tersedia | Menguji kombinasi filter dan hasil pengurutan. |
| 7 | Pengelolaan kategori | Administrator memiliki fitur CRUD kategori produk. | Tersedia pada kode | Menguji tambah, lihat, ubah, dan hapus kategori. |
| 8 | Pengelolaan produk | Administrator memiliki fitur CRUD produk, termasuk pengelolaan gambar. | Tersedia pada kode | Menguji pengelolaan data produk dan validasi input. |
| 9 | Pengelolaan stok | Administrator dapat mengelola stok produk. Sistem juga memiliki mekanisme pengamanan stok ketika transaksi berlangsung. | Tersedia pada kode | Menguji perubahan stok dan kesesuaian stok setelah transaksi. |
| 10 | Keranjang belanja | Pelanggan dapat menambahkan produk, mengubah jumlah, melihat, dan menghapus item keranjang. | Tersedia pada kode | Menguji seluruh fungsi keranjang dan validasi jumlah produk. |
| 11 | Checkout | Sistem menyediakan proses checkout dengan transaksi database dan penguncian stok menggunakan `lockForUpdate`. | Tersedia pada kode | Menguji checkout berhasil, keranjang kosong, dan stok tidak mencukupi. |
| 12 | Pembayaran | Sistem menggunakan mekanisme simulasi pembayaran, bukan transaksi keuangan nyata. | Tersedia | Menguji proses simulasi pembayaran dan perubahan status pesanan. |
| 13 | Riwayat pesanan | Pelanggan dapat melihat daftar dan detail pesanan melalui halaman pesanan saya. | Tersedia pada kode | Memastikan pelanggan hanya dapat mengakses pesanan miliknya sendiri. |
| 14 | Pembatalan pesanan | Sistem menyediakan fitur pembatalan pesanan dengan ketentuan status tertentu. | Tersedia pada kode | Menguji pembatalan dan pengembalian stok sesuai aturan sistem. |
| 15 | Pengelolaan pesanan admin | Administrator dapat melihat detail pesanan dan memperbarui status menggunakan mekanisme state machine. | Tersedia pada kode | Menguji perubahan status yang valid dan penolakan perubahan yang tidak valid. |
| 16 | Dashboard admin | Dashboard menyediakan ringkasan omzet dan informasi stok menipis. | Tersedia pada kode | Memastikan data dashboard sesuai dengan data transaksi dan produk. |
| 17 | Laporan penjualan | Sistem menyediakan halaman laporan penjualan untuk Administrator Toko. | Tersedia pada kode | Memeriksa kesesuaian data laporan dengan transaksi yang tersimpan. |
| 18 | Keamanan sistem | Terdapat middleware role admin, proteksi CSRF, pencegahan akses data tanpa hak (anti-IDOR), dan pengamanan transaksi stok. | Tersedia pada kode | Melakukan pengujian akses tanpa izin dan keamanan data pengguna. |
| 19 | Struktur basis data | Sistem menggunakan MySQL 8.0 dengan tabel yang saling berhubungan untuk mendukung proses aplikasi. | Perlu verifikasi | Mencocokkan ERD dan data dictionary dengan seluruh migration aktual. |
| 20 | Pengujian aplikasi | Repository telah memiliki dokumentasi `docs/testing.md`. | Perlu verifikasi | Memastikan seluruh skenario pengujian memiliki hasil aktual dan bukti pengujian. |
| 21 | Tampilan responsif | Antarmuka menggunakan Blade dan Tailwind CSS untuk mendukung tampilan aplikasi. | Perlu verifikasi | Memeriksa tampilan pada desktop dan perangkat seluler. |
| 22 | Deployment | Aplikasi telah tersedia secara online dan repository menyediakan konfigurasi Docker Compose. | Tersedia | Memastikan dokumentasi deployment sesuai dengan konfigurasi terbaru. |
| 23 | Panduan pengguna | Repository telah menyediakan dokumentasi `docs/panduan-pengguna.md`. | Tersedia | Memastikan panduan mencakup penggunaan untuk Administrator Toko dan Pelanggan. |
| 24 | Dokumentasi keamanan | Repository menyediakan dokumentasi `docs/keamanan.md`. | Tersedia | Menyesuaikan dokumentasi dengan mekanisme keamanan yang diterapkan. |

**Keterangan status:**
- **Tersedia:** Fitur atau dokumentasi telah ditemukan pada aplikasi atau repository.
- **Tersedia pada kode:** Implementasi atau route telah ditemukan pada source code, tetapi masih perlu dipastikan melalui pengujian.
- **Perlu verifikasi:** Fitur atau kualitasnya masih harus diperiksa lebih lanjut agar dapat dipastikan sesuai kebutuhan.

## 4. Analisis Kesenjangan

Berdasarkan hasil pemeriksaan aplikasi dan repository GitHub, sebagian besar fitur utama LokalMart telah tersedia dalam implementasi sistem.

Beberapa bagian yang masih perlu mendapatkan perhatian adalah sebagai berikut.

### 4.1 Pengujian Fungsional

Fitur utama seperti pencarian, filter produk, pengelolaan kategori, pengelolaan produk, keranjang, checkout, dan pesanan perlu diperiksa melalui pengujian langsung.

Pengujian juga perlu mencakup kondisi kesalahan, seperti jumlah stok yang tidak mencukupi, data input yang tidak valid, dan pembatalan pesanan yang tidak sesuai ketentuan.

### 4.2 Keamanan dan Hak Akses

Meskipun sistem telah menerapkan middleware role admin, proteksi CSRF, dan mekanisme pencegahan akses data tanpa hak, pengujian tetap diperlukan untuk memastikan pelanggan tidak dapat mengakses halaman administrator maupun data pesanan pengguna lain.

### 4.3 Struktur Basis Data

Dokumentasi ERD perlu disesuaikan dengan struktur database yang sebenarnya. Setiap tabel harus memiliki atribut, primary key, foreign key, tipe data, dan hubungan antartabel yang sesuai dengan migration.

Data dictionary juga perlu menjelaskan fungsi setiap tabel dan kolom yang digunakan.

### 4.4 Tampilan dan Responsivitas

Pengujian tampilan perlu dilakukan pada beberapa ukuran layar, terutama halaman katalog, detail produk, keranjang, checkout, login, dashboard administrator, dan laporan penjualan.

### 4.5 Kelengkapan Dokumentasi

Dokumentasi proyek telah mencakup analisis, ERD, deployment, keamanan, panduan pengguna, dan pengujian. Setiap dokumen perlu diperiksa kembali agar informasi yang disampaikan sesuai dengan implementasi aplikasi terbaru.

## 5. Prioritas Tindak Lanjut

| Prioritas | Pekerjaan | Tujuan |
|---|---|---|
| Tinggi | Pengujian alur transaksi pelanggan | Memastikan proses katalog, keranjang, checkout, pembayaran simulasi, dan pesanan berjalan sesuai kebutuhan. |
| Tinggi | Pengujian hak akses | Memastikan pembatasan akses Administrator Toko dan Pelanggan berjalan dengan benar. |
| Tinggi | Pengujian stok dan pembatalan pesanan | Memastikan stok tidak melebihi atau kurang dari ketentuan sistem. |
| Tinggi | Penyempurnaan dokumen ERD dan data dictionary | Menyesuaikan dokumentasi dengan struktur database aktual. |
| Sedang | Pemeriksaan laporan penjualan | Memastikan informasi laporan sesuai dengan data transaksi. |
| Sedang | Pengujian responsivitas | Memastikan aplikasi dapat digunakan pada desktop dan perangkat seluler. |
| Sedang | Penyempurnaan dokumentasi | Menjaga kesesuaian analisis, panduan pengguna, keamanan, dan deployment dengan kondisi aplikasi. |

## 6. Kesimpulan

Berdasarkan hasil Gap Analysis, aplikasi LokalMart telah memiliki sebagian besar komponen utama yang dibutuhkan dalam sistem e-commerce UMKM. Fitur yang tersedia mencakup autentikasi pengguna, pembagian hak akses, katalog produk, pencarian, filter, pengelolaan kategori dan produk, keranjang belanja, checkout, pembayaran simulasi, pengelolaan pesanan, dashboard, serta laporan penjualan.

Dari sisi teknologi, aplikasi dikembangkan menggunakan Laravel 12, PHP 8.3, Blade, Tailwind CSS, MySQL 8.0, dan Docker. Sistem juga telah menerapkan beberapa mekanisme keamanan, seperti middleware role, proteksi CSRF, pencegahan akses data tanpa hak, serta pengamanan stok dalam proses transaksi.

Meskipun sebagian besar fitur telah tersedia pada implementasi, masih diperlukan pemeriksaan dan pengujian untuk memastikan setiap fungsi berjalan sesuai kebutuhan. Penyempurnaan dokumentasi ERD, data dictionary, pengujian fungsional, dan pemeriksaan responsivitas juga menjadi bagian yang perlu diperhatikan.

Dengan demikian, hasil Gap Analysis ini dapat digunakan sebagai dasar evaluasi dan penyempurnaan aplikasi LokalMart sebelum proyek dinyatakan selesai.

## 7. Sumber Pemeriksaan

1. Repository GitHub LokalMart: https://github.com/Newerclickup/lokalmart
2. README proyek LokalMart.
3. Dokumentasi `docs/erd.md`.
4. Dokumentasi `docs/testing.md`.
5. Dokumentasi `docs/deployment.md`.
6. Dokumentasi `docs/keamanan.md`.
7. Dokumentasi `docs/panduan-pengguna.md`.
8. Aplikasi LokalMart: https://lokalmart.farahnoidd.my.id/
