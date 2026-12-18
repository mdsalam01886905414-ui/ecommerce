<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#4F46E5">
    <meta name="description" content="{{ config('shop.name') }} — সারা বাংলাদেশে ক্যাশ অন ডেলিভারি, bKash ও Nagad পেমেন্টে অনলাইন শপিং।">
    <title>@yield('title', config('shop.name'))</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
@php
    $cartCount = \App\Support\Cart::count();
    $navCats  = \App\Models\Category::orderBy('id')->get();
    $shopName = config('shop.name');
    $freeOver = config('shop.shipping.free_over');
@endphp

{{-- প্রোমো বার --}}
<div class="promo-bar">
    <div class="wrap">
        <span><strong>ফ্রি ডেলিভারি</strong> ৳{{ number_format($freeOver) }}+ অর্ডারে <span class="dot" aria-hidden="true"></span> ক্যাশ অন ডেলিভারি সারা দেশে</span>
    </div>
</div>

{{-- হেডার / নেভবার --}}
<header class="topbar" id="topbar">
    <div class="wrap">
        <button class="icon-btn hamburger" type="button" id="drawer-open" aria-label="মেনু খুলুন" aria-expanded="false">
            <x-icon name="menu" />
        </button>

        <a href="{{ route('home') }}" class="brand" aria-label="{{ $shopName }} হোম">
            <span class="brand-mark"><x-icon name="bag" :size="22" /></span>
            <span>
                <span class="brand-name">Shop<em>ora</em></span>
                <span class="brand-tag">Shop Smart</span>
            </span>
        </a>

        <nav class="nav-links" aria-label="প্রধান মেনু">
            <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'on' : '' }}">হোম</a>
            <a href="{{ route('shop') }}" class="{{ request()->routeIs('shop', 'product.show') ? 'on' : '' }}">শপ</a>
            @auth
                <a href="{{ route('orders.index') }}" class="{{ request()->routeIs('orders.*') ? 'on' : '' }}">আমার অর্ডার</a>
                <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard', 'profile', 'addresses.*') ? 'on' : '' }}">একাউন্ট</a>
            @else
                <a href="{{ route('login') }}" class="{{ request()->routeIs('login', 'register') ? 'on' : '' }}">লগইন</a>
            @endauth
        </nav>

        <form class="search" action="{{ route('shop') }}" method="GET" role="search">
            <x-icon name="search" :size="19" />
            <label class="sr" for="q">পণ্য খুঁজুন</label>
            <input id="q" type="search" name="q" value="{{ request('q') }}" placeholder="পণ্য খুঁজুন…" autocomplete="off">
            <button class="btn btn-primary btn-sm" type="submit">খুঁজুন</button>
        </form>

        <a class="icon-btn" href="{{ route('wishlist') }}" aria-label="উইশলিস্ট"><x-icon name="heart" /></a>
        <a class="icon-btn" href="{{ route('cart') }}" aria-label="কার্ট, {{ $cartCount }}টি পণ্য">
            <x-icon name="bag" />
            @if($cartCount)<span class="badge">{{ $cartCount }}</span>@endif
        </a>
    </div>
</header>

