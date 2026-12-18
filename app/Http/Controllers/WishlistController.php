<?php

namespace App\Http\Controllers;

use App\Models\Product;

class WishlistController extends Controller
{
    public function index()
    {
        return view('wishlist.index', [
            'products' => auth()->user()->wishlist()->latest('wishlists.id')->get(),
        ]);
    }

    public function toggle(Product $product)
    {
        auth()->user()->wishlist()->toggle($product->id);

        return back();
    }
}
