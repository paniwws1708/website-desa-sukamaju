@php
    $splashNamaDesa = $setting->nama_desa ?? 'Desa Sukamaju';
    $splashTagline = $setting->tagline ?? 'Portal Resmi Informasi & Layanan Desa';
    $splashLogoUrl = \App\Models\Setting::logoUrl($setting ?? null);
@endphp

<div id="site-splash" class="sp-overlay" role="region" aria-label="Memuat website">
    <div class="sp-content">
        <img
            src="{{ $splashLogoUrl }}"
            alt="Logo {{ $splashNamaDesa }}"
            class="sp-logo"
            width="120"
            height="120"
            fetchpriority="high"
            loading="eager"
            decoding="sync"
        >
        <p class="sp-title">{{ $splashNamaDesa }}</p>
        <p class="sp-tagline">{{ $splashTagline }}</p>
        <div class="sp-bar-track" aria-hidden="true">
            <div class="sp-bar-fill"></div>
        </div>
    </div>

    <button id="sp-skip" type="button" class="sp-skip">
        Lewati
    </button>
</div>

<script>
    (function () {
        var root = document.documentElement;
        var el = document.getElementById('site-splash');
        if (!el || !root.classList.contains('splash-active')) {
            if (el && el.parentNode) el.parentNode.removeChild(el);
            return;
        }

        try {
            sessionStorage.setItem('splash_seen', '1');
        } catch (e) {}

        var reduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        var minDelay = reduced ? 600 : 1200;
        var maxDelay = reduced ? 600 : 2500;
        var fadeDuration = reduced ? 0 : 500;

        var startTime = Date.now();
        var closed = false;
        var loadFired = document.readyState === 'complete';
        var hideTimer = null;
        var maxTimer = null;

        function finish() {
            if (closed) return;
            closed = true;
            if (hideTimer) clearTimeout(hideTimer);
            if (maxTimer) clearTimeout(maxTimer);
            document.removeEventListener('keydown', onKeyDown);

            el.classList.add('is-hiding');
            root.classList.remove('splash-active');

            setTimeout(function () {
                if (el && el.parentNode) {
                    el.parentNode.removeChild(el);
                }
            }, fadeDuration);
        }

        function scheduleAfterLoad() {
            if (closed) return;
            var elapsed = Date.now() - startTime;
            var wait = Math.max(0, minDelay - elapsed);
            if (hideTimer) clearTimeout(hideTimer);
            hideTimer = setTimeout(finish, wait);
        }

        function onKeyDown(e) {
            if (e.key === 'Escape') {
                finish();
            }
        }

        var skipBtn = document.getElementById('sp-skip');
        if (skipBtn) {
            skipBtn.addEventListener('click', finish);
        }
        document.addEventListener('keydown', onKeyDown);

        maxTimer = setTimeout(finish, maxDelay);

        if (loadFired) {
            scheduleAfterLoad();
        } else {
            window.addEventListener('load', function () {
                loadFired = true;
                scheduleAfterLoad();
            }, { once: true });
        }
    })();
</script>
