@if (count(config('app.supported_locales', ['fr'])) > 1)
    <form method="POST" class="flex items-center gap-0.5 rounded-md border border-white/15 p-0.5 text-xs" aria-label="{{ __('Langue') }}">
        @csrf
        @foreach (config('app.supported_locales') as $loc)
            <button type="submit" formaction="{{ route('locale', $loc) }}" lang="{{ $loc }}"
                    @if (app()->getLocale() === $loc) aria-current="true" @endif
                    @class([
                        'rounded px-2 py-1 font-semibold uppercase transition',
                        'bg-accent text-ink' => app()->getLocale() === $loc,
                        'text-white/80 hover:bg-white/10 hover:text-accent' => app()->getLocale() !== $loc,
                    ])>{{ $loc }}</button>
        @endforeach
    </form>
@endif