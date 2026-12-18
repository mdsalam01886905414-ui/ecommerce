<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#0B6E4F">
    <title>@yield('title', config('shop.name'))</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
@php $cartCount = \App\Support\Cart::count(); @endphp

<header class="topbar">
    <div class="wrap">
        <a href="{{ route('home') }}" class="brand">{{ config('shop.name') }}</a>

        <nav class="nav-links" aria-label="মেনু">
            <a class="btn btn-ghost btn-sm" href="{{ route('shop') }}">সব পণ্য</a>
            @auth
                <a class="btn btn-ghost btn-sm" href="{{ route('orders.index') }}">আমার অর্ডার</a>
                <a class="btn btn-ghost btn-sm" href="{{ route('profile') }}">প্রোফাইল</a>
            @else
                <a class="btn btn-ghost btn-sm" href="{{ route('login') }}">লগইন</a>
            @endauth
        </nav>

        <a class="icon-btn" href="{{ route('wishlist') }}" aria-label="উইশলিস্ট"><x-icon name="heart" /></a>
        <a class="icon-btn" href="{{ route('cart') }}" aria-label="কার্ট, {{ $cartCount }}টি পণ্য">
            <x-icon name="bag" />
            @if($cartCount)<span class="badge">{{ $cartCount }}</span>@endif
        </a>

        <form class="search" action="{{ route('shop') }}" method="GET" role="search">
            <label class="sr" for="q">পণ্য খুঁজুন</label>
            <input id="q" type="search" name="q" value="{{ request('q') }}" placeholder="পণ্য খুঁজুন…">
            <button class="btn btn-primary btn-sm" type="submit" aria-label="খুঁজুন"><x-icon name="search" :size="20" /></button>
        </form>
    </div>
</header>

<main class="wrap">
    @if(session('status'))<div class="flash" role="status">{{ session('status') }}</div>@endif
    @if(session('error'))<div class="flash error" role="alert">{{ session('error') }}</div>@endif
    @yield('content')
</main>

<nav class="tabbar" aria-label="প্রধান মেনু">
    <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'on' : '' }}"><x-icon name="home" />হোম</a>
    <a href="{{ route('shop') }}" class="{{ request()->routeIs('shop', 'product.show') ? 'on' : '' }}"><x-icon name="grid" />শপ</a>
    <a href="{{ route('wishlist') }}" class="{{ request()->routeIs('wishlist') ? 'on' : '' }}"><x-icon name="heart" />পছন্দ</a>
    <a href="{{ route('cart') }}" class="{{ request()->routeIs('cart', 'checkout') ? 'on' : '' }}">
        <x-icon name="bag" />কার্ট
        @if($cartCount)<span class="badge">{{ $cartCount }}</span>@endif
    </a>
    <a href="{{ auth()->check() ? route('profile') : route('login') }}" class="{{ request()->routeIs('profile', 'login', 'register', 'orders.*') ? 'on' : '' }}"><x-icon name="user" />একাউন্ট</a>
</nav>
@stack('scripts')
</body>
</html>
