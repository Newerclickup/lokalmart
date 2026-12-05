# Gap Analysis LokalMart

## 1. Tujuan

Dokumen ini digunakan untuk membandingkan kebutuhan fitur LokalMart dengan kondisi implementasi yang terlihat pada source code dan dokumentasi proyek. Hasil analisis menjadi acuan untuk menentukan bagian yang sudah tersedia, bagian yang masih perlu dilengkapi, dan bagian yang harus diuji sebelum aplikasi dinyatakan siap.

## 2. Ruang Lingkup Pemeriksaan

Pemeriksaan dilakukan berdasarkan source code proyek LokalMart, terutama:

- `README.md`
- `src/routes/web.php`
- `docs/erd.md`
- `docs/testing.md`
- struktur modul aplikasi yang terdapat pada folder `src`

**Catatan:** Status “tersedia pada kode” berarti fitur atau route-nya ditemukan pada source code/dokumentasi. Status tersebut belum otomatis berarti fitur sudah berhasil diuji melalui browser. Pengujian manual tetap diperlukan untuk memastikan hasilnya sesuai kebutuhan.

## 3. Tabel Gap Analysis

| No. | Kebutuhan/Fitur | Kondisi pada Proyek | Status | Gap / Tindak Lanjut |
|---|---|---|---|---|
| 1 | Autentikasi pengguna | Terdapat route masuk, daftar, dan keluar. README juga menjelaskan akun demo admin dan pelanggan. | Tersedia pada kode | Uji proses daftar, login dengan data benar/salah, logout, dan akses halaman setelah logout. |
| 2 | Hak akses berdasarkan role | Route panel admin menggunakan middleware `auth` dan `admin`. | Tersedia pada kode | Uji bahwa pelanggan tidak dapat membuka halaman `/admin/*` dan admin dapat mengakses panel admin. Catat hasil aktual, termasuk kode respons jika diuji melalui HTTP. |
| 3 | Katalog produk | Terdapat halaman katalog publik pada route `/` dan detail produk pada `/produk/{product:slug}`. | Tersedia pada kode | Uji tampilan katalog, detail produk, kondisi ketika produk tidak ditemukan, dan tampilan saat belum ada produk. |
| 4 | Pencarian dan filter produk | README menyebut pencarian, filter kategori, rentang harga, dan pengurutan produk. | Perlu verifikasi | Pastikan setiap pencarian, filter kategori, rentang harga, dan pengurutan benar-benar bekerja serta dapat digunakan bersamaan jika memang didukung. |
| 5 | Pengelolaan kategori | Admin memiliki resource route kategori selain halaman detail. | Tersedia pada kode | Uji tambah, lihat daftar, ubah, dan hapus kategori. Periksa juga validasi nama/slug dan perilaku saat kategori masih digunakan produk. |
| 6 | Pengelolaan produk | Admin memiliki resource route produk, termasuk route khusus untuk pembaruan stok. README menyebut unggah gambar produk. | Tersedia pada kode | Uji tambah, lihat daftar, ubah, hapus, pembaruan stok, validasi harga/stok, dan unggah gambar dengan format serta ukuran yang sesuai aturan aplikasi. |
| 7 | Keranjang belanja | Pengguna yang sudah login memiliki route untuk melihat, menambah, mengubah jumlah, dan menghapus item keranjang. | Tersedia pada kode | Uji seluruh operasi keranjang, termasuk jumlah barang, produk yang stoknya tidak cukup, serta kepemilikan item keranjang oleh pengguna yang sedang login. |
| 8 | Checkout | Terdapat route untuk menampilkan dan memproses checkout. README menyebut checkout transaksional dengan penguncian stok (`lockForUpdate`). | Tersedia pada kode | Uji checkout berhasil, keranjang kosong, stok tidak mencukupi, dan konsistensi jumlah stok setelah transaksi. |
| 9 | Simulasi pembayaran | Terdapat route pembayaran dan proses simulasi pembayaran untuk pesanan pelanggan. README menyebut pembayaran bersifat simulasi. | Tersedia pada kode | Uji pembayaran simulasi untuk pesanan yang memenuhi syarat dan pastikan tidak ada klaim integrasi payment gateway atau transaksi uang sungguhan. |
| 10 | Riwayat dan pelacakan pesanan pelanggan | Terdapat route daftar pesanan, detail pesanan, dan pembayaran pada bagian `/pesanan-saya`. | Tersedia pada kode | Uji daftar dan detail pesanan serta pastikan pelanggan hanya dapat melihat pesanan miliknya sendiri. |
| 11 | Pembatalan pesanan | Terdapat route pembatalan pesanan pelanggan. README menyebut pembatalan dapat mengembalikan stok. | Tersedia pada kode | Uji pembatalan pada status yang diizinkan dan pastikan stok diperbarui sesuai aturan. Uji juga penolakan pembatalan pada status yang tidak diizinkan. |
| 12 | Pengelolaan pesanan oleh admin | Admin memiliki route daftar pesanan, detail pesanan, dan pembaruan status. README menyebut pengelolaan status menggunakan state machine. | Tersedia pada kode | Uji perubahan status yang valid dan tidak valid, serta pastikan perubahan status tersimpan dengan benar. |
| 13 | Dashboard admin | Terdapat route `/admin/dashboard`. README menyebut ringkasan omzet dan stok menipis. | Tersedia pada kode | Verifikasi nilai ringkasan dengan data transaksi dan stok yang ada. Pastikan kondisi data kosong ditangani dengan baik. |
| 14 | Laporan penjualan | Terdapat route `/admin/reports` dan modul report admin. | Tersedia pada kode | Uji kesesuaian angka laporan dengan data pesanan/transaksi. Periksa filter periode apabila tersedia pada antarmuka. |
| 15 | Struktur basis data dan relasi | Dokumen ERD menyebut enam tabel utama: `users`, `categories`, `products`, `cart_items`, `orders`, dan `order_items`. | Perlu dilengkapi | `docs/erd.md` masih menyebut dirinya sebagai dokumen placeholder. Lengkapi ERD dengan atribut, primary key, foreign key, kardinalitas, dan aturan relasi berdasarkan migration/schema aktual. |
| 16 | Pengujian fungsional | `docs/testing.md` baru berisi empat skenario utama dan menyebut automated test dapat ditambahkan kemudian. | Belum memadai | Susun test case yang lebih rinci, minimal mencakup alur normal, validasi input, hak akses, stok, checkout, pembayaran, pesanan, dan laporan. Isi hasil aktual setelah pengujian dilakukan. |
| 17 | Pengujian keamanan akses data | README menyebut perlindungan anti-IDOR dengan respons `403`, middleware admin, dan CSRF. | Perlu verifikasi | Uji akses pelanggan terhadap pesanan pelanggan lain, akses pelanggan ke panel admin, dan permintaan yang tidak memiliki autentikasi. Jangan menyatakan aman hanya berdasarkan deskripsi README. |
| 18 | Tampilan responsif | Teknologi antarmuka menggunakan Blade dan Tailwind CSS. | Perlu verifikasi | Periksa halaman utama, detail produk, keranjang, checkout, login/register, dashboard admin, dan tabel admin pada ukuran desktop serta layar ponsel. |
| 19 | Deployment dengan Docker | README menyediakan langkah menjalankan aplikasi melalui Docker Compose dan URL lokal `http://localhost:8080`. | Tersedia pada dokumentasi | Jalankan ulang dari kondisi bersih dan pastikan container, koneksi database, migrasi, seeder, serta aplikasi dapat berjalan. |
| 20 | Panduan pengguna | Pada berkas yang diperiksa belum ditemukan panduan pengguna yang menjelaskan alur admin dan pelanggan dari awal sampai selesai. | Belum tersedia pada dokumen yang diperiksa | Buat `docs/panduan-pengguna.md` berisi langkah penggunaan untuk pelanggan dan admin, disertai tangkapan layar dari aplikasi yang benar-benar berjalan. |

