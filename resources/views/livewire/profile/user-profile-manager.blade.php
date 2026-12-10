<div class="space-y-6">
    <!-- Flash Messages -->
    @if (session()->has('success'))
        <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 flex items-center justify-between text-xs font-bold shadow-xs">
            <div class="flex items-center space-x-2">
                <x-icon name="check-circle" class="w-4 h-4 text-emerald-600 shrink-0" />
                <span>{{ session('success') }}</span>
            </div>
            <button type="button" @click="$el.parentElement.remove()" class="text-emerald-500 hover:text-emerald-700">
                <x-icon name="x" class="w-4 h-4" />
            </button>
        </div>
    @endif

    <!-- Profile Overview Card Banner -->
    <div class="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-xs flex flex-col sm:flex-row sm:items-center justify-between gap-6">
        <div class="flex items-center space-x-4">
            <div class="relative group">
                @if ($currentAvatarUrl)
                    <img src="{{ $currentAvatarUrl }}" alt="{{ $user->name }}" class="w-16 h-16 rounded-2xl object-cover ring-4 ring-slate-100 shadow-md">
                @else
                    <div class="w-16 h-16 rounded-2xl bg-brand-600 text-white font-black text-2xl flex items-center justify-center shadow-md shadow-brand-500/20">
                        {{ strtoupper(substr($user->name, 0, 2)) }}
                    </div>
                @endif
                <span class="absolute -bottom-1 -right-1 w-4 h-4 rounded-full bg-emerald-500 ring-2 ring-white" title="Akun Aktif &amp; Terverifikasi"></span>
            </div>

            <div>
                <div class="flex flex-wrap items-center gap-2">
                    <h2 class="text-xl font-black text-slate-900">{{ $user->name }}</h2>
                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold bg-brand-50 text-brand-700 border border-brand-200">
                        Role: {{ $user->getRoleNames()->first() ?? 'Member' }}
                    </span>
                </div>
                <p class="text-xs text-slate-500 mt-0.5">{{ $user->email }} &bull; {{ $user->organization?->name ?? 'Pengguna Mandiri' }}</p>
                <p class="text-[11px] text-slate-400 mt-0.5">Bergabung sejak {{ $user->created_at?->translatedFormat('d F Y') }}</p>
            </div>
        </div>

        <!-- 3 Tab Switcher Buttons -->
        <div class="flex flex-wrap items-center gap-2 bg-slate-50 p-1.5 rounded-2xl border border-slate-200 shrink-0">
            <button type="button"
                    wire:click="setTab('profile')"
                    class="inline-flex items-center space-x-1.5 px-3.5 py-2 rounded-xl text-xs font-bold transition-all cursor-pointer {{ $activeTab === 'profile' ? 'bg-white text-slate-900 shadow-xs' : 'text-slate-600 hover:text-slate-900' }}">
                <x-icon name="user" class="w-4 h-4" />
                <span>Biodata</span>
            </button>

            <button type="button"
                    wire:click="setTab('security')"
                    class="inline-flex items-center space-x-1.5 px-3.5 py-2 rounded-xl text-xs font-bold transition-all cursor-pointer {{ $activeTab === 'security' ? 'bg-white text-slate-900 shadow-xs' : 'text-slate-600 hover:text-slate-900' }}">
                <x-icon name="shield-check" class="w-4 h-4" />
                <span>Keamanan</span>
            </button>

            <button type="button"
                    wire:click="setTab('preferences')"
                    class="inline-flex items-center space-x-1.5 px-3.5 py-2 rounded-xl text-xs font-bold transition-all cursor-pointer {{ $activeTab === 'preferences' ? 'bg-white text-slate-900 shadow-xs' : 'text-slate-600 hover:text-slate-900' }}">
                <x-icon name="sliders" class="w-4 h-4" />
                <span>Preferensi</span>
            </button>
        </div>
    </div>

    <!-- TAB 1: BIODATA & PROFIL PRIBADI -->
    @if ($activeTab === 'profile')
        <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/80 shadow-xs space-y-6">
            <div class="border-b border-slate-100 pb-4">
                <h3 class="text-sm font-bold text-slate-900 uppercase tracking-wider">Identitas Pribadi &amp; Profil Pengguna</h3>
                <p class="text-xs text-slate-500 mt-0.5">Informasi akun ini digunakan untuk identifikasi sistem dan korespondensi resmi.</p>
            </div>

            <form wire:submit.prevent="saveProfile" class="space-y-6">
                <!-- Avatar Upload Preview -->
                <div class="flex flex-col sm:flex-row sm:items-center space-y-3 sm:space-y-0 sm:space-x-6 pb-6 border-b border-slate-100">
                    <div class="shrink-0">
                        @if ($avatar)
                            <img src="{{ $avatar->temporaryUrl() }}" alt="Preview" class="w-20 h-20 rounded-2xl object-cover ring-4 ring-brand-100 shadow-md">
                        @elseif ($currentAvatarUrl)
                            <img src="{{ $currentAvatarUrl }}" alt="{{ $name }}" class="w-20 h-20 rounded-2xl object-cover ring-4 ring-slate-100 shadow-md">
                        @else
                            <div class="w-20 h-20 rounded-2xl bg-brand-600 text-white font-black text-2xl flex items-center justify-center shadow-md">
                                {{ strtoupper(substr($name, 0, 2)) }}
                            </div>
                        @endif
                    </div>
                    <div class="space-y-1">
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Foto Profil (Avatar)</label>
                        <input type="file"
                               wire:model="avatar"
                               accept="image/jpeg,image/png,image/jpg"
                               class="text-xs text-slate-500 file:mr-3 file:py-1.5 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-brand-50 file:text-brand-700 hover:file:bg-brand-100">
                        <span class="text-[11px] text-slate-400 block">Format: JPG atau PNG (Maks. 2MB).</span>
                        @error('avatar') <span class="text-[11px] text-rose-600 font-bold block">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <!-- Nama Lengkap -->
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">
                            Nama Lengkap <span class="text-rose-500">*</span>
                        </label>
                        <input type="text"
                               wire:model="name"
                               class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-medium text-slate-900 focus:outline-none focus:ring-2 focus:ring-brand-500">
                        @error('name') <span class="text-[11px] text-rose-600 font-bold mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <!-- Alamat Email -->
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">
                            Alamat Email <span class="text-rose-500">*</span>
                        </label>
                        <input type="email"
                               wire:model="email"
                               class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-medium text-slate-900 focus:outline-none focus:ring-2 focus:ring-brand-500">
                        @error('email') <span class="text-[11px] text-rose-600 font-bold mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <!-- Nomor Telepon / WhatsApp -->
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">
                            Nomor Telepon / WhatsApp
                        </label>
                        <input type="text"
                               wire:model="phone_number"
                               placeholder="Contoh: 081234567890"
                               class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-medium text-slate-900 focus:outline-none focus:ring-2 focus:ring-brand-500">
                        @error('phone_number') <span class="text-[11px] text-rose-600 font-bold mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <!-- NIK KTP -->
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">
                            Nomor Induk Kependudukan (NIK)
                        </label>
                        <input type="text"
                               maxlength="16"
                               wire:model="nik"
                               placeholder="16 Digit NIK KTP"
                               class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-mono font-medium text-slate-900 focus:outline-none focus:ring-2 focus:ring-brand-500">
                        @error('nik') <span class="text-[11px] text-rose-600 font-bold mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <!-- Jenis Kelamin -->
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">
                            Jenis Kelamin
                        </label>
                        <select wire:model="gender"
                                class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-medium text-slate-900 focus:outline-none focus:ring-2 focus:ring-brand-500">
                            <option value="">-- Pilih Jenis Kelamin --</option>
                            <option value="male">Laki-laki</option>
                            <option value="female">Perempuan</option>
                        </select>
                        @error('gender') <span class="text-[11px] text-rose-600 font-bold mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <!-- Tanggal Lahir -->
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">
                            Tanggal Lahir
                        </label>
                        <input type="date"
                               wire:model="birth_date"
                               class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-medium text-slate-900 focus:outline-none focus:ring-2 focus:ring-brand-500">
                        @error('birth_date') <span class="text-[11px] text-rose-600 font-bold mt-1 block">{{ $message }}</span> @enderror
                    </div>
                </div>

                <!-- Alamat Domisili -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">
                        Alamat Lengkap Domisili
                    </label>
                    <textarea rows="2"
                              wire:model="address"
                              placeholder="Nama jalan, nomor rumah, RT/RW, kelurahan, kecamatan..."
                              class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-900 focus:outline-none focus:ring-2 focus:ring-brand-500"></textarea>
                    @error('address') <span class="text-[11px] text-rose-600 font-bold mt-1 block">{{ $message }}</span> @enderror
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Kota / Kabupaten</label>
                        <input type="text" wire:model="city" placeholder="Contoh: Jakarta Selatan" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-900 focus:outline-none focus:ring-2 focus:ring-brand-500">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Provinsi</label>
                        <input type="text" wire:model="province" placeholder="Contoh: DKI Jakarta" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-900 focus:outline-none focus:ring-2 focus:ring-brand-500">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Kode Pos</label>
                        <input type="text" wire:model="postal_code" placeholder="12345" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-900 focus:outline-none focus:ring-2 focus:ring-brand-500">
                    </div>
                </div>

                <!-- Bio Singkat -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">
                        Bio Singkat / Catatan Diri
                    </label>
                    <textarea rows="2"
                              wire:model="bio"
                              placeholder="Ceritakan peran atau dedikasi Anda dalam program sosial..."
                              class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-900 focus:outline-none focus:ring-2 focus:ring-brand-500"></textarea>
                    @error('bio') <span class="text-[11px] text-rose-600 font-bold mt-1 block">{{ $message }}</span> @enderror
                </div>

                <!-- Action Button -->
                <div class="flex items-center justify-end pt-4 border-t border-slate-100">
                    <button type="submit"
                            wire:loading.attr="disabled"
                            class="px-6 py-2.5 bg-brand-600 hover:bg-brand-700 text-white text-xs font-bold rounded-xl shadow-md shadow-brand-500/20 transition-all cursor-pointer">
                        <span wire:loading.remove>Simpan Perubahan Biodata</span>
                        <span wire:loading>Menyimpan...</span>
                    </button>
                </div>
            </form>
        </div>
    @endif

    <!-- TAB 2: KEAMANAN & KATA SANDI -->
    @if ($activeTab === 'security')
        <div class="space-y-6">
            <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/80 shadow-xs space-y-6">
                <div class="border-b border-slate-100 pb-4">
                    <h3 class="text-sm font-bold text-slate-900 uppercase tracking-wider">Perbarui Kata Sandi Akun</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Gunakan kombinasi minimal 8 karakter dengan perpaduan huruf, angka, dan simbol untuk keamanan maksimal.</p>
                </div>

                <form wire:submit.prevent="savePassword" class="space-y-4 max-w-lg">
                    <!-- Kata Sandi Saat Ini -->
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">
                            Kata Sandi Saat Ini <span class="text-rose-500">*</span>
                        </label>
                        <input type="password"
                               wire:model="current_password"
                               placeholder="Masukkan kata sandi lama Anda"
                               class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-medium text-slate-900 focus:outline-none focus:ring-2 focus:ring-brand-500">
                        @error('current_password') <span class="text-[11px] text-rose-600 font-bold mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <!-- Kata Sandi Baru -->
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">
                            Kata Sandi Baru <span class="text-rose-500">*</span>
                        </label>
                        <input type="password"
                               wire:model="new_password"
                               placeholder="Minimal 8 karakter"
                               class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-medium text-slate-900 focus:outline-none focus:ring-2 focus:ring-brand-500">
                        @error('new_password') <span class="text-[11px] text-rose-600 font-bold mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <!-- Konfirmasi Kata Sandi Baru -->
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">
                            Konfirmasi Kata Sandi Baru <span class="text-rose-500">*</span>
                        </label>
                        <input type="password"
                               wire:model="new_password_confirmation"
                               placeholder="Ulangi kata sandi baru"
                               class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-medium text-slate-900 focus:outline-none focus:ring-2 focus:ring-brand-500">
                    </div>

                    <div class="pt-2">
                        <button type="submit"
                                wire:loading.attr="disabled"
                                class="px-5 py-2.5 bg-brand-600 hover:bg-brand-700 text-white text-xs font-bold rounded-xl shadow-md shadow-brand-500/20 transition-all cursor-pointer">
                            <span wire:loading.remove>Perbarui Kata Sandi</span>
                            <span wire:loading>Memproses...</span>
                        </button>
                    </div>
                </form>
            </div>

            <!-- Riwayat Sesi Login Akun -->
            <div class="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-xs space-y-4">
                <div class="flex items-center space-x-2 pb-3 border-b border-slate-100">
                    <x-icon name="clock" class="w-5 h-5 text-indigo-600" />
                    <h3 class="text-xs font-bold text-slate-900 uppercase tracking-wider">Riwayat Sesi Login Terakhir</h3>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs border-collapse">
                        <thead>
                            <tr class="bg-slate-50 text-slate-500 font-bold uppercase tracking-wider text-[10px] border-b border-slate-200">
                                <th class="py-2.5 px-4">Waktu</th>
                                <th class="py-2.5 px-4">Aktivitas</th>
                                <th class="py-2.5 px-4">Alamat IP</th>
                                <th class="py-2.5 px-4">Browser / Klien</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse ($loginHistory as $lh)
                                <tr>
                                    <td class="py-2.5 px-4 font-mono text-slate-600 whitespace-nowrap">{{ $lh->created_at?->format('d/m/Y H:i') }}</td>
                                    <td class="py-2.5 px-4 whitespace-nowrap">
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold uppercase {{ $lh->action === 'login' ? 'bg-emerald-50 text-emerald-800' : 'bg-slate-100 text-slate-700' }}">
                                            {{ $lh->action }}
                                        </span>
                                    </td>
                                    <td class="py-2.5 px-4 font-mono text-slate-700 whitespace-nowrap">{{ $lh->ip_address }}</td>
                                    <td class="py-2.5 px-4 text-slate-500 truncate max-w-xs">{{ Str::limit($lh->user_agent, 40) }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="py-6 text-center text-slate-400">Belum ada rekaman sesi login.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @endif

    <!-- TAB 3: PREFERENSI PRIVASI & NOTIFIKASI -->
    @if ($activeTab === 'preferences')
        <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/80 shadow-xs space-y-6">
            <div class="border-b border-slate-100 pb-4">
                <h3 class="text-sm font-bold text-slate-900 uppercase tracking-wider">Preferensi Akun &amp; Privasi Publik</h3>
                <p class="text-xs text-slate-500 mt-0.5">Atur opsi penyamaran identitas saat menyumbang dan saluran pemberitahuan email.</p>
            </div>

            <form wire:submit.prevent="savePreferences" class="space-y-6 max-w-xl">
                <!-- Anonymous Donation Default Preference -->
                <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 space-y-2">
                    <label class="flex items-start space-x-3 cursor-pointer">
                        <input type="checkbox"
                               wire:model="is_anonymous_default"
                               class="mt-1 w-4 h-4 text-brand-600 rounded border-slate-300 focus:ring-brand-500">
                        <div>
                            <span class="text-xs font-bold text-slate-900 block">Sembunyikan Nama Secara Default (Donasi Anonim)</span>
                            <span class="text-[11px] text-slate-500 leading-relaxed block mt-0.5">
                                Jika diaktifkan, nama Anda akan otomatis ditampilkan sebagai "Hamba Allah" pada papan donasi publik untuk setiap transaksi donasi baru.
                            </span>
                        </div>
                    </label>
                </div>

                <!-- Email Notifications Preferences -->
                <div class="space-y-3">
                    <span class="text-xs font-bold text-slate-700 uppercase tracking-wider block">Notifikasi Email Sistem</span>

                    <label class="flex items-center space-x-3 p-3 rounded-2xl border border-slate-100 hover:bg-slate-50 transition-colors cursor-pointer">
                        <input type="checkbox"
                               wire:model="notify_email_donation"
                               class="w-4 h-4 text-brand-600 rounded border-slate-300 focus:ring-brand-500">
                        <div>
                            <span class="text-xs font-semibold text-slate-900 block">Kirim Email Bukti &amp; Kwitansi Donasi</span>
                            <span class="text-[10px] text-slate-400">Menerima salinan digital kwitansi resmi sesaat setelah pembayaran donasi terverifikasi.</span>
                        </div>
                    </label>

                    <label class="flex items-center space-x-3 p-3 rounded-2xl border border-slate-100 hover:bg-slate-50 transition-colors cursor-pointer">
                        <input type="checkbox"
                               wire:model="notify_email_assistance"
                               class="w-4 h-4 text-brand-600 rounded border-slate-300 focus:ring-brand-500">
                        <div>
                            <span class="text-xs font-semibold text-slate-900 block">Kirim Email Status Penyaluran &amp; Bantuan</span>
                            <span class="text-[10px] text-slate-400">Menerima pembaruan ketika permohonan bantuan disetujui atau paket logistik diserahkan.</span>
                        </div>
                    </label>
                </div>

                <div class="pt-4 border-t border-slate-100">
                    <button type="submit"
                            wire:loading.attr="disabled"
                            class="px-5 py-2.5 bg-brand-600 hover:bg-brand-700 text-white text-xs font-bold rounded-xl shadow-md shadow-brand-500/20 transition-all cursor-pointer">
                        <span wire:loading.remove>Simpan Preferensi</span>
                        <span wire:loading>Menyimpan...</span>
                    </button>
                </div>
            </form>
        </div>
    @endif
</div>

