@extends('layouts.public')

@section('title', 'Lacak Status Pengaduan - SocialCare')

@section('content')
<div class="py-12 bg-slate-50 min-h-screen">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="text-center max-w-xl mx-auto mb-8">
            <span class="px-3 py-1 rounded-full text-xs font-bold bg-indigo-100 text-indigo-800">
                Lacak Status Tiket
            </span>
            <h1 class="text-3xl font-black text-slate-900 mt-3 tracking-tight">
                Status Perkembangan Pengaduan
            </h1>
            <p class="text-slate-600 text-sm mt-2">
                Masukkan nomor tiket aduan dan email yang Anda gunakan saat mengirim laporan untuk melihat hasil tindak lanjut investigasi.
            </p>
        </div>

        @if (session('success'))
            <div class="mb-6 p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-semibold leading-relaxed">
                {{ session('success') }}
            </div>
        @endif

        <!-- Form Pencarian Tiket -->
        <div class="bg-white p-6 rounded-3xl border border-slate-200/80 shadow-md mb-8">
            <form action="{{ route('public.complaints.track') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-5 gap-3">
                <div class="sm:col-span-2">
                    <label class="block text-[11px] font-bold text-slate-600 uppercase mb-1">Nomor Tiket Aduan</label>
                    <input type="text"
                           name="ticket_code"
                           value="{{ $ticketCode }}"
                           required
                           placeholder="Contoh: TKT-202611-ABCDE"
                           class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-mono font-bold text-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-500 uppercase">
                </div>

                <div class="sm:col-span-2">
                    <label class="block text-[11px] font-bold text-slate-600 uppercase mb-1">Email Pelapor</label>
                    <input type="email"
                           name="email"
                           value="{{ $email }}"
                           required
                           placeholder="nama@email.com"
                           class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-medium text-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-500">
                </div>

                <div class="flex items-end">
                    <button type="submit" class="w-full py-2.5 px-4 rounded-xl text-xs font-bold text-white bg-indigo-600 hover:bg-indigo-700 shadow-sm transition-colors">
                        Lacak Tiket &rarr;
                    </button>
                </div>
            </form>
        </div>

        <!-- Hasil Pencarian Tiket -->
        @if ($complaint)
            <div class="bg-white rounded-3xl border border-slate-200 shadow-xl overflow-hidden">
                <div class="p-6 border-b border-slate-100 flex flex-wrap items-center justify-between gap-3 bg-slate-50/70">
                    <div>
                        <span class="text-[10px] font-mono font-bold text-indigo-600 uppercase">Tiket Terverifikasi</span>
                        <h3 class="text-xl font-black text-slate-900">{{ $complaint->ticket_code }}</h3>
                    </div>
                    <div>
                        @php
                            $badgeClass = match($complaint->status) {
                                'submitted' => 'bg-amber-100 text-amber-800 border-amber-300',
                                'in_investigation' => 'bg-blue-100 text-blue-800 border-blue-300',
                                'resolved' => 'bg-emerald-100 text-emerald-800 border-emerald-300',
                                'rejected' => 'bg-rose-100 text-rose-800 border-rose-300',
                                default => 'bg-slate-100 text-slate-800 border-slate-300',
                            };
                        @endphp
                        <span class="px-3.5 py-1.5 rounded-full text-xs font-bold border {{ $badgeClass }}">
                            {{ $complaint->status_label }}
                        </span>
                    </div>
                </div>

                <div class="p-6 space-y-5">
                    <div>
                        <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block mb-1">Subjek Pengaduan</span>
                        <h4 class="text-base font-bold text-slate-900">{{ $complaint->subject }}</h4>
                        <div class="flex items-center space-x-2 mt-1">
                            <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-slate-100 text-slate-600">{{ $complaint->category_label }}</span>
                            <span class="text-xs text-slate-400">&bull;</span>
                            <span class="text-xs text-slate-400">Dilaporkan pada {{ $complaint->created_at->translatedFormat('d F Y, H:i') }} WIB</span>
                        </div>
                    </div>

                    <div>
                        <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block mb-1">Kronologi yang Dilaporkan</span>
                        <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 text-xs text-slate-700 leading-relaxed whitespace-pre-line">
                            {{ $complaint->description }}
                        </div>
                    </div>

                    <!-- Hasil Investigasi / Solusi -->
                    @if ($complaint->resolution_notes)
                        <div class="p-5 rounded-2xl bg-emerald-50/80 border border-emerald-200">
                            <div class="flex items-center space-x-2 mb-2">
                                <x-icon name="check-circle" class="w-5 h-5 text-emerald-600" />
                                <h4 class="text-xs font-black text-emerald-900 uppercase tracking-wider">
                                    Tanggapan Resmi Tim Investigasi
                                </h4>
                            </div>
                            <p class="text-xs text-emerald-900 leading-relaxed whitespace-pre-line">
                                {{ $complaint->resolution_notes }}
                            </p>
                            @if ($complaint->resolved_at)
                                <div class="text-[11px] text-emerald-700 font-semibold mt-3 pt-2 border-t border-emerald-200/60">
                                    Diselesaikan pada: {{ $complaint->resolved_at->translatedFormat('d F Y, H:i') }} WIB
                                </div>
                            @endif
                        </div>
                    @else
                        <div class="p-4 rounded-2xl bg-blue-50/70 border border-blue-200 text-xs text-blue-800 leading-relaxed flex items-start space-x-3">
                            <x-icon name="clock" class="w-5 h-5 text-blue-600 shrink-0 mt-0.5" />
                            <div>
                                <strong class="font-bold">Laporan Anda sedang dalam proses penelaahan.</strong>
                                <p class="text-[11px] text-blue-700 mt-0.5">Petugas independen yayasan sedang memeriksa bukti dan berkoordinasi dengan pihak terkait. Pembaruan akan segera dicatat pada halaman ini.</p>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        @elseif ($searched)
            <div class="p-8 text-center bg-white rounded-3xl border border-slate-200 shadow-xs">
                <x-icon name="x-circle" class="w-12 h-12 text-rose-400 mx-auto mb-3" />
                <h3 class="text-base font-bold text-slate-800">Tiket Pengaduan Tidak Ditemukan</h3>
                <p class="text-xs text-slate-500 mt-1 max-w-sm mx-auto">
                    Kombinasi nomor tiket <strong class="text-slate-800 font-mono">{{ $ticketCode }}</strong> dan email <strong class="text-slate-800">{{ $email }}</strong> tidak cocok dengan arsip sistem kami. Pastikan nomor tiket dan email yang dimasukkan sudah benar.
                </p>
            </div>
        @endif
    </div>
</div>
@endsection

