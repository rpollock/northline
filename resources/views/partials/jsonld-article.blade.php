@php
    /** @var \App\Models\NewsArticle $article */
    $data = [
        '@context' => 'https://schema.org',
        '@type' => 'Article',
        'headline' => $article->title,
        'description' => $article->seo_description ?: $article->excerpt,
        'datePublished' => optional($article->published_at)->toAtomString(),
        'dateModified' => optional($article->updated_at)->toAtomString(),
        'author' => [
            '@type' => 'Organization',
            'name' => $article->author_name ?: config('seo.name'),
        ],
        'publisher' => [
            '@type' => 'Organization',
            'name' => config('seo.name'),
            'logo' => [
                '@type' => 'ImageObject',
                'url' => asset(ltrim(config('seo.default_image'), '/')),
            ],
        ],
        'mainEntityOfPage' => route('news.show', $article),
        'url' => route('news.show', $article),
    ];
    if ($article->coverImageSrc()) {
        $data['image'] = [$article->coverImageSrc()];
    }
@endphp
<script type="application/ld+json">{!! json_encode($data, JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE) !!}</script>
