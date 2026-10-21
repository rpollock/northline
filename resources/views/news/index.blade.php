@extends('layouts.app')

@section('title', 'News | Northline')
@section('meta_description', 'Catalogue notes, labelling guides, and delivery updates from Northline.')
@section('canonical', route('news.index'))

@section('content')
    <section class="ap-shell py-10 lg:py-16">
        <p class="ap-home-eyebrow">News</p>
        <h1 class="font-display mt-2 text-4xl font-bold text-ap-navy sm:text-5xl">Latest from Northline</h1>
        <p class="mt-4 max-w-2xl text-ap-muted">
            Catalogue notes, labelling guides, and delivery updates.
        </p>

        @if ($articles->isEmpty())
            <p class="mt-12 text-ap-muted">No articles published yet.</p>
        @else
            <div class="mt-12 grid gap-6 sm:grid-cols-2 xl:grid-cols-3">
                @foreach ($articles as $article)
                    @include('partials.news-card', ['article' => $article])
                @endforeach
            </div>

            <div class="mt-12">
                {{ $articles->links() }}
            </div>
        @endif
    </section>
@endsection
