<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', ($setting->nama_desa ?? 'Website Resmi Desa') . (config('desa.fitur_umkm', false) ? ' - Portal Informasi & UMKM' : ' - Portal Informasi Desa'))</title>
    <meta name="description" content="@yield('meta_description', $setting->tagline ?? (config('desa.fitur_umkm', false) ? 'Portal resmi informasi desa, pelayanan masyarakat, potensi desa, dan direktori UMKM.' : 'Portal resmi informasi desa, pelayanan masyarakat, dan potensi desa.'))">
    <meta name="theme-color" content="#1B7F47">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex flex-col font-sans text-slate-800 bg-slate-50">
    {{-- Navbar (floating) --}}
    @include('partials.navbar')

    {{-- Main Content --}}
    <main class="flex-1">
        @yield('content')
    </main>

    {{-- Footer --}}
    <footer class="mt-16 bg-desa-blue-dark text-slate-200">
        <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
            <div class="grid gap-8 md:grid-cols-3">
                <div>
                    <h2 class="text-lg font-bold text-white">
                        {{ $setting->nama_desa ?? 'Website Resmi Desa' }}
                    </h2>
                    <p class="mt-2 text-sm leading-relaxed text-slate-300">
                        {{ $setting->tagline ?? (config('desa.fitur_umkm', false) ? 'Portal informasi resmi desa, layanan masyarakat, dan etalase UMKM lokal.' : 'Portal informasi resmi desa, layanan masyarakat, dan potensi desa.') }}
                    </p>
                </div>

                <div>
                    <h3 class="text-sm font-bold uppercase tracking-wider text-desa-amber">Tautan Cepat</h3>
                    <ul class="mt-3 grid grid-cols-2 gap-2 text-sm">
                        <li><a href="{{ route('profil') }}" class="hover:text-white transition">Profil Desa</a></li>
                        <li><a href="{{ route('pemerintah') }}" class="hover:text-white transition">Pemerintah Desa</a></li>
                        <li><a href="{{ route('potensi') }}" class="hover:text-white transition">Potensi Desa</a></li>
                        @if(config('desa.fitur_umkm', false))
                            <li><a href="{{ route('umkm') }}" class="hover:text-white transition">Direktori UMKM</a></li>
                        @endif
                        <li><a href="{{ route('berita.index') }}" class="hover:text-white transition">Berita &amp; Kegiatan</a></li>
                        <li><a href="{{ route('lokasi') }}" class="hover:text-white transition">Lokasi &amp; Peta</a></li>
                    </ul>
                </div>

                <div>
                    <h3 class="text-sm font-bold uppercase tracking-wider text-desa-amber">Kantor &amp; Kontak</h3>
                    <div class="mt-3 space-y-2 text-sm text-slate-300">
                        @if($setting?->alamat)
                            <p>{{ $setting->alamat }}</p>
                        @endif
                        @if($setting?->jam_layanan)
                            <p class="text-emerald-200">{{ $setting->jam_layanan }}</p>
                        @endif
                        @if($setting?->email)
                            <p><a href="mailto:{{ $setting->email }}" class="hover:text-white transition">{{ $setting->email }}</a></p>
                        @endif
                        <div class="flex flex-wrap gap-3 pt-2">
                            @if($setting?->whatsappUrl())
                                <a href="{{ $setting->whatsappUrl('Halo Pemerintah Desa, saya ingin bertanya seputar layanan desa.') }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 rounded-lg bg-desa-green px-3.5 py-2 text-xs font-semibold text-white hover:bg-desa-green-dark transition">
                                    <x-whatsapp-icon class="h-4 w-4" />
                                    WhatsApp Desa
                                </a>
                            @endif
                            @if($setting?->safeMapUrl())
                                <a href="{{ $setting->safeMapUrl() }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 rounded-lg bg-desa-blue px-3.5 py-2 text-xs font-semibold text-white hover:opacity-90 transition">
                                    Google Maps
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-10 border-t border-white/10 pt-6 flex flex-col sm:flex-row items-center justify-between gap-2 text-xs text-slate-400">
                <p>&copy; {{ date('Y') }} {{ $setting->nama_desa ?? 'Pemerintah Desa' }}. Seluruh hak cipta dilindungi.</p>
                <a href="{{ url('/admin') }}" class="hover:text-white transition">Masuk Pengelola (Admin/Editor)</a>
            </div>
        </div>
    </footer>

    {{-- Lightbox Modal for Galleries --}}
    <div id="gallery-lightbox" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-950/85 p-4" role="dialog" aria-modal="true" aria-labelledby="gallery-lightbox-title">
        <div class="relative w-full max-w-3xl overflow-hidden rounded-2xl bg-white shadow-2xl">
            <button id="gallery-lightbox-close" type="button" aria-label="Tutup pratinjau foto" class="absolute right-3 top-3 z-10 flex h-10 w-10 items-center justify-center rounded-full bg-slate-900/75 text-white hover:bg-slate-900">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
            <img id="gallery-lightbox-img" src="" alt="" class="max-h-[70vh] w-full bg-slate-100 object-contain">
            <div class="p-4 sm:p-5">
                <h3 id="gallery-lightbox-title" class="text-base font-bold text-desa-green-dark"></h3>
                <p id="gallery-lightbox-caption" class="mt-1 text-sm text-slate-600"></p>
            </div>
        </div>
    </div>
</body>
</html>
