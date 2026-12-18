<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;

class HomeController extends Controller
{
    public function index()
    {
        return view('home', [
            'categories' => Category::orderBy('id')->get(),
            'featured'   => Product::where('is_featured', true)->latest('id')->take(8)
                ->withAvg('reviews', 'rating')->withCount('reviews')->get(),
            'latest'     => Product::latest('id')->take(8)
                ->withAvg('reviews', 'rating')->withCount('reviews')->get(),
        ]);
    }
}
