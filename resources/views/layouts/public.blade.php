<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', ($setting->nama_desa ?? 'Website Resmi Desa') . (config('desa.fitur_umkm', false) ? ' - Portal Informasi & UMKM' : ' - Portal Informasi Desa'))</title>
    <meta name="description" content="@yield('meta_description', $setting->tagline ?? (config('desa.fitur_umkm', false) ? 'Portal resmi informasi desa, pelayanan masyarakat, potensi desa, dan direktori UMKM.' : 'Portal resmi informasi desa, pelayanan masyarakat, dan potensi desa.'))">
    <meta name="theme-color" content="#1B7F47">

    <script>
        (function(){try{if(!sessionStorage.getItem('splash_seen')){document.documentElement.classList.add('splash-active');}}catch(e){}})();
    </script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex flex-col font-sans text-slate-800 bg-slate-50">
    {{-- Splash Screen (tampil sekali per sesi) --}}
    @include('partials.splash')

    {{-- Navbar (floating) --}}
    @include('partials.navbar')

    {{-- Main Content --}}
    <main class="flex-1">
        @yield('content')
    </main>

    {{-- Footer --}}
    @include('partials.footer')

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
