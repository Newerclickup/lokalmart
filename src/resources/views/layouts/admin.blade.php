<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Toko — LokalMart')</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-gray-100 text-gray-800 flex">
    <a href="#main-content" class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-50 focus:rounded-lg focus:bg-white focus:px-4 focus:py-2.5 focus:text-sm focus:font-bold focus:text-brand-700 focus:shadow-lg focus:outline-none focus:ring-2 focus:ring-brand-600 focus:ring-offset-2">
        Lewati ke konten utama
    </a>

    {{-- Backdrop mobile --}}
    <div id="admin-sidebar-backdrop" class="fixed inset-0 bg-black/40 z-30 hidden lg:hidden"></div>

    {{-- Sidebar Admin --}}
    <aside id="admin-sidebar" class="fixed inset-y-0 left-0 z-40 w-64 bg-slate-900 text-slate-100 flex flex-col transform -translate-x-full lg:translate-x-0 lg:static transition-transform duration-200 shrink-0">
        <div class="px-5 py-4 border-b border-slate-800 flex items-center justify-between">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5">
                <img
                    src="{{ asset('images/logo-mark.svg') }}"
                    alt="LokalMart"
                    width="36"
                    height="36"
                    class="w-9 h-9 rounded-lg"
                >
                <div>
                    <div class="font-bold text-base leading-tight">LokalMart</div>
                    <div class="text-[11px] text-slate-400">Panel Admin Toko</div>
                </div>
            </a>
        </div>

        <nav aria-label="Menu admin" class="flex-1 px-3 py-4 space-y-1 text-sm">
            <a href="{{ route('admin.dashboard') }}"
               @if(request()->routeIs('admin.dashboard')) aria-current="page" @endif
               class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition {{ request()->routeIs('admin.dashboard') ? 'bg-primary-600 text-white font-semibold' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                <span>Ringkasan Toko</span>
            </a>
            <a href="{{ route('admin.orders.index') }}"
               @if(request()->routeIs('admin.orders.*')) aria-current="page" @endif
               class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition {{ request()->routeIs('admin.orders.*') ? 'bg-primary-600 text-white font-semibold' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                <span>Kelola Pesanan</span>
            </a>
            <a href="{{ route('admin.products.index') }}"
               @if(request()->routeIs('admin.products.*')) aria-current="page" @endif
               class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition {{ request()->routeIs('admin.products.*') ? 'bg-primary-600 text-white font-semibold' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                <span>Kelola Produk</span>
            </a>
            <a href="{{ route('admin.categories.index') }}"
               @if(request()->routeIs('admin.categories.*')) aria-current="page" @endif
               class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition {{ request()->routeIs('admin.categories.*') ? 'bg-primary-600 text-white font-semibold' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                <span>Kelola Kategori</span>
            </a>
            <a href="{{ route('admin.reports.index') }}"
               @if(request()->routeIs('admin.reports.*')) aria-current="page" @endif
               class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition {{ request()->routeIs('admin.reports.*') ? 'bg-primary-600 text-white font-semibold' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                <span>Laporan Penjualan</span>
            </a>
            <a href="{{ route('admin.logs.index') }}"
               @if(request()->routeIs('admin.logs.*')) aria-current="page" @endif
               class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition {{ request()->routeIs('admin.logs.*') ? 'bg-primary-600 text-white font-semibold' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                <span>Log Aktivitas</span>
            </a>
        </nav>

        <div class="space-y-2 border-t border-slate-800 p-4">
            <x-button :href="route('home')" variant="secondary" size="sm" class="w-full">
                Lihat Etalase Toko
            </x-button>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <x-button type="submit" variant="danger" size="sm" class="w-full">
                    Keluar
                </x-button>
            </form>
        </div>
    </aside>

    {{-- Main Admin Area --}}
    <div class="flex-1 flex flex-col min-w-0">
        <header class="bg-white border-b border-gray-200 px-4 sm:px-6 py-3.5 flex items-center justify-between gap-4 sticky top-0 z-20">
            <div class="flex min-w-0 items-center gap-3">
                <button
                    type="button"
                    id="admin-sidebar-toggle"
                    class="inline-flex h-10 w-10 items-center justify-center rounded-lg border border-neutral-200 text-neutral-600 transition hover:bg-neutral-50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary-600 focus-visible:ring-offset-2 lg:hidden"
                    aria-label="Buka menu"
                    aria-controls="admin-sidebar"
                    aria-expanded="false"
                >
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
                <h1 class="truncate text-lg font-bold text-gray-900">@yield('page_title', 'Dashboard Admin')</h1>
            </div>
            <div class="flex min-w-0 items-center gap-2 text-xs text-gray-600 sm:text-sm">
                <span class="max-w-[45vw] truncate rounded-full border border-orange-200 bg-orange-50 px-2.5 py-1 font-semibold text-brand-700 sm:max-w-none">
                    Admin: {{ auth()->user()->name }}
                </span>
            </div>
        </header>

        <main id="main-content" tabindex="-1" class="flex-1 p-4 sm:p-6 space-y-6">
            <x-flash />

            @yield('content')
        </main>

        <footer class="mt-auto border-t border-neutral-200 bg-white px-4 py-4 text-xs text-neutral-500 sm:px-6">
            <div class="flex flex-col gap-1 sm:flex-row sm:items-center sm:justify-between">
                <p>&copy; {{ date('Y') }} LokalMart &bull; Panel Admin Toko</p>
                <p>Mode pembayaran simulasi — bukan transaksi finansial nyata.</p>
            </div>
        </footer>
    </div>
</body>
</html>
