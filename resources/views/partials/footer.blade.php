@php
    $namaDesaFooter = $setting->nama_desa ?? 'Desa Sukamaju';
    $copyrightNama = str_starts_with(mb_strtolower($namaDesaFooter, 'UTF-8'), 'desa ')
        ? 'Pemerintah ' . $namaDesaFooter
        : 'Pemerintah Desa ' . $namaDesaFooter;
    $waFooterUrl = $setting?->whatsappUrl('Halo ' . $copyrightNama . ', saya ingin menanyakan informasi layanan desa.');
    $mapLinkUrl = $setting?->safeMapUrl();
    $mapEmbedUrl = $setting?->safeEmbedMapUrl();
    $fbUrl = $setting?->safeFacebookUrl();
    $igUrl = $setting?->safeInstagramUrl();
    $hasAnyFeedbackError = isset($errors) && $errors->feedback->any();
@endphp

<footer id="kritik-saran" class="ft-desa mt-16 text-white">
    <div class="ft-container">
        <div class="ft-grid">
            {{-- KIRI: Form Kritik & Saran --}}
            <div class="ft-card ft-col-form">
                <h3 class="ft-card-title">Berikan Kritik &amp; Saran</h3>

                @if(session('feedback_success'))
                    <div class="ft-alert ft-alert--ok" role="status">
                        {{ session('feedback_success') }}
                    </div>
                @endif

                @if($hasAnyFeedbackError)
                    <div class="ft-alert ft-alert--err" role="alert">
                        Mohon periksa kembali isian formulir di bawah ini.
                    </div>
                @endif

                <form action="{{ route('kritik.store') }}" method="POST" class="ft-form" novalidate>
                    @csrf
                    {{-- Honeypot anti-spam --}}
                    <div class="ft-hp" aria-hidden="true">
                        <label for="ft-website">Website</label>
                        <input id="ft-website" type="text" name="website" value="" tabindex="-1" autocomplete="off">
                    </div>

                    <div>
                        <label for="ft-nama" class="ft-label">Nama <span class="ft-req">*</span></label>
                        <input
                            id="ft-nama"
                            type="text"
                            name="nama"
                            value="{{ old('nama') }}"
                            required
                            maxlength="80"
                            placeholder="Nama Anda"
                            class="ft-input"
                        >
                        @if(isset($errors) && $errors->feedback->has('nama'))
                            <p class="ft-err-msg">{{ $errors->feedback->first('nama') }}</p>
                        @endif
                    </div>

                    <div class="ft-form-row">
                        <div>
                            <label for="ft-email" class="ft-label">Email <span class="ft-opt">(opsional)</span></label>
                            <input
                                id="ft-email"
                                type="email"
                                name="email"
                                value="{{ old('email') }}"
                                maxlength="120"
                                placeholder="nama@email.com"
                                class="ft-input"
                            >
                            @if(isset($errors) && $errors->feedback->has('email'))
                                <p class="ft-err-msg">{{ $errors->feedback->first('email') }}</p>
                            @endif
                        </div>

                        <div>
                            <label for="ft-telepon" class="ft-label">No. Telepon <span class="ft-opt">(opsional)</span></label>
                            <input
                                id="ft-telepon"
                                type="text"
                                name="telepon"
                                value="{{ old('telepon') }}"
                                maxlength="20"
                                placeholder="08xxxxxxxxxx"
                                class="ft-input"
                            >
                            @if(isset($errors) && $errors->feedback->has('telepon'))
                                <p class="ft-err-msg">{{ $errors->feedback->first('telepon') }}</p>
                            @endif
                        </div>
                    </div>

                    <div>
                        <label for="ft-pesan" class="ft-label">Pesan <span class="ft-req">*</span></label>
                        <textarea
                            id="ft-pesan"
                            name="pesan"
                            rows="3"
                            required
                            minlength="10"
                            maxlength="1000"
                            placeholder="Tuliskan kritik, saran, atau masukan untuk desa..."
                            class="ft-input ft-textarea"
                        >{{ old('pesan') }}</textarea>
                        @if(isset($errors) && $errors->feedback->has('pesan'))
                            <p class="ft-err-msg">{{ $errors->feedback->first('pesan') }}</p>
                        @endif
                    </div>

                    <button type="submit" class="ft-btn-submit">
                        Kirim Pesan
                    </button>
                </form>
            </div>

            {{-- TENGAH: Identitas Desa --}}
            <div class="ft-col-identity">
                <div class="ft-brand-wrap">
                    <div class="ft-logo">
                        <img
                            src="{{ \App\Models\Setting::logoUrl($setting ?? null) }}"
                            alt="Logo {{ $namaDesaFooter }}"
                            class="ft-logo-img"
                            width="40"
                            height="40"
                            loading="lazy"
                        >
                    </div>
                    <h2 class="ft-brand-name">{{ $namaDesaFooter }}</h2>
                </div>

                @if(filled($setting?->alamat))
                    <p class="ft-info-text">{{ $setting->alamat }}</p>
                @endif

                <div class="ft-info-list">
                    @if(filled($setting?->jam_layanan))
                        <p class="ft-info-item">
                            <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6l4 2m6-2a10 10 0 11-20 0 10 10 0 0120 0z" />
                            </svg>
                            <span>{{ $setting->jam_layanan }}</span>
                        </p>
                    @endif

                    @if(filled($setting?->email))
                        <p class="ft-info-item">
                            <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l9 6 9-6M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                            <a href="mailto:{{ $setting->email }}" class="ft-link">{{ $setting->email }}</a>
                        </p>
                    @endif

                    @if($waFooterUrl)
                        <p class="ft-info-item">
                            <x-whatsapp-icon class="h-4 w-4 shrink-0 text-emerald-300" />
                            <a href="{{ $waFooterUrl }}" target="_blank" rel="noopener noreferrer" class="ft-link">
                                WhatsApp Resmi ({{ \App\Support\WhatsAppHelper::format($setting->whatsapp) }})
                            </a>
                        </p>
                    @endif
                </div>

                @if($fbUrl || $waFooterUrl || $igUrl)
                    <div class="ft-socials" aria-label="Media sosial desa">
                        @if($fbUrl)
                            <a href="{{ $fbUrl }}" target="_blank" rel="noopener noreferrer" class="ft-social-btn" aria-label="Facebook">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                    <path d="M13.5 22v-8h2.7l.4-3h-3.1V9.1c0-.9.3-1.5 1.6-1.5h1.6V4.9c-.3 0-1.3-.1-2.4-.1-2.4 0-4 1.5-4 4.1V11H7.6v3h2.7v8h3.2z"/>
                                </svg>
                            </a>
                        @endif

                        @if($waFooterUrl)
                            <a href="{{ $waFooterUrl }}" target="_blank" rel="noopener noreferrer" class="ft-social-btn ft-social-btn--wa" aria-label="WhatsApp">
                                <x-whatsapp-icon class="h-[18px] w-[18px]" />
                            </a>
                        @endif

                        @if($igUrl)
                            <a href="{{ $igUrl }}" target="_blank" rel="noopener noreferrer" class="ft-social-btn" aria-label="Instagram">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <rect x="3" y="3" width="18" height="18" rx="5" ry="5"/>
                                    <circle cx="12" cy="12" r="4"/>
                                    <circle cx="17.5" cy="6.5" r="1" fill="currentColor" stroke="none"/>
                                </svg>
                            </a>
                        @endif
                    </div>
                @endif
            </div>

            {{-- KANAN: Peta Wilayah Desa --}}
            <div class="ft-card ft-col-map">
                <h3 class="ft-card-title">Peta Wilayah Desa</h3>

                @if($mapEmbedUrl)
                    <div class="ft-map-frame">
                        <iframe
                            src="{{ $mapEmbedUrl }}"
                            title="Peta Wilayah {{ $namaDesaFooter }}"
                            width="100%"
                            height="280"
                            style="border:0; display:block;"
                            allowfullscreen=""
                            loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade"
                        ></iframe>
                    </div>
                @else
                    <div class="ft-map-placeholder">
                        <svg width="36" height="36" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z" />
                        </svg>
                        <p class="ft-map-empty-text">Peta sematan belum diatur oleh pengelola.</p>
                        @if($mapLinkUrl)
                            <a href="{{ $mapLinkUrl }}" target="_blank" rel="noopener noreferrer" class="ft-btn-map">
                                Buka di Google Maps
                            </a>
                        @endif
                    </div>
                @endif
            </div>
        </div>

        <div class="ft-bottom">
            <p>&copy; {{ date('Y') }} {{ $copyrightNama }}. Hak cipta dilindungi.</p>
        </div>
    </div>
</footer>

{{-- Tombol Kembali ke Atas --}}
<button id="btn-back-to-top" type="button" class="ft-backtop" aria-label="Kembali ke atas" hidden>
    <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.4" aria-hidden="true">
        <path stroke-linecap="round" stroke-linejoin="round" d="M5 15l7-7 7 7" />
    </svg>
</button>

<script>
    (function () {
        var btn = document.getElementById('btn-back-to-top');
        if (btn) {
            var toggleBtn = function () {
                btn.hidden = window.scrollY < 300;
            };
            window.addEventListener('scroll', toggleBtn, { passive: true });
            toggleBtn();
            btn.addEventListener('click', function () {
                window.scrollTo({ top: 0, behavior: 'smooth' });
            });
        }

        @if($hasAnyFeedbackError || session('feedback_success'))
            var ft = document.getElementById('kritik-saran');
            if (ft) {
                ft.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        @endif
    })();
</script>
