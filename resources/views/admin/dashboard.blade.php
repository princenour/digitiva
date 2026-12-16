@extends('layouts.admin')
@section('title', __('Tableau de bord'))
@section('content')
    <h1 class="mb-6 text-2xl font-bold">{{ __('Bonjour :name', ['name' => auth()->user()->name]) }}</h1>

    <section aria-label="{{ __('Statistiques') }}" class="grid grid-cols-2 gap-4 lg:grid-cols-3 xl:grid-cols-6">
        @foreach ($stats as $s)
            <a href="{{ route('admin.resource.index', $s['key']) }}" class="card block transition hover:-translate-y-0.5 hover:border-brand-500">
                <p class="text-3xl font-bold text-brand-700">{{ $s['count'] }}</p>
                <p class="mt-1 text-sm text-gray-600">{{ $s['label'] }}</p>
            </a>
        @endforeach
    </section>

    <div class="mt-8 grid gap-6 lg:grid-cols-5">
        <section class="card lg:col-span-3" aria-labelledby="chart-title">
            <h2 id="chart-title" class="mb-4 font-semibold">{{ __('Activité des 6 derniers mois') }}</h2>
            <div class="h-64"><canvas id="activityChart" role="img" aria-label="{{ __('Graphique des demandes de devis et inscriptions par mois') }}"></canvas></div>
            <table class="sr-only">
                <caption>{{ __('Données du graphique') }}</caption>
                <thead><tr><th>{{ __('Mois') }}</th><th>{{ __('Devis') }}</th><th>{{ __('Inscriptions') }}</th></tr></thead>
                <tbody>@foreach ($series['labels'] as $i => $label)<tr><td>{{ $label }}</td><td>{{ $series['quotes'][$i] }}</td><td>{{ $series['enrollments'][$i] }}</td></tr>@endforeach</tbody>
            </table>
        </section>

        <section class="card lg:col-span-2" aria-labelledby="activity-title">
            <h2 id="activity-title" class="mb-4 font-semibold">{{ __('Activités récentes') }}</h2>
            <ul class="divide-y divide-brand-100">
                @forelse ($activity as $a)
                    <li class="py-2 text-sm"><a class="hover:underline" href="{{ $a['url'] }}">{{ $a['text'] }}</a>
                        <span class="block text-xs text-gray-500">{{ $a['at']->diffForHumans() }}</span></li>
                @empty
                    <li class="py-2 text-sm text-gray-500">{{ __('Aucune activité pour le moment.') }}</li>
                @endforelse
            </ul>
        </section>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
    <script>
        const s = @json($series);
        new Chart(document.getElementById('activityChart'), {
            type: 'bar',
            data: { labels: s.labels, datasets: [
                { label: @json(__('Devis')), data: s.quotes, backgroundColor: '#17683D', borderRadius: 6 },
                { label: @json(__('Inscriptions')), data: s.enrollments, backgroundColor: '#E5C92F', borderRadius: 6 },
            ]},
            options: { maintainAspectRatio: false, scales: { y: { beginAtZero: true, ticks: { precision: 0 } } } },
        });
    </script>
@endsection
