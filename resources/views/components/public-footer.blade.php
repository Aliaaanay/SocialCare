<footer class="bg-slate-900 text-slate-300 pt-16 pb-12 border-t border-slate-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-10 pb-12 border-b border-slate-800">
            <!-- Col 1: Brand & Identity (2 cols on lg) -->
            <div class="lg:col-span-2 space-y-4">
                <div class="flex items-center space-x-3">
                    <img src="{{ asset('icons/icon.svg') }}" alt="SocialCare" class="w-10 h-10 rounded-xl shadow-md">
                    <div class="flex flex-col">
                        <span class="text-xl font-extrabold text-white tracking-tight">Social<span class="text-brand-400">Care</span></span>
                        <span class="text-[9px] font-bold uppercase tracking-wider text-slate-400">Sistem Manajemen Donasi & Bantuan Sosial</span>
                    </div>
                </div>
                <p class="text-sm text-slate-400 leading-relaxed max-w-sm">
                    Platform SaaS manajemen donasi dan bantuan sosial berbasis data nyata. Memastikan setiap rupiah dan barang yang dititipkan donatur tersalurkan secara akuntabel, tepat sasaran, dan terdokumentasi rapi.
                </p>
                <div class="flex flex-col sm:flex-row gap-2.5 pt-1">
                    <div class="inline-flex items-center space-x-2 text-xs text-brand-400 font-medium bg-brand-950/60 border border-brand-800/60 rounded-xl px-3 py-2">
                        <x-icon name="shield-check" class="w-4 h-4 text-brand-400 shrink-0" />
                        <span>Audit Keuangan & Penyaluran Terbuka</span>
                    </div>
                    <div class="inline-flex items-center space-x-2 text-xs text-sky-400 font-medium bg-sky-950/60 border border-sky-800/60 rounded-xl px-3 py-2">
                        <x-icon name="database" class="w-4 h-4 text-sky-400 shrink-0" />
                        <span>MySQL Multi-Tenant Integrity</span>
                    </div>
                </div>
            </div>

            <!-- Col 2: Program Donasi -->
            <div>
                <h3 class="text-xs font-bold uppercase tracking-wider text-white mb-4">Program Unggulan</h3>
                <ul class="space-y-2.5 text-sm">
                    <li><a href="/programs" class="text-slate-400 hover:text-brand-400 transition-colors">Semua Program</a></li>
                    <li><a href="/programs?category=uang" class="text-slate-400 hover:text-brand-400 transition-colors">Donasi Uang Tunai</a></li>
                    <li><a href="/programs?category=barang" class="text-slate-400 hover:text-brand-400 transition-colors">Donasi Barang Logistik</a></li>
                    <li><a href="/programs?category=bencana" class="text-slate-400 hover:text-brand-400 transition-colors">Tanggap Bencana Darurat</a></li>
                    <li><a href="/programs?category=pendidikan" class="text-slate-400 hover:text-brand-400 transition-colors">Beasiswa Pendidikan</a></li>
                </ul>
            </div>

            <!-- Col 3: Akuntabilitas & Transparansi -->
            <div>
                <h3 class="text-xs font-bold uppercase tracking-wider text-white mb-4">Transparansi Publik</h3>
                <ul class="space-y-2.5 text-sm">
                    <li><a href="/transparency" class="text-slate-400 hover:text-brand-400 transition-colors">Laporan Arus Kas Publik</a></li>
                    <li><a href="/transparency#distributions" class="text-slate-400 hover:text-brand-400 transition-colors">Riwayat Penyaluran Bantuan</a></li>
                    <li><a href="/complaints" class="text-slate-400 hover:text-brand-400 transition-colors">Layanan Pengaduan & Aspirasi</a></li>
                    <li><a href="/complaints/track" class="text-slate-400 hover:text-brand-400 transition-colors">Lacak Status Aduan</a></li>
                    <li><a href="/about#governance" class="text-slate-400 hover:text-brand-400 transition-colors">Separation of Duties (SoD)</a></li>
                    <li><a href="/about#privacy" class="text-slate-400 hover:text-brand-400 transition-colors">Kebijakan Privasi & Masking NIK</a></li>
                    <li><a href="/about#sop" class="text-slate-400 hover:text-brand-400 transition-colors">SOP Survei & Verifikasi Mustahik</a></li>
                </ul>
            </div>

            <!-- Col 4: Kontak & Bantuan Operasional -->
            <div>
                <h3 class="text-xs font-bold uppercase tracking-wider text-white mb-4">Hubungi Kami</h3>
                <ul class="space-y-3 text-sm text-slate-400">
                    <li class="flex items-start space-x-2.5">
                        <x-icon name="map-pin" class="w-4 h-4 text-brand-400 mt-0.5 shrink-0" />
                        <span class="text-xs leading-relaxed">Gedung Pusat Yayasan Sosial, Jl. Kemanusiaan No. 88, Jakarta, Indonesia</span>
                    </li>
                    <li class="flex items-center space-x-2.5">
                        <x-icon name="mail" class="w-4 h-4 text-brand-400 shrink-0" />
                        <span class="text-xs">bantuan@socialcare.org</span>
                    </li>
                    <li class="flex items-center space-x-2.5">
                        <x-icon name="phone" class="w-4 h-4 text-brand-400 shrink-0" />
                        <span class="text-xs">+62 (021) 7890-1234</span>
                    </li>
                    <li class="flex items-center space-x-2.5">
                        <x-icon name="clock" class="w-4 h-4 text-brand-400 shrink-0" />
                        <span class="text-xs">Senin - Jumat: 08.00 - 17.00 WIB</span>
                    </li>
                </ul>
            </div>
        </div>

        <!-- Bottom Copyright & System Status -->
        <div class="pt-8 flex flex-col sm:flex-row items-center justify-between text-xs text-slate-500 space-y-4 sm:space-y-0">
            <p>&copy; {{ date('Y') }} SocialCare Platform. Hak cipta dilindungi undang-undang.</p>
            <div class="flex items-center space-x-4">
                <span class="inline-flex items-center space-x-1.5 text-slate-400">
                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                    <span>Database Engine: MySQL Terkoneksi</span>
                </span>
                <span class="text-slate-600">|</span>
                <span class="inline-flex items-center space-x-1 text-slate-400">
                    <x-icon name="smartphone" class="w-3.5 h-3.5 text-brand-400" />
                    <span>PWA Offline-Ready</span>
                </span>
            </div>
        </div>
    </div>
</footer>

