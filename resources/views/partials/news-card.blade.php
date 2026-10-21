<a href="{{ route('news.show', $article) }}" class="ap-news-card group">
    <div class="ap-news-card__media">
        @if ($article->coverImageSrc())
            <img
                src="{{ $article->coverImageSrc() }}"
                alt="{{ $article->cover_image_alt ?: $article->title }}"
                loading="lazy"
            >
        @else
            <div class="ap-news-card__fallback" aria-hidden="true">
                <span>Apex</span>
                <strong>News</strong>
            </div>
        @endif
    </div>
    <div class="ap-news-card__body">
        <p class="ap-news-card__meta">
            <time datetime="{{ optional($article->published_at)->toDateString() }}">{{ $article->formattedDate() }}</time>
            @if ($article->author_name)
                <span aria-hidden="true">·</span>
                <span>{{ $article->author_name }}</span>
            @endif
        </p>
        <h3>{{ $article->title }}</h3>
        @if ($article->excerpt)
            <p>{{ $article->excerpt }}</p>
        @endif
        <span class="ap-news-card__link">Read article <b aria-hidden="true">→</b></span>
    </div>
</a>
