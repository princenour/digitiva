@props(['label', 'value', 'icon' => 'dot', 'href' => null, 'hint' => null, 'tone' => 'default', 'small' => false])
@php $tag = $href ? 'a' : 'div'; @endphp
<{{ $tag }} @if($href) href="{{ $href }}" @endif {{ $attributes->class(['card flex items-start gap-4 transition', 'hover:border-brand-500' => $href, 'border-amber-300 bg-amber-50/50' => $tone === 'warning']) }}>
    <span @class(['inline-flex h-11 w-11 shrink-0 items-center justify-center rounded-xl', 'bg-brand-50 text-brand-700' => $tone !== 'warning', 'bg-amber-100 text-amber-900' => $tone === 'warning'])><x-admin.icon :name="$icon" /></span>
    <span class="min-w-0">
        <span @class(['block font-display font-bold leading-tight text-ink', 'text-3xl' => ! $small, 'text-xl' => $small])>{{ $value }}</span>
        <span class="mt-1.5 block text-sm font-medium text-gray-700">{{ $label }}</span>
        @if ($hint)<span class="mt-0.5 block text-xs text-gray-500">{{ $hint }}</span>@endif
    </span>
</{{ $tag }}>
