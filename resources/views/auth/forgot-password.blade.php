@extends('layouts.auth', [
    'title' => 'Lupa Kata Sandi',
    'subtitle' => 'Masukkan alamat email Anda untuk menerima tautan pemulihan kata sandi akun',
])

@section('auth-content')
@if (session('status'))
    <div class="mb-5 p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-900 text-xs flex items-start space-x-3 shadow-xs">
        <x-icon name="check-circle" class="w-5 h-5 text-emerald-600 shrink-0 mt-0.5" />
        <div class="space-y-1">
            <span class="font-bold block">Tautan Pemulihan Terkirim</span>
            <p class="leading-relaxed opacity-90">{{ session('status') }}</p>
        </div>
    </div>
@endif

<form method="POST" action="{{ route('password.email') }}" class="space-y-5">
    @csrf

    <!-- Alamat Email -->
    <x-input
        label="Alamat Email Terdaftar"
        name="email"
        type="email"
        icon="mail"
        placeholder="nama@email.com"
        value="{{ old('email') }}"
        required
        autofocus />

    <!-- Tombol Submit -->
    <div class="pt-2">
        <x-button type="submit" size="lg" icon="send" class="w-full font-bold shadow-md shadow-brand-500/20">
            Kirim Tautan Pemulihan
        </x-button>
    </div>
</form>

<!-- Tautan Kembali ke Login -->
<div class="mt-6 pt-5 border-t border-slate-100 text-center text-xs text-slate-600">
    <span>Sudah mengingat kata sandi Anda? </span>
    <a href="{{ route('login') }}" class="font-bold text-brand-600 hover:text-brand-700 hover:underline">
        Kembali ke Halaman Masuk
    </a>
</div>

<!-- Informasi Keamanan Reset Password -->
<div class="mt-4 p-3 bg-slate-50 border border-slate-200/60 rounded-xl text-[11px] text-slate-500 space-y-1">
    <div class="flex items-center space-x-1.5 font-semibold text-slate-700">
        <x-icon name="shield-check" class="w-3.5 h-3.5 text-brand-600 shrink-0" />
        <span>Keamanan Akun:</span>
    </div>
    <p class="leading-relaxed text-slate-500">
        Tautan reset kata sandi hanya berlaku selama 60 menit dan otomatis kedaluwarsa setelah digunakan.
    </p>
</div>
@endsection
