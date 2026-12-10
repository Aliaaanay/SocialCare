<!-- DASHBOARD MANAJER PROGRAM -->
@php
    $mp = $roleData['manajer_program'] ?? [];
@endphp

<div class="space-y-6">
    <!-- 1. Header Banner Konteks Program Sosial -->
    <div class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-slate-900 via-indigo-950 to-slate-900 p-6 text-white shadow-md border border-slate-800">
        <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <div class="inline-flex items-center space-x-2 px-2.5 py-1 rounded-lg bg-indigo-500/20 text-indigo-300 text-xs font-semibold mb-2 border border-indigo-500/30">
                    <x-icon name="layers" class="w-3.5 h-3.5" />
                    <span>Manajer Program Sosial</span>
                    <span>&bull;</span>
                    <span>Kampanye & Alokasi Bantuan</span>
                </div>
                <h2 class="text-xl sm:text-2xl font-bold tracking-tight">Monitoring Dampak & Kampanye Sosial</h2>
                <p class="text-slate-300 text-xs sm:text-sm mt-1 max-w-2xl">
                    Perencanaan program donasi, penggalangan dana terarah, dan pemantauan capaian target penerima manfaat.
                </p>
            </div>
            <div class="flex items-center space-x-2.5 shrink-0">
                <a href="/admin/programs/create" class="inline-flex items-center space-x-1.5 px-3.5 py-2 rounded-xl text-xs font-semibold bg-brand-600 hover:bg-brand-500 text-white transition-colors shadow-sm">
                    <x-icon name="plus" class="w-4 h-4" />
                    <span>Buat Kampanye Baru</span>
                </a>
            </div>
        </div>
    </div>

    <!-- 2. Grid 4 Kartu Metrik Program -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <x-stat-card title="Program Aktif"
                     :value="$mp['active_programs_count'] ?? 0"
                     subtext="Kampanye Terbuka"
                     color="brand"
                     icon="layers"
                     href="/admin/programs?status=active" />

        <x-stat-card title="Total Target Donasi"
                     :value="'Rp ' . number_format($mp['total_target'] ?? 0, 0, ',', '.')"
                     subtext="Target Seluruh Program"
                     color="blue"
                     icon="target" />

        <x-stat-card title="Total Terkumpul"
                     :value="'Rp ' . number_format($mp['total_collected'] ?? 0, 0, ',', '.')"
                     subtext="Donasi Terverifikasi"
                     color="emerald"
                     icon="banknote" />

        <x-stat-card title="Capaian Rata-Rata"
                     :value="($mp['overall_percentage'] ?? 0) . '%'"
                     subtext="Persentase Target"
                     color="indigo"
                     icon="pie-chart" />
    </div>

    <!-- 3. Daftar Program Sosial Aktif dengan Progress Bar -->
    <div class="bg-white rounded-2xl p-5 sm:p-6 border border-slate-200/80 shadow-xs">
        <div class="flex items-center justify-between pb-4 border-b border-slate-100">
            <h3 class="text-sm font-bold text-slate-900 flex items-center space-x-2">
                <x-icon name="activity" class="w-4 h-4 text-brand-600" />
                <span>Perkembangan Kampanye Sosial Aktif</span>
            </h3>
            <a href="/admin/programs" class="text-xs font-semibold text-brand-600 hover:text-brand-700 hover:underline">
                Kelola Semua Program &rarr;
            </a>
        </div>

        <div class="mt-4 divide-y divide-slate-100">
            @forelse ($mp['programs_list'] ?? [] as $prog)
                @php
                    $target = (float) $prog->target_amount;
                    $collected = (float) $prog->collected_amount;
                    $percent = $target > 0 ? min(100, round(($collected / $target) * 100)) : 0;
                @endphp
                <div class="py-4 space-y-2 text-xs">
                    <div class="flex items-center justify-between gap-3">
                        <div class="min-w-0">
                            <h4 class="font-bold text-slate-900 text-sm truncate">{{ $prog->title }}</h4>
                            <p class="text-slate-500 mt-0.5">
                                Kategori: <span class="font-semibold text-slate-700">{{ $prog->category->name ?? 'Sosial' }}</span> &bull;
                                Target: Rp {{ number_format($target, 0, ',', '.') }}
                            </p>
                        </div>
                        <div class="text-right shrink-0">
                            <span class="font-black text-slate-900 text-sm">Rp {{ number_format($collected, 0, ',', '.') }}</span>
                            <span class="text-[11px] font-bold text-brand-600 block">({{ $percent }}%)</span>
                        </div>
                    </div>

                    <!-- Progress Bar -->
                    <div class="w-full h-2 bg-slate-100 rounded-full overflow-hidden">
                        <div class="h-full bg-brand-500 rounded-full transition-all duration-500" style="width: {{ $percent }}%"></div>
                    </div>

                    <div class="flex items-center justify-between text-[11px] text-slate-400 pt-1">
                        <span>Batas Waktu: {{ $prog->end_date ? \Carbon\Carbon::parse($prog->end_date)->format('d M Y') : 'Tanpa batas' }}</span>
                        <a href="/admin/programs/{{ $prog->id }}" class="font-semibold text-brand-600 hover:underline">
                            Detail Program &rarr;
                        </a>
                    </div>
                </div>
            @empty
                <div class="py-8 text-center text-slate-400">
                    <x-icon name="layers" class="w-8 h-8 mx-auto text-slate-300 mb-2" />
                    <p class="text-xs font-semibold text-slate-600">Belum Ada Program Sosial Aktif</p>
                    <p class="text-[11px] text-slate-400 mt-0.5">Mulai dengan membuat kampanye penggalangan dana baru.</p>
                </div>
            @endforelse
        </div>
    </div>
</div>
