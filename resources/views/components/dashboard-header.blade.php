@props([
    'breadcrumbs' => [],
])

<header class="h-16 bg-white border-b border-slate-200 sticky top-0 z-20 flex items-center justify-between px-4 sm:px-6 lg:px-8 shadow-xs"
        x-data="{ notificationsOpen: false, userMenuOpen: false }">
    <!-- Left Section: Mobile Toggle & Breadcrumbs -->
    <div class="flex items-center space-x-3 min-w-0">
        <button @click="mobileSidebarOpen = true"
                type="button"
                class="lg:hidden p-2 rounded-xl text-slate-600 hover:text-slate-900 hover:bg-slate-100 focus:outline-none focus:ring-2 focus:ring-brand-500"
                aria-label="Buka Menu Sidebar">
            <x-icon name="menu" class="w-5 h-5" />
        </button>

        <div class="min-w-0">
            <x-breadcrumbs :links="$breadcrumbs" />
        </div>
    </div>

    <!-- Right Section: Tenant Badge, Website Link, Notification & Profile Menu -->
    <div class="flex items-center space-x-2.5 sm:space-x-4 shrink-0">
        <!-- Tenant Organization Badge -->
        @if (auth()->check() && auth()->user()->organization)
            <div class="hidden md:inline-flex items-center space-x-1.5 px-3 py-1 rounded-full text-xs font-medium bg-brand-50 text-brand-800 border border-brand-200" title="Tenant Organisasi Aktif">
                <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                <span class="truncate max-w-[150px] font-semibold">{{ auth()->user()->organization->name }}</span>
            </div>
        @else
            <div class="hidden md:inline-flex items-center space-x-1.5 px-3 py-1 rounded-full text-xs font-medium bg-slate-100 text-slate-700 border border-slate-200" title="Akses Platform SaaS Global">
                <span class="w-2 h-2 rounded-full bg-slate-400"></span>
                <span class="font-semibold">Platform Global</span>
            </div>
        @endif

        <!-- Quick Link to Public Website -->
        <a href="/" target="_blank" class="hidden sm:inline-flex items-center space-x-1.5 px-2.5 py-1.5 rounded-xl text-xs font-medium text-slate-600 hover:text-brand-600 hover:bg-slate-100 transition-colors" title="Lihat Website Publik">
            <x-icon name="external-link" class="w-3.5 h-3.5 text-slate-400" />
            <span>Web Publik</span>
        </a>

        <!-- Notification Bell Dropdown -->
        <div class="relative" @click.outside="notificationsOpen = false">
            @php
                $unreadCount = auth()->check() ? auth()->user()->unreadNotifications->count() : 0;
            @endphp

            <button @click="notificationsOpen = !notificationsOpen"
                    type="button"
                    class="p-2 rounded-xl text-slate-500 hover:text-slate-800 hover:bg-slate-100 relative transition-colors focus:outline-none focus:ring-2 focus:ring-brand-500"
                    title="Notifikasi Sistem">
                <x-icon name="bell" class="w-5 h-5" />
                @if ($unreadCount > 0)
                    <span class="absolute top-1.5 right-1.5 w-2 h-2 rounded-full bg-rose-500 ring-2 ring-white"></span>
                @endif
            </button>

            <!-- Notifications Panel -->
            <div x-show="notificationsOpen"
                 x-transition:enter="transition ease-out duration-150"
                 x-transition:enter-start="opacity-0 scale-95"
                 x-transition:enter-end="opacity-100 scale-100"
                 x-transition:leave="transition ease-in duration-100"
                 x-transition:leave-start="opacity-100 scale-100"
                 x-transition:leave-end="opacity-0 scale-95"
                 class="absolute right-0 mt-2 w-80 sm:w-96 bg-white rounded-2xl shadow-xl border border-slate-200/80 py-3 z-50"
                 style="display: none;">
                <div class="px-4 pb-2 border-b border-slate-100 flex items-center justify-between">
                    <h4 class="text-xs font-bold text-slate-900 uppercase tracking-wider">Notifikasi Sistem</h4>
                    <span class="text-[10px] font-semibold text-brand-600 bg-brand-50 px-2 py-0.5 rounded-full border border-brand-200">
                        {{ $unreadCount }} Baru
                    </span>
                </div>

                <div class="max-h-72 overflow-y-auto divide-y divide-slate-100 px-2 py-1 text-xs text-slate-600">
                    @if (auth()->check() && auth()->user()->notifications->isNotEmpty())
                        @foreach (auth()->user()->notifications->take(5) as $notification)
                            <div class="p-3 hover:bg-slate-50 rounded-xl transition-colors">
                                <p class="font-medium text-slate-800">{{ $notification->data['message'] ?? 'Pembaruan aktivitas sistem' }}</p>
                                <span class="text-[10px] text-slate-400 mt-1 block">{{ $notification->created_at->diffForHumans() }}</span>
                            </div>
                        @endforeach
                    @else
                        <div class="py-6 text-center text-slate-400">
                            <x-icon name="bell-off" class="w-6 h-6 mx-auto mb-1 text-slate-300" />
                            <p class="text-xs font-medium">Belum ada notifikasi baru</p>
                        </div>
                    @endif
                </div>

                <div class="pt-2 px-4 border-t border-slate-100 text-center">
                    <a href="/notifications" class="text-xs font-semibold text-brand-600 hover:text-brand-700 hover:underline">
                        Lihat Seluruh Notifikasi &rarr;
                    </a>
                </div>
            </div>
        </div>

        <!-- User Profile Dropdown Menu -->
        <div class="relative" @click.outside="userMenuOpen = false">
            <button @click="userMenuOpen = !userMenuOpen"
                    type="button"
                    class="flex items-center space-x-2.5 p-1.5 rounded-xl hover:bg-slate-100 transition-colors focus:outline-none focus:ring-2 focus:ring-brand-500">
                <div class="w-8 h-8 rounded-full bg-brand-600 text-white font-bold flex items-center justify-center text-xs shadow-xs">
                    {{ substr(auth()->user()->name ?? 'U', 0, 1) }}
                </div>
                <div class="hidden md:flex flex-col text-left">
                    <span class="text-xs font-bold text-slate-800 leading-tight truncate max-w-[120px]">
                        {{ auth()->user()->name ?? 'Pengguna' }}
                    </span>
                    <span class="text-[10px] font-medium text-brand-600 leading-tight truncate max-w-[120px]">
                        {{ auth()->user()->getRoleNames()->first() ?? 'Member' }}
                    </span>
                </div>
                <x-icon name="chevron-down" class="w-3.5 h-3.5 text-slate-400" />
            </button>

            <!-- Dropdown Menu Box -->
            <div x-show="userMenuOpen"
                 x-transition:enter="transition ease-out duration-150"
                 x-transition:enter-start="opacity-0 scale-95"
                 x-transition:enter-end="opacity-100 scale-100"
                 x-transition:leave="transition ease-in duration-100"
                 x-transition:leave-start="opacity-100 scale-100"
                 x-transition:leave-end="opacity-0 scale-95"
                 class="absolute right-0 mt-2 w-60 bg-white rounded-2xl shadow-xl border border-slate-200/80 py-2 z-50"
                 style="display: none;">
                <div class="px-4 py-2 border-b border-slate-100 space-y-1">
                    <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Login Terverifikasi</p>
                    <p class="text-sm font-bold text-slate-900 truncate">{{ auth()->user()->name ?? 'Pengguna' }}</p>
                    <p class="text-xs text-slate-500 truncate">{{ auth()->user()->email ?? '-' }}</p>
                    <span class="inline-block px-2 py-0.5 rounded text-[10px] font-semibold bg-brand-50 text-brand-700 border border-brand-200 mt-1">
                        Role: {{ auth()->user()->getRoleNames()->first() ?? 'Member' }}
                    </span>
                </div>

                <div class="py-1">
                    <a href="/profile" class="flex items-center space-x-2 px-4 py-2 text-xs font-medium text-slate-700 hover:bg-slate-50 hover:text-brand-600 transition-colors">
                        <x-icon name="user" class="w-4 h-4 text-slate-400" />
                        <span>Profil Saya</span>
                    </a>
                    <a href="/settings" class="flex items-center space-x-2 px-4 py-2 text-xs font-medium text-slate-700 hover:bg-slate-50 hover:text-brand-600 transition-colors">
                        <x-icon name="settings" class="w-4 h-4 text-slate-400" />
                        <span>Pengaturan Akun</span>
                    </a>
                </div>

                <div class="pt-1 border-t border-slate-100">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="w-full flex items-center space-x-2 px-4 py-2 text-xs font-semibold text-rose-600 hover:bg-rose-50 transition-colors text-left">
                            <x-icon name="log-out" class="w-4 h-4 text-rose-500" />
                            <span>Keluar (Logout)</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</header>

