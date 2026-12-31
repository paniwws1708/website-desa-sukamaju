{{-- resources/views/partials/navbar.blade.php --}}
@php
    $profilChildren = array_values(array_filter([
        \Illuminate\Support\Facades\Route::has('profil')
            ? ['label' => 'Tentang Desa', 'url' => route('profil'), 'active' => request()->routeIs('profil')]
            : null,
        \Illuminate\Support\Facades\Route::has('profil')
            ? ['label' => 'Visi & Misi', 'url' => route('profil') . '#visi-misi', 'active' => false]
            : null,
        \Illuminate\Support\Facades\Route::has('wilayah')
            ? ['label' => 'Wilayah Desa', 'url' => route('wilayah'), 'active' => request()->routeIs('wilayah')]
            : null,
        \Illuminate\Support\Facades\Route::has('potensi')
            ? ['label' => 'Potensi Desa', 'url' => route('potensi'), 'active' => request()->routeIs('potensi', 'potensi.*')]
            : null,
        \Illuminate\Support\Facades\Route::has('lokasi')
            ? ['label' => 'Peta & Lokasi', 'url' => route('lokasi'), 'active' => request()->routeIs('lokasi')]
            : null,
    ]));

    $profilActive = collect($profilChildren)->contains(fn (array $child): bool => $child['active']);

    $navItems = array_values(array_filter([
        \Illuminate\Support\Facades\Route::has('home')
            ? ['label' => 'Beranda', 'route' => 'home', 'active' => request()->routeIs('home')]
            : null,
        ! empty($profilChildren)
            ? ['label' => 'Profil Desa', 'id' => 'profil-desa', 'active' => $profilActive, 'children' => $profilChildren]
            : null,
        \Illuminate\Support\Facades\Route::has('pemerintah')
            ? ['label' => 'Pemerintah Desa', 'route' => 'pemerintah', 'active' => request()->routeIs('pemerintah')]
            : null,
        \Illuminate\Support\Facades\Route::has('berita.index')
            ? ['label' => 'Berita', 'route' => 'berita.index', 'active' => request()->routeIs('berita.*')]
            : null,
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

    /* Kartu navbar: kiri (nama desa) | tengah (menu) | kanan (tombol) */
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
        overflow: visible;
    }

    /* Nama desa (kiri) */
    .nv-brand {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        font-weight: 800;
        font-size: 24px;
        letter-spacing: -.02em;
        color: #1B7F47;
        text-decoration: none;
        white-space: nowrap;
        justify-self: start;
    }

    .nv-brand-logo {
        height: 32px;
        width: auto;
        max-width: 36px;
        object-fit: contain;
        flex-shrink: 0;
        display: block;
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

    .nv-links > li {
        position: relative;
    }

    .nv-links > li > a,
    .nv-dd-trigger {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 8px 14px;
        border-radius: 12px;
        font-size: 14px;
        font-weight: 500;
        color: #1f2937;
        text-decoration: none;
        white-space: nowrap;
        background: transparent;
        border: none;
        font-family: inherit;
        cursor: pointer;
        transition: .15s;
    }

    .nv-links > li > a:hover,
    .nv-dd-trigger:hover {
        background: #F1F5F9;
        color: #14532D;
    }

    .nv-links > li > a.active,
    .nv-dd-trigger.active {
        color: #1B7F47;
        font-weight: 700;
    }

    .nv-dd-trigger:focus-visible,
    .nv-dd-link:focus-visible,
    .nv-links > li > a:focus-visible {
        outline: 2px solid #1B7F47;
        outline-offset: 2px;
    }

    .nv-dd-chevron {
        width: 14px;
        height: 14px;
        flex-shrink: 0;
        transition: transform .18s ease;
    }

    .nv-dd.is-open .nv-dd-chevron {
        transform: rotate(180deg);
    }

    /* Panel Dropdown Desktop */
    .nv-dd-panel {
        position: absolute;
        top: calc(100% + 8px);
        left: 0;
        min-width: 220px;
        z-index: 50;
        background: #fff;
        border: 1px solid rgba(15, 23, 42, .08);
        border-radius: 14px;
        box-shadow: 0 14px 32px rgba(15, 23, 42, .12), 0 2px 6px rgba(15, 23, 42, .06);
        padding: 6px;
        list-style: none;
        margin: 0;
        opacity: 0;
        transform: translateY(6px);
        pointer-events: none;
        visibility: hidden;
        transition: opacity .18s ease, transform .18s ease, visibility .18s ease;
    }

    .nv-dd.is-open .nv-dd-panel {
        opacity: 1;
        transform: translateY(0);
        pointer-events: auto;
        visibility: visible;
    }

    .nv-dd-link {
        position: relative;
        display: flex;
        align-items: center;
        padding: 10px 14px;
        border-radius: 10px;
        font-size: 14px;
        font-weight: 500;
        color: #1f2937;
        text-decoration: none;
        transition: background-color .15s ease, color .15s ease;
    }

    .nv-dd-link:hover {
        background: #E8F5EC;
        color: #1B7F47;
    }

    .nv-dd-link.active {
        background: #E8F5EC;
        color: #1B7F47;
        font-weight: 700;
        padding-left: 18px;
    }

    .nv-dd-link.active::before {
        content: '';
        position: absolute;
        left: 8px;
        top: 50%;
        transform: translateY(-50%);
        width: 3px;
        height: 16px;
        border-radius: 999px;
        background: #1B7F47;
    }

    /* Kanan: tombol */
    .nv-right {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 14px;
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

    /* Layar kecil: menu jadi dropdown & akordeon */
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
            z-index: 50;
        }

        .nv-menu.open {
            display: block;
        }

        .nv-links {
            flex-direction: column;
            align-items: stretch;
            gap: 4px;
        }

        .nv-links > li > a,
        .nv-dd-trigger {
            width: 100%;
            justify-content: space-between;
            padding: 12px 16px;
            border-radius: 14px;
        }

        .nv-links > li > a.active {
            background: #1B7F47;
            color: #fff;
        }

        .nv-dd-trigger.active {
            background: #E8F5EC;
            color: #1B7F47;
        }

        /* Akordeon mobile */
        .nv-dd-panel {
            position: static;
            min-width: 0;
            border: none;
            box-shadow: none;
            background: transparent;
            border-radius: 0;
            padding: 0 0 0 12px;
            margin: 0 0 0 16px;
            border-left: 2px solid #e2e8f0;
            max-height: 0;
            overflow: hidden;
            opacity: 0;
            transform: none;
            visibility: visible;
            pointer-events: auto;
            transition: max-height .24s ease, opacity .2s ease, margin .2s ease;
        }

        .nv-dd.is-open .nv-dd-panel {
            max-height: 360px;
            opacity: 1;
            margin-top: 4px;
            margin-bottom: 6px;
        }

        .nv-dd-link {
            padding: 10px 14px;
            border-radius: 10px;
        }

        .nv-right {
            display: block;
            margin-top: 8px;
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

    @media (prefers-reduced-motion: reduce) {
        .nv-dd-chevron,
        .nv-dd-panel,
        .nv-dd-link {
            transition: none !important;
        }
        .nv-dd-panel {
            transform: none !important;
        }
    }
</style>

<div class="nv-wrap">
    <nav class="nv" aria-label="Navigasi Utama">

        {{-- Kiri: logo + nama desa --}}
        <a href="{{ route('home') }}" class="nv-brand">
            <img src="{{ \App\Models\Setting::logoUrl($setting ?? null) }}" alt="Logo {{ $setting->nama_desa ?? 'Desa Sukamaju' }}" class="nv-brand-logo">
            <span>{{ $setting->nama_desa ?? 'Desa Sukamaju' }}</span>
        </a>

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
                @foreach($navItems as $item)
                    @if(!empty($item['children']))
                        <li class="nv-dd" data-dropdown>
                            <button
                                type="button"
                                class="nv-dd-trigger {{ $item['active'] ? 'active' : '' }}"
                                aria-haspopup="true"
                                aria-expanded="false"
                                aria-controls="nv-dd-{{ $item['id'] }}"
                            >
                                <span>{{ $item['label'] }}</span>
                                <svg class="nv-dd-chevron" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 7.5l5 5 5-5" />
                                </svg>
                            </button>
                            <ul id="nv-dd-{{ $item['id'] }}" class="nv-dd-panel" role="menu">
                                @foreach($item['children'] as $child)
                                    <li role="none">
                                        <a href="{{ $child['url'] }}" role="menuitem" class="nv-dd-link {{ $child['active'] ? 'active' : '' }}">
                                            {{ $child['label'] }}
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        </li>
                    @else
                        <li>
                            <a href="{{ route($item['route']) }}" class="{{ $item['active'] ? 'active' : '' }}">{{ $item['label'] }}</a>
                        </li>
                    @endif
                @endforeach
            </ul>

            {{-- Kanan: tombol --}}
            <div class="nv-right">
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
        var isDesktop = function () {
            return window.matchMedia && window.matchMedia('(min-width: 1100px)').matches;
        };

        var dropdowns = Array.prototype.slice.call(document.querySelectorAll('[data-dropdown]'));

        function setOpen(dd, open) {
            var trigger = dd.querySelector('.nv-dd-trigger');
            dd.classList.toggle('is-open', open);
            if (trigger) {
                trigger.setAttribute('aria-expanded', open ? 'true' : 'false');
            }
        }

        function closeAll(except) {
            dropdowns.forEach(function (dd) {
                if (dd !== except) setOpen(dd, false);
            });
        }

        dropdowns.forEach(function (dd) {
            var trigger = dd.querySelector('.nv-dd-trigger');
            var closeTimer = null;

            function cancelClose() {
                if (closeTimer) {
                    clearTimeout(closeTimer);
                    closeTimer = null;
                }
            }

            if (trigger) {
                trigger.addEventListener('click', function (e) {
                    e.stopPropagation();
                    var next = !dd.classList.contains('is-open');
                    closeAll(dd);
                    setOpen(dd, next);
                });
            }

            dd.addEventListener('mouseenter', function () {
                if (!isDesktop()) return;
                cancelClose();
                closeAll(dd);
                setOpen(dd, true);
            });

            dd.addEventListener('mouseleave', function () {
                if (!isDesktop()) return;
                cancelClose();
                closeTimer = setTimeout(function () {
                    setOpen(dd, false);
                }, 150);
            });

            dd.addEventListener('focusout', function (e) {
                if (!dd.contains(e.relatedTarget)) {
                    setOpen(dd, false);
                }
            });
        });

        document.addEventListener('click', function (e) {
            dropdowns.forEach(function (dd) {
                if (!dd.contains(e.target)) {
                    setOpen(dd, false);
                }
            });
        });

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') {
                dropdowns.forEach(function (dd) {
                    if (dd.classList.contains('is-open')) {
                        setOpen(dd, false);
                        var trigger = dd.querySelector('.nv-dd-trigger');
                        if (trigger && isDesktop()) trigger.focus();
                    }
                });
            }
        });

        if (btn && menu) {
            btn.addEventListener('click', function () {
                var open = menu.classList.toggle('open');
                btn.setAttribute('aria-expanded', open ? 'true' : 'false');
                ico1.style.display = open ? 'none' : '';
                ico2.style.display = open ? '' : 'none';
                if (!open) closeAll();
            });
        }
    })();
</script>
