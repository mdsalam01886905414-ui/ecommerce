<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class ShopController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q', ''));
        $sort = $request->query('sort', 'new');
        $slug = $request->query('category');

        $products = Product::query()
            ->withAvg('reviews', 'rating')
            ->withCount('reviews')
            ->when($q !== '', fn ($b) => $b->where(fn ($w) => $w
                ->where('name', 'like', "%{$q}%")
                ->orWhere('description', 'like', "%{$q}%")))
            ->when($slug, fn ($b) => $b->whereHas('category', fn ($c) => $c->where('slug', $slug)))
            ->when($sort === 'low', fn ($b) => $b->orderBy('price'))
            ->when($sort === 'high', fn ($b) => $b->orderByDesc('price'))
            ->when(! in_array($sort, ['low', 'high'], true), fn ($b) => $b->latest('id'))
            ->paginate(12)
            ->withQueryString();

        return view('shop.index', [
            'products'   => $products,
            'categories' => Category::orderBy('id')->get(),
            'q'          => $q,
            'sort'       => $sort,
            'slug'       => $slug,
        ]);
    }

    public function show(Product $product)
    {
        $product->load(['category', 'reviews.user']);
        $product->loadAvg('reviews', 'rating')->loadCount('reviews');

        $myReview = auth()->check()
            ? $product->reviews->firstWhere('user_id', auth()->id())
            : null;

        return view('shop.show', [
            'product'  => $product,
            'myReview' => $myReview,
            'related'  => Product::where('category_id', $product->category_id)
                ->whereKeyNot($product->id)->latest('id')->take(4)
                ->withAvg('reviews', 'rating')->withCount('reviews')
                ->get(),
        ]);
    }
}
