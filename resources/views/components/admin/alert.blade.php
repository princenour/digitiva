@props(['type' => 'info'])
@php
    [$box, $icon, $role] = match ($type) {
        'success' => ['border-emerald-300 bg-emerald-50 text-emerald-900', 'check', 'status'],
        'error' => ['border-red-300 bg-red-50 text-red-900', 'alert', 'alert'],
        'warning' => ['border-amber-300 bg-amber-50 text-amber-900', 'alert', 'status'],
        default => ['border-sky-300 bg-sky-50 text-sky-900', 'info', 'status'],
    };
@endphp
<div role="{{ $role }}" {{ $attributes->class(["mb-4 flex items-start gap-3 rounded-xl border px-4 py-3 text-sm $box"]) }}>
    <x-admin.icon :name="$icon" class="mt-0.5 h-5 w-5" /><div>{{ $slot }}</div>
</div>
