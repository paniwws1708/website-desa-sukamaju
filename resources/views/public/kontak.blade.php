@extends('layouts.public')

@section('title', 'Kontak Desa - ' . ($setting->nama_desa ?? 'Website Desa'))

@section('content')
    <x-page-header
        badge="Layanan Masyarakat"
        title="Hubungi Pemerintah Desa"
        subtitle="Saluran informasi resmi, layanan surat-menyurat, serta pengaduan dan aspirasi warga."
    />

    <section class="relative z-10 mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8" style="margin-top: -44px; padding-top: 0;">
        <div class="grid gap-8 lg:grid-cols-12">
            {{-- Kartu Kontak Langsung --}}
            <div class="lg:col-span-5 space-y-5">
                <div class="rounded-3xl border border-emerald-900/10 bg-white p-6 shadow-sm">
                    <span class="section-badge">Saluran Resmi</span>
                    <h2 class="mt-3 text-xl font-extrabold text-desa-green-dark">Kontak Langsung</h2>

                    <div class="mt-5 space-y-4 text-sm">
                        <div class="rounded-2xl bg-desa-green-light p-4">
                            <p class="text-xs font-bold uppercase tracking-wider text-desa-green-dark">WhatsApp Pelayanan</p>
                            <p class="mt-1 font-bold text-slate-800">{{ $setting->whatsapp ?? '-' }}</p>
                            @if($waUrl)
                                <a href="{{ $waUrl }}" target="_blank" rel="noopener noreferrer" class="btn-primary mt-3 w-full py-2.5 text-xs">
                                    <x-whatsapp-icon class="h-4 w-4" />
                                    Chat WhatsApp Resmi
                                </a>
                            @endif
                        </div>

                        <div class="rounded-2xl bg-blue-50 p-4">
                            <p class="text-xs font-bold uppercase tracking-wider text-desa-blue-dark">Email Resmi</p>
                            @if($setting?->email)
                                <a href="mailto:{{ $setting->email }}" class="mt-1 block break-all font-bold text-desa-blue hover:underline">
                                    {{ $setting->email }}
                                </a>
                            @else
                                <p class="mt-1 text-slate-600">-</p>
                            @endif
                        </div>

                        <div class="rounded-2xl border border-slate-200 p-4">
                            <p class="text-xs font-bold uppercase tracking-wider text-slate-500">Alamat &amp; Jam Layanan</p>
                            <p class="mt-1 text-slate-700">{{ $setting->alamat ?? '-' }}</p>
                            <p class="mt-2 font-semibold text-desa-green-dark">{{ $setting->jam_layanan ?? '-' }}</p>
                            @if($mapUrl)
                                <a href="{{ $mapUrl }}" target="_blank" rel="noopener noreferrer" class="mt-3 inline-block text-xs font-bold text-desa-blue hover:underline">
                                    Buka di Google Maps &rarr;
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            {{-- Formulir Pesan Tervalidasi -> Siap Kirim WhatsApp --}}
            <div class="lg:col-span-7 rounded-3xl border border-emerald-900/10 bg-white p-6 shadow-sm sm:p-8">
                <span class="section-badge">Pesan Cepat</span>
                <h2 class="mt-3 text-2xl font-extrabold text-desa-green-dark">Kirim Pesan atau Pertanyaan</h2>
                <p class="mt-2 text-sm text-slate-600">
                    Isi formulir singkat di bawah ini untuk menyiapkan pesan terstruktur ke WhatsApp resmi layanan desa.
                </p>

                @if(session('contact_success'))
                    <div class="mt-5 rounded-2xl border border-emerald-300 bg-desa-green-light p-4 text-sm text-desa-green-dark">
                        <p class="font-bold">{{ session('contact_success') }}</p>
                        @if(session('wa_ready_url'))
                            <a href="{{ session('wa_ready_url') }}" target="_blank" rel="noopener noreferrer" class="btn-primary mt-3">
                                <x-whatsapp-icon class="h-5 w-5" />
                                Buka &amp; Kirim di WhatsApp Sekarang
                            </a>
                        @endif
                    </div>
                @endif

                @if(session('contact_error'))
                    <div class="mt-5 rounded-2xl border border-red-200 bg-red-50 p-4 text-sm font-semibold text-red-700">
                        {{ session('contact_error') }}
                    </div>
                @endif

                <form action="{{ route('kontak.whatsapp') }}" method="POST" class="mt-6 space-y-4">
                    @csrf

                    <div>
                        <label for="nama" class="mb-1.5 block text-sm font-semibold text-slate-700">
                            Nama Lengkap <span class="text-red-600">*</span>
                        </label>
                        <input
                            id="nama"
                            type="text"
                            name="nama"
                            value="{{ old('nama') }}"
                            required
                            minlength="2"
                            maxlength="100"
                            placeholder="Masukkan nama Anda"
                            class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-800 focus:border-desa-green focus:bg-white focus:outline-none focus:ring-2 focus:ring-desa-green/20"
                        >
                        @error('nama')
                            <p class="mt-1 text-xs font-semibold text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="keperluan" class="mb-1.5 block text-sm font-semibold text-slate-700">
                            Keperluan <span class="text-red-600">*</span>
                        </label>
                        <input
                            id="keperluan"
                            type="text"
                            name="keperluan"
                            value="{{ old('keperluan') }}"
                            required
                            minlength="3"
                            maxlength="100"
                            placeholder="{{ config('desa.fitur_umkm', false) ? 'Contoh: Informasi surat keterangan / Pendaftaran UMKM' : 'Contoh: Informasi surat keterangan / Pengaduan warga' }}"
                            class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-800 focus:border-desa-green focus:bg-white focus:outline-none focus:ring-2 focus:ring-desa-green/20"
                        >
                        @error('keperluan')
                            <p class="mt-1 text-xs font-semibold text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="pesan" class="mb-1.5 block text-sm font-semibold text-slate-700">
                            Isi Pesan <span class="text-red-600">*</span>
                        </label>
                        <textarea
                            id="pesan"
                            name="pesan"
                            rows="4"
                            required
                            minlength="5"
                            maxlength="500"
                            placeholder="Tuliskan pertanyaan, saran, atau informasi yang dibutuhkan..."
                            class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-800 focus:border-desa-green focus:bg-white focus:outline-none focus:ring-2 focus:ring-desa-green/20"
                        >{{ old('pesan') }}</textarea>
                        @error('pesan')
                            <p class="mt-1 text-xs font-semibold text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <button type="submit" class="btn-primary w-full sm:w-auto">
                        <x-whatsapp-icon class="h-5 w-5" />
                        Siapkan Pesan WhatsApp
                    </button>
                </form>
            </div>
        </div>
    </section>
@endsection
