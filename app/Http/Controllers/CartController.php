<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Support\Cart;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $items = Cart::items();

        return view('cart.index', [
            'items'    => $items,
            'subtotal' => (int) $items->sum('total'),
        ]);
    }

    public function add(Request $request, Product $product)
    {
        $data = $request->validate(['qty' => 'nullable|integer|min:1|max:20']);

        if (! $product->inStock()) {
            return back()->with('error', 'পণ্যটি এখন স্টকে নেই।');
        }

        Cart::add($product, (int) ($data['qty'] ?? 1));

        if ($request->boolean('buy_now')) {
            return redirect()->route('checkout');
        }

        return back()->with('status', 'কার্টে যোগ হয়েছে।');
    }

    public function update(Request $request, Product $product)
    {
        $data = $request->validate(['qty' => 'required|integer|min:0|max:20']);
        Cart::set($product, (int) $data['qty']);

        return redirect()->route('cart');
    }

    public function remove(Product $product)
    {
        Cart::remove($product);

        return redirect()->route('cart')->with('status', 'কার্ট থেকে সরানো হয়েছে।');
    }
}