{{-- মোবাইল ড্রয়ার মেনু --}}
<div class="drawer-backdrop" id="drawer-backdrop"></div>
<aside class="drawer" id="drawer" aria-label="মোবাইল মেনু" aria-hidden="true">
    <div class="drawer-head">
        <a href="{{ route('home') }}" class="brand">
            <span class="brand-mark"><x-icon name="bag" :size="20" /></span>
            <span class="brand-name">Shop<em>ora</em></span>
        </a>
        <button class="icon-btn" type="button" id="drawer-close" aria-label="মেনু বন্ধ করুন"><x-icon name="x" /></button>
    </div>
    <nav>
        <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'on' : '' }}"><x-icon name="home" :size="20" /> হোম</a>
        <a href="{{ route('shop') }}" class="{{ request()->routeIs('shop', 'product.show') ? 'on' : '' }}"><x-icon name="grid" :size="20" /> সব পণ্য</a>
        <a href="{{ route('wishlist') }}" class="{{ request()->routeIs('wishlist') ? 'on' : '' }}"><x-icon name="heart" :size="20" /> পছন্দের তালিকা</a>
        <a href="{{ route('cart') }}" class="{{ request()->routeIs('cart', 'checkout') ? 'on' : '' }}"><x-icon name="bag" :size="20" /> কার্ট</a>
        @auth
            <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'on' : '' }}"><x-icon name="user" :size="20" /> ড্যাশবোর্ড</a>
            <a href="{{ route('orders.index') }}" class="{{ request()->routeIs('orders.*') ? 'on' : '' }}"><x-icon name="package" :size="20" /> আমার অর্ডার</a>
            <a href="{{ route('addresses.index') }}" class="{{ request()->routeIs('addresses.*') ? 'on' : '' }}"><x-icon name="map" :size="20" /> ঠিকানা</a>
            <a href="{{ route('profile') }}" class="{{ request()->routeIs('profile') ? 'on' : '' }}"><x-icon name="settings" :size="20" /> সেটিংস</a>
        @else
            <a href="{{ route('login') }}" class="{{ request()->routeIs('login', 'register') ? 'on' : '' }}"><x-icon name="user" :size="20" /> লগইন / রেজিস্টার</a>
        @endauth

        <div class="drawer-sec">ক্যাটাগরি</div>
        @foreach($navCats as $c)
            <a href="{{ route('shop', ['category' => $c->slug]) }}"><x-icon name="grid" :size="20" /> {{ $c->name }}</a>
        @endforeach
    </nav>
    <div class="drawer-foot">
        @auth
            <form method="POST" action="{{ route('logout') }}">@csrf
                <button class="btn btn-danger btn-block" type="submit"><x-icon name="logout" :size="18" /> লগআউট</button>
            </form>
        @else
            <a class="btn btn-primary btn-block" href="{{ route('login') }}">লগইন করুন</a>
        @endauth
    </div>
</aside>

{{-- মূল কনটেন্ট --}}
<main class="wrap">
    @if(session('status'))
        <div class="flash" role="status"><x-icon name="check-circle" :size="20" /> {{ session('status') }}</div>
    @endif
    @if(session('error'))
        <div class="flash error" role="alert"><x-icon name="info" :size="20" /> {{ session('error') }}</div>
    @endif
    @yield('content')
</main>

{{-- ফুটার --}}
<footer class="footer">
    <div class="wrap">
        <div class="footer-grid">
            <div>
                <a href="{{ route('home') }}" class="brand">
                    <span class="brand-mark"><x-icon name="bag" :size="20" /></span>
                    <span class="brand-name">Shop<em>ora</em></span>
                </a>
                <p class="footer-about">সারা বাংলাদেশে মানসম্মত পণ্য পৌঁছে দেওয়ার নির্ভরযোগ্য অনলাইন শপ। ক্যাশ অন ডেলিভারি, bKash ও Nagad পেমেন্ট সুবিধা।</p>
                <div class="socials" style="margin-top:14px">
                    <a href="#" aria-label="Facebook"><x-icon name="facebook" :size="18" /></a>
                    <a href="#" aria-label="Instagram"><x-icon name="instagram" :size="18" /></a>
                    <a href="#" aria-label="YouTube"><x-icon name="youtube" :size="18" /></a>
                    <a href="#" aria-label="Messenger"><x-icon name="send" :size="18" /></a>
                </div>
            </div>
            <div>
                <h4>দ্রুত লিংক</h4>
                <a href="{{ route('home') }}">হোম</a>
                <a href="{{ route('shop') }}">সব পণ্য</a>
                <a href="{{ route('cart') }}">কার্ট</a>
                <a href="{{ route('wishlist') }}">পছন্দের তালিকা</a>
                <a href="{{ auth()->check() ? route('orders.index') : route('login') }}">আমার অর্ডার</a>
            </div>
            <div>
                <h4>ক্যাটাগরি</h4>
                @foreach($navCats as $c)
                    <a href="{{ route('shop', ['category' => $c->slug]) }}">{{ $c->name }}</a>
                @endforeach
            </div>
            <div>
                <h4>যোগাযোগ</h4>
                <div class="footer-contact">
                    <span><x-icon name="phone" :size="17" /> {{ config('shop.phone') }}</span>
                    <span><x-icon name="mail" :size="17" /> {{ config('shop.email') }}</span>
                    <span><x-icon name="pin" :size="17" /> ঢাকা, বাংলাদেশ</span>
                    <span><x-icon name="clock" :size="17" /> প্রতিদিন সকাল ৯টা – রাত ১০টা</span>
                </div>
                <div class="pay-badges">
                    <span class="pay-badge">bKash</span>
                    <span class="pay-badge">Nagad</span>
                    <span class="pay-badge">COD</span>
                </div>
            </div>
        </div>
        <div class="footer-bottom">
            <span>© {{ date('Y') }} {{ $shopName }} · সর্বস্বত্ব সংরক্ষিত</span>
            <span>সারা দেশে হোম ডেলিভারি</span>
        </div>
    </div>
