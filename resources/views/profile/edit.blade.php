@extends('layouts.app')

@php
    $pageTitle = 'Profil Akun & Pengaturan Pengguna';
    $pageSubtitle = 'Kelola data identitas pribadi, keamanan kata sandi, preferensi notifikasi, dan sesi login akun Anda.';
    $breadcrumbs = [
        ['label' => 'Dashboard', 'url' => route('dashboard')],
        ['label' => 'Profil Saya', 'url' => '']
    ];
@endphp

@section('dashboard-content')
    <livewire:profile.user-profile-manager />
@endsection

