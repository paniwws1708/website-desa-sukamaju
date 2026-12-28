@extends('layouts.public')

@section('title', 'Potensi Desa - ' . ($setting->nama_desa ?? 'Website Desa'))

@section('content')
    <x-page-header
        badge="Kekayaan & Keunggulan"
        title="Potensi Desa"
        :subtitle="'Beragam potensi alam, pertanian, pariwisata, dan kerajinan unggulan di ' . ($setting->nama_desa ?? 'Desa') . '.'"
    />

    <section class="relative z-10 mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8" style="margin-top: -44px; padding-top: 0;">
        @if($potentials->isEmpty())
            <div class="rounded-2xl border border-slate-200 bg-white p-10 text-center shadow-sm">
                <p class="text-sm font-medium text-slate-600">Data potensi desa belum ditambahkan.</p>
            </div>
        @else
            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach($potentials as $potential)
                    <article class="pot-card h-full">
                        <div class="pot-card-media">
                            @if($potential->fotoUrl())
                                <img
                                    src="{{ $potential->fotoUrl() }}"
                                    alt="{{ $potential->judul }}"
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
                            <h2 class="text-lg font-extrabold leading-snug text-desa-green-dark sm:text-xl">
                                {{ $potential->judul }}
                            </h2>
                            <p class="mt-2.5 text-sm leading-relaxed text-slate-600 line-clamp-3">
                                {{ $potential->deskripsi }}
                            </p>
                            <div class="mt-auto pt-5">
                                <a href="{{ route('potensi.show', $potential->slug) }}" class="pot-card-link">
                                    Lihat selengkapnya
                                    <span class="pot-card-arrow" aria-hidden="true">&rarr;</span>
                                </a>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </section>
@endsection
