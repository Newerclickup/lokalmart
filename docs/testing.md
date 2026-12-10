# Dokumentasi Pengujian Manual (Test Case) — LokalMart

Dokumen ini berisi daftar skenario pengujian fungsional dan aturan bisnis pada aplikasi **LokalMart** yang disusun oleh **A3 (QA Manual & Dokumentasi)**.

- **Lingkungan Pengujian:** Lokal (`http://localhost:8080` via Docker Compose)
- **Penguji:** A3 (Hilwa)
- **Putaran Pengujian:** Putaran 1 (Uji Fungsional & Aturan Bisnis Awal)

---

## Tabel Skenario Pengujian

| ID | Skenario | Langkah | Hasil Diharapkan | Hasil Aktual | Status |
| :--- | :--- | :--- | :--- | :--- | :--- |
| TC-01 | Login pelanggan dengan akun valid | 1. Buka halaman `/login`<br>2. Masukkan email dan password pelanggan yang valid<br>3. Klik tombol **Login** | Sistem berhasil mengautentikasi pengguna dan mengarahkan ke halaman utama/katalog | Berhasil login dan diarahkan ke halaman utama | Pass |
| TC-02 | Login dengan password salah | 1. Buka halaman `/login`<br>2. Masukkan email terdaftar dan password salah<br>3. Klik tombol **Login** | Sistem menolak login dan menampilkan pesan error kredensial tidak sesuai | Muncul pesan error validasi dan tetap di halaman login | Pass |
| TC-03 | Login admin dengan akun valid | 1. Buka halaman `/login`<br>2. Masukkan email dan password admin yang valid<br>3. Klik tombol **Login** | Sistem mengautentikasi admin dan mengarahkan ke halaman dashboard admin | Berhasil login dan masuk ke dashboard admin | Pass |
| TC-04 | Logout pengguna | 1. Dalam keadaan sudah login, klik tombol **Logout**<br>2. Coba akses kembali halaman yang membutuhkan login | Sesi pengguna dihapus dan diarahkan kembali ke halaman utama/login | Sesi berakhir dan diarahkan keluar dengan normal | Pass |
| TC-05 | Pembatasan hak akses halaman admin oleh pelanggan | 1. Login menggunakan akun **Pelanggan**<br>2. Akses URL halaman admin (mis. `/admin`) secara langsung di browser | Sistem menolak akses (403 Forbidden / dialihkan) sehingga pelanggan tidak dapat membuka panel admin | Akses ditolak dan pelanggan tidak dapat masuk ke halaman admin | Pass |
| TC-06 | Pembatasan akses checkout oleh pengunjung tamu (belum login) | 1. Buka web tanpa login<br>2. Tambahkan produk ke keranjang lalu klik **Checkout** | Sistem mengarahkan pengunjung ke halaman login sebelum dapat melakukan checkout | Pengunjung diarahkan ke halaman login | Pass |
| TC-07 | CRUD Kategori — Tambah, ubah, dan hapus kategori (Admin) | 1. Login sebagai Admin<br>2. Buka menu **Kategori**<br>3. Tambah kategori baru, lalu edit namanya, kemudian hapus kategori uji coba tersebut | Data kategori baru tersimpan, perubahan nama terbarui, dan kategori berhasil dihapus tanpa error | Kategori berhasil ditambah, diubah, dan dihapus | Pass |
| TC-08 | CRUD Produk — Tambah produk baru dengan upload gambar (Admin) | 1. Login sebagai Admin<br>2. Buka menu **Produk** → **Tambah Produk**<br>3. Isi nama, kategori, harga, stok, deskripsi, dan unggah file gambar produk<br>4. Klik **Simpan** | Produk baru tersimpan di database, gambar tampil dengan benar, dan muncul di katalog pelanggan | Produk dan gambar berhasil tersimpan dan tampil di katalog | Pass |
| TC-09 | CRUD Produk — Edit dan hapus produk (Admin) | 1. Login sebagai Admin<br>2. Pilih salah satu produk lalu ubah harga/stoknya dan simpan<br>3. Hapus produk uji coba yang tidak terpakai | Perubahan harga/stok langsung terbarui dan produk uji coba berhasil dihapus | Data produk berhasil diperbarui dan dihapus | Pass |
| TC-10 | Pencarian produk dengan kata kunci yang tersedia | 1. Buka halaman katalog utama<br>2. Ketik nama produk yang ada di kolom pencarian<br>3. Tekan Enter / klik tombol **Cari** | Sistem menampilkan daftar produk yang sesuai dengan kata kunci pencarian | Daftar produk yang relevan berhasil ditampilkan | Pass |
| TC-11 | Pencarian produk dengan kata kunci yang tidak ditemukan | 1. Buka halaman katalog utama<br>2. Ketik kata kunci acak yang tidak ada pada produk<br>3. Tekan Enter / klik tombol **Cari** | Sistem menampilkan pesan bahwa produk tidak ditemukan tanpa menimbulkan halaman error | Muncul informasi produk tidak ditemukan secara normal | Pass |
| TC-12 | Filter produk berdasarkan kategori / pengurutan | 1. Buka halaman katalog utama<br>2. Pilih salah satu kategori dan opsi urutan (mis. harga terendah/tertinggi) | Daftar produk tersaring sesuai kategori dan terurut sesuai pilihan | Produk tampil sesuai filter dan urutan yang dipilih | Pass |
| TC-13 | Keranjang belanja — Tambah produk dan ubah jumlah (qty) | 1. Login sebagai Pelanggan<br>2. Pilih produk dan klik **Tambah ke Keranjang**<br>3. Buka halaman keranjang lalu ubah jumlah (qty) dalam batas stok | Produk masuk ke keranjang, jumlah item berubah, dan subtotal otomatis dihitung ulang | Produk masuk keranjang dan subtotal terbarui sesuai jumlah | Pass |
| TC-14 | Keranjang belanja — Hapus produk dari keranjang | 1. Buka halaman keranjang yang berisi produk<br>2. Klik tombol **Hapus** pada item tersebut | Item terhapus dari daftar keranjang dan total belanja diperbarui | Item berhasil dihapus dari keranjang | Pass |
| TC-15 | Aturan bisnis batas stok — Tambah/ubah qty melebihi stok tersedia | 1. Pilih produk dengan jumlah stok terbatas (mis. stok = 3)<br>2. Masukkan jumlah melebihi stok (mis. 5) pada keranjang atau saat checkout | Sistem menolak permintaan melebihi stok dan menampilkan peringatan bahwa stok tidak mencukupi | Sistem menolak dan menampilkan peringatan batas stok | Pass |
| TC-16 | Checkout pesanan dengan data valid | 1. Login sebagai Pelanggan dengan keranjang berisi produk<br>2. Buka halaman **Checkout**, lengkapi data pengiriman, lalu konfirmasi pesanan | Pesanan baru berhasil dibuat dengan total harga valid dan stok produk berkurang sesuai jumlah yang dibeli | Pesanan berhasil dibuat dan stok produk berkurang | Pass |
| TC-17 | Checkout saat keranjang kosong | 1. Pastikan keranjang belanja kosong<br>2. Akses halaman/proses **Checkout** | Sistem menolak proses checkout dan mengarahkan kembali ke keranjang/katalog dengan pemberitahuan | Checkout tidak dapat diproses saat keranjang kosong | Pass |
| TC-18 | Pembayaran simulasi oleh pelanggan | 1. Buka detail pesanan yang berstatus menunggu pembayaran<br>2. Lakukan konfirmasi pada fitur **Pembayaran Simulasi** | Status pembayaran pesanan berubah menjadi sudah dibayar / menunggu konfirmasi admin | Pembayaran simulasi berhasil diproses dan status terbarui | Pass |
| TC-19 | Perubahan status pesanan oleh admin | 1. Login sebagai Admin<br>2. Buka menu **Pesanan** dan pilih pesanan pelanggan<br>3. Ubah status pesanan secara bertahap (Diproses → Dikirim → Selesai) | Status pesanan tersimpan dan perubahan status langsung terlihat pada riwayat pesanan pelanggan | Status pesanan berhasil diubah dan sinkron di sisi pelanggan | Pass |
| TC-20 | Laporan penjualan dan ringkasan dashboard admin | 1. Login sebagai Admin<br>2. Buka **Dashboard** dan menu **Laporan Penjualan** | Sistem menampilkan ringkasan transaksi, total pendapatan/omzet, serta informasi stok produk dengan akurat | Data ringkasan dan laporan penjualan tampil tanpa error | Pass |
| TC-21 | Anti-IDOR — Pelanggan A mengakses detail pesanan milik Pelanggan B | 1. Login sebagai **Pelanggan A**<br>2. Catat pola URL detail pesanan (mis. `/orders/{id}`)<br>3. Ganti `{id}` dengan ID pesanan milik **Pelanggan B** lalu akses URL tersebut | Sistem menolak akses (403 Forbidden / Not Found) dan tidak menampilkan detail pesanan milik Pelanggan B | Akses ditolak sehingga data pesanan pelanggan lain tetap aman | Pass |
| TC-22 | Anti-IDOR — Pelanggan A melakukan aksi pembayaran/pembatalan pada pesanan Pelanggan B | 1. Login sebagai **Pelanggan A**<br>2. Kirim request aksi (bayar/batal) mengarah ke ID pesanan milik **Pelanggan B** | Sistem menolak aksi tersebut (403 Forbidden) dan status pesanan Pelanggan B tidak berubah | Aksi ditolak dan data pesanan Pelanggan B tidak berubah | Pass |

---

## Ringkasan Hasil Pengujian

- **Total Skenario:** 22
- **Pass (Lolos):** 22
- **Fail (Gagal):** 0
- **Catatan Tindak Lanjut:** Akan dilakukan pengujian **Putaran 2** setelah pembaruan tampilan antarmuka (UI/UX) dari A2 dan penambahan fitur lanjutan selesai digabungkan ke branch utama.