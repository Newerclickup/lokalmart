# Audit Keamanan Backend

## 1. Password Hashing ✅

**Status**: Aman

**Implementasi**:
- Model `User` menggunakan cast `'password' => 'hashed'` (bcrypt otomatis, Laravel 11+)
- Register di `AuthController:73` gunakan `Hash::make()` (redundant tapi aman)

**Lokasi**:
- `src/app/Models/User.php:32`
- `src/app/Http/Controllers/AuthController.php:73`

**Kesimpulan**: Password di-hash dengan bcrypt sebelum disimpan ke database.

---

## 2. Validasi Input Backend ✅

**Status**: Aman

**Implementasi**:
- Semua controller pakai `$request->validate()` di method store/update
- Product: validasi `category_id` exists, `price` min 100, `stock` min 0, `image` mime/size
- Cart: validasi `product_id` exists, `quantity` min 1
- Checkout: validasi `shipping_address` min 10 max 1000
- Auth: validasi `email` unique, `password` min 6 confirmed
- Total harga dihitung backend (CheckoutService:69-71), bukan dari request

**Lokasi**:
- `src/app/Http/Controllers/Admin/ProductController.php:48-71`
- `src/app/Http/Controllers/CartController.php:31-40`
- `src/app/Http/Controllers/CheckoutController.php:35-41`
- `src/app/Services/CheckoutService.php:68-71` (hitung total server-side)

**Kesimpulan**: Input tervalidasi sebelum diproses. Harga tidak bisa dimanipulasi dari client.

---

## 3. Hak Akses (Middleware & Policy) ✅

**Status**: Aman

**Implementasi**:
- Middleware `admin` cek user admin (EnsureUserIsAdmin:13-14, abort 403)
- Route `/admin/*` dilindungi middleware `['auth', 'admin']` (web.php:54)
- Route pelanggan dilindungi middleware `auth` (web.php:32)
- Anti-IDOR manual di controller:
  - OrderController: cek `user_id` di show/payment/simulatePay/cancel (line 28,41,60,79)
  - CartController: cek `user_id` di update/destroy (line 76,104)

**Lokasi**:
- `src/app/Http/Middleware/EnsureUserIsAdmin.php`
- `src/routes/web.php:52-67` (admin routes)
- `src/app/Http/Controllers/OrderController.php:28,41,60,79`
- `src/app/Http/Controllers/CartController.php:76,104`

**Kesimpulan**: Hak akses role admin terlindungi. Pelanggan hanya akses resource miliknya (Order, CartItem).

---

## 4. Anti-IDOR ✅

**Status**: Aman (covered di poin 3)

**Implementasi**: Setiap akses Order/CartItem cek `user_id !== Auth::id()` → abort 403.

**Testing**: Perlu test otomatis untuk IDOR (tugas automated testing).

---

## 5. Query Parameterized ✅

**Status**: Aman

**Implementasi**:
- Semua query pakai Eloquent (auto parameterized)
- `DB::raw()` hanya untuk agregasi (`SUM(...)`, tidak terima input user)
- Input user di-bind via query builder: `whereBetween()`, `where()`, dll

**Lokasi**:
- `src/app/Http/Controllers/Admin/ReportController.php:45-46` (DB::raw untuk SUM, aman)
- Grep result: tidak ada `whereRaw()`, `selectRaw()` dengan interpolasi string

**Kesimpulan**: Tidak ada SQL injection risk. Query pakai Eloquent atau parameterized binding.

---

## 6. Secret Tidak di Repo ✅

**Status**: Aman (dengan catatan)

**Implementasi**:
- `.env` dan `.env.*` di gitignore (line 2-7)
- Git history tidak ada commit `.env`
- Config pakai `env()` untuk sensitive data (DB_PASSWORD, APP_KEY)

**Temuan Minor**:
- `DatabaseSeeder.php:21` hardcode password `Admin123!` untuk seeder development
- **Rekomendasi**: Ganti password admin default di production pertama kali deploy

**Lokasi**:
- `.gitignore:2-7`
- `src/database/seeders/DatabaseSeeder.php:21`

**Kesimpulan**: Secret tidak di repo. Password default seeder perlu diganti manual di production.

---

## 7. Validasi Upload File ✅

**Status**: Aman

**Implementasi**:
- Validasi mime type: `'image', 'mimes:jpg,jpeg,png,webp'`
- Validasi ukuran: `'max:2048'` (2MB)
- Laravel `store()` auto-generate hash filename (mencegah collision & path traversal)
- File disimpan di `storage/app/public/products` (tidak executable)

**Lokasi**:
- `src/app/Http/Controllers/Admin/ProductController.php:54,110` (validasi)
- `src/app/Http/Controllers/Admin/ProductController.php:75,132` (store)

**Kesimpulan**: Upload file aman. Mime, ekstensi, ukuran tervalidasi. Filename auto-hash oleh Laravel.

---

## 8. CSRF Aktif ✅

**Status**: Aman

**Implementasi**:
- CSRF middleware aktif default di `web` middleware group (Laravel 11)
- Semua form POST/PUT/DELETE pakai `@csrf` token
- Meta tag csrf-token di layout admin untuk AJAX (layouts/admin.blade.php:6)

**Lokasi**:
- Grep result: 15 `@csrf` di 13 file blade
- Contoh: login.blade.php:13, register.blade.php:13, checkout/index.blade.php:15

**Kesimpulan**: CSRF protection aktif. Token ada di semua form mutasi data.

---

## 9. Data Pribadi Tidak Asli ✅

**Status**: Aman

**Implementasi**:
- Seeder pakai data fiktif: email `@lokalmart.test`, nama generik (Admin Toko, Budi Santoso, Siti Rahayu)
- Produk dummy kategori UMKM (Kopi Arabika, Sambal Roa, dsb)
- Tidak ada data pribadi real (email, nomor HP, alamat asli)

**Lokasi**:
- `src/database/seeders/DatabaseSeeder.php:18,27,36` (user fiktif)

**Kesimpulan**: Semua data seeder adalah dummy. Tidak ada data pribadi asli.

---

# Ringkasan Audit

**Status**: 9/9 poin ✅ AMAN

**Temuan Minor**:
1. Password admin default `Admin123!` di seeder → ganti manual di production
2. Upload file pakai Laravel auto-hash (aman, tapi bisa lebih eksplisit)

**Next Steps**:
1. Buat issue untuk temuan minor
2. Implementasi fitur tambahan (Profil pelanggan, Ekspor CSV, Log stok/status)
3. Automated testing (PHPUnit/Pest)
4. Manual security testing (manipulasi harga, IDOR, upload file bahaya)
