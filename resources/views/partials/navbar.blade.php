{{-- resources/views/partials/navbar.blade.php --}}
@php
    $fiturUmkm = (bool) config('desa.fitur_umkm', false);
    $navLinks = array_values(array_filter([
        ['label' => 'Beranda',    'route' => 'home',         'active' => request()->routeIs('home')],
        ['label' => 'Profil',     'route' => 'profil',       'active' => request()->routeIs('profil')],
        ['label' => 'Pemerintah', 'route' => 'pemerintah',   'active' => request()->routeIs('pemerintah')],
        ['label' => 'Potensi',    'route' => 'potensi',      'active' => request()->routeIs('potensi')],
        $fiturUmkm ? ['label' => 'UMKM', 'route' => 'umkm', 'active' => request()->routeIs('umkm')] : null,
        ['label' => 'Berita',     'route' => 'berita.index', 'active' => request()->routeIs('berita.*')],
        ['label' => 'Lokasi',     'route' => 'lokasi',       'active' => request()->routeIs('lokasi')],
    ]));
@endphp

<style>
    /* Pembungkus: menempel di atas saat scroll */
    .nv-wrap {
        position: sticky;
        top: 0;
        z-index: 40;
        padding: 14px 16px 0;
        pointer-events: none;
    }

    /* Kartu navbar: kiri (nama desa) | tengah (menu) | kanan (cari + tombol) */
    .nv {
        pointer-events: auto;
        max-width: 1200px;
        margin: 0 auto;
        background: rgba(255, 255, 255, .96);
        border-radius: 24px;
        border: 1px solid rgba(15, 23, 42, .08);
        box-shadow: 0 6px 20px rgba(15, 23, 42, .10), 0 1px 3px rgba(15, 23, 42, .08);
        padding: 10px 14px 10px 28px;
        display: grid;
        grid-template-columns: 1fr auto 1fr;
        align-items: center;
        gap: 16px;
        position: relative;
    }

    /* Nama desa (kiri) */
    .nv-brand {
        font-weight: 800;
        font-size: 24px;
        letter-spacing: -.02em;
        color: #1B7F47;
        text-decoration: none;
        white-space: nowrap;
        justify-self: start;
    }

    /* Menu (tengah) */
    .nv-links {
        display: flex;
        align-items: center;
        gap: 6px;
        list-style: none;
        margin: 0;
        padding: 0;
    }

    .nv-links a {
        display: block;
        padding: 8px 14px;
        border-radius: 12px;
        font-size: 14px;
        font-weight: 500;
        color: #1f2937;
        text-decoration: none;
        transition: .15s;
    }

    .nv-links a:hover {
        background: #F1F5F9;
        color: #14532D;
    }

    .nv-links a.active {
        color: #1B7F47;
        font-weight: 700;
    }

    /* Kanan: ikon cari, garis pemisah, tombol */
    .nv-right {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 14px;
    }

    .nv-search {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 36px;
        height: 36px;
        border-radius: 999px;
        color: #1f2937;
        transition: .15s;
    }

    .nv-search:hover {
        background: #F1F5F9;
    }

    .nv-divider {
        width: 1px;
        height: 28px;
        background: #e2e8f0;
    }

    .nv-cta {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 11px 20px;
        border-radius: 999px;
        background: #1B7F47;
        color: #fff;
        font-weight: 700;
        font-size: 14px;
        text-decoration: none;
        white-space: nowrap;
        transition: .15s;
    }

    .nv-cta:hover {
        background: #14532D;
    }

    /* Tombol hamburger (hanya tampil di layar kecil) */
    .nv-toggle {
        display: none;
        width: 44px;
        height: 44px;
        border-radius: 14px;
        border: 1px solid #e2e8f0;
        background: #fff;
        align-items: center;
        justify-content: center;
        color: #14532D;
        cursor: pointer;
    }

    /* Layar kecil: menu jadi dropdown */
    @media (max-width: 1099px) {
        .nv {
            grid-template-columns: 1fr auto;
            padding: 10px 12px 10px 20px;
        }

        .nv-toggle {
            display: inline-flex;
        }

        .nv-menu {
            display: none;
            position: absolute;
            left: 0;
            right: 0;
            top: calc(100% + 10px);
            background: #fff;
            border-radius: 24px;
            box-shadow: 0 12px 32px rgba(11, 58, 107, .18);
            padding: 12px;
        }

        .nv-menu.open {
            display: block;
        }

        .nv-links {
            flex-direction: column;
            align-items: stretch;
            gap: 4px;
        }

        .nv-links a {
            padding: 12px 16px;
            border-radius: 14px;
        }

        .nv-links a.active {
            background: #1B7F47;
            color: #fff;
        }

        .nv-right {
            display: block;
            margin-top: 8px;
        }

        .nv-search,
        .nv-divider {
            display: none;
        }

        .nv-cta {
            display: flex;
            width: 100%;
            box-sizing: border-box;
            justify-content: center;
        }
    }

    /* Layar lebar: sisi kanan dipindah ke dalam .nv-menu supaya HP tetap rapi */
    @media (min-width: 1100px) {
        .nv-menu {
            display: contents;
        }
    }
</style>

<div class="nv-wrap">
    <nav class="nv" aria-label="Navigasi Utama">

        {{-- Kiri: nama desa --}}
        <a href="{{ route('home') }}" class="nv-brand">{{ $setting->nama_desa ?? 'Desa Sukamaju' }}</a>

        {{-- Tombol hamburger (HP) --}}
        <button id="nv-toggle" class="nv-toggle" type="button" aria-expanded="false" aria-controls="nv-menu" aria-label="Buka menu navigasi">
            <svg id="nv-ico-open" width="22" height="22" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
            </svg>
            <svg id="nv-ico-close" width="22" height="22" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" style="display:none">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>

        <div id="nv-menu" class="nv-menu">
            {{-- Tengah: menu --}}
            <ul class="nv-links">
                @foreach($navLinks as $item)
                    <li>
                        <a href="{{ route($item['route']) }}" class="{{ $item['active'] ? 'active' : '' }}">{{ $item['label'] }}</a>
                    </li>
                @endforeach
            </ul>

            {{-- Kanan: tombol (+ cari UMKM bila fitur aktif) --}}
            <div class="nv-right">
                @if($fiturUmkm)
                    <a href="{{ route('umkm') }}" class="nv-search" aria-label="Cari UMKM">
                        <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 10a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </a>
                    <span class="nv-divider"></span>
                @endif
                <a href="{{ route('kontak') }}" class="nv-cta">
                    <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3l2 5-2.5 1.5a11 11 0 005 5L14 12l5 2v3a2 2 0 01-2 2A14 14 0 013 5z" />
                    </svg>
                    Hubungi Kami
                </a>
            </div>
        </div>
    </nav>
</div>

<script>
    (function () {
        var btn = document.getElementById('nv-toggle');
        var menu = document.getElementById('nv-menu');
        var ico1 = document.getElementById('nv-ico-open');
        var ico2 = document.getElementById('nv-ico-close');
        if (!btn || !menu) return;
        btn.addEventListener('click', function () {
            var open = menu.classList.toggle('open');
            btn.setAttribute('aria-expanded', open ? 'true' : 'false');
            ico1.style.display = open ? 'none' : '';
            ico2.style.display = open ? '' : 'none';
        });
    })();
</script>