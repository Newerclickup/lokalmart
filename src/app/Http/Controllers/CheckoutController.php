<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Services\CheckoutService;
use App\Services\MidtransService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function index(): View|RedirectResponse
    {
        $cartItems = CartItem::with('product.category')
            ->where('user_id', Auth::id())
            ->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')
                ->with('error', 'Keranjang belanja Anda masih kosong. Silakan pilih produk terlebih dahulu.');
        }

        $totalPrice = $cartItems->sum(fn (CartItem $item) => $item->quantity * ($item->product?->price ?? 0));

        $user = Auth::user();
        $defaultAddress = collect([$user->address, $user->city, $user->postal_code])
            ->filter()
            ->implode(', ');

        return view('checkout.index', [
            'cartItems' => $cartItems,
            'totalPrice' => $totalPrice,
            'defaultAddress' => $defaultAddress,
            'hasProfileAddress' => filled($user->address),
        ]);
    }

    public function store(Request $request, CheckoutService $checkoutService, MidtransService $midtrans): RedirectResponse
    {
        $validated = $request->validate([
            'shipping_address' => ['required', 'string', 'min:10', 'max:1000'],
        ], [
            'shipping_address.required' => 'Alamat pengiriman wajib diisi.',
            'shipping_address.min' => 'Alamat pengiriman minimal 10 karakter (cantumkan jalan, kecamatan, kota).',
            'shipping_address.max' => 'Alamat pengiriman maksimal 1000 karakter.',
        ]);

        $order = $checkoutService->placeOrder($request->user(), $validated['shipping_address']);

        // Dev mode: skip payment jika MIDTRANS_SERVER_KEY kosong
        if (empty(config('services.midtrans.server_key'))) {
            $order->update([
                'payment_status' => 'paid',
                'status' => \App\Models\Order::STATUS_PROCESSING,
                'payment_method' => 'dev_bypass',
                'paid_at' => now(),
            ]);
            return redirect()->route('orders.show', $order)
                ->with('success', "Pesanan {$order->order_code} berhasil dibuat dan langsung diproses (dev mode).");
        }

        // Sandbox/Production: generate Snap token
        try {
            $snapToken = $midtrans->createSnapToken($order);
            $order->update(['midtrans_snap_token' => $snapToken]);
        } catch (\Exception $e) {
            // ponytail: fallback ke simulasi jika Midtrans gagal
            Log::warning('Midtrans snap token failed: ' . $e->getMessage());
        }

        return redirect()->route('orders.payment', $order)
            ->with('success', "Pesanan {$order->order_code} berhasil dibuat! Silakan lakukan pembayaran.");
    }
}
