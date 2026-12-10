@extends('layouts.public')

@section('title', 'Layanan Pengaduan & Whistleblowing - SocialCare')

@section('content')
<div class="py-12 bg-slate-50 min-h-screen">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="text-center max-w-xl mx-auto mb-10">
            <span class="px-3 py-1 rounded-full text-xs font-bold bg-rose-100 text-rose-800">
                Pusat Pengaduan & Transparansi
            </span>
            <h1 class="text-3xl font-black text-slate-900 mt-3 tracking-tight">
                Layanan Pengaduan Masyarakat & Donatur
            </h1>
            <p class="text-slate-600 text-sm mt-2 leading-relaxed">
                Kami berkomitmen menjaga akuntabilitas, transparansi, dan integritas. Sampaikan laporan kendala donasi, keluhan pelayanan, atau dugaan penyalahgunaan bantuan sosial secara aman.
            </p>
            <div class="mt-4">
                <a href="{{ route('public.complaints.track') }}" class="text-xs font-bold text-brand-600 hover:text-brand-700 hover:underline">
                    Sudah punya nomor tiket? Klik di sini untuk melacak perkembangan aduan Anda &rarr;
                </a>
            </div>
        </div>

        <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xl overflow-hidden">
            <form action="{{ route('public.complaints.store') }}" method="POST" enctype="multipart/form-data" class="p-8 space-y-6">
                @csrf

                @if ($errors->any())
                    <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-xs font-medium space-y-1">
                        <strong class="font-bold">Mohon periksa kembali formulir Anda:</strong>
                        <ul class="list-disc list-inside">
                            @foreach ($errors->all() as $err)
                                <li>{{ $err }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <!-- Data Pelapor -->
                <div class="space-y-4">
                    <h3 class="text-sm font-bold text-slate-900 uppercase tracking-wider border-b border-slate-100 pb-2">
                        1. Data Pelapor
                    </h3>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Nama Lengkap <span class="text-rose-500">*</span></label>
                            <input type="text"
                                   name="reporter_name"
                                   value="{{ old('reporter_name', $user?->name) }}"
                                   required
                                   placeholder="Contoh: Ahmad Fauzi"
                                   class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-medium text-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-500">
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Email Aktif <span class="text-rose-500">*</span></label>
                            <input type="email"
                                   name="reporter_email"
                                   value="{{ old('reporter_email', $user?->email) }}"
                                   required
                                   placeholder="nama@email.com"
                                   class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-medium text-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-500">
                            <span class="text-[10px] text-slate-400 mt-1 block">Nomor tiket dan pembaruan hasil investigasi akan dikirim ke email ini.</span>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Nomor WhatsApp / HP (Opsional)</label>
                        <input type="tel"
                               name="reporter_phone"
                               value="{{ old('reporter_phone', $user?->profile?->phone_number) }}"
                               placeholder="08123456789"
                               class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-medium text-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-500">
                    </div>
                </div>

                <!-- Detail Pengaduan -->
                <div class="space-y-4">
                    <h3 class="text-sm font-bold text-slate-900 uppercase tracking-wider border-b border-slate-100 pb-2">
                        2. Uraian Pengaduan
                    </h3>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Kategori Laporan <span class="text-rose-500">*</span></label>
                            <select name="category" required class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-bold text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-500">
                                <option value="">-- Pilih Kategori --</option>
                                <option value="donation_issue" {{ old('category') === 'donation_issue' ? 'selected' : '' }}>Kendala Donasi & Pembayaran</option>
                                <option value="distribution_fraud" {{ old('category') === 'distribution_fraud' ? 'selected' : '' }}>Dugaan Penyelewengan / Salah Sasaran Bansos</option>
                                <option value="service_quality" {{ old('category') === 'service_quality' ? 'selected' : '' }}>Kualitas Pelayanan Petugas Sosial</option>
                                <option value="transparency" {{ old('category') === 'transparency' ? 'selected' : '' }}>Permintaan Transparansi / Laporan Keuangan</option>
                                <option value="technical" {{ old('category') === 'technical' ? 'selected' : '' }}>Kendala Teknis Website / Akun</option>
                                <option value="other" {{ old('category') === 'other' ? 'selected' : '' }}>Lainnya</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Lembaga / Yayasan Terkait</label>
                            <select name="organization_id" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-medium text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-500">
                                <option value="">Platform Global SocialCare</option>
                                @foreach ($organizations as $org)
                                    <option value="{{ $org->id }}" {{ old('organization_id') == $org->id ? 'selected' : '' }}>{{ $org->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Judul / Subjek Pengaduan <span class="text-rose-500">*</span></label>
                        <input type="text"
                               name="subject"
                               value="{{ old('subject') }}"
                               required
                               placeholder="Contoh: Bukti donasi QRIS belum terkonfirmasi otomatis"
                               class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-bold text-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-500">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Uraian Kronologi Kejadian <span class="text-rose-500">*</span></label>
                        <textarea name="description"
                                  rows="5"
                                  required
                                  placeholder="Jelaskan secara rinci tanggal kejadian, nomor referensi donasi atau kode pengajuan bantuan yang dimaksud, nama petugas (jika ada), dan permasalahan yang dihadapi..."
                                  class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-medium text-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-500 leading-relaxed">{{ old('description') }}</textarea>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Lampiran Berkas / Bukti Foto (Opsional)</label>
                        <input type="file"
                               name="attachment"
                               accept=".jpg,.jpeg,.png,.pdf"
                               class="w-full text-xs text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-slate-100 file:text-slate-700 hover:file:bg-slate-200">
                        <span class="text-[10px] text-slate-400 mt-1 block">Format diperbolehkan: JPG, PNG, atau PDF. Ukuran maksimal 5MB.</span>
                    </div>
                </div>

                <div class="pt-4 border-t border-slate-100 flex items-center justify-between">
                    <p class="text-[11px] text-slate-400">
                        Seluruh laporan ditangani secara independen dengan perlindungan data pelapor.
                    </p>
                    <button type="submit" class="px-6 py-3 rounded-2xl text-xs font-black text-white bg-brand-600 hover:bg-brand-700 shadow-md shadow-brand-600/25 transition-all">
                        Kirim Laporan Pengaduan &rarr;
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

