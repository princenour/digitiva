@props(['media' => null, 'label' => '', 'class' => 'aspect-[16/10]'])
<div {{ $attributes->merge(['class' => "relative overflow-hidden bg-brand-800 $class"]) }}>
    @if ($media)
        <img src="{{ $media->url }}" alt="{{ $media->alt_text ?: $label }}" loading="lazy" decoding="async"
             class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
    @else
        <div class="cover-art relative flex h-full w-full items-end overflow-hidden p-5" style="--angle: {{ 110 + crc32($label) % 140 }}deg" aria-hidden="true">
            <svg viewBox="0 0 200 200" fill="none" stroke="currentColor">
                <circle cx="100" cy="100" r="96" opacity=".16"/><circle cx="100" cy="100" r="70" opacity=".26"/>
                <circle cx="100" cy="100" r="44" opacity=".4" stroke-dasharray="6 9"/><circle cx="170" cy="100" r="5" fill="currentColor" stroke="none"/>
            </svg>
            <span class="relative text-6xl font-bold leading-none text-accent">{{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($label, 0, 1)) }}</span>
        </div>
    @endif
</div>
