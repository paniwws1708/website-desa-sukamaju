@extends('layouts.public')

@section('title', 'Pemerintah Desa - ' . ($setting->nama_desa ?? 'Website Desa'))

@section('content')
    <x-page-header badge="Struktur Organisasi" title="Pemerintah Desa" :subtitle="'Susunan pimpinan dan perangkat ' . ($setting->nama_desa ?? 'Desa') . ' yang siap melayani masyarakat.'" />

    <style>
        .org-wrap {
            position: relative;
            z-index: 10;
            max-width: 1200px;
            margin: -44px auto 0;
            padding: 0 20px 64px;
        }

        .org-empty {
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            padding: 40px 24px;
            text-align: center;
            color: #475569;
            font-size: 14px;
            box-shadow: 0 4px 16px rgba(15, 23, 42, .05);
        }

        .org-hint {
            margin: 0 0 18px;
            text-align: center;
            font-size: 13px;
            color: #475569;
            background: rgba(255, 255, 255, .92);
            border: 1px solid #e2e8f0;
            border-radius: 999px;
            padding: 7px 16px;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            box-shadow: 0 2px 10px rgba(15, 23, 42, .05);
        }

        .org-hint-row {
            display: flex;
            justify-content: center;
            margin-bottom: 8px;
        }

        /* Kartu Perangkat (button interaktif) */
        .off-card {
            appearance: none;
            -webkit-appearance: none;
            font-family: inherit;
            width: 100%;
            text-align: left;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 14px 16px;
            background: #fff;
            border: 1.5px solid #e2e8f0;
            border-radius: 14px;
            box-shadow: 0 4px 14px rgba(15, 23, 42, .06);
            transition: transform .18s ease, box-shadow .18s ease, border-color .18s ease;
        }

        .off-card:hover,
        .off-card:focus-visible {
            transform: translateY(-5px);
            box-shadow: 0 14px 28px rgba(20, 83, 45, .18);
            border-color: #1B7F47;
            outline: none;
        }

        .off-card:focus-visible {
            box-shadow: 0 14px 28px rgba(20, 83, 45, .18), 0 0 0 3px rgba(27, 127, 71, .28);
        }

        /* Kartu Puncak (Kepala Desa) */
        .off-card--root {
            max-width: 440px;
            padding: 20px 24px;
            gap: 18px;
            background: linear-gradient(135deg, #14532D 0%, #1B7F47 100%);
            border-color: #14532D;
            color: #fff;
            box-shadow: 0 10px 28px rgba(20, 83, 45, .24);
        }

        .off-card--root:hover,
        .off-card--root:focus-visible {
            border-color: #F5B82E;
            box-shadow: 0 18px 34px rgba(20, 83, 45, .32);
        }

        .off-photo {
            width: 62px;
            height: 76px;
            border-radius: 10px;
            overflow: hidden;
            flex-shrink: 0;
            background: #E8F5EC;
            border: 1px solid #d1fae5;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #14532D;
        }

        .off-card--root .off-photo {
            width: 82px;
            height: 104px;
            border-radius: 12px;
            border: 2px solid rgba(245, 184, 46, .75);
            background: rgba(255, 255, 255, .14);
            color: #fff;
        }

        .off-photo img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center top;
            display: block;
        }

        .off-info {
            min-width: 0;
            flex: 1;
        }

        .off-role {
            display: block;
            font-size: 12px;
            font-weight: 700;
            color: #1B7F47;
            letter-spacing: .01em;
            line-height: 1.35;
        }

        .off-card--root .off-role {
            color: #F5B82E;
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: .06em;
        }

        .off-name {
            display: block;
            margin-top: 3px;
            font-size: 15px;
            font-weight: 800;
            color: #0f172a;
            line-height: 1.3;
        }

        .off-card--root .off-name {
            font-size: 20px;
            color: #fff;
        }

        .off-more {
            display: inline-block;
            margin-top: 6px;
            font-size: 11.5px;
            font-weight: 600;
            color: #64748b;
        }

        .off-card--root .off-more {
            color: rgba(255, 255, 255, .82);
        }

        /* Bagan Struktur Berjenjang */
        .org-tree {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 28px;
        }

        .org-root-group {
            width: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .org-root-stem {
            width: 1px;
            height: 28px;
            background: #94a3b8;
        }

        .org-level2 {
            position: relative;
            width: 100%;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 28px;
            padding-top: 24px;
            align-items: start;
        }

        .org-level2.is-single {
            max-width: 520px;
        }

        /* Garis horizontal penghubung antar kolom level 2 */
        .org-level2::before {
            content: '';
            position: absolute;
            top: 0;
            left: calc(50% / var(--lvl2-cols, 2));
            right: calc(50% / var(--lvl2-cols, 2));
            height: 1px;
            background: #94a3b8;
        }

        .org-level2.is-single::before {
            display: none;
        }

        .org-branch {
            position: relative;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        /* Garis vertikal pendek di atas tiap kartu level 2 */
        .org-branch::before {
            content: '';
            position: absolute;
            top: -24px;
            left: 50%;
            width: 1px;
            height: 24px;
            background: #94a3b8;
        }

        .org-branch-card {
            width: 100%;
            max-width: 440px;
        }

        .org-level3-stem {
            width: 1px;
            height: 22px;
            background: #94a3b8;
        }

        .org-level3 {
            width: 100%;
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 12px;
            position: relative;
        }

        .org-level3.is-single {
            grid-template-columns: 1fr;
            max-width: 360px;
        }

        .org-level3 .off-card {
            padding: 12px 12px;
            gap: 10px;
        }

        .org-level3 .off-photo {
            width: 48px;
            height: 60px;
        }

        .org-level3 .off-name {
            font-size: 13.5px;
        }

        .org-level3 .off-role {
            font-size: 11px;
        }

        /* Fallback grid rapi bila belum ada relasi atasan */
        .org-flat-grid {
            width: 100%;
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 16px;
        }

        /* Modal Popup Ngambang */
        @keyframes offFloat {

            0%,
            100% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(-3px);
            }
        }

        .off-modal-backdrop {
            position: fixed;
            inset: 0;
            z-index: 60;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            background: rgba(10, 30, 20, .55);
            backdrop-filter: blur(4px);
            -webkit-backdrop-filter: blur(4px);
            opacity: 0;
            pointer-events: none;
            transition: opacity .2s ease;
        }

        .off-modal-backdrop.is-open {
            opacity: 1;
            pointer-events: auto;
        }

        .off-modal-backdrop.is-closing {
            opacity: 0;
            transition: opacity .18s ease;
        }

        .off-modal-card {
            position: relative;
            width: 100%;
            max-width: 780px;
            max-height: 90vh;
            overflow-y: auto;
            background: #fff;
            border-radius: 22px;
            border: 1px solid rgba(27, 127, 71, .16);
            box-shadow: 0 24px 60px rgba(10, 30, 20, .35);
            padding: 32px;
            display: grid;
            grid-template-columns: 220px 1fr;
            gap: 28px;
            align-items: start;
            transform: scale(.92) translateY(16px);
            opacity: 0;
            transition: transform .28s cubic-bezier(.2, .8, .2, 1), opacity .24s ease;
        }

        .off-modal-backdrop.is-open .off-modal-card {
            transform: scale(1) translateY(0);
            opacity: 1;
        }

        .off-modal-backdrop.is-closing .off-modal-card {
            transform: scale(.94) translateY(10px);
            opacity: 0;
            transition: transform .18s ease, opacity .18s ease;
        }

        .off-modal-close {
            position: absolute;
            top: 14px;
            right: 14px;
            width: 38px;
            height: 38px;
            border-radius: 999px;
            border: 1px solid #e2e8f0;
            background: #fff;
            color: #14532D;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: background .15s, border-color .15s;
        }

        .off-modal-close:hover,
        .off-modal-close:focus-visible {
            background: #E8F5EC;
            border-color: #1B7F47;
            outline: none;
        }

        .off-modal-photo {
            width: 220px;
            aspect-ratio: 3 / 4;
            border-radius: 16px;
            border: 2px solid #1B7F47;
            overflow: hidden;
            background: #E8F5EC;
            box-shadow: 0 12px 28px rgba(20, 83, 45, .18);
            animation: offFloat 4s ease-in-out infinite;
        }

        .off-modal-photo img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center top;
            display: block;
        }

        .off-modal-avatar {
            width: 100%;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #14532D;
        }

        .off-modal-body {
            min-width: 0;
            padding-right: 28px;
        }

        .off-modal-role {
            display: inline-flex;
            align-items: center;
            padding: 5px 12px;
            border-radius: 999px;
            background: #E8F5EC;
            color: #1B7F47;
            font-size: 12px;
            font-weight: 800;
            letter-spacing: .04em;
            text-transform: uppercase;
        }

        .off-modal-name {
            margin: 10px 0 0;
            font-size: 26px;
            font-weight: 800;
            line-height: 1.2;
            color: #14532D;
        }

        .off-modal-village {
            margin: 4px 0 0;
            font-size: 13.5px;
            font-weight: 600;
            color: #0B3A6B;
        }

        .off-modal-meta {
            margin-top: 16px;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
            gap: 10px;
        }

        .off-meta-item {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 10px 12px;
        }

        .off-meta-label {
            display: block;
            font-size: 10.5px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: .06em;
            color: #64748b;
        }

        .off-meta-val {
            display: block;
            margin-top: 2px;
            font-size: 13.5px;
            font-weight: 700;
            color: #0f172a;
            word-break: break-word;
        }

        .off-modal-section {
            margin-top: 18px;
            padding-top: 16px;
            border-top: 1px solid #e2e8f0;
        }

        .off-modal-sec-title {
            margin: 0 0 8px;
            font-size: 12px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: .06em;
            color: #14532D;
        }

        .off-modal-text {
            margin: 0;
            font-size: 14px;
            line-height: 1.65;
            color: #334155;
            white-space: pre-line;
        }

        .off-modal-list {
            margin: 0;
            padding-left: 20px;
            list-style: disc;
            font-size: 14px;
            line-height: 1.6;
            color: #334155;
            display: grid;
            gap: 4px;
        }

        [hidden] {
            display: none !important;
        }

        /* Mobile (<760px) */
        @media (max-width: 759px) {
            .org-wrap {
                padding: 0 16px 48px;
            }

            .org-level2 {
                grid-template-columns: 1fr;
                padding-top: 0;
                gap: 14px;
            }

            .org-level2::before,
            .org-branch::before,
            .org-root-stem,
            .org-level3-stem {
                display: none;
            }

            .org-level3 {
                grid-template-columns: 1fr;
                margin-top: 10px;
                gap: 10px;
            }

            .org-flat-grid {
                grid-template-columns: 1fr;
            }

            .off-card--root {
                max-width: 100%;
                padding: 16px;
            }

            .off-card--root .off-photo {
                width: 68px;
                height: 86px;
            }

            .off-card--root .off-name {
                font-size: 17px;
            }

            .off-modal-card {
                grid-template-columns: 1fr;
                max-height: 85vh;
                padding: 24px 20px;
                gap: 18px;
            }

            .off-modal-photo-col {
                display: flex;
                justify-content: center;
            }

            .off-modal-photo {
                width: 160px;
            }

            .off-modal-body {
                padding-right: 0;
            }

            .off-modal-name {
                font-size: 21px;
            }
        }

        /* Hormati prefers-reduced-motion */
        @media (prefers-reduced-motion: reduce) {

            .off-card,
            .off-modal-backdrop,
            .off-modal-card {
                transition: opacity .15s ease !important;
                transform: none !important;
            }

            .off-card:hover,
            .off-card:focus-visible {
                transform: none !important;
            }

            .off-modal-backdrop {
                backdrop-filter: none !important;
                -webkit-backdrop-filter: none !important;
            }

            .off-modal-photo {
                animation: none !important;
            }
        }
    </style>

    <section class="org-wrap">
        @if ($officials->isEmpty())
            <div class="org-empty">
                Data perangkat desa belum ditambahkan.
            </div>
        @else
            <div class="org-tree">
                @if ($hasHierarchy)
                    @foreach ($roots as $root)
                        @php
                            $level2 = $childrenMap->get($root->id, collect());
                        @endphp
                        <div class="org-root-group">
                            <button type="button" class="off-card off-card--root" data-official-id="{{ $root->id }}"
                                aria-haspopup="dialog">
                                <span class="off-photo">
                                    @if ($root->fotoUrl())
                                        <img src="{{ $root->fotoUrl() }}" alt="{{ $root->nama }}" loading="lazy">
                                    @else
                                        <svg width="34" height="34" fill="none" viewBox="0 0 24 24"
                                            stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.5 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                                        </svg>
                                    @endif
                                </span>
                                <span class="off-info">
                                    <span class="off-role">{{ $root->jabatan }}</span>
                                    <span class="off-name">{{ $root->nama }}</span>
                                    <span class="off-more">Lihat detail &rarr;</span>
                                </span>
                            </button>

                            @if ($level2->isNotEmpty())
                                <div class="org-root-stem" aria-hidden="true"></div>
                                <div class="org-level2 {{ $level2->count() === 1 ? 'is-single' : '' }}"
                                    style="--lvl2-cols: {{ max(1, $level2->count()) }};">
                                    @foreach ($level2 as $mid)
                                        @php
                                            $level3 = $childrenMap->get($mid->id, collect());
                                        @endphp
                                        <div class="org-branch">
                                            <button type="button" class="off-card org-branch-card"
                                                data-official-id="{{ $mid->id }}" aria-haspopup="dialog">
                                                <span class="off-photo">
                                                    @if ($mid->fotoUrl())
                                                        <img src="{{ $mid->fotoUrl() }}" alt="{{ $mid->nama }}"
                                                            loading="lazy">
                                                    @else
                                                        <svg width="26" height="26" fill="none"
                                                            viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"
                                                            aria-hidden="true">
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.5 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                                                        </svg>
                                                    @endif
                                                </span>
                                                <span class="off-info">
                                                    <span class="off-role">{{ $mid->jabatan }}</span>
                                                    <span class="off-name">{{ $mid->nama }}</span>
                                                    <span class="off-more">Lihat detail &rarr;</span>
                                                </span>
                                            </button>

                                            @if ($level3->isNotEmpty())
                                                <div class="org-level3-stem" aria-hidden="true"></div>
                                                <div class="org-level3 {{ $level3->count() === 1 ? 'is-single' : '' }}">
                                                    @foreach ($level3 as $leaf)
                                                        <button type="button" class="off-card"
                                                            data-official-id="{{ $leaf->id }}" aria-haspopup="dialog">
                                                            <span class="off-photo">
                                                                @if ($leaf->fotoUrl())
                                                                    <img src="{{ $leaf->fotoUrl() }}"
                                                                        alt="{{ $leaf->nama }}" loading="lazy">
                                                                @else
                                                                    <svg width="22" height="22" fill="none"
                                                                        viewBox="0 0 24 24" stroke="currentColor"
                                                                        stroke-width="1.5" aria-hidden="true">
                                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                                            d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.5 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                                                                    </svg>
                                                                @endif
                                                            </span>
                                                            <span class="off-info">
                                                                <span class="off-role">{{ $leaf->jabatan }}</span>
                                                                <span class="off-name">{{ $leaf->nama }}</span>
                                                            </span>
                                                        </button>
                                                    @endforeach
                                                </div>
                                            @endif
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    @endforeach
                @else
                    {{-- Mode tanpa relasi parent_id: kartu pertama di puncak, tanpa garis menggantung --}}
                    @php
                        $head = $officials->first();
                        $others = $officials->slice(1)->values();
                    @endphp
                    <button type="button" class="off-card off-card--root" data-official-id="{{ $head->id }}"
                        aria-haspopup="dialog">
                        <span class="off-photo">
                            @if ($head->fotoUrl())
                                <img src="{{ $head->fotoUrl() }}" alt="{{ $head->nama }}" loading="lazy">
                            @else
                                <svg width="34" height="34" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                    stroke-width="1.5" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.5 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                                </svg>
                            @endif
                        </span>
                        <span class="off-info">
                            <span class="off-role">{{ $head->jabatan }}</span>
                            <span class="off-name">{{ $head->nama }}</span>
                            <span class="off-more">Lihat detail &rarr;</span>
                        </span>
                    </button>

                    @if ($others->isNotEmpty())
                        <div class="org-flat-grid">
                            @foreach ($others as $person)
                                <button type="button" class="off-card" data-official-id="{{ $person->id }}"
                                    aria-haspopup="dialog">
                                    <span class="off-photo">
                                        @if ($person->fotoUrl())
                                            <img src="{{ $person->fotoUrl() }}" alt="{{ $person->nama }}"
                                                loading="lazy">
                                        @else
                                            <svg width="26" height="26" fill="none" viewBox="0 0 24 24"
                                                stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.5 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                                            </svg>
                                        @endif
                                    </span>
                                    <span class="off-info">
                                        <span class="off-role">{{ $person->jabatan }}</span>
                                        <span class="off-name">{{ $person->nama }}</span>
                                        <span class="off-more">Lihat detail &rarr;</span>
                                    </span>
                                </button>
                            @endforeach
                        </div>
                    @endif
                @endif
            </div>

        @endif
    </section>

    @if ($officials->isNotEmpty())
        {{-- Satu elemen popup bersama di luar stacking context org-wrap agar selalu di atas navbar --}}
        <div id="off-modal-backdrop" class="off-modal-backdrop" role="dialog" aria-modal="true"
            aria-labelledby="off-modal-name" hidden>
            <div class="off-modal-card" tabindex="-1">
                <button id="off-modal-close" type="button" class="off-modal-close" aria-label="Tutup popup">
                    <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                        stroke-width="2.2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>

                <div class="off-modal-photo-col">
                    <div class="off-modal-photo">
                        <img id="off-modal-img" src="" alt="" hidden>
                        <div id="off-modal-avatar" class="off-modal-avatar" aria-hidden="true">
                            <svg width="64" height="64" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                stroke-width="1.4">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.5 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                            </svg>
                        </div>
                    </div>
                </div>

                <div class="off-modal-body">
                    <span id="off-modal-role" class="off-modal-role"></span>
                    <h2 id="off-modal-name" class="off-modal-name"></h2>
                    <p id="off-modal-village" class="off-modal-village"></p>

                    <div id="off-modal-meta" class="off-modal-meta" hidden>
                        <div id="off-wrap-masa" class="off-meta-item" hidden>
                            <span class="off-meta-label">Masa Jabatan</span>
                            <span id="off-modal-masa" class="off-meta-val"></span>
                        </div>
                        <div id="off-wrap-pendidikan" class="off-meta-item" hidden>
                            <span class="off-meta-label">Pendidikan</span>
                            <span id="off-modal-pendidikan" class="off-meta-val"></span>
                        </div>
                    </div>

                    <div id="off-wrap-profil" class="off-modal-section" hidden>
                        <h3 class="off-modal-sec-title">Profil Singkat</h3>
                        <p id="off-modal-profil" class="off-modal-text"></p>
                    </div>

                    <div id="off-wrap-tugas" class="off-modal-section" hidden>
                        <h3 class="off-modal-sec-title">Tugas Pokok &amp; Fungsi</h3>
                        <ul id="off-modal-tugas" class="off-modal-list"></ul>
                    </div>

                    <div id="off-wrap-kontak" class="off-modal-section" hidden>
                        <h3 class="off-modal-sec-title">Kontak Publik</h3>
                        <p id="off-modal-kontak" class="off-modal-text"></p>
                    </div>
                </div>
            </div>
        </div>

        <script type="application/json" id="officials-data">@json($payloads)</script>
        <script>
            (function() {
                var dataEl = document.getElementById('officials-data');
                var backdrop = document.getElementById('off-modal-backdrop');
                var closeBtn = document.getElementById('off-modal-close');
                if (!dataEl || !backdrop || !closeBtn) return;

                var records = {};
                try {
                    records = JSON.parse(dataEl.textContent || '{}');
                } catch (e) {
                    records = {};
                }

                var cardEl = backdrop.querySelector('.off-modal-card');
                var imgEl = document.getElementById('off-modal-img');
                var avatarEl = document.getElementById('off-modal-avatar');
                var roleEl = document.getElementById('off-modal-role');
                var nameEl = document.getElementById('off-modal-name');
                var villageEl = document.getElementById('off-modal-village');

                var metaWrap = document.getElementById('off-modal-meta');
                var masaWrap = document.getElementById('off-wrap-masa');
                var masaEl = document.getElementById('off-modal-masa');
                var pendWrap = document.getElementById('off-wrap-pendidikan');
                var pendEl = document.getElementById('off-modal-pendidikan');

                var profilWrap = document.getElementById('off-wrap-profil');
                var profilEl = document.getElementById('off-modal-profil');
                var tugasWrap = document.getElementById('off-wrap-tugas');
                var tugasEl = document.getElementById('off-modal-tugas');
                var kontakWrap = document.getElementById('off-wrap-kontak');
                var kontakEl = document.getElementById('off-modal-kontak');

                var lastTrigger = null;
                var closeTimer = null;

                function getFocusable() {
                    return Array.prototype.slice.call(
                        backdrop.querySelectorAll(
                            'button, [href], input, select, textarea, [tabindex]:not([tabindex="-1"])')
                    ).filter(function(el) {
                        return !el.disabled && !el.hidden && el.offsetParent !== null;
                    });
                }

                function openModal(id, trigger) {
                    var item = records[String(id)];
                    if (!item) return;

                    if (closeTimer) {
                        clearTimeout(closeTimer);
                        closeTimer = null;
                    }

                    lastTrigger = trigger || null;

                    // Isi data secara aman menggunakan textContent (tanpa innerHTML)
                    nameEl.textContent = item.nama || '';
                    roleEl.textContent = item.jabatan || '';
                    villageEl.textContent = item.nama_desa || '';

                    if (item.foto) {
                        imgEl.src = item.foto;
                        imgEl.alt = item.nama || '';
                        imgEl.hidden = false;
                        avatarEl.hidden = true;
                    } else {
                        imgEl.src = '';
                        imgEl.alt = '';
                        imgEl.hidden = true;
                        avatarEl.hidden = false;
                    }

                    var hasMasa = !!(item.masa_jabatan && item.masa_jabatan.trim() !== '');
                    var hasPend = !!(item.pendidikan && item.pendidikan.trim() !== '');
                    masaEl.textContent = hasMasa ? item.masa_jabatan : '';
                    masaWrap.hidden = !hasMasa;
                    pendEl.textContent = hasPend ? item.pendidikan : '';
                    pendWrap.hidden = !hasPend;
                    metaWrap.hidden = !hasMasa && !hasPend;

                    var hasProfil = !!(item.profil_singkat && item.profil_singkat.trim() !== '');
                    profilEl.textContent = hasProfil ? item.profil_singkat : '';
                    profilWrap.hidden = !hasProfil;

                    while (tugasEl.firstChild) {
                        tugasEl.removeChild(tugasEl.firstChild);
                    }
                    var tugasList = Array.isArray(item.tugas_fungsi) ? item.tugas_fungsi : [];
                    if (tugasList.length > 0) {
                        tugasList.forEach(function(line) {
                            var li = document.createElement('li');
                            li.textContent = line;
                            tugasEl.appendChild(li);
                        });
                        tugasWrap.hidden = false;
                    } else {
                        tugasWrap.hidden = true;
                    }

                    var hasKontak = !!(item.kontak_publik && item.kontak_publik.trim() !== '');
                    kontakEl.textContent = hasKontak ? item.kontak_publik : '';
                    kontakWrap.hidden = !hasKontak;

                    backdrop.hidden = false;
                    backdrop.classList.remove('is-closing');
                    document.body.style.overflow = 'hidden';

                    // Force reflow agar transisi masuk selalu berjalan
                    void backdrop.offsetWidth;
                    backdrop.classList.add('is-open');
                    if (cardEl) cardEl.scrollTop = 0;

                    closeBtn.focus();
                }

                function closeModal() {
                    if (backdrop.hidden || backdrop.classList.contains('is-closing')) return;
                    backdrop.classList.remove('is-open');
                    backdrop.classList.add('is-closing');

                    closeTimer = setTimeout(function() {
                        backdrop.hidden = true;
                        backdrop.classList.remove('is-closing');
                        document.body.style.overflow = '';
                        if (lastTrigger && typeof lastTrigger.focus === 'function') {
                            lastTrigger.focus();
                        }
                        lastTrigger = null;
                    }, 190);
                }

                document.querySelectorAll('[data-official-id]').forEach(function(btn) {
                    btn.addEventListener('click', function() {
                        openModal(btn.getAttribute('data-official-id'), btn);
                    });
                });

                closeBtn.addEventListener('click', closeModal);

                backdrop.addEventListener('click', function(e) {
                    if (e.target === backdrop) {
                        closeModal();
                    }
                });

                document.addEventListener('keydown', function(e) {
                    if (backdrop.hidden) return;
                    if (e.key === 'Escape') {
                        e.preventDefault();
                        closeModal();
                        return;
                    }
                    if (e.key === 'Tab') {
                        var focusable = getFocusable();
                        if (focusable.length === 0) return;
                        var first = focusable[0];
                        var last = focusable[focusable.length - 1];
                        if (e.shiftKey && document.activeElement === first) {
                            e.preventDefault();
                            last.focus();
                        } else if (!e.shiftKey && document.activeElement === last) {
                            e.preventDefault();
                            first.focus();
                        }
                    }
                });
            })();
        </script>
    @endif
@endsection
