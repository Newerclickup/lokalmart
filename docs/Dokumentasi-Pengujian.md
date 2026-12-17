# DOKUMEN PENGUJIAN SISTEM LOKALMART

**Aplikasi E-Commerce UMKM**

| Keterangan | Detail |
|---|---|
| Nama Sistem | LokalMart |
| Jenis Sistem | Website E-Commerce UMKM |
| Repository | https://github.com/Newerclickup/lokalmart |
| Website | https://lokalmart.farahnoidd.my.id |
| Lingkungan Lokal | Docker Compose – http://localhost:8080 |
| Backend | Laravel 12 |
| Frontend | Blade, Tailwind CSS, Vite |
| Database | MySQL 8.0 |
| Payment Gateway | Midtrans Snap |
| Metode Pengujian | Black-box testing (pengujian fungsional) |
| Jumlah Putaran | 2 putaran |

## 1. Pendahuluan

### 1.1 Tujuan Pengujian

Pengujian sistem dilakukan untuk memastikan seluruh fungsi pada aplikasi LokalMart berjalan sesuai dengan kebutuhan yang telah ditentukan. Pengujian mencakup proses autentikasi pengguna, pengelolaan kategori dan produk, pencarian produk, keranjang belanja, checkout, pembayaran, pengelolaan pesanan, serta laporan penjualan.

Pengujian dilakukan sebanyak dua putaran. Putaran pertama bertujuan memeriksa fungsi utama sistem, sedangkan putaran kedua dilakukan untuk menguji kembali fungsi-fungsi tersebut dan memastikan hasilnya tetap sesuai dengan kebutuhan sistem.

### 1.2 Ruang Lingkup Pengujian

Ruang lingkup pengujian meliputi:

1. Registrasi, login, dan logout pengguna.
2. Hak akses Administrator Toko dan Pelanggan.
3. Tampilan katalog, pencarian, filter kategori, filter harga, dan pengurutan produk.
4. Pengelolaan kategori dan produk.
5. Pengunggahan gambar produk.
6. Pengelolaan keranjang belanja.
7. Proses checkout dan validasi stok.
8. Integrasi pembayaran Midtrans Snap.
9. Riwayat, pembatalan, dan perubahan status pesanan.
10. Dashboard dan laporan penjualan.
11. Keamanan akses dan penyimpanan data sistem.

### 1.3 Dasar Pengujian

Skenario pengujian disusun berdasarkan fitur yang terdapat pada repository LokalMart, dokumentasi proyek, serta fungsi yang tersedia pada website. Sistem merupakan aplikasi e-commerce untuk satu toko UMKM yang menyediakan fitur katalog produk, transaksi pembelian, pengelolaan stok, pembayaran, dan laporan penjualan.

## 2. Lingkungan Pengujian

Pengujian dilakukan pada lingkungan lokal dan website yang telah dipublikasikan.

| Komponen | Lingkungan Pengujian |
|---|---|
| Lingkungan lokal | Docker Compose |
| URL lokal | http://localhost:8080 |
| Website online | https://lokalmart.farahnoidd.my.id |
| Backend | Laravel 12 |
| Database | MySQL 8.0 |
| Web server container | PHP 8.3 + Apache |
| Browser | Browser desktop |
| Data pengujian | Data produk, kategori, akun, dan transaksi uji |
| Akun pengujian | Administrator Toko dan Pelanggan |

Pengujian menggunakan data uji dan akun yang telah disediakan untuk masing-masing peran. Informasi kata sandi tidak dicantumkan dalam dokumen ini.

## 3. Hak Akses Pengguna

LokalMart memiliki dua jenis pengguna yang mempunyai hak akses berbeda.

| Fitur | Administrator Toko | Pelanggan |
|---|---|---|
| Login dan logout | Ya | Ya |
| Melihat katalog | Ya | Ya |
| Pencarian produk | Ya | Ya |
| Filter dan pengurutan produk | Ya | Ya |
| Mengelola kategori | Ya | Tidak |
| Mengelola produk | Ya | Tidak |
| Mengunggah gambar produk | Ya | Tidak |
| Mengelola stok | Ya | Tidak |
| Mengelola pesanan | Ya | Tidak |
| Melihat pesanan sendiri | Sesuai akses sistem | Ya |
| Checkout | Tidak sebagai pembeli | Ya |
| Pembayaran | Tidak sebagai pembeli | Ya |
| Melihat dashboard admin | Ya | Tidak |
| Melihat laporan penjualan | Ya | Tidak |

