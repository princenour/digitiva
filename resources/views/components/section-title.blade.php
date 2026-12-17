@props(['eyebrow' => null, 'title', 'lead' => null, 'center' => false])
<div @class(['mb-12 max-w-2xl', 'mx-auto text-center' => $center]) data-reveal>
    @if ($eyebrow)<p @class(['eyebrow', 'justify-center' => $center])>{{ $eyebrow }}</p>@endif
    <h2 class="text-3xl font-bold tracking-tight sm:text-5xl sm:leading-[1.1]">{{ $title }}<span class="text-gold">.</span></h2>
    @if ($lead)<p class="mt-4 text-base leading-relaxed text-gray-600">{{ $lead }}</p>@endif
</div>
