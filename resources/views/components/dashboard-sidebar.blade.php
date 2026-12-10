<!-- Mobile Off-Canvas Sidebar Backdrop -->
<div x-show="mobileSidebarOpen"
     x-transition:enter="transition-opacity ease-linear duration-300"
     x-transition:enter-start="opacity-0"
     x-transition:enter-end="opacity-100"
     x-transition:leave="transition-opacity ease-linear duration-300"
     x-transition:leave-start="opacity-100"
     x-transition:leave-end="opacity-0"
     @click="mobileSidebarOpen = false"
     class="fixed inset-0 z-40 bg-slate-900/60 backdrop-blur-xs lg:hidden"
     style="display: none;"></div>

<!-- Mobile Off-Canvas Drawer Sidebar -->
<div x-show="mobileSidebarOpen"
     x-transition:enter="transition ease-in-out duration-300 transform"
     x-transition:enter-start="-translate-x-full"
     x-transition:enter-end="translate-x-0"
     x-transition:leave="transition ease-in-out duration-300 transform"
     x-transition:leave-start="translate-x-0"
     x-transition:leave-end="-translate-x-full"
     @keydown.escape.window="mobileSidebarOpen = false"
     class="fixed inset-y-0 left-0 z-50 w-72 bg-slate-900 text-slate-200 flex flex-col lg:hidden shadow-2xl"
     style="display: none;">
    <!-- Mobile Drawer Header -->
    <div class="h-16 flex items-center justify-between px-6 bg-slate-950/70 border-b border-slate-800">
        <a href="/dashboard" class="flex items-center space-x-3">
            <img src="{{ asset('icons/icon.svg') }}" alt="SocialCare" class="w-8 h-8 rounded-xl shadow-xs">
            <span class="text-lg font-bold text-white tracking-tight">Social<span class="text-brand-400">Care</span></span>
        </a>
        <button @click="mobileSidebarOpen = false" class="p-1.5 rounded-lg text-slate-400 hover:text-white hover:bg-slate-800 transition-colors">
            <x-icon name="x" class="w-5 h-5" />
        </button>
    </div>

    <!-- Mobile Drawer Navigation Items -->
    <div class="flex-1 overflow-y-auto px-4 py-4 space-y-1">
        @include('layouts.partials.sidebar-links')
    </div>

    <!-- Mobile Drawer User Context Footer -->
    <div class="p-4 bg-slate-950/70 border-t border-slate-800 flex items-center space-x-3">
        <div class="w-9 h-9 rounded-xl bg-brand-600 text-white font-bold flex items-center justify-center text-sm shadow-xs shrink-0">
            {{ substr(auth()->user()->name ?? 'U', 0, 1) }}
        </div>
        <div class="flex-1 min-w-0">
            <p class="text-sm font-semibold text-white truncate">{{ auth()->user()->name ?? 'Pengguna' }}</p>
            <p class="text-xs text-brand-400 truncate">{{ auth()->user()->getRoleNames()->first() ?? 'Member' }}</p>
        </div>
    </div>
</div>

<!-- Desktop Permanent Collapsible Sidebar -->
<aside :class="sidebarOpen ? 'w-64' : 'w-20'"
       class="hidden lg:flex flex-col bg-slate-900 text-slate-200 border-r border-slate-800 transition-all duration-300 ease-in-out shrink-0 sticky top-0 h-screen z-30">
    <!-- Desktop Header -->
    <div class="h-16 flex items-center justify-between px-5 bg-slate-950/70 border-b border-slate-800">
        <a href="/dashboard" class="flex items-center space-x-3 overflow-hidden group">
            <img src="{{ asset('icons/icon.svg') }}" alt="SocialCare" class="w-9 h-9 rounded-xl shrink-0 shadow-md group-hover:scale-105 transition-transform">
            <div x-show="sidebarOpen" x-transition class="flex flex-col">
                <span class="text-lg font-bold text-white tracking-tight leading-tight">Social<span class="text-brand-400">Care</span></span>
                <span class="text-[9px] font-bold text-slate-400 uppercase tracking-wider">Enterprise SaaS</span>
            </div>
        </a>
        <button @click="sidebarOpen = !sidebarOpen"
                class="p-1.5 rounded-lg text-slate-400 hover:text-white hover:bg-slate-800 transition-colors"
                title="Sembunyikan / Buka Sidebar">
            <x-icon name="chevrons-left" class="w-4 h-4 transition-transform duration-300" ::class="sidebarOpen ? '' : 'rotate-180'" />
        </button>
    </div>

    <!-- Desktop Navigation Items -->
    <div class="flex-1 overflow-y-auto px-3 py-4 space-y-1.5">
        @include('layouts.partials.sidebar-links')
    </div>

    <!-- Desktop Sidebar Tenant Context Footer -->
    <div class="p-3 bg-slate-950/70 border-t border-slate-800">
        <div x-show="sidebarOpen" class="px-3 py-2 rounded-xl bg-slate-800/60 border border-slate-700/50 text-xs">
            <div class="flex items-center space-x-2 text-slate-400">
                <x-icon name="building-2" class="w-4 h-4 text-brand-400 shrink-0" />
                <span class="font-semibold text-slate-200 truncate">
                    {{ auth()->user()->organization->name ?? 'Platform Global' }}
                </span>
            </div>
        </div>
        <div x-show="!sidebarOpen" class="flex justify-center text-slate-500 py-1" title="{{ auth()->user()->organization->name ?? 'Platform Global' }}">
            <x-icon name="building-2" class="w-4 h-4 text-brand-400" />
        </div>
    </div>
</aside>