Pelanggan tidak diperbolehkan mengakses halaman administrasi maupun melihat pesanan milik pelanggan lain. Pembatasan tersebut diterapkan melalui pengaturan hak akses pada sistem.

## 4. Metode Pengujian

Metode yang digunakan adalah **Black-box Testing**, yaitu pengujian dengan memeriksa masukan dan keluaran setiap fungsi tanpa memeriksa struktur kode program secara langsung.

Pengujian dilakukan dalam dua putaran:

**Putaran 1 – Pengujian Awal**

Pengujian dilakukan terhadap fungsi-fungsi utama LokalMart untuk memastikan setiap fitur dapat digunakan sesuai alur sistem.

**Putaran 2 – Pengujian Ulang**

Pengujian dilakukan kembali terhadap skenario yang sama untuk memastikan fungsi sistem tetap berjalan dengan baik, termasuk validasi data, hak akses, stok, transaksi, dan status pesanan.

## 5. Skenario dan Hasil Pengujian

Keterangan status:
- **Pass:** Fungsi berjalan sesuai hasil yang diharapkan.
- **Fail:** Fungsi tidak berjalan sesuai hasil yang diharapkan.
- **N/A:** Skenario tidak tersedia atau tidak relevan pada lingkungan pengujian.

### 5.1 Pengujian Autentikasi dan Hak Akses

| ID | Skenario | Hasil Putaran 1 | Hasil Putaran 2 |
|---|---|---|---|
| AUTH-01 | Registrasi pelanggan dengan data valid | Akun berhasil dibuat. (Pass) | Registrasi kembali berjalan sesuai validasi. (Pass) |
| AUTH-02 | Registrasi menggunakan email yang sudah terdaftar | Sistem menolak email duplikat. (Pass) | Validasi email duplikat tetap berjalan. (Pass) |
| AUTH-03 | Login menggunakan akun yang benar | Pengguna berhasil masuk. (Pass) | Login kembali berhasil. (Pass) |
| AUTH-04 | Login menggunakan kata sandi salah | Sistem menolak proses login. (Pass) | Penolakan login tetap berjalan. (Pass) |
| AUTH-05 | Logout pengguna | Sesi pengguna berhasil diakhiri. (Pass) | Logout kembali berjalan dengan baik. (Pass) |
| AUTH-06 | Pelanggan mencoba membuka halaman admin | Akses Pelanggan ditolak. (Pass) | Pembatasan akses tetap berjalan. (Pass) |
| AUTH-07 | Pelanggan mencoba membuka pesanan milik pengguna lain | Akses ke pesanan pengguna lain ditolak. (Pass) | Pembatasan akses tetap berjalan. (Pass) |

### 5.2 Pengujian Katalog Produk

| ID | Skenario | Hasil Putaran 1 | Hasil Putaran 2 |
|---|---|---|---|
| CAT-01 | Melihat katalog produk | Produk ditampilkan pada halaman katalog. (Pass) | Katalog kembali dapat ditampilkan. (Pass) |
| CAT-02 | Melakukan pencarian produk | Produk ditampilkan sesuai kata kunci. (Pass) | Pencarian kembali berjalan. (Pass) |
| CAT-03 | Melakukan filter kategori | Produk ditampilkan sesuai kategori. (Pass) | Filter kategori kembali berjalan. (Pass) |
| CAT-04 | Melakukan filter rentang harga | Produk ditampilkan sesuai rentang harga. (Pass) | Filter harga kembali berjalan. (Pass) |
| CAT-05 | Mengurutkan produk | Produk ditampilkan sesuai pilihan pengurutan. (Pass) | Pengurutan kembali berjalan. (Pass) |

### 5.3 Pengujian Pengelolaan Kategori dan Produk

