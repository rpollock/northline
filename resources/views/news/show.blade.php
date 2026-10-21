@extends('layouts.app')

@section('title', $article->seo_title ?: ($article->title.' | Northline News'))
@section('meta_description', $article->seo_description ?: $article->excerpt)
@section('canonical', route('news.show', $article))
@section('og_type', 'article')
@section('og_image', $article->coverImageSrc() ?: asset('images/og.svg'))

@push('jsonld')
    @include('partials.jsonld-article', ['article' => $article])
@endpush

@section('content')
    <article class="ap-shell py-10 lg:py-16">
        <p class="ap-home-eyebrow">
            <a href="{{ route('news.index') }}" class="hover:text-ap-navy">News</a>
        </p>
        <h1 class="font-display mt-3 max-w-4xl text-4xl font-bold text-ap-navy sm:text-5xl">{{ $article->title }}</h1>
        <p class="mt-4 text-sm font-semibold tracking-wide text-ap-muted">
            <time datetime="{{ optional($article->published_at)->toDateString() }}">{{ $article->formattedDate() }}</time>
            @if ($article->author_name)
                <span aria-hidden="true"> · </span>{{ $article->author_name }}
            @endif
        </p>

        @if ($article->coverImageSrc())
            <div class="mt-10 overflow-hidden rounded-[1.4rem] border border-ap-line bg-ap-surface">
                <img
                    src="{{ $article->coverImageSrc() }}"
                    alt="{{ $article->cover_image_alt ?: $article->title }}"
                    class="mx-auto max-h-[28rem] w-full object-cover"
                >
            </div>
        @endif

        @if ($article->excerpt)
            <p class="mt-8 max-w-3xl text-lg leading-relaxed text-ap-muted">{{ $article->excerpt }}</p>
        @endif

        <div class="ap-richtext mt-10 max-w-3xl">
            {!! $article->body !!}
        </div>

        <div class="mt-12">
            <a href="{{ route('news.index') }}" class="ap-btn-secondary">Back to news</a>
        </div>
    </article>

    @if ($related->isNotEmpty())
        <section class="border-t border-ap-line bg-ap-surface/60">
            <div class="ap-shell py-14">
                <h2 class="font-display text-3xl font-bold text-ap-navy">More news</h2>
                <div class="mt-8 grid gap-6 sm:grid-cols-2 xl:grid-cols-3">
                    @foreach ($related as $item)
                        @include('partials.news-card', ['article' => $item])
                    @endforeach
                </div>
            </div>
        </section>
    @endif
@endsection
