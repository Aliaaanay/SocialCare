@extends('layouts.auth', [
    'title' => 'Atur Ulang Kata Sandi',
    'subtitle' => 'Silakan masukkan kata sandi baru yang aman untuk akun SocialCare Anda',
])

@section('auth-content')
<form method="POST" action="{{ route('password.update') }}" class="space-y-4">
    @csrf

    <!-- Token Reset -->
    <input type="hidden" name="token" value="{{ $token }}">

    <!-- Alamat Email -->
    <x-input
        label="Alamat Email Akun"
        name="email"
        type="email"
        icon="mail"
        placeholder="nama@email.com"
        value="{{ old('email', $email) }}"
        required
        autofocus />

    <!-- Kata Sandi Baru -->
    <x-input
        label="Kata Sandi Baru"
        name="password"
        type="password"
        icon="lock"
        placeholder="Minimal 8 karakter kombinasi"
        required />

    <!-- Konfirmasi Kata Sandi Baru -->
    <x-input
        label="Konfirmasi Kata Sandi Baru"
        name="password_confirmation"
        type="password"
        icon="shield-check"
        placeholder="Ketik ulang kata sandi baru"
        required />

    <!-- Tombol Submit -->
    <div class="pt-2">
        <x-button type="submit" size="lg" icon="check" class="w-full font-bold shadow-md shadow-brand-500/20">
            Perbarui Kata Sandi Saya
        </x-button>
    </div>
</form>

<!-- Tautan Kembali ke Login -->
<div class="mt-6 pt-5 border-t border-slate-100 text-center text-xs text-slate-600">
    <a href="{{ route('login') }}" class="font-bold text-brand-600 hover:text-brand-700 hover:underline">
        &larr; Batalkan dan Kembali ke Halaman Masuk
    </a>
</div>
@endsection
