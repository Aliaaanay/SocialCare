<!-- DASHBOARD FINANCE / BENDAHARA -->
@php
    $fin = $roleData['finance'] ?? [];
@endphp

<div class="space-y-6">
    <!-- 1. Header Banner Konteks Keuangan & Maker-Checker -->
    <div class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-slate-900 via-emerald-950 to-slate-900 p-6 text-white shadow-md border border-slate-800">
        <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <div class="inline-flex items-center space-x-2 px-2.5 py-1 rounded-lg bg-emerald-500/20 text-emerald-300 text-xs font-semibold mb-2 border border-emerald-500/30">
                    <x-icon name="wallet" class="w-3.5 h-3.5" />
                    <span>Finance & Bendahara Yayasan</span>
                    <span>&bull;</span>
                    <span>Maker-Checker Active</span>
                </div>
                <h2 class="text-xl sm:text-2xl font-bold tracking-tight">Pusat Keuangan & Buku Kas Operasional</h2>
                <p class="text-slate-300 text-xs sm:text-sm mt-1 max-w-2xl">
                    Pemantauan arus kas real-time, pencatatan mutasi kredit/debit buku besar, dan persetujuan pengeluaran kas sesuai kewenangan.
                </p>
            </div>
            <div class="flex items-center space-x-2.5 shrink-0">
                <a href="/admin/finances" class="inline-flex items-center space-x-1.5 px-3.5 py-2 rounded-xl text-xs font-semibold bg-emerald-600 hover:bg-emerald-500 text-white transition-colors shadow-sm">
                    <x-icon name="book-open" class="w-4 h-4" />
                    <span>Buku Kas & Mutasi</span>
                </a>
                <a href="/admin/expenses" class="inline-flex items-center space-x-1.5 px-3.5 py-2 rounded-xl text-xs font-semibold bg-white/10 hover:bg-white/20 text-white transition-colors border border-white/10">
                    <x-icon name="receipt" class="w-4 h-4" />
                    <span>Kelola Pengeluaran</span>
                </a>
            </div>
        </div>
    </div>

    <!-- 2. Grid 4 Kartu Metrik Keuangan Utama -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <x-stat-card title="Saldo Kas Berjalan"
                     :value="'Rp ' . number_format($fin['running_balance'] ?? 0, 0, ',', '.')"
                     subtext="Saldo Likuid Tersedia"
                     color="emerald"
                     icon="wallet"
                     href="/admin/finances" />

        <x-stat-card title="Total Pemasukan"
                     :value="'Rp ' . number_format($fin['total_income'] ?? 0, 0, ',', '.')"
                     subtext="Donasi Terverifikasi"
                     color="brand"
                     icon="trending-up"
                     href="/admin/donations/money" />

        <x-stat-card title="Total Pengeluaran"
                     :value="'Rp ' . number_format($fin['total_expense'] ?? 0, 0, ',', '.')"
                     subtext="Bansos & Operasional"
                     color="rose"
                     icon="trending-down"
                     href="/admin/expenses" />

        <x-stat-card title="Antrean Pencairan"
                     :value="$fin['pending_disbursements_count'] ?? 0"
                     subtext="Menunggu Approval"
                     color="amber"
                     icon="clock"
                     href="/admin/expenses?status=pending" />
    </div>

    <!-- 3. Antrean Persetujuan Pengeluaran Kas (Maker-Checker Queue) -->
    <div class="bg-white rounded-2xl p-5 sm:p-6 border border-slate-200/80 shadow-xs">
        <div class="flex items-center justify-between pb-4 border-b border-slate-100">
            <div class="flex items-center space-x-2.5">
                <div class="w-8 h-8 rounded-lg bg-amber-50 text-amber-600 flex items-center justify-center">
                    <x-icon name="stamp" class="w-4 h-4" />
                </div>
                <div>
                    <h3 class="text-sm font-bold text-slate-900">Antrean Persetujuan Pengeluaran Kas (Maker-Checker)</h3>
                    <p class="text-xs text-slate-400">Pengajuan dana yang membutuhkan penelaahan bendahara sebelum didebit</p>
                </div>
            </div>
            <a href="/admin/expenses" class="text-xs font-semibold text-brand-600 hover:text-brand-700 hover:underline">
                Kelola Semua &rarr;
            </a>
        </div>

        <div class="mt-4 divide-y divide-slate-100">
            @forelse ($fin['pending_expenses_list'] ?? [] as $expense)
                <div class="py-3.5 flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs">
                    <div class="min-w-0">
                        <div class="flex items-center space-x-2">
                            <span class="font-bold text-slate-900 text-sm">Rp {{ number_format($expense->amount, 0, ',', '.') }}</span>
                            <span class="px-2 py-0.5 rounded text-[10px] font-semibold bg-amber-50 text-amber-700 border border-amber-200">Menunggu Approval</span>
                        </div>
                        <p class="text-slate-600 font-medium mt-1">{{ $expense->description }}</p>
                        <p class="text-[11px] text-slate-400 mt-0.5">
                            Kategori: {{ $expense->category->name ?? 'Operasional' }} &bull;
                            Diajukan oleh: <span class="font-semibold text-slate-700">{{ $expense->creator->name ?? 'Staf' }}</span> &bull;
                            {{ $expense->created_at->diffForHumans() }}
                        </p>
                    </div>

                    <div class="flex items-center space-x-2 shrink-0">
                        <a href="/admin/expenses/{{ $expense->id }}" class="px-3 py-1.5 rounded-lg text-xs font-semibold bg-emerald-600 hover:bg-emerald-500 text-white transition-colors shadow-xs flex items-center space-x-1">
                            <x-icon name="check" class="w-3.5 h-3.5" />
                            <span>Tinjau & Setujui</span>
                        </a>
                    </div>
                </div>
            @empty
                <div class="py-8 text-center text-slate-400">
                    <x-icon name="check-check" class="w-8 h-8 mx-auto text-emerald-400 mb-2" />
                    <p class="text-xs font-semibold text-slate-600">Semua Permintaan Pencairan Telah Ditindaklanjuti</p>
                    <p class="text-[11px] text-slate-400 mt-0.5">Tidak ada antrean persetujuan pengeluaran yang tertunda saat ini.</p>
                </div>
            @endforelse
        </div>
    </div>

    <!-- 4. Rincian Mutasi Buku Besar Kas Terbaru -->
    <div class="bg-white rounded-2xl p-5 sm:p-6 border border-slate-200/80 shadow-xs">
        <div class="flex items-center justify-between pb-4 border-b border-slate-100">
            <h3 class="text-sm font-bold text-slate-900 flex items-center space-x-2">
                <x-icon name="file-spreadsheet" class="w-4 h-4 text-brand-600" />
                <span>Mutasi Kas Terakhir (General Ledger)</span>
            </h3>
            <a href="/admin/finances/export/cash-flow" class="text-xs font-semibold text-brand-600 hover:text-brand-700 hover:underline flex items-center space-x-1">
                <x-icon name="download" class="w-3.5 h-3.5" />
                <span>Export Laporan Arus Kas</span>
            </a>
        </div>

        <div class="mt-4 overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-700">
                <thead class="bg-slate-50 border-b border-slate-200 text-slate-500 uppercase tracking-wider font-semibold">
                    <tr>
                        <th class="py-2.5 px-3">Kode Transaksi</th>
                        <th class="py-2.5 px-3">Tipe</th>
                        <th class="py-2.5 px-3">Deskripsi</th>
                        <th class="py-2.5 px-3 text-right">Nominal (Rp)</th>
                        <th class="py-2.5 px-3">Waktu</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($fin['recent_transactions'] ?? [] as $trx)
                        <tr class="hover:bg-slate-50/60 transition-colors">
                            <td class="py-2.5 px-3 font-semibold text-slate-900">{{ $trx->transaction_code }}</td>
                            <td class="py-2.5 px-3">
                                @if (str_starts_with($trx->type, 'credit'))
                                    <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-50 text-emerald-700">Kredit (Masuk)</span>
                                @else
                                    <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-rose-50 text-rose-700">Debit (Keluar)</span>
                                @endif
                            </td>
                            <td class="py-2.5 px-3 max-w-xs truncate">{{ $trx->description }}</td>
                            <td class="py-2.5 px-3 text-right font-black {{ str_starts_with($trx->type, 'credit') ? 'text-emerald-600' : 'text-rose-600' }}">
                                {{ str_starts_with($trx->type, 'credit') ? '+' : '-' }} Rp {{ number_format($trx->amount, 0, ',', '.') }}
                            </td>
                            <td class="py-2.5 px-3 text-slate-400">{{ $trx->created_at->format('d M Y H:i') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-6 text-center text-slate-400">Belum ada mutasi buku besar tercatat.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
