@extends('layouts.public')
@section('title', __('Notre équipe'))
@section('description', __('Rencontrez les membres de DIGITIVA, organisés par département.'))
@section('content')
    @include('partials.page-head', ['title' => __('Notre équipe'), 'lead' => __('Des étudiants passionnés, organisés par département.')])
    <div class="mx-auto max-w-7xl space-y-16 px-4 py-16 sm:px-6">
        @forelse ($departments as $department)
            <section aria-labelledby="dep-{{ $department->id }}">
                <h2 id="dep-{{ $department->id }}" class="text-2xl font-bold">{{ $department->name }}<span class="text-accent">.</span></h2>
                @if ($department->description)<p class="mt-1 max-w-2xl text-gray-600">{{ $department->description }}</p>@endif
                <div class="mt-6 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($department->members as $member) @include('partials.member-card', ['member' => $member, 'showBio' => true]) @endforeach
                </div>
            </section>
        @empty
            <p class="text-center text-gray-500">{{ __('L\'équipe sera présentée prochainement.') }}</p>
        @endforelse
    </div>
@endsection