</footer>

{{-- মোবাইল বটম ট্যাব --}}
<nav class="tabbar" aria-label="প্রধান মেনু">
    <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'on' : '' }}"><x-icon name="home" :size="22" />হোম</a>
    <a href="{{ route('shop') }}" class="{{ request()->routeIs('shop', 'product.show') ? 'on' : '' }}"><x-icon name="grid" :size="22" />শপ</a>
    <a href="{{ route('wishlist') }}" class="{{ request()->routeIs('wishlist') ? 'on' : '' }}"><x-icon name="heart" :size="22" />পছন্দ</a>
    <a href="{{ route('cart') }}" class="{{ request()->routeIs('cart', 'checkout') ? 'on' : '' }}">
        <x-icon name="bag" :size="22" />কার্ট
        @if($cartCount)<span class="badge">{{ $cartCount }}</span>@endif
    </a>
    <a href="{{ auth()->check() ? route('dashboard') : route('login') }}" class="{{ request()->routeIs('dashboard', 'profile', 'addresses.*', 'login', 'register', 'orders.*') ? 'on' : '' }}"><x-icon name="user" :size="22" />একাউন্ট</a>
</nav>

<script>
(function () {
    // হেডার শ্যাডো
    var bar = document.getElementById('topbar');
    var onScroll = function () { bar.classList.toggle('scrolled', window.scrollY > 8); };
    window.addEventListener('scroll', onScroll, { passive: true }); onScroll();

    // ড্রয়ার মেনু
    var drawer = document.getElementById('drawer'),
        backdrop = document.getElementById('drawer-backdrop'),
        openBtn = document.getElementById('drawer-open'),
        closeBtn = document.getElementById('drawer-close');
    function setDrawer(open) {
        drawer.classList.toggle('open', open);
        backdrop.classList.toggle('open', open);
        drawer.setAttribute('aria-hidden', open ? 'false' : 'true');
        openBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
        document.body.style.overflow = open ? 'hidden' : '';
    }
    openBtn.addEventListener('click', function () { setDrawer(true); });
    closeBtn.addEventListener('click', function () { setDrawer(false); });
    backdrop.addEventListener('click', function () { setDrawer(false); });
    document.addEventListener('keydown', function (e) { if (e.key === 'Escape') setDrawer(false); });

    // ফ্ল্যাশ মেসেজ অটো-হাইড
    document.querySelectorAll('.flash').forEach(function (el) {
        setTimeout(function () { el.style.transition = 'opacity .4s'; el.style.opacity = '0'; setTimeout(function () { el.remove(); }, 420); }, 5000);
    });
})();
</script>
@stack('scripts')
</body>
</html>
