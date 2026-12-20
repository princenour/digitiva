@props(['title', 'description' => null, 'crumbs' => []])
<div class="mb-6">
    @if (count($crumbs))
        <nav aria-label="{{ __('Fil d\'Ariane') }}" class="mb-2">
            <ol class="flex flex-wrap items-center gap-1 text-xs text-gray-600">
                <li><a href="{{ route('admin.dashboard') }}" class="hover:text-brand-700 hover:underline">{{ __('Tableau de bord') }}</a></li>
                @foreach ($crumbs as [$label, $url])
                    <li class="flex items-center gap-1"><x-admin.icon name="chevron" class="h-3 w-3" />
                        @if ($url)<a href="{{ $url }}" class="hover:text-brand-700 hover:underline">{{ $label }}</a>@else<span aria-current="page" class="font-medium text-ink">{{ $label }}</span>@endif
                    </li>
                @endforeach
            </ol>
        </nav>
    @endif
    <div class="flex flex-wrap items-start justify-between gap-3">
        <div class="min-w-0">
            <h1 class="text-2xl font-bold text-ink sm:text-3xl">{{ $title }}</h1>
            @if ($description)<p class="mt-1 text-sm text-gray-600">{{ $description }}</p>@endif
        </div>
        @if (isset($actions) && $actions->isNotEmpty())<div class="flex flex-wrap items-center gap-2">{{ $actions }}</div>@endif
    </div>
</div>
