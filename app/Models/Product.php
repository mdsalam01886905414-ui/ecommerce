<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $guarded = [];

    protected $casts = ['is_featured' => 'boolean'];

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function inStock(): bool
    {
        return $this->stock > 0;
    }

    public function discountPercent(): int
    {
        if (! $this->old_price || $this->old_price <= $this->price) {
            return 0;
        }
        return (int) round((1 - $this->price / $this->old_price) * 100);
    }

    public function imageUrl(): ?string
    {
        if (! $this->image) {
            return null;
        }
        // public/images/... ফাইল সরাসরি সার্ভ করি, নইলে storage/ সিম্বলিক লিংকের কনভেনশন মেনে চলি
        return str_starts_with($this->image, 'images/')
            ? asset($this->image)
            : asset('storage/'.$this->image);
    }

    public function reviews()
    {
        return $this->hasMany(\App\Models\Review::class)->latest();
    }

    /** গড় রেটিং — রিভিউ না থাকলে null (ভিউতে "নতুন" দেখাবে) */
    public function avgRating(): ?float
    {
        $avg = $this->reviews()->avg('rating');

        return $avg === null ? null : round((float) $avg, 1);
    }

    public function ratingCount(): int
    {
        return $this->reviews()->count();
    }

    /** লগইন ইউজারের উইশলিস্টের product id গুলো (প্রতি রিকোয়েস্টে একবার কোয়েরি) */
    public static function wishedIds(): array
    {
        $request = request();
        if (! $request->attributes->has('wished_ids')) {
            $ids = auth()->check()
                ? auth()->user()->wishlist()->pluck('products.id')->all()
                : [];
            $request->attributes->set('wished_ids', $ids);
        }
        return $request->attributes->get('wished_ids');
    }
}
