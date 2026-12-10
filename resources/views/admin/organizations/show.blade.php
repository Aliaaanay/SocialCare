@extends('layouts.app')

@php
    $pageTitle = $organization->name;
    $pageSubtitle = 'Profil detail lembaga, legalitas operasional, performa donasi, dan manajemen staf.';
    $breadcrumbs = [
        ['label' => 'Organisasi', 'url' => route('admin.organizations.index')],
        ['label' => $organization->name, 'url' => '']
    ];
@endphp

@section('dashboard-content')
<div class="space-y-6" x-data="{ activeTab: 'overview' }">
    <!-- Header Profil Lembaga -->
    <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-xs">
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-6">
            <div class="flex items-start sm:items-center space-x-4">
                <div class="w-14 h-14 sm:w-16 sm:h-16 rounded-2xl bg-brand-50 text-brand-700 font-extrabold flex items-center justify-center text-xl shrink-0 border border-brand-200/80 shadow-xs">
                    {{ substr($organization->name, 0, 2) }}
                </div>
                <div class="min-w-0">
                    <div class="flex flex-wrap items-center gap-2.5">
                        <h2 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight">{{ $organization->name }}</h2>

                        @if ($organization->status === 'active' || $organization->status === 'verified')
                            <span class="inline-flex items-center space-x-1 px-2.5 py-0.5 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                <span class="capitalize">{{ $organization->status === 'verified' ? 'Terverifikasi' : 'Aktif' }}</span>
                            </span>
                        @elseif ($organization->status === 'pending')
                            <span class="inline-flex items-center space-x-1 px-2.5 py-0.5 rounded-full text-xs font-bold bg-amber-50 text-amber-700 border border-amber-200">
                                <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                                <span>Tertunda</span>
                            </span>
                        @elseif ($organization->status === 'suspended')
                            <span class="inline-flex items-center space-x-1 px-2.5 py-0.5 rounded-full text-xs font-bold bg-rose-50 text-rose-700 border border-rose-200">
                                <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                                <span>Ditangguhkan</span>
                            </span>
                        @else
                            <span class="inline-flex items-center space-x-1 px-2.5 py-0.5 rounded-full text-xs font-bold bg-slate-100 text-slate-600 border border-slate-200">
                                <span class="w-1.5 h-1.5 rounded-full bg-slate-400"></span>
                                <span class="capitalize">{{ $organization->status }}</span>
                            </span>
                        @endif
                    </div>

                    <div class="flex flex-wrap items-center gap-y-1 gap-x-3 text-xs text-slate-500 mt-1.5">
                        <span class="font-medium text-slate-600">/{{ $organization->slug }}</span>
                        <span>&bull;</span>
                        <span class="font-medium">SK Legalitas: <strong class="text-slate-800">{{ $organization->legal_number ?? 'Belum Diisi' }}</strong></span>
                        <span>&bull;</span>
                        <span>Bergabung: {{ $organization->created_at->format('d M Y') }}</span>
                    </div>
                </div>
            </div>

            <!-- Tombol Tindakan Cepat -->
            <div class="flex items-center space-x-3 shrink-0">
                <a href="{{ route('admin.organizations.index') }}"
                   class="inline-flex items-center space-x-1.5 px-3.5 py-2 rounded-xl text-xs font-semibold text-slate-700 bg-slate-100 hover:bg-slate-200 transition-colors">
                    <x-icon name="arrow-left" class="w-4 h-4 text-slate-500" />
                    <span>Direktori</span>
                </a>

                @can('organizations.manage')
                    <a href="{{ route('admin.organizations.settings', $organization) }}"
                       class="inline-flex items-center space-x-1.5 px-4 py-2 rounded-xl text-xs font-bold text-white bg-brand-600 hover:bg-brand-500 transition-colors shadow-xs">
                        <x-icon name="settings" class="w-4 h-4" />
                        <span>Pengaturan Tenant</span>
                    </a>
                @endcan
            </div>
        </div>

        <!-- Ringkasan Statistik Kartu Horisontal -->
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 sm:gap-4 mt-6 pt-6 border-t border-slate-100">
            <div class="p-3.5 rounded-xl bg-slate-50/80 border border-slate-100">
                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Donasi Terverifikasi</p>
                <p class="text-base sm:text-lg font-black text-slate-900 mt-0.5 truncate" title="Rp {{ number_format($verifiedDonationsTotal, 0, ',', '.') }}">
                    Rp {{ number_format($verifiedDonationsTotal, 0, ',', '.') }}
                </p>
            </div>
            <div class="p-3.5 rounded-xl bg-slate-50/80 border border-slate-100">
                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Program Donasi</p>
                <p class="text-base sm:text-lg font-black text-brand-600 mt-0.5">
                    {{ $organization->programs_count }} <span class="text-xs font-normal text-slate-400">Kampanye</span>
                </p>
            </div>
            <div class="p-3.5 rounded-xl bg-slate-50/80 border border-slate-100">
                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Mustahik Binaan</p>
                <p class="text-base sm:text-lg font-black text-indigo-600 mt-0.5">
                    {{ $organization->beneficiaries_count }} <span class="text-xs font-normal text-slate-400">Penerima</span>
                </p>
            </div>
            <div class="p-3.5 rounded-xl bg-slate-50/80 border border-slate-100">
                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Staf Pengelola</p>
                <p class="text-base sm:text-lg font-black text-purple-600 mt-0.5">
                    {{ $organization->users_count }} <span class="text-xs font-normal text-slate-400">Akun</span>
                </p>
            </div>
        </div>
    </div>

    <!-- Navigasi Tab Profil Organisasi -->
    <div class="border-b border-slate-200">
        <nav class="flex space-x-6 text-xs sm:text-sm font-semibold">
            <button type="button"
                    @click="activeTab = 'overview'"
                    :class="activeTab === 'overview' ? 'border-brand-500 text-brand-600' : 'border-transparent text-slate-500 hover:text-slate-700 hover:border-slate-300'"
                    class="py-3 px-1 border-b-2 transition-colors flex items-center space-x-2">
                <x-icon name="info" class="w-4 h-4" />
                <span>Ringkasan & Legalitas</span>
            </button>

            <button type="button"
                    @click="activeTab = 'programs'"
                    :class="activeTab === 'programs' ? 'border-brand-500 text-brand-600' : 'border-transparent text-slate-500 hover:text-slate-700 hover:border-slate-300'"
                    class="py-3 px-1 border-b-2 transition-colors flex items-center space-x-2">
                <x-icon name="layers" class="w-4 h-4" />
                <span>Program Donasi ({{ $programs->count() }})</span>
            </button>

            <button type="button"
                    @click="activeTab = 'staff'"
                    :class="activeTab === 'staff' ? 'border-brand-500 text-brand-600' : 'border-transparent text-slate-500 hover:text-slate-700 hover:border-slate-300'"
                    class="py-3 px-1 border-b-2 transition-colors flex items-center space-x-2">
                <x-icon name="users" class="w-4 h-4" />
                <span>Staf & Pengelola ({{ $staff->count() }})</span>
            </button>

            <button type="button"
                    @click="activeTab = 'audit'"
                    :class="activeTab === 'audit' ? 'border-brand-500 text-brand-600' : 'border-transparent text-slate-500 hover:text-slate-700 hover:border-slate-300'"
                    class="py-3 px-1 border-b-2 transition-colors flex items-center space-x-2">
                <x-icon name="file-text" class="w-4 h-4" />
                <span>Riwayat Audit Trail</span>
            </button>
        </nav>
    </div>

    <!-- Konten Tab 1: Ringkasan & Legalitas -->
    <div x-show="activeTab === 'overview'" class="space-y-6">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Informasi Kontak & Legalitas -->
            <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-xs">
                <h3 class="text-sm font-bold text-slate-900 pb-3 border-b border-slate-100 flex items-center space-x-2">
                    <x-icon name="shield-check" class="w-4 h-4 text-brand-600" />
                    <span>Identitas Legalitas & Perizinan</span>
                </h3>

                <dl class="mt-4 divide-y divide-slate-100 text-xs sm:text-sm">
                    <div class="py-2.5 flex justify-between">
                        <dt class="font-medium text-slate-500">Nama Resmi Lembaga</dt>
                        <dd class="font-bold text-slate-900 text-right">{{ $organization->name }}</dd>
                    </div>
                    <div class="py-2.5 flex justify-between">
                        <dt class="font-medium text-slate-500">No. SK Kemenkumham / Legalitas</dt>
                        <dd class="font-bold text-brand-700 bg-brand-50 px-2 py-0.5 rounded border border-brand-200 text-right">
                            {{ $organization->legal_number ?? 'Belum Terdaftar' }}
                        </dd>
                    </div>
                    <div class="py-2.5 flex justify-between">
                        <dt class="font-medium text-slate-500">Status Keabsahan</dt>
                        <dd class="font-bold text-emerald-700 capitalize text-right">{{ $organization->status }}</dd>
                    </div>
                    <div class="py-2.5 flex justify-between">
                        <dt class="font-medium text-slate-500">Tanggal Terdaftar Sistem</dt>
                        <dd class="font-semibold text-slate-800 text-right">{{ $organization->created_at->format('d F Y, H:i') }}</dd>
                    </div>
                </dl>
            </div>

            <!-- Alamat & Kontak Resmi -->
            <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-xs">
                <h3 class="text-sm font-bold text-slate-900 pb-3 border-b border-slate-100 flex items-center space-x-2">
                    <x-icon name="map-pin" class="w-4 h-4 text-brand-600" />
                    <span>Domisili & Kontak Kantor</span>
                </h3>

                <dl class="mt-4 divide-y divide-slate-100 text-xs sm:text-sm">
                    <div class="py-2.5 flex justify-between">
                        <dt class="font-medium text-slate-500">Email Korespondensi</dt>
                        <dd class="font-bold text-slate-900 text-right">{{ $organization->email }}</dd>
                    </div>
                    <div class="py-2.5 flex justify-between">
                        <dt class="font-medium text-slate-500">No. Telepon / Hotline</dt>
                        <dd class="font-semibold text-slate-800 text-right">{{ $organization->phone ?? 'Tidak Ada' }}</dd>
                    </div>
                    <div class="py-2.5 flex justify-between">
                        <dt class="font-medium text-slate-500">Alamat Kantor</dt>
                        <dd class="font-semibold text-slate-800 text-right max-w-xs">{{ $organization->address ?? 'Belum Diisi' }}</dd>
                    </div>
                    <div class="py-2.5 flex justify-between">
                        <dt class="font-medium text-slate-500">Kota / Provinsi</dt>
                        <dd class="font-semibold text-slate-800 text-right">
                            {{ $organization->city ?? '-' }}{{ $organization->province ? ', ' . $organization->province : '' }}
                        </dd>
                    </div>
                    <div class="py-2.5 flex justify-between">
                        <dt class="font-medium text-slate-500">Kode Pos</dt>
                        <dd class="font-semibold text-slate-800 text-right">{{ $organization->postal_code ?? '-' }}</dd>
                    </div>
                </dl>
            </div>
        </div>

        <!-- Rekening Bank & Pengaturan Kas -->
        <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-xs">
            <h3 class="text-sm font-bold text-slate-900 pb-3 border-b border-slate-100 flex items-center space-x-2">
                <x-icon name="wallet" class="w-4 h-4 text-brand-600" />
                <span>Pengaturan Rekening & Kas Lembaga</span>
            </h3>

            @php
                $bankAccounts = $organization->getSetting('bank_accounts', []);
            @endphp

            @if (!empty($bankAccounts) && is_array($bankAccounts))
                <div class="mt-4 grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4">
                    @foreach ($bankAccounts as $bank)
                        <div class="p-4 rounded-xl bg-slate-50 border border-slate-200/70">
                            <p class="text-xs font-bold text-slate-900">{{ $bank['bank_name'] ?? 'Bank' }}</p>
                            <p class="text-base font-extrabold text-brand-700 mt-1">{{ $bank['account_number'] ?? '-' }}</p>
                            <p class="text-[11px] text-slate-500 mt-0.5">a.n. {{ $bank['account_holder'] ?? $organization->name }}</p>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="mt-4 p-4 rounded-xl bg-slate-50 text-slate-500 text-xs flex items-center justify-between">
                    <span>Rekening kas lembaga terintegrasi dengan modul keuangan SocialCare.</span>
                    @can('organizations.manage')
                        <a href="{{ route('admin.organizations.settings', $organization) }}" class="text-brand-600 font-bold hover:underline">
                            Konfigurasi Rekening &rarr;
                        </a>
                    @endcan
                </div>
            @endif
        </div>
    </div>

    <!-- Konten Tab 2: Program Donasi Lembaga -->
    <div x-show="activeTab === 'programs'" class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden" style="display: none;">
        <div class="p-5 border-b border-slate-100 flex items-center justify-between">
            <div>
                <h3 class="text-sm font-bold text-slate-900">Program Donasi Terselenggara</h3>
                <p class="text-xs text-slate-500">Daftar kampanye penggalangan dana yang dikelola oleh {{ $organization->name }}</p>
            </div>
            @can('programs.create')
                <a href="/admin/programs/create" class="inline-flex items-center space-x-1.5 px-3 py-1.5 rounded-xl text-xs font-bold text-white bg-brand-600 hover:bg-brand-500 transition-colors">
                    <x-icon name="plus" class="w-3.5 h-3.5" />
                    <span>Tambah Program</span>
                </a>
            @endcan
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs sm:text-sm">
                <thead>
                    <tr class="bg-slate-50/80 border-b border-slate-200/80 text-[11px] font-bold text-slate-500 uppercase tracking-wider">
                        <th class="py-3 px-4 sm:px-6">Nama Program</th>
                        <th class="py-3 px-4">Kategori</th>
                        <th class="py-3 px-4 text-right">Target Dana</th>
                        <th class="py-3 px-4 text-right">Terkumpul</th>
                        <th class="py-3 px-4 text-center">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700">
                    @forelse ($programs as $prog)
                        <tr class="hover:bg-slate-50/60 transition-colors">
                            <td class="py-3.5 px-4 sm:px-6">
                                <p class="font-bold text-slate-900 truncate max-w-xs">{{ $prog->title }}</p>
                                <span class="text-[11px] text-slate-400">/{{ $prog->slug }}</span>
                            </td>
                            <td class="py-3.5 px-4 font-medium text-slate-600">
                                {{ $prog->category->name ?? 'Umum' }}
                            </td>
                            <td class="py-3.5 px-4 text-right font-semibold text-slate-800">
                                Rp {{ number_format($prog->target_amount, 0, ',', '.') }}
                            </td>
                            <td class="py-3.5 px-4 text-right font-bold text-emerald-600">
                                Rp {{ number_format($prog->collected_amount, 0, ',', '.') }}
                            </td>
                            <td class="py-3.5 px-4 text-center">
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $prog->status === 'active' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-slate-100 text-slate-600' }} capitalize">
                                    {{ $prog->status }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-8 text-center text-slate-400">
                                <x-icon name="layers" class="w-8 h-8 mx-auto text-slate-300 mb-2" />
                                <p class="text-xs font-semibold text-slate-600">Belum Ada Program Donasi</p>
                                <p class="text-[11px] text-slate-400 mt-0.5">Organisasi ini belum memiliki program penggalangan donasi terdaftar.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Konten Tab 3: Staf & Pengelola -->
    <div x-show="activeTab === 'staff'" class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden" style="display: none;">
        <div class="p-5 border-b border-slate-100 flex items-center justify-between">
            <div>
                <h3 class="text-sm font-bold text-slate-900">Staf & Pengelola Organisasi</h3>
                <p class="text-xs text-slate-500">Daftar pengguna dengan hak akses operasional pada {{ $organization->name }}</p>
            </div>
            @can('users.create')
                <a href="/admin/users/create?organization_id={{ $organization->id }}" class="inline-flex items-center space-x-1.5 px-3 py-1.5 rounded-xl text-xs font-bold text-white bg-brand-600 hover:bg-brand-500 transition-colors">
                    <x-icon name="user-plus" class="w-3.5 h-3.5" />
                    <span>Tambah Staf</span>
                </a>
            @endcan
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs sm:text-sm">
                <thead>
                    <tr class="bg-slate-50/80 border-b border-slate-200/80 text-[11px] font-bold text-slate-500 uppercase tracking-wider">
                        <th class="py-3 px-4 sm:px-6">Nama Staf</th>
                        <th class="py-3 px-4">Alamat Email</th>
                        <th class="py-3 px-4">Role / Peran</th>
                        <th class="py-3 px-4 text-center">Status Verifikasi</th>
                        <th class="py-3 px-4 text-right">Terdaftar</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700">
                    @forelse ($staff as $member)
                        <tr class="hover:bg-slate-50/60 transition-colors">
                            <td class="py-3.5 px-4 sm:px-6">
                                <div class="flex items-center space-x-3">
                                    <div class="w-8 h-8 rounded-full bg-brand-600 text-white font-bold flex items-center justify-center text-xs">
                                        {{ substr($member->name, 0, 1) }}
                                    </div>
                                    <span class="font-bold text-slate-900">{{ $member->name }}</span>
                                </div>
                            </td>
                            <td class="py-3.5 px-4 font-medium text-slate-600">{{ $member->email }}</td>
                            <td class="py-3.5 px-4">
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-brand-50 text-brand-700 border border-brand-200">
                                    {{ $member->getRoleNames()->first() ?? 'Member' }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4 text-center">
                                @if ($member->email_verified_at)
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700">Terverifikasi</span>
                                @else
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-slate-100 text-slate-500">Belum Verifikasi</span>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 text-right text-slate-500 text-xs">
                                {{ $member->created_at->format('d M Y') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-8 text-center text-slate-400">
                                <x-icon name="users" class="w-8 h-8 mx-auto text-slate-300 mb-2" />
                                <p class="text-xs font-semibold text-slate-600">Belum Ada Staf Terdaftar</p>
                                <p class="text-[11px] text-slate-400 mt-0.5">Belum ada akun pengguna yang ditugaskan ke organisasi ini.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Konten Tab 4: Riwayat Audit Trail -->
    <div x-show="activeTab === 'audit'" class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden" style="display: none;">
        <div class="p-5 border-b border-slate-100 flex items-center justify-between">
            <div>
                <h3 class="text-sm font-bold text-slate-900">Riwayat Audit Trail Lembaga</h3>
                <p class="text-xs text-slate-500">Catatan aktivitas penting dan perubahan status data pada organisasi ini</p>
            </div>
            @can('audit.view')
                <a href="/admin/audit-logs?organization_id={{ $organization->id }}" class="text-xs font-semibold text-brand-600 hover:underline">
                    Buka Log Lengkap &rarr;
                </a>
            @endcan
        </div>

        <div class="p-5 divide-y divide-slate-100">
            @forelse ($activityLogs as $log)
                <div class="py-3 flex items-start justify-between gap-4 text-xs">
                    <div class="flex items-start space-x-3 min-w-0">
                        <div class="w-7 h-7 rounded-lg bg-slate-100 text-slate-600 flex items-center justify-center shrink-0 mt-0.5">
                            <x-icon name="clock" class="w-3.5 h-3.5" />
                        </div>
                        <div class="min-w-0">
                            <p class="font-bold text-slate-900">
                                {{ $log->user->name ?? 'Sistem' }}
                                <span class="font-semibold text-brand-600">&bull; {{ $log->action }}</span>
                            </p>
                            <p class="text-slate-600 mt-0.5">{{ $log->description }}</p>
                        </div>
                    </div>
                    <span class="text-[10px] text-slate-400 shrink-0">{{ $log->created_at->diffForHumans() }}</span>
                </div>
            @empty
                <div class="py-8 text-center text-slate-400">
                    <x-icon name="file-text" class="w-8 h-8 mx-auto text-slate-300 mb-2" />
                    <p class="text-xs font-semibold text-slate-600">Belum Ada Rekaman Aktivitas</p>
                    <p class="text-[11px] text-slate-400 mt-0.5">Setiap mutasi donasi, perubahan profil, dan distribusi bantuan akan terekam otomatis.</p>
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection
