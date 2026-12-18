<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index()
    {
        return view('orders.index', [
            'orders' => auth()->user()->orders()->withCount('items')->paginate(10),
        ]);
    }

    public function show(int $order)
    {
        return view('orders.show', [
            'order' => auth()->user()->orders()->with('items')->findOrFail($order),
        ]);
    }

    public function invoice(int $order)
    {
        $order = auth()->user()->orders()->with('items')->findOrFail($order);

        return view('orders.invoice', ['order' => $order]);
    }

    /** আগের অর্ডারের পণ্যগুলো আবার কার্টে যোগ করা */
    public function reorder(int $order)
    {
        $order = auth()->user()->orders()->with('items')->findOrFail($order);

        if ($order->status === 'cancelled') {
            return back()->with('error', 'বাতিলকৃত অর্ডার আবার করা যাবে না।');
        }

        $added = 0;
        foreach ($order->items as $item) {
            if ($item->product && $item->product->inStock()) {
                \App\Support\Cart::add($item->product, $item->qty);
                $added++;
            }
        }

        if ($added === 0) {
            return back()->with('error', 'এই অর্ডারের পণ্য এখন স্টকে নেই।');
        }

        return redirect()->route('cart')->with('status', $added.'টি পণ্য কার্টে যোগ হয়েছে।');
    }

    public function cancel(int $order)
    {
        $order = auth()->user()->orders()->with('items')->findOrFail($order);

        if (! $order->canCancel()) {
            return back()->with('error', 'এই অর্ডার আর বাতিল করা যাবে না।');
        }

        DB::transaction(function () use ($order) {
            foreach ($order->items as $item) {
                $item->product?->increment('stock', $item->qty);
            }
            $order->update(['status' => 'cancelled']);
        });

        return back()->with('status', 'অর্ডার বাতিল করা হয়েছে।');
    }
}
