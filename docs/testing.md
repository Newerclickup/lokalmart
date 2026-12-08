# Panduan Pengujian LokalMart

Dokumen ini menjelaskan cara menjalankan automated test dan hasil uji keamanan dasar.

## 1. Menjalankan Automated Test

Test memakai **PHPUnit 11** dan **SQLite in-memory**, jadi tidak menyentuh database MySQL aplikasi.

Prasyarat: container sudah berjalan (`docker compose up -d`).

```bash
# 1) Pasang dependency dev (PHPUnit) di dalam container — cukup sekali per container
docker compose exec app composer install

# 2) Jalankan seluruh test
docker compose exec app ./vendor/bin/phpunit
```

Menjalankan satu file / satu test:

```bash
docker compose exec app ./vendor/bin/phpunit tests/Feature/CheckoutTest.php
docker compose exec app ./vendor/bin/phpunit --filter test_manipulasi_harga_dan_total_lewat_request_diabaikan
```

> Konfigurasi ada di `src/phpunit.xml`. Variabel environment dipaksa lewat `<server force="true">`
> agar database MySQL produksi/local tidak pernah tersentuh. `tests/TestCase.php` juga
> memblokir test bila koneksi bukan SQLite in-memory (pengaman tambahan).

## 2. Cakupan Test

| File | Yang diuji |
|---|---|
| `tests/Feature/CheckoutTest.php` | Batas stok (checkout melebihi stok ditolak), total dihitung backend, manipulasi harga/total/qty lewat request diabaikan, qty negatif & melebihi stok ditolak |
| `tests/Feature/AuthorizationTest.php` | Anti-IDOR pesanan antarpelanggan (403), keranjang pelanggan lain (403), akses admin oleh pelanggan (403), tamu diarahkan ke login |
| `tests/Feature/OrderStatusTransitionTest.php` | Transisi status tidak valid (422), status tidak dikenal (validasi), transisi valid + pengembalian stok saat batal |
| `tests/Feature/FileUploadSecurityTest.php` | Upload `.php` ditolak, berkas PHP menyamar `.jpg` tidak disimpan sebagai skrip, gambar valid diterima |

Total: **19 test, 61 assertion**. Hasil terakhir: `OK (19 tests, 61 assertions)`.

## 3. Hasil Uji Keamanan Dasar

Diuji otomatis (atau manual) terhadap alur aplikasi:

| Skenario serangan | Hasil | Keterangan |
|---|---|---|
| Manipulasi `price`, `total_price`, `items[...]` pada request checkout | **Aman** | Nilai diabaikan; total & harga dihitung backend dari data DB (`price_at_purchase`) |
| Manipulasi `quantity` keranjang (negatif / melebihi stok) | **Aman** | Ditolak validasi atau pesan error; quantity keranjang tidak berubah |
| Mengakses/membayar/membatalkan pesanan milik pelanggan lain (IDOR) | **Aman** | HTTP `403` |
| Mengakses halaman `/admin/*` sebagai pelanggan | **Aman** | HTTP `403` (middleware `admin`) |
| Upload file `.php` sebagai gambar produk | **Aman** | Ditolak validasi; tidak ada file tersimpan |
| Upload file PHP dengan ekstensi `.jpg` | **Aman** | Dikenali sebagai gambar dan disimpan berekstensi `.jpg`; tidak dapat dieksekusi web server. Diverifikasi tidak ada berkas `.php` di storage publik |
| Transisi status pesanan tidak valid (mis. `pending_payment -> completed`) | **Aman** | HTTP `422`, status tidak berubah |

## 4. Skenario Uji Manual (UI)

1. **Autentikasi & Role**: login admin (`admin@lokalmart.test`) dan pelanggan (`budi@lokalmart.test`), pastikan `/admin/*` menolak pelanggan dengan HTTP `403`.
2. **Anti-IDOR**: pelanggan `budi` tidak dapat membuka detail/pembayaran/pembatalan pesanan milik `siti` (HTTP `403`).
3. **Stok & Checkout Transaksional**: checkout mengurangi stok atomik (`lockForUpdate`); pembatalan mengembalikan stok.
4. **State Machine Status**: alur legal `pending_payment -> processing -> shipped -> completed`, pembatalan dari `pending_payment`/`processing`.
