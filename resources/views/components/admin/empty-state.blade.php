@props(['title', 'text' => null, 'icon' => 'inbox'])
<div {{ $attributes->class('flex flex-col items-center px-4 py-12 text-center') }}>
    <span class="mb-3 inline-flex h-12 w-12 items-center justify-center rounded-full bg-brand-50 text-brand-700"><x-admin.icon :name="$icon" class="h-6 w-6" /></span>
    <p class="font-display text-base font-semibold text-ink">{{ $title }}</p>
    @if ($text)<p class="mt-1 max-w-sm text-sm text-gray-600">{{ $text }}</p>@endif
    @if (! $slot->isEmpty())<div class="mt-4">{{ $slot }}</div>@endif
</div>
