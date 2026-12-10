<!-- DASHBOARD PETUGAS SOSIAL -->
@php
    $ps = $roleData['petugas_sosial'] ?? [];
@endphp

<div class="space-y-6">
    <!-- 1. Header Banner Konteks Lapangan & Asesmen -->
    <div class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-slate-900 via-teal-950 to-slate-900 p-6 text-white shadow-md border border-slate-800">
        <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <div class="inline-flex items-center space-x-2 px-2.5 py-1 rounded-lg bg-teal-500/20 text-teal-300 text-xs font-semibold mb-2 border border-teal-500/30">
                    <x-icon name="user-check" class="w-3.5 h-3.5" />
                    <span>Petugas Sosial Lapangan</span>
                    <span>&bull;</span>
                    <span>Verifikasi & Asesmen Kelayakan</span>
                </div>
                <h2 class="text-xl sm:text-2xl font-bold tracking-tight">Jadwal Survei & Penilaian Mustahik</h2>
                <p class="text-slate-300 text-xs sm:text-sm mt-1 max-w-2xl">
                    Verifikasi berkas persyaratan, penilaian kondisi ekonomi rumah tangga (SKTM/PMT), dan rekomendasi bantuan sosial tepat sasaran.
                </p>
            </div>
            <div class="flex items-center space-x-2.5 shrink-0">
                <a href="/admin/surveys" class="inline-flex items-center space-x-1.5 px-3.5 py-2 rounded-xl text-xs font-semibold bg-teal-600 hover:bg-teal-500 text-white transition-colors shadow-sm">
                    <x-icon name="clipboard-check" class="w-4 h-4" />
                    <span>Formulir Asesmen</span>
                </a>
            </div>
        </div>
    </div>

    <!-- 2. Grid 2 Kartu Metrik Survei Lapangan -->
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <x-stat-card title="Survei Menunggu Kunjungan"
                     :value="$ps['my_surveys_pending_count'] ?? 0"
                     subtext="Tugas Lapangan Aktif"
                     color="amber"
                     icon="map-pin"
                     href="/admin/surveys" />

        <x-stat-card title="Survei Selesai Diverifikasi"
                     :value="$ps['my_surveys_completed_count'] ?? 0"
                     subtext="Mustahik Tervalidasi"
                     color="emerald"
                     icon="check-circle"
                     href="/admin/beneficiaries" />
    </div>

    <!-- 3. Daftar Penugasan Lapangan Aktif (Mobile-Friendly Card List) -->
    <div class="bg-white rounded-2xl p-5 sm:p-6 border border-slate-200/80 shadow-xs">
        <div class="flex items-center justify-between pb-4 border-b border-slate-100">
            <h3 class="text-sm font-bold text-slate-900 flex items-center space-x-2">
                <x-icon name="calendar-clock" class="w-4 h-4 text-teal-600" />
                <span>Antrean Asesmen Permohonan Bansos</span>
            </h3>
            <a href="/admin/applications" class="text-xs font-semibold text-brand-600 hover:text-brand-700 hover:underline">
                Buka Semua Pengajuan &rarr;
            </a>
        </div>

        <div class="mt-4 divide-y divide-slate-100">
            @forelse ($ps['assigned_tasks_list'] ?? [] as $app)
                <div class="py-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs">
                    <div class="min-w-0">
                        <div class="flex items-center space-x-2">
                            <span class="font-bold text-slate-900 text-sm">{{ $app->beneficiary->full_name ?? 'Mustahik' }}</span>
                            @if ($app->urgency_level === 'emergency')
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-rose-50 text-rose-700 border border-rose-200">Darurat</span>
                            @endif
                        </div>
                        <p class="text-slate-600 mt-1">
                            {{ $app->assistanceType->name ?? 'Bantuan' }} &bull;
                            <span class="text-slate-500">Alamat: {{ $app->beneficiary->address ?? '-' }}, {{ $app->beneficiary->city ?? '' }}</span>
                        </p>
                        <span class="text-[10px] text-slate-400 mt-0.5 block">Kode: {{ $app->application_code }} &bull; Diajukan: {{ $app->created_at->diffForHumans() }}</span>
                    </div>

                    <div class="flex items-center space-x-2 shrink-0">
                        <a href="/admin/surveys?application_id={{ $app->id }}" class="px-3.5 py-2 rounded-xl text-xs font-semibold bg-teal-600 hover:bg-teal-500 text-white transition-colors shadow-xs flex items-center space-x-1.5">
                            <x-icon name="clipboard-pen" class="w-4 h-4" />
                            <span>Input Hasil Asesmen</span>
                        </a>
                    </div>
                </div>
            @empty
                <div class="py-8 text-center text-slate-400">
                    <x-icon name="check-circle" class="w-8 h-8 mx-auto text-emerald-400 mb-2" />
                    <p class="text-xs font-semibold text-slate-600">Tidak Ada Antrean Asesmen</p>
                    <p class="text-[11px] text-slate-400 mt-0.5">Semua permohonan yang ditugaskan telah disurvei.</p>
                </div>
            @endforelse
        </div>
    </div>
</div>
