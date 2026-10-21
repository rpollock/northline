<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\NewsArticle;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StorefrontController extends Controller
{
    public function home(): View
    {
        $featured = Product::catalogueCards(
            Product::query()
                ->with('category')
                ->where('is_listed', true)
                ->where('is_featured', true)
                ->orderBy('sort_order')
                ->get()
        )->take(8);

        $bestsellers = Product::query()
            ->with('category')
            ->where('is_listed', true)
            ->where('is_bestseller', true)
            ->orderBy('sort_order')
            ->get();

        $categories = Category::query()
            ->where('slug', '!=', 'checkout-catalogue')
            ->withCount(['products' => fn ($query) => $query->where('is_listed', true)])
            ->orderBy('sort_order')
            ->get();

        $news = NewsArticle::query()
            ->published()
            ->where('is_featured', true)
            ->orderByDesc('published_at')
            ->take(3)
            ->get();

        if ($news->isEmpty()) {
            $news = NewsArticle::query()
                ->published()
                ->orderByDesc('published_at')
                ->take(3)
                ->get();
        }

        return view('home', compact('featured', 'bestsellers', 'categories', 'news'));
    }

    public function products(Request $request): View
    {
        $categories = Category::query()->where('slug', '!=', 'checkout-catalogue')->orderBy('sort_order')->get();

        $products = Product::catalogueCards(
            Product::query()
                ->with('category')
                ->where('is_listed', true)
                ->when($request->string('q')->toString(), function ($query, $search) {
                    $query->where(function ($inner) use ($search) {
                        $inner->where('name', 'like', "%{$search}%")
                            ->orWhere('summary', 'like', "%{$search}%");
                    });
                })
                ->orderBy('sort_order')
                ->orderBy('name')
                ->get()
        );

        return view('products.index', [
            'products' => $products,
            'categories' => $categories,
            'activeCategory' => null,
            'heading' => 'Products',
            'intro' => 'Everyday vitamins, minerals, and simple daily supplements. Each page shows the strength and how many are in the pack.',
        ]);
    }

    public function category(Category $category): View
    {
        abort_if($category->slug === 'checkout-catalogue', 404);

        $categories = Category::query()->where('slug', '!=', 'checkout-catalogue')->orderBy('sort_order')->get();

        $products = Product::catalogueCards(
            $category->products()->with('category')->where('is_listed', true)->get()
        );

        return view('products.index', [
            'products' => $products,
            'categories' => $categories,
            'activeCategory' => $category,
            'heading' => $category->name,
            'intro' => $category->description,
        ]);
    }

    public function show(Product $product): View
    {
        abort_unless($product->is_listed, 404);

        $product->load('category');
        $strengths = $product->familyProducts();
        $familyIds = $strengths->pluck('id');

        $related = Product::catalogueCards(
            Product::query()
                ->with('category')
                ->where('category_id', $product->category_id)
                ->whereNotIn('id', $familyIds)
                ->orderBy('sort_order')
                ->get()
        )->take(4);

        $variantOptions = $strengths->map(
            fn (Product $option) => $option->toVariantOption($strengths)
        )->values();

        return view('products.show', compact('product', 'related', 'strengths', 'variantOptions'));
    }

    public function contact(): View
    {
        return view('contact');
    }
}
