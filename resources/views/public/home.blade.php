@extends('layouts.public')

@section('title', ($setting->nama_desa ?? 'Website Desa') . ' - Beranda')

@section('content')
    {{-- Hero Banner + Pencarian UMKM --}}
    <section class="relative overflow-hidden bg-desa-green-dark text-white">
        @if($setting?->bannerUrl())
            <img
                src="{{ $setting->bannerUrl() }}"
                alt="Banner {{ $setting->nama_desa }}"
                class="absolute inset-0 h-full w-full object-cover"
            >
            <div class="absolute inset-0 bg-gradient-to-br from-desa-green-dark/90 via-desa-green/80 to-desa-blue-dark/85"></div>
        @else
            <div class="absolute inset-0 bg-gradient-to-br from-desa-green-dark via-desa-green to-desa-blue-dark"></div>
        @endif

        <div class="relative mx-auto max-w-7xl px-4 py-14 sm:px-6 sm:py-20 lg:px-8">
            <div class="max-w-3xl">
                <span class="inline-flex items-center gap-2 rounded-full bg-desa-amber/20 px-4 py-1.5 text-xs font-bold uppercase tracking-wider text-desa-amber backdrop-blur-sm border border-desa-amber/30">
                    Portal Resmi Desa
                </span>
                <h1 class="mt-4 text-3xl font-extrabold leading-tight tracking-tight sm:text-5xl">
                    {{ $setting->nama_desa ?? 'Website Resmi Desa' }}
                </h1>
                <p class="mt-4 text-base leading-relaxed text-emerald-50 sm:text-lg">
                    {{ $setting->tagline ?? 'Mewujudkan pelayanan warga yang cepat, transparan, dan mendukung kemajuan UMKM lokal.' }}
                </p>

                {{-- Pencarian UMKM di Beranda --}}
                <form action="{{ route('umkm') }}" method="GET" class="mt-8 rounded-2xl bg-white p-2.5 shadow-xl sm:p-3">
                    <div class="flex flex-col gap-2.5 sm:flex-row">
                        <div class="relative flex-1">
                            <label for="hero-umkm-search" class="sr-only">Cari UMKM atau produk warga</label>
                            <svg class="pointer-events-none absolute left-3.5 top-1/2 h-5 w-5 -translate-y-1/2 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 11a6 6 0 11-12 0 6 6 0 0112 0z" />
                            </svg>
                            <input
                                id="hero-umkm-search"
                                type="search"
                                name="q"
                                maxlength="100"
                                placeholder="Cari produk atau usaha UMKM warga (mis. keripik, anyaman, batik)..."
                                class="w-full rounded-xl border border-slate-200 bg-slate-50 py-3 pl-11 pr-4 text-sm text-slate-800 placeholder-slate-400 focus:border-desa-green focus:bg-white focus:outline-none focus:ring-2 focus:ring-desa-green/20"
                            >
                        </div>
                        <button type="submit" class="btn-primary shrink-0 py-3 px-6">
                            Cari UMKM
                        </button>
                    </div>
                    @if($umkmCategories->isNotEmpty())
                        <div class="mt-2.5 flex flex-wrap items-center gap-1.5 px-1">
                            <span class="text-xs font-semibold text-slate-500">Kategori:</span>
                            @foreach($umkmCategories->take(5) as $cat)
                                <a
                                    href="{{ route('umkm', ['kategori' => $cat]) }}"
                                    class="rounded-full bg-desa-green-light px-3 py-1 text-xs font-semibold text-desa-green-dark hover:bg-desa-green hover:text-white transition"
                                >
                                    {{ $cat }}
                                </a>
                            @endforeach
                        </div>
                    @endif
                </form>

                <div class="mt-6 flex flex-wrap gap-3">
                    <a href="{{ route('profil') }}" class="btn-accent">
                        Profil Desa
                    </a>
                    @if($setting?->safeMapUrl())
                        <a href="{{ route('lokasi') }}" class="inline-flex items-center gap-2 rounded-xl border border-white/30 bg-white/10 px-5 py-3 text-sm font-semibold text-white backdrop-blur-sm hover:bg-white/20 transition">
                            Lokasi &amp; Peta Desa
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </section>

    {{-- Angka Desa --}}
    @if(!empty($setting?->statistik))
        <section class="relative z-10 mx-auto -mt-8 max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-2 gap-3 sm:gap-5 lg:grid-cols-4">
                @foreach($setting->statistik as $stat)
                    <div class="rounded-2xl border border-emerald-900/10 bg-white p-4 shadow-md sm:p-6">
                        <p class="text-xs font-bold uppercase tracking-wider text-desa-blue">
                            {{ $stat['label'] ?? '-' }}
                        </p>
                        <div class="mt-2 flex items-baseline gap-1.5">
                            <span class="text-2xl font-extrabold text-desa-green-dark sm:text-3xl">
                                {{ $stat['nilai'] ?? '0' }}
                            </span>
                            @if(!empty($stat['satuan']))
                                <span class="text-xs font-semibold text-slate-500 sm:text-sm">
                                    {{ $stat['satuan'] }}
                                </span>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </section>
    @endif

    {{-- Sambutan Kepala Desa --}}
    @if($setting?->sambutan_isi)
        <section class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
            <div class="overflow-hidden rounded-3xl border border-emerald-900/10 bg-white shadow-sm">
                <div class="grid items-center gap-8 p-6 sm:p-10 lg:grid-cols-12">
                    <div class="lg:col-span-4 flex flex-col items-center text-center">
                        @if($setting->sambutanFotoUrl())
                            <img
                                src="{{ $setting->sambutanFotoUrl() }}"
                                alt="{{ $setting->sambutan_nama ?? 'Kepala Desa' }}"
                                loading="lazy"
                                class="h-56 w-56 rounded-2xl object-cover shadow-md ring-4 ring-desa-green-light"
                            >
                        @else
                            <div class="flex h-56 w-56 items-center justify-center rounded-2xl bg-desa-green-light text-desa-green-dark">
                                <svg class="h-20 w-20" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.5 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                                </svg>
                            </div>
                        @endif
                        @if($setting->sambutan_nama)
                            <h3 class="mt-4 text-base font-bold text-desa-green-dark">{{ $setting->sambutan_nama }}</h3>
                        @endif
                        @if($setting->sambutan_jabatan)
                            <p class="text-xs font-semibold text-desa-blue">{{ $setting->sambutan_jabatan }}</p>
                        @endif
                    </div>

                    <div class="lg:col-span-8">
                        <span class="section-badge">Sambutan</span>
                        <h2 class="mt-3 text-2xl font-extrabold text-desa-green-dark sm:text-3xl">
                            {{ $setting->sambutan_judul ?? 'Sambutan Kepala Desa' }}
                        </h2>
                        <div class="mt-4 space-y-3 text-sm leading-relaxed text-slate-600 sm:text-base whitespace-pre-line">{{ $setting->sambutan_isi }}</div>
                        <div class="mt-6 flex flex-wrap gap-3">
                            <a href="{{ route('pemerintah') }}" class="btn-primary">
                                Struktur Pemerintah Desa
                            </a>
                            <a href="{{ route('kontak') }}" class="inline-flex items-center justify-center rounded-xl border border-desa-blue/30 px-5 py-3 text-sm font-semibold text-desa-blue hover:bg-blue-50 transition">
                                Hubungi Kantor Desa
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    @endif

    {{-- Potensi Desa Unggulan --}}
    @if($potentials->isNotEmpty())
        <section class="bg-desa-green-light/60 py-14">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="flex flex-wrap items-end justify-between gap-4">
                    <div>
                        <span class="section-badge">Kekayaan Lokal</span>
                        <h2 class="mt-2 text-2xl font-extrabold text-desa-green-dark sm:text-3xl">Potensi Desa</h2>
                    </div>
                    <a href="{{ route('potensi') }}" class="text-sm font-bold text-desa-blue hover:text-desa-blue-dark transition">
                        Lihat Semua Potensi &rarr;
                    </a>
                </div>

                <div class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach($potentials as $potential)
                        <article class="card-surface flex flex-col">
                            @if($potential->fotoUrl())
                                <img src="{{ $potential->fotoUrl() }}" alt="{{ $potential->judul }}" loading="lazy" class="h-48 w-full object-cover">
                            @endif
                            <div class="flex flex-1 flex-col p-5">
                                <h3 class="text-lg font-bold text-desa-green-dark">{{ $potential->judul }}</h3>
                                <p class="mt-2 text-sm leading-relaxed text-slate-600 line-clamp-3">{{ $potential->deskripsi }}</p>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- Direktori UMKM Pilihan --}}
    @if($featuredUmkm->isNotEmpty())
        <section class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
            <div class="flex flex-wrap items-end justify-between gap-4">
                <div>
                    <span class="section-badge">Ekonomi Warga</span>
                    <h2 class="mt-2 text-2xl font-extrabold text-desa-green-dark sm:text-3xl">Direktori UMKM Desa</h2>
                </div>
                <a href="{{ route('umkm') }}" class="text-sm font-bold text-desa-blue hover:text-desa-blue-dark transition">
                    Jelajahi Semua UMKM &rarr;
                </a>
            </div>

            <div class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                @foreach($featuredUmkm as $item)
                    <article class="card-surface flex flex-col">
                        @if($item->fotoUrl())
                            <img src="{{ $item->fotoUrl() }}" alt="{{ $item->nama_usaha }}" loading="lazy" class="h-44 w-full object-cover">
                        @endif
                        <div class="flex flex-1 flex-col p-5">
                            <span class="self-start rounded-full bg-blue-50 px-3 py-1 text-xs font-bold text-desa-blue">
                                {{ $item->kategori }}
                            </span>
                            <h3 class="mt-3 text-base font-bold text-desa-green-dark">{{ $item->nama_usaha }}</h3>
                            <p class="mt-1 text-xs font-medium text-slate-500">Pemilik: {{ $item->pemilik }}</p>
                            <p class="mt-2 text-sm font-bold text-desa-green">{{ $item->kisaran_harga }}</p>
                            <p class="mt-2 text-xs leading-relaxed text-slate-600 line-clamp-2">{{ $item->deskripsi }}</p>

                            @if($item->whatsappUrl())
                                <div class="mt-auto pt-4">
                                    <a href="{{ $item->whatsappUrl() }}" target="_blank" rel="noopener noreferrer" class="btn-primary w-full py-2.5 text-xs">
                                        <x-whatsapp-icon class="h-4 w-4" />
                                        Pesan via WhatsApp
                                    </a>
                                </div>
                            @endif
                        </div>
                    </article>
                @endforeach
            </div>
        </section>
    @endif

    {{-- Berita & Kegiatan Terbaru --}}
    @if($latestPosts->isNotEmpty())
        <section class="bg-white py-14 border-y border-slate-200/70">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="flex flex-wrap items-end justify-between gap-4">
                    <div>
                        <span class="section-badge">Kabar Terkini</span>
                        <h2 class="mt-2 text-2xl font-extrabold text-desa-green-dark sm:text-3xl">Berita &amp; Kegiatan Desa</h2>
                    </div>
                    <a href="{{ route('berita.index') }}" class="text-sm font-bold text-desa-blue hover:text-desa-blue-dark transition">
                        Semua Berita &rarr;
                    </a>
                </div>

                <div class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach($latestPosts as $post)
                        <article class="card-surface flex flex-col">
                            @if($post->coverUrl())
                                <a href="{{ route('berita.show', $post->slug) }}" class="block overflow-hidden">
                                    <img src="{{ $post->coverUrl() }}" alt="{{ $post->judul }}" loading="lazy" class="h-48 w-full object-cover transition duration-300 hover:scale-105">
                                </a>
                            @endif
                            <div class="flex flex-1 flex-col p-5">
                                <time datetime="{{ $post->tanggal->toDateString() }}" class="text-xs font-semibold text-desa-blue">
                                    {{ $post->tanggal->translatedFormat('d F Y') }}
                                </time>
                                <h3 class="mt-2 text-lg font-bold leading-snug text-desa-green-dark">
                                    <a href="{{ route('berita.show', $post->slug) }}" class="hover:text-desa-green transition">
                                        {{ $post->judul }}
                                    </a>
                                </h3>
                                <p class="mt-2 text-sm leading-relaxed text-slate-600 line-clamp-3">{{ $post->ringkasan }}</p>
                                <div class="mt-auto pt-4">
                                    <a href="{{ route('berita.show', $post->slug) }}" class="text-sm font-bold text-desa-green hover:text-desa-green-dark">
                                        Baca Selengkapnya &rarr;
                                    </a>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- Galeri Singkat --}}
    @if($galleries->isNotEmpty())
        <section class="mx-auto max-w-7xl px-4 pt-14 sm:px-6 lg:px-8">
            <div class="flex flex-wrap items-end justify-between gap-4">
                <div>
                    <span class="section-badge">Dokumentasi</span>
                    <h2 class="mt-2 text-2xl font-extrabold text-desa-green-dark sm:text-3xl">Galeri Kegiatan</h2>
                </div>
                <a href="{{ route('profil') }}#galeri" class="text-sm font-bold text-desa-blue hover:text-desa-blue-dark transition">
                    Lihat Galeri Lengkap &rarr;
                </a>
            </div>

            <div class="mt-8 grid grid-cols-2 gap-4 lg:grid-cols-4">
                @foreach($galleries as $photo)
                    <button
                        type="button"
                        data-gallery-trigger
                        data-src="{{ $photo->fileUrl() }}"
                        data-title="{{ $photo->judul }}"
                        data-caption="{{ $photo->caption }}"
                        class="group relative overflow-hidden rounded-2xl border border-emerald-900/10 bg-white text-left shadow-sm focus:outline-none focus:ring-2 focus:ring-desa-green"
                    >
                        <img src="{{ $photo->fileUrl() }}" alt="{{ $photo->judul }}" loading="lazy" class="h-44 w-full object-cover transition duration-300 group-hover:scale-105">
                        <div class="p-3">
                            <p class="truncate text-xs font-bold text-desa-green-dark sm:text-sm">{{ $photo->judul }}</p>
                        </div>
                    </button>
                @endforeach
            </div>
        </section>
    @endif
@endsection
