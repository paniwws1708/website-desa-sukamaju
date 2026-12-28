<x-filament-widgets::widget>
    <x-filament::section>
        <div class="space-y-2 text-sm">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <h2 class="text-base font-bold text-gray-900 dark:text-white">
                    Panduan Pengelola Website Desa
                </h2>
                <span class="inline-flex items-center rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-800 dark:bg-emerald-900/40 dark:text-emerald-200">
                    Peran Anda: {{ auth()->user()?->roleLabel() }}
                </span>
            </div>
            <ul class="list-disc space-y-1 pl-5 text-gray-600 dark:text-gray-300">
                <li>Data awal yang bertanda <strong>[CONTOH]</strong> dapat langsung disunting atau diganti sesuai profil desa sebenarnya.</li>
                <li>Foto yang diunggah dibatasi maksimal <strong>2 MB</strong> (JPG/PNG/WebP) dan otomatis dikompresi ke format WebP ringan.</li>
                <li><strong>Administrator</strong> memiliki akses penuh termasuk Pengaturan Desa &amp; Manajemen Pengguna; <strong>Editor</strong> berfokus mengelola Berita, {{ config('desa.fitur_umkm', false) ? 'UMKM, ' : '' }}Potensi, Galeri, serta pembaruan data Perangkat Desa.</li>
            </ul>
        </div>
    </x-filament::section>
</x-filament-widgets::widget>
