@extends('layouts.public', ['title' => 'Platform Manajemen Donasi & Bantuan Sosial Akuntabel'])

@section('public-content')
<!-- 1. HERO SECTION -->
<section class="relative overflow-hidden bg-gradient-to-b from-brand-50/70 via-slate-50 to-white pt-12 pb-20 lg:pt-20 lg:pb-28">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
            <!-- Left Headline & CTA -->
            <div class="lg:col-span-7 space-y-6 text-center lg:text-left">
                <div class="inline-flex items-center space-x-2 px-3.5 py-1.5 rounded-full text-xs font-semibold bg-brand-100/80 text-brand-800 border border-brand-200 shadow-2xs">
                    <x-icon name="shield-check" class="w-4 h-4 text-brand-600" />
                    <span>Terverifikasi & Akuntabel Berbasis Database MySQL</span>
                </div>

                <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold text-slate-900 tracking-tight leading-[1.15]">
                    Salurkan Kepedulian, Pastikan Bantuan Sampai ke yang <span class="text-brand-600">Berhak</span>.
                </h1>

                <p class="text-base sm:text-lg text-slate-600 max-w-2xl mx-auto lg:mx-0 leading-relaxed">
                    SocialCare menghubungkan donatur dermawan dengan lembaga sosial terpercaya. Setiap rupiah dan barang donasi tercatat transparan, terverifikasi oleh bendahara, dan disalurkan langsung kepada penerima manfaat.
                </p>

                <div class="pt-2 flex flex-col sm:flex-row items-center justify-center lg:justify-start gap-4">
                    <x-button href="#programs" size="lg" icon="heart" class="w-full sm:w-auto shadow-lg shadow-brand-600/25">
                        Mulai Donasi Sekarang
                    </x-button>
                    <x-button href="/transparency" variant="outline" size="lg" icon="bar-chart-3" class="w-full sm:w-auto">
                        Laporan Transparansi
                    </x-button>
                </div>

                <!-- Trust indicators -->
                <div class="pt-6 border-t border-slate-200/60 flex flex-wrap items-center justify-center lg:justify-start gap-6 text-xs text-slate-500 font-medium">
                    <div class="flex items-center space-x-2">
                        <x-icon name="check-circle" class="w-4 h-4 text-emerald-500" />
                        <span>Separation of Duties (SoD)</span>
                    </div>
                    <div class="flex items-center space-x-2">
                        <x-icon name="lock" class="w-4 h-4 text-emerald-500" />
                        <span>Proteksi NIK Penerima</span>
                    </div>
                    <div class="flex items-center space-x-2">
                        <x-icon name="smartphone" class="w-4 h-4 text-emerald-500" />
                        <span>PWA Smartphone Ready</span>
                    </div>
                </div>
            </div>

            <!-- Right Hero Card / Visual Showcase -->
            <div class="lg:col-span-5">
                <div class="relative mx-auto max-w-md lg:max-w-none">
                    <div class="absolute -inset-1 rounded-3xl bg-gradient-to-r from-brand-500 to-teal-400 opacity-20 blur-xl"></div>
                    <div class="relative bg-white rounded-3xl p-6 sm:p-8 shadow-xl border border-slate-100 space-y-6">
                        <div class="flex items-center justify-between pb-4 border-b border-slate-100">
                            <div class="flex items-center space-x-3">
                                <div class="w-10 h-10 rounded-2xl bg-brand-50 text-brand-600 flex items-center justify-center shadow-xs">
                                    <x-icon name="activity" class="w-5 h-5 text-brand-600" />
                                </div>
                                <div>
                                    <h3 class="text-sm font-bold text-slate-900">Transparansi Operasional</h3>
                                    <p class="text-xs text-slate-500">Kinerja Kolektif Platform</p>
                                </div>
                            </div>
                            <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                Real-Time
                            </span>
                        </div>

                        <!-- Stat 1: Total Donasi -->
                        <div class="p-4 rounded-2xl bg-brand-50/60 border border-brand-100 space-y-1">
                            <span class="text-xs font-semibold text-brand-800 uppercase tracking-wider">Total Donasi Terverifikasi</span>
                            <div class="text-2xl sm:text-3xl font-extrabold text-brand-700 tracking-tight">
                                Rp {{ number_format($stats['total_donations_amount'], 0, ',', '.') }}
                            </div>
                            <p class="text-[11px] text-brand-600/80">Tersimpan dalam buku kas yayasan terakreditasi</p>
                        </div>

                        <!-- Stat Grid Mini: Program & Penyaluran -->
                        <div class="grid grid-cols-2 gap-3">
                            <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-100">
                                <span class="text-[11px] font-medium text-slate-500">Program Aktif</span>
                                <div class="text-xl font-bold text-slate-900 mt-0.5">
                                    {{ number_format($stats['active_programs_count']) }}
                                </div>
                            </div>
                            <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-100">
                                <span class="text-[11px] font-medium text-slate-500">Penyaluran Selesai</span>
                                <div class="text-xl font-bold text-slate-900 mt-0.5">
                                    {{ number_format($stats['total_distributions_count']) }}
                                </div>
                            </div>
                        </div>

                        <div class="pt-2 text-center">
                            <a href="/transparency" class="text-xs font-semibold text-brand-600 hover:text-brand-700 inline-flex items-center space-x-1 group">
                                <span>Periksa Audit Keuangan Publik</span>
                                <x-icon name="arrow-right" class="w-3.5 h-3.5 group-hover:translate-x-1 transition-transform" />
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 2. LIVE IMPACT METRICS BAR -->
<section class="py-10 bg-slate-900 text-white relative z-10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-8 text-center divide-y lg:divide-y-0 lg:divide-x divide-slate-800">
            <div class="pt-4 lg:pt-0">
                <p class="text-3xl sm:text-4xl font-extrabold text-white tracking-tight">
                    Rp {{ number_format($stats['total_donations_amount'], 0, ',', '.') }}
                </p>
                <p class="text-xs sm:text-sm text-slate-400 mt-1 font-medium">Total Dana Sosial Masuk</p>
            </div>
            <div class="pt-4 lg:pt-0">
                <p class="text-3xl sm:text-4xl font-extrabold text-brand-400 tracking-tight">
                    {{ number_format($stats['active_programs_count']) }}
                </p>
                <p class="text-xs sm:text-sm text-slate-400 mt-1 font-medium">Program Donasi Aktif</p>
            </div>
            <div class="pt-4 lg:pt-0">
                <p class="text-3xl sm:text-4xl font-extrabold text-teal-400 tracking-tight">
                    {{ number_format($stats['total_distributions_count']) }}
                </p>
                <p class="text-xs sm:text-sm text-slate-400 mt-1 font-medium">Bantuan Terdistribusi</p>
            </div>
            <div class="pt-4 lg:pt-0">
                <p class="text-3xl sm:text-4xl font-extrabold text-white tracking-tight">
                    {{ number_format($stats['verified_organizations_count']) }}
                </p>
                <p class="text-xs sm:text-sm text-slate-400 mt-1 font-medium">Lembaga Sosial Mitra</p>
            </div>
        </div>
    </div>
