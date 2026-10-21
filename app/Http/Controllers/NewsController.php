<?php

namespace App\Http\Controllers;

use App\Models\NewsArticle;
use Illuminate\View\View;

class NewsController extends Controller
{
    public function index(): View
    {
        $articles = NewsArticle::query()
            ->published()
            ->orderByDesc('published_at')
            ->paginate(9);

        return view('news.index', compact('articles'));
    }

    public function show(NewsArticle $article): View
    {
        abort_unless(
            $article->is_published && $article->published_at && $article->published_at->lte(now()),
            404
        );

        $related = NewsArticle::query()
            ->published()
            ->where('id', '!=', $article->id)
            ->orderByDesc('published_at')
            ->take(3)
            ->get();

        return view('news.show', compact('article', 'related'));
    }
}
