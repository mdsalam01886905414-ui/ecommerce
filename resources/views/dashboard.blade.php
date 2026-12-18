@extends('layouts.app')
@section('title', 'আমার একাউন্ট – '.config('shop.name'))
@section('content')
<div class="page stack">
    <div class="page-head">
        <h1>আমার একাউন্ট</h1>
    </div>

    <div class="user-chip">
        <span class="avatar">{{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}</span>
        <div>
            <strong style="font-size:1.1rem">{{ $user->name }}</strong>
            <span style="display:block">{{ $user->email }}</span>
        </div>
    </div>

    <div class="stats">
        <a class="stat" href="{{ route('orders.index') }}">
            <span class="stat-ic"><x-icon name="package" :size="22" /></span>
            <b>{{ $totalOrders }}</b><span>মোট অর্ডার</span>
        </a>
        <a class="stat" href="{{ route('orders.index') }}">
            <span class="stat-ic"><x-icon name="truck" :size="22" /></span>
            <b>{{ $activeOrders }}</b><span>সক্রিয় অর্ডার</span>
        </a>
        <div class="stat">
            <span class="stat-ic"><x-icon name="wallet" :size="22" /></span>
            <b>৳{{ number_format($totalSpent) }}</b><span>মোট ব্যয়</span>
        </div>
        <a class="stat" href="{{ route('wishlist') }}">
            <span class="stat-ic"><x-icon name="heart" :size="22" /></span>
            <b>{{ $wishlistCount }}</b><span>পছন্দের পণ্য</span>
        </a>
    </div>

    <div class="menu-grid">
        <a class="menu-card" href="{{ route('orders.index') }}"><span class="perk-ic"><x-icon name="package" :size="20" /></span> আমার অর্ডার</a>
        <a class="menu-card" href="{{ route('addresses.index') }}"><span class="perk-ic"><x-icon name="map" :size="20" /></span> ঠিকানা <span class="menu-count">{{ $addressCount }}</span></a>
        <a class="menu-card" href="{{ route('wishlist') }}"><span class="perk-ic"><x-icon name="heart" :size="20" /></span> পছন্দের তালিকা</a>
        <a class="menu-card" href="{{ route('profile') }}"><span class="perk-ic"><x-icon name="settings" :size="20" /></span> প্রোফাইল সেটিংস</a>
    </div>

    <div class="sec-head"><h2>সাম্প্রতিক অর্ডার</h2><a href="{{ route('orders.index') }}">সব দেখুন <x-icon name="arrow-right" :size="16" /></a></div>

    @if($recent->isEmpty())
        <div class="empty card">
            <div class="empty-ic"><x-icon name="bag" :size="34" /></div>
            <h2>এখনো কোনো অর্ডার নেই</h2>
            <p>প্রথম অর্ডার করে দেখুন — ডেলিভারি পর্যন্ত এখানেই ট্র্যাক করতে পারবেন।</p>
            <a class="btn btn-primary" href="{{ route('shop') }}">কেনাকাটা শুরু করুন</a>
        </div>
    @else
        <div class="stack">
            @foreach($recent as $o)
                <a class="order-row" href="{{ route('orders.show', $o) }}">
                    <div>
                        <strong class="en">{{ $o->number }}</strong>
                        <div class="muted">{{ $o->created_at->format('d/m/Y') }} · {{ $o->items_count }}টি পণ্য</div>
                    </div>
                    <div class="right">
                        <strong>৳{{ number_format($o->total) }}</strong><br>
                        <span class="status {{ $o->status }}">{{ $o->statusLabel() }}</span>
                    </div>
                </a>
            @endforeach
        </div>
    @endif
</div>
<div style="height:24px"></div>
@endsection
