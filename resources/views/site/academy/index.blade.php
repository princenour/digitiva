@extends('layouts.public')
@section('title', 'DIGITIVA Academy')
@section('description', __('Formations pratiques en développement web, design et communication digitale, animées par la Junior Entreprise DIGITIVA.'))
@section('content')
    @include('partials.page-head', ['title' => 'DIGITIVA Academy', 'eyebrow' => __('Formations'), 'lead' => __('Apprenez en construisant : des parcours courts, concrets et accessibles.')])
    <section class="mx-auto max-w-7xl px-4 py-16 sm:px-6">
        <div class="grid gap-5 md:grid-cols-2 lg:grid-cols-3">
            @forelse ($courses as $course)
                <a href="{{ route('academy.show', $course) }}" class="group tilt-card card flex flex-col overflow-hidden p-0 transition hover:shadow-lg" data-reveal data-tilt>
                    <x-cover :media="$course->cover" :label="$course->title" class="aspect-[16/8]" />
                    <div class="flex flex-1 flex-col p-5">
                        <div class="flex items-center gap-2"><span class="badge">{{ $course->level->label() }}</span>
                            <span @class(['badge', '!bg-accent/30' => $course->is_open, '!bg-gray-200 !text-gray-600' => ! $course->is_open])>{{ $course->is_open ? __('Inscriptions ouvertes') : __('Fermée') }}</span></div>
                        <h2 class="mt-3 text-lg font-semibold">{{ $course->title }}</h2>
                        <p class="mt-1 flex-1 text-sm text-gray-600">{{ $course->summary }}</p>
                        <p class="mt-4 text-xs text-gray-500">{{ $course->duration }}@if($course->starts_at) · {{ $course->starts_at->translatedFormat('d F Y') }}@endif · {{ trans_choice(':count place restante|:count places restantes', $course->remainingSeats()) }}</p>
                    </div>
                </a>
            @empty
                <p class="col-span-full text-center text-gray-500">{{ __('Les prochaines formations seront annoncées bientôt.') }}</p>
            @endforelse
        </div>
    </section>
@endsection
