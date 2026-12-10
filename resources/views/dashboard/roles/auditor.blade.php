<!-- DASHBOARD AUDITOR INDEPENDEN (STRICTLY READ-ONLY) -->
@php
    $aud = $roleData['auditor'] ?? [];
@endphp

<div class="space-y-6">
    <!-- 1. Header Banner Mode Audit Read-Only -->
    <div class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-slate-900 via-slate-800 to-indigo-950 p-6 text-white shadow-md border border-slate-700">
        <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <div class="inline-flex items-center space-x-2 px-2.5 py-1 rounded-lg bg-indigo-500/20 text-indigo-300 text-xs font-semibold mb-2 border border-indigo-500/30">
                    <x-icon name="eye" class="w-3.5 h-3.5" />
                    <span>Auditor Independen</span>
                    <span>&bull;</span>
                    <span class="font-bold text-amber-300">AKSES STRICTLY READ-ONLY</span>
                </div>
                <h2 class="text-xl sm:text-2xl font-bold tracking-tight">Portal Kepatuhan & Transparansi Akuntabilitas</h2>
                <p class="text-slate-300 text-xs sm:text-sm mt-1 max-w-2xl">
                    Akses penelaahan seluruh transaksi keuangan, sampling bukti serah terima bantuan (BAST), jejak audit log, dan inventaris barang. Seluruh tombol mutasi dinonaktifkan demi integritas audit.
                </p>
            </div>
            <div class="flex items-center space-x-2.5 shrink-0">
                <a href="/admin/reports" class="inline-flex items-center space-x-1.5 px-3.5 py-2 rounded-xl text-xs font-semibold bg-white/10 hover:bg-white/20 text-white transition-colors border border-white/10">
                    <x-icon name="file-text" class="w-4 h-4" />
                    <span>Laporan Akuntabilitas</span>
                </a>
            </div>
        </div>
    </div>

    <!-- 2. Grid 4 Kartu Metrik Audit Transparansi -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <x-stat-card title="Audit Donasi Masuk"
                     :value="$aud['audit_donations_count'] ?? 0"
                     subtext="Transaksi Tercatat"
                     color="blue"
                     icon="banknote"
                     href="/admin/donations/money" />

        <x-stat-card title="Audit Pengeluaran"
                     :value="$aud['audit_expenses_count'] ?? 0"
                     subtext="Catatan Kas Keluar"
                     color="rose"
                     icon="receipt"
                     href="/admin/expenses" />

        <x-stat-card title="Penyaluran BAST"
                     :value="$aud['audit_distributions_count'] ?? 0"
                     subtext="Berita Acara Selesai"
                     color="emerald"
                     icon="package-check"
                     href="/admin/distributions" />

        <x-stat-card title="Log Audit Trail"
                     :value="$aud['audit_logs_count'] ?? 0"
                     subtext="Catatan Append-Only"
                     color="indigo"
                     icon="shield"
                     href="/admin/audit-logs" />
    </div>

    <!-- 3. Tabel Sampling Jejak Audit Trail Terkini -->
    <div class="bg-white rounded-2xl p-5 sm:p-6 border border-slate-200/80 shadow-xs">
        <div class="flex items-center justify-between pb-4 border-b border-slate-100">
            <h3 class="text-sm font-bold text-slate-900 flex items-center space-x-2">
                <x-icon name="list-ordered" class="w-4 h-4 text-indigo-600" />
                <span>Sampel Aktivitas Sistem (Activity Log Audit Trail)</span>
            </h3>
            <span class="text-[11px] font-semibold text-slate-400">Terproteksi Append-Only</span>
        </div>

        <div class="mt-4 overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-700">
                <thead class="bg-slate-50 border-b border-slate-200 text-slate-500 uppercase tracking-wider font-semibold">
                    <tr>
                        <th class="py-2.5 px-3">Waktu</th>
                        <th class="py-2.5 px-3">Pengguna</th>
                        <th class="py-2.5 px-3">Aksi</th>
                        <th class="py-2.5 px-3">Deskripsi Audit</th>
                        <th class="py-2.5 px-3">IP Address</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($aud['recent_audit_trail'] ?? [] as $log)
                        <tr class="hover:bg-slate-50/60 transition-colors">
                            <td class="py-2.5 px-3 text-slate-400 whitespace-nowrap">{{ $log->created_at->format('d M Y H:i:s') }}</td>
                            <td class="py-2.5 px-3 font-semibold text-slate-900">{{ $log->user->name ?? 'Sistem' }}</td>
                            <td class="py-2.5 px-3">
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-slate-100 text-slate-700 capitalize">
                                    {{ $log->action }}
                                </span>
                            </td>
                            <td class="py-2.5 px-3 max-w-md truncate">{{ $log->description }}</td>
                            <td class="py-2.5 px-3 text-slate-400 font-mono text-[11px]">{{ $log->ip_address ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-6 text-center text-slate-400">Belum ada jejak audit log.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
