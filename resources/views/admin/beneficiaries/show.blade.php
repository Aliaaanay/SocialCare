@extends('layouts.app')

@php
    $pageTitle = 'Profil Mustahik: ' . $beneficiary->full_name;
    $pageSubtitle = 'Rincian data kependudukan, kondisi sosial ekonomi, anggota keluarga, dokumen pendukung, dan riwayat bantuan.';
    $breadcrumbs = [
        ['label' => 'Penerima Bantuan', 'url' => route('admin.beneficiaries.index')],
        ['label' => $beneficiary->full_name, 'url' => '']
    ];
@endphp

@section('dashboard-content')
<div class="space-y-6">
    <!-- Tombol Kembali & Header Aksi -->
    <div class="flex items-center justify-between">
        <a href="{{ route('admin.beneficiaries.index') }}"
           class="inline-flex items-center space-x-2 text-xs font-bold text-slate-600 hover:text-slate-900 transition-colors">
            <x-icon name="arrow-left" class="w-4 h-4" />
            <span>Kembali ke Direktori Mustahik</span>
        </a>
    </div>

    <!-- Banner Header Profil Mustahik -->
    <div class="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-xs flex flex-col md:flex-row md:items-center justify-between gap-6">
        <div class="flex items-center space-x-4">
            <div class="w-16 h-16 rounded-2xl bg-brand-600 text-white font-black text-2xl flex items-center justify-center shrink-0 shadow-md shadow-brand-500/20">
                {{ strtoupper(substr($beneficiary->full_name, 0, 2)) }}
            </div>
            <div>
                <div class="flex items-center space-x-2">
                    <h2 class="text-xl font-black text-slate-900">{{ $beneficiary->full_name }}</h2>
                    @if ($beneficiary->status === 'verified')
                        <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-100 text-emerald-800 border border-emerald-200">
                            Terverifikasi Layak
                        </span>
                    @elseif ($beneficiary->status === 'pending')
                        <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold bg-amber-100 text-amber-800 border border-amber-200">
                            Menunggu Survei
                        </span>
                    @elseif ($beneficiary->status === 'blacklisted')
                        <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold bg-rose-100 text-rose-800 border border-rose-200">
                            Daftar Hitam
                        </span>
                    @endif
                </div>
                <p class="text-xs text-slate-500 mt-1">
                    <span class="font-mono font-bold text-slate-700">NIK: {{ $beneficiary->nik }}</span>
                    &bull; {{ $beneficiary->gender === 'male' ? 'Laki-laki' : 'Perempuan' }}, {{ $beneficiary->age ?? '-' }} tahun
                </p>
                <p class="text-[11px] text-slate-400 mt-0.5">
                    {{ $beneficiary->address }}, {{ $beneficiary->district ? "Kec. {$beneficiary->district}, " : '' }}{{ $beneficiary->city }}
                </p>
            </div>
        </div>

        <!-- 3 Kartu Metrik Ringkas -->
        <div class="grid grid-cols-2 sm:grid-cols-3 gap-3 shrink-0">
            <div class="bg-indigo-50/70 border border-indigo-200/60 p-3.5 rounded-2xl text-center min-w-[120px]">
                <p class="text-[10px] font-bold text-indigo-800 uppercase tracking-wider">Penghasilan</p>
                <p class="text-sm font-black text-indigo-700 mt-0.5 truncate" title="Rp {{ number_format((float) $beneficiary->monthly_income, 0, ',', '.') }}">
                    Rp {{ number_format((float) $beneficiary->monthly_income, 0, ',', '.') }}
                </p>
            </div>

            <div class="bg-emerald-50/70 border border-emerald-200/60 p-3.5 rounded-2xl text-center min-w-[120px]">
                <p class="text-[10px] font-bold text-emerald-800 uppercase tracking-wider">Tanggungan</p>
                <p class="text-sm font-black text-emerald-700 mt-0.5">
                    {{ $beneficiary->dependents_count }} jiwa
                </p>
            </div>

            <div class="bg-amber-50/70 border border-amber-200/60 p-3.5 rounded-2xl text-center min-w-[120px]">
                <p class="text-[10px] font-bold text-amber-800 uppercase tracking-wider">Permohonan</p>
                <p class="text-sm font-black text-amber-700 mt-0.5">
                    {{ $beneficiary->applications->count() }} kali
                </p>
            </div>
        </div>
    </div>

    <!-- Grid Detail Konten: Informasi Kependudukan & Anggota Keluarga -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Kolom Kiri: Informasi Kependudukan & Kontak -->
        <div class="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-xs space-y-4">
            <h3 class="text-xs font-bold text-slate-800 uppercase tracking-wider border-b border-slate-100 pb-3 flex items-center space-x-2">
                <x-icon name="user" class="w-4 h-4 text-brand-600" />
                <span>Data Kependudukan & Kontak</span>
            </h3>

            <div class="space-y-3 text-xs">
                <div>
                    <span class="text-slate-400 block text-[11px]">Nama Lengkap Sesuai KTP</span>
                    <span class="font-bold text-slate-900">{{ $beneficiary->full_name }}</span>
                </div>

                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <span class="text-slate-400 block text-[11px]">NIK</span>
                        <span class="font-mono font-bold text-slate-800">{{ $beneficiary->nik }}</span>
                    </div>
                    <div>
                        <span class="text-slate-400 block text-[11px]">Nomor KK</span>
                        <span class="font-mono font-bold text-slate-800">{{ $beneficiary->family_card_number ?? '-' }}</span>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <span class="text-slate-400 block text-[11px]">Tanggal Lahir</span>
                        <span class="font-bold text-slate-800">{{ $beneficiary->birth_date?->format('d M Y') ?? '-' }}</span>
                    </div>
                    <div>
                        <span class="text-slate-400 block text-[11px]">Nomor HP / WhatsApp</span>
                        <span class="font-bold text-slate-800">{{ $beneficiary->phone_number ?? '-' }}</span>
                    </div>
                </div>

                <div>
                    <span class="text-slate-400 block text-[11px]">Pekerjaan Utama</span>
                    <span class="font-bold text-slate-800">{{ $beneficiary->occupation ?? '-' }}</span>
                </div>

                <div>
                    <span class="text-slate-400 block text-[11px]">Status Tempat Tinggal</span>
                    <span class="inline-flex px-2 py-0.5 rounded text-[10px] font-bold bg-slate-100 text-slate-700 mt-0.5">
                        {{ match($beneficiary->housing_status) {
                            'owned' => 'Milik Sendiri',
                            'rented' => 'Sewa / Kontrak',
                            'staying_with_relatives' => 'Menumpang Kerabat',
                            'homeless' => 'Tunawisma',
                            default => ucfirst($beneficiary->housing_status ?? '-'),
                        } }}
                    </span>
                </div>

                <div class="pt-2 border-t border-slate-100">
                    <span class="text-slate-400 block text-[11px]">Alamat Lengkap</span>
                    <p class="font-medium text-slate-800 mt-0.5">
                        {{ $beneficiary->address }}
                        @if ($beneficiary->rt_rw)
                            RT/RW {{ $beneficiary->rt_rw }}
                        @endif
                        @if ($beneficiary->village)
                            , Kel. {{ $beneficiary->village }}
                        @endif
                        @if ($beneficiary->district)
                            , Kec. {{ $beneficiary->district }}
                        @endif
                        , {{ $beneficiary->city }}, {{ $beneficiary->province }}
                        {{ $beneficiary->postal_code }}
                    </p>
                </div>

                <div class="pt-2 border-t border-slate-100">
                    <span class="text-slate-400 block text-[11px]">Petugas Sosial Pendamping</span>
                    <p class="font-bold text-slate-900 mt-0.5">
                        {{ $beneficiary->assignedWorker?->name ?? 'Belum ada petugas ditugaskan' }}
                    </p>
                </div>
            </div>
        </div>

        <!-- Kolom Kanan: Anggota Keluarga & Permohonan Bantuan -->
        <div class="lg:col-span-2 space-y-6">
            <!-- 1. Daftar Anggota Keluarga -->
            <div class="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-xs space-y-4">
                <h3 class="text-xs font-bold text-slate-800 uppercase tracking-wider border-b border-slate-100 pb-3 flex items-center justify-between">
                    <div class="flex items-center space-x-2">
                        <x-icon name="users" class="w-4 h-4 text-brand-600" />
                        <span>Anggota Keluarga Tercatat</span>
                    </div>
                    <span class="text-[11px] font-bold text-slate-500">
                        {{ $beneficiary->families->count() }} Jiwa
                    </span>
                </h3>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse text-xs">
                        <thead>
                            <tr class="bg-slate-50 border-b border-slate-200 text-[11px] font-bold text-slate-500 uppercase tracking-wider">
                                <th class="py-2.5 px-3">Nama Lengkap</th>
                                <th class="py-2.5 px-3">Hubungan</th>
                                <th class="py-2.5 px-3">Gender</th>
                                <th class="py-2.5 px-3">Pekerjaan</th>
                                <th class="py-2.5 px-3 text-right">Tanggungan</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse ($beneficiary->families as $family)
                                <tr class="hover:bg-slate-50/50">
                                    <td class="py-2.5 px-3 font-semibold text-slate-900">
                                        {{ $family->full_name }}
                                        @if ($family->nik)
                                            <span class="block text-[10px] text-slate-400 font-mono">{{ $family->nik }}</span>
                                        @endif
                                    </td>
                                    <td class="py-2.5 px-3 text-slate-700">{{ $family->relationship }}</td>
                                    <td class="py-2.5 px-3 text-slate-500">{{ $family->gender === 'male' ? 'L' : 'P' }}</td>
                                    <td class="py-2.5 px-3 text-slate-600">{{ $family->occupation ?? '-' }}</td>
                                    <td class="py-2.5 px-3 text-right">
                                        <span class="inline-flex px-1.5 py-0.5 rounded text-[10px] font-bold {{ $family->is_dependent ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-50 text-slate-500' }}">
                                            {{ $family->is_dependent ? 'Ya' : 'Tidak' }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="py-6 px-3 text-center text-slate-400 italic">
                                        Belum ada data anggota keluarga yang dicatat.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- 2. Riwayat Permohonan Bantuan Sosial -->
            <div class="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-xs space-y-4">
                <h3 class="text-xs font-bold text-slate-800 uppercase tracking-wider border-b border-slate-100 pb-3 flex items-center justify-between">
                    <div class="flex items-center space-x-2">
                        <x-icon name="file-text" class="w-4 h-4 text-brand-600" />
                        <span>Riwayat Pengajuan Bantuan</span>
                    </div>
                    <span class="text-[11px] font-bold text-slate-500">
                        {{ $beneficiary->applications->count() }} Pengajuan
                    </span>
                </h3>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse text-xs">
                        <thead>
                            <tr class="bg-slate-50 border-b border-slate-200 text-[11px] font-bold text-slate-500 uppercase tracking-wider">
                                <th class="py-2.5 px-3">Kode Pengajuan</th>
                                <th class="py-2.5 px-3">Jenis Bantuan</th>
                                <th class="py-2.5 px-3">Tanggal Pengajuan</th>
                                <th class="py-2.5 px-3 text-right">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse ($beneficiary->applications as $app)
                                <tr class="hover:bg-slate-50/50">
                                    <td class="py-2.5 px-3 font-mono font-bold text-brand-700">
                                        {{ $app->application_code }}
                                    </td>
                                    <td class="py-2.5 px-3 font-semibold text-slate-800">
                                        {{ $app->assistanceType?->name ?? 'Bantuan Sosial' }}
                                    </td>
                                    <td class="py-2.5 px-3 text-slate-500 text-[11px]">
                                        {{ $app->created_at?->format('d M Y, H:i') }}
                                    </td>
                                    <td class="py-2.5 px-3 text-right">
                                        <span class="inline-flex px-2 py-0.5 rounded-full text-[10px] font-bold {{ $app->status === 'approved' ? 'bg-emerald-100 text-emerald-800' : ($app->status === 'pending' ? 'bg-amber-100 text-amber-800' : 'bg-rose-100 text-rose-800') }}">
                                            {{ ucfirst($app->status) }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="py-6 px-3 text-center text-slate-400 italic">
                                        Belum ada riwayat pengajuan bantuan sosial.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

