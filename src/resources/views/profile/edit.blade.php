@extends('layouts.app')

@section('title', 'Profil & Alamat — LokalMart')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-extrabold text-gray-900">Profil &amp; Alamat Pengiriman</h1>
        <p class="text-sm text-gray-500">Data ini otomatis dipakai sebagai alamat pengiriman saat checkout.</p>
    </div>

    <form action="{{ route('profile.update') }}" method="POST" class="max-w-2xl space-y-5 rounded-2xl border border-gray-200 bg-white p-4 shadow-sm sm:p-6">
        @csrf
        @method('PUT')

        <div class="rounded-lg border border-gray-200 bg-gray-50 p-3 text-sm">
            <span class="text-gray-500">Email:</span>
            <span class="font-semibold text-gray-900 break-all">{{ $user->email }}</span>
            <span class="ml-1 text-xs text-gray-400">(tidak dapat diubah)</span>
        </div>

        <x-input name="name" label="Nama Lengkap" :value="$user->name" required />
        <x-input name="phone" type="tel" label="Nomor Telepon" :value="$user->phone" placeholder="08xxxxxxxxxx" required />

        <x-textarea name="address" label="Alamat Lengkap" rows="3" placeholder="Jalan, nomor, kelurahan, kecamatan" :value="$user->address" required />

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <x-input name="city" label="Kota / Kabupaten" :value="$user->city" required />
            <x-input name="postal_code" label="Kode Pos" :value="$user->postal_code" required />
        </div>

        <x-button type="submit" size="lg">Simpan Profil</x-button>
    </form>
@endsection
