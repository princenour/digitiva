@props(['media' => null, 'label' => '', 'class' => 'aspect-[16/10]'])
<div {{ $attributes->merge(['class' => "relative overflow-hidden bg-brand-800 $class"]) }}>
    @if ($media)
        <img src="{{ $media->url }}" alt="{{ $media->alt_text ?: $label }}" loading="lazy" decoding="async"
             class="h-full w-full object-cover transition duration-700 ease-out group-hover:scale-110">
    @else
        <div class="flex h-full w-full items-center justify-center bg-gradient-to-br from-brand-700 to-brand-800" aria-hidden="true">
            <span class="text-5xl font-bold text-gold/80">{{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($label, 0, 1)) }}</span>
        </div>
    @endif
</div>
