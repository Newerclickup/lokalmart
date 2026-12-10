# Gap Analysis LokalMart

## 1. Tujuan

Dokumen ini membandingkan fitur wajib dan aturan bisnis pada tugas Proyek LokalMart dengan kondisi yang tercantum pada source code serta dokumentasi proyek. Hasilnya digunakan sebagai dasar pembagian pekerjaan, pembuatan issue, dan pemeriksaan sebelum aplikasi dinyatakan siap.

## 2. Ruang Lingkup dan Dasar Pemeriksaan

Pemeriksaan mengacu pada berkas dan struktur proyek yang disebutkan dalam dokumen proyek, yaitu:

- `README.md`
- `src/routes/web.php`
- `docs/erd.md`
- `docs/testing.md`
- struktur modul aplikasi pada folder `src`

**Catatan status:**

- **Ada**: fitur atau dukungan implementasinya ditemukan pada source code/dokumentasi yang diperiksa.
- **Sebagian**: fitur sudah memiliki sebagian implementasi atau dokumentasi, tetapi masih ada bagian yang harus dilengkapi atau diverifikasi.
- **Belum**: fitur atau dokumen yang dimaksud belum ditemukan pada berkas yang diperiksa.

Status **Ada** tidak otomatis berarti fitur sudah lulus pengujian browser. Hasil uji manual tetap harus dicatat pada `docs/testing.md`.

## 3. Tabel Gap Analysis Fitur

| No. | Fitur/Kebutuhan | Kondisi pada Proyek | Status | Penanggung Jawab | Gap / Tindak Lanjut |
|---:|---|---|---|---|---|
| 1 | Login, register, dan logout | Route masuk, daftar, dan keluar ditemukan. README juga menjelaskan akun demo admin dan pelanggan. | Ada | Tim Backend + Frontend | Uji pendaftaran, login dengan data benar dan salah, logout, serta akses halaman setelah logout. |
| 2 | Hak akses admin dan pelanggan | Route panel admin menggunakan middleware `auth` dan `admin`. | Ada | Tim Backend | Uji bahwa pelanggan tidak dapat membuka halaman `/admin/*` dan admin dapat mengakses panel admin. |
| 3 | Katalog dan detail produk | Terdapat halaman katalog publik pada route `/` dan detail produk pada `/produk/{product:slug}`. | Ada | Tim Backend + Frontend | Uji katalog, detail produk, produk yang tidak ditemukan, dan kondisi ketika belum ada produk. |
| 4 | Pencarian, filter, dan pengurutan produk | README menyebut pencarian, filter kategori, rentang harga, dan pengurutan produk. | Sebagian | Tim Backend + Frontend | Verifikasi masing-masing fungsi melalui browser. Periksa apakah pencarian, filter, dan pengurutan dapat digunakan bersamaan apabila memang didukung. |
| 5 | CRUD kategori | Admin memiliki resource route kategori. | Ada | Tim Backend + Frontend | Uji tambah, lihat daftar, ubah, dan hapus kategori. Periksa validasi nama/slug dan perilaku saat kategori masih digunakan produk. |
| 6 | CRUD produk dan unggah gambar | Admin memiliki resource route produk serta route khusus pembaruan stok. README menyebut unggah gambar produk. | Ada | Tim Backend + Frontend | Uji tambah, lihat, ubah, hapus, pembaruan stok, validasi harga/stok, dan unggah gambar sesuai batas format serta ukuran aplikasi. |
| 7 | Keranjang belanja | Terdapat route untuk melihat, menambah, mengubah jumlah, dan menghapus item keranjang bagi pengguna yang login. | Ada | Tim Backend + Frontend | Uji seluruh operasi keranjang, jumlah barang, stok yang tidak mencukupi, dan kepemilikan item keranjang. |
| 8 | Checkout | Terdapat route untuk menampilkan dan memproses checkout. README menyebut proses checkout transaksional dengan penguncian stok (`lockForUpdate`). | Ada | Tim Backend | Uji checkout berhasil, keranjang kosong, stok tidak mencukupi, dan konsistensi stok setelah transaksi. Pastikan total pesanan dihitung di backend. |
| 9 | Pembayaran simulasi | Terdapat route pembayaran dan proses simulasi pembayaran untuk pesanan pelanggan. README menyebut pembayaran bersifat simulasi. | Ada | Tim Backend + Frontend | Uji pembayaran untuk pesanan yang memenuhi syarat. Pastikan dokumentasi tidak menyatakan adanya payment gateway atau transaksi uang sungguhan. |
| 10 | Riwayat dan detail pesanan pelanggan | Terdapat route daftar pesanan, detail pesanan, dan pembayaran pada bagian `/pesanan-saya`. | Ada | Tim Backend + Frontend | Uji daftar dan detail pesanan serta pastikan pelanggan hanya dapat melihat pesanan miliknya sendiri. |
| 11 | Pembatalan pesanan | Terdapat route pembatalan pesanan pelanggan. README menyebut pembatalan dapat mengembalikan stok. | Ada | Tim Backend | Uji pembatalan pada status yang diizinkan dan pastikan stok diperbarui. Uji penolakan pembatalan pada status yang tidak diizinkan. |
| 12 | Pengelolaan pesanan oleh admin | Admin memiliki route daftar pesanan, detail pesanan, dan pembaruan status. README menyebut pengelolaan status menggunakan state machine. | Ada | Tim Backend + Frontend | Uji perubahan status yang valid dan tidak valid serta pastikan perubahan tersimpan dengan benar. |
| 13 | Dashboard admin | Terdapat route `/admin/dashboard`. README menyebut ringkasan omzet dan stok menipis. | Ada | Tim Backend + Frontend | Cocokkan angka ringkasan dengan data pesanan dan stok. Periksa tampilan ketika belum ada transaksi. |
| 14 | Laporan penjualan | Terdapat route `/admin/reports` dan modul laporan admin. | Ada | Tim Backend + Frontend | Cocokkan angka laporan dengan data pesanan/transaksi. Periksa filter periode apabila tersedia pada antarmuka. |
| 15 | Basis data dan relasi antartabel | `docs/erd.md` yang diperiksa menyebut enam tabel utama: `users`, `categories`, `products`, `cart_items`, `orders`, dan `order_items`. Dokumen ERD juga masih disebut sebagai placeholder. | Sebagian | A3 bersama A1 dan A5 | Periksa seluruh migration/schema aktual. Cocokkan jumlah tabel dengan ketentuan proyek (7 tabel), lalu lengkapi diagram, atribut, tipe data, primary key, foreign key, dan kardinalitas. Jangan menetapkan tabel ketujuh sebelum memeriksa migration. |
| 16 | Dokumen pengujian fungsional | `docs/testing.md` yang diperiksa baru berisi empat skenario utama dan menyebut automated test dapat ditambahkan kemudian. | Sebagian | A3 (QA) bersama tim pengembang | Tambahkan minimal 20 skenario sesuai instruksi, isi hasil aktual setelah pengujian, dan sertakan bukti untuk pengujian yang gagal atau perlu diperbaiki. |
| 17 | Keamanan akses dan data antar-pelanggan | README menyebut perlindungan anti-IDOR dengan respons `403`, middleware admin, dan CSRF. | Sebagian | Tim Backend; A3 melakukan pengujian | Uji pelanggan membuka pesanan pelanggan lain, pelanggan membuka panel admin, dan permintaan tanpa autentikasi. Catat hasil aktual; jangan menyatakan aman hanya berdasarkan keterangan README. |
| 18 | Tampilan responsif | Antarmuka menggunakan Blade dan Tailwind CSS, tetapi responsivitas tiap halaman belum dibuktikan dari berkas yang diperiksa. | Sebagian | Tim Frontend; A3 melakukan pemeriksaan | Periksa halaman utama, detail produk, keranjang, checkout, login/register, dashboard, dan tabel admin pada ukuran desktop serta ponsel. |
| 19 | Menjalankan aplikasi dengan Docker | README menyediakan langkah menjalankan aplikasi melalui Docker Compose dan URL lokal `http://localhost:8080`. | Sebagian | Tim Backend/Deployment | Jalankan ulang sesuai petunjuk dan pastikan container, koneksi database, migration, seeder, serta aplikasi berjalan. Dokumentasikan bila ada langkah yang masih perlu diperbaiki. |
| 20 | Panduan pengguna | Pada berkas yang diperiksa belum ditemukan panduan yang menjelaskan alur admin dan pelanggan dari awal sampai selesai. | Belum | A3 bersama tim pengembang | Buat `docs/panduan-pengguna.md` untuk admin dan pelanggan. Gunakan langkah yang sesuai dengan tampilan aplikasi yang benar-benar tersedia. |

