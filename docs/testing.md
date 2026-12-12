# Pengujian Manual LokalMart

## Ringkasan Putaran 1
50 skenario: **42 Pass, 5 Fail, 3 belum diuji**. Daftar bug ada di bagian bawah dokumen ini.

## Test Case
| ID | Skenario | Langkah | Hasil diharapkan | Hasil aktual (putaran 1) | Status P1 | Status P2 |
|---|---|---|---|---|---|---|
| TC-01 | Login: Login pelanggan valid | Buka /masuk, isi budi@lokalmart.test, Masuk | Masuk ke beranda | Diarahkan ke `/`, pesan: Berhasil masuk. Selamat berbelanja di LokalMart! | Pass | |
| TC-02 | Login: Password salah | Isi email benar, password salah | Ditolak dengan pesan | Tetap di `/masuk`, pesan: Email atau kata sandi yang Anda masukkan salah. | Pass | |
| TC-03 | Login: Login admin | Masuk sebagai admin | Masuk ke dashboard admin | Diarahkan ke `/admin/dashboard`, pesan: Selamat datang kembali, Admin Toko LokalMart! | Pass | |
| TC-04 | Login: Daftar akun baru | Buka /daftar, isi data valid | Akun pelanggan dibuat dan login | Akun dibuat dengan role `customer`, otomatis login, pesan: Pendaftaran berhasil! Selamat datang di LokalMart. | Pass | |
| TC-05 | Login: Daftar email terpakai | Daftar dengan email Budi | Ditolak | Ditolak, pesan: Email ini sudah terdaftar. Silakan gunakan email lain atau masuk. | Pass | |
| TC-06 | Login: Logout | Logout, buka /pesanan-saya | Diarahkan ke /masuk | Setelah logout, `/pesanan-saya` dialihkan ke `/masuk` | Pass | |
| TC-07 | Hak akses: Tamu membuka halaman pelanggan | Buka /keranjang dan /checkout | Diarahkan ke /masuk | `/keranjang` → `/masuk`, `/checkout` → `/masuk` | Pass | |
| TC-08 | Hak akses: Pelanggan membuka halaman admin | Buka URL /admin/* | 403 | HTTP [403, 403, 403, 403, 403] untuk dashboard, produk, pesanan, laporan, ekspor | Pass | |
| TC-09 | Hak akses: Pelanggan kirim aksi admin | POST /admin/categories | 403, data tidak berubah | HTTP 403, jumlah kategori tetap 5 | Pass | |
| TC-10 | CRUD: Tambah, ubah, hapus kategori | Menu Kategori | Semua berhasil | Tambah, ubah, hapus berhasil. Pesan terakhir: Kategori berhasil dihapus. | Pass | |
| TC-11 | CRUD: Hapus kategori berisi produk | Hapus kategori yang punya produk | Ditolak | Ditolak, pesan: Kategori "Kopi & Minuman" tidak dapat dihapus karena masih memiliki 3 produk terkait. Pindahkan atau hapus produk terlebih dahulu. | Pass | |
| TC-12 | CRUD: Tambah produk + gambar | Menu Produk, Tambah, unggah PNG | Tersimpan, gambar tampil | Produk tersimpan, gambar `products/…` dapat diakses (HTTP 200) | Pass | |
| TC-13 | CRUD: Ubah dan hapus produk | Ubah harga/stok, lalu hapus | Berhasil | Harga/stok jadi 17500/9, lalu produk terhapus | Pass | |
| TC-14 | CRUD: Upload file bukan gambar | Pilih .txt; kirim file palsu langsung | Ditolak | Di form muncul peringatan: Format tidak didukung. Pilih gambar JPG, PNG, atau WebP. Request langsung berisi file palsu `.png` juga ditolak server, tidak ada produk tersimpan | Pass | |
| TC-15 | Pencarian: Kata kunci ada | Cari 'Kopi' | Hasil relevan | Kopi Arabika Gayo tampil, produk tak relevan tidak tampil | Pass | |
| TC-16 | Pencarian: Kata kunci tidak ada | Cari 'zzzxqw' | Pesan kosong, tanpa error | Tanpa error, pesan: Belum ada produk yang sesuai dengan filter Anda. | Pass | |
| TC-17 | Pencarian: Filter + urutan | Kuliner, 30.000–70.000, termurah | Hasil sesuai dan terurut | Hanya Sambal Roa (42.000) lalu Kacang Mete (68.000); Keripik (24.000) tersaring | Pass | |
| TC-18 | Keranjang: Tambah dan ubah jumlah | Tambah 2 kopi + 1 sabun, klik + | Total benar | Jumlah kopi 3, total tampil Rp 253.000 (3×75.000 + 28.000) | Pass | |
| TC-19 | Keranjang: Hapus item | Klik Hapus | Item hilang, total diperbarui | Item terhapus, sisa 1 item, total Rp 225.000 | Pass | |
| TC-20 | Batas stok: Jumlah melebihi stok | Tambah 5 tas (stok 4) | Ditolak | Ditolak, pesan: Jumlah melebihi stok tersedia. Stok "Tas Selempang Rotan Anyaman Bali" tersisa 4 unit. | Pass | |
| TC-21 | Batas stok: Stok berkurang setelah masuk keranjang | Stok diubah jadi 1 (qty 3), checkout | Ditolak, tidak ada pesanan | Tidak ada pesanan dibuat, pesan: Stok produk "Kopi Arabika Gayo Sangrai 250g" tidak mencukupi. Tersisa 1 unit. | Pass | |
| TC-22 | Checkout: Alamat terlalu pendek | Isi 'pendek' | Ditolak | Ditolak, pesan: Alamat pengiriman minimal 10 karakter (cantumkan jalan, kecamatan, kota). | Pass | |
| TC-23 | Checkout: Checkout valid | Isi alamat, Buat Pesanan | Pesanan dibuat, stok berkurang, keranjang kosong | Pesanan dibuat, total 225000, stok kopi 28→25, keranjang 0 item, diarahkan ke halaman pembayaran | Pass | |
| TC-24 | Checkout: Keranjang kosong | Buka /checkout | Diarahkan ke keranjang | Diarahkan ke `/keranjang`, pesan: Keranjang belanja Anda masih kosong. Silakan pilih produk terlebih dahulu. | Pass | |
| TC-25 | Checkout: Checkout serentak (klik/request ganda) | 4 request POST /checkout bersamaan | Hanya 1 pesanan | 4 request checkout serentak, diulang 5×: pesanan yang terbentuk per percobaan = [3, 3, 3, 2, 2] | **Fail** (BUG-02) | |
| TC-26 | Batas stok: Dua pelanggan berebut stok terakhir | Checkout bersamaan, stok 1 | Hanya 1 berhasil, stok 0 | Dua pelanggan checkout stok terakhir serentak 5×: (pesanan, sisa stok) = [(1, 0), (1, 0), (1, 0), (1, 0), (1, 0)] | Pass | |
| TC-27 | Pembayaran: Bayar simulasi | Pilih QRIS Simulasi, konfirmasi | Diproses, paid_simulated | status `processing`, pembayaran `paid_simulated`, metode QRIS Simulasi | Pass | |
| TC-28 | Pembayaran: Bayar dua kali | POST bayar lagi | Ditolak (422) | HTTP 422, status pesanan tidak berubah | Pass | |
| TC-29 | Status: Diproses → Dikirim → Selesai | Admin ubah status | Tersimpan, pelanggan melihat | Diproses → Dikirim → Selesai tersimpan; pelanggan melihat status Selesai | Pass | |
| TC-30 | Status: Lompat status | Diproses → Selesai | Ditolak (422) | Lompat Diproses→Selesai ditolak HTTP 422 | Pass | |
| TC-31 | Status: Pelanggan batalkan (belum bayar) | Batalkan, konfirmasi | Dibatalkan, stok kembali | Status `cancelled`, stok 35→33→35 | Pass | |
| TC-32 | Status: Admin batalkan pesanan Diproses | Pilih Dibatalkan | Dibatalkan, stok kembali | Pesanan Diproses dibatalkan admin, stok kembali 35 | Pass | |
| TC-33 | Status: Pelanggan batalkan setelah bayar | POST batalkan | Ditolak (422) | HTTP 422, status tetap `processing` | Pass | |
| TC-34 | Laporan: Omzet dashboard dan laporan | Bandingkan dengan database | Angka sama | Omzet Rp 225.000 (1 transaksi) di dashboard & laporan sama dengan hitungan database; pesanan batal/belum bayar tidak dihitung | Pass | |
| TC-35 | Laporan: Filter laporan per produk | Filter produk Sabun pada pesanan campuran | Omzet hanya dari Sabun | Kartu omzet menampilkan Rp 103.000 (total seluruh pesanan), padahal penjualan Sabun hanya Rp 28.000 | **Fail** (BUG-03) | |
| TC-36 | Laporan: Ekspor CSV | Unduh CSV | Baris sesuai jumlah transaksi | CSV terunduh, 1 baris data = 1 transaksi | Pass | |
| TC-37 | Laporan: Rentang tanggal terbalik | dari > sampai | Ditolak | Ditolak, pesan: Tanggal akhir tidak boleh lebih awal dari tanggal awal. | Pass | |
| TC-38 | Antar-pelanggan: Lihat pesanan orang lain | Siti buka pesanan Budi | 403 | Detail HTTP 403, pembayaran HTTP 403 | Pass | |
| TC-39 | Antar-pelanggan: Bayar/batalkan pesanan orang lain | Siti POST ke pesanan Budi | 403, status tetap | Bayar HTTP 403, batal HTTP 403, status tetap `pending_payment` | Pass | |
| TC-40 | Antar-pelanggan: Ubah keranjang orang lain | Siti PATCH/DELETE item Budi | 403 | Ubah HTTP 403, hapus HTTP 403 | Pass | |
| TC-41 | Keamanan: Request tanpa token CSRF | POST /keranjang tanpa token | 419 | POST tanpa token CSRF → HTTP 419 | Pass | |
| TC-42 | CRUD: Hapus produk yang pernah dipesan | Hapus produk | Ditolak | Ditolak: produk tetap ada. Produk "Kopi Arabika Gayo Sangrai 250g" tidak dapat dihapus karena sudah tercatat dalam riwayat pesanan. Anda dapat mengatur stok menjadi 0. | Pass | |
| TC-43 | Responsif: Lebar ponsel 390 px | Buka 9 halaman utama | Tanpa scroll horizontal | 9 halaman pada lebar 390 px tanpa scroll horizontal | Pass | |
| TC-44 | Deployment: install dependensi di PHP 8.3 | `composer install` dari lock file | Berhasil | Gagal: lima paket butuh PHP ≥ 8.4.1 | **Fail** (BUG-01) | |
| TC-45 | Deployment: `APP_KEY` kosong sesuai `.env.example` | Jalankan dengan variabel `APP_KEY` kosong | Halaman terbuka | HTTP 500 `MissingAppKeyException` | **Fail** (BUG-04) | |
| TC-46 | Pembayaran: Bayar lewat Midtrans sandbox | Checkout, bayar di simulator | Pesanan jadi Diproses | Pesanan LM-20261212-KX7Q (Rp 25.000) berstatus Diproses | Pass | |
| TC-47 | Laporan: Omzet setelah bayar lewat Midtrans | Bandingkan omzet dashboard sebelum dan sesudah bayar | Omzet naik Rp 25.000 | Omzet tetap Rp 151.000 | **Fail** (BUG-05) | |
| TC-48 | Pembayaran: Kedaluwarsa | Checkout, biarkan sampai batas waktu bayar habis | Pesanan batal, stok kembali | | Belum diuji | |
| TC-49 | Pembayaran: Bayar setelah dibatalkan | Buka QR, batalkan pesanan, lalu bayar QR tersebut | Pesanan tetap batal | | Belum diuji | |
| TC-50 | Keamanan: Notifikasi webhook palsu | Kirim POST buatan sendiri ke /webhook/midtrans | Ditolak, status pesanan tidak berubah | | Belum diuji | |

## Daftar Bug
| ID | Test case | Ringkasan |
|---|---|---|
| BUG-01 | TC-44 | `composer install` gagal di PHP 8.3 |
| BUG-02 | TC-25 | Request checkout serentak membuat lebih dari satu pesanan |
| BUG-03 | TC-35 | Filter laporan per produk menjumlahkan total seluruh pesanan |
| BUG-04 | TC-45 | `APP_KEY` kosong menyebabkan HTTP 500 |
| BUG-05 | TC-47 | Omzet tidak naik setelah pembayaran lewat Midtrans |
