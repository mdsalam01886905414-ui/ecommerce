<?php

namespace App\Support;

use App\Models\Product;
use Illuminate\Support\Collection;

/** সেশন-ভিত্তিক কার্ট: [product_id => qty] */
class Cart
{
    private const KEY = 'cart';

    public static function raw(): array
    {
        return session(self::KEY, []);
    }

    public static function count(): int
    {
        return (int) array_sum(self::raw());
    }

    public static function add(Product $product, int $qty): void
    {
        $cart = self::raw();
        $new = min(($cart[$product->id] ?? 0) + $qty, $product->stock);
        if ($new > 0) {
            $cart[$product->id] = $new;
        }
        session([self::KEY => $cart]);
    }

    public static function set(Product $product, int $qty): void
    {
        $cart = self::raw();
        $qty = min($qty, $product->stock);
        if ($qty <= 0) {
            unset($cart[$product->id]);
        } else {
            $cart[$product->id] = $qty;
        }
        session([self::KEY => $cart]);
    }

    public static function remove(Product $product): void
    {
        $cart = self::raw();
        unset($cart[$product->id]);
        session([self::KEY => $cart]);
    }

    public static function clear(): void
    {
        session()->forget(self::KEY);
    }

    /** @return Collection<int, object{product: Product, qty: int, total: int}> */
    public static function items(): Collection
    {
        $raw = self::raw();
        if (! $raw) {
            return collect();
        }

        $products = Product::whereIn('id', array_keys($raw))->get()->keyBy('id');

        return collect($raw)
            ->map(function ($qty, $id) use ($products) {
                $product = $products->get($id);
                if (! $product) {
                    return null;
                }
                $qty = min((int) $qty, $product->stock);
                return $qty > 0
                    ? (object) ['product' => $product, 'qty' => $qty, 'total' => $product->price * $qty]
                    : null;
            })
            ->filter()
            ->values();
    }

    public static function subtotal(): int
    {
        return (int) self::items()->sum('total');
    }

    public static function shipping(int $subtotal, string $zone): int
    {
        if ($subtotal >= config('shop.shipping.free_over')) {
            return 0;
        }
        return (int) config('shop.shipping.'.($zone === 'inside' ? 'inside' : 'outside'));
    }
}
