# Panduan Deployment LokalMart

> Dokumen ringkasan placeholder (dapat dilengkapi sesuai kebutuhan lingkungan produksi).

## Prasyarat
- Docker Engine & Docker Compose v2+

## Langkah Menjalankan (Lokal / Staging)
1. Salin `.env.example` ke `.env` (root) dan `src/.env.example` ke `src/.env`.
2. Jalankan build dan container:
   ```bash
   docker compose up -d --build
   ```
3. Jalankan migrasi dan seeder:
   ```bash
   docker compose exec app php artisan migrate --seed
   ```
4. Akses aplikasi di `http://localhost:8080`.
