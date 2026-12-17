<section class="relative isolate overflow-hidden bg-gradient-to-br from-brand-800 to-brand-700 text-white">
    <div class="grid-fade absolute inset-0 -z-10"></div>
    <div class="noise absolute inset-0 -z-10"></div>
    <div class="absolute -right-16 -top-16 h-64 w-64 rounded-full bg-gold/15 blur-3xl"></div>
    <div class="mx-auto max-w-7xl px-4 py-16 sm:px-6 sm:py-24" data-reveal>
        <p class="text-xs font-semibold uppercase tracking-[0.32em] text-gold">{{ $eyebrow ?? 'DIGITIVA' }}</p>
        <h1 class="mt-3 text-4xl font-bold tracking-tight sm:text-6xl">{{ $title }}<span class="text-gold">.</span></h1>
        @isset($lead)<p class="mt-5 max-w-2xl text-lg text-white/80">{{ $lead }}</p>@endisset
    </div>
</section>
