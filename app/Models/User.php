<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'phone', 'address', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    public function orders()
    {
        return $this->hasMany(\App\Models\Order::class)->latest();
    }

    public function wishlist()
    {
        return $this->belongsToMany(\App\Models\Product::class, 'wishlists')->withTimestamps();
    }

    public function addresses()
    {
        return $this->hasMany(\App\Models\Address::class)->latest();
    }

    /** ডিফল্ট ঠিকানা (চেকআউটে আগে থেকে বাছাই করা থাকে) */
    public function defaultAddress(): ?\App\Models\Address
    {
        return $this->addresses()->where('is_default', true)->first();
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
}