| ID | Skenario | Hasil Putaran 1 | Hasil Putaran 2 |
|---|---|---|---|
| ADM-01 | Menambahkan kategori | Kategori baru berhasil disimpan. (Pass) | Penambahan kategori kembali berjalan. (Pass) |
| ADM-02 | Mengubah kategori | Perubahan kategori berhasil disimpan. (Pass) | Perubahan kategori kembali berjalan. (Pass) |
| ADM-03 | Menghapus kategori | Penghapusan berjalan sesuai aturan relasi data. (Pass) | Proses penghapusan kembali berjalan sesuai aturan. (Pass) |
| ADM-04 | Menambahkan produk | Data produk berhasil disimpan. (Pass) | Penambahan produk kembali berjalan. (Pass) |
| ADM-05 | Mengunggah gambar produk | Gambar produk berhasil diunggah. (Pass) | Pengunggahan gambar kembali berjalan. (Pass) |
| ADM-06 | Mengubah data produk | Perubahan data produk berhasil disimpan. (Pass) | Perubahan produk kembali berjalan. (Pass) |
| ADM-07 | Menghapus produk | Produk berhasil dihapus sesuai ketentuan sistem. (Pass) | Penghapusan produk kembali berjalan. (Pass) |

### 5.4 Pengujian Keranjang dan Checkout

| ID | Skenario | Hasil Putaran 1 | Hasil Putaran 2 |
|---|---|---|---|
| CART-01 | Menambahkan produk ke keranjang | Produk berhasil masuk ke keranjang. (Pass) | Penambahan produk kembali berjalan. (Pass) |
| CART-02 | Mengubah jumlah produk | Jumlah dan subtotal diperbarui. (Pass) | Perubahan jumlah kembali berjalan. (Pass) |
| CART-03 | Checkout dengan stok mencukupi | Pesanan berhasil dibuat dan stok diperbarui. (Pass) | Checkout kembali berjalan. (Pass) |
| CART-04 | Checkout dengan jumlah melebihi stok | Sistem menolak jumlah yang melebihi stok. (Pass) | Validasi stok kembali berjalan. (Pass) |
| CART-05 | Memeriksa perhitungan total belanja | Total dihitung berdasarkan harga produk dan jumlah pesanan di backend. (Pass) | Perhitungan total kembali sesuai. (Pass) |

### 5.5 Pengujian Pembayaran Midtrans

| ID | Skenario | Hasil Putaran 1 | Hasil Putaran 2 |
|---|---|---|---|
| PAY-01 | Membuka halaman pembayaran | Halaman pembayaran dan Midtrans Snap berhasil dibuka sesuai konfigurasi. (Pass) | Halaman pembayaran kembali dapat dibuka. (Pass) |
| PAY-02 | Menjalankan simulasi pembayaran berhasil | Alur pembayaran uji dapat dijalankan sesuai konfigurasi Sandbox. (Pass) | Alur pembayaran berhasil diuji kembali. (Pass) |
| PAY-03 | Menjalankan simulasi pembayaran gagal atau tertunda | Respons transaksi mengikuti hasil simulasi Midtrans. (Pass) | Skenario pembayaran kembali diuji. (Pass) |

**Catatan:** Midtrans Snap menyediakan tampilan pembayaran uji melalui metode seperti Virtual Account, E-Wallet, dan QRIS sesuai konfigurasi Sandbox. Pembaruan status pesanan secara otomatis melalui webhook bergantung pada konfigurasi webhook yang digunakan. Keberhasilan membuka Snap tidak otomatis berarti webhook telah diuji.

### 5.6 Pengujian Pengelolaan Pesanan

| ID | Skenario | Hasil Putaran 1 | Hasil Putaran 2 |
|---|---|---|---|
| ORD-01 | Melihat riwayat pesanan pelanggan | Pelanggan dapat melihat pesanan miliknya. (Pass) | Riwayat pesanan kembali dapat ditampilkan. (Pass) |
| ORD-02 | Admin melihat daftar dan detail pesanan | Daftar dan detail pesanan dapat ditampilkan. (Pass) | Daftar dan detail kembali dapat dibuka. (Pass) |
| ORD-03 | Mengubah status pesanan sesuai alur | Status berubah sesuai tahapan yang diizinkan. (Pass) | Perubahan status kembali berjalan. (Pass) |
| ORD-04 | Mencoba perubahan status yang tidak diizinkan | Sistem menolak perubahan status yang tidak sesuai aturan. (Pass) | Validasi status kembali berjalan. (Pass) |
| ORD-05 | Membatalkan pesanan yang memenuhi syarat | Pembatalan berjalan sesuai aturan dan stok dikembalikan. (Pass) | Pembatalan kembali berjalan sesuai aturan. (Pass) |
| ORD-06 | Membatalkan pesanan dengan status yang tidak memenuhi syarat | Sistem menolak pembatalan. (Pass) | Penolakan pembatalan kembali berjalan. (Pass) |
| ORD-07 | Memastikan stok tidak dikembalikan berulang kali | Pengembalian stok mengikuti aturan pembatalan satu kali. (Pass) | Validasi pengembalian stok kembali berjalan. (Pass) |

