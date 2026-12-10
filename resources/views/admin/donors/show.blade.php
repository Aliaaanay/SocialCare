@extends('layouts.app')

@php
    $pageTitle = 'Profil Donatur: ' . $donor->name;
    $pageSubtitle = 'Rincian data identitas, preferensi privasi, dan rekam jejak kontribusi donatur.';
    $breadcrumbs = [
        ['label' => 'Donatur', 'url' => route('admin.donors.index')],
        ['label' => $donor->name, 'url' => '']
    ];
@endphp

@section('dashboard-content')
<div class="space-y-6">
    <!-- Tombol Kembali & Header Aksi -->
    <div class="flex items-center justify-between">
        <a href="{{ route('admin.donors.index') }}"
           class="inline-flex items-center space-x-2 text-xs font-bold text-slate-600 hover:text-slate-900 transition-colors">
            <x-icon name="arrow-left" class="w-4 h-4" />
            <span>Kembali ke Direktori Donatur</span>
        </a>
    </div>

    <!-- Banner Header Profil Donatur -->
    <div class="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-xs flex flex-col md:flex-row md:items-center justify-between gap-6">
        <div class="flex items-center space-x-4">
            <div class="w-16 h-16 rounded-2xl bg-brand-600 text-white font-black text-2xl flex items-center justify-center shrink-0 shadow-md shadow-brand-500/20">
                {{ strtoupper(substr($donor->name, 0, 2)) }}
            </div>
            <div>
                <div class="flex items-center space-x-2">
                    <h2 class="text-xl font-black text-slate-900">{{ $donor->name }}</h2>
                    @if ($donor->profile?->is_anonymous_default)
                        <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold bg-amber-100 text-amber-800 border border-amber-200">
                            Anonim Default
                        </span>
                    @else
                        <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-100 text-emerald-800 border border-emerald-200">
                            Publik
                        </span>
                    @endif
                </div>
                <p class="text-xs text-slate-500 mt-1">
                    {{ $donor->email }} &bull; {{ $donor->profile?->phone_number ?? 'Nomor telepon belum diisi' }}
                </p>
                <p class="text-[11px] text-slate-400 mt-0.5">
                    Bergabung sejak {{ $donor->created_at?->format('d F Y') }} ({{ $donor->created_at?->diffForHumans() }})
                </p>
            </div>
        </div>

        <!-- 2 Kartu Metrik Ringkas -->
        <div class="grid grid-cols-2 gap-3 shrink-0">
            <div class="bg-emerald-50/70 border border-emerald-200/60 p-4 rounded-2xl text-center min-w-[140px]">
                <p class="text-[11px] font-bold text-emerald-800 uppercase tracking-wider">Donasi Berhasil</p>
                <p class="text-xl font-black text-emerald-700 mt-0.5">
                    {{ number_format($summary['total_verified_donations'] ?? 0) }}
                    <span class="text-xs font-semibold">kali</span>
                </p>
            </div>

            <div class="bg-indigo-50/70 border border-indigo-200/60 p-4 rounded-2xl text-center min-w-[140px]">
                <p class="text-[11px] font-bold text-indigo-800 uppercase tracking-wider">Total Donasi Uang</p>
                <p class="text-base font-black text-indigo-700 mt-0.5 truncate" title="Rp {{ number_format($summary['total_donated_amount'] ?? 0, 0, ',', '.') }}">
                    Rp {{ number_format($summary['total_donated_amount'] ?? 0, 0, ',', '.') }}
                </p>
            </div>
        </div>
    </div>

    <!-- Grid Konten: Biodata & Riwayat Donasi -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Kolom Kiri: Biodata & Kontak -->
        <div class="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-xs space-y-4">
            <h3 class="text-xs font-bold text-slate-800 uppercase tracking-wider border-b border-slate-100 pb-3 flex items-center space-x-2">
                <x-icon name="user" class="w-4 h-4 text-brand-600" />
                <span>Informasi Kontak & Domisili</span>
            </h3>

            <div class="space-y-3 text-xs">
                <div>
                    <span class="text-slate-400 block text-[11px]">Nama Lengkap</span>
                    <span class="font-bold text-slate-900">{{ $donor->name }}</span>
                </div>

                <div>
                    <span class="text-slate-400 block text-[11px]">Email Terdaftar</span>
                    <span class="font-bold text-slate-800">{{ $donor->email }}</span>
                </div>

                <div>
                    <span class="text-slate-400 block text-[11px]">Nomor WhatsApp / HP</span>
                    <span class="font-bold text-slate-800">{{ $donor->profile?->phone_number ?? '-' }}</span>
                </div>

                <div>
                    <span class="text-slate-400 block text-[11px]">Jenis Kelamin</span>
                    <span class="font-bold text-slate-800">
                        {{ match($donor->profile?->gender) {
                            'male' => 'Laki-laki',
                            'female' => 'Perempuan',
                            default => 'Belum ditentukan',
                        } }}
                    </span>
                </div>

                <div>
                    <span class="text-slate-400 block text-[11px]">Tanggal Lahir</span>
                    <span class="font-bold text-slate-800">
                        {{ $donor->profile?->birth_date?->format('d F Y') ?? '-' }}
                    </span>
                </div>

                <div class="pt-2 border-t border-slate-100">
                    <span class="text-slate-400 block text-[11px]">Alamat Lengkap</span>
                    <p class="font-medium text-slate-700 mt-0.5">
                        {{ $donor->profile?->address ?? '-' }}
                        @if ($donor->profile?->city)
                            , {{ $donor->profile->city }}
                        @endif
                        @if ($donor->profile?->province)
                            , {{ $donor->profile->province }}
                        @endif
                        @if ($donor->profile?->postal_code)
                            {{ $donor->profile->postal_code }}
                        @endif
                    </p>
                </div>

                @if ($donor->profile?->bio)
                    <div class="pt-2 border-t border-slate-100">
                        <span class="text-slate-400 block text-[11px]">Bio / Catatan</span>
                        <p class="italic text-slate-600 mt-0.5">"{{ $donor->profile->bio }}"</p>
                    </div>
                @endif
            </div>
        </div>

        <!-- Kolom Kanan: Tabel Riwayat Donasi -->
        <div class="lg:col-span-2 bg-white rounded-3xl p-6 border border-slate-200/80 shadow-xs space-y-4">
            <h3 class="text-xs font-bold text-slate-800 uppercase tracking-wider border-b border-slate-100 pb-3 flex items-center justify-between">
                <div class="flex items-center space-x-2">
                    <x-icon name="history" class="w-4 h-4 text-brand-600" />
                    <span>Riwayat Kontribusi Donasi</span>
                </div>
                <span class="text-[11px] font-bold text-slate-500">
                    {{ count($recentDonations) }} Transaksi
                </span>
            </h3>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-xs">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-200 text-[11px] font-bold text-slate-500 uppercase tracking-wider">
                            <th class="py-2.5 px-3">Kode Transaksi</th>
                            <th class="py-2.5 px-3">Program Tujuan</th>
                            <th class="py-2.5 px-3">Tipe</th>
                            <th class="py-2.5 px-3">Nominal</th>
                            <th class="py-2.5 px-3">Tanggal</th>
                            <th class="py-2.5 px-3 text-right">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($recentDonations as $donation)
                            <tr class="hover:bg-slate-50/50">
                                <td class="py-3 px-3 font-mono font-bold text-brand-700">
                                    {{ $donation->donation_code }}
                                </td>
                                <td class="py-3 px-3 text-slate-800 max-w-[200px]">
                                    @if ($donation->program)
                                        <a href="/admin/programs/{{ $donation->program->id }}" class="font-semibold text-brand-600 hover:underline">
                                            {{ $donation->program->title }}
                                        </a>
                                    @else
                                        <span class="text-slate-500 italic">Donasi Umum Lembaga</span>
                                    @endif
                                </td>
                                <td class="py-3 px-3">
                                    <span class="inline-flex px-2 py-0.5 rounded text-[10px] font-bold {{ $donation->type === 'money' ? 'bg-indigo-50 text-indigo-700' : 'bg-amber-50 text-amber-700' }}">
                                        {{ $donation->type === 'money' ? 'Uang' : 'Barang' }}
                                    </span>
                                </td>
                                <td class="py-3 px-3 font-bold text-slate-900">
                                    @if ($donation->type === 'money' && $donation->payment)
                                        Rp {{ number_format($donation->payment->nominal_amount, 0, ',', '.') }}
                                    @elseif ($donation->type === 'goods')
                                        <span class="text-slate-500 font-normal">Paket Barang</span>
                                    @else
                                        -
                                    @endif
                                </td>
                                <td class="py-3 px-3 text-slate-500 text-[11px]">
                                    {{ $donation->created_at?->format('d M Y, H:i') }}
                                </td>
                                <td class="py-3 px-3 text-right">
                                    <span class="inline-flex px-2 py-0.5 rounded-full text-[10px] font-bold {{ $donation->status === 'verified' ? 'bg-emerald-100 text-emerald-800' : ($donation->status === 'pending' ? 'bg-amber-100 text-amber-800' : 'bg-rose-100 text-rose-800') }}">
                                        {{ ucfirst($donation->status) }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-8 px-3 text-center text-slate-400 italic">
                                    Belum ada rekam jejak donasi yang tercatat untuk lembaga ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

