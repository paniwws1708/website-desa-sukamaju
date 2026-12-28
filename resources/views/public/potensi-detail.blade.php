@extends('layouts.public')

@section('title', $potential->judul . ' - Potensi Desa ' . ($setting->nama_desa ?? 'Desa'))
@section('meta_description', $potential->deskripsi)

@section('content')
    <x-page-header
        badge="Potensi Desa"
        :title="$potential->judul"
    />

    <article class="pot-detail-enter relative z-10 mx-auto max-w-5xl px-4 pb-12 sm:px-6 lg:px-8" style="margin-top: -44px; padding-top: 0;">
        <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm sm:p-10">
            {{-- Breadcrumb + Tombol Kembali (Atas) --}}
            <div class="mb-6 flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 pb-4">
                <nav aria-label="Breadcrumb" class="text-xs font-semibold text-slate-500 sm:text-sm">
                    <a href="{{ route('home') }}" class="hover:text-desa-green transition">Beranda</a>
                    <span class="mx-2 text-slate-300">/</span>
                    <a href="{{ route('potensi') }}" class="hover:text-desa-green transition">Potensi</a>
                    <span class="mx-2 text-slate-300">/</span>
                    <span class="text-desa-green-dark">{{ $potential->judul }}</span>
                </nav>

                <a href="{{ route('potensi') }}" class="inline-flex items-center gap-1.5 rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2 text-xs font-bold text-slate-700 transition hover:border-desa-green hover:bg-desa-green-light hover:text-desa-green-dark">
                    <span aria-hidden="true">&larr;</span>
                    Kembali ke Potensi
                </a>
            </div>

            {{-- Foto Utama 16:9 --}}
            <figure class="overflow-hidden rounded-[20px] border border-slate-200 bg-desa-green-light">
                @if($potential->fotoUrl())
                    <img
                        src="{{ $potential->fotoUrl() }}"
                        alt="{{ $potential->judul }}"
                        class="aspect-video w-full object-cover"
                    >
                @else
                    <div class="flex aspect-video w-full flex-col items-center justify-center gap-2 text-desa-green-dark" aria-hidden="true">
                        <svg class="h-16 w-16 opacity-60" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.3">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909M3.75 19.5h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5z" />
                        </svg>
                        <span class="text-xs font-semibold opacity-70">Foto utama belum tersedia</span>
                    </div>
                @endif
            </figure>

            {{-- Konten Lengkap / Fallback Deskripsi --}}
            <div class="mx-auto mt-8 max-w-[720px]">
                <h2 class="text-2xl font-extrabold leading-tight text-desa-green-dark sm:text-3xl">
                    {{ $potential->judul }}
                </h2>

                @if(filled($potential->isi_lengkap))
                    <div class="prose prose-emerald mt-5 max-w-none leading-[1.75] text-slate-700 prose-headings:font-extrabold prose-headings:text-desa-green-dark prose-a:text-desa-blue prose-li:my-1">
                        {!! $potential->safeHtmlContent() !!}
                    </div>
                @else
                    <p class="mt-5 whitespace-pre-line text-base leading-[1.75] text-slate-700">
                        {{ $potential->deskripsi }}
                    </p>
                @endif
            </div>

            {{-- Galeri Foto Tambahan (Lightbox Existing) --}}
            @if(!empty($galeriItems))
                <section class="mt-10 border-t border-slate-200 pt-8">
                    <div class="mb-5">
                        <span class="section-badge">Dokumentasi</span>
                        <h3 class="mt-2 text-xl font-extrabold text-desa-green-dark">Galeri Foto</h3>
                    </div>

                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
                        @foreach($galeriItems as $item)
                            <button
                                type="button"
                                data-gallery-trigger
                                data-src="{{ $item['url'] }}"
                                data-title="{{ $potential->judul }}"
                                data-caption="{{ $item['caption'] }}"
                                class="group flex flex-col overflow-hidden rounded-2xl border border-slate-200 bg-white text-left shadow-sm transition hover:-translate-y-1 hover:border-desa-green hover:shadow-md focus:outline-none focus:ring-2 focus:ring-desa-green"
                            >
                                <div class="w-full overflow-hidden bg-desa-green-light">
                                    <img
                                        src="{{ $item['url'] }}"
                                        alt="{{ $item['caption'] !== '' ? $item['caption'] : $potential->judul }}"
                                        loading="lazy"
                                        class="aspect-[4/3] w-full object-cover transition duration-300 group-hover:scale-105"
                                    >
                                </div>
                                @if($item['caption'] !== '')
                                    <p class="px-3.5 py-2.5 text-xs font-medium leading-relaxed text-slate-600">
                                        {{ $item['caption'] }}
                                    </p>
                                @endif
                            </button>
                        @endforeach
                    </div>
                </section>
            @endif

            {{-- Tombol Kembali (Bawah) --}}
            <div class="mt-10 border-t border-slate-100 pt-6">
                <a href="{{ route('potensi') }}" class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-slate-50 px-5 py-3 text-sm font-bold text-slate-700 transition hover:border-desa-green hover:bg-desa-green-light hover:text-desa-green-dark">
                    <span aria-hidden="true">&larr;</span>
                    Kembali ke Potensi
                </a>
            </div>
        </div>
    </article>

    {{-- Potensi Lainnya (Maks 3 kartu) --}}
    @if($relatedPotentials->isNotEmpty())
        <section class="mx-auto max-w-7xl border-t border-slate-200 px-4 py-12 sm:px-6 lg:px-8">
            <div class="mb-6 flex flex-wrap items-end justify-between gap-3">
                <div>
                    <span class="section-badge">Jelajahi Lagi</span>
                    <h2 class="mt-2 text-2xl font-extrabold text-desa-green-dark">Potensi Lainnya</h2>
                </div>
                <a href="{{ route('potensi') }}" class="text-sm font-bold text-desa-blue hover:text-desa-blue-dark transition">
                    Semua Potensi &rarr;
                </a>
            </div>

            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach($relatedPotentials as $other)
                    <article class="pot-card h-full">
                        <div class="pot-card-media">
                            @if($other->fotoUrl())
                                <img
                                    src="{{ $other->fotoUrl() }}"
                                    alt="{{ $other->judul }}"
                                    loading="lazy"
                                    class="pot-card-img"
                                >
                            @else
                                <div class="flex h-56 w-full items-center justify-center bg-desa-green-light text-desa-green-dark" aria-hidden="true">
                                    <svg class="h-14 w-14 opacity-70" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.4">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909M3.75 19.5h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5z" />
                                    </svg>
                                </div>
                            @endif
                        </div>

                        <div class="flex flex-1 flex-col p-6">
                            <h3 class="text-lg font-extrabold leading-snug text-desa-green-dark">
                                {{ $other->judul }}
                            </h3>
                            <p class="mt-2.5 text-sm leading-relaxed text-slate-600 line-clamp-3">
                                {{ $other->deskripsi }}
                            </p>
                            <div class="mt-auto pt-5">
                                <a href="{{ route('potensi.show', $other->slug) }}" class="pot-card-link">
                                    Lihat selengkapnya
                                    <span class="pot-card-arrow" aria-hidden="true">&rarr;</span>
                                </a>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        </section>
    @endif
@endsection
