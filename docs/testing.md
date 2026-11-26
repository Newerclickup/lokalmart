# Panduan Pengujian LokalMart

> Dokumen ringkasan placeholder (automated test suite dapat ditambahkan pada fase berikutnya).

## Skenario Uji Manual Utama
1. **Autentikasi & Role**: Login sebagai admin (`admin@lokalmart.test`) dan pelanggan (`budi@lokalmart.test`), pastikan `/admin/*` menolak pelanggan dengan HTTP `403`.
2. **Anti-IDOR**: Pelanggan `budi@lokalmart.test` tidak dapat mengakses detail, pembayaran, atau pembatalan pesanan milik `siti@lokalmart.test` (HTTP `403`).
3. **Stok & Checkout Transaksional**: Checkout mengurangi stok secara atomik (`lockForUpdate`), dan pembatalan pesanan mengembalikan stok.
4. **State Machine Status Pesanan**: Validasi transisi legal (`pending_payment -> processing -> shipped -> completed` dan pembatalan dari `pending_payment`/`processing`).