## 4. Pemeriksaan Aturan Bisnis

| No. | Aturan Bisnis | Kondisi/Bukti pada Proyek | Status | Penanggung Jawab | Tindak Lanjut |
|---:|---|---|---|---|---|
| 1 | Jumlah produk yang dibeli tidak boleh melebihi stok tersedia. | README menyebut checkout menggunakan transaksi dan penguncian stok (`lockForUpdate`). | Ada | Tim Backend; A3 melakukan pengujian | Uji pembelian dengan jumlah sama dengan stok, melebihi stok, dan ketika stok berubah. Pastikan tidak terjadi stok minus. |
| 2 | Total pembayaran/pesanan dihitung oleh backend, bukan mempercayai nilai total dari browser. | Dokumen yang diperiksa belum memberikan bukti rinci mengenai validasi total di backend. | Sebagian | Tim Backend; A3 melakukan pengujian | Periksa proses checkout dan nilai total yang disimpan. Pastikan perubahan nilai dari sisi browser tidak mengubah total yang ditetapkan server. |
| 3 | Pelanggan hanya dapat melihat dan mengelola pesanan miliknya sendiri. | README menyebut perlindungan anti-IDOR; route pesanan berada pada area pelanggan yang login. | Sebagian | Tim Backend; A3 melakukan pengujian | Uji akses detail pesanan milik akun pelanggan lain dan catat hasil aktual. |
| 4 | Halaman admin hanya dapat diakses oleh admin yang sudah login. | Route panel admin menggunakan middleware `auth` dan `admin`. | Ada | Tim Backend; A3 melakukan pengujian | Uji akses sebagai tamu, pelanggan, dan admin. |
| 5 | Pembayaran pada aplikasi merupakan simulasi. | Route dan proses pembayaran simulasi ditemukan; README menyebut pembayaran bersifat simulasi. | Ada | Tim Backend + Frontend | Pastikan tampilan dan panduan menjelaskan bahwa pembayaran bukan transaksi uang sungguhan. |
| 6 | Perubahan status pesanan harus mengikuti alur/status yang diizinkan sistem. | README menyebut pengelolaan status menggunakan state machine. | Sebagian | Tim Backend; A3 melakukan pengujian | Uji transisi status yang valid dan tidak valid. Catat status awal, tindakan, serta hasil akhirnya. |
| 7 | Pembatalan pesanan mengikuti batas status yang diizinkan dan stok dikembalikan sesuai aturan. | README menyebut pembatalan dapat mengembalikan stok. | Sebagian | Tim Backend; A3 melakukan pengujian | Uji pembatalan pada beberapa status dan pastikan pengembalian stok tidak terjadi lebih dari satu kali. |

