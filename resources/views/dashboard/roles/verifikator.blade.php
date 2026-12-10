<!-- DASHBOARD VERIFIKATOR DONASI -->
@php
    $ver = $roleData['verifikator'] ?? [];
@endphp

<div class="space-y-6">
    <!-- 1. Header Banner Konteks Verifikasi Donasi -->
    <div class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-slate-900 via-amber-950 to-slate-900 p-6 text-white shadow-md border border-slate-800">
        <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <div class="inline-flex items-center space-x-2 px-2.5 py-1 rounded-lg bg-amber-500/20 text-amber-300 text-xs font-semibold mb-2 border border-amber-500/30">
                    <x-icon name="check-check" class="w-3.5 h-3.5" />
                    <span>Verifikator Donasi</span>
                    <span>&bull;</span>
                    <span>Inspeksi Logistik & Mutasi Manual</span>
                </div>
                <h2 class="text-xl sm:text-2xl font-bold tracking-tight">Antrean Verifikasi Donasi Uang & Barang</h2>
                <p class="text-slate-300 text-xs sm:text-sm mt-1 max-w-2xl">
                    Pemeriksaan bukti transfer bank manual dan uji fisik penerimaan barang sumbangan. Pembayaran instan via Payment Gateway telah diverifikasi otomatis oleh webhook.
                </p>
            </div>
            <div class="flex items-center space-x-2.5 shrink-0">
                <a href="/admin/donations/money" class="inline-flex items-center space-x-1.5 px-3.5 py-2 rounded-xl text-xs font-semibold bg-amber-600 hover:bg-amber-500 text-white transition-colors shadow-sm">
                    <x-icon name="banknote" class="w-4 h-4" />
                    <span>Transfer Manual</span>
                </a>
                <a href="/admin/donations/goods" class="inline-flex items-center space-x-1.5 px-3.5 py-2 rounded-xl text-xs font-semibold bg-white/10 hover:bg-white/20 text-white transition-colors border border-white/10">
                    <x-icon name="package" class="w-4 h-4" />
                    <span>Donasi Barang</span>
                </a>
            </div>
        </div>
    </div>

    <!-- 2. Grid 3 Kartu Metrik Verifikasi -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <x-stat-card title="Antrean Transfer Manual"
                     :value="$ver['pending_manual_money_count'] ?? 0"
                     subtext="Butuh Pemeriksaan Rekening"
                     color="amber"
                     icon="credit-card"
                     href="/admin/donations/money" />

        <x-stat-card title="Antrean Donasi Barang"
                     :value="$ver['pending_goods_count'] ?? 0"
                     subtext="Butuh Inspeksi Fisik"
                     color="blue"
                     icon="package"
                     href="/admin/donations/goods" />

        <x-stat-card title="Terverifikasi Hari Ini"
                     :value="$ver['verified_today_count'] ?? 0"
                     subtext="Donasi Sah Masuk"
                     color="emerald"
                     icon="check-circle" />
    </div>

    <!-- 3. Dua Kolom Antrean: Transfer Manual & Donasi Barang -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Kolom 1: Antrean Bukti Transfer Bank Manual -->
        <div class="bg-white rounded-2xl p-5 sm:p-6 border border-slate-200/80 shadow-xs flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between pb-4 border-b border-slate-100">
                    <div class="flex items-center space-x-2.5">
                        <div class="w-8 h-8 rounded-lg bg-amber-50 text-amber-600 flex items-center justify-center">
                            <x-icon name="file-text" class="w-4 h-4" />
                        </div>
                        <div>
                            <h3 class="text-sm font-bold text-slate-900">Antrean Transfer Bank Manual</h3>
                            <p class="text-xs text-slate-400">Verifikasi mutasi rekening koran yayasan</p>
                        </div>
                    </div>
                    <span class="text-xs font-bold px-2 py-0.5 rounded-full bg-amber-50 text-amber-700 border border-amber-200">
                        {{ count($ver['pending_manual_list'] ?? []) }} Antrean
                    </span>
                </div>

                <div class="mt-4 divide-y divide-slate-100">
                    @forelse ($ver['pending_manual_list'] ?? [] as $donation)
                        <div class="py-3 flex items-center justify-between gap-3 text-xs">
                            <div class="min-w-0">
                                <p class="font-bold text-slate-900 truncate">{{ $donation->donor_name }}</p>
                                <p class="text-slate-500 truncate mt-0.5 font-medium">
                                    {{ $donation->program->title ?? 'Donasi Umum' }} &bull;
                                    <span class="text-slate-700 font-semibold">{{ $donation->donation_code }}</span>
                                </p>
                                <span class="text-[10px] text-slate-400">{{ $donation->created_at->diffForHumans() }}</span>
                            </div>
                            <div class="text-right shrink-0">
                                <div class="font-bold text-slate-900 text-sm">
                                    Rp {{ number_format($donation->payment->total_amount ?? $donation->payment->nominal_amount ?? 0, 0, ',', '.') }}
                                </div>
                                <a href="/admin/donations/money" class="inline-flex items-center space-x-1 mt-1 text-[11px] font-semibold text-amber-600 hover:text-amber-700 hover:underline">
                                    <span>Verifikasi Bukti</span>
                                    <x-icon name="arrow-right" class="w-3 h-3" />
                                </a>
                            </div>
                        </div>
                    @empty
                        <div class="py-8 text-center text-slate-400">
                            <x-icon name="check-check" class="w-8 h-8 mx-auto text-emerald-400 mb-2" />
                            <p class="text-xs font-semibold text-slate-600">Tidak Ada Antrean Transfer Manual</p>
                            <p class="text-[11px] text-slate-400 mt-0.5">Semua transfer manual telah diverifikasi.</p>
                        </div>
                    @endforelse
                </div>
            </div>

            <div class="pt-3 border-t border-slate-100 text-center">
                <a href="/admin/donations/money" class="text-xs font-semibold text-brand-600 hover:text-brand-700 hover:underline">
                    Buka Seluruh Donasi Uang &rarr;
                </a>
            </div>
        </div>

        <!-- Kolom 2: Antrean Donasi Barang Masuk -->
        <div class="bg-white rounded-2xl p-5 sm:p-6 border border-slate-200/80 shadow-xs flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between pb-4 border-b border-slate-100">
                    <div class="flex items-center space-x-2.5">
                        <div class="w-8 h-8 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center">
                            <x-icon name="boxes" class="w-4 h-4" />
                        </div>
                        <div>
                            <h3 class="text-sm font-bold text-slate-900">Antrean Pemeriksaan Donasi Barang</h3>
                            <p class="text-xs text-slate-400">Uji kelayakan kondisi fisik & penerimaan barang</p>
                        </div>
                    </div>
                    <span class="text-xs font-bold px-2 py-0.5 rounded-full bg-blue-50 text-blue-700 border border-blue-200">
                        {{ count($ver['pending_goods_list'] ?? []) }} Paket
                    </span>
                </div>

                <div class="mt-4 divide-y divide-slate-100">
                    @forelse ($ver['pending_goods_list'] ?? [] as $goods)
                        <div class="py-3 flex items-center justify-between gap-3 text-xs">
                            <div class="min-w-0">
                                <p class="font-bold text-slate-900 truncate">{{ $goods->donor_name }}</p>
                                <p class="text-slate-500 truncate mt-0.5 font-medium">
                                    {{ $goods->items->count() }} Jenis Item &bull;
                                    <span class="text-slate-700">{{ $goods->donation_code }}</span>
                                </p>
                                <span class="text-[10px] text-slate-400">{{ $goods->created_at->diffForHumans() }}</span>
                            </div>
                            <div class="text-right shrink-0">
                                <a href="/admin/donations/goods" class="inline-flex items-center space-x-1 px-3 py-1.5 rounded-lg text-xs font-semibold bg-blue-50 text-blue-700 hover:bg-blue-100 transition-colors">
                                    <span>Inspeksi Fisik</span>
                                    <x-icon name="arrow-right" class="w-3 h-3" />
                                </a>
                            </div>
                        </div>
                    @empty
                        <div class="py-8 text-center text-slate-400">
                            <x-icon name="package-check" class="w-8 h-8 mx-auto text-emerald-400 mb-2" />
                            <p class="text-xs font-semibold text-slate-600">Semua Donasi Barang Terinspeksi</p>
                            <p class="text-[11px] text-slate-400 mt-0.5">Tidak ada paket barang masuk yang menunggu pemeriksaan fisik.</p>
                        </div>
                    @endforelse
                </div>
            </div>

            <div class="pt-3 border-t border-slate-100 text-center">
                <a href="/admin/donations/goods" class="text-xs font-semibold text-brand-600 hover:text-brand-700 hover:underline">
                    Buka Seluruh Donasi Barang &rarr;
                </a>
            </div>
        </div>
    </div>
</div>
