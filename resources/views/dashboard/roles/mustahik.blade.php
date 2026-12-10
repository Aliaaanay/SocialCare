<!-- DASHBOARD PENERIMA BANTUAN (MUSTAHIK) -->
@php
    $mus = $roleData['mustahik'] ?? [];
    $latestApp = $mus['latest_application'] ?? null;
@endphp

<div class="space-y-6">
    <!-- 1. Header Banner Konteks Penerima Bantuan -->
    <div class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-slate-900 via-emerald-950 to-slate-900 p-6 text-white shadow-md border border-slate-800">
        <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <div class="inline-flex items-center space-x-2 px-2.5 py-1 rounded-lg bg-emerald-500/20 text-emerald-300 text-xs font-semibold mb-2 border border-emerald-500/30">
                    <x-icon name="user" class="w-3.5 h-3.5" />
                    <span>Portal Penerima Bantuan</span>
                    <span>&bull;</span>
                    <span>Layanan Mustahik</span>
                </div>
                <h2 class="text-xl sm:text-2xl font-bold tracking-tight">Selamat Datang di Portal Penerima Bantuan</h2>
                <p class="text-slate-300 text-xs sm:text-sm mt-1 max-w-2xl">
                    Pantau tahapan verifikasi berkas permohonan, jadwal survei petugas sosial, dan konfirmasi penerimaan bantuan sosial Anda.
                </p>
            </div>
            <div class="flex items-center space-x-2.5 shrink-0">
                <a href="/beneficiary/apply" class="inline-flex items-center space-x-1.5 px-3.5 py-2 rounded-xl text-xs font-semibold bg-emerald-600 hover:bg-emerald-500 text-white transition-colors shadow-sm">
                    <x-icon name="plus-circle" class="w-4 h-4" />
                    <span>Ajukan Bantuan Baru</span>
                </a>
                <a href="/profile" class="inline-flex items-center space-x-1.5 px-3.5 py-2 rounded-xl text-xs font-semibold bg-white/10 hover:bg-white/20 text-white transition-colors border border-white/10">
                    <x-icon name="file-text" class="w-4 h-4" />
                    <span>Dokumen Persyaratan</span>
                </a>
            </div>
        </div>
    </div>

    <!-- 2. Grid 3 Kartu Metrik Mustahik -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <x-stat-card title="Pengajuan Aktif"
                     :value="$mus['active_applications_count'] ?? 0"
                     subtext="Dalam Proses Verifikasi"
                     color="amber"
                     icon="clock"
                     href="/beneficiary/applications" />

        <x-stat-card title="Bantuan Diterima"
                     :value="$mus['completed_applications_count'] ?? 0"
                     subtext="Tersalurkan Selesai"
                     color="emerald"
                     icon="check-circle" />

        <x-stat-card title="Total Pengajuan"
                     :value="$mus['total_applications'] ?? 0"
                     subtext="Riwayat Permohonan"
                     color="blue"
                     icon="layers"
                     href="/beneficiary/applications" />
    </div>

    <!-- 3. Pelacakan Status Pengajuan Terakhir (Live Tracking Stepper) -->
    @if ($latestApp)
        <div class="bg-white rounded-2xl p-5 sm:p-6 border border-slate-200/80 shadow-xs">
            <div class="flex items-center justify-between pb-4 border-b border-slate-100">
                <div>
                    <h3 class="text-sm font-bold text-slate-900">Pelacakan Status Pengajuan Terbaru</h3>
                    <p class="text-xs text-slate-500 mt-0.5">
                        {{ $latestApp->assistanceType->name ?? 'Permohonan Bantuan Sosial' }} &bull;
                        <span class="font-mono font-bold text-slate-700">{{ $latestApp->application_code }}</span>
                    </p>
                </div>
                <span class="px-3 py-1 rounded-full text-xs font-bold capitalize
                    {{ in_array($latestApp->status, ['approved', 'completed'], true) ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : (in_array($latestApp->status, ['rejected', 'cancelled'], true) ? 'bg-rose-50 text-rose-700 border border-rose-200' : 'bg-amber-50 text-amber-700 border border-amber-200') }}">
                    Status: {{ ucfirst(str_replace('_', ' ', $latestApp->status)) }}
                </span>
            </div>

            <!-- Stepper Visualisasi Sederhana -->
            <div class="mt-6 grid grid-cols-2 sm:grid-cols-4 gap-4">
                <div class="p-3 rounded-xl bg-slate-50 border border-slate-100 text-center">
                    <div class="w-8 h-8 mx-auto rounded-full bg-emerald-100 text-emerald-700 flex items-center justify-center text-xs font-bold mb-1.5">✓</div>
                    <p class="text-xs font-bold text-slate-900">1. Pengajuan</p>
                    <p class="text-[10px] text-slate-400 mt-0.5">Berkas Diterima</p>
                </div>

                <div class="p-3 rounded-xl {{ in_array($latestApp->status, ['submitted'], true) ? 'bg-amber-50/60 border-amber-200' : 'bg-slate-50 border-slate-100' }} border text-center">
                    <div class="w-8 h-8 mx-auto rounded-full {{ !in_array($latestApp->status, ['submitted'], true) ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700' }} flex items-center justify-center text-xs font-bold mb-1.5">
                        {{ !in_array($latestApp->status, ['submitted'], true) ? '✓' : '2' }}
                    </div>
                    <p class="text-xs font-bold text-slate-900">2. Verifikasi & Survei</p>
                    <p class="text-[10px] text-slate-400 mt-0.5">Asesmen Kelayakan</p>
                </div>

                <div class="p-3 rounded-xl {{ in_array($latestApp->status, ['approved', 'allocation_scheduled', 'in_distribution', 'distributed', 'completed'], true) ? 'bg-emerald-50/60 border-emerald-200' : 'bg-slate-50 border-slate-100' }} border text-center">
                    <div class="w-8 h-8 mx-auto rounded-full {{ in_array($latestApp->status, ['approved', 'allocation_scheduled', 'in_distribution', 'distributed', 'completed'], true) ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-200 text-slate-600' }} flex items-center justify-center text-xs font-bold mb-1.5">
                        {{ in_array($latestApp->status, ['approved', 'allocation_scheduled', 'in_distribution', 'distributed', 'completed'], true) ? '✓' : '3' }}
                    </div>
                    <p class="text-xs font-bold text-slate-900">3. Persetujuan</p>
                    <p class="text-[10px] text-slate-400 mt-0.5">Keputusan Komite</p>
                </div>

                <div class="p-3 rounded-xl {{ $latestApp->status === 'completed' ? 'bg-emerald-50/60 border-emerald-200' : 'bg-slate-50 border-slate-100' }} border text-center">
                    <div class="w-8 h-8 mx-auto rounded-full {{ $latestApp->status === 'completed' ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-200 text-slate-600' }} flex items-center justify-center text-xs font-bold mb-1.5">
                        {{ $latestApp->status === 'completed' ? '✓' : '4' }}
                    </div>
                    <p class="text-xs font-bold text-slate-900">4. Penyaluran (BAST)</p>
                    <p class="text-[10px] text-slate-400 mt-0.5">Bantuan Diterima</p>
                </div>
            </div>

            @if ($latestApp->officer_notes)
                <div class="mt-4 p-3.5 rounded-xl bg-slate-50 border border-slate-200/80 text-xs text-slate-700">
                    <span class="font-bold text-slate-900">Catatan Petugas:</span> {{ $latestApp->officer_notes }}
                </div>
            @endif
        </div>
    @endif

    <!-- 4. Riwayat Permohonan Bantuan Saya -->
    <div class="bg-white rounded-2xl p-5 sm:p-6 border border-slate-200/80 shadow-xs">
        <div class="flex items-center justify-between pb-4 border-b border-slate-100">
            <h3 class="text-sm font-bold text-slate-900 flex items-center space-x-2">
                <x-icon name="list" class="w-4 h-4 text-emerald-600" />
                <span>Riwayat Seluruh Permohonan Bantuan Saya</span>
            </h3>
            <a href="/beneficiary/applications" class="text-xs font-semibold text-brand-600 hover:text-brand-700 hover:underline">
                Buka Pelacakan &rarr;
            </a>
        </div>

        <div class="mt-4 divide-y divide-slate-100">
            @forelse ($mus['applications_list'] ?? [] as $app)
                <div class="py-3.5 flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs">
                    <div class="min-w-0">
                        <div class="flex items-center space-x-2">
                            <span class="font-bold text-slate-900 text-sm">{{ $app->assistanceType->name ?? 'Bantuan Sosial' }}</span>
                            <span class="px-2 py-0.5 rounded text-[10px] font-semibold bg-slate-100 text-slate-700 capitalize">
                                {{ str_replace('_', ' ', $app->status) }}
                            </span>
                        </div>
                        <p class="text-slate-500 mt-0.5">
                            Kode: <span class="font-mono text-slate-700">{{ $app->application_code }}</span> &bull;
                            Diajukan: {{ $app->created_at->format('d M Y') }}
                        </p>
                    </div>

                    <div class="flex items-center space-x-2 shrink-0">
                        @if ($app->approved_amount)
                            <span class="font-bold text-emerald-600 text-xs">
                                Disetujui: Rp {{ number_format($app->approved_amount, 0, ',', '.') }}
                            </span>
                        @endif
                    </div>
                </div>
            @empty
                <div class="py-8 text-center text-slate-400">
                    <x-icon name="clipboard" class="w-8 h-8 mx-auto text-slate-300 mb-2" />
                    <p class="text-xs font-semibold text-slate-600">Anda Belum Mengajukan Permohonan Bantuan</p>
                    <p class="text-[11px] text-slate-400 mt-0.5">Silakan pilih jenis bantuan sosial yang Anda butuhkan dan lengkapi berkas persyaratan.</p>
                    <a href="/beneficiary/apply" class="inline-flex items-center space-x-1.5 px-4 py-2 mt-4 rounded-xl text-xs font-semibold bg-brand-600 text-white hover:bg-brand-500 transition-colors">
                        <x-icon name="plus" class="w-3.5 h-3.5" />
                        <span>Ajukan Bantuan Sekarang</span>
                    </a>
                </div>
            @endforelse
        </div>
    </div>
</div>
