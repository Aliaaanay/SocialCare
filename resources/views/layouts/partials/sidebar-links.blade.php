@php
    $currentRoute = request()->path();
    $badges = $navBadges ?? [
        'pending_donations' => 0,
        'pending_applications' => 0,
        'donor_pending' => 0,
        'beneficiary_active' => 0,
    ];
@endphp

<div class="space-y-4">
    <!-- 1. MENU UTAMA -->
    <div>
        <div x-show="sidebarOpen || mobileSidebarOpen" class="px-3 mb-1">
            <p class="text-[10px] font-bold text-slate-500 uppercase tracking-wider">Utama</p>
        </div>
        <div class="space-y-1">
            @php
                $isDashboardActive = request()->is('dashboard*');
            @endphp
            <a href="/dashboard"
               title="Dashboard Ringkasan"
               class="flex items-center space-x-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all group {{ $isDashboardActive ? 'bg-brand-600 text-white shadow-sm font-semibold border-l-4 border-brand-300 pl-2.5' : 'text-slate-300 hover:bg-slate-800/80 hover:text-white border-l-4 border-transparent pl-2.5' }}">
                <x-icon name="layout-dashboard" class="w-5 h-5 shrink-0 {{ $isDashboardActive ? 'text-white' : 'text-slate-400 group-hover:text-white' }}" />
                <span x-show="sidebarOpen || mobileSidebarOpen" class="truncate">Dashboard</span>
            </a>
        </div>
    </div>

    <!-- 2. PORTAL DONATUR (Khusus Role Donatur / view_own) -->
    @can('donations.view_own')
        <div>
            <div x-show="sidebarOpen || mobileSidebarOpen" class="px-3 mb-1">
                <p class="text-[10px] font-bold text-slate-500 uppercase tracking-wider">Layanan Donatur</p>
            </div>
            <div class="space-y-1">
                @php
                    $isDonorDonationsActive = request()->is('donor/donations*');
                @endphp
                <a href="/donor/donations"
                   title="Riwayat Donasi Saya"
                   class="relative flex items-center space-x-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all group {{ $isDonorDonationsActive ? 'bg-brand-600 text-white shadow-sm font-semibold border-l-4 border-brand-300 pl-2.5' : 'text-slate-300 hover:bg-slate-800/80 hover:text-white border-l-4 border-transparent pl-2.5' }}">
                    <x-icon name="heart" class="w-5 h-5 shrink-0 {{ $isDonorDonationsActive ? 'text-white' : 'text-slate-400 group-hover:text-white' }}" />
                    <span x-show="sidebarOpen || mobileSidebarOpen" class="truncate flex-1">Riwayat Donasi</span>

                    @if ($badges['donor_pending'] > 0)
                        <span x-show="sidebarOpen || mobileSidebarOpen" class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-500/20 text-amber-300 border border-amber-500/30">
                            {{ $badges['donor_pending'] }}
                        </span>
                        <span x-show="!sidebarOpen && !mobileSidebarOpen" class="w-2 h-2 rounded-full bg-amber-400 absolute top-2 right-2 ring-2 ring-slate-900" title="{{ $badges['donor_pending'] }} Donasi Tertunda"></span>
                    @endif
                </a>

                @php
                    $isDonorProgramsActive = request()->is('programs*');
                @endphp
                <a href="/programs"
                   title="Jelajahi Program Kebaikan"
                   class="flex items-center space-x-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all group {{ $isDonorProgramsActive ? 'bg-brand-600 text-white shadow-sm font-semibold border-l-4 border-brand-300 pl-2.5' : 'text-slate-300 hover:bg-slate-800/80 hover:text-white border-l-4 border-transparent pl-2.5' }}">
                    <x-icon name="compass" class="w-5 h-5 shrink-0 {{ $isDonorProgramsActive ? 'text-white' : 'text-slate-400 group-hover:text-white' }}" />
                    <span x-show="sidebarOpen || mobileSidebarOpen" class="truncate">Jelajahi Program</span>
                </a>
            </div>
        </div>
    @endcan

    <!-- 3. PORTAL PENERIMA BANTUAN (Khusus Role Penerima Bantuan / Mustahik) -->
    @can('applications.view_own')
        <div>
            <div x-show="sidebarOpen || mobileSidebarOpen" class="px-3 mb-1">
                <p class="text-[10px] font-bold text-slate-500 uppercase tracking-wider">Portal Penerima</p>
            </div>
            <div class="space-y-1">
                @php
                    $isBenAppActive = request()->is('beneficiary/applications*');
                    $isApplyActive = request()->is('beneficiary/apply*');
                    $isProfileActive = request()->is('profile*');
                    $isComplaintsActive = request()->is('complaints*');
                @endphp
                <a href="/beneficiary/applications"
                   title="Dashboard & Permohonan Bantuan Saya"
                   class="relative flex items-center space-x-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all group {{ $isBenAppActive ? 'bg-brand-600 text-white shadow-sm font-semibold border-l-4 border-brand-300 pl-2.5' : 'text-slate-300 hover:bg-slate-800/80 hover:text-white border-l-4 border-transparent pl-2.5' }}">
                    <x-icon name="layout-dashboard" class="w-5 h-5 shrink-0 {{ $isBenAppActive ? 'text-white' : 'text-slate-400 group-hover:text-white' }}" />
                    <span x-show="sidebarOpen || mobileSidebarOpen" class="truncate flex-1">Pengajuan & Pelacakan</span>

                    @if ($badges['beneficiary_active'] > 0)
                        <span x-show="sidebarOpen || mobileSidebarOpen" class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-blue-500/20 text-blue-300 border border-blue-500/30">
                            {{ $badges['beneficiary_active'] }}
                        </span>
                        <span x-show="!sidebarOpen && !mobileSidebarOpen" class="w-2 h-2 rounded-full bg-blue-400 absolute top-2 right-2 ring-2 ring-slate-900" title="{{ $badges['beneficiary_active'] }} Pengajuan Diproses"></span>
                    @endif
                </a>

                @can('applications.apply')
                    <a href="/beneficiary/apply"
                       title="Ajukan Bantuan Baru"
                       class="flex items-center space-x-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all group {{ $isApplyActive ? 'bg-brand-600 text-white shadow-sm font-semibold border-l-4 border-brand-300 pl-2.5' : 'text-slate-300 hover:bg-slate-800/80 hover:text-white border-l-4 border-transparent pl-2.5' }}">
                        <x-icon name="plus-circle" class="w-5 h-5 shrink-0 {{ $isApplyActive ? 'text-white' : 'text-slate-400 group-hover:text-white' }}" />
                        <span x-show="sidebarOpen || mobileSidebarOpen" class="truncate">Ajukan Bantuan</span>
                    </a>
                @endcan

                <a href="/profile"
                   title="Profil & Dokumen Persyaratan"
                   class="flex items-center space-x-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all group {{ $isProfileActive ? 'bg-brand-600 text-white shadow-sm font-semibold border-l-4 border-brand-300 pl-2.5' : 'text-slate-300 hover:bg-slate-800/80 hover:text-white border-l-4 border-transparent pl-2.5' }}">
                    <x-icon name="user" class="w-5 h-5 shrink-0 {{ $isProfileActive ? 'text-white' : 'text-slate-400 group-hover:text-white' }}" />
                    <span x-show="sidebarOpen || mobileSidebarOpen" class="truncate">Profil & Dokumen</span>
                </a>

                <a href="/complaints"
                   title="Pengaduan & Aspirasi Layanan"
                   class="flex items-center space-x-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all group {{ $isComplaintsActive ? 'bg-brand-600 text-white shadow-sm font-semibold border-l-4 border-brand-300 pl-2.5' : 'text-slate-300 hover:bg-slate-800/80 hover:text-white border-l-4 border-transparent pl-2.5' }}">
                    <x-icon name="help-circle" class="w-5 h-5 shrink-0 {{ $isComplaintsActive ? 'text-white' : 'text-slate-400 group-hover:text-white' }}" />
                    <span x-show="sidebarOpen || mobileSidebarOpen" class="truncate">Pengaduan & Bantuan</span>
                </a>
            </div>
        </div>
    @endcan

    <!-- 4. PENGGALANGAN & DONASI -->
    @if (auth()->check() && (auth()->user()->can('programs.view') || auth()->user()->can('donations.view') || auth()->user()->can('donors.view')))
        <div>
            <div x-show="sidebarOpen || mobileSidebarOpen" class="px-3 mb-1">
                <p class="text-[10px] font-bold text-slate-500 uppercase tracking-wider">Penggalangan & Donasi</p>
            </div>
            <div class="space-y-1">
                @can('programs.view')
                    @php
                        $isProgramsActive = request()->is('admin/programs*');
                    @endphp
                    <a href="/admin/programs"
                       title="Program Penggalangan Donasi"
                       class="flex items-center space-x-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all group {{ $isProgramsActive ? 'bg-brand-600 text-white shadow-sm font-semibold border-l-4 border-brand-300 pl-2.5' : 'text-slate-300 hover:bg-slate-800/80 hover:text-white border-l-4 border-transparent pl-2.5' }}">
                        <x-icon name="layers" class="w-5 h-5 shrink-0 {{ $isProgramsActive ? 'text-white' : 'text-slate-400 group-hover:text-white' }}" />
                        <span x-show="sidebarOpen || mobileSidebarOpen" class="truncate">Program Donasi</span>
                    </a>
                @endcan

                @can('donors.view')
                    @php
                        $isDonorsActive = request()->is('admin/donors*');
                    @endphp
                    <a href="/admin/donors"
                       title="Database Donatur"
                       class="flex items-center space-x-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all group {{ $isDonorsActive ? 'bg-brand-600 text-white shadow-sm font-semibold border-l-4 border-brand-300 pl-2.5' : 'text-slate-300 hover:bg-slate-800/80 hover:text-white border-l-4 border-transparent pl-2.5' }}">
                        <x-icon name="heart-handshake" class="w-5 h-5 shrink-0 {{ $isDonorsActive ? 'text-white' : 'text-slate-400 group-hover:text-white' }}" />
                        <span x-show="sidebarOpen || mobileSidebarOpen" class="truncate">Donatur</span>
                    </a>
                @endcan

                @can('donations.view')
                    @php
                        $isDonationsMoneyActive = request()->is('admin/donations/money*') || request()->is('admin/donations') && !request()->is('admin/donations/goods*');
                    @endphp
                    <a href="/admin/donations/money"
                       title="Donasi Uang & Verifikasi Pembayaran"
                       class="relative flex items-center space-x-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all group {{ $isDonationsMoneyActive ? 'bg-brand-600 text-white shadow-sm font-semibold border-l-4 border-brand-300 pl-2.5' : 'text-slate-300 hover:bg-slate-800/80 hover:text-white border-l-4 border-transparent pl-2.5' }}">
                        <x-icon name="banknote" class="w-5 h-5 shrink-0 {{ $isDonationsMoneyActive ? 'text-white' : 'text-slate-400 group-hover:text-white' }}" />
                        <span x-show="sidebarOpen || mobileSidebarOpen" class="truncate flex-1">Donasi Uang</span>

                        @if ($badges['pending_donations'] > 0)
                            <span x-show="sidebarOpen || mobileSidebarOpen" class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-500/20 text-amber-300 border border-amber-500/30 animate-pulse">
                                {{ $badges['pending_donations'] }}
                            </span>
                            <span x-show="!sidebarOpen && !mobileSidebarOpen" class="w-2.5 h-2.5 rounded-full bg-amber-400 absolute top-2 right-2 ring-2 ring-slate-900 animate-pulse" title="{{ $badges['pending_donations'] }} Verifikasi Tertunda"></span>
                        @endif
                    </a>

                    @php
                        $isDonationsGoodsActive = request()->is('admin/donations/goods*');
                    @endphp
                    <a href="/admin/donations/goods"
                       title="Donasi Logistik & Barang Gudang"
                       class="flex items-center space-x-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all group {{ $isDonationsGoodsActive ? 'bg-brand-600 text-white shadow-sm font-semibold border-l-4 border-brand-300 pl-2.5' : 'text-slate-300 hover:bg-slate-800/80 hover:text-white border-l-4 border-transparent pl-2.5' }}">
                        <x-icon name="package" class="w-5 h-5 shrink-0 {{ $isDonationsGoodsActive ? 'text-white' : 'text-slate-400 group-hover:text-white' }}" />
                        <span x-show="sidebarOpen || mobileSidebarOpen" class="truncate">Donasi Barang</span>
                    </a>
                @endcan
            </div>
        </div>
    @endif

    <!-- 5. BANTUAN SOSIAL & MUSTAHIK -->
    @if (auth()->check() && (auth()->user()->can('beneficiaries.view') || auth()->user()->can('applications.view') || auth()->user()->can('distributions.view')))
        <div>
            <div x-show="sidebarOpen || mobileSidebarOpen" class="px-3 mb-1">
                <p class="text-[10px] font-bold text-slate-500 uppercase tracking-wider">Bantuan Sosial</p>
            </div>
            <div class="space-y-1">
                @can('beneficiaries.view')
                    @php
                        $isBeneficiariesActive = request()->is('admin/beneficiaries*');
                    @endphp
                    <a href="/admin/beneficiaries"
                       title="Data Mustahik & Penerima Manfaat"
                       class="flex items-center space-x-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all group {{ $isBeneficiariesActive ? 'bg-brand-600 text-white shadow-sm font-semibold border-l-4 border-brand-300 pl-2.5' : 'text-slate-300 hover:bg-slate-800/80 hover:text-white border-l-4 border-transparent pl-2.5' }}">
                        <x-icon name="users" class="w-5 h-5 shrink-0 {{ $isBeneficiariesActive ? 'text-white' : 'text-slate-400 group-hover:text-white' }}" />
                        <span x-show="sidebarOpen || mobileSidebarOpen" class="truncate">Penerima Bantuan</span>
                    </a>
                @endcan

                @can('applications.view')
                    @php
                        $isApplicationsActive = request()->is('admin/applications*');
                    @endphp
                    <a href="/admin/applications"
                       title="Pengajuan Permohonan Bantuan"
                       class="relative flex items-center space-x-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all group {{ $isApplicationsActive ? 'bg-brand-600 text-white shadow-sm font-semibold border-l-4 border-brand-300 pl-2.5' : 'text-slate-300 hover:bg-slate-800/80 hover:text-white border-l-4 border-transparent pl-2.5' }}">
                        <x-icon name="clipboard-check" class="w-5 h-5 shrink-0 {{ $isApplicationsActive ? 'text-white' : 'text-slate-400 group-hover:text-white' }}" />
                        <span x-show="sidebarOpen || mobileSidebarOpen" class="truncate flex-1">Pengajuan Bantuan</span>

                        @if ($badges['pending_applications'] > 0)
                            <span x-show="sidebarOpen || mobileSidebarOpen" class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-rose-500/20 text-rose-300 border border-rose-500/30">
                                {{ $badges['pending_applications'] }}
                            </span>
                            <span x-show="!sidebarOpen && !mobileSidebarOpen" class="w-2.5 h-2.5 rounded-full bg-rose-400 absolute top-2 right-2 ring-2 ring-slate-900" title="{{ $badges['pending_applications'] }} Pengajuan Perlu Ditinjau"></span>
                        @endif
                    </a>
                @endcan

                @if (auth()->check() && (auth()->user()->can('surveys.conduct') || auth()->user()->can('assessments.evaluate') || auth()->user()->can('applications.view') || auth()->user()->isSuperAdmin()))
                    @php
                        $isSurveysActive = request()->is('admin/surveys*');
                    @endphp
                    <a href="/admin/surveys"
                       title="Survei Lapangan & Penilaian Kelayakan"
                       class="flex items-center space-x-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all group {{ $isSurveysActive ? 'bg-brand-600 text-white shadow-sm font-semibold border-l-4 border-brand-300 pl-2.5' : 'text-slate-300 hover:bg-slate-800/80 hover:text-white border-l-4 border-transparent pl-2.5' }}">
                        <x-icon name="map-pin" class="w-5 h-5 shrink-0 {{ $isSurveysActive ? 'text-white' : 'text-slate-400 group-hover:text-white' }}" />
                        <span x-show="sidebarOpen || mobileSidebarOpen" class="truncate">Survei & Penilaian</span>
                    </a>
                @endif

                @can('distributions.view')
                    @php
                        $isDistributionsActive = request()->is('admin/distributions*');
                    @endphp
                    <a href="/admin/distributions"
                       title="Penyaluran & Distribusi Logistik Lapangan"
                       class="flex items-center space-x-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all group {{ $isDistributionsActive ? 'bg-brand-600 text-white shadow-sm font-semibold border-l-4 border-brand-300 pl-2.5' : 'text-slate-300 hover:bg-slate-800/80 hover:text-white border-l-4 border-transparent pl-2.5' }}">
                        <x-icon name="truck" class="w-5 h-5 shrink-0 {{ $isDistributionsActive ? 'text-white' : 'text-slate-400 group-hover:text-white' }}" />
                        <span x-show="sidebarOpen || mobileSidebarOpen" class="truncate">Penyaluran Bantuan</span>
                    </a>
                @endcan

                @if (auth()->check() && (auth()->user()->can('applications.review') || auth()->user()->can('organizations.manage') || auth()->user()->can('audit.view') || auth()->user()->isSuperAdmin()))
                    @php
                        $isComplaintsActive = request()->is('admin/complaints*');
                    @endphp
                    <a href="/admin/complaints"
                       title="Layanan Pengaduan & Aspirasi Publik"
                       class="flex items-center space-x-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all group {{ $isComplaintsActive ? 'bg-brand-600 text-white shadow-sm font-semibold border-l-4 border-brand-300 pl-2.5' : 'text-slate-300 hover:bg-slate-800/80 hover:text-white border-l-4 border-transparent pl-2.5' }}">
                        <x-icon name="message-square" class="w-5 h-5 shrink-0 {{ $isComplaintsActive ? 'text-white' : 'text-slate-400 group-hover:text-white' }}" />
                        <span x-show="sidebarOpen || mobileSidebarOpen" class="truncate">Aspirasi & Pengaduan</span>
                    </a>
                @endif
            </div>
        </div>
    @endif

    <!-- 6. KEUANGAN & AUDIT -->
    @if (auth()->check() && (auth()->user()->can('finance.view') || auth()->user()->can('reports.view') || auth()->user()->can('audit.view')))
        <div>
            <div x-show="sidebarOpen || mobileSidebarOpen" class="px-3 mb-1">
                <p class="text-[10px] font-bold text-slate-500 uppercase tracking-wider">Keuangan & Audit</p>
            </div>
            <div class="space-y-1">
                @can('finance.view')
                    @php
                        $isFinanceActive = request()->is('admin/finances*') || request()->is('admin/finance');
                    @endphp
                    <a href="/admin/finances"
                       title="Ringkasan Keuangan & Alokasi Dana"
                       class="flex items-center space-x-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all group {{ $isFinanceActive ? 'bg-brand-600 text-white shadow-sm font-semibold border-l-4 border-brand-300 pl-2.5' : 'text-slate-300 hover:bg-slate-800/80 hover:text-white border-l-4 border-transparent pl-2.5' }}">
                        <x-icon name="wallet" class="w-5 h-5 shrink-0 {{ $isFinanceActive ? 'text-white' : 'text-slate-400 group-hover:text-white' }}" />
                        <span x-show="sidebarOpen || mobileSidebarOpen" class="truncate">Keuangan & Kas</span>
                    </a>

                    @php
                        $isExpensesActive = request()->is('admin/expenses*');
                    @endphp
                    <a href="/admin/expenses"
                       title="Buku Kas & Pengeluaran Operasional"
                       class="flex items-center space-x-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all group {{ $isExpensesActive ? 'bg-brand-600 text-white shadow-sm font-semibold border-l-4 border-brand-300 pl-2.5' : 'text-slate-300 hover:bg-slate-800/80 hover:text-white border-l-4 border-transparent pl-2.5' }}">
                        <x-icon name="receipt" class="w-5 h-5 shrink-0 {{ $isExpensesActive ? 'text-white' : 'text-slate-400 group-hover:text-white' }}" />
                        <span x-show="sidebarOpen || mobileSidebarOpen" class="truncate">Pengeluaran & Beban</span>
                    </a>
                @endcan

                @can('reports.view')
                    @php
                        $isReportsActive = request()->is('admin/reports*');
                    @endphp
                    <a href="/admin/reports"
                       title="Laporan Akuntabilitas & Transparansi"
                       class="flex items-center space-x-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all group {{ $isReportsActive ? 'bg-brand-600 text-white shadow-sm font-semibold border-l-4 border-brand-300 pl-2.5' : 'text-slate-300 hover:bg-slate-800/80 hover:text-white border-l-4 border-transparent pl-2.5' }}">
                        <x-icon name="bar-chart-3" class="w-5 h-5 shrink-0 {{ $isReportsActive ? 'text-white' : 'text-slate-400 group-hover:text-white' }}" />
                        <span x-show="sidebarOpen || mobileSidebarOpen" class="truncate">Laporan Akuntabilitas</span>
                    </a>
                @endcan

                @can('audit.view')
                    @php
                        $isAuditActive = request()->is('admin/audit-logs*');
                    @endphp
                    <a href="/admin/audit-logs"
                       title="Rekaman Audit Trail Aktivitas"
                       class="flex items-center space-x-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all group {{ $isAuditActive ? 'bg-brand-600 text-white shadow-sm font-semibold border-l-4 border-brand-300 pl-2.5' : 'text-slate-300 hover:bg-slate-800/80 hover:text-white border-l-4 border-transparent pl-2.5' }}">
                        <x-icon name="file-text" class="w-5 h-5 shrink-0 {{ $isAuditActive ? 'text-white' : 'text-slate-400 group-hover:text-white' }}" />
                        <span x-show="sidebarOpen || mobileSidebarOpen" class="truncate">Audit Trail</span>
                    </a>
                @endcan
            </div>
        </div>
    @endif

    <!-- 7. ADMINISTRASI SISTEM & PENGATURAN -->
    @if (auth()->check() && (auth()->user()->can('organizations.view') || auth()->user()->can('users.view') || auth()->user()->can('roles.manage')))
        <div>
            <div x-show="sidebarOpen || mobileSidebarOpen" class="px-3 mb-1">
                <p class="text-[10px] font-bold text-slate-500 uppercase tracking-wider">Administrasi</p>
            </div>
            <div class="space-y-1">
                @can('organizations.view')
                    @php
                        $isOrgActive = request()->is('admin/organizations*');
                    @endphp
                    <a href="/admin/organizations"
                       title="Profil & Konfigurasi Organisasi"
                       class="flex items-center space-x-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all group {{ $isOrgActive ? 'bg-brand-600 text-white shadow-sm font-semibold border-l-4 border-brand-300 pl-2.5' : 'text-slate-300 hover:bg-slate-800/80 hover:text-white border-l-4 border-transparent pl-2.5' }}">
                        <x-icon name="building-2" class="w-5 h-5 shrink-0 {{ $isOrgActive ? 'text-white' : 'text-slate-400 group-hover:text-white' }}" />
                        <span x-show="sidebarOpen || mobileSidebarOpen" class="truncate">Organisasi</span>
                    </a>
                @endcan

                @can('users.view')
                    @php
                        $isUsersActive = request()->is('admin/users*');
                    @endphp
                    <a href="/admin/users"
                       title="Manajemen Pengguna & Staf"
                       class="flex items-center space-x-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all group {{ $isUsersActive ? 'bg-brand-600 text-white shadow-sm font-semibold border-l-4 border-brand-300 pl-2.5' : 'text-slate-300 hover:bg-slate-800/80 hover:text-white border-l-4 border-transparent pl-2.5' }}">
                        <x-icon name="user-check" class="w-5 h-5 shrink-0 {{ $isUsersActive ? 'text-white' : 'text-slate-400 group-hover:text-white' }}" />
                        <span x-show="sidebarOpen || mobileSidebarOpen" class="truncate">Pengguna & Staf</span>
                    </a>
                @endcan

                @can('roles.manage')
                    @php
                        $isRolesActive = request()->is('admin/roles*');
                    @endphp
                    <a href="/admin/roles"
                       title="Hak Akses Role & Permissions"
                       class="flex items-center space-x-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all group {{ $isRolesActive ? 'bg-brand-600 text-white shadow-sm font-semibold border-l-4 border-brand-300 pl-2.5' : 'text-slate-300 hover:bg-slate-800/80 hover:text-white border-l-4 border-transparent pl-2.5' }}">
                        <x-icon name="shield" class="w-5 h-5 shrink-0 {{ $isRolesActive ? 'text-white' : 'text-slate-400 group-hover:text-white' }}" />
                        <span x-show="sidebarOpen || mobileSidebarOpen" class="truncate">Role & Permissions</span>
                    </a>
                @endcan
            </div>
        </div>
    @endif
</div>
