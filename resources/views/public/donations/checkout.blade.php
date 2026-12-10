@extends('layouts.public')

@section('title', 'Donasi untuk ' . $program->title . ' - SocialCare')

@section('content')
<div class="bg-slate-50 min-h-screen py-10 sm:py-16" x-data="{
    selectedAmount: 50000,
    customAmount: '',
    paymentMethod: 'qris',
    isAnonymous: false,
    formatRupiah(val) {
        return new Intl.NumberFormat('id-ID').format(val || 0);
    },
    get finalAmount() {
        if (this.selectedAmount === 'custom') {
            return parseInt(this.customAmount.replace(/\D/g, '')) || 0;
        }
        return this.selectedAmount;
    }
}">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
        <!-- Breadcrumbs -->
        <nav class="flex text-xs text-slate-500 space-x-2">
            <a href="{{ route('home') }}" class="hover:text-brand-600">Beranda</a>
            <span>/</span>
            <a href="{{ route('public.programs.show', ['slug' => $program->slug]) }}" class="hover:text-brand-600 truncate max-w-xs">{{ $program->title }}</a>
            <span>/</span>
            <span class="text-slate-900 font-bold">Checkout Pembayaran</span>
        </nav>

        <!-- Program Compact Summary Card -->
        <div class="bg-white rounded-3xl border border-slate-200/80 p-5 sm:p-6 flex items-center space-x-4 shadow-xs">
            <div class="w-16 h-16 sm:w-20 sm:h-20 rounded-2xl bg-slate-100 overflow-hidden shrink-0">
                @if ($program->featured_image_url)
                    <img src="{{ $program->featured_image_url }}" alt="{{ $program->title }}" class="w-full h-full object-cover">
                @else
                    <div class="w-full h-full bg-brand-600 text-white flex items-center justify-center">
                        <x-icon name="heart" class="w-8 h-8 opacity-80" />
                    </div>
                @endif
            </div>
            <div class="flex-1 min-w-0 space-y-1">
                <span class="text-[10px] font-bold uppercase tracking-wider text-brand-600">Program Donasi</span>
                <h2 class="text-base sm:text-lg font-bold text-slate-900 truncate">{{ $program->title }}</h2>
                <p class="text-xs text-slate-500 truncate">{{ $program->organization->name }}</p>
            </div>
        </div>

        <!-- Checkout Form -->
        <form action="{{ route('public.donations.checkout.process', ['slug' => $program->slug]) }}" method="POST" class="space-y-8">
            @csrf

            <!-- 1. PILIH NOMINAL DONASI -->
            <div class="bg-white rounded-3xl border border-slate-200/80 p-6 sm:p-8 space-y-4 shadow-xs">
                <div>
                    <h3 class="text-base font-bold text-slate-900">1. Pilih Nominal Donasi</h3>
                    <p class="text-xs text-slate-500">Pilih rekomendasi nominal atau masukkan jumlah donasi yang Anda kehendaki.</p>
                </div>

                <!-- Preset Amounts Grid -->
                <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                    @foreach ($presetAmounts as $preset)
                        <button type="button"
                                @click="selectedAmount = {{ $preset }}; customAmount = ''"
                                :class="selectedAmount === {{ $preset }} ? 'bg-brand-50 border-brand-500 text-brand-800 ring-2 ring-brand-500/20 font-black' : 'bg-white border-slate-200 text-slate-700 hover:bg-slate-50 font-bold'"
                                class="p-3.5 rounded-2xl border text-sm transition-all text-center">
                            Rp {{ number_format($preset, 0, ',', '.') }}
                        </button>
                    @endforeach
                </div>

                <!-- Custom Amount Input -->
                <div class="pt-2">
                    <label class="block text-xs font-bold text-slate-700 mb-1">Atau Masukkan Nominal Kustom Lainnya (Min. Rp 10.000)</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-4 flex items-center text-sm font-bold text-slate-400">Rp</span>
                        <input type="number"
                               min="10000"
                               step="1000"
                               name="nominal_amount"
                               x-model="selectedAmount"
                               placeholder="Contoh: 150000"
                               class="w-full pl-12 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-2xl text-base font-black text-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-500">
                    </div>
                    @error('nominal_amount')
                        <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- 2. PILIH METODE PEMBAYARAN REALTIME -->
            <div class="bg-white rounded-3xl border border-slate-200/80 p-6 sm:p-8 space-y-6 shadow-xs">
                <div>
                    <div class="flex items-center justify-between">
                        <h3 class="text-base font-bold text-slate-900">2. Pilih Metode Pembayaran Realtime</h3>
                        <span class="inline-flex items-center space-x-1 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-ping"></span>
                            <span>Konfirmasi Instan</span>
                        </span>
                    </div>
                    <p class="text-xs text-slate-500">Donasi Anda terverifikasi secara instan begitu pembayaran selesai.</p>
                </div>

                <!-- Payment Methods Grid -->
                <div class="space-y-4">
                    <!-- Category: QRIS -->
                    <div>
                        <span class="text-xs font-bold uppercase tracking-wider text-slate-400 block mb-2">QRIS (Semua Bank & Dompet Digital)</span>
                        <label class="relative flex items-center justify-between p-4 rounded-2xl border cursor-pointer transition-all"
                               :class="paymentMethod === 'qris' ? 'bg-brand-50/70 border-brand-500 ring-2 ring-brand-500/20' : 'bg-white border-slate-200 hover:border-slate-300'">
                            <div class="flex items-center space-x-3">
                                <input type="radio" name="payment_method" value="qris" x-model="paymentMethod" class="text-brand-600 focus:ring-brand-500">
                                <div>
                                    <div class="flex items-center space-x-2">
                                        <span class="text-sm font-bold text-slate-900">QRIS Realtime</span>
                                        <span class="px-2 py-0.5 rounded text-[10px] font-black bg-emerald-100 text-emerald-700">Paling Populer</span>
                                    </div>
                                    <p class="text-[11px] text-slate-500 mt-0.5">BCA Mobile, Livin Mandiri, BRImo, GoPay, OVO, ShopeePay, DANA</p>
                                </div>
                            </div>
                            <x-icon name="qr-code" class="w-6 h-6 text-brand-600" />
                        </label>
                    </div>

                    <!-- Category: Virtual Account -->
                    <div>
                        <span class="text-xs font-bold uppercase tracking-wider text-slate-400 block mb-2">Virtual Account (Verifikasi Otomatis)</span>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <label class="relative flex items-center justify-between p-3.5 rounded-2xl border cursor-pointer transition-all"
                                   :class="paymentMethod === 'bca_va' ? 'bg-brand-50/70 border-brand-500 ring-2 ring-brand-500/20' : 'bg-white border-slate-200 hover:border-slate-300'">
                                <div class="flex items-center space-x-3">
                                    <input type="radio" name="payment_method" value="bca_va" x-model="paymentMethod" class="text-brand-600 focus:ring-brand-500">
                                    <span class="text-xs font-bold text-slate-900">BCA Virtual Account</span>
                                </div>
                                <span class="text-[10px] font-mono font-bold text-slate-400">BCA</span>
                            </label>

                            <label class="relative flex items-center justify-between p-3.5 rounded-2xl border cursor-pointer transition-all"
                                   :class="paymentMethod === 'mandiri_va' ? 'bg-brand-50/70 border-brand-500 ring-2 ring-brand-500/20' : 'bg-white border-slate-200 hover:border-slate-300'">
                                <div class="flex items-center space-x-3">
                                    <input type="radio" name="payment_method" value="mandiri_va" x-model="paymentMethod" class="text-brand-600 focus:ring-brand-500">
                                    <span class="text-xs font-bold text-slate-900">Mandiri Virtual Account</span>
                                </div>
                                <span class="text-[10px] font-mono font-bold text-slate-400">MANDIRI</span>
                            </label>

                            <label class="relative flex items-center justify-between p-3.5 rounded-2xl border cursor-pointer transition-all"
                                   :class="paymentMethod === 'bni_va' ? 'bg-brand-50/70 border-brand-500 ring-2 ring-brand-500/20' : 'bg-white border-slate-200 hover:border-slate-300'">
                                <div class="flex items-center space-x-3">
                                    <input type="radio" name="payment_method" value="bni_va" x-model="paymentMethod" class="text-brand-600 focus:ring-brand-500">
                                    <span class="text-xs font-bold text-slate-900">BNI Virtual Account</span>
                                </div>
                                <span class="text-[10px] font-mono font-bold text-slate-400">BNI</span>
                            </label>

                            <label class="relative flex items-center justify-between p-3.5 rounded-2xl border cursor-pointer transition-all"
                                   :class="paymentMethod === 'bri_va' ? 'bg-brand-50/70 border-brand-500 ring-2 ring-brand-500/20' : 'bg-white border-slate-200 hover:border-slate-300'">
                                <div class="flex items-center space-x-3">
                                    <input type="radio" name="payment_method" value="bri_va" x-model="paymentMethod" class="text-brand-600 focus:ring-brand-500">
                                    <span class="text-xs font-bold text-slate-900">BRI Virtual Account (BRIVA)</span>
                                </div>
                                <span class="text-[10px] font-mono font-bold text-slate-400">BRI</span>
                            </label>
                        </div>
                    </div>

                    <!-- Category: E-Wallet -->
                    <div>
                        <span class="text-xs font-bold uppercase tracking-wider text-slate-400 block mb-2">E-Wallet (Instan)</span>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <label class="relative flex items-center justify-between p-3.5 rounded-2xl border cursor-pointer transition-all"
                                   :class="paymentMethod === 'gopay' ? 'bg-brand-50/70 border-brand-500 ring-2 ring-brand-500/20' : 'bg-white border-slate-200 hover:border-slate-300'">
                                <div class="flex items-center space-x-3">
                                    <input type="radio" name="payment_method" value="gopay" x-model="paymentMethod" class="text-brand-600 focus:ring-brand-500">
                                    <span class="text-xs font-bold text-slate-900">GoPay</span>
                                </div>
                                <x-icon name="wallet" class="w-5 h-5 text-emerald-600" />
                            </label>

                            <label class="relative flex items-center justify-between p-3.5 rounded-2xl border cursor-pointer transition-all"
                                   :class="paymentMethod === 'shopeepay' ? 'bg-brand-50/70 border-brand-500 ring-2 ring-brand-500/20' : 'bg-white border-slate-200 hover:border-slate-300'">
                                <div class="flex items-center space-x-3">
                                    <input type="radio" name="payment_method" value="shopeepay" x-model="paymentMethod" class="text-brand-600 focus:ring-brand-500">
                                    <span class="text-xs font-bold text-slate-900">ShopeePay</span>
                                </div>
                                <x-icon name="wallet" class="w-5 h-5 text-orange-600" />
                            </label>
                        </div>
                    </div>

                    <!-- Category: Transfer Bank Manual -->
                    <div>
                        <span class="text-xs font-bold uppercase tracking-wider text-slate-400 block mb-2">Transfer Bank</span>
                        <label class="relative flex items-center justify-between p-3.5 rounded-2xl border cursor-pointer transition-all"
                               :class="paymentMethod === 'manual_bank_transfer' ? 'bg-brand-50/70 border-brand-500 ring-2 ring-brand-500/20' : 'bg-white border-slate-200 hover:border-slate-300'">
                            <div class="flex items-center space-x-3">
                                <input type="radio" name="payment_method" value="manual_bank_transfer" x-model="paymentMethod" class="text-brand-600 focus:ring-brand-500">
                                <div>
                                    <span class="text-xs font-bold text-slate-900">Transfer Manual (BCA, Mandiri, BSI)</span>
                                    <p class="text-[11px] text-slate-500">Diverifikasi otomatis dengan 3 digit kode unik</p>
                                </div>
                            </div>
                            <x-icon name="landmark" class="w-5 h-5 text-slate-600" />
                        </label>
                    </div>
                </div>
            </div>

            <!-- 3. DATA DONATUR -->
            <div class="bg-white rounded-3xl border border-slate-200/80 p-6 sm:p-8 space-y-4 shadow-xs">
                <div>
                    <h3 class="text-base font-bold text-slate-900">3. Informasi Donatur</h3>
                    <p class="text-xs text-slate-500">Kwitansi digital resmi dan pembaruan penyaluran akan dikirimkan ke kontak Anda.</p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Nama Lengkap</label>
                        <input type="text"
                               name="donor_name"
                               value="{{ old('donor_name', auth()->user()?->name ?? '') }}"
                               placeholder="Nama Anda..."
                               class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-500">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Email</label>
                        <input type="email"
                               name="donor_email"
                               value="{{ old('donor_email', auth()->user()?->email ?? '') }}"
                               placeholder="nama@email.com"
                               class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-500">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">No. WhatsApp</label>
                        <input type="text"
                               name="donor_phone"
                               value="{{ old('donor_phone', auth()->user()?->profile?->phone_number ?? '') }}"
                               placeholder="081234567890"
                               class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-500">
                    </div>

                    <div class="flex items-center pt-6">
                        <label class="inline-flex items-center space-x-2 cursor-pointer">
                            <input type="checkbox"
                                   name="is_anonymous"
                                   value="1"
                                   x-model="isAnonymous"
                                   class="rounded text-brand-600 focus:ring-brand-500 w-4 h-4">
                            <span class="text-xs font-bold text-slate-700">Donasi sebagai Hamba Allah (Anonim)</span>
                        </label>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Doa atau Pesan Kebaikan (Opsional)</label>
                    <textarea name="donor_notes"
                              rows="2"
                              placeholder="Tuliskan doa atau pesan dukungan untuk penerima manfaat..."
                              class="w-full px-3.5 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-500"></textarea>
                </div>
            </div>

            <!-- Submit Action -->
            <div class="pt-2">
                <button type="submit"
                        class="w-full py-4 bg-brand-600 hover:bg-brand-700 text-white rounded-2xl text-base font-bold shadow-lg shadow-brand-600/25 transition-all flex items-center justify-center space-x-2">
                    <x-icon name="credit-card" class="w-5 h-5" />
                    <span>Lanjut ke Pembayaran Realtime</span>
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

