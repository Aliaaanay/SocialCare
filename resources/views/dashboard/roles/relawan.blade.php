<!-- DASHBOARD RELAWAN LAPANGAN -->
@php
    $rel = $roleData['relawan'] ?? [];
@endphp

<div class="space-y-6">
    <!-- 1. Header Banner Konteks Distribusi Lapangan -->
    <div class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-slate-900 via-orange-950 to-slate-900 p-6 text-white shadow-md border border-slate-800">
        <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <div class="inline-flex items-center space-x-2 px-2.5 py-1 rounded-lg bg-orange-500/20 text-orange-300 text-xs font-semibold mb-2 border border-orange-500/30">
                    <x-icon name="truck" class="w-3.5 h-3.5" />
                    <span>Relawan Lapangan</span>
                    <span>&bull;</span>
                    <span>Distribusi & BAST Digital</span>
                </div>
                <h2 class="text-xl sm:text-2xl font-bold tracking-tight">Tugas Penyaluran Bantuan Hari Ini</h2>
                <p class="text-slate-300 text-xs sm:text-sm mt-1 max-w-2xl">
                    Penyaluran langsung paket sembako, dana tunai, atau logistik kepada mustahik terdaftar beserta dokumentasi serah terima (BAST).
                </p>
            </div>
            <div class="flex items-center space-x-2.5 shrink-0">
                <a href="/admin/distributions" class="inline-flex items-center space-x-1.5 px-3.5 py-2 rounded-xl text-xs font-semibold bg-orange-600 hover:bg-orange-500 text-white transition-colors shadow-sm">
                    <x-icon name="clipboard-check" class="w-4 h-4" />
                    <span>Daftar Seluruh Penyaluran</span>
                </a>
            </div>
        </div>
    </div>

    <!-- 2. Grid 2 Kartu Metrik Relawan -->
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <x-stat-card title="Tugas Penyaluran Aktif"
                     :value="$rel['my_active_tasks_count'] ?? 0"
                     subtext="Perlu Didistribusikan"
                     color="amber"
                     icon="clock"
                     href="/admin/distributions" />

        <x-stat-card title="Penyaluran Selesai (BAST)"
                     :value="$rel['my_completed_tasks_count'] ?? 0"
                     subtext="Terserahterimakan Sah"
                     color="emerald"
                     icon="check-circle" />
    </div>

    <!-- 3. Daftar Tugas Penyaluran Pribadi (Hanya Tugas Milik Relawan) -->
    <div class="bg-white rounded-2xl p-5 sm:p-6 border border-slate-200/80 shadow-xs">
        <div class="flex items-center justify-between pb-4 border-b border-slate-100">
            <h3 class="text-sm font-bold text-slate-900 flex items-center space-x-2">
                <x-icon name="package" class="w-4 h-4 text-orange-600" />
                <span>Antrean Penyaluran yang Ditugaskan kepada Anda</span>
            </h3>
            <span class="text-[11px] font-semibold text-slate-400">Tugas Personal</span>
        </div>

        <div class="mt-4 divide-y divide-slate-100">
            @forelse ($rel['tasks_list'] ?? [] as $task)
                <div class="py-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs">
                    <div class="min-w-0">
                        <div class="flex items-center space-x-2">
                            <span class="font-bold text-slate-900 text-sm">{{ $task->application->beneficiary->full_name ?? 'Penerima Bantuan' }}</span>
                            <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-amber-50 text-amber-700 capitalize">{{ $task->status }}</span>
                        </div>
                        <p class="text-slate-600 mt-1">
                            Alamat: {{ $task->application->beneficiary->address ?? '-' }}, {{ $task->application->beneficiary->city ?? '' }}
                        </p>
                        <p class="text-[11px] text-slate-400 mt-0.5">
                            Kode Distribusi: <span class="font-semibold text-slate-700">{{ $task->distribution_code }}</span> &bull;
                            Metode: {{ ucfirst(str_replace('_', ' ', $task->channel)) }}
                        </p>
                    </div>

                    <div class="flex items-center space-x-2 shrink-0">
                        <a href="/admin/distributions/{{ $task->id }}/bast" class="px-3.5 py-2 rounded-xl text-xs font-semibold bg-orange-600 hover:bg-orange-500 text-white transition-colors shadow-xs flex items-center space-x-1.5">
                            <x-icon name="signature" class="w-4 h-4" />
                            <span>Unggah BAST Digital</span>
                        </a>
                    </div>
                </div>
            @empty
                <div class="py-8 text-center text-slate-400">
                    <x-icon name="check-check" class="w-8 h-8 mx-auto text-emerald-400 mb-2" />
                    <p class="text-xs font-semibold text-slate-600">Semua Tugas Penyaluran Telah Selesai</p>
                    <p class="text-[11px] text-slate-400 mt-0.5">Tidak ada antrean distribusi yang menunggu penyerahan.</p>
                </div>
            @endforelse
        </div>
    </div>
</div>
