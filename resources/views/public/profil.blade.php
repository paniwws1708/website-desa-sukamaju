@extends('layouts.public')

@section('title', 'Profil Desa - ' . ($setting->nama_desa ?? 'Website Desa'))

@section('content')
    <x-page-header
        badge="Tentang Kami"
        :title="'Profil ' . ($setting->nama_desa ?? 'Desa')"
        :subtitle="$setting->tagline ?? null"
    />

    <div class="relative z-10 mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8 space-y-12" style="margin-top: -44px; padding-top: 0;">
        {{-- Gambaran Umum --}}
        <section class="grid gap-8 lg:grid-cols-12 items-start">
            <div class="lg:col-span-7 rounded-3xl border border-emerald-900/10 bg-white p-6 shadow-sm sm:p-8">
                <span class="section-badge">Gambaran Umum</span>
                <h2 class="mt-3 text-2xl font-extrabold text-desa-green-dark">Mengenal Desa Kami</h2>
                <p class="mt-4 text-sm leading-relaxed text-slate-600 sm:text-base whitespace-pre-line">
                    {{ $setting->profil_ringkas ?? 'Informasi profil desa dapat diperbarui melalui Panel Admin.' }}
                </p>

                <div class="mt-6 grid gap-4 sm:grid-cols-2">
                    <div class="rounded-2xl bg-desa-green-light p-4">
                        <p class="text-xs font-bold uppercase tracking-wider text-desa-green-dark">Alamat Kantor</p>
                        <p class="mt-1 text-sm text-slate-700">{{ $setting->alamat ?? '-' }}</p>
                    </div>
                    <div class="rounded-2xl bg-blue-50 p-4">
                        <p class="text-xs font-bold uppercase tracking-wider text-desa-blue-dark">Jam Layanan</p>
                        <p class="mt-1 text-sm text-slate-700">{{ $setting->jam_layanan ?? '-' }}</p>
                    </div>
                </div>
            </div>

            {{-- Visi & Misi --}}
            <div id="visi-misi" class="lg:col-span-5 space-y-6 scroll-mt-24">
                <div class="rounded-3xl bg-gradient-to-br from-desa-green-dark to-desa-green p-6 text-white shadow-sm sm:p-8">
                    <span class="inline-block rounded-full bg-desa-amber px-3 py-1 text-xs font-bold text-desa-green-dark">Visi Desa</span>
                    <p class="mt-4 text-base font-semibold leading-relaxed sm:text-lg">
                        {{ $setting->visi ?? 'Visi desa belum diisi.' }}
                    </p>
                </div>

                <div class="rounded-3xl border border-emerald-900/10 bg-white p-6 shadow-sm sm:p-8">
                    <span class="section-badge">Misi Desa</span>
                    <div class="mt-4 space-y-2 text-sm leading-relaxed text-slate-700 whitespace-pre-line">{{ $setting->misi ?? 'Misi desa belum diisi.' }}</div>
                </div>
            </div>
        </section>

        {{-- Statistik Desa --}}
        @if(config('desa.fitur_statistik', false) && !empty($setting?->statistik))
            <section>
                <div class="mb-6">
                    <span class="section-badge">Data Wilayah</span>
                    <h2 class="mt-2 text-2xl font-extrabold text-desa-green-dark">Angka &amp; Statistik Desa</h2>
                </div>
                <div class="grid grid-cols-2 gap-4 lg:grid-cols-4">
                    @foreach($setting->statistik as $stat)
                        <div class="rounded-2xl border border-emerald-900/10 bg-white p-5 shadow-sm">
                            <p class="text-xs font-bold uppercase tracking-wider text-desa-blue">{{ $stat['label'] ?? '-' }}</p>
                            <p class="mt-2 text-2xl font-extrabold text-desa-green-dark sm:text-3xl">{{ $stat['nilai'] ?? '0' }}</p>
                            @if(!empty($stat['satuan']))
                                <p class="text-xs font-medium text-slate-500">{{ $stat['satuan'] }}</p>
                            @endif
                        </div>
                    @endforeach
                </div>
            </section>
        @endif

        {{-- Galeri Foto Desa --}}
        @if($galleries->isNotEmpty())
            <section id="galeri">
                <div class="mb-6">
                    <span class="section-badge">Galeri</span>
                    <h2 class="mt-2 text-2xl font-extrabold text-desa-green-dark">Dokumentasi &amp; Galeri Desa</h2>
                </div>
                <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach($galleries as $photo)
                        <button
                            type="button"
                            data-gallery-trigger
                            data-src="{{ $photo->fileUrl() }}"
                            data-title="{{ $photo->judul }}"
                            data-caption="{{ $photo->caption }}"
                            class="card-surface group text-left focus:outline-none focus:ring-2 focus:ring-desa-green"
                        >
                            <img src="{{ $photo->fileUrl() }}" alt="{{ $photo->judul }}" loading="lazy" class="h-56 w-full object-cover transition duration-300 group-hover:scale-105">
                            <div class="p-4">
                                <h3 class="text-base font-bold text-desa-green-dark">{{ $photo->judul }}</h3>
                                @if($photo->caption)
                                    <p class="mt-1 text-xs leading-relaxed text-slate-600 line-clamp-2">{{ $photo->caption }}</p>
                                @endif
                            </div>
                        </button>
                    @endforeach
                </div>
            </section>
        @endif
    </div>
@endsection
