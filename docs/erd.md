# ENTITY RELATIONSHIP DIAGRAM (ERD) LOKALMART

## 1. Deskripsi ERD

Entity Relationship Diagram (ERD) merupakan diagram yang digunakan untuk menggambarkan struktur basis data serta hubungan antarentitas dalam suatu sistem.

Pada aplikasi LokalMart, ERD digunakan untuk menggambarkan hubungan data yang mendukung proses pengelolaan produk UMKM, keranjang belanja, transaksi pemesanan, data pengguna, dan pencatatan aktivitas sistem.

Basis data LokalMart menggunakan MySQL 8.0 dan terdiri dari tujuh tabel utama, yaitu `users`, `categories`, `products`, `cart_items`, `orders`, `order_items`, dan `activity_logs`.

## 2. Gambar Entity Relationship Diagram

Berikut merupakan rancangan ERD aplikasi LokalMart yang menggambarkan entitas, atribut, primary key, foreign key, dan hubungan antar tabel.

![Entity Relationship Diagram LokalMart](images/erd.png)

**Gambar 3.1 Entity Relationship Diagram Aplikasi LokalMart**

## 3. Daftar Entitas

Berdasarkan ERD, terdapat tujuh entitas yang digunakan dalam aplikasi LokalMart.

| No. | Nama Tabel | Fungsi |
|---|---|---|
| 1 | users | Menyimpan informasi akun pengguna, termasuk administrator dan pelanggan. |
| 2 | categories | Menyimpan data kategori produk. |
| 3 | products | Menyimpan informasi produk yang dijual dalam aplikasi. |
| 4 | cart_items | Menyimpan daftar produk yang dimasukkan pengguna ke keranjang belanja. |
| 5 | orders | Menyimpan informasi transaksi dan pesanan pelanggan. |
| 6 | order_items | Menyimpan rincian produk yang terdapat dalam setiap pesanan. |
| 7 | activity_logs | Menyimpan catatan aktivitas perubahan data dalam sistem. |

## 4. Penjelasan Struktur Tabel

### 4.1 Tabel Users

Tabel `users` digunakan untuk menyimpan informasi akun pengguna aplikasi LokalMart. Tabel ini mencakup data administrator toko dan pelanggan.

Atribut yang terdapat pada tabel ini meliputi:

- `id`: Primary Key yang menjadi identitas pengguna.
- `name`: Nama pengguna.
- `email`: Alamat email pengguna.
- `password`: Kata sandi pengguna yang disimpan dalam bentuk terenkripsi.
- `role`: Menentukan jenis hak akses pengguna.
- `phone`: Nomor telepon pengguna.
- `address`: Alamat pengguna.
- `city`: Kota tempat tinggal pengguna.
- `postal_code`: Kode pos pengguna.
- `created_at`: Waktu pembuatan data.
- `updated_at`: Waktu terakhir data diperbarui.

### 4.2 Tabel Categories

Tabel `categories` digunakan untuk menyimpan informasi kategori produk yang tersedia dalam aplikasi.

Atribut tabel meliputi:

- `id`: Primary Key kategori.
- `name`: Nama kategori.
- `slug`: Identitas kategori dalam bentuk URL.
- `description`: Deskripsi kategori.
- `created_at`: Waktu pembuatan data.
- `updated_at`: Waktu terakhir data diperbarui.

### 4.3 Tabel Products

Tabel `products` digunakan untuk menyimpan informasi produk yang dijual oleh UMKM.

Atribut tabel meliputi:

- `id`: Primary Key produk.
- `category_id`: Foreign Key yang menghubungkan produk dengan kategori.
- `name`: Nama produk.
- `slug`: Identitas produk dalam bentuk URL.
- `description`: Deskripsi produk.
- `price`: Harga produk.
- `stock`: Jumlah stok produk.
- `image_path`: Lokasi penyimpanan gambar produk.
- `created_at`: Waktu pembuatan data.
- `updated_at`: Waktu terakhir data diperbarui.

### 4.4 Tabel Cart Items

Tabel `cart_items` digunakan untuk menyimpan produk yang dimasukkan pelanggan ke dalam keranjang belanja.

Atribut tabel meliputi:

- `id`: Primary Key item keranjang.
- `user_id`: Foreign Key yang menghubungkan item keranjang dengan pengguna.
- `product_id`: Foreign Key yang menghubungkan item keranjang dengan produk.
- `quantity`: Jumlah produk yang dimasukkan ke keranjang.
- `created_at`: Waktu pembuatan data.
- `updated_at`: Waktu terakhir data diperbarui.

### 4.5 Tabel Orders