## 5. Ringkasan Hasil

Berdasarkan source code dan dokumentasi yang diperiksa, LokalMart telah memiliki struktur fitur utama marketplace, yaitu autentikasi, pemisahan akses admin dan pelanggan, katalog produk, pengelolaan kategori dan produk, keranjang, checkout, pembayaran simulasi, pengelolaan pesanan, dashboard, dan laporan penjualan.

Bagian yang masih perlu dilengkapi atau dibuktikan adalah pencarian/filter/pengurutan, detail struktur database, kelengkapan test case, keamanan akses data antar-pelanggan, responsivitas halaman, dan pengujian ulang prosedur Docker. Panduan pengguna belum ditemukan pada berkas yang diperiksa.

Pemeriksaan aturan bisnis juga menunjukkan bahwa beberapa aturan sudah disebutkan dalam dokumentasi proyek, tetapi tetap perlu dibuktikan melalui pengujian manual, terutama perhitungan total di backend, pembatasan akses pesanan antar-pelanggan, transisi status, dan pengembalian stok ketika pesanan dibatalkan.

## 6. Prioritas Tindak Lanjut

| Prioritas | Pekerjaan | Alasan |
|---|---|---|
| Tinggi | Uji alur pelanggan: katalog, keranjang, checkout, pembayaran, dan pesanan | Alur tersebut merupakan fungsi inti marketplace. |
| Tinggi | Uji role admin/pelanggan dan akses pesanan antar-pelanggan | Memastikan pengguna hanya dapat mengakses fitur dan data sesuai haknya. |
| Tinggi | Lengkapi minimal 20 test case dan catat hasil aktual | Menjadi bukti bahwa fitur telah diuji, bukan hanya tercantum pada source code. |
| Tinggi | Verifikasi perhitungan total di backend dan validasi stok | Mencegah nilai transaksi yang tidak sesuai dan pembelian melebihi stok. |
| Sedang | Cocokkan ERD dengan seluruh migration dan lengkapi kamus data | Memastikan dokumentasi database sesuai struktur aktual serta ketentuan 7 tabel. |
| Sedang | Buat panduan pengguna admin dan pelanggan | Membantu pengguna memahami cara menggunakan aplikasi. |
| Sedang | Uji responsivitas dan ulangi langkah deployment Docker | Memastikan aplikasi nyaman digunakan dan dapat dijalankan sesuai petunjuk. |

## 7. Kesimpulan

Secara struktur, LokalMart telah mencakup sebagian besar fitur inti yang dibutuhkan untuk marketplace UMKM. Kesenjangan yang terlihat tidak hanya berkaitan dengan fitur, tetapi juga kelengkapan dokumentasi dan bukti pengujian. Pekerjaan berikutnya adalah memverifikasi alur aplikasi melalui pengujian manual, melengkapi ERD berdasarkan migration aktual, menyelesaikan panduan pengguna, dan mencatat bug yang ditemukan sebagai GitHub Issue.

**Batasan analisis:** Dokumen ini dibuat berdasarkan source code dan dokumentasi proyek yang disebutkan pada bagian ruang lingkup. Status perlu diperbarui apabila hasil pengujian langsung menunjukkan kondisi yang berbeda. Jangan mengubah status menjadi **Ada** atau menyatakan pengujian berhasil sebelum hasilnya benar-benar diperiksa.

## 8. Catatan Pembagian Penanggung Jawab

Kolom penanggung jawab pada tabel menggunakan peran kerja (Tim Backend, Tim Frontend, dan A3) karena nama anggota yang bertanggung jawab pada setiap modul belum dicantumkan dalam dokumen sumber. Sebelum dikumpulkan, ganti atau lengkapi nama/peran tersebut sesuai pembagian tugas resmi kelompok. A3 mengoordinasikan gap analysis dan pengujian; implementasi perbaikan tetap dikerjakan oleh anggota/tim pemilik modul terkait.
