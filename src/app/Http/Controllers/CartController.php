<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class CartController extends Controller
{
    public function index(): View
    {
        $cartItems = CartItem::with('product.category')
            ->where('user_id', Auth::id())
            ->orderByDesc('updated_at')
            ->get();

        $totalPrice = $cartItems->sum(fn (CartItem $item) => $item->quantity * ($item->product?->price ?? 0));

        return view('cart.index', [
            'cartItems' => $cartItems,
            'totalPrice' => $totalPrice,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'quantity' => ['required', 'integer', 'min:1'],
        ], [
            'product_id.required' => 'Produk tidak ditemukan.',
            'product_id.exists' => 'Produk yang dipilih tidak tersedia.',
            'quantity.required' => 'Jumlah produk wajib diisi.',
            'quantity.integer' => 'Jumlah produk harus berupa angka bulat.',
            'quantity.min' => 'Jumlah produk minimal 1 unit.',
        ]);

        $product = Product::findOrFail($validated['product_id']);

        if ($product->stock < 1) {
            return back()->with('error', 'Maaf, stok produk ini sedang habis.');
        }

        $existing = CartItem::where('user_id', Auth::id())
            ->where('product_id', $product->id)
            ->first();

        $newQuantity = ($existing ? $existing->quantity : 0) + (int) $validated['quantity'];

        if ($newQuantity > $product->stock) {
            return back()->with(
                'error',
                "Jumlah melebihi stok tersedia. Stok \"{$product->name}\" tersisa {$product->stock} unit."
            );
        }

        if ($existing) {
            $existing->update(['quantity' => $newQuantity]);
        } else {
            CartItem::create([
                'user_id' => Auth::id(),
                'product_id' => $product->id,
                'quantity' => $newQuantity,
            ]);
        }

        return back()->with('success', "Produk \"{$product->name}\" berhasil ditambahkan ke keranjang.");
    }

    public function update(Request $request, CartItem $cartItem): RedirectResponse
    {
        if ($cartItem->user_id !== Auth::id()) {
            abort(403, 'Anda tidak berhak mengubah item keranjang milik pengguna lain.');
        }

        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:1'],
        ], [
            'quantity.required' => 'Jumlah wajib diisi.',
            'quantity.integer' => 'Jumlah harus berupa angka bulat.',
            'quantity.min' => 'Jumlah minimal 1 unit.',
        ]);

        $product = $cartItem->product;
        if (! $product || (int) $validated['quantity'] > $product->stock) {
            $available = $product?->stock ?? 0;
            return back()->with(
                'error',
                "Stok \"{$product?->name}\" tidak mencukupi. Maksimal {$available} unit."
            );
        }

        $cartItem->update(['quantity' => (int) $validated['quantity']]);

        return back()->with('success', 'Jumlah produk di keranjang berhasil diperbarui.');
    }

    public function destroy(CartItem $cartItem): RedirectResponse
    {
        if ($cartItem->user_id !== Auth::id()) {
            abort(403, 'Anda tidak berhak menghapus item keranjang milik pengguna lain.');
        }

        $cartItem->delete();

        return back()->with('success', 'Produk berhasil dihapus dari keranjang.');
    }
}