Tabel `orders` digunakan untuk menyimpan informasi transaksi pemesanan yang dilakukan pelanggan.

Atribut tabel meliputi:

- `id`: Primary Key pesanan.
- `order_code`: Kode unik pesanan.
- `user_id`: Foreign Key yang menghubungkan pesanan dengan pengguna.
- `total_price`: Total harga pesanan.
- `status`: Status pesanan.
- `payment_status`: Status pembayaran.
- `shipping_address`: Alamat pengiriman pesanan.
- `midtrans_snap_token`: Token pembayaran jika digunakan dalam integrasi Midtrans.
- `midtrans_transaction_id`: Identitas transaksi pembayaran.
- `payment_method_simulation`: Metode pembayaran untuk simulasi.
- `payment_method`: Metode pembayaran yang digunakan.
- `paid_at`: Waktu pembayaran.
- `created_at`: Waktu pembuatan pesanan.

### 4.6 Tabel Order Items

Tabel `order_items` digunakan untuk menyimpan rincian produk yang terdapat dalam suatu pesanan.

Atribut tabel meliputi:

- `id`: Primary Key detail pesanan.
- `order_id`: Foreign Key yang menghubungkan detail dengan pesanan.
- `product_id`: Foreign Key yang menghubungkan detail dengan produk.
- `quantity`: Jumlah produk yang dipesan.
- `price_at_purchase`: Harga produk ketika transaksi dilakukan.
- `subtotal`: Total harga berdasarkan jumlah produk.
- `created_at`: Waktu pembuatan data.
- `updated_at`: Waktu terakhir data diperbarui.

### 4.7 Tabel Activity Logs

Tabel `activity_logs` digunakan untuk mencatat aktivitas perubahan data dalam aplikasi sebagai bagian dari pemantauan aktivitas sistem.

Atribut tabel meliputi:

- `id`: Primary Key catatan aktivitas.
- `subject_type`: Jenis objek atau model yang aktivitasnya dicatat.
- `subject_id`: Identitas objek yang aktivitasnya dicatat.
- `action`: Jenis aktivitas yang dilakukan.
- `old_value`: Nilai data sebelum perubahan.
- `new_value`: Nilai data setelah perubahan.
- `user_id`: Foreign Key yang menghubungkan catatan aktivitas dengan pengguna yang melakukan aktivitas.
- `created_at`: Waktu pencatatan aktivitas.
- `updated_at`: Waktu terakhir data diperbarui.

## 5. Relasi Antar Tabel

Hubungan antarentitas pada database LokalMart dijelaskan sebagai berikut:

1. **Categories dengan Products**

   Satu kategori dapat memiliki banyak produk, sedangkan satu produk hanya terhubung dengan satu kategori. Hubungan ini menggunakan atribut `category_id` pada tabel `products`.

2. **Users dengan Cart Items**

   Satu pengguna dapat memiliki banyak item dalam keranjang belanja. Hubungan ini menggunakan atribut `user_id` pada tabel `cart_items`.

3. **Products dengan Cart Items**

   Satu produk dapat dimasukkan ke dalam keranjang oleh banyak pengguna. Hubungan ini menggunakan atribut `product_id` pada tabel `cart_items`.

4. **Users dengan Orders**

   Satu pengguna dapat memiliki banyak pesanan. Hubungan ini menggunakan atribut `user_id` pada tabel `orders`.

5. **Orders dengan Order Items**

   Satu pesanan dapat memiliki banyak rincian produk. Hubungan ini menggunakan atribut `order_id` pada tabel `order_items`.

6. **Products dengan Order Items**

   Satu produk dapat muncul dalam banyak rincian pesanan. Hubungan ini menggunakan atribut `product_id` pada tabel `order_items`.

7. **Users dengan Activity Logs**

   Satu pengguna dapat memiliki banyak catatan aktivitas. Hubungan ini menggunakan atribut `user_id` pada tabel `activity_logs`.

## 6. Kesimpulan

Berdasarkan rancangan ERD, basis data LokalMart terdiri dari tujuh tabel yang saling berhubungan untuk mendukung kebutuhan pengelolaan produk, kategori, pengguna, keranjang belanja, transaksi pesanan, dan pencatatan aktivitas sistem.

Struktur basis data tersebut dirancang agar penyimpanan dan pengelolaan informasi dapat dilakukan secara terorganisasi. Setiap tabel memiliki fungsi masing-masing serta hubungan melalui primary key dan foreign key sesuai kebutuhan sistem.

Dengan adanya rancangan ERD ini, proses pengembangan dan pemeliharaan basis data aplikasi LokalMart dapat dilakukan dengan lebih terstruktur.
