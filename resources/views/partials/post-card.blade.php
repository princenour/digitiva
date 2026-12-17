<a href="{{ route('blog.show', $post) }}" class="group card block overflow-hidden p-0 transition hover:shadow-lg" data-reveal>
    <x-cover :media="$post->cover" :label="$post->title" />
    <div class="p-5">
        <p class="text-xs text-gray-500">
            @if ($post->category){{ $post->category->name }} · @endif
            <time datetime="{{ $post->published_at->toDateString() }}">{{ $post->published_at->translatedFormat('d F Y') }}</time>
        </p>
        <h3 class="mt-2 text-lg font-semibold transition group-hover:text-brand-700">{{ $post->title }}</h3>
        <p class="mt-1 line-clamp-3 text-sm text-gray-600">{{ $post->excerpt ?: \Illuminate\Support\Str::limit(strip_tags($post->body), 140) }}</p>
    </div>
</a>
