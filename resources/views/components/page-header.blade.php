@props(['badge' => 'Informasi Desa', 'title', 'subtitle' => null])

@php
    $displayTitle = html_entity_decode((string) $title, ENT_QUOTES, 'UTF-8');
@endphp

<style>
    .ph-desa {
        position: relative;
        overflow: hidden;
        margin-top: -79px;
        padding-top: 79px;
        color: #fff;
        background:
            linear-gradient(90deg, rgba(10, 60, 32, .90) 0%, rgba(20, 83, 45, .72) 42%, rgba(20, 83, 45, .22) 100%),
            url('/images/hero-desa.jpg') center 60% / cover no-repeat;
    }
    .ph-desa-inner {
        position: relative;
        max-width: 1200px;
        margin: 0 auto;
        padding: 34px 20px 80px;
    }
    .ph-desa-crumb {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 8px;
        font-size: 13px;
        font-weight: 500;
        color: rgba(255, 255, 255, .82);
    }
    .ph-desa-crumb a {
        color: rgba(255, 255, 255, .88);
        text-decoration: none;
        transition: color .15s;
    }
    .ph-desa-crumb a:hover {
        color: #F8C84A;
        text-decoration: underline;
    }
    .ph-desa-crumb-sep {
        opacity: .6;
    }
    .ph-desa-crumb-cur {
        color: #F8C84A;
        font-weight: 600;
    }
    .ph-desa-title {
        margin: 12px 0 0;
        font-size: 36px;
        font-weight: 800;
        line-height: 1.18;
        letter-spacing: -.02em;
        color: #fff;
        text-shadow: 0 2px 12px rgba(10, 40, 22, .32);
    }
    .ph-desa-sub {
        margin: 10px 0 0;
        max-width: 640px;
        font-size: 15px;
        line-height: 1.6;
        color: rgba(255, 255, 255, .90);
        text-shadow: 0 1px 8px rgba(10, 40, 22, .22);
    }
    @media (max-width: 1099px) {
        .ph-desa {
            margin-top: -80px;
            padding-top: 80px;
        }
    }
    @media (max-width: 639px) {
        .ph-desa-inner {
            padding: 28px 20px 76px;
        }
        .ph-desa-title {
            font-size: 28px;
        }
        .ph-desa-sub {
            font-size: 14px;
        }
    }
</style>

<section class="ph-desa">
    <div class="ph-desa-inner">
        <nav class="ph-desa-crumb" aria-label="Breadcrumb">
            <a href="{{ route('home') }}">Beranda</a>
            <span class="ph-desa-crumb-sep" aria-hidden="true">/</span>
            <span class="ph-desa-crumb-cur">{{ $displayTitle }}</span>
        </nav>
        <h1 class="ph-desa-title">
            {{ $displayTitle }}
        </h1>
        @if($subtitle)
            <p class="ph-desa-sub">
                {{ $subtitle }}
            </p>
        @endif
    </div>
</section>
