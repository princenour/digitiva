<section class="on-dark bg-gradient-to-br from-brand-800 to-brand-700 text-white">
    <div class="mx-auto max-w-7xl px-4 py-14 sm:px-6 sm:py-20" data-reveal>
        <p class="text-xs font-semibold uppercase tracking-[0.3em] text-accent">{{ $eyebrow ?? 'DIGITIVA' }}</p>
        <h1 class="mt-2 text-4xl font-bold tracking-tight sm:text-5xl">{{ $title }}<span class="text-accent">.</span></h1>
        @isset($lead)<p class="mt-4 max-w-2xl text-lg text-white/80">{{ $lead }}</p>@endisset
    </div>
</section>
