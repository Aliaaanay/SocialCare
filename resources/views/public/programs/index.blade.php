@extends('layouts.public')

@section('title', 'Katalog Program Kebaikan - SocialCare')

@section('content')
<div class="bg-slate-50 min-h-screen py-10 sm:py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
        <!-- Header & Search -->
        <div class="text-center max-w-3xl mx-auto space-y-4">
            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-brand-100 text-brand-800">
                Lembaga Terverifikasi & Akuntabel
            </span>
            <h1 class="text-3xl sm:text-4xl font-extrabold text-slate-900 tracking-tight">
                Pilih Program Donasi yang Ingin Anda Bantu
            </h1>
            <p class="text-slate-600 text-sm sm:text-base">
                Setiap rupiah yang Anda salurkan dipantau secara real-time, diaudit secara transparan, dan diserahkan langsung kepada penerima manfaat yang berhak.
            </p>

            <!-- Search Bar -->
            <form action="{{ route('public.programs') }}" method="GET" class="max-w-xl mx-auto flex items-center gap-2 pt-2">
                @if ($selectedCategory)
                    <input type="hidden" name="category" value="{{ $selectedCategory }}">
                @endif
                <div class="relative flex-1">
                    <x-icon name="search" class="w-5 h-5 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2" />
                    <input type="text"
                           name="q"
                           value="{{ $search }}"
                           placeholder="Cari program donasi, sembako, kesehatan..."
                           class="w-full pl-11 pr-4 py-3 bg-white border border-slate-200 rounded-2xl text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-brand-500 shadow-xs">
                </div>
                <button type="submit" class="px-5 py-3 bg-brand-600 hover:bg-brand-700 text-white rounded-2xl text-sm font-bold shadow-sm transition-colors">
                    Cari
                </button>
            </form>
        </div>

        <!-- Category Filters -->
        @if ($categories->isNotEmpty())
            <div class="flex items-center justify-center flex-wrap gap-2 pt-2">
                <a href="{{ route('public.programs', array_filter(['q' => $search])) }}"
                   class="px-4 py-2 rounded-xl text-xs font-bold transition-all {{ empty($selectedCategory) ? 'bg-brand-600 text-white shadow-xs' : 'bg-white text-slate-600 hover:bg-slate-100 border border-slate-200' }}">
                    Semua Kategori
                </a>
                @foreach ($categories as $cat)
                    <a href="{{ route('public.programs', array_filter(['category' => $cat->slug, 'q' => $search])) }}"
                       class="px-4 py-2 rounded-xl text-xs font-bold transition-all {{ $selectedCategory === $cat->slug ? 'bg-brand-600 text-white shadow-xs' : 'bg-white text-slate-600 hover:bg-slate-100 border border-slate-200' }}">
                        {{ $cat->name }} ({{ $cat->programs_count }})
                    </a>
                @endforeach
            </div>
        @endif

        <!-- Program Grid -->
        @if ($programs->isEmpty())
            <div class="bg-white rounded-3xl p-12 text-center max-w-md mx-auto border border-slate-200 shadow-xs">
                <x-icon name="layers" class="w-12 h-12 text-slate-300 mx-auto mb-3" />
                <h3 class="text-base font-bold text-slate-800">Tidak Ada Program Ditemukan</h3>
                <p class="text-xs text-slate-500 mt-1">Silakan coba kata kunci lain atau pilih kategori yang berbeda.</p>
                <a href="{{ route('public.programs') }}" class="inline-block mt-4 text-xs font-bold text-brand-600 hover:underline">
                    Reset Filter Pencarian
                </a>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 sm:gap-8">
                @foreach ($programs as $program)
                    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs hover:shadow-md transition-shadow overflow-hidden flex flex-col justify-between group">
                        <div>
                            <!-- Program Banner -->
                            <div class="relative h-48 bg-slate-100 overflow-hidden">
                                @if ($program->featured_image_url)
                                    <img src="{{ $program->featured_image_url }}" alt="{{ $program->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                                @else
                                    <div class="w-full h-full bg-gradient-to-br from-brand-600 to-teal-700 flex flex-col items-center justify-center text-white p-4 text-center">
                                        <x-icon name="heart" class="w-10 h-10 mb-2 opacity-80" />
                                        <span class="text-xs font-semibold uppercase tracking-wider opacity-90">{{ $program->category->name ?? 'Sosial' }}</span>
                                    </div>
                                @endif

                                <div class="absolute top-3 left-3 flex items-center space-x-1.5">
                                    @if ($program->category)
                                        <span class="px-2.5 py-1 rounded-lg text-[10px] font-bold bg-white/95 text-slate-800 shadow-xs">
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
                                <div class="flex items-center space-x-2 text-xs text-slate-500 font-medium">
                                    <x-icon name="building-2" class="w-3.5 h-3.5 text-brand-600 shrink-0" />
                                    <span class="truncate">{{ $program->organization->name ?? 'SocialCare Partner' }}</span>
                                </div>

                                <h3 class="text-base font-bold text-slate-900 leading-snug line-clamp-2 group-hover:text-brand-600 transition-colors">
                                    <a href="{{ route('public.programs.show', ['slug' => $program->slug]) }}">
                                        {{ $program->title }}
                                    </a>
                                </h3>

                                <p class="text-xs text-slate-500 leading-relaxed line-clamp-2">
                                    {{ $program->summary ?? strip_tags($program->description) }}
                                </p>

                                <!-- Progress Bar -->
                                <div class="space-y-1.5 pt-2">
                                    <div class="w-full bg-slate-100 rounded-full h-2 overflow-hidden">
                                        <div class="bg-brand-600 h-2 rounded-full transition-all" style="width: {{ min(100, $program->progress_percentage) }}%"></div>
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

                        <!-- Card Action -->
                        <div class="px-6 py-4 bg-slate-50 border-t border-slate-100 flex items-center justify-between">
                            <span class="text-xs text-slate-500">
                                @if ($program->days_remaining !== null)
                                    <strong class="text-slate-800">{{ $program->days_remaining }}</strong> hari lagi
                                @else
                                    <span class="text-brand-600 font-medium">Terbuka</span>
                                @endif
                            </span>

                            <a href="{{ route('public.donations.checkout', ['slug' => $program->slug]) }}"
                               class="inline-flex items-center space-x-1 px-4 py-2 bg-brand-600 hover:bg-brand-700 text-white rounded-xl text-xs font-bold shadow-xs transition-colors">
                                <x-icon name="heart" class="w-3.5 h-3.5" />
                                <span>Donasi Sekarang</span>
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="pt-6">
                {{ $programs->links() }}
            </div>
        @endif
    </div>
</div>
@endsection

