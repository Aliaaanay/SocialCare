<header class="sticky top-0 z-40 transition-all" x-data="{ mobileMenuOpen: false }">
    <!-- Top Announcement Strip -->
    <div class="bg-slate-900 text-slate-300 px-4 py-1.5 text-xs text-center border-b border-slate-800 flex items-center justify-center space-x-2">
        <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[10px] font-semibold bg-emerald-950 text-emerald-400 border border-emerald-800/60">
            Terbuka & Akuntabel
        </span>
        <span class="truncate">Seluruh dana dan barang donasi diaudit serta disalurkan langsung kepada penerima manfaat terverifikasi.</span>
    </div>

    <!-- Main Navigation Bar -->
    <div class="bg-white/95 backdrop-blur-md border-b border-slate-100 shadow-2xs">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-20">
                <!-- Brand Logo -->
                <a href="/" class="flex items-center space-x-3 group">
                    <img src="{{ asset('icons/icon.svg') }}" alt="SocialCare Logo" class="w-10 h-10 rounded-xl shadow-md group-hover:scale-105 transition-transform shrink-0">
                    <div class="flex flex-col">
                        <span class="text-xl font-extrabold tracking-tight text-slate-900 group-hover:text-brand-600 transition-colors">
                            Social<span class="text-brand-600">Care</span>
                        </span>
                        <span class="text-[9px] font-bold uppercase tracking-wider text-slate-400">
                            Donation & Social Assistance
                        </span>
                    </div>
                </a>

                <!-- Desktop Navigation Links -->
                <nav class="hidden md:flex items-center space-x-8 text-sm font-medium text-slate-600">
                    <a href="/"
                       class="hover:text-brand-600 transition-colors pb-1 {{ request()->is('/') ? 'text-brand-600 font-semibold border-b-2 border-brand-600' : '' }}">
                        Beranda
                    </a>
                    <a href="/programs"
                       class="hover:text-brand-600 transition-colors pb-1 {{ request()->is('programs*') ? 'text-brand-600 font-semibold border-b-2 border-brand-600' : '' }}">
                        Program Donasi
                    </a>
                    <a href="/transparency"
                       class="hover:text-brand-600 transition-colors pb-1 {{ request()->is('transparency*') ? 'text-brand-600 font-semibold border-b-2 border-brand-600' : '' }}">
                        Laporan Transparansi
                    </a>
                    <a href="/about"
                       class="hover:text-brand-600 transition-colors pb-1 {{ request()->is('about*') ? 'text-brand-600 font-semibold border-b-2 border-brand-600' : '' }}">
                        Tentang Kami
                    </a>
                    <a href="/contact"
                       class="hover:text-brand-600 transition-colors pb-1 {{ request()->is('contact*') ? 'text-brand-600 font-semibold border-b-2 border-brand-600' : '' }}">
                        Kontak
                    </a>
                    <a href="/complaints"
                       class="hover:text-brand-600 transition-colors pb-1 {{ request()->is('complaints*') ? 'text-brand-600 font-semibold border-b-2 border-brand-600' : '' }}">
                        Pengaduan
                    </a>
                </nav>

                <!-- Auth / Action Buttons -->
                <div class="hidden md:flex items-center space-x-3">
                    @auth
                        <a href="/dashboard" class="inline-flex items-center space-x-2 px-4 py-2 rounded-xl bg-brand-50 text-brand-700 hover:bg-brand-100 font-semibold text-xs border border-brand-200 transition-all shadow-2xs">
                            <x-icon name="layout-dashboard" class="w-4 h-4 text-brand-600" />
                            <span>Dashboard ({{ auth()->user()->getRoleNames()->first() ?? 'Member' }})</span>
                        </a>
                    @else
                        <a href="/login" class="px-3 py-2 text-sm font-medium text-slate-700 hover:text-brand-600 transition-colors">
                            Masuk
                        </a>
                        <a href="/register" class="px-3 py-2 text-sm font-semibold text-brand-600 hover:text-brand-700 transition-colors">
                            Daftar
                        </a>
                        <a href="/programs" class="inline-flex items-center space-x-2 px-5 py-2.5 rounded-xl bg-brand-600 text-white font-semibold text-sm shadow-md shadow-brand-500/20 hover:bg-brand-700 active:scale-95 transition-all">
                            <x-icon name="heart" class="w-4 h-4 fill-white" />
                            <span>Donasi Sekarang</span>
                        </a>
                    @endauth
                </div>

                <!-- Mobile Hamburger Toggle -->
                <div class="flex md:hidden items-center">
                    <button @click="mobileMenuOpen = !mobileMenuOpen"
                            type="button"
                            class="p-2 rounded-xl text-slate-600 hover:text-slate-900 hover:bg-slate-100 focus:outline-none focus:ring-2 focus:ring-brand-500 transition-colors">
                        <x-icon name="menu" class="w-6 h-6" x-show="!mobileMenuOpen" />
                        <x-icon name="x" class="w-6 h-6" x-show="mobileMenuOpen" style="display: none;" />
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Drawer Menu Dropdown -->
        <div x-show="mobileMenuOpen"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 -translate-y-3"
             x-transition:enter-end="opacity-100 translate-y-0"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100 translate-y-0"
             x-transition:leave-end="opacity-0 -translate-y-3"
             @keydown.escape.window="mobileMenuOpen = false"
             class="md:hidden border-b border-slate-200 bg-white px-4 pt-3 pb-6 space-y-2 shadow-xl"
             style="display: none;">
            <a href="/"
               @click="mobileMenuOpen = false"
               class="flex items-center space-x-3 px-3 py-2.5 rounded-xl text-sm font-medium {{ request()->is('/') ? 'bg-brand-50 text-brand-700 font-semibold' : 'text-slate-700 hover:bg-slate-50' }}">
                <x-icon name="home" class="w-4 h-4 text-brand-600" />
                <span>Beranda</span>
            </a>
            <a href="/programs"
               @click="mobileMenuOpen = false"
               class="flex items-center space-x-3 px-3 py-2.5 rounded-xl text-sm font-medium {{ request()->is('programs*') ? 'bg-brand-50 text-brand-700 font-semibold' : 'text-slate-700 hover:bg-slate-50' }}">
                <x-icon name="heart-handshake" class="w-4 h-4 text-brand-600" />
                <span>Program Donasi</span>
            </a>
            <a href="/transparency"
               @click="mobileMenuOpen = false"
               class="flex items-center space-x-3 px-3 py-2.5 rounded-xl text-sm font-medium {{ request()->is('transparency*') ? 'bg-brand-50 text-brand-700 font-semibold' : 'text-slate-700 hover:bg-slate-50' }}">
                <x-icon name="bar-chart-3" class="w-4 h-4 text-brand-600" />
                <span>Laporan Transparansi</span>
            </a>
            <a href="/about"
               @click="mobileMenuOpen = false"
               class="flex items-center space-x-3 px-3 py-2.5 rounded-xl text-sm font-medium {{ request()->is('about*') ? 'bg-brand-50 text-brand-700 font-semibold' : 'text-slate-700 hover:bg-slate-50' }}">
                <x-icon name="info" class="w-4 h-4 text-brand-600" />
                <span>Tentang Kami</span>
            </a>
            <a href="/contact"
               @click="mobileMenuOpen = false"
               class="flex items-center space-x-3 px-3 py-2.5 rounded-xl text-sm font-medium {{ request()->is('contact*') ? 'bg-brand-50 text-brand-700 font-semibold' : 'text-slate-700 hover:bg-slate-50' }}">
                <x-icon name="phone-call" class="w-4 h-4 text-brand-600" />
                <span>Kontak</span>
            </a>

            <div class="pt-4 border-t border-slate-100 flex flex-col space-y-2">
                @auth
                    <a href="/dashboard" class="w-full text-center py-2.5 rounded-xl bg-brand-600 text-white font-semibold text-sm shadow-sm">
                        Ke Dashboard ({{ auth()->user()->getRoleNames()->first() ?? 'Member' }})
                    </a>
                @else
                    <div class="grid grid-cols-2 gap-2">
                        <a href="/login" class="text-center py-2.5 rounded-xl border border-slate-200 text-slate-700 font-semibold text-sm hover:bg-slate-50">
                            Masuk
                        </a>
                        <a href="/register" class="text-center py-2.5 rounded-xl border border-brand-200 bg-brand-50 text-brand-700 font-semibold text-sm hover:bg-brand-100">
                            Daftar
                        </a>
                    </div>
                    <a href="/programs" class="w-full text-center py-2.5 rounded-xl bg-brand-600 text-white font-semibold text-sm shadow-md shadow-brand-500/20">
                        Donasi Sekarang
                    </a>
                @endauth
            </div>
        </div>
    </div>
</header>

