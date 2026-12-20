@extends('layouts.public')
@section('title', $service->title)
@section('description', $service->summary)
@if ($service->cover)@section('og_image', $service->cover->url)@endif
@section('content')
    @include('partials.page-head', ['title' => $service->title, 'lead' => $service->summary, 'eyebrow' => $service->department?->name ?? 'Service'])
    <div class="mx-auto grid max-w-7xl gap-10 px-4 py-16 sm:px-6 lg:grid-cols-3">
        <article class="lg:col-span-2">
            @if ($service->cover)<x-cover :media="$service->cover" :label="$service->title" class="mb-8 aspect-[16/8] rounded-2xl" />@endif
            @if ($service->description)<div class="prose max-w-none whitespace-pre-line text-gray-700">{{ $service->description }}</div>@endif
            @if ($service->featureList())
                <h2 class="mt-10 text-2xl font-bold">{{ __('Ce qui est inclus') }}</h2>
                <ul class="mt-4 grid gap-3 sm:grid-cols-2">
                    @foreach ($service->featureList() as $f)
                        <li class="flex gap-2 rounded-lg bg-white p-3 text-sm shadow-sm ring-1 ring-brand-100"><span class="text-accent" aria-hidden="true">✔</span>{{ $f }}</li>
                    @endforeach
                </ul>
            @endif
            @if ($projects->isNotEmpty())
                <h2 class="mt-12 text-2xl font-bold">{{ __('Réalisations associées') }}</h2>
                <div class="mt-4 grid gap-5 sm:grid-cols-2">@foreach ($projects as $project) @include('partials.project-card', ['project' => $project]) @endforeach</div>
            @endif
        </article>
        <aside class="space-y-5">
            <div class="card sticky top-24">
                <h2 class="text-lg font-semibold">{{ __('Intéressé par ce service ?') }}</h2>
                @if ($service->price_info)<p class="mt-2 text-2xl font-bold text-brand-700">{{ $service->price_info }}</p>@endif
                @if ($service->department)<p class="mt-1 text-sm text-gray-600">{{ __('Département :') }} {{ $service->department->name }}</p>@endif
                <a href="{{ route('contact', ['service' => $service->slug]) }}" class="btn btn-primary mt-4 w-full">{{ __('Demander un devis') }}</a>
                <h3 class="mb-2 mt-6 text-sm font-semibold">{{ __('Autres services') }}</h3>
                <ul class="space-y-1 text-sm">@foreach ($others as $o)<li><a class="text-brand-700 hover:underline" href="{{ route('services.show', $o) }}">{{ $o->title }}</a></li>@endforeach</ul>
            </div>
        </aside>
    </div>
@endsection