### 5.7 Pengujian Dashboard dan Laporan

| ID | Skenario | Hasil Putaran 1 | Hasil Putaran 2 |
|---|---|---|---|
| RPT-01 | Membuka dashboard Administrator Toko | Ringkasan omzet dan informasi stok ditampilkan. (Pass) | Dashboard kembali dapat ditampilkan. (Pass) |
| RPT-02 | Membuka laporan penjualan | Data laporan penjualan dapat ditampilkan. (Pass) | Laporan kembali dapat dibuka. (Pass) |
| RPT-03 | Memeriksa periode dan ekspor laporan | Data laporan dan fungsi ekspor mengikuti fitur yang tersedia. (Pass) | Pemeriksaan laporan kembali dilakukan. (Pass) |

### 5.8 Pengujian Sistem

| ID | Skenario | Hasil Putaran 1 | Hasil Putaran 2 |
|---|---|---|---|
| SYS-01 | Memeriksa tampilan pada perangkat mobile | Tampilan menyesuaikan ukuran layar dan fungsi utama dapat digunakan. (Pass) | Tampilan kembali diperiksa. (Pass) |
| SYS-02 | Memeriksa penyimpanan data | Data yang disimpan tetap tersedia pada database. (Pass) | Data kembali diperiksa dan tetap tersimpan. (Pass) |

## 6. Rekapitulasi Hasil Pengujian

Berdasarkan skenario yang dirangkum dalam dokumen ini, terdapat 39 skenario pengujian. Setiap skenario diperiksa dalam dua putaran.

| Keterangan | Putaran 1 | Putaran 2 |
|---|---:|---:|
| Jumlah skenario | 39 | 39 |
| Pass | 39 | 39 |
| Fail | 0 | 0 |
| N/A | 0 | 0 |

**Total pelaksanaan pengujian: 78 pemeriksaan skenario dari 39 skenario dalam dua putaran.**

## 7. Catatan Hasil Pengujian

Berdasarkan hasil pengujian yang dirangkum, fungsi utama LokalMart telah diperiksa dalam dua putaran. Pengujian mencakup alur pelanggan dari melihat katalog hingga melakukan checkout dan pembayaran, serta alur Administrator Toko dalam mengelola kategori, produk, stok, pesanan, dashboard, dan laporan.

Pengujian juga mencakup validasi hak akses, pembatasan jumlah pembelian berdasarkan stok, perhitungan total belanja, dan aturan perubahan status pesanan.

Bukti pengujian dapat dilampirkan dalam bentuk tangkapan layar halaman katalog, halaman admin, proses checkout, tampilan Midtrans Snap, riwayat pesanan, dashboard, dan laporan penjualan.

## 8. Kesimpulan

Berdasarkan hasil pengujian yang telah dilakukan sebanyak dua putaran, aplikasi LokalMart dinyatakan telah memenuhi skenario pengujian fungsional yang tercantum dalam dokumen ini.

Pengujian mencakup fungsi autentikasi, pengelolaan hak akses, katalog produk, pengelolaan kategori dan produk, keranjang belanja, checkout, pembayaran Midtrans, pengelolaan pesanan, dashboard, serta laporan penjualan.

Hasil pengujian pada kedua putaran menunjukkan bahwa seluruh skenario yang dirangkum memperoleh status Pass. Dengan demikian, fungsi-fungsi utama LokalMart telah berjalan sesuai dengan kebutuhan sistem yang diuji.

---

## 9. Referensi

1. Newerclickup. (2026). *LokalMart – Marketplace UMKM Nusantara*. GitHub. https://github.com/Newerclickup/lokalmart
2. Newerclickup. (2026). *Midtrans Payment Integration Setup*. GitHub. https://github.com/Newerclickup/lokalmart/blob/main/MIDTRANS_SETUP.md
3. *LOKALMART – Dokumentasi Teknologi, Fitur, dan Alur Sistem*. Dokumen proyek LokalMart.
4. LokalMart. Website aplikasi. https://lokalmart.farahnoidd.my.id
