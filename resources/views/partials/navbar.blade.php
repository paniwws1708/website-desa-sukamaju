{{-- resources/views/partials/navbar.blade.php --}}
@php
    $navLinks = [
        ['label' => 'Beranda', 'route' => 'home', 'active' => request()->routeIs('home')],
        ['label' => 'Profil', 'route' => 'profil', 'active' => request()->routeIs('profil')],
        ['label' => 'Pemerintah', 'route' => 'pemerintah', 'active' => request()->routeIs('pemerintah')],
        ['label' => 'Potensi', 'route' => 'potensi', 'active' => request()->routeIs('potensi')],
        ['label' => 'UMKM', 'route' => 'umkm', 'active' => request()->routeIs('umkm')],
        ['label' => 'Berita', 'route' => 'berita.index', 'active' => request()->routeIs('berita.*')],
        ['label' => 'Lokasi', 'route' => 'lokasi', 'active' => request()->routeIs('lokasi')],
    ];
@endphp

<style>
    .nv-wrap {
        position: sticky;
        top: 0;
        z-index: 40;
        padding: 14px 16px 0;
        pointer-events: none
    }

    .nv {
        pointer-events: auto;
        max-width: 1200px;
        margin: 0 auto;
        background: #fff;
        border-radius: 999px;
        box-shadow: 0 8px 28px rgba(11, 58, 107, .14);
        padding: 8px 10px 8px 24px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        position: relative
    }

    .nv-brand {
        display: flex;
        align-items: center;
        gap: 10px;
        min-width: 0;
        text-decoration: none
    }

    .nv-logo {
        width: 40px;
        height: 40px;
        border-radius: 12px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        background: linear-gradient(135deg, #1B7F47, #1E6FB8);
        color: #fff
    }

    .nv-name {
        font-weight: 800;
        font-size: 15px;
        color: #14532D;
        line-height: 1.2;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        max-width: 220px
    }

    .nv-sub {
        font-size: 11px;
        color: #64748b;
        font-weight: 500;
        white-space: nowrap
    }

    .nv-links {
        display: flex;
        align-items: center;
        gap: 2px;
        list-style: none;
        margin: 0;
        padding: 0
    }

    .nv-links a {
        display: block;
        padding: 9px 13px;
        border-radius: 999px;
        font-size: 14px;
        font-weight: 600;
        color: #475569;
        text-decoration: none;
        transition: .15s
    }

    .nv-links a:hover {
        background: #F1F5F9;
        color: #14532D
    }

    .nv-links a.active {
        background: #E8F5EC;
        color: #14532D
    }

    .nv-cta {
        display: inline-flex;
        align-items: center;
        padding: 11px 20px;
        border-radius: 999px;
        background: #1B7F47;
        color: #fff;
        font-weight: 700;
        font-size: 14px;
        text-decoration: none;
        white-space: nowrap;
        transition: .15s
    }

    .nv-cta:hover {
        background: #14532D
    }

    .nv-toggle {
        display: none;
        width: 44px;
        height: 44px;
        border-radius: 999px;
        border: 1px solid #e2e8f0;
        background: #fff;
        align-items: center;
        justify-content: center;
        color: #14532D;
        cursor: pointer
    }

    .nv-menu {
        display: flex;
        align-items: center;
        gap: 8px
    }

    @media (max-width:1099px) {
        .nv-toggle {
            display: inline-flex
        }

        .nv-sub {
            display: none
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
            flex-direction: column;
            align-items: stretch
        }

        .nv-menu.open {
            display: flex
        }

        .nv-links {
            flex-direction: column;
            align-items: stretch;
            gap: 4px
        }

        .nv-links a {
            padding: 12px 16px;
            border-radius: 14px
        }

        .nv-links a.active {
            background: #1B7F47;
            color: #fff
        }

        .nv-cta {
            justify-content: center;
            margin-top: 4px
        }
    }
</style>

<div class="nv-wrap">
    <nav class="nv" aria-label="Navigasi Utama">
        <a href="{{ route('home') }}" class="nv-brand">
            <span style="min-width:0">
                <span class="nv-name" style="display:block">{{ $setting->nama_desa ?? 'Website Resmi Desa' }}</span>
                <span class="nv-sub" style="display:block">Portal Resmi Informasi &amp; Ekonomi Warga</span>
            </span>
        </a>

        <button id="nv-toggle" class="nv-toggle" type="button" aria-expanded="false" aria-controls="nv-menu"
            aria-label="Buka menu navigasi">
            <svg id="nv-ico-open" width="22" height="22" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
            </svg>
            <svg id="nv-ico-close" width="22" height="22" fill="none" viewBox="0 0 24 24"
                stroke="currentColor" stroke-width="2" style="display:none">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>

        <div id="nv-menu" class="nv-menu">
            <ul class="nv-links">
                @foreach ($navLinks as $item)
                    <li>
                        <a href="{{ route($item['route']) }}"
                            class="{{ $item['active'] ? 'active' : '' }}">{{ $item['label'] }}</a>
                    </li>
                @endforeach
            </ul>
            <a href="{{ route('kontak') }}" class="nv-cta">Hubungi Kami</a>
        </div>
    </nav>
</div>

<script>
    (function() {
        var btn = document.getElementById('nv-toggle');
        var menu = document.getElementById('nv-menu');
        var ico1 = document.getElementById('nv-ico-open');
        var ico2 = document.getElementById('nv-ico-close');
        if (!btn || !menu) return;
        btn.addEventListener('click', function() {
            var open = menu.classList.toggle('open');
            btn.setAttribute('aria-expanded', open ? 'true' : 'false');
            ico1.style.display = open ? 'none' : '';
            ico2.style.display = open ? '' : 'none';
        });
    })();
</script>
