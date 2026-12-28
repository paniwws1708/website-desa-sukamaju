@extends('layouts.public')

@section('title', 'Direktori UMKM - ' . ($setting->nama_desa ?? 'Website Desa'))

@section('content')
    <x-page-header
        badge="Ekonomi Warga"
        title="Direktori UMKM Desa"
        subtitle="Temukan produk lokal dan jasa unggulan warga desa serta hubungi pemilik usaha langsung melalui WhatsApp."
    />

    <section class="relative z-10 mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8" style="margin-top: -44px; padding-top: 0;">
        {{-- Pencarian & Filter Kategori --}}
        <div class="rounded-2xl border border-emerald-900/10 bg-white p-4 shadow-sm sm:p-6">
            <form action="{{ route('umkm') }}" method="GET" class="grid gap-3 md:grid-cols-12">
                <div class="md:col-span-6">
                    <label for="umkm-search" class="mb-1 block text-xs font-bold uppercase tracking-wider text-slate-500">
                        Cari Usaha atau Produk
                    </label>
                    <input
                        id="umkm-search"
                        type="search"
                        name="q"
                        value="{{ $searchQuery }}"
                        maxlength="100"
                        placeholder="Ketik nama usaha, pemilik, atau produk..."
                        class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-800 focus:border-desa-green focus:bg-white focus:outline-none focus:ring-2 focus:ring-desa-green/20"
                    >
                </div>
                <div class="md:col-span-4">
                    <label for="umkm-category" class="mb-1 block text-xs font-bold uppercase tracking-wider text-slate-500">
                        Kategori
                    </label>
                    <select
                        id="umkm-category"
                        name="kategori"
                        class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-800 focus:border-desa-green focus:bg-white focus:outline-none focus:ring-2 focus:ring-desa-green/20"
                    >
                        <option value="">Semua Kategori</option>
                        @foreach($categories as $category)
                            <option value="{{ $category }}" @selected($selectedCategory === $category)>
                                {{ $category }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="md:col-span-2 flex items-end gap-2">
                    <button type="submit" class="btn-primary w-full py-3">
                        Cari
                    </button>
                </div>
            </form>

            @if($searchQuery !== '' || $selectedCategory !== '')
                <div class="mt-4 flex flex-wrap items-center justify-between gap-2 border-t border-slate-100 pt-3 text-xs text-slate-600">
                    <p>
                        Menampilkan <strong>{{ $umkms->total() }}</strong> hasil
                        @if($searchQuery !== '') untuk "<span class="font-semibold">{{ $searchQuery }}</span>"@endif
                        @if($selectedCategory !== '') pada kategori <span class="font-semibold">{{ $selectedCategory }}</span>@endif
                    </p>
                    <a href="{{ route('umkm') }}" class="font-bold text-desa-blue hover:underline">
                        Reset Pencarian
                    </a>
                </div>
            @endif
        </div>

        {{-- Daftar Kartu UMKM --}}
        @if($umkms->isEmpty())
            <div class="mt-8 rounded-2xl border border-emerald-900/10 bg-white p-10 text-center">
                <p class="text-base font-bold text-desa-green-dark">Usaha UMKM tidak ditemukan</p>
                <p class="mt-1 text-sm text-slate-500">Coba ubah kata kunci pencarian atau pilih semua kategori.</p>
                <a href="{{ route('umkm') }}" class="btn-secondary mt-5">Lihat Semua UMKM</a>
            </div>
        @else
            <div class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach($umkms as $item)
                    <article class="card-surface flex flex-col">
                        @if($item->fotoUrl())
                            <img src="{{ $item->fotoUrl() }}" alt="{{ $item->nama_usaha }}" loading="lazy" class="h-52 w-full object-cover">
                        @else
                            <div class="flex h-52 items-center justify-center bg-desa-green-light text-desa-green-dark">
                                <svg class="h-14 w-14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 21v-7.5a.75.75 0 01.75-.75h3a.75.75 0 01.75.75V21m-4.5 0H2.36m11.14 0H18m0 0h3.64m-1.39 0V9.349m-16.5 11.65V9.35m0 0a3.001 3.001 0 003.75-.615A2.993 2.993 0 009.75 9.75c.896 0 1.7-.393 2.25-1.016a2.993 2.993 0 002.25 1.016c.896 0 1.7-.393 2.25-1.016a3.001 3.001 0 003.75.614m-16.5 0a3.004 3.004 0 01-.621-4.72L4.318 3.44A1.5 1.5 0 015.378 3h13.243a1.5 1.5 0 011.06.44l1.19 1.189a3 3 0 01-.621 4.72m-13.5 8.65h3.75a.75.75 0 00.75-.75V13.5a.75.75 0 00-.75-.75H6.75a.75.75 0 00-.75.75v3.75c0 .415.336.75.75.75z" />
                                </svg>
                            </div>
                        @endif

                        <div class="flex flex-1 flex-col p-6">
                            <div class="flex items-center justify-between gap-2">
                                <span class="rounded-full bg-blue-50 px-3 py-1 text-xs font-bold text-desa-blue">
                                    {{ $item->kategori }}
                                </span>
                                <span class="text-xs font-bold text-desa-green-dark">
                                    {{ $item->kisaran_harga }}
                                </span>
                            </div>

                            <h2 class="mt-3 text-lg font-extrabold text-desa-green-dark">
                                {{ $item->nama_usaha }}
                            </h2>
                            <p class="mt-1 text-xs font-semibold text-slate-500">
                                Pemilik: {{ $item->pemilik }}
                            </p>
                            <p class="mt-3 text-sm leading-relaxed text-slate-600">
                                {{ $item->deskripsi }}
                            </p>

                            <div class="mt-auto pt-5">
                                @if($item->whatsappUrl())
                                    <a
                                        href="{{ $item->whatsappUrl() }}"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="btn-primary w-full"
                                    >
                                        <x-whatsapp-icon class="h-5 w-5" />
                                        Hubungi via WhatsApp
                                    </a>
                                @endif
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>

            @if($umkms->hasPages())
                <div class="mt-10">
                    {{ $umkms->links() }}
                </div>
            @endif
        @endif
    </section>
@endsection
