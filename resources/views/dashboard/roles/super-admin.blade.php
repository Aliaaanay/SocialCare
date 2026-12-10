<!-- DASHBOARD SUPER ADMIN PLATFORM -->
@php
    $sa = $roleData['super_admin'] ?? [];
@endphp

<div class="space-y-6">
    <!-- 1. Header Banner Konteks Platform SaaS Global -->
    <div class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-slate-950 via-slate-900 to-indigo-950 p-6 text-white shadow-md border border-slate-800">
        <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <div class="inline-flex items-center space-x-2 px-2.5 py-1 rounded-lg bg-indigo-500/20 text-indigo-300 text-xs font-semibold mb-2 border border-indigo-500/30">
                    <x-icon name="shield" class="w-3.5 h-3.5" />
                    <span>Super Admin Platform</span>
                    <span>&bull;</span>
                    <span>Multi-Tenant Master Control</span>
                </div>
                <h2 class="text-xl sm:text-2xl font-bold tracking-tight">Pusat Kendali Platform SocialCare</h2>
                <p class="text-slate-300 text-xs sm:text-sm mt-1 max-w-2xl">
                    Pemantauan agregat seluruh yayasan terdaftar, pusat audit global, eskalasi pengaduan, dan keandalan integrasi sistem.
                </p>
            </div>
            <div class="flex items-center space-x-2.5 shrink-0">
                <a href="/admin/organizations" class="inline-flex items-center space-x-1.5 px-3.5 py-2 rounded-xl text-xs font-semibold bg-brand-600 hover:bg-brand-500 text-white transition-colors shadow-sm">
                    <x-icon name="building-2" class="w-4 h-4" />
                    <span>Kelola Organisasi</span>
                </a>
                <a href="/admin/audit-logs" class="inline-flex items-center space-x-1.5 px-3.5 py-2 rounded-xl text-xs font-semibold bg-white/10 hover:bg-white/20 text-white transition-colors border border-white/10">
                    <x-icon name="shield-alert" class="w-4 h-4" />
                    <span>Audit Trail Global</span>
                </a>
            </div>
        </div>
    </div>

    <!-- 2. Grid 6 Kartu Metrik Platform Global -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-6 gap-4">
        <x-stat-card title="Total Yayasan"
                     :value="$sa['total_organizations'] ?? 0"
                     subtext="Organisasi Terdaftar"
                     color="blue"
                     icon="building-2"
                     href="/admin/organizations" />

        <x-stat-card title="Yayasan Aktif"
                     :value="$sa['verified_organizations'] ?? 0"
                     subtext="Terverifikasi Sah"
                     color="emerald"
                     icon="check-circle"
                     href="/admin/organizations?status=verified" />

        <x-stat-card title="Menunggu Verifikasi"
                     :value="$sa['pending_organizations'] ?? 0"
                     subtext="Antrean Review"
                     color="amber"
                     icon="clock"
                     href="/admin/organizations?status=pending" />

        <x-stat-card title="Total Donasi Platform"
                     :value="'Rp ' . number_format($sa['total_platform_donations'] ?? 0, 0, ',', '.')"
                     subtext="Agregat Seluruh Yayasan"
                     color="brand"
                     icon="banknote" />

        <x-stat-card title="Total Donatur"
                     :value="$sa['total_donors'] ?? 0"
                     subtext="Pengguna Publik"
                     color="indigo"
                     icon="users"
                     href="/admin/donors" />

        <x-stat-card title="Pusat Pengaduan"
                     :value="$sa['pending_complaints'] ?? 0"
                     subtext="Tiket Terbuka"
                     color="rose"
                     icon="alert-circle"
                     href="/admin/complaints" />
    </div>

    <!-- 3. Antrean Verifikasi Yayasan & Eskalasi Aduan Prioritas -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Antrean 1: Yayasan Baru Menunggu Verifikasi -->
        <div class="bg-white rounded-2xl p-5 sm:p-6 border border-slate-200/80 shadow-xs flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between pb-4 border-b border-slate-100">
                    <div class="flex items-center space-x-2.5">
                        <div class="w-8 h-8 rounded-lg bg-amber-50 text-amber-600 flex items-center justify-center">
                            <x-icon name="building" class="w-4 h-4" />
                        </div>
                        <div>
                            <h3 class="text-sm font-bold text-slate-900">Pendaftaran Yayasan Menunggu Verifikasi</h3>
                            <p class="text-xs text-slate-400">Pemeriksaan legalitas lembaga sosial baru</p>
                        </div>
                    </div>
                    <span class="text-xs font-bold px-2 py-0.5 rounded-full bg-amber-50 text-amber-700 border border-amber-200">
                        {{ count($sa['pending_orgs_list'] ?? []) }} Antrean
                    </span>
                </div>

                <div class="mt-4 divide-y divide-slate-100">
                    @forelse ($sa['pending_orgs_list'] ?? [] as $pendingOrg)
                        <div class="py-3 flex items-center justify-between gap-3">
                            <div class="min-w-0">
                                <p class="text-xs font-bold text-slate-900 truncate">{{ $pendingOrg->name }}</p>
                                <p class="text-[11px] text-slate-500 truncate mt-0.5">
                                    {{ $pendingOrg->email ?? '-' }} &bull; {{ $pendingOrg->city ?? 'Indonesia' }}
                                </p>
                                <span class="text-[10px] text-slate-400">Didaftarkan: {{ $pendingOrg->created_at->diffForHumans() }}</span>
                            </div>
                            <div class="text-right shrink-0">
                                <a href="/admin/organizations/{{ $pendingOrg->id }}" class="inline-flex items-center space-x-1 px-3 py-1.5 rounded-lg text-xs font-semibold bg-brand-50 text-brand-700 hover:bg-brand-100 transition-colors">
                                    <span>Tinjau Legalitas</span>
                                    <x-icon name="arrow-right" class="w-3 h-3" />
                                </a>
                            </div>
                        </div>
                    @empty
                        <div class="py-8 text-center text-slate-400">
                            <x-icon name="check-check" class="w-8 h-8 mx-auto text-emerald-400 mb-2" />
                            <p class="text-xs font-semibold text-slate-600">Semua Yayasan Terverifikasi</p>
                            <p class="text-[11px] text-slate-400 mt-0.5">Tidak ada permohonan registrasi yayasan yang tertunda.</p>
                        </div>
                    @endforelse
                </div>
            </div>

            <div class="pt-3 border-t border-slate-100 text-center">
                <a href="/admin/organizations" class="text-xs font-semibold text-brand-600 hover:text-brand-700 hover:underline">
                    Buka Master Organisasi &rarr;
                </a>
            </div>
        </div>

        <!-- Antrean 2: Eskalasi Pengaduan Lintas Organisasi -->
        <div class="bg-white rounded-2xl p-5 sm:p-6 border border-slate-200/80 shadow-xs flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between pb-4 border-b border-slate-100">
                    <div class="flex items-center space-x-2.5">
                        <div class="w-8 h-8 rounded-lg bg-rose-50 text-rose-600 flex items-center justify-center">
                            <x-icon name="alert-octagon" class="w-4 h-4" />
                        </div>
                        <div>
                            <h3 class="text-sm font-bold text-slate-900">Eskalasi Pengaduan Prioritas Tinggi</h3>
                            <p class="text-xs text-slate-400">Pusat penyelesaian sengketa & transparansi publik</p>
                        </div>
                    </div>
                    <span class="text-xs font-bold px-2 py-0.5 rounded-full bg-rose-50 text-rose-700 border border-rose-200">
                        {{ count($sa['escalated_complaints'] ?? []) }} Tiket
                    </span>
                </div>

                <div class="mt-4 divide-y divide-slate-100">
                    @forelse ($sa['escalated_complaints'] ?? [] as $complaint)
                        <div class="py-3 flex items-center justify-between gap-3">
                            <div class="min-w-0">
                                <div class="flex items-center space-x-2">
                                    <span class="font-bold text-xs text-slate-900">{{ $complaint->ticket_code }}</span>
                                    <span class="px-1.5 py-0.2 rounded text-[9px] font-bold bg-rose-100 text-rose-700">Urgent</span>
                                </div>
                                <p class="text-[11px] text-slate-600 truncate mt-0.5 font-medium">{{ $complaint->subject }}</p>
                                <span class="text-[10px] text-slate-400">{{ $complaint->reporter_name }} &bull; {{ $complaint->created_at->diffForHumans() }}</span>
                            </div>
                            <div class="text-right shrink-0">
                                <a href="/admin/complaints/{{ $complaint->id }}" class="inline-flex items-center space-x-1 px-3 py-1.5 rounded-lg text-xs font-semibold bg-rose-50 text-rose-700 hover:bg-rose-100 transition-colors">
                                    <span>Investigasi</span>
                                    <x-icon name="arrow-right" class="w-3 h-3" />
                                </a>
                            </div>
                        </div>
                    @empty
                        <div class="py-8 text-center text-slate-400">
                            <x-icon name="shield-check" class="w-8 h-8 mx-auto text-emerald-400 mb-2" />
                            <p class="text-xs font-semibold text-slate-600">Tidak Ada Eskalasi Kritis</p>
                            <p class="text-[11px] text-slate-400 mt-0.5">Seluruh aduan masyarakat ditangani sesuai SLA.</p>
                        </div>
                    @endforelse
                </div>
            </div>

            <div class="pt-3 border-t border-slate-100 text-center">
                <a href="/admin/complaints" class="text-xs font-semibold text-brand-600 hover:text-brand-700 hover:underline">
                    Lihat Seluruh Pengaduan &rarr;
                </a>
            </div>
        </div>
    </div>

    <!-- 4. Status Kesehatan Integrasi Sistem & Audit Feed -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Status Layanan & Gateway -->
        <div class="bg-white rounded-2xl p-5 sm:p-6 border border-slate-200/80 shadow-xs space-y-4">
            <h3 class="text-sm font-bold text-slate-900 pb-3 border-b border-slate-100 flex items-center space-x-2">
                <x-icon name="server" class="w-4 h-4 text-brand-600" />
                <span>Kesehatan Integrasi Platform</span>
            </h3>

            <div class="space-y-3">
                <div class="flex items-center justify-between p-3 rounded-xl bg-slate-50 border border-slate-100">
                    <div class="flex items-center space-x-2.5">
                        <span class="w-2.5 h-2.5 rounded-full bg-emerald-500 animate-pulse"></span>
                        <span class="text-xs font-semibold text-slate-800">MySQL Database</span>
                    </div>
                    <span class="text-[11px] font-bold text-emerald-600">Online</span>
                </div>

                <div class="flex items-center justify-between p-3 rounded-xl bg-slate-50 border border-slate-100">
                    <div class="flex items-center space-x-2.5">
                        <span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span>
                        <span class="text-xs font-semibold text-slate-800">Midtrans Payment Gateway</span>
                    </div>
                    <span class="text-[11px] font-bold text-emerald-600">Snap & QRIS Aktif</span>
                </div>

                <div class="flex items-center justify-between p-3 rounded-xl bg-slate-50 border border-slate-100">
                    <div class="flex items-center space-x-2.5">
                        <span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span>
                        <span class="text-xs font-semibold text-slate-800">Broadcasting / Reverb</span>
                    </div>
                    <span class="text-[11px] font-bold text-emerald-600">4 Private Channels</span>
                </div>

                <div class="flex items-center justify-between p-3 rounded-xl bg-slate-50 border border-slate-100">
                    <div class="flex items-center space-x-2.5">
                        <span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span>
                        <span class="text-xs font-semibold text-slate-800">Laravel Queue Worker</span>
                    </div>
                    <span class="text-[11px] font-bold text-emerald-600">Ready</span>
                </div>
            </div>
        </div>

        <!-- Audit Trail Aktivitas Global -->
        <div class="lg:col-span-2 bg-white rounded-2xl p-5 sm:p-6 border border-slate-200/80 shadow-xs">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                <h3 class="text-sm font-bold text-slate-900 flex items-center space-x-2">
                    <x-icon name="shield" class="w-4 h-4 text-indigo-600" />
                    <span>Jejak Audit Trail Global (Append-Only)</span>
                </h3>
                <a href="/admin/audit-logs" class="text-xs font-semibold text-brand-600 hover:text-brand-700 hover:underline">
                    Semua Log &rarr;
                </a>
            </div>

            <div class="mt-4 divide-y divide-slate-100">
                @forelse ($sa['global_activities'] ?? [] as $activity)
                    <div class="py-3 flex items-start justify-between gap-3 text-xs">
                        <div class="min-w-0">
                            <p class="font-medium text-slate-800">{{ $activity->description }}</p>
                            <span class="text-[10px] text-slate-400 mt-0.5 block">
                                {{ $activity->user->name ?? 'Sistem' }} &bull; IP: {{ $activity->ip_address ?? '-' }} &bull; {{ $activity->created_at->diffForHumans() }}
                            </span>
                        </div>
                        <span class="px-2 py-0.5 rounded text-[10px] font-semibold bg-slate-100 text-slate-700 capitalize shrink-0">
                            {{ $activity->action }}
                        </span>
                    </div>
                @empty
                    <div class="py-6 text-center text-slate-400 text-xs">
                        Belum ada catatan aktivitas sistem.
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
