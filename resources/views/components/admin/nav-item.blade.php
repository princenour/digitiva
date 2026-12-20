@props(['href', 'label', 'icon', 'active' => false, 'badge' => 0])
<a href="{{ $href }}" class="adm-nav-item" @if($active) aria-current="page" @endif>
    <x-admin.icon :name="$icon" />
    <span class="adm-label flex-1">{{ $label }}</span>
    @if ($badge > 0)<span class="adm-label rounded-full bg-accent px-2 py-0.5 text-xs font-bold text-ink"><span class="sr-only">{{ __('à traiter :') }} </span>{{ $badge }}</span>@endif
    <span class="adm-tip" aria-hidden="true">{{ $label }}@if($badge > 0) ({{ $badge }})@endif</span>
</a>
