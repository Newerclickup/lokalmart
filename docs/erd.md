# Entity Relationship Diagram (ERD) LokalMart

> Dokumen ringkasan placeholder. Lihat [database/schema.sql](../database/schema.sql) untuk definisi relasi 6 tabel utama.

## Daftar Tabel & Relasi
- `users` (1) -> (N) `cart_items`
- `users` (1) -> (N) `orders`
- `categories` (1) -> (N) `products` (`RESTRICT ON DELETE`)
- `products` (1) -> (N) `cart_items` (`CASCADE ON DELETE`)
- `products` (1) -> (N) `order_items`
- `orders` (1) -> (N) `order_items` (`CASCADE ON DELETE`)
