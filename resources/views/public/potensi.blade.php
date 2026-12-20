@extends('layouts.public')

@section('title', 'Potensi Desa - ' . ($setting->nama_desa ?? 'Website Desa'))

@section('content')
    <x-page-header
        badge="Kekayaan & Keunggulan"
        title="Potensi Desa"
        :subtitle="'Beragam potensi alam, pertanian, pariwisata, dan kerajinan unggulan di ' . ($setting->nama_desa ?? 'Desa') . '.'"
    />

    <section class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
        @if($potentials->isEmpty())
            <div class="rounded-2xl border border-emerald-900/10 bg-white p-10 text-center">
                <p class="text-sm font-medium text-slate-600">Data potensi desa belum ditambahkan.</p>
            </div>
        @else
            <div class="grid gap-8 md:grid-cols-2">
                @foreach($potentials as $potential)
                    <article class="card-surface flex flex-col">
                        @if($potential->fotoUrl())
                            <img
                                src="{{ $potential->fotoUrl() }}"
                                alt="{{ $potential->judul }}"
                                loading="lazy"
                                class="h-60 w-full object-cover"
                            >
                        @endif
                        <div class="flex flex-1 flex-col p-6">
                            <h2 class="text-xl font-extrabold text-desa-green-dark">
                                {{ $potential->judul }}
                            </h2>
                            <p class="mt-3 text-sm leading-relaxed text-slate-600 sm:text-base whitespace-pre-line">
                                {{ $potential->deskripsi }}
                            </p>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </section>
@endsection
