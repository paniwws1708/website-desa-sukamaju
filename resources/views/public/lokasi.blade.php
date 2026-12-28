@extends('layouts.public')

@section('title', 'Lokasi Desa - ' . ($setting->nama_desa ?? 'Website Desa'))

@section('content')
    <x-page-header
        badge="Peta & Akses Wilayah"
        title="Lokasi Kantor &amp; Wilayah Desa"
        :subtitle="'Petunjuk arah menuju Kantor ' . ($setting->nama_desa ?? 'Desa') . ' menggunakan Google Maps.'"
    />

    <section class="relative z-10 mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8" style="margin-top: -44px; padding-top: 0;">
        <div class="grid gap-8 lg:grid-cols-12">
            {{-- Info Alamat & Tombol Google Maps --}}
            <div class="lg:col-span-5 rounded-3xl border border-emerald-900/10 bg-white p-6 shadow-sm sm:p-8 flex flex-col justify-between">
                <div>
                    <span class="section-badge">Alamat Resmi</span>
                    <h2 class="mt-3 text-2xl font-extrabold text-desa-green-dark">
                        {{ $setting->nama_desa ?? 'Kantor Pemerintah Desa' }}
                    </h2>
                    <p class="mt-4 text-sm leading-relaxed text-slate-600 sm:text-base">
                        {{ $setting->alamat ?? 'Alamat desa belum diisi.' }}
                    </p>

                    <div class="mt-6 rounded-2xl bg-desa-green-light p-4">
                        <p class="text-xs font-bold uppercase tracking-wider text-desa-green-dark">Jam Layanan Kantor Desa</p>
                        <p class="mt-1 text-sm font-medium text-slate-700">
                            {{ $setting->jam_layanan ?? '-' }}
                        </p>
                    </div>
                </div>

                <div class="mt-8 space-y-3">
                    @if($mapUrl)
                        <a href="{{ $mapUrl }}" target="_blank" rel="noopener noreferrer" class="btn-secondary w-full py-3.5 text-base">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z" />
                            </svg>
                            Buka di Google Maps
                        </a>
                    @else
                        <div class="rounded-xl bg-amber-50 p-4 text-xs font-medium text-amber-800">
                            Tautan Google Maps belum diatur oleh admin.
                        </div>
                    @endif

                    <a href="{{ route('kontak') }}" class="inline-flex w-full items-center justify-center rounded-xl border border-slate-200 px-5 py-3 text-sm font-semibold text-slate-700 hover:bg-slate-100 transition">
                        Lihat Informasi Kontak
                    </a>
                </div>
            </div>

            {{-- Kartu Visual Peta Ringan (Zero Heavy Script) --}}
            <div class="lg:col-span-7 overflow-hidden rounded-3xl border border-emerald-900/10 bg-gradient-to-br from-desa-blue-dark via-desa-blue to-desa-green p-8 text-white shadow-sm flex flex-col justify-between min-h-[340px]">
                <div class="flex items-start justify-between gap-4">
                    <span class="rounded-full bg-white/15 px-3.5 py-1 text-xs font-bold uppercase tracking-wider text-desa-amber">
                        Navigasi Cepat
                    </span>
                    <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-white/15 backdrop-blur-sm">
                        <svg class="h-6 w-6 text-desa-amber" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7" />
                        </svg>
                    </div>
                </div>

                <div class="my-8">
                    <h3 class="text-2xl font-extrabold sm:text-3xl">
                        Petunjuk Arah Langsung ke Balai Desa
                    </h3>
                    <p class="mt-3 max-w-xl text-sm leading-relaxed text-blue-100 sm:text-base">
                        Klik tombol di bawah untuk membuka aplikasi Google Maps langsung di ponsel atau peramban Anda dengan rute paling akurat dan hemat kuota.
                    </p>
                </div>

                @if($mapUrl)
                    <div class="flex flex-wrap items-center gap-4">
                        <a href="{{ $mapUrl }}" target="_blank" rel="noopener noreferrer" class="btn-accent">
                            Petunjuk Arah Google Maps &rarr;
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </section>
@endsection
