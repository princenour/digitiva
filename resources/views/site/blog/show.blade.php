@extends('layouts.public')
@section('title', $post->title)
@section('description', $post->excerpt ?: \Illuminate\Support\Str::limit(strip_tags($post->body), 160))
@section('og_type', 'article')
@if ($post->cover)@section('og_image', $post->cover->url)@endif
@push('jsonld')
<script type="application/ld+json">{!! json_encode(['@context' => 'https://schema.org', '@type' => 'BlogPosting', 'headline' => $post->title,
    'datePublished' => $post->published_at?->toAtomString(), 'dateModified' => $post->updated_at->toAtomString(),
    'author' => ['@type' => 'Person', 'name' => $post->author?->name ?? 'DIGITIVA'],
    'image' => $post->cover?->url, 'mainEntityOfPage' => url()->current()], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) !!}</script>
@endpush
@section('content')
    <article class="mx-auto max-w-3xl px-4 py-14 sm:px-6">
        <p class="text-sm text-gray-500">
            @if ($post->category)<a class="text-brand-700 underline" href="{{ route('blog.index', ['categorie' => $post->category->slug]) }}">{{ $post->category->name }}</a> · @endif
            <time datetime="{{ $post->published_at?->toDateString() }}">{{ $post->published_at?->translatedFormat('d F Y') ?? __('Brouillon') }}</time>
            @if ($post->author) · {{ __('par :name', ['name' => $post->author->name]) }}@endif
        </p>
        <h1 class="mt-3 text-4xl font-bold tracking-tight">{{ $post->title }}</h1>
        @if ($post->cover)<x-cover :media="$post->cover" :label="$post->title" class="my-8 aspect-[16/9] rounded-2xl" />@endif
        <div class="space-y-4 text-lg leading-relaxed text-gray-800">
            @foreach (preg_split('/\R{2,}/', trim($post->body)) as $para)<p class="whitespace-pre-line">{{ $para }}</p>@endforeach
        </div>
    </article>
    @if ($related->isNotEmpty())
        <section class="bg-brand-100/60 py-14"><div class="mx-auto max-w-7xl px-4 sm:px-6"><h2 class="mb-6 text-2xl font-bold">{{ __('Articles similaires') }}</h2>
            <div class="grid gap-5 md:grid-cols-3">@foreach ($related as $post) @include('partials.post-card', ['post' => $post]) @endforeach</div></div></section>
    @endif
@endsection