</section>

<!-- 3. FEATURED DONATION PROGRAMS -->
<section id="programs" class="py-16 sm:py-24 bg-slate-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
        <!-- Section Header -->
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
            <div>
                <span class="text-xs font-bold uppercase tracking-wider text-brand-600">Pilihan Donasi</span>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight mt-1">
                    Program Bantuan Siap Salur
                </h2>
                <p class="text-sm text-slate-500 mt-1 max-w-xl">
                    Pilih program sosial yang ingin Anda dukung. Seluruh target, alokasi pengeluaran, dan bukti penyaluran dapat ditinjau langsung.
                </p>
            </div>

            <!-- Category Filter Pills -->
            @if ($categories->isNotEmpty())
                <div class="flex items-center space-x-2 overflow-x-auto pb-2 md:pb-0">
                    <a href="/"
                       class="px-3.5 py-1.5 rounded-xl text-xs font-medium shrink-0 transition-colors {{ empty($selectedCategory) ? 'bg-brand-600 text-white shadow-xs' : 'bg-white text-slate-600 hover:bg-slate-100 border border-slate-200' }}">
                        Semua Kategori
                    </a>
                    @foreach ($categories as $cat)
                        <a href="/?category={{ $cat->slug }}#programs"
                           class="px-3.5 py-1.5 rounded-xl text-xs font-medium shrink-0 transition-colors {{ $selectedCategory === $cat->slug ? 'bg-brand-600 text-white shadow-xs' : 'bg-white text-slate-600 hover:bg-slate-100 border border-slate-200' }}">
                            {{ $cat->name }} ({{ $cat->programs_count }})
                        </a>
                    @endforeach
                </div>
            @endif
        </div>

        <!-- Programs Grid -->
        @if ($featuredPrograms->isEmpty())
            <x-empty-state
                icon="layers"
                title="Belum Ada Program Donasi Aktif"
                description="Saat ini belum ada kampanye donasi aktif di kategori yang dipilih. Silakan kembali lagi nanti atau periksa kategori lainnya." />
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 sm:gap-8">
                @foreach ($featuredPrograms as $program)
                    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs hover:shadow-md transition-shadow overflow-hidden flex flex-col justify-between group">
                        <div>
                            <!-- Program Image / Placeholder Banner -->
                            <div class="relative h-48 bg-slate-100 overflow-hidden">
                                @if ($program->featured_image_url)
                                    <img src="{{ $program->featured_image_url }}" alt="{{ $program->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                                @else
                                    <div class="w-full h-full bg-gradient-to-br from-brand-600 to-teal-700 flex flex-col items-center justify-center text-white p-4 text-center">
                                        <x-icon name="heart" class="w-10 h-10 mb-2 opacity-80" />
                                        <span class="text-xs font-semibold uppercase tracking-wider opacity-90">{{ $program->category->name ?? 'Sosial' }}</span>
                                    </div>
                                @endif

                                <!-- Category & Urgent Badges -->
                                <div class="absolute top-3 left-3 flex items-center space-x-1.5">
                                    @if ($program->category)
                                        <span class="px-2.5 py-1 rounded-lg text-[10px] font-bold bg-white/95 text-slate-800 shadow-xs backdrop-blur-xs">
                                            {{ $program->category->name }}
                                        </span>
                                    @endif
                                    @if ($program->is_urgent)
                                        <span class="px-2.5 py-1 rounded-lg text-[10px] font-bold bg-rose-600 text-white shadow-xs">
                                            Mendesak
                                        </span>
                                    @endif
                                </div>
                            </div>

                            <!-- Content Details -->
                            <div class="p-6 space-y-4">
                                <!-- Organization name -->
                                <div class="flex items-center space-x-2 text-xs text-slate-500 font-medium">
                                    <x-icon name="building-2" class="w-3.5 h-3.5 text-brand-600 shrink-0" />
                                    <span class="truncate">{{ $program->organization->name ?? 'SocialCare Partner' }}</span>
                                </div>

                                <h3 class="text-lg font-bold text-slate-900 leading-snug line-clamp-2 group-hover:text-brand-600 transition-colors">
                                    {{ $program->title }}
                                </h3>

                                <p class="text-xs text-slate-500 leading-relaxed line-clamp-2">
                                    {{ $program->summary ?? strip_tags($program->description) }}
                                </p>

                                <!-- Progress Bar -->
                                <div class="space-y-2 pt-2">
                                    <div class="w-full bg-slate-100 rounded-full h-2 overflow-hidden">
                                        <div class="bg-brand-600 h-2 rounded-full transition-all duration-500" style="width: {{ min(100, $program->progress_percentage) }}%"></div>
                                    </div>
                                    <div class="flex items-center justify-between text-xs">
                                        <div>
                                            <span class="text-slate-400 block text-[10px]">Terkumpul</span>
                                            <span class="font-bold text-slate-900">Rp {{ number_format($program->collected_amount, 0, ',', '.') }}</span>
                                        </div>
                                        <div class="text-right">
                                            <span class="text-slate-400 block text-[10px]">Target</span>
                                            <span class="font-semibold text-slate-600">Rp {{ number_format($program->target_amount, 0, ',', '.') }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Card Footer Action -->
                        <div class="px-6 py-4 bg-slate-50 border-t border-slate-100 flex items-center justify-between">
                            <span class="text-xs text-slate-500">
                                @if ($program->days_remaining !== null)
                                    <strong class="text-slate-800">{{ $program->days_remaining }}</strong> hari lagi
                                @else
                                    <span class="text-brand-600 font-medium">Program Terbuka</span>
                                @endif
                            </span>

                            <x-button href="/programs/{{ $program->slug }}" size="sm" icon="heart">
                                Donasi
                            </x-button>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</section>

<!-- 4. STEP-BY-STEP WORKFLOW & INTEGRITY -->
<section class="py-16 sm:py-24 bg-white border-y border-slate-200/80">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
        <div class="text-center max-w-2xl mx-auto space-y-2">
            <span class="text-xs font-bold uppercase tracking-wider text-brand-600">Alur Akuntabilitas</span>
            <h2 class="text-3xl font-extrabold text-slate-900 tracking-tight">Bagaimana SocialCare Bekerja?</h2>
            <p class="text-sm text-slate-500 leading-relaxed">
                Kami menerapkan pemisahan tugas ketat (*Separation of Duties*) antara pencatat donasi, verifikator keuangan, petugas survei lapangan, dan auditor independen.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
            <!-- Step 1 -->
            <div class="p-6 rounded-3xl bg-slate-50 border border-slate-100 space-y-4 text-center">
                <div class="w-12 h-12 rounded-2xl bg-brand-100 text-brand-700 font-extrabold flex items-center justify-center mx-auto text-lg shadow-2xs">
                    1
                </div>
                <h4 class="text-base font-bold text-slate-900">Donasi Transparan</h4>
                <p class="text-xs text-slate-500 leading-relaxed">
                    Donatur menyalurkan dana atau barang logistik dengan upload bukti bayar/resi yang tercatat otomatis di sistem.
                </p>
            </div>

            <!-- Step 2 -->
            <div class="p-6 rounded-3xl bg-slate-50 border border-slate-100 space-y-4 text-center">
                <div class="w-12 h-12 rounded-2xl bg-teal-100 text-teal-700 font-extrabold flex items-center justify-center mx-auto text-lg shadow-2xs">
                    2
                </div>
                <h4 class="text-base font-bold text-slate-900">Verifikasi Bendahara</h4>
                <p class="text-xs text-slate-500 leading-relaxed">
                    Tim Finance memvalidasi mutasi rekening atau fisik barang gudang. Dana masuk langsung ke buku kas program.
                </p>
            </div>

            <!-- Step 3 -->
            <div class="p-6 rounded-3xl bg-slate-50 border border-slate-100 space-y-4 text-center">
                <div class="w-12 h-12 rounded-2xl bg-sky-100 text-sky-700 font-extrabold flex items-center justify-center mx-auto text-lg shadow-2xs">
                    3
                </div>
                <h4 class="text-base font-bold text-slate-900">Survei Mustahik</h4>
                <p class="text-xs text-slate-500 leading-relaxed">
                    Petugas sosial melakukan penilaian kelayakan calon penerima manfaat menggunakan instrumen scoring objektif.
                </p>
            </div>

            <!-- Step 4 -->
            <div class="p-6 rounded-3xl bg-slate-50 border border-slate-100 space-y-4 text-center">
                <div class="w-12 h-12 rounded-2xl bg-emerald-100 text-emerald-700 font-extrabold flex items-center justify-center mx-auto text-lg shadow-2xs">
                    4
                </div>
                <h4 class="text-base font-bold text-slate-900">Penyaluran & Audit</h4>
                <p class="text-xs text-slate-500 leading-relaxed">
                    Bantuan diserahterimakan dengan bukti dokumentasi digital dan langsung dipublikasikan di laporan transparansi.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- 5. RECENT VERIFIED DISTRIBUTIONS -->
<section class="py-16 sm:py-24 bg-slate-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
            <div>
                <span class="text-xs font-bold uppercase tracking-wider text-brand-600">Dampak Langsung</span>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight mt-1">
                    Penyaluran Bantuan Terkini
                </h2>
                <p class="text-sm text-slate-500 mt-1 max-w-xl">
                    Rekam jejak distribusi bantuan nyata di lapangan. Identitas penerima disamarkan demi privasi dan martabat mustahik.
                </p>
            </div>
            <a href="/transparency" class="text-xs font-semibold text-brand-600 hover:text-brand-700 inline-flex items-center space-x-1 shrink-0">
                <span>Lihat Seluruh Riwayat Penyaluran</span>
                <x-icon name="arrow-right" class="w-3.5 h-3.5" />
            </a>
        </div>

        @if ($recentDistributions->isEmpty())
            <x-empty-state
                icon="truck"
                title="Belum Ada Riwayat Penyaluran"
                description="Penyaluran bantuan yang telah diverifikasi dan diserahterimakan akan muncul secara real-time di sini." />
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach ($recentDistributions as $dist)
                    <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-xs space-y-3">
                        <div class="flex items-center justify-between text-xs">
                            <span class="text-[11px] font-semibold text-slate-400">
                                {{ $dist->distribution_date ? $dist->distribution_date->format('d M Y') : 'Baru saja' }}
                            </span>
                            <x-badge variant="success" size="sm" dot>Tersalurkan</x-badge>
                        </div>

                        <div>
                            <p class="text-xs text-slate-400">Penerima Manfaat</p>
                            <h4 class="text-sm font-bold text-slate-900">{{ $dist->masked_beneficiary_name }}</h4>
                        </div>

                        <div class="pt-2 border-t border-slate-100 flex items-center justify-between text-xs">
                            <span class="text-slate-500 truncate max-w-[150px]">
                                {{ $dist->application?->assistanceType?->name ?? 'Bantuan Sosial' }}
                            </span>
                            <span class="text-[11px] font-medium text-brand-700 bg-brand-50 px-2 py-0.5 rounded-md">
                                {{ $dist->organization->name ?? 'Mitra Yayasan' }}
                            </span>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</section>

<!-- 6. CALL TO ACTION SECTION -->
<section class="py-16 sm:py-20 bg-gradient-to-r from-brand-600 to-teal-700 text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-6">
        <h2 class="text-3xl sm:text-4xl font-extrabold tracking-tight max-w-2xl mx-auto leading-tight">
            Mulai Kebaikan Nyata Hari Ini Bersama SocialCare
        </h2>
        <p class="text-base text-brand-100 max-w-xl mx-auto leading-relaxed">
            Bergabunglah bersama ribuan donatur dan puluhan yayasan sosial yang telah mempercayakan transparansi penyaluran bantuan mereka.
        </p>
        <div class="pt-2 flex flex-col sm:flex-row items-center justify-center gap-4">
            <x-button href="#programs" size="lg" variant="secondary" icon="heart" class="w-full sm:w-auto font-bold text-brand-800">
                Pilih Program Donasi
            </x-button>
            <a href="/login" class="w-full sm:w-auto inline-flex items-center justify-center font-bold px-6 py-3 text-base rounded-2xl border-2 border-white text-white hover:bg-white hover:text-brand-800 transition-all active:scale-[0.98] shadow-sm">
                <span>Masuk / Daftarkan Yayasan</span>
            </a>
        </div>
    </div>
</section>
@endsection

