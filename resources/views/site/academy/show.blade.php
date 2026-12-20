@extends('layouts.public')
@section('title', $course->title)
@section('description', $course->summary ?: \Illuminate\Support\Str::limit(strip_tags($course->description), 160))
@push('jsonld')
<script type="application/ld+json">{!! json_encode(['@context' => 'https://schema.org', '@type' => 'Course', 'name' => $course->title,
    'description' => $course->summary ?: strip_tags($course->description), 'provider' => ['@type' => 'Organization', 'name' => 'DIGITIVA Academy', 'url' => url('/')]],
    JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) !!}</script>
@endpush
@section('content')
    @include('partials.page-head', ['title' => $course->title, 'eyebrow' => 'DIGITIVA Academy', 'lead' => $course->summary])
    <div class="mx-auto grid max-w-7xl gap-10 px-4 py-16 sm:px-6 lg:grid-cols-3">
        <article class="lg:col-span-2">
            <dl class="mb-8 grid grid-cols-2 gap-4 sm:grid-cols-4">
                @foreach ([__('Niveau') => $course->level->label(), __('Durée') => $course->duration ?: '—', __('Début') => $course->starts_at?->translatedFormat('d F Y') ?? '—', __('Places restantes') => $course->remainingSeats().' / '.$course->seats] as $k => $v)
                    <div class="card p-4"><dt class="text-xs text-gray-500">{{ $k }}</dt><dd class="font-semibold">{{ $v }}</dd></div>
                @endforeach
            </dl>
            <div class="whitespace-pre-line text-gray-700">{{ $course->description }}</div>
            @if ($course->price_info)<p class="mt-6 text-lg font-semibold text-brand-700">{{ __('Tarif :') }} {{ $course->price_info }}</p>@endif
        </article>

        <aside>
            <div class="card sticky top-24" id="inscription">
                <h2 class="text-lg font-semibold">{{ __('S\'inscrire') }}</h2>
                @if (! $course->is_open)
                    <p class="mt-2 text-sm text-gray-600">{{ __('Les inscriptions sont fermées pour cette formation.') }}</p>
                @else
                    @if ($course->remainingSeats() === 0)<p class="mt-2 rounded bg-accent/20 p-2 text-sm">{{ __('Formation complète : vous serez placé(e) sur liste d\'attente.') }}</p>@endif
                    @include('partials.form-errors')
                    <form method="POST" action="{{ route('academy.enroll', $course) }}" class="mt-4 space-y-3" novalidate>
                        @csrf
                        @include('partials.antispam', ['token' => \App\Http\Requests\Site\AntiSpamRequest::token()])
                        @include('partials.input', ['name' => 'full_name', 'label' => __('Nom complet'), 'required' => true, 'autocomplete' => 'name'])
                        @include('partials.input', ['name' => 'email', 'label' => __('Adresse e-mail'), 'type' => 'email', 'required' => true, 'autocomplete' => 'email'])
                        @include('partials.input', ['name' => 'phone', 'label' => __('Téléphone'), 'type' => 'tel', 'autocomplete' => 'tel'])
                        @include('partials.input', ['name' => 'motivation', 'label' => __('Votre motivation'), 'textarea' => true])
                        <button class="btn btn-primary w-full">{{ __('Envoyer ma demande') }}</button>
                    </form>
                @endif
            </div>
        </aside>
    </div>
@endsection
