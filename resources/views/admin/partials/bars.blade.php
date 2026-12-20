{{-- Barres groupées accessibles : $labels, $sets = [['name'=>..,'values'=>[..],'class'=>..]], $format (callable|null) --}}
@php
    $max = max(1, collect($sets)->flatMap(fn ($s) => $s['values'])->max());
    $fmt = $format ?? fn ($v) => number_format($v, 0, ',', ' ');
@endphp
<figure>
    <div class="flex h-44 items-end gap-3" role="img" aria-label="{{ $caption ?? '' }}">
        @foreach ($labels as $i => $label)
            <div class="flex h-full min-w-0 flex-1 flex-col justify-end">
                <div class="flex flex-1 items-end justify-center gap-1">
                    @foreach ($sets as $s)
                        <div class="w-full max-w-6 rounded-t {{ $s['class'] }}" style="height: {{ max(2, $s['values'][$i] / $max * 100) }}%" title="{{ $s['name'] }} : {{ $fmt($s['values'][$i]) }}"></div>
                    @endforeach
                </div>
                <p class="mt-2 text-center text-xs text-gray-600">{{ $label }}</p>
            </div>
        @endforeach
    </div>
    <figcaption class="mt-3 flex flex-wrap gap-4 text-xs text-gray-700">
        @foreach ($sets as $s)<span class="inline-flex items-center gap-1.5"><span class="h-2.5 w-2.5 rounded-sm {{ $s['class'] }}"></span>{{ $s['name'] }}</span>@endforeach
    </figcaption>
    <table class="sr-only"><caption>{{ $caption ?? '' }}</caption><thead><tr><th>{{ __('Période') }}</th>@foreach ($sets as $s)<th>{{ $s['name'] }}</th>@endforeach</tr></thead>
        <tbody>@foreach ($labels as $i => $label)<tr><th>{{ $label }}</th>@foreach ($sets as $s)<td>{{ $fmt($s['values'][$i]) }}</td>@endforeach</tr>@endforeach</tbody></table>
</figure>