## 4. Ringkasan Hasil

Berdasarkan pemeriksaan source code dan dokumentasi, LokalMart telah memiliki struktur fitur utama marketplace, yaitu autentikasi, pemisahan akses admin dan pelanggan, katalog produk, pengelolaan kategori dan produk, keranjang, checkout, simulasi pembayaran, pengelolaan pesanan, dashboard, dan laporan penjualan.

Namun, masih ada beberapa pekerjaan yang perlu diselesaikan sebelum proyek dinyatakan siap sepenuhnya:

1. Melengkapi dokumen ERD dengan diagram dan rincian atribut/relasi berdasarkan struktur database aktual.
2. Memperluas dokumen pengujian menjadi test case yang rinci dan mencatat hasil pengujian nyata.
3. Memverifikasi fungsi pencarian, filter, pengurutan, validasi, hak akses, stok, dan alur pesanan melalui pengujian manual.
4. Memeriksa responsivitas halaman pada desktop dan ponsel.
5. Membuat panduan pengguna untuk role pelanggan dan admin.
6. Memastikan prosedur Docker dapat dijalankan kembali dan dokumentasi deployment sesuai kondisi implementasi terbaru.

## 5. Prioritas Tindak Lanjut

| Prioritas | Pekerjaan | Alasan |
|---|---|---|
| Tinggi | Pengujian alur utama pelanggan: katalog, keranjang, checkout, pembayaran, dan pesanan | Alur ini merupakan fungsi inti marketplace dan harus dipastikan berjalan. |
| Tinggi | Pengujian role admin/pelanggan dan akses data pesanan | Penting untuk memastikan setiap pengguna hanya mengakses fitur dan data yang menjadi haknya. |
| Tinggi | Melengkapi test case dan hasil pengujian | Menjadi bukti bahwa fitur telah diperiksa, bukan hanya tercantum di source code. |
| Sedang | Melengkapi ERD dan data dictionary | Membantu menjelaskan struktur database dan hubungan antartabel. |
| Sedang | Membuat panduan pengguna | Memudahkan pengguna memahami alur aplikasi dan mendukung dokumentasi akhir. |
| Sedang | Pengujian responsivitas dan dokumentasi deployment | Memastikan aplikasi nyaman digunakan dan dapat dijalankan sesuai petunjuk. |

## 6. Kesimpulan

Secara struktur implementasi, LokalMart sudah mencakup sebagian besar fitur inti yang direncanakan. Kesenjangan utama yang terlihat dari berkas proyek bukan hanya penambahan fitur, tetapi juga kelengkapan dokumentasi dan pembuktian melalui pengujian. Oleh karena itu, tahap berikutnya difokuskan pada verifikasi langsung setiap alur, pencatatan hasil uji, penyempurnaan ERD, serta penyusunan panduan pengguna.

**Batasan analisis:** Dokumen ini disusun dari pemeriksaan source code dan dokumentasi proyek yang tersedia. Status fitur perlu diperbarui apabila hasil pengujian browser menunjukkan kondisi yang berbeda. Jangan mengubah status “perlu verifikasi” menjadi “berhasil” sebelum pengujian benar-benar dilakukan.
