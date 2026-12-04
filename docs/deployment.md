# Panduan Deployment LokalMart

Aplikasi: Laravel 12 (PHP 8.3 + Apache), MySQL 8.0, Docker Compose.

## 1. Prasyarat
- Docker Engine dan Docker Compose v2+
- Git
- Untuk server: VPS Linux, subdomain, akses SSH, port 80 dan 443 terbuka

## 2. Menjalankan di Lokal

1. Clone repo dan masuk ke foldernya:
   ```bash
   git clone https://github.com/Newerclickup/lokalmart.git
   cd lokalmart
   ```
2. Salin file environment:
   ```bash
   cp .env.example .env        # Windows PowerShell: copy .env.example .env
   ```
3. Build dan jalankan container:
   ```bash
   docker compose up -d --build
   ```
4. Buat kunci aplikasi (`APP_KEY`), lalu tempel hasilnya ke baris `APP_KEY=` di `.env`:
   ```bash
   docker compose exec app php artisan key:generate --show
   ```
5. Muat ulang container agar kunci terbaca:
   ```bash
   docker compose up -d
   ```
6. Jalankan migrasi dan seeder (data contoh):
   ```bash
   docker compose exec app php artisan migrate --seed
   ```
7. Buka `http://localhost:8080`.

Catatan: file `src/.env` tidak diperlukan. Semua konfigurasi dibaca dari `.env` di root lewat `compose.yaml`.

### Akun Dummy
| Peran | Email | Password |
|---|---|---|
| Admin Toko | admin@lokalmart.test | Admin123! |
| Pelanggan 1 | budi@lokalmart.test | User123! |
| Pelanggan 2 | siti@lokalmart.test | User123! |

## 3. Variabel Environment

| Variabel | Fungsi | Lokal | Produksi |
|---|---|---|---|
| APP_PORT | Port aplikasi di host | 8080 | 8080 (di balik proxy) |
| APP_BIND | Interface tempat port dibuka | 0.0.0.0 | 127.0.0.1 |
| APP_ENV | Mode aplikasi | local | production |
| APP_DEBUG | Tampilkan error detail | true | false |
| APP_URL | URL aplikasi | http://localhost:8080 | https://subdomain-kelompok |
| APP_KEY | Kunci enkripsi, harus tetap | base64:... | base64:... (kunci baru, jangan sama dengan lokal) |
| DB_DATABASE | Nama database | lokalmart | lokalmart |
| DB_USERNAME | User database | lokalmart | user khusus |
| DB_PASSWORD | Password user DB | contoh | password kuat |
| DB_ROOT_PASSWORD | Password root MySQL | contoh | password kuat |

Aturan: file `.env` berisi rahasia dan **tidak boleh** di-commit. Hanya `.env.example` yang masuk repo.

## 4. Arsitektur Container

| Service | Image | Fungsi | Port ke host |
|---|---|---|---|
| app | build dari `Dockerfile` (PHP 8.3 + Apache) | Aplikasi Laravel | `${APP_BIND}:${APP_PORT}` ke 80 |
| db | mysql:8.0 | Database | Tidak ada (hanya jaringan internal `lokalmart_net`) |

Volume persisten:
- `mysql_data`: data database
- `storage_public`: gambar produk yang diunggah

Fitur Docker yang dipakai: multi-stage build (Node untuk Vite/Tailwind, PHP untuk runtime), healthcheck pada database, `depends_on` dengan `service_healthy`, `restart: unless-stopped`, konfigurasi lewat environment.

## 5. Perintah Docker Penting

| Perintah | Fungsi |
|---|---|
| `docker compose up -d --build` | Build dan jalankan di latar belakang |
| `docker compose ps` | Lihat status container |
| `docker compose logs app --tail 50` | Log aplikasi |
| `docker compose logs db --tail 50` | Log database |
| `docker compose exec app bash` | Masuk ke container aplikasi |
| `docker images` | Daftar image |
| `docker stats --no-stream` | Pemakaian CPU/memori |
| `docker compose down` | Hentikan container (data tetap aman) |
| `docker compose down -v` | Hentikan dan **HAPUS** data volume |

## 6. Deployment ke VPS (draf, akan difinalkan)

> Bagian ini diperbarui setelah akses VPS dan subdomain tersedia.

1. Login SSH ke VPS, pastikan Docker dan Docker Compose terpasang (`docker --version`, `docker compose version`).
2. Buka firewall hanya untuk port 22, 80, dan 443.
3. DNS: buat record **A** untuk subdomain kelompok yang mengarah ke IP VPS.
4. Clone repo di VPS, buat `.env` produksi (lihat tabel bagian 3) dengan password kuat dan `APP_KEY` baru.
5. Jalankan dengan reverse proxy Caddy (HTTPS otomatis):
   ```bash
   docker compose -f compose.yaml -f compose.prod.yaml up -d --build
   ```
6. Jalankan migrasi dan seeder pertama kali:
   ```bash
   docker compose exec app php artisan migrate --seed --force
   ```
7. Verifikasi:
   - `https://subdomain-kelompok` terbuka dengan sertifikat valid (gembok)
   - HTTP otomatis dialihkan ke HTTPS
   - Port database tidak bisa diakses dari luar
   - Aplikasi hidup kembali setelah VPS di-reboot
8. Jika VPS bersama sudah memiliki reverse proxy, daftarkan subdomain ke proxy tersebut sesuai arahan dosen, dan jalankan hanya `compose.yaml`.

## 7. Strategi Migrasi

Saat ini migrasi dijalankan **manual** (`php artisan migrate --seed`) setelah container pertama kali hidup. Keputusan apakah dijadikan otomatis di `entrypoint.sh`: *(diisi setelah disepakati tim)*.

## 8. Backup dan Restore Database

Backup:
```bash
docker compose exec db sh -c 'mysqldump -u root -p"$MYSQL_ROOT_PASSWORD" "$MYSQL_DATABASE"' > backup.sql
```
Restore:
```bash
docker compose exec -T db sh -c 'mysql -u root -p"$MYSQL_ROOT_PASSWORD" "$MYSQL_DATABASE"' < backup.sql
```
Simpan file backup di luar repo.

## 9. Troubleshooting

| Gejala | Penyebab | Solusi |
|---|---|---|
| Peringatan `APP_KEY variable is not set` | `.env` belum berisi `APP_KEY` | Isi `APP_KEY`, jalankan `docker compose up -d` |
| Halaman error "No application encryption key" | `APP_KEY` kosong | Sama seperti di atas |
| Harus login ulang setelah container dibuat ulang | `APP_KEY` berubah | Pastikan `APP_KEY` tetap di `.env` |
| Port 8080 sudah dipakai | Bentrok dengan aplikasi lain | Ubah `APP_PORT` di `.env` |
| Aplikasi tidak bisa konek database | Database belum siap atau kredensial berbeda | `docker compose logs db`, cek `DB_*` di `.env` |
| Tampilan tanpa CSS | Build asset frontend gagal | `docker compose build --no-cache`, cek log build |
| Gambar produk hilang | Volume `storage_public` terhapus | Jangan pakai `down -v`, unggah ulang gambar |
| Sertifikat HTTPS tidak terbit | DNS belum menunjuk ke VPS atau port 80/443 tertutup | Cek record A dan firewall, lihat `docker compose logs caddy` |