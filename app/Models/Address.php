<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Address extends Model
{
    protected $guarded = [];

    protected $casts = ['is_default' => 'boolean'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function zoneLabel(): string
    {
        return $this->zone === 'inside' ? 'ঢাকার ভিতরে' : 'ঢাকার বাইরে';
    }

    /** ডেলিভারি চার্জ বলতে জোন দরকার — একটু সুবিধার জন্য */
    public function shippingFor(int $subtotal): int
    {
        if ($subtotal >= (int) config('shop.shipping.free_over')) {
            return 0;
        }
        return (int) config('shop.shipping.'.($this->zone === 'inside' ? 'inside' : 'outside'));
    }
}
