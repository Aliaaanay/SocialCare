<!-- DASHBOARD ADMIN ORGANISASI (INTERNAL YAYASAN) -->
<div class="space-y-6">
    <!-- 1. Header Banner Konteks Organisasi Yayasan -->
    <div class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-slate-900 via-slate-800 to-brand-950 p-6 text-white shadow-md">
        <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <div class="inline-flex items-center space-x-2 px-2.5 py-1 rounded-lg bg-white/10 text-brand-300 text-xs font-semibold mb-2">
                    <x-icon name="shield-check" class="w-3.5 h-3.5" />
                    <span>Role: {{ $roleName }}</span>
                    <span>&bull;</span>
                    <span>{{ $user->organization->name ?? 'Organisasi Yayasan' }}</span>
                </div>
                <h2 class="text-xl sm:text-2xl font-bold tracking-tight">Sistem Operasional SocialCare</h2>
                <p class="text-slate-300 text-xs sm:text-sm mt-1 max-w-2xl">
                    Semua transaksi donasi uang, barang, verifikasi survei, dan distribusi bantuan disinkronkan langsung dengan basis data MySQL multi-tenant.
                </p>
            </div>
            <div class="flex items-center space-x-2.5 shrink-0">
                <a href="/" target="_blank" class="inline-flex items-center space-x-1.5 px-3.5 py-2 rounded-xl text-xs font-semibold bg-white/10 hover:bg-white/20 text-white transition-colors border border-white/10">
                    <x-icon name="globe" class="w-4 h-4" />
                    <span>Portal Publik</span>
                </a>
                @can('reports.view')
                    <a href="/admin/reports" class="inline-flex items-center space-x-1.5 px-3.5 py-2 rounded-xl text-xs font-semibold bg-brand-500 hover:bg-brand-400 text-white transition-colors shadow-sm">
                        <x-icon name="file-text" class="w-4 h-4" />
                        <span>Laporan Akuntabilitas</span>
                    </a>
                @endcan
            </div>
        </div>
        <div class="absolute -right-12 -bottom-12 w-48 h-48 bg-brand-500/10 rounded-full blur-2xl pointer-events-none"></div>
    </div>

    <!-- 2. Grid 6 Kartu Metrik Operasional -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-6 gap-4">
        <x-stat-card title="Donasi Terverifikasi"
                     :value="'Rp ' . number_format($metrics['total_donations_verified'] ?? 0, 0, ',', '.')"
                     subtext="Dana Masuk Sah"
                     color="emerald"
                     icon="banknote"
                     href="/admin/donations/money" />

        <x-stat-card title="Donasi Barang"
                     :value="$metrics['total_goods_verified'] ?? 0"
                     subtext="Paket Diterima"
                     color="blue"
                     icon="package"
                     href="/admin/donations/goods" />

        <x-stat-card title="Program Aktif"
                     :value="($metrics['active_programs'] ?? 0) . ' / ' . ($metrics['total_programs'] ?? 0)"
                     subtext="Kampanye Buka"
                     color="brand"
                     icon="layers"
                     href="/admin/programs" />

        <x-stat-card title="Penerima Bantuan"
                     :value="$metrics['total_beneficiaries'] ?? 0"
                     subtext="Mustahik Valid"
                     color="indigo"
                     icon="users"
                     href="/admin/beneficiaries" />

        <x-stat-card title="Verifikasi Donasi"
                     :value="$metrics['pending_verifications'] ?? 0"
                     subtext="Menunggu Review"
                     color="amber"
                     icon="clock"
                     href="/admin/donations/money" />

        <x-stat-card title="Penyaluran Selesai"
                     :value="$metrics['completed_distributions'] ?? 0"
                     subtext="Tersalurkan (BAST)"
                     color="purple"
                     icon="truck"
                     href="/admin/distributions" />
    </div>

    <!-- 3. Visualisasi Chart.js (Grafik Tren Bulanan & Sebaran Kategori) -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 bg-white rounded-2xl p-5 sm:p-6 border border-slate-200/80 shadow-xs flex flex-col justify-between"
             x-data="dashboardTrendChart()">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                <div class="flex items-center space-x-2">
                    <x-icon name="trending-up" class="w-4 h-4 text-brand-600" />
                    <h3 class="text-sm font-bold text-slate-900">Tren Pemasukan & Penyaluran (6 Bulan)</h3>
                </div>
                <span class="text-[11px] font-semibold text-slate-400">Sinkron MySQL</span>
            </div>
            <div class="mt-4 h-64 sm:h-72 w-full relative">
                <canvas x-ref="trendCanvas" class="w-full h-full"></canvas>
            </div>
        </div>

        <div class="bg-white rounded-2xl p-5 sm:p-6 border border-slate-200/80 shadow-xs flex flex-col justify-between"
             x-data="dashboardCategoryChart()">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                <div class="flex items-center space-x-2">
                    <x-icon name="pie-chart" class="w-4 h-4 text-brand-600" />
                    <h3 class="text-sm font-bold text-slate-900">Sebaran Kategori Bantuan</h3>
                </div>
            </div>

            <div class="mt-4 h-64 sm:h-72 w-full relative flex items-center justify-center">
                <canvas x-ref="categoryCanvas" class="w-full h-full {{ count($categoryDistribution['labels']) === 0 ? 'hidden' : '' }}"></canvas>

                @if (count($categoryDistribution['labels']) === 0)
                    <div class="flex flex-col items-center justify-center text-center p-4">
                        <x-icon name="folder-open" class="w-10 h-10 text-slate-300 mb-2" />
                        <p class="text-xs font-semibold text-slate-500">Belum ada sebaran kategori aktif</p>
                    </div>
                @endif
            </div>

            @if (count($categoryDistribution['labels']) > 0)
                <div class="mt-3 pt-3 border-t border-slate-100 flex flex-wrap gap-2 justify-center">
                    @foreach ($categoryDistribution['labels'] as $idx => $catLabel)
                        <span class="inline-flex items-center space-x-1.5 px-2 py-0.5 rounded-full text-[10px] font-semibold bg-slate-100 text-slate-700">
                            <span class="w-1.5 h-1.5 rounded-full" style="background-color: {{ ['#059669', '#0284c7', '#f59e0b', '#8b5cf6', '#ec4899', '#64748b'][$idx % 6] }}"></span>
                            <span>{{ $catLabel }}</span>
                            <span class="text-slate-400">({{ $categoryDistribution['counts'][$idx] ?? 0 }})</span>
                        </span>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    <!-- 4. Antrean Tugas Prioritas Operasional -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Antrean 1: Donasi Menunggu Verifikasi -->
        <div class="bg-white rounded-2xl p-5 sm:p-6 border border-slate-200/80 shadow-xs flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between pb-4 border-b border-slate-100">
                    <div class="flex items-center space-x-2.5">
                        <div class="w-8 h-8 rounded-lg bg-amber-50 text-amber-600 flex items-center justify-center">
                            <x-icon name="clock" class="w-4 h-4" />
                        </div>
                        <div>
                            <h3 class="text-sm font-bold text-slate-900">Donasi Menunggu Verifikasi</h3>
                            <p class="text-xs text-slate-400">Bukti pembayaran masuk yang perlu diaudit</p>
                        </div>
                    </div>
                    <span class="text-xs font-bold px-2 py-0.5 rounded-full bg-amber-50 text-amber-700 border border-amber-200">
                        {{ $pendingDonationsList->count() }} Antrean
                    </span>
                </div>

                <div class="mt-4 divide-y divide-slate-100">
                    @forelse ($pendingDonationsList as $pendingDonation)
                        <div class="py-3 flex items-center justify-between gap-3 text-xs">
                            <div class="min-w-0">
                                <p class="font-bold text-slate-900 truncate">{{ $pendingDonation->donor_name }}</p>
                                <p class="text-slate-500 truncate mt-0.5">
                                    {{ $pendingDonation->program->title ?? 'Donasi Umum' }} &bull;
                                    <span class="font-semibold text-slate-700">{{ $pendingDonation->donation_code }}</span>
                                </p>
                                <span class="text-[10px] text-slate-400">{{ $pendingDonation->created_at->diffForHumans() }}</span>
                            </div>
                            <div class="text-right shrink-0">
                                <div class="font-bold text-slate-900 text-sm">
                                    Rp {{ number_format($pendingDonation->payment->total_amount ?? $pendingDonation->payment->nominal_amount ?? 0, 0, ',', '.') }}
                                </div>
                                @can('donations.verify')
                                    <a href="/admin/donations/money" class="inline-flex items-center space-x-1 mt-1 text-[11px] font-semibold text-brand-600 hover:text-brand-700 hover:underline">
                                        <span>Periksa</span>
                                        <x-icon name="arrow-right" class="w-3 h-3" />
                                    </a>
                                @endcan
                            </div>
                        </div>
                    @empty
                        <div class="py-8 text-center text-slate-400">
                            <x-icon name="check-check" class="w-8 h-8 mx-auto text-emerald-400 mb-2" />
                            <p class="text-xs font-semibold text-slate-600">Semua Donasi Telah Terverifikasi</p>
                            <p class="text-[11px] text-slate-400 mt-0.5">Tidak ada antrean bukti transfer yang tertunda.</p>
                        </div>
                    @endforelse
                </div>
            </div>

            @if ($pendingDonationsList->isNotEmpty())
                <div class="pt-3 border-t border-slate-100 text-center">
                    <a href="/admin/donations/money" class="text-xs font-semibold text-brand-600 hover:text-brand-700 hover:underline">
                        Lihat Seluruh Donasi Masuk &rarr;
                    </a>
                </div>
            @endif
        </div>

        <!-- Antrean 2: Pengajuan Bantuan Masuk -->
        <div class="bg-white rounded-2xl p-5 sm:p-6 border border-slate-200/80 shadow-xs flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between pb-4 border-b border-slate-100">
                    <div class="flex items-center space-x-2.5">
                        <div class="w-8 h-8 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center">
                            <x-icon name="clipboard-check" class="w-4 h-4" />
                        </div>
                        <div>
                            <h3 class="text-sm font-bold text-slate-900">Pengajuan Bantuan Masuk</h3>
                            <p class="text-xs text-slate-400">Permohonan mustahik menunggu survei / tinjauan</p>
                        </div>
                    </div>
                    <span class="text-xs font-bold px-2 py-0.5 rounded-full bg-blue-50 text-blue-700 border border-blue-200">
                        {{ $pendingApplicationsList->count() }} Permohonan
                    </span>
                </div>

                <div class="mt-4 divide-y divide-slate-100">
                    @forelse ($pendingApplicationsList as $pendingApp)
                        <div class="py-3 flex items-center justify-between gap-3 text-xs">
                            <div class="min-w-0">
                                <div class="flex items-center space-x-2">
                                    <p class="font-bold text-slate-900 truncate">{{ $pendingApp->beneficiary->full_name ?? 'Mustahik' }}</p>
                                    @if ($pendingApp->urgency_level === 'emergency')
                                        <span class="px-1.5 py-0.2 rounded text-[9px] font-bold bg-rose-100 text-rose-700">Darurat</span>
                                    @endif
                                </div>
                                <p class="text-slate-500 truncate mt-0.5">
                                    {{ $pendingApp->assistanceType->name ?? 'Bantuan Sosial' }} &bull;
                                    <span class="text-slate-600">{{ $pendingApp->beneficiary->city ?? '-' }}</span>
                                </p>
                                <span class="text-[10px] text-slate-400">Diajukan: {{ $pendingApp->submission_date ? \Carbon\Carbon::parse($pendingApp->submission_date)->diffForHumans() : '-' }}</span>
                            </div>
                            <div class="text-right shrink-0">
                                <span class="inline-block px-2 py-0.5 rounded text-[10px] font-semibold bg-slate-100 text-slate-700 capitalize">
                                    {{ $pendingApp->status }}
                                </span>
                                @can('applications.review')
                                    <div class="mt-1">
                                        <a href="/admin/applications" class="inline-flex items-center space-x-1 text-[11px] font-semibold text-brand-600 hover:text-brand-700 hover:underline">
                                            <span>Tinjau</span>
                                            <x-icon name="arrow-right" class="w-3 h-3" />
                                        </a>
                                    </div>
                                @endcan
                            </div>
                        </div>
                    @empty
                        <div class="py-8 text-center text-slate-400">
                            <x-icon name="inbox" class="w-8 h-8 mx-auto text-slate-300 mb-2" />
                            <p class="text-xs font-semibold text-slate-600">Tidak Ada Pengajuan Tertunda</p>
                            <p class="text-[11px] text-slate-400 mt-0.5">Semua permohonan telah ditindaklanjuti atau disurvei.</p>
                        </div>
                    @endforelse
                </div>
            </div>

            @if ($pendingApplicationsList->isNotEmpty())
                <div class="pt-3 border-t border-slate-100 text-center">
                    <a href="/admin/applications" class="text-xs font-semibold text-brand-600 hover:text-brand-700 hover:underline">
                        Buka Manajemen Pengajuan &rarr;
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>
