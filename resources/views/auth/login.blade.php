@extends('layouts.auth', [
    'title' => 'Masuk ke Portal',
    'subtitle' => 'Masuk ke portal manajemen donasi & bantuan sosial terverifikasi',
])

@section('auth-content')
<form method="POST" action="{{ route('login') }}" class="space-y-5">
    @csrf

    <!-- Alamat Email -->
    <x-input
        label="Alamat Email Akun"
        name="email"
        type="email"
        icon="mail"
        placeholder="nama@email.com atau akun@yayasan.org"
        value="{{ old('email') }}"
        required
        autofocus />

    <!-- Kata Sandi -->
    <x-input
        label="Kata Sandi"
        name="password"
        type="password"
        icon="lock"
        placeholder="••••••••"
        required />

    <!-- Opsi Remember Me & Lupa Password -->
    <div class="flex items-center justify-between text-xs">
        <label class="flex items-center space-x-2 text-slate-600 cursor-pointer select-none">
            <input type="checkbox" name="remember" class="w-4 h-4 rounded text-brand-600 border-slate-300 focus:ring-brand-500">
            <span>Ingat Sesi Saya</span>
        </label>

        <a href="{{ route('password.request') }}" class="font-medium text-brand-600 hover:text-brand-700 hover:underline">
            Lupa Kata Sandi?
        </a>
    </div>

    <!-- Tombol Submit -->
    <div class="pt-2">
        <x-button type="submit" size="lg" icon="log-in" class="w-full font-bold shadow-md shadow-brand-500/20">
            Masuk ke Portal
        </x-button>
    </div>
</form>

<!-- Tautan ke Halaman Registrasi Publik -->
<div class="mt-6 pt-5 border-t border-slate-100 text-center text-xs text-slate-600">
    <span>Belum memiliki akun? </span>
    <a href="{{ route('register') }}" class="font-bold text-brand-600 hover:text-brand-700 hover:underline">
        Daftar Donatur atau Penerima Bantuan
    </a>
</div>

<!-- Informasi Multi-Role Sistem -->
<div class="mt-4 p-3 bg-slate-50 border border-slate-200/60 rounded-xl text-[11px] text-slate-500 space-y-1">
    <div class="flex items-center space-x-1.5 font-semibold text-slate-700">
        <x-icon name="shield" class="w-3.5 h-3.5 text-brand-600 shrink-0" />
        <span>Autentikasi Multi-Role Terpadu:</span>
    </div>
    <p class="leading-relaxed text-slate-500">
        Form ini digunakan oleh seluruh staf yayasan (Admin, Finance, Verifikator, Petugas Sosial, Auditor), serta Donatur dan Penerima Bantuan.
    </p>
</div>
@endsection

