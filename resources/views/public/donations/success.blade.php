@extends('layouts.public')

@section('title', 'Tanda Terima Donasi Sah - ' . $donation->donation_code)

@section('content')
<div class="bg-slate-50 min-h-screen py-10 sm:py-16">
    <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
        <!-- Success Banner -->
        <div class="bg-white rounded-3xl border border-emerald-200 p-8 text-center space-y-4 shadow-sm relative overflow-hidden">
            <div class="w-16 h-16 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center mx-auto shadow-inner">
                <x-icon name="check-circle" class="w-10 h-10" />
            </div>

            <div>
                <span class="inline-flex items-center space-x-1 px-3 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800">
                    Pembayaran Berhasil &bull; Sah Masuk Kas
                </span>
                <h1 class="text-2xl sm:text-3xl font-black text-slate-900 mt-2">Terima Kasih, Orang Baik!</h1>
                <p class="text-xs sm:text-sm text-slate-600 max-w-md mx-auto mt-1 leading-relaxed">
                    Donasi Anda telah terverifikasi secara realtime oleh sistem SocialCare dan langsung tercatat pada buku kas yayasan secara transparan.
                </p>
            </div>
        </div>

        <!-- Official Receipt Card (Printable) -->
        <div id="receipt-card" class="bg-white rounded-3xl border border-slate-200/80 p-6 sm:p-8 space-y-6 shadow-xs relative">
            <!-- Receipt Header -->
            <div class="flex items-center justify-between pb-6 border-b border-slate-100">
                <div>
                    <span class="text-[10px] font-mono font-bold text-brand-600 uppercase tracking-widest block">Tanda Terima Digital Resmi</span>
                    <h2 class="text-lg font-black text-slate-900">SocialCare Indonesia</h2>
                    <p class="text-[11px] text-slate-400">Platform Manajemen Donasi & Bantuan Sosial</p>
                </div>
                <div class="text-right">
                    <span class="font-mono text-xs font-bold text-slate-800 bg-slate-100 px-2.5 py-1 rounded-lg block">
                        {{ $donation->donation_code }}
                    </span>
                    <span class="text-[10px] text-slate-400 mt-1 block">
                        {{ $payment->paid_at ? $payment->paid_at->translatedFormat('d F Y, H:i') : now()->translatedFormat('d F Y, H:i') }}
                    </span>
                </div>
            </div>

            <!-- Receipt Body -->
            <div class="space-y-3 text-xs">
                <div class="flex justify-between py-1.5 border-b border-slate-50">
                    <span class="text-slate-500">Nama Donatur</span>
                    <strong class="text-slate-800">{{ $donation->is_anonymous ? 'Hamba Allah (Anonim)' : $donation->donor_name }}</strong>
                </div>

                <div class="flex justify-between py-1.5 border-b border-slate-50">
                    <span class="text-slate-500">Program Kebaikan</span>
                    <strong class="text-slate-800 text-right max-w-xs truncate">{{ $donation->program?->title ?? 'Donasi Umum' }}</strong>
                </div>

                <div class="flex justify-between py-1.5 border-b border-slate-50">
                    <span class="text-slate-500">Lembaga Penyelenggara</span>
                    <strong class="text-slate-800">{{ $donation->organization?->name ?? 'SocialCare Partner' }}</strong>
                </div>

                <div class="flex justify-between py-1.5 border-b border-slate-50">
                    <span class="text-slate-500">Metode Pembayaran</span>
                    <strong class="text-slate-800 uppercase">{{ $payment->payment_method }} (Realtime)</strong>
                </div>

                @if ($payment->gateway_reference)
                    <div class="flex justify-between py-1.5 border-b border-slate-50">
                        <span class="text-slate-500">ID Referensi Gateway</span>
                        <span class="font-mono text-slate-600">{{ $payment->gateway_reference }}</span>
                    </div>
                @endif

                <div class="flex justify-between items-baseline pt-4 border-t border-slate-200">
                    <span class="text-sm font-bold text-slate-700">Total Donasi Sah</span>
                    <span class="text-2xl font-black text-brand-600">
                        Rp {{ number_format($payment->total_amount, 0, ',', '.') }}
                    </span>
                </div>
            </div>

            <!-- Transparency seal -->
            <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-100 flex items-center space-x-3 text-[11px] text-slate-500">
                <x-icon name="shield-check" class="w-5 h-5 text-emerald-600 shrink-0" />
                <p>
                    Kwitansi ini diterbitkan secara otomatis dan sah secara hukum akuntansi syariah/filantropi sebagai bukti pembayaran donasi resmi.
                </p>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <button type="button"
                    onclick="window.print()"
                    class="w-full py-3 bg-white border border-slate-200 hover:bg-slate-100 text-slate-700 rounded-2xl text-xs font-bold shadow-xs transition-colors flex items-center justify-center space-x-2">
                <x-icon name="printer" class="w-4 h-4" />
                <span>Cetak / Simpan PDF</span>
            </button>

            @php
                $waText = urlencode("Alhamdulillah, saya telah berdonasi sebesar Rp " . number_format($payment->total_amount, 0, ',', '.') . " untuk program '" . ($donation->program?->title ?? 'SocialCare') . "'. Mari ikut menebar kebaikan bersama: " . url('/programs/' . ($donation->program?->slug ?? '')));
            @endphp
            <a href="https://api.whatsapp.com/send?text={{ $waText }}"
               target="_blank"
               class="w-full py-3 bg-emerald-600 hover:bg-emerald-700 text-white rounded-2xl text-xs font-bold shadow-xs transition-colors flex items-center justify-center space-x-2">
                <x-icon name="share-2" class="w-4 h-4" />
                <span>Bagikan ke WhatsApp</span>
            </a>
        </div>

        <div class="text-center pt-2">
            <a href="{{ route('home') }}" class="text-xs font-bold text-slate-500 hover:text-brand-600 transition-colors">
                &larr; Kembali ke Halaman Utama
            </a>
        </div>
    </div>
</div>
@endsection

