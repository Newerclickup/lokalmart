# Midtrans Payment Integration

## Setup

1. **Install Midtrans SDK**
```bash
docker compose exec app composer require midtrans/midtrans-php
```

2. **Run migrations**
```bash
docker compose exec app php artisan migrate
```

3. **Configure mode**

### Mode A: Dev Mode (Skip Payment - Testing Only)
Kosongkan `MIDTRANS_SERVER_KEY` di `src/.env`:
```env
MIDTRANS_SERVER_KEY=
MIDTRANS_CLIENT_KEY=
```
Order langsung jadi `paid` + `processing` saat checkout. Tidak ada Snap popup.

### Mode B: Midtrans Sandbox (Real Payment Flow)
- Daftar di [Midtrans Sandbox](https://dashboard.sandbox.midtrans.com)
- Ambil `Server Key` dan `Client Key` dari dashboard
- Update `src/.env`:
```env
MIDTRANS_SERVER_KEY=SB-Mid-server-xxxxxxxxxxxxx
MIDTRANS_CLIENT_KEY=SB-Mid-client-xxxxxxxxxxxxx
MIDTRANS_IS_PRODUCTION=false
```
Snap popup muncul dengan VA/E-Wallet/QRIS/CC test.

## Flow

**Dev Mode:**
1. User checkout → order langsung `paid` + `processing`

**Sandbox Mode:**
1. User checkout → `CheckoutController@store` create order + Snap token
2. Payment page tampil Midtrans Snap popup (VA/E-Wallet/QRIS)
3. User bayar → status tetap `pending_payment` (auto-update butuh webhook - optional)

## Test Cards (Sandbox)

- **Success**: `4811 1111 1111 1114` (CVV: 123, Exp: any future)
- **Pending**: `4111 1111 1111 1111`
- **Gagal**: `4911 1111 1111 1113`

VA/E-Wallet: pilih dari Snap popup, ikuti instruksi simulator.

## Webhook (Optional - Production Only)

Webhook auto-update order status saat payment berhasil. Development bisa skip.

Setup (production):
1. Expose server: `npx expose 8080` atau ngrok
2. Daftar webhook URL di Midtrans Dashboard: `https://your-url.com/webhook/midtrans`
3. Webhook handle via `MidtransWebhookController`

ponytail: Midtrans signature verification ada di SDK `Notification` class. Production: tambah IP whitelist.
