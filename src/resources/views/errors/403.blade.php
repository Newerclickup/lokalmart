@extends('layouts.app')

@section('title', '403 Akses Ditolak — LokalMart')

@section('content')
<div class="max-w-lg mx-auto bg-white rounded-2xl border border-gray-200 p-8 text-center shadow-sm mt-8">
    <div class="text-5xl font-black text-red-500 mb-3">403</div>
    <h1 class="text-xl font-bold text-gray-900 mb-2">Akses Ditolak</h1>
    <p class="text-sm text-gray-600 mb-6">
        {{ $exception->getMessage() ?: 'Anda tidak memiliki izin untuk mengakses halaman atau data ini.' }}
    </p>
    <a href="{{ route('home') }}" class="inline-block px-5 py-2.5 rounded-lg bg-brand-600 hover:bg-brand-700 text-white text-sm font-semibold transition focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-600 focus-visible:ring-offset-2">
        Kembali ke Beranda
    </a>
</div>
@endsection
