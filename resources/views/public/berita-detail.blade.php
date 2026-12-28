@extends('layouts.public')

@section('title', $post->judul . ' - ' . ($setting->nama_desa ?? 'Website Desa'))
@section('meta_description', $post->ringkasan)

@section('content')
    <x-page-header
        badge="Publikasi Desa"
        title="Berita & Kegiatan"
        :subtitle="$post->tanggal->translatedFormat('l, d F Y')"
    />

    <article class="relative z-10 mx-auto max-w-4xl px-4 py-10 sm:px-6 lg:px-8" style="margin-top: -44px; padding-top: 0;">
        <div class="rounded-3xl border border-emerald-900/10 bg-white p-6 shadow-sm sm:p-8">
            <nav aria-label="Breadcrumb" class="mb-6 text-xs font-semibold text-slate-500">
                <a href="{{ route('home') }}" class="hover:text-desa-green">Beranda</a>
                <span class="mx-2">/</span>
                <a href="{{ route('berita.index') }}" class="hover:text-desa-green">Berita &amp; Kegiatan</a>
                <span class="mx-2">/</span>
                <span class="text-desa-green-dark">Detail</span>
            </nav>

            <header>
                <time datetime="{{ $post->tanggal->toDateString() }}" class="inline-block rounded-full bg-desa-green-light px-3.5 py-1 text-xs font-bold text-desa-green-dark">
                    {{ $post->tanggal->translatedFormat('l, d F Y') }}
                </time>
                <h1 class="mt-4 text-2xl font-extrabold leading-tight text-desa-green-dark sm:text-4xl">
                    {{ $post->judul }}
                </h1>
                <p class="mt-4 text-base leading-relaxed text-slate-600 sm:text-lg">
                    {{ $post->ringkasan }}
                </p>
            </header>
        </div>

        @if($post->coverUrl())
            <figure class="mt-6 overflow-hidden rounded-3xl border border-emerald-900/10 bg-white shadow-sm">
                <img src="{{ $post->coverUrl() }}" alt="{{ $post->judul }}" class="max-h-[460px] w-full object-cover">
            </figure>
        @endif

        <div class="prose prose-emerald mt-8 max-w-none rounded-3xl border border-emerald-900/10 bg-white p-6 shadow-sm sm:p-10 prose-headings:text-desa-green-dark prose-a:text-desa-blue">
            {!! $post->safeHtmlContent() !!}
        </div>

        <div class="mt-8 flex flex-wrap items-center justify-between gap-4">
            <a href="{{ route('berita.index') }}" class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-5 py-3 text-sm font-semibold text-slate-700 hover:bg-slate-100 transition">
                &larr; Kembali ke Daftar Berita
            </a>
            <a href="{{ route('kontak') }}" class="btn-secondary">
                Tanyakan ke Kantor Desa
            </a>
        </div>
    </article>

    @if($relatedPosts->isNotEmpty())
        <section class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8 border-t border-slate-200">
            <h2 class="text-xl font-extrabold text-desa-green-dark">Berita Lainnya</h2>
            <div class="mt-6 grid gap-6 sm:grid-cols-3">
                @foreach($relatedPosts as $item)
                    <article class="card-surface flex flex-col p-5">
                        <time datetime="{{ $item->tanggal->toDateString() }}" class="text-xs font-bold text-desa-blue">
                            {{ $item->tanggal->translatedFormat('d F Y') }}
                        </time>
                        <h3 class="mt-2 text-base font-bold text-desa-green-dark">
                            <a href="{{ route('berita.show', $item->slug) }}" class="hover:text-desa-green transition">
                                {{ $item->judul }}
                            </a>
                        </h3>
                        <p class="mt-2 text-xs leading-relaxed text-slate-600 line-clamp-2">{{ $item->ringkasan }}</p>
                    </article>
                @endforeach
            </div>
        </section>
    @endif
@endsection
