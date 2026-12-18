<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Support\Cart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    public function create()
    {
        $items = Cart::items();
        if ($items->isEmpty()) {
            return redirect()->route('cart')->with('error', 'কার্ট খালি। আগে পণ্য যোগ করুন।');
        }

        return view('checkout.create', [
            'items'    => $items,
            'subtotal' => (int) $items->sum('total'),
            'user'     => auth()->user(),
            'addresses'=> auth()->user()->addresses,
        ]);
    }

    public function store(Request $request)
    {
        $items = Cart::items();
        if ($items->isEmpty()) {
            return redirect()->route('cart');
        }

        $data = $request->validate([
            'name'           => 'required|string|max:100',
            'phone'          => ['required', 'regex:/^01[3-9]\d{8}$/'],
            'zone'           => 'required|in:inside,outside',
            'address'        => 'required|string|max:300',
            'payment_method' => 'required|in:cod,bkash,nagad',
            'payment_txn'    => 'required_unless:payment_method,cod|nullable|string|max:40',
            'note'           => 'nullable|string|max:300',
        ], [
            'name.required'        => 'নাম লিখুন।',
            'phone.required'       => 'মোবাইল নম্বর লিখুন।',
            'phone.regex'          => 'সঠিক মোবাইল নম্বর দিন (যেমন 01712345678)।',
            'address.required'     => 'ডেলিভারির ঠিকানা লিখুন।',
            'payment_txn.required_unless' => 'ট্রান্সাকশন আইডি লিখুন।',
        ]);

        try {
            $order = DB::transaction(function () use ($items, $data) {
                $products = Product::whereIn('id', $items->pluck('product.id'))
                    ->lockForUpdate()->get()->keyBy('id');

                foreach ($items as $i) {
                    $p = $products[$i->product->id];
                    if ($p->stock < $i->qty) {
                        throw new \RuntimeException("«{$p->name}» এর স্টক যথেষ্ট নেই।");
                    }
                }

                $subtotal = (int) $items->sum('total');
                $shipping = Cart::shipping($subtotal, $data['zone']);

                $order = auth()->user()->orders()->create([
                    'number'         => Order::makeNumber(),
                    'name'           => $data['name'],
                    'phone'          => $data['phone'],
                    'zone'           => $data['zone'],
                    'address'        => $data['address'],
                    'payment_method' => $data['payment_method'],
                    'payment_txn'    => $data['payment_method'] === 'cod' ? null : $data['payment_txn'],
                    'subtotal'       => $subtotal,
                    'shipping'       => $shipping,
                    'total'          => $subtotal + $shipping,
                    'note'           => $data['note'] ?? null,
                ]);

                foreach ($items as $i) {
                    $order->items()->create([
                        'product_id' => $i->product->id,
                        'name'       => $i->product->name,
                        'price'      => $i->product->price,
                        'qty'        => $i->qty,
                    ]);
                    $products[$i->product->id]->decrement('stock', $i->qty);
                }

                return $order;
            });
        } catch (\RuntimeException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        Cart::clear();

        // ঠিকানা/ফোন প্রোফাইলে না থাকলে সেভ করে রাখি, পরের অর্ডারে সুবিধা
        $user = auth()->user();
        if (! $user->phone || ! $user->address) {
            $user->update([
                'phone'   => $user->phone ?: $data['phone'],
                'address' => $user->address ?: $data['address'],
            ]);
        }

        return redirect()->route('orders.show', $order)
            ->with('status', 'অর্ডার সম্পন্ন হয়েছে। ধন্যবাদ!');
    }
}
