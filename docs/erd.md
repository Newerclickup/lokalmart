# Entity Relationship Diagram (ERD) LokalMart

> Dokumen ringkasan. Lihat [database/schema.sql](../database/schema.sql) untuk definisi relasi 7 tabel utama.

## Daftar Tabel & Relasi
- `users` (1) -> (N) `cart_items`
- `users` (1) -> (N) `orders`
- `users` (1) -> (N) `activity_logs` (`SET NULL ON DELETE`)
- `categories` (1) -> (N) `products` (`RESTRICT ON DELETE`)
- `products` (1) -> (N) `cart_items` (`CASCADE ON DELETE`)
- `products` (1) -> (N) `order_items`
- `orders` (1) -> (N) `order_items` (`CASCADE ON DELETE`)
- `activity_logs` (N) -> (1) polymorfik ke `products` / `orders` (via `subject_type`, `subject_id`)

## Perubahan Terbaru
- `users`: tambah `phone`, `address`, `city`, `postal_code` (profil & alamat pengiriman, dipakai saat checkout).
- Tabel baru `activity_logs`: mencatat riwayat perubahan stok produk dan perubahan status pesanan.
