<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Toko — LokalMart')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-gray-100 text-gray-800 flex">
    {{-- Backdrop mobile --}}
    <div id="admin-sidebar-backdrop" class="fixed inset-0 bg-black/40 z-30 hidden lg:hidden"></div>

    {{-- Sidebar Admin --}}
    <aside id="admin-sidebar" class="fixed inset-y-0 left-0 z-40 w-64 bg-slate-900 text-slate-100 flex flex-col transform -translate-x-full lg:translate-x-0 lg:static transition-transform duration-200 shrink-0">
        <div class="px-5 py-4 border-b border-slate-800 flex items-center justify-between">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5">
                <div class="w-9 h-9 rounded-lg bg-brand-500 text-white flex items-center justify-center font-extrabold">
                    LM
                </div>
                <div>
                    <div class="font-bold text-base leading-tight">LokalMart</div>
                    <div class="text-[11px] text-slate-400">Panel Admin Toko</div>
                </div>
            </a>
        </div>

        <nav class="flex-1 px-3 py-4 space-y-1 text-sm">
            <a href="{{ route('admin.dashboard') }}"
               class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition {{ request()->routeIs('admin.dashboard') ? 'bg-brand-500 text-white font-semibold' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                <span>Ringkasan Toko</span>
            </a>
            <a href="{{ route('admin.orders.index') }}"
               class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition {{ request()->routeIs('admin.orders.*') ? 'bg-brand-500 text-white font-semibold' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                <span>Kelola Pesanan</span>
            </a>
            <a href="{{ route('admin.products.index') }}"
               class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition {{ request()->routeIs('admin.products.*') ? 'bg-brand-500 text-white font-semibold' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                <span>Kelola Produk</span>
            </a>
            <a href="{{ route('admin.categories.index') }}"
               class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition {{ request()->routeIs('admin.categories.*') ? 'bg-brand-500 text-white font-semibold' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                <span>Kelola Kategori</span>
            </a>
            <a href="{{ route('admin.reports.index') }}"
               class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition {{ request()->routeIs('admin.reports.*') ? 'bg-brand-500 text-white font-semibold' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                <span>Laporan Penjualan</span>
            </a>
        </nav>

        <div class="p-4 border-t border-slate-800 space-y-2 text-sm">
            <a href="{{ route('home') }}" class="block w-full text-center px-3 py-2 rounded-lg bg-slate-800 hover:bg-slate-700 text-slate-200 transition">
                Lihat Etalase Toko
            </a>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="w-full px-3 py-2 rounded-lg bg-red-600/20 hover:bg-red-600/30 text-red-300 font-medium transition">
                    Keluar
                </button>
            </form>
        </div>
    </aside>

    {{-- Main Admin Area --}}
    <div class="flex-1 flex flex-col min-w-0">
        <header class="bg-white border-b border-gray-200 px-4 sm:px-6 py-3.5 flex items-center justify-between gap-4 sticky top-0 z-20">
            <div class="flex items-center gap-3">
                <button type="button" id="admin-sidebar-toggle" class="lg:hidden p-2 rounded-lg border border-gray-200 text-gray-600 hover:bg-gray-50" aria-label="Buka menu">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
                <h1 class="text-lg font-bold text-gray-900">@yield('page_title', 'Dashboard Admin')</h1>
            </div>
            <div class="flex items-center gap-2 text-xs sm:text-sm text-gray-600">
                <span class="px-2.5 py-1 rounded-full bg-orange-50 text-brand-600 font-semibold border border-orange-200">
                    Admin: {{ auth()->user()->name }}
                </span>
            </div>
        </header>

        <main class="flex-1 p-4 sm:p-6 space-y-6">
            @if(session('success'))
                <div data-alert-box class="flex items-center justify-between gap-3 bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-xl text-sm">
                    <span>{{ session('success') }}</span>
                    <button type="button" data-dismiss-alert class="font-bold">&times;</button>
                </div>
            @endif

            @if(session('error'))
                <div data-alert-box class="flex items-center justify-between gap-3 bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-xl text-sm">
                    <span>{{ session('error') }}</span>
                    <button type="button" data-dismiss-alert class="font-bold">&times;</button>
                </div>
            @endif

            @if($errors->any())
                <div data-alert-box class="bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-xl text-sm">
                    <div class="font-semibold mb-1">Terjadi kesalahan input:</div>
                    <ul class="list-disc list-inside space-y-0.5">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</body>
</html>
