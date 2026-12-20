@props(['badge' => 'Informasi Desa', 'title', 'subtitle' => null])

<section class="relative overflow-hidden bg-gradient-to-br from-desa-green-dark via-desa-green to-desa-blue-dark text-white">
    <div class="absolute inset-0 opacity-10" style="background-image: radial-gradient(#ffffff 1px, transparent 1px); background-size: 24px 24px;"></div>
    <div class="relative mx-auto max-w-7xl px-4 py-12 sm:px-6 sm:py-16 lg:px-8">
        <span class="inline-flex items-center rounded-full bg-white/15 px-3.5 py-1 text-xs font-bold uppercase tracking-wider text-desa-amber">
            {{ $badge }}
        </span>
        <h1 class="mt-3 text-3xl font-extrabold tracking-tight sm:text-4xl">
            {{ $title }}
        </h1>
        @if($subtitle)
            <p class="mt-3 max-w-2xl text-sm leading-relaxed text-emerald-50 sm:text-base">
                {{ $subtitle }}
            </p>
        @endif
    </div>
</section>
