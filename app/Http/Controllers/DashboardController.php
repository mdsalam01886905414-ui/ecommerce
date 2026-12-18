<?php

namespace App\Http\Controllers;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $orders = $user->orders();
        $active = (clone $orders)->whereIn('status', ['pending', 'confirmed', 'shipped'])->count();

        return view('dashboard', [
            'user'          => $user,
            'totalOrders'   => (clone $orders)->count(),
            'activeOrders'  => $active,
            'totalSpent'    => (int) (clone $orders)->where('status', '!=', 'cancelled')->sum('total'),
            'wishlistCount' => $user->wishlist()->count(),
            'addressCount'  => $user->addresses()->count(),
            'recent'        => $user->orders()->withCount('items')->latest()->take(3)->get(),
        ]);
    }
}
