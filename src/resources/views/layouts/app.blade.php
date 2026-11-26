<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'LokalMart — Marketplace Produk UMKM Nusantara')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex flex-col bg-gray-50 text-gray-800">
    {{-- Sticky Marketplace Header --}}
    <header class="sticky top-0 z-40 bg-gradient-to-r from-brand-600 to-brand-500 text-white shadow-md">
        {{-- Top info bar --}}
        <div class="border-b border-white/15 bg-brand-700/40 text-xs">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-1.5 flex items-center justify-between gap-4">
                <span class="truncate">Dukung Produk Lokal UMKM Indonesia &bull; Pengiriman Terpercaya</span>
                <div class="flex items-center gap-4 shrink-0">
                    @auth
                        @if(auth()->user()->isAdmin())
                            <a href="{{ route('admin.dashboard') }}" class="font-semibold hover:underline flex items-center gap-1">
                                <span>Panel Admin Toko</span>
                            </a>
                        @endif
                        <a href="{{ route('orders.index') }}" class="hover:underline hidden sm:inline">Pesanan Saya</a>
                    @else
                        <a href="{{ route('login') }}" class="hover:underline">Masuk</a>
                        <a href="{{ route('register') }}" class="hover:underline font-medium">Daftar</a>
                    @endauth
                </div>
            </div>
        </div>

        {{-- Main Header Row --}}
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-3">
            <div class="flex flex-wrap items-center justify-between gap-3 md:gap-6">
                {{-- Logo --}}
                <a href="{{ route('home') }}" class="flex items-center gap-2.5 shrink-0 group">
                    <div class="w-10 h-10 rounded-xl bg-white text-brand-600 flex items-center justify-center shadow-sm group-hover:scale-105 transition">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                        </svg>
                    </div>
                    <div>
                        <span class="text-xl font-extrabold tracking-tight block leading-none">LokalMart</span>
                        <span class="text-[11px] text-orange-100 font-medium">Marketplace UMKM</span>
                    </div>
                </a>

                {{-- Search Bar --}}
                <form action="{{ route('home') }}" method="GET" class="order-3 md:order-2 w-full md:flex-1 md:max-w-2xl">
                    @if(request('kategori'))
                        <input type="hidden" name="kategori" value="{{ request('kategori') }}">
                    @endif
                    <div class="flex items-center bg-white rounded-lg p-1 shadow-sm focus-within:ring-2 focus-within:ring-orange-200">
                        <input
                            type="text"
                            name="q"
                            value="{{ request('q') }}"
                            placeholder="Cari kopi gayo, keripik tempe, batik, tas rotan..."
                            class="w-full px-3 py-1.5 text-sm text-gray-800 placeholder-gray-400 bg-transparent focus:outline-none"
                        >
                        <button type="submit" aria-label="Cari produk" class="bg-brand-500 hover:bg-brand-600 text-white px-4 py-1.5 rounded-md text-sm font-semibold transition flex items-center gap-1.5 shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M11 19a8 8 0 100-16 8 8 0 000 16z"/>
                            </svg>
                            <span class="hidden sm:inline">Cari</span>
                        </button>
                    </div>
                </form>

                {{-- Cart & Auth Actions --}}
                <div class="order-2 md:order-3 flex items-center gap-3 shrink-0">
                    <a href="{{ route('cart.index') }}" class="relative p-2 rounded-lg hover:bg-white/15 transition" title="Keranjang Belanja">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-1.5 6h13M10 21a1 1 0 100-2 1 1 0 000 2zm8 0a1 1 0 100-2 1 1 0 000 2z"/>
                        </svg>
                        @if(($headerCartCount ?? 0) > 0)
                            <span class="absolute -top-0.5 -right-0.5 min-w-[20px] h-5 px-1 rounded-full bg-white text-brand-600 text-[11px] font-bold flex items-center justify-center shadow">
                                {{ $headerCartCount }}
                            </span>
                        @endif
                    </a>

                    @auth
                        <div class="flex items-center gap-2">
                            <a href="{{ route('orders.index') }}" class="sm:hidden px-2.5 py-1.5 rounded-lg bg-white/15 text-xs font-semibold">
                                Pesanan
                            </a>
                            <div class="hidden lg:flex flex-col text-right leading-tight">
                                <span class="text-xs font-semibold">{{ auth()->user()->name }}</span>
                                <span class="text-[10px] text-orange-100">{{ auth()->user()->isAdmin() ? 'Admin Toko' : 'Pelanggan' }}</span>
                            </div>
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="px-3 py-1.5 rounded-lg bg-white/15 hover:bg-white/25 text-xs font-semibold transition">
                                    Keluar
                                </button>
                            </form>
                        </div>
                    @else
                        <div class="flex items-center gap-2">
                            <a href="{{ route('login') }}" class="px-3 py-1.5 rounded-lg bg-white text-brand-600 hover:bg-orange-50 text-xs sm:text-sm font-bold transition shadow-sm">
                                Masuk
                            </a>
                        </div>
                    @endauth
                </div>
            </div>
        </div>
    </header>

    {{-- Flash Messages --}}
    <div class="max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 mt-4 space-y-2">
        @if(session('success'))
            <div data-alert-box class="flex items-center justify-between gap-3 bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-xl text-sm shadow-sm">
                <span>{{ session('success') }}</span>
                <button type="button" data-dismiss-alert class="text-emerald-600 hover:text-emerald-900 font-bold">&times;</button>
            </div>
        @endif

        @if(session('error'))
            <div data-alert-box class="flex items-center justify-between gap-3 bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-xl text-sm shadow-sm">
                <span>{{ session('error') }}</span>
                <button type="button" data-dismiss-alert class="text-red-600 hover:text-red-900 font-bold">&times;</button>
            </div>
        @endif

        @if(session('info'))
            <div data-alert-box class="flex items-center justify-between gap-3 bg-blue-50 border border-blue-200 text-blue-800 px-4 py-3 rounded-xl text-sm shadow-sm">
                <span>{{ session('info') }}</span>
                <button type="button" data-dismiss-alert class="text-blue-600 hover:text-blue-900 font-bold">&times;</button>
            </div>
        @endif

        @if($errors->any())
            <div data-alert-box class="bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-xl text-sm shadow-sm">
                <div class="font-semibold mb-1">Periksa kembali isian Anda:</div>
                <ul class="list-disc list-inside space-y-0.5">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
    </div>

    {{-- Page Content --}}
    <main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-6">
        @yield('content')
    </main>

    {{-- Footer --}}
    <footer class="bg-white border-t border-gray-200 mt-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 flex flex-col sm:flex-row items-center justify-between gap-4 text-sm text-gray-500">
            <div class="flex items-center gap-2">
                <span class="font-bold text-brand-600">LokalMart</span>
                <span>&copy; {{ date('Y') }} &bull; Etalase Resmi UMKM Nusantara</span>
            </div>
            <p class="text-xs text-gray-400 text-center sm:text-right">
                Aplikasi demo e-commerce UMKM dengan mode pembayaran simulasi (bukan transaksi finansial nyata).
            </p>
        </div>
    </footer>
</body>
</html>
