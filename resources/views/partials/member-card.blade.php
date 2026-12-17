<article class="tilt-card card h-full text-center" data-reveal data-tilt>
    @if ($member->photo)
        <img src="{{ $member->photo->url }}" alt="{{ $member->photo->alt_text ?: $member->full_name }}" loading="lazy" class="mx-auto h-28 w-28 rounded-full object-cover ring-4 ring-gold/50 transition duration-500 hover:ring-gold">
    @else
        <div class="mx-auto flex h-28 w-28 items-center justify-center rounded-full bg-brand-700 font-display text-3xl font-bold text-gold ring-4 ring-gold/50" aria-hidden="true">{{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($member->full_name, 0, 1)) }}</div>
    @endif
    <h3 class="mt-4 font-semibold">{{ $member->full_name }}</h3>
    @if ($member->job_title)<p class="text-sm text-brand-700">{{ $member->job_title }}</p>@endif
    @if (! empty($showDepartment) && $member->department)<p class="text-xs text-gray-500">{{ $member->department->name }}</p>@endif
    @if (! empty($showBio) && $member->bio)<p class="mt-3 text-sm text-gray-600">{{ $member->bio }}</p>@endif
    <p class="mt-3 flex justify-center gap-3 text-sm">
        @foreach (['linkedin_url' => 'LinkedIn', 'github_url' => 'GitHub', 'website_url' => __('Site web')] as $f => $n)
            @if ($member->$f)<a href="{{ $member->$f }}" target="_blank" rel="noopener" class="text-brand-700 underline">{{ $n }}<span class="sr-only"> — {{ $member->full_name }} ({{ __('nouvel onglet') }})</span></a>@endif
        @endforeach
    </p>
</article>
