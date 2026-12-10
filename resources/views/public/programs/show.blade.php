@extends('layouts.public')

@section('title', $program->title . ' - SocialCare')

@section('content')
<div class="bg-slate-50 min-h-screen py-10 sm:py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
        <!-- Breadcrumbs -->
        <nav class="flex text-xs text-slate-500 space-x-2">
            <a href="{{ route('home') }}" class="hover:text-brand-600">Beranda</a>
            <span>/</span>
            <a href="{{ route('public.programs') }}" class="hover:text-brand-600">Program Donasi</a>
            <span>/</span>
            <span class="text-slate-900 font-bold truncate">{{ $program->title }}</span>
        </nav>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            <!-- Left Column: Media & Story -->
            <div class="lg:col-span-8 space-y-8">
                <!-- Program Hero Card -->
                <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs overflow-hidden">
                    <div class="relative h-72 sm:h-96 bg-slate-100 overflow-hidden">
                        @if ($program->featured_image_url)
                            <img src="{{ $program->featured_image_url }}" alt="{{ $program->title }}" class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full bg-gradient-to-br from-brand-600 to-teal-700 flex flex-col items-center justify-center text-white p-6 text-center">
                                <x-icon name="heart" class="w-16 h-16 mb-2 opacity-80" />
                                <span class="text-sm font-semibold uppercase tracking-wider opacity-90">{{ $program->category->name ?? 'Program Kebaikan' }}</span>
                            </div>
                        @endif

                        <div class="absolute top-4 left-4 flex items-center space-x-2">
                            @if ($program->category)
                                <span class="px-3 py-1 rounded-xl text-xs font-bold bg-white/95 text-slate-800 shadow-xs backdrop-blur-xs">
                                    {{ $program->category->name }}
                                </span>
                            @endif
                            @if ($program->is_urgent)
                                <span class="px-3 py-1 rounded-xl text-xs font-bold bg-rose-600 text-white shadow-xs">
                                    Mendesak
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="p-6 sm:p-8 space-y-6">
                        <!-- Organization -->
                        <div class="flex items-center space-x-3 p-3 bg-slate-50 border border-slate-200 rounded-2xl">
                            <div class="w-10 h-10 rounded-xl bg-brand-100 text-brand-700 flex items-center justify-center font-black">
                                <x-icon name="building-2" class="w-5 h-5" />
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-xs text-slate-400 font-medium">Lembaga Penyelenggara</p>
                                <p class="text-sm font-bold text-slate-900 truncate">{{ $program->organization->name }}</p>
                            </div>
                            <span class="inline-flex items-center space-x-1 text-[11px] font-bold text-emerald-700 bg-emerald-50 px-2.5 py-1 rounded-lg border border-emerald-200">
                                <x-icon name="check-circle" class="w-3.5 h-3.5" />
                                <span>Terverifikasi</span>
                            </span>
                        </div>

                        <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 leading-tight">
                            {{ $program->title }}
                        </h1>

                        <!-- Story Content -->
                        <div class="prose prose-slate max-w-none text-sm sm:text-base text-slate-700 leading-relaxed border-t border-slate-100 pt-6">
                            {!! nl2br(e($program->description)) !!}
                        </div>
                    </div>
                </div>

                <!-- Recent Donors Wall -->
                <div class="bg-white rounded-3xl border border-slate-200/80 p-6 sm:p-8 space-y-4 shadow-xs">
                    <div class="flex items-center justify-between">
                        <h3 class="text-base font-bold text-slate-900">Donasi Terkini</h3>
                        <span class="text-xs font-medium text-slate-500">Transparansi Real-Time</span>
                    </div>

                    @if ($recentDonations->isEmpty())
                        <p class="text-xs text-slate-400 italic">Jadilah orang pertama yang berdonasi untuk program kebaikan ini!</p>
                    @else
                        <div class="space-y-3">
                            @foreach ($recentDonations as $donation)
                                <div class="flex items-center justify-between p-3.5 rounded-2xl bg-slate-50 border border-slate-100">
                                    <div class="flex items-center space-x-3">
                                        <div class="w-9 h-9 rounded-xl bg-brand-50 text-brand-600 flex items-center justify-center font-bold text-xs">
                                            <x-icon name="user" class="w-4 h-4" />
                                        </div>
                                        <div>
                                            <p class="text-xs font-bold text-slate-800">
                                                {{ $donation->is_anonymous ? 'Hamba Allah' : $donation->donor_name }}
                                            </p>
                                            <p class="text-[10px] text-slate-400">
                                                {{ $donation->verified_at ? $donation->verified_at->diffForHumans() : 'Baru saja' }}
                                            </p>
                                        </div>
                                    </div>
                                    <div class="text-right">
                                        <span class="text-xs font-black text-slate-900">
                                            Rp {{ number_format($donation->payment?->nominal_amount ?? 0, 0, ',', '.') }}
                                        </span>
                                        <span class="block text-[9px] font-bold text-emerald-600 uppercase">Terverifikasi</span>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>

            <!-- Right Column: Donation Sticky Widget -->
            <div class="lg:col-span-4 sticky top-6 space-y-6">
                <div class="bg-white rounded-3xl border border-slate-200/80 shadow-md p-6 sm:p-8 space-y-6">
                    <div class="space-y-2">
                        <span class="text-xs text-slate-400 font-bold uppercase tracking-wider">Dana Terkumpul</span>
                        <div class="flex items-baseline space-x-2">
                            <span class="text-3xl font-black text-brand-600 tracking-tight">
                                Rp {{ number_format($program->collected_amount, 0, ',', '.') }}
                            </span>
                        </div>
                        <div class="flex items-center justify-between text-xs text-slate-500 pt-1">
                            <span>Target: Rp {{ number_format($program->target_amount, 0, ',', '.') }}</span>
                            <span class="font-bold text-slate-800">{{ number_format($program->progress_percentage, 1) }}%</span>
                        </div>
                        <div class="w-full bg-slate-100 rounded-full h-3 overflow-hidden mt-2">
                            <div class="bg-brand-600 h-3 rounded-full transition-all" style="width: {{ min(100, $program->progress_percentage) }}%"></div>
                        </div>
                    </div>

                    <!-- Meta information -->
                    <div class="grid grid-cols-2 gap-3 py-3 border-y border-slate-100 text-xs">
                        <div class="text-center p-2.5 rounded-xl bg-slate-50">
                            <span class="text-slate-400 block text-[10px]">Sisa Waktu</span>
                            <strong class="text-slate-800 text-sm">
                                {{ $program->days_remaining !== null ? $program->days_remaining . ' Hari' : 'Terbuka' }}
                            </strong>
                        </div>
                        <div class="text-center p-2.5 rounded-xl bg-slate-50">
                            <span class="text-slate-400 block text-[10px]">Metode Pembayaran</span>
                            <strong class="text-slate-800 text-sm">QRIS, VA, E-Wallet</strong>
                        </div>
                    </div>

                    <!-- CTA Button -->
                    <a href="{{ route('public.donations.checkout', ['slug' => $program->slug]) }}"
                       class="w-full inline-flex items-center justify-center space-x-2 py-4 bg-brand-600 hover:bg-brand-700 text-white rounded-2xl text-base font-bold shadow-lg shadow-brand-600/30 transition-all hover:scale-[1.02]">
                        <x-icon name="heart" class="w-5 h-5 fill-white" />
                        <span>Donasi Sekarang</span>
                    </a>

                    <!-- Security & Trust note -->
                    <div class="space-y-2 pt-2 text-xs text-slate-500">
                        <div class="flex items-center space-x-2">
                            <x-icon name="shield-check" class="w-4 h-4 text-emerald-600 shrink-0" />
                            <span>Pembayaran Instan Otomatis (Realtime)</span>
                        </div>
                        <div class="flex items-center space-x-2">
                            <x-icon name="file-text" class="w-4 h-4 text-emerald-600 shrink-0" />
                            <span>Kwitansi Donasi Resmi Otomatis Diterbitkan</span>
                        </div>
                        <div class="flex items-center space-x-2">
                            <x-icon name="lock" class="w-4 h-4 text-emerald-600 shrink-0" />
                            <span>Tersedia Pilihan Donasi Anonim (Hamba Allah)</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

