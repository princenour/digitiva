@props(['title', 'icon' => null])
<section {{ $attributes->class('card') }} aria-label="{{ $title }}">
    <div class="mb-3 flex flex-wrap items-center justify-between gap-2">
        <h2 class="font-display text-base font-semibold">{{ $title }}</h2>
        @if (isset($action)){{ $action }}@endif
    </div>
    {{ $slot }}
</section>
