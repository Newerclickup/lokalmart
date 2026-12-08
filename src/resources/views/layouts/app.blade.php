<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'LokalMart — Marketplace Produk UMKM Nusantara')</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex flex-col bg-gray-50 text-gray-800">
    <a href="#main-content" class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-50 focus:rounded-lg focus:bg-white focus:px-4 focus:py-2.5 focus:text-sm focus:font-bold focus:text-brand-700 focus:shadow-lg focus:outline-none focus:ring-2 focus:ring-brand-600 focus:ring-offset-2">
        Lewati ke konten utama
    </a>

    {{-- Sticky Marketplace Header --}}
    <header class="sticky top-0 z-40 bg-gradient-to-r from-brand-600 to-brand-700 text-white shadow-md">
        {{-- Top info bar (desktop/tablet) --}}
        <div class="hidden border-b border-white/15 bg-brand-700/40 text-xs sm:block">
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
                        <a href="{{ route('profile.edit') }}" class="hover:underline hidden sm:inline">Profil</a>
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
                    <img
                        src="{{ asset('images/logo-mark.svg') }}"
                        alt="LokalMart"
                        width="40"
                        height="40"
                        class="w-10 h-10 rounded-xl shadow-sm group-hover:scale-105 transition"
                    >
                    <div>
                        <span class="text-xl font-extrabold tracking-tight block leading-none">LokalMart</span>
                        <span class="text-[11px] text-orange-50 font-medium">Marketplace UMKM</span>
                    </div>
                </a>

                {{-- Search Bar --}}
                <form action="{{ route('home') }}" method="GET" class="order-3 md:order-2 w-full md:flex-1 md:max-w-2xl">
                    @if(request('kategori'))
                        <input type="hidden" name="kategori" value="{{ request('kategori') }}">
                    @endif
                    <div class="flex items-center bg-white rounded-lg p-1 shadow-sm focus-within:ring-2 focus-within:ring-brand-600">
                        <input
                            type="search"
                            name="q"
                            value="{{ request('q') }}"
                            aria-label="Cari produk"
                            placeholder="Cari kopi gayo, keripik tempe, batik, tas rotan..."
                            class="w-full px-3 py-1.5 text-sm text-gray-800 placeholder-gray-500 bg-transparent focus:outline-none"
                        >
                        <button type="submit" aria-label="Cari produk" class="bg-brand-600 hover:bg-brand-700 text-white px-4 py-1.5 rounded-md text-sm font-semibold transition flex items-center gap-1.5 shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M11 19a8 8 0 100-16 8 8 0 000 16z"/>
                            </svg>
                            <span class="hidden sm:inline">Cari</span>
                        </button>
                    </div>
                </form>

                {{-- Cart, Auth & Hamburger --}}
                <div class="order-2 md:order-3 flex items-center gap-2 sm:gap-3 shrink-0">
                    <a href="{{ route('cart.index') }}" class="relative p-2 rounded-lg hover:bg-white/15 transition" title="Keranjang Belanja" aria-label="Keranjang belanja">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-1.5 6h13M10 21a1 1 0 100-2 1 1 0 000 2zm8 0a1 1 0 100-2 1 1 0 000 2z"/>
                        </svg>
                        @if(($headerCartCount ?? 0) > 0)
                            <span class="absolute -top-0.5 -right-0.5 min-w-[20px] h-5 px-1 rounded-full bg-white text-primary-700 text-[11px] font-bold flex items-center justify-center shadow">
                                {{ $headerCartCount }}
                            </span>
                        @endif
                    </a>

                    @auth
                        <div class="hidden lg:flex items-center gap-2">
                            <div class="hidden xl:flex flex-col text-right leading-tight">
                                <span class="text-xs font-semibold">{{ auth()->user()->name }}</span>
                                <span class="text-[10px] text-orange-50">{{ auth()->user()->isAdmin() ? 'Admin Toko' : 'Pelanggan' }}</span>
                            </div>
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <x-button type="submit" variant="secondary" size="sm">Keluar</x-button>
                            </form>
                        </div>
                    @else
                        <x-button :href="route('login')" variant="secondary" size="sm" class="hidden lg:inline-flex">
                            Masuk
                        </x-button>
                    @endauth

                    {{-- Hamburger menu pelanggan --}}
                    <button
                        type="button"
                        id="customer-menu-toggle"
                        class="lg:hidden inline-flex h-10 w-10 items-center justify-center rounded-lg bg-white/15 text-white transition hover:bg-white/25 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white focus-visible:ring-offset-2 focus-visible:ring-offset-brand-700"
                        aria-label="Buka menu"
                        aria-controls="customer-mobile-menu"
                        aria-expanded="false"
                    >
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        {{-- Menu mobile pelanggan --}}
        <nav
            id="customer-mobile-menu"
            class="hidden max-h-[calc(100vh-4.5rem)] overflow-y-auto border-t border-white/15 bg-white text-neutral-800 shadow-lg lg:hidden"
            aria-label="Menu utama"
        >
            <div class="mx-auto max-w-7xl space-y-1 px-4 py-4 sm:px-6">
                <a href="{{ route('home') }}" class="flex items-center justify-between rounded-lg px-3 py-2.5 text-sm font-semibold transition hover:bg-primary-50 hover:text-primary-700">
                    <span>Beranda / Katalog</span>
                </a>
                <a href="{{ route('cart.index') }}" class="flex items-center justify-between rounded-lg px-3 py-2.5 text-sm font-semibold transition hover:bg-primary-50 hover:text-primary-700">
                    <span>Keranjang Belanja</span>
                    @if(($headerCartCount ?? 0) > 0)
                        <span class="inline-flex min-w-[24px] items-center justify-center rounded-full bg-primary-600 px-1.5 py-0.5 text-[11px] font-bold text-white">
                            {{ $headerCartCount }}
                        </span>
                    @endif
                </a>

                @auth
                    <a href="{{ route('orders.index') }}" class="flex items-center justify-between rounded-lg px-3 py-2.5 text-sm font-semibold transition hover:bg-primary-50 hover:text-primary-700">
                        <span>Pesanan Saya</span>
                    </a>
                    <a href="{{ route('profile.edit') }}" class="flex items-center justify-between rounded-lg px-3 py-2.5 text-sm font-semibold transition hover:bg-primary-50 hover:text-primary-700">
                        <span>Profil &amp; Alamat</span>
                    </a>
                    @if(auth()->user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="flex items-center justify-between rounded-lg px-3 py-2.5 text-sm font-semibold transition hover:bg-primary-50 hover:text-primary-700">
                            <span>Panel Admin Toko</span>
                        </a>
                    @endif

                    <div class="mt-2 space-y-2 border-t border-neutral-100 pt-3">
                        <p class="px-1 text-xs text-neutral-500">Masuk sebagai <span class="font-semibold text-neutral-700">{{ auth()->user()->name }}</span></p>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <x-button type="submit" variant="secondary" class="w-full">Keluar</x-button>
                        </form>
                    </div>
                @else
                    <div class="mt-2 grid grid-cols-2 gap-2 border-t border-neutral-100 pt-3">
                        <x-button :href="route('login')" variant="secondary" class="w-full">Masuk</x-button>
                        <x-button :href="route('register')" variant="primary" class="w-full">Daftar</x-button>
                    </div>
                @endauth
            </div>
        </nav>
    </header>

    {{-- Flash Messages --}}
    <x-flash class="max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 mt-4" />

    {{-- Page Content --}}
    <main id="main-content" tabindex="-1" class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-6">
        @yield('content')
    </main>

    {{-- Footer --}}
    <footer class="mt-12 border-t border-neutral-200 bg-white">
        <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 gap-8 sm:grid-cols-2 lg:grid-cols-4">
                <div class="sm:col-span-2">
                    <a href="{{ route('home') }}" class="inline-flex items-center gap-2.5">
                        <img src="{{ asset('images/logo-mark.svg') }}" alt="LokalMart" width="36" height="36" class="h-9 w-9 rounded-lg">
                        <span class="text-lg font-extrabold text-primary-700">LokalMart</span>
                    </a>
                    <p class="mt-3 max-w-md text-sm text-neutral-500">
                        Marketplace produk UMKM Nusantara. Dukung produk lokal berkualitas langsung dari perajin dan pelaku usaha daerah.
                    </p>
                </div>

                <div>
                    <h2 class="text-xs font-bold uppercase tracking-wider text-neutral-500">Jelajahi</h2>
                    <ul class="mt-3 space-y-2 text-sm">
                        <li><a href="{{ route('home') }}" class="text-neutral-600 transition hover:text-primary-700">Katalog Produk</a></li>
                        <li><a href="{{ route('cart.index') }}" class="text-neutral-600 transition hover:text-primary-700">Keranjang Belanja</a></li>
                        <li><a href="{{ route('orders.index') }}" class="text-neutral-600 transition hover:text-primary-700">Pesanan Saya</a></li>
                    </ul>
                </div>

                <div>
                    <h2 class="text-xs font-bold uppercase tracking-wider text-neutral-500">Akun</h2>
                    <ul class="mt-3 space-y-2 text-sm">
                        @auth
                            <li><a href="{{ route('orders.index') }}" class="text-neutral-600 transition hover:text-primary-700">Riwayat Pesanan</a></li>
                            <li><a href="{{ route('profile.edit') }}" class="text-neutral-600 transition hover:text-primary-700">Profil &amp; Alamat</a></li>
                            @if(auth()->user()->isAdmin())
                                <li><a href="{{ route('admin.dashboard') }}" class="text-neutral-600 transition hover:text-primary-700">Panel Admin Toko</a></li>
                            @endif
                        @else
                            <li><a href="{{ route('login') }}" class="text-neutral-600 transition hover:text-primary-700">Masuk</a></li>
                            <li><a href="{{ route('register') }}" class="text-neutral-600 transition hover:text-primary-700">Daftar Akun</a></li>
                        @endauth
                    </ul>
                </div>
            </div>

            <div class="mt-8 flex flex-col gap-2 border-t border-neutral-100 pt-6 text-xs text-neutral-500 sm:flex-row sm:items-center sm:justify-between">
                <p>&copy; {{ date('Y') }} LokalMart &bull; Etalase Resmi UMKM Nusantara</p>
                <p>Mode pembayaran simulasi — bukan transaksi finansial nyata.</p>
            </div>
        </div>
    </footer>
</body>
</html>
