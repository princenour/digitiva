@props(['eyebrow' => null, 'title', 'lead' => null, 'center' => false])
<div @class(['mb-10 max-w-2xl', 'mx-auto text-center' => $center]) data-reveal>
    @if ($eyebrow)<p class="mb-2 text-xs font-semibold uppercase tracking-[0.25em] text-olive">{{ $eyebrow }}</p>@endif
    <h2 class="text-3xl font-bold tracking-tight sm:text-4xl">{{ $title }}<span class="text-olive">.</span></h2>
    <span @class(['section-rule', 'mx-auto' => $center]) aria-hidden="true"></span>
    @if ($lead)<p class="mt-3 text-gray-600">{{ $lead }}</p>@endif
</div>
