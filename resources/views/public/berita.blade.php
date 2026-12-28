@extends('layouts.public')

@section('title', 'Berita & Kegiatan - ' . ($setting->nama_desa ?? 'Website Desa'))

@section('content')
    <x-page-header
        badge="Publikasi Desa"
        title="Berita & Kegiatan"
        :subtitle="'Informasi terbaru seputar program kerja, pelayanan, dan kegiatan masyarakat ' . ($setting->nama_desa ?? 'Desa') . '.'"
    />

    <section class="relative z-10 mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8" style="margin-top: -44px; padding-top: 0;">
        <form action="{{ route('berita.index') }}" method="GET" class="mb-8 flex flex-col gap-3 rounded-2xl border border-emerald-900/10 bg-white p-4 shadow-sm sm:flex-row">
            <label for="berita-search" class="sr-only">Cari berita atau kegiatan</label>
            <input
                id="berita-search"
                type="search"
                name="q"
                value="{{ $searchQuery }}"
                maxlength="100"
                placeholder="Cari judul atau ringkasan berita desa..."
                class="flex-1 rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-800 focus:border-desa-green focus:bg-white focus:outline-none focus:ring-2 focus:ring-desa-green/20"
            >
            <button type="submit" class="btn-primary shrink-0">Cari Berita</button>
            @if($searchQuery !== '')
                <a href="{{ route('berita.index') }}" class="inline-flex items-center justify-center rounded-xl border border-slate-200 px-4 py-3 text-sm font-semibold text-slate-600 hover:bg-slate-100">
                    Reset
                </a>
            @endif
        </form>

        @if($posts->isEmpty())
            <div class="rounded-2xl border border-emerald-900/10 bg-white p-10 text-center">
                <p class="text-base font-bold text-desa-green-dark">Belum ada berita yang sesuai</p>
                <p class="mt-1 text-sm text-slate-500">Berita atau pengumuman desa akan tampil di sini setelah diterbitkan.</p>
            </div>
        @else
            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach($posts as $post)
                    <article class="card-surface flex flex-col">
                        @if($post->coverUrl())
                            <a href="{{ route('berita.show', $post->slug) }}" class="block overflow-hidden">
                                <img src="{{ $post->coverUrl() }}" alt="{{ $post->judul }}" loading="lazy" class="h-48 w-full object-cover transition duration-300 hover:scale-105">
                            </a>
                        @endif
                        <div class="flex flex-1 flex-col p-6">
                            <time datetime="{{ $post->tanggal->toDateString() }}" class="text-xs font-bold text-desa-blue">
                                {{ $post->tanggal->translatedFormat('d F Y') }}
                            </time>
                            <h2 class="mt-2 text-lg font-extrabold leading-snug text-desa-green-dark">
                                <a href="{{ route('berita.show', $post->slug) }}" class="hover:text-desa-green transition">
                                    {{ $post->judul }}
                                </a>
                            </h2>
                            <p class="mt-2 text-sm leading-relaxed text-slate-600 line-clamp-3">
                                {{ $post->ringkasan }}
                            </p>
                            <div class="mt-auto pt-4">
                                <a href="{{ route('berita.show', $post->slug) }}" class="text-sm font-bold text-desa-green hover:text-desa-green-dark">
                                    Baca Selengkapnya &rarr;
                                </a>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>

            @if($posts->hasPages())
                <div class="mt-10">
                    {{ $posts->links() }}
                </div>
            @endif
        @endif
    </section>
@endsection
