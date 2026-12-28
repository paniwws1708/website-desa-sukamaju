@extends('layouts.public')

@section('title', ($setting->nama_desa ?? 'Website Desa') . ' - Beranda')

@section('content')
    {{-- Hero Banner + Pencarian UMKM --}}
    <style>
        .hero-desa {
            position: relative;
            overflow: hidden;
            margin-top: -79px;
            padding-top: 79px;
            color: #fff;
            background:
                linear-gradient(90deg, rgba(10, 60, 32, .90) 0%, rgba(20, 83, 45, .72) 42%, rgba(20, 83, 45, .22) 100%),
                url('/images/hero-desa.jpg') center 60% / cover no-repeat;
        }
        .hero-desa-inner {
            position: relative;
            max-width: 1200px;
            margin: 0 auto;
            padding: 70px 20px 120px;
        }
        .hero-desa-content {
            max-width: 720px;
        }
        .hero-desa-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 6px 14px;
            border-radius: 999px;
            background: rgba(248, 200, 74, .18);
            border: 1px solid rgba(248, 200, 74, .45);
            color: #F8C84A;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: .08em;
            text-transform: uppercase;
            backdrop-filter: blur(4px);
        }
        .hero-desa-title {
            margin: 16px 0 0;
            font-size: 50px;
            font-weight: 800;
            line-height: 1.12;
            letter-spacing: -.02em;
            color: #fff;
            text-shadow: 0 2px 14px rgba(10, 40, 22, .35);
        }
        .hero-desa-desc {
            margin: 16px 0 0;
            max-width: 560px;
            font-size: 18px;
            line-height: 1.65;
            color: rgba(255, 255, 255, .94);
            text-shadow: 0 1px 8px rgba(10, 40, 22, .25);
        }
        .hero-desa-btn-accent {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 13px 22px;
            border-radius: 14px;
            background: #F5B82E;
            color: #14532D;
            font-size: 14px;
            font-weight: 700;
            text-decoration: none;
            box-shadow: 0 6px 18px rgba(10, 40, 22, .22);
            transition: filter .15s;
        }
        .hero-desa-btn-accent:hover {
            filter: brightness(.95);
        }
        .hero-desa-btn-outline {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 13px 22px;
            border-radius: 14px;
            border: 1px solid rgba(255, 255, 255, .35);
            background: rgba(255, 255, 255, .12);
            color: #fff;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            backdrop-filter: blur(4px);
            transition: background .15s;
        }
        .hero-desa-btn-outline:hover {
            background: rgba(255, 255, 255, .22);
        }
        @media (max-width: 1099px) {
            .hero-desa {
                margin-top: -80px;
                padding-top: 80px;
            }
        }
        @media (max-width: 639px) {
            .hero-desa-inner {
                padding: 46px 20px 88px;
            }
            .hero-desa-title {
                font-size: 34px;
            }
            .hero-desa-desc {
                font-size: 16px;
            }
        }
    </style>

    <section class="hero-desa">
        <div class="hero-desa-inner">
            <div class="hero-desa-content">
                <span class="hero-desa-badge">
                    Portal Resmi Desa
                </span>
                <h1 class="hero-desa-title">
                    {{ $setting->nama_desa ?? 'Website Resmi Desa' }}
                </h1>
                <p class="hero-desa-desc">
                    {{ $setting->tagline ?? 'Mewujudkan pelayanan warga yang cepat, transparan, dan memperkenalkan potensi desa.' }}
                </p>

                @if(config('desa.fitur_umkm', false))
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
                        <a href="{{ route('profil') }}" class="hero-desa-btn-accent">
                            Profil Desa
                        </a>
                        @if($setting?->safeMapUrl())
                            <a href="{{ route('lokasi') }}" class="hero-desa-btn-outline">
                                Lokasi &amp; Peta Desa
                            </a>
                        @endif
                    </div>
                @else
                    <div class="mt-8 flex flex-wrap gap-3">
                        <a href="{{ route('potensi') }}" class="hero-desa-btn-accent">
                            Lihat Potensi Desa
                        </a>
                        <a href="{{ route('profil') }}" class="hero-desa-btn-outline">
                            Profil Desa
                        </a>
                    </div>
                @endif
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
    @if(filled($setting?->sambutan_isi))
        <style>
            .sambutan-wrap {
                max-width: 1200px;
                margin: 0 auto;
                padding: 48px 20px;
            }
            .sambutan-card {
                background: #fff;
                border: 1px solid #e2e8f0;
                border-radius: 20px;
                box-shadow: 0 8px 28px rgba(15, 23, 42, .06), 0 1px 3px rgba(15, 23, 42, .04);
                padding: 36px;
                display: grid;
                grid-template-columns: 260px 1fr;
                gap: 36px;
                align-items: start;
            }
            .sambutan-photo-frame {
                width: 260px;
                aspect-ratio: 3 / 4;
                border: 2px solid #1B7F47;
                border-radius: 16px;
                overflow: hidden;
                background: #E8F5EC;
                box-shadow: 0 6px 18px rgba(27, 127, 71, .12);
            }
            .sambutan-photo-frame img {
                width: 100%;
                height: 100%;
                object-fit: cover;
                object-position: center top;
                display: block;
            }
            .sambutan-avatar {
                width: 100%;
                height: 100%;
                display: flex;
                align-items: center;
                justify-content: center;
                color: #14532D;
            }
            .sambutan-label {
                display: inline-flex;
                align-items: center;
                padding: 6px 14px;
                border-radius: 999px;
                background: #E8F5EC;
                color: #1B7F47;
                font-size: 12px;
                font-weight: 800;
                letter-spacing: .08em;
                text-transform: uppercase;
            }
            .sambutan-title {
                margin: 14px 0 0;
                font-size: 30px;
                font-weight: 800;
                line-height: 1.22;
                letter-spacing: -.02em;
                color: #14532D;
            }
            .sambutan-body {
                margin-top: 16px;
                font-size: 15.5px;
                line-height: 1.75;
                color: #334155;
            }
            .sambutan-body.is-clamped {
                display: -webkit-box;
                -webkit-line-clamp: 6;
                -webkit-box-orient: vertical;
                overflow: hidden;
            }
            .sambutan-toggle {
                margin-top: 10px;
                display: inline-flex;
                align-items: center;
                gap: 6px;
                background: none;
                border: none;
                padding: 0;
                font-size: 14px;
                font-weight: 700;
                color: #1B7F47;
                cursor: pointer;
                transition: color .15s;
            }
            .sambutan-toggle:hover {
                color: #14532D;
                text-decoration: underline;
            }
            .sambutan-toggle[hidden] {
                display: none;
            }
            .sambutan-sign {
                margin-top: 22px;
                padding-top: 16px;
                position: relative;
            }
            .sambutan-sign::before {
                content: '';
                position: absolute;
                top: 0;
                left: 0;
                width: 48px;
                height: 3px;
                border-radius: 999px;
                background: #F5B82E;
            }
            .sambutan-name {
                margin: 0;
                font-size: 16px;
                font-weight: 800;
                color: #14532D;
            }
            .sambutan-role {
                margin: 2px 0 0;
                font-size: 13.5px;
                font-weight: 600;
                color: #0B3A6B;
            }
            @media (max-width: 899px) {
                .sambutan-wrap {
                    padding: 32px 16px;
                }
                .sambutan-card {
                    grid-template-columns: 1fr;
                    gap: 24px;
                    padding: 24px 20px;
                }
                .sambutan-photo-col {
                    display: flex;
                    justify-content: center;
                }
                .sambutan-photo-frame {
                    width: 180px;
                }
                .sambutan-title {
                    font-size: 24px;
                }
            }
        </style>

        <section class="sambutan-wrap">
            <div class="sambutan-card">
                <div class="sambutan-photo-col">
                    <div class="sambutan-photo-frame">
                        @if($setting->sambutanFotoUrl())
                            <img
                                src="{{ $setting->sambutanFotoUrl() }}"
                                alt="{{ $setting->sambutan_nama ?? 'Kepala Desa' }}"
                                loading="lazy"
                            >
                        @else
                            <div class="sambutan-avatar" aria-hidden="true">
                                <svg width="84" height="84" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.4">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.5 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                                </svg>
                            </div>
                        @endif
                    </div>
                </div>

                <div>
                    <span class="sambutan-label">SAMBUTAN KEPALA DESA</span>
                    <h2 class="sambutan-title">
                        {{ $setting->sambutan_judul ?: 'Selamat Datang di Website Desa' }}
                    </h2>

                    <div id="sambutan-body" class="sambutan-body is-clamped">{!! nl2br(e($setting->sambutan_isi)) !!}</div>
                    <button
                        id="sambutan-toggle"
                        type="button"
                        class="sambutan-toggle"
                        aria-expanded="false"
                        aria-controls="sambutan-body"
                        hidden
                    >
                        Baca selengkapnya
                    </button>

                    @if(filled($setting->sambutan_nama) || filled($setting->sambutan_jabatan))
                        <div class="sambutan-sign">
                            @if(filled($setting->sambutan_nama))
                                <p class="sambutan-name">{{ $setting->sambutan_nama }}</p>
                            @endif
                            @if(filled($setting->sambutan_jabatan))
                                <p class="sambutan-role">{{ $setting->sambutan_jabatan }}</p>
                            @endif
                        </div>
                    @endif
                </div>
            </div>
        </section>

        <script>
            (function () {
                var body = document.getElementById('sambutan-body');
                var btn = document.getElementById('sambutan-toggle');
                if (!body || !btn) return;

                var checkOverflow = function () {
                    var expanded = btn.getAttribute('aria-expanded') === 'true';
                    if (expanded) {
                        btn.hidden = false;
                        return;
                    }
                    btn.hidden = body.scrollHeight <= body.clientHeight + 2;
                };

                btn.addEventListener('click', function () {
                    var expanded = btn.getAttribute('aria-expanded') === 'true';
                    if (expanded) {
                        body.classList.add('is-clamped');
                        btn.setAttribute('aria-expanded', 'false');
                        btn.textContent = 'Baca selengkapnya';
                    } else {
                        body.classList.remove('is-clamped');
                        btn.setAttribute('aria-expanded', 'true');
                        btn.textContent = 'Tutup';
                    }
                });

                checkOverflow();
                window.addEventListener('resize', checkOverflow);
            })();
        </script>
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
    @if(config('desa.fitur_umkm', false) && $featuredUmkm->isNotEmpty())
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
