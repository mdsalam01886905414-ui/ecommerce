<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $guarded = [];

    public const STATUSES = [
        'pending'   => 'অপেক্ষমাণ',
        'confirmed' => 'কনফার্মড',
        'shipped'   => 'পাঠানো হয়েছে',
        'delivered' => 'ডেলিভারি হয়েছে',
        'cancelled' => 'বাতিল',
    ];

    public const PAYMENTS = [
        'cod'   => 'ক্যাশ অন ডেলিভারি',
        'bkash' => 'bKash',
        'nagad' => 'Nagad',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function statusLabel(): string
    {
        return self::STATUSES[$this->status] ?? $this->status;
    }

    public function paymentLabel(): string
    {
        return self::PAYMENTS[$this->payment_method] ?? $this->payment_method;
    }

    public function zoneLabel(): string
    {
        return $this->zone === 'inside' ? 'ঢাকার ভিতরে' : 'ঢাকার বাইরে';
    }

    public function canCancel(): bool
    {
        return $this->status === 'pending';
    }

    public static function makeNumber(): string
    {
        do {
            $number = 'ORD-'.now()->format('ymd').'-'.random_int(10000, 99999);
        } while (static::where('number', $number)->exists());

        return $number;
    }
}
