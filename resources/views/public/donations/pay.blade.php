@extends('layouts.public')

@section('title', 'Instruksi Pembayaran Donasi - ' . $donation->donation_code)

@section('content')
@if (! empty($payload['token']))
    <script type="text/javascript"
            src="{{ config('payment.midtrans.is_production') ? 'https://app.midtrans.com/snap/snap.js' : 'https://app.sandbox.midtrans.com/snap/snap.js' }}"
            data-client-key="{{ config('payment.midtrans.client_key') }}"></script>
@endif

<div class="bg-slate-50 min-h-screen py-10 sm:py-16"
     x-data="{
        reference: '{{ $payment->gateway_reference ?: $donation->donation_code }}',
        donationCode: '{{ $donation->donation_code }}',
        paymentStatus: '{{ $payment->payment_status }}',
        copied: false,
        isPolling: true,
        secondsLeft: {{ max(0, now()->diffInSeconds($payment->expired_at ?? now()->addMinutes(15), false)) }},
        timerInterval: null,
        pollInterval: null,
        snapToken: '{{ $payload['token'] ?? '' }}',
        snapRedirectUrl: '{{ $payload['redirect_url'] ?? '' }}',
        isMidtrans: {{ ($payment->payment_gateway === 'midtrans' && ! empty($payload['token'])) ? 'true' : 'false' }},
        payWithSnap() {
            if (this.snapToken && typeof window.snap !== 'undefined') {
                window.snap.pay(this.snapToken, {
                    onSuccess: (result) => {
                        window.location.href = `/donations/${this.donationCode}/success`;
                    },
                    onPending: (result) => {
                        // Polling otomatis akan menangkap status lunas
                    },
                    onError: (result) => {
                        console.warn('Midtrans payment error:', result);
                    },
                    onClose: () => {
                        // Pengguna menutup dialog snap
                    }
                });
            } else if (this.snapRedirectUrl) {
                window.open(this.snapRedirectUrl, '_blank');
            }
        },
        init() {
            // 1. Timer hitung mundur
            this.timerInterval = setInterval(() => {
                if (this.secondsLeft > 0) {
                    this.secondsLeft--;
                } else {
                    clearInterval(this.timerInterval);
                }
            }, 1000);

            // 2. Realtime polling status pembayaran ke backend
            this.pollInterval = setInterval(() => {
                if (!this.isPolling) return;
                fetch(`/api/v1/payments/${this.reference}/status`)
                    .then(res => res.json())
                    .then(res => {
                        if (res.data && res.data.is_settled) {
                            this.isPolling = false;
                            clearInterval(this.pollInterval);
                            window.location.href = `/donations/${this.donationCode}/success`;
                        }
                    })
                    .catch(() => {});
            }, 3000);

            // 3. Otomatis buka pop-up Midtrans Snap jika tersedia
            if (this.isMidtrans && this.snapToken) {
                setTimeout(() => {
                    this.payWithSnap();
                }, 800);
            }
        },
        copyText(text) {
            navigator.clipboard.writeText(text);
            this.copied = true;
            setTimeout(() => this.copied = false, 2500);
        },
        formatTimer(sec) {
            const m = Math.floor(sec / 60);
            const s = sec % 60;
            return `${m.toString().padStart(2, '0')}:${s.toString().padStart(2, '0')}`;
        },
        simulatePay() {
            fetch(`/api/v1/payments/${this.reference}/simulate`, { method: 'POST', headers: { 'Content-Type': 'application/json' } })
                .then(res => res.json())
                .then(() => {
                    window.location.href = `/donations/${this.donationCode}/success`;
                });
        }
     }">
    <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
        <!-- Status Header Card -->
        <div class="bg-white rounded-3xl border border-slate-200/80 p-6 sm:p-8 text-center space-y-3 shadow-xs">
            <span class="inline-flex items-center space-x-1 px-3 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-800">
                <span class="w-2 h-2 rounded-full bg-amber-500 animate-pulse"></span>
                <span>Menunggu Pembayaran Realtime</span>
            </span>

            <h1 class="text-2xl font-black text-slate-900">Selesaikan Pembayaran Donasi</h1>
            <p class="text-xs text-slate-500 max-w-md mx-auto">
                Silakan lakukan pembayaran sebelum batas waktu berakhir. Status donasi akan terkonfirmasi secara instan setelah dana diterima.
            </p>

            <!-- Countdown Timer -->
            <div class="pt-2">
                <div class="inline-flex items-center space-x-2 px-4 py-2 rounded-2xl bg-slate-900 text-white font-mono text-sm font-bold shadow-xs">
                    <x-icon name="clock" class="w-4 h-4 text-amber-400" />
                    <span>Sisa Waktu:</span>
                    <span x-text="formatTimer(secondsLeft)" class="text-amber-400"></span>
                </div>
            </div>
        </div>

        <!-- Payment Instructions Card -->
        <div class="bg-white rounded-3xl border border-slate-200/80 p-6 sm:p-8 space-y-6 shadow-xs">
            <!-- Total Amount Section -->
            <div class="flex items-center justify-between pb-4 border-b border-slate-100">
                <div>
                    <span class="text-xs text-slate-400 font-bold uppercase tracking-wider block">Total Tagihan</span>
                    <p class="text-2xl font-black text-brand-600 mt-0.5">
                        Rp {{ number_format($payment->total_amount, 0, ',', '.') }}
                    </p>
                </div>
                <div class="text-right">
                    <span class="text-xs text-slate-400 font-bold uppercase tracking-wider block">Kode Donasi</span>
                    <span class="font-mono text-xs font-bold text-slate-800">{{ $donation->donation_code }}</span>
                </div>
            </div>

            <!-- MIDTRANS SNAP PAYMENT CARD -->
            @if ($payment->payment_gateway === 'midtrans' && ! empty($payload['token']))
                <div class="p-6 rounded-3xl bg-linear-to-br from-emerald-50 via-brand-50 to-teal-50 border-2 border-brand-200 text-center space-y-4 shadow-sm">
                    <div class="inline-flex items-center justify-center w-14 h-14 rounded-2xl bg-brand-600 text-white shadow-md mx-auto">
                        <x-icon name="credit-card" class="w-7 h-7" />
                    </div>
                    <div>
                        <h3 class="text-lg font-black text-slate-900">Pembayaran Online Midtrans</h3>
                        <p class="text-xs text-slate-600 mt-1 max-w-md mx-auto">
                            Dukungan pembayaran lengkap: <strong>QRIS (GoPay, OVO, Dana, LinkAja, BCA)</strong>, <strong>Virtual Account (BCA, Mandiri, BNI, BRI, Permata)</strong>, <strong>ShopeePay</strong>, dan <strong>Kartu Kredit/Debit</strong>.
                        </p>
                    </div>

                    <div class="flex flex-col sm:flex-row items-center justify-center gap-3 pt-2">
                        <button type="button"
                                @click="payWithSnap()"
                                class="w-full sm:w-auto inline-flex items-center justify-center space-x-2 px-6 py-3.5 rounded-2xl bg-brand-600 hover:bg-brand-700 text-white font-bold text-sm shadow-md hover:shadow-lg transition-all cursor-pointer">
                            <x-icon name="sparkles" class="w-4 h-4 text-emerald-200" />
                            <span>Buka Pembayaran (Pop-up Snap)</span>
                        </button>

                        @if (! empty($payload['redirect_url']))
                            <a href="{{ $payload['redirect_url'] }}" target="_blank"
                               class="w-full sm:w-auto inline-flex items-center justify-center space-x-2 px-5 py-3.5 rounded-2xl bg-white border border-slate-300 hover:bg-slate-100 text-slate-700 font-bold text-xs shadow-xs transition-all">
                                <span>Buka di Tab Baru</span>
                                <x-icon name="external-link" class="w-4 h-4" />
                            </a>
                        @endif
                    </div>

                    @if (! config('payment.midtrans.is_production'))
                        <div class="pt-3 border-t border-brand-200/60 text-[11px] text-slate-500 space-y-1">
                            <span class="inline-flex items-center space-x-1 font-bold text-amber-700">
                                <span class="w-2 h-2 rounded-full bg-amber-500"></span>
                                <span>Mode Midtrans Sandbox Aktif</span>
                            </span>
                            <p>
                                Untuk pengujian simulasi QRIS/VA: buka pop-up di atas lalu pilih QRIS/VA, atau gunakan <a href="https://simulator.sandbox.midtrans.com/qris/index" target="_blank" class="text-brand-600 underline font-bold">Midtrans QRIS Simulator</a>.
                            </p>
                        </div>
                    @endif
                </div>

            <!-- CHANNEL 1: QRIS -->
            @elseif ($payment->payment_method === 'qris')
                <div class="text-center space-y-4">
                    <div class="inline-block p-4 rounded-3xl bg-slate-50 border border-slate-200 shadow-inner">
                        @if (! empty($payload['qr_url']))
                            <img src="{{ $payload['qr_url'] }}" alt="Kode QRIS SocialCare" class="w-56 h-56 mx-auto rounded-xl">
                        @else
                            <div class="w-56 h-56 flex flex-col items-center justify-center bg-white rounded-xl">
                                <x-icon name="qr-code" class="w-20 h-20 text-slate-400" />
                                <span class="text-xs text-slate-400 font-bold mt-2">Kode QRIS Terbit</span>
                            </div>
                        @endif
                    </div>

                    <div>
                        <span class="text-xs font-bold text-slate-800 block">Pindai QRIS Menggunakan Aplikasi Bank atau E-Wallet Apa Saja</span>
                        <p class="text-[11px] text-slate-500 mt-0.5">BCA Mobile, Livin Mandiri, BRImo, BNI Mobile, GoPay, OVO, ShopeePay, DANA, LinkAja</p>
                    </div>

                    @if (! empty($payload['qr_url']))
                        <a href="{{ $payload['qr_url'] }}" download="QRIS-SocialCare-{{ $donation->donation_code }}.png"
                           class="inline-flex items-center space-x-1.5 px-4 py-2 rounded-xl text-xs font-bold text-slate-700 bg-slate-100 hover:bg-slate-200 transition-colors">
                            <x-icon name="download" class="w-4 h-4" />
                            <span>Unduh Gambar QRIS</span>
                        </a>
                    @endif
                </div>

            <!-- CHANNEL 2: VIRTUAL ACCOUNT -->
            @elseif (str_contains($payment->payment_method, '_va'))
                <div class="space-y-4 text-center">
                    <div class="p-6 rounded-3xl bg-slate-50 border border-slate-200 space-y-2">
                        <span class="text-xs text-slate-500 font-bold uppercase tracking-wider">
                            Nomor Virtual Account ({{ $payload['bank_code'] ?? 'Bank' }})
                        </span>
                        <div class="flex items-center justify-center space-x-3">
                            <span class="text-2xl sm:text-3xl font-mono font-black text-slate-900 tracking-wider">
                                {{ $payload['va_number'] ?? '88081234567890' }}
                            </span>
                        </div>

                        <div class="pt-2">
                            <button type="button"
                                    @click="copyText('{{ $payload['va_number'] ?? '' }}')"
                                    class="inline-flex items-center space-x-1.5 px-4 py-2 rounded-xl text-xs font-bold transition-all"
                                    :class="copied ? 'bg-emerald-600 text-white' : 'bg-brand-600 hover:bg-brand-700 text-white'">
                                <x-icon name="copy" class="w-4 h-4" />
                                <span x-text="copied ? 'Berhasil Disalin!' : 'Salin Nomor Virtual Account'"></span>
                            </button>
                        </div>
                    </div>
                </div>

            <!-- CHANNEL 3: E-WALLET -->
            @elseif (in_array($payment->payment_method, ['gopay', 'shopeepay']))
                <div class="text-center space-y-4">
                    <div class="p-6 rounded-3xl bg-slate-50 border border-slate-200 space-y-3">
                        <x-icon name="wallet" class="w-12 h-12 text-brand-600 mx-auto" />
                        <h3 class="text-base font-bold text-slate-900">Pembayaran via {{ strtoupper($payment->payment_method) }}</h3>
                        <p class="text-xs text-slate-500">Tekan tombol di bawah untuk membuka aplikasi {{ strtoupper($payment->payment_method) }} di ponsel Anda.</p>
                        @if (! empty($payload['deep_link']))
                            <a href="{{ $payload['deep_link'] }}"
                               class="inline-flex items-center space-x-1.5 px-6 py-3 rounded-2xl bg-brand-600 hover:bg-brand-700 text-white text-xs font-bold shadow-sm">
                                <span>Buka Aplikasi {{ strtoupper($payment->payment_method) }}</span>
                            </a>
                        @endif
                    </div>
                </div>

            <!-- CHANNEL 4: TRANSFER MANUAL -->
            @else
                <div class="space-y-4">
                    <p class="text-xs text-slate-500">Silakan lakukan transfer ke salah satu rekening resmi yayasan berikut:</p>
                    <div class="space-y-2">
                        <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-200 flex items-center justify-between">
                            <div>
                                <span class="font-bold text-xs text-slate-900">Bank Central Asia (BCA)</span>
                                <p class="font-mono text-sm font-bold text-brand-600 mt-0.5">8420-192-881</p>
                                <p class="text-[10px] text-slate-500">a.n. Yayasan SocialCare Indonesia</p>
                            </div>
                            <button type="button" @click="copyText('8420192881')" class="text-xs text-brand-600 font-bold hover:underline">
                                Salin
                            </button>
                        </div>
                        <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-200 flex items-center justify-between">
                            <div>
                                <span class="font-bold text-xs text-slate-900">Bank Mandiri</span>
                                <p class="font-mono text-sm font-bold text-brand-600 mt-0.5">137-00-1928374-1</p>
                                <p class="text-[10px] text-slate-500">a.n. Yayasan SocialCare Indonesia</p>
                            </div>
                            <button type="button" @click="copyText('1370019283741')" class="text-xs text-brand-600 font-bold hover:underline">
                                Salin
                            </button>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Step by Step Instructions -->
            @if (! empty($payload['instructions']))
                <div class="space-y-2 pt-2 border-t border-slate-100">
                    <span class="text-xs font-bold text-slate-700 uppercase tracking-wider block">Panduan Pembayaran:</span>
                    <ol class="list-decimal list-inside space-y-1 text-xs text-slate-600 leading-relaxed">
                        @foreach ($payload['instructions'] as $instruction)
                            <li>{{ $instruction }}</li>
                        @endforeach
                    </ol>
                </div>
            @endif

            <!-- SANDBOX / SIMULATOR TEST BUTTON -->
            @if ($isSimulator)
                <div class="p-4 rounded-2xl bg-indigo-50 border border-indigo-200 space-y-2 text-center">
                    <span class="inline-flex items-center space-x-1 text-[11px] font-bold text-indigo-700">
                        <x-icon name="sparkles" class="w-3.5 h-3.5" />
                        <span>Mode Sandbox Simulator</span>
                    </span>
                    <p class="text-xs text-indigo-950">
                        Anda dapat menekan tombol di bawah untuk mensimulasikan pembayaran lunas seketika tanpa membuka aplikasi m-Banking.
                    </p>
                    <button type="button"
                            @click="simulatePay"
                            class="px-5 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold shadow-xs transition-all">
                        Simulasi Bayar Sekarang (Realtime)
                    </button>
                </div>
            @endif
        </div>

        <div class="text-center text-xs text-slate-400">
            SocialCare Payment Gateway &bull; Dilindungi Enkripsi SSL 256-bit &bull; Mutasi Kas Otomatis
        </div>
    </div>
</div>
@endsection

