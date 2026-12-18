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
