<!-- DASHBOARD DONATUR PUBLIK -->
@php
    $don = $roleData['donatur'] ?? [];
@endphp

<div class="space-y-6">
    <!-- 1. Header Banner Konteks Donatur -->
    <div class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-slate-900 via-brand-950 to-slate-900 p-6 text-white shadow-md border border-slate-800">
        <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <div class="inline-flex items-center space-x-2 px-2.5 py-1 rounded-lg bg-brand-500/20 text-brand-300 text-xs font-semibold mb-2 border border-brand-500/30">
                    <x-icon name="heart" class="w-3.5 h-3.5" />
                    <span>Sahabat Dermawan</span>
                    <span>&bull;</span>
                    <span>Donatur SocialCare</span>
                </div>
                <h2 class="text-xl sm:text-2xl font-bold tracking-tight">Kebaikan Anda Menghidupkan Harapan</h2>
                <p class="text-slate-300 text-xs sm:text-sm mt-1 max-w-2xl">
                    Pantau riwayat kontribusi donasi Anda, unduh kuitansi donasi resmi, dan jelajahi program sosial yang sedang membutuhkan dukungan.
                </p>
            </div>
            <div class="flex items-center space-x-2.5 shrink-0">
                <a href="/programs" class="inline-flex items-center space-x-1.5 px-3.5 py-2 rounded-xl text-xs font-semibold bg-brand-600 hover:bg-brand-500 text-white transition-colors shadow-sm">
                    <x-icon name="compass" class="w-4 h-4" />
                    <span>Donasi Sekarang</span>
                </a>
                <a href="/donor/donations" class="inline-flex items-center space-x-1.5 px-3.5 py-2 rounded-xl text-xs font-semibold bg-white/10 hover:bg-white/20 text-white transition-colors border border-white/10">
                    <x-icon name="history" class="w-4 h-4" />
                    <span>Riwayat Lengkap</span>
                </a>
            </div>
        </div>
    </div>

    <!-- 2. Grid 4 Kartu Metrik Donatur -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <x-stat-card title="Total Donasi Anda"
                     :value="'Rp ' . number_format($don['total_donated'] ?? 0, 0, ',', '.')"
                     subtext="Tersalurkan Nyata"
                     color="brand"
                     icon="heart" />

        <x-stat-card title="Total Transaksi"
                     :value="$don['total_transactions'] ?? 0"
                     subtext="Riwayat Kebaikan"
                     color="blue"
                     icon="credit-card"
                     href="/donor/donations" />

        <x-stat-card title="Donasi Terverifikasi"
                     :value="$don['verified_donations_count'] ?? 0"
                     subtext="Kuitansi Diterbitkan"
                     color="emerald"
                     icon="check-circle" />

        <x-stat-card title="Menunggu Pembayaran"
                     :value="$don['pending_donations_count'] ?? 0"
                     subtext="Selesaikan Pembayaran"
                     color="amber"
                     icon="clock"
                     href="/donor/donations?status=pending" />
    </div>

    <!-- 3. Riwayat Donasi Terbaru Saya -->
    <div class="bg-white rounded-2xl p-5 sm:p-6 border border-slate-200/80 shadow-xs">
        <div class="flex items-center justify-between pb-4 border-b border-slate-100">
            <h3 class="text-sm font-bold text-slate-900 flex items-center space-x-2">
                <x-icon name="history" class="w-4 h-4 text-brand-600" />
                <span>Transaksi Donasi Terakhir Saya</span>
            </h3>
            <a href="/donor/donations" class="text-xs font-semibold text-brand-600 hover:text-brand-700 hover:underline">
                Lihat Semua Donasi &rarr;
            </a>
        </div>

        <div class="mt-4 divide-y divide-slate-100">
            @forelse ($don['recent_donations_list'] ?? [] as $item)
                <div class="py-3.5 flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs">
                    <div class="min-w-0">
                        <div class="flex items-center space-x-2">
                            <span class="font-bold text-slate-900 text-sm truncate">{{ $item->program->title ?? 'Donasi Umum SocialCare' }}</span>
                            @if ($item->status === 'verified')
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">Berhasil</span>
                            @elseif ($item->status === 'pending')
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-amber-50 text-amber-700 border border-amber-200">Pending</span>
                            @endif
                        </div>
                        <p class="text-slate-500 mt-0.5">
                            Kode: <span class="font-mono text-slate-700">{{ $item->donation_code }}</span> &bull;
                            Waktu: {{ $item->created_at->format('d M Y H:i') }}
                        </p>
                    </div>

                    <div class="flex items-center space-x-3 shrink-0">
                        <span class="font-black text-slate-900 text-sm">
                            Rp {{ number_format($item->payment->total_amount ?? $item->payment->nominal_amount ?? 0, 0, ',', '.') }}
                        </span>

                        @if ($item->status === 'pending')
                            <a href="/donations/{{ $item->donation_code }}/pay" class="px-3 py-1.5 rounded-lg text-xs font-semibold bg-amber-500 hover:bg-amber-600 text-white transition-colors shadow-xs">
                                Bayar Sekarang
                            </a>
                        @endif
                    </div>
                </div>
            @empty
                <div class="py-8 text-center text-slate-400">
                    <x-icon name="heart" class="w-8 h-8 mx-auto text-slate-300 mb-2" />
                    <p class="text-xs font-semibold text-slate-600">Anda Belum Memiliki Riwayat Donasi</p>
                    <p class="text-[11px] text-slate-400 mt-0.5">Mulai berbagi kebaikan melalui kampanye donasi pilihan Anda.</p>
                    <a href="/programs" class="inline-flex items-center space-x-1.5 px-4 py-2 mt-4 rounded-xl text-xs font-semibold bg-brand-600 text-white hover:bg-brand-500 transition-colors">
                        <span>Jelajahi Program</span>
                    </a>
                </div>
            @endforelse
        </div>
    </div>
</div>
