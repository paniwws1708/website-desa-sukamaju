@extends('layouts.public')

@section('title', 'Pemerintah Desa - ' . ($setting->nama_desa ?? 'Website Desa'))

@section('content')
    <x-page-header
        badge="Struktur Organisasi"
        title="Pemerintah Desa"
        :subtitle="'Susunan pimpinan dan perangkat ' . ($setting->nama_desa ?? 'Desa') . ' yang siap melayani masyarakat.'"
    />

    <section class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
        @if($officials->isEmpty())
            <div class="rounded-2xl border border-emerald-900/10 bg-white p-10 text-center">
                <p class="text-sm font-medium text-slate-600">Data perangkat desa belum ditambahkan.</p>
            </div>
        @else
            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach($officials as $index => $official)
                    <article class="card-surface flex flex-col items-center p-6 text-center {{ $index === 0 ? 'sm:col-span-2 lg:col-span-3 lg:flex-row lg:text-left lg:gap-8 bg-gradient-to-r from-white to-desa-green-light/50' : '' }}">
                        @if($official->fotoUrl())
                            <img
                                src="{{ $official->fotoUrl() }}"
                                alt="{{ $official->nama }}"
                                loading="lazy"
                                class="{{ $index === 0 ? 'h-40 w-40' : 'h-32 w-32' }} shrink-0 rounded-2xl object-cover shadow-sm ring-4 ring-desa-green-light"
                            >
                        @else
                            <div class="{{ $index === 0 ? 'h-40 w-40' : 'h-32 w-32' }} flex shrink-0 items-center justify-center rounded-2xl bg-desa-green-light text-desa-green-dark">
                                <svg class="h-14 w-14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.5 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                                </svg>
                            </div>
                        @endif

                        <div class="{{ $index === 0 ? 'mt-4 lg:mt-0' : 'mt-4' }}">
                            <span class="inline-block rounded-full bg-desa-green-light px-3 py-1 text-xs font-bold text-desa-green-dark">
                                {{ $official->jabatan }}
                            </span>
                            <h2 class="mt-2.5 text-lg font-extrabold text-desa-green-dark sm:text-xl">
                                {{ $official->nama }}
                            </h2>
                            @if($index === 0 && $setting?->jam_layanan)
                                <p class="mt-2 text-sm text-slate-600">
                                    Melayani masyarakat pada jam kerja: {{ $setting->jam_layanan }}
                                </p>
                            @endif
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </section>
@endsection
