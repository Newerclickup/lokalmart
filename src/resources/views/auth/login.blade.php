@extends('layouts.app')

@section('title', 'Masuk — LokalMart')

@section('content')
<div class="max-w-md mx-auto bg-white rounded-2xl shadow-sm border border-gray-200 p-6 sm:p-8 mt-4">
    <div class="text-center mb-6">
        <h1 class="text-2xl font-extrabold text-gray-900">Masuk ke LokalMart</h1>
        <p class="text-sm text-gray-500 mt-1">Belanja produk UMKM pilihan atau kelola toko Anda</p>
    </div>

    <form action="{{ route('login.post') }}" method="POST" class="space-y-4">
        @csrf
        <div>
            <label for="email" class="block text-sm font-semibold text-gray-700 mb-1">Alamat Email</label>
            <input
                type="email"
                id="email"
                name="email"
                value="{{ old('email') }}"
                required
                autofocus
                placeholder="nama@contoh.test"
                class="w-full px-3.5 py-2.5 rounded-lg border border-gray-300 text-sm focus:ring-2 focus:ring-brand-500 focus:border-brand-500 outline-none"
            >
        </div>

        <div>
            <label for="password" class="block text-sm font-semibold text-gray-700 mb-1">Kata Sandi</label>
            <input
                type="password"
                id="password"
                name="password"
                required
                placeholder="Masukkan kata sandi"
                class="w-full px-3.5 py-2.5 rounded-lg border border-gray-300 text-sm focus:ring-2 focus:ring-brand-500 focus:border-brand-500 outline-none"
            >
        </div>

        <div class="flex items-center justify-between text-sm">
            <label class="inline-flex items-center gap-2 text-gray-600 cursor-pointer">
                <input type="checkbox" name="remember" class="rounded border-gray-300 text-brand-500 focus:ring-brand-500">
                <span>Ingat saya</span>
            </label>
        </div>

        <button type="submit" class="w-full py-2.5 px-4 rounded-lg bg-brand-600 hover:bg-brand-700 text-white font-bold text-sm transition shadow-sm focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-600 focus-visible:ring-offset-2">
            Masuk
        </button>
    </form>

    <div class="mt-6 pt-5 border-t border-gray-100 text-center text-sm text-gray-600">
        Belum punya akun?
        <a href="{{ route('register') }}" class="text-brand-600 font-semibold hover:underline">Daftar sekarang</a>
    </div>
</div>
@endsection
