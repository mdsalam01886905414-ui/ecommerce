@extends('layouts.app')
@section('title', config('shop.name').' – অনলাইন শপিং')
@section('content')
@php
    $catIcons = ['fashion' => 'shirt', 'electronics' => 'chip', 'home' => 'home', 'beauty' => 'sparkles', 'grocery' => 'basket'];
    $catImages = ['fashion' => 'fashion', 'electronics' => 'electronics', 'home' => 'home', 'beauty' => 'beauty', 'grocery' => 'grocery'];
    $heroPicks = $featured->take(3);
@endphp

{{-- হিরো --}}
<section class="hero reveal">
    <div class="hero-in">
        <div>
            <span class="hero-badge"><span class="dot"></span> সারা দেশে হোম ডেলিভারি</span>
            <h1>প্রয়োজনের সবকিছু,<br><span class="hl">এক জায়গায়</span> — সেরা দামে</h1>
            <p>ক্যাশ অন ডেলিভারি, bKash ও Nagad পেমেন্টে ঘরে বসে কেনাকাটা। ৳{{ number_format(config('shop.shipping.free_over')) }}+ অর্ডারে ডেলিভারি সম্পূর্ণ ফ্রি।</p>
            <div class="hero-ctas">
                <a class="btn btn-accent btn-lg" href="{{ route('shop') }}">কেনাকাটা শুরু করুন <x-icon name="arrow-right" :size="19" /></a>
                <a class="btn btn-ghost btn-lg" href="{{ route('shop', ['sort' => 'low']) }}">আজকের অফার</a>
            </div>
            <div class="hero-stats">
                <div><b>{{ $categories->count() }}+</b><span>ক্যাটাগরি</span></div>
                <div><b>৬৪</b><span>জেলায় ডেলিভারি</span></div>
                <div><b>২৪ ঘণ্টা</b><span>অর্ডার প্রসেসিং</span></div>
            </div>
        </div>
        @if($heroPicks->isNotEmpty())
        <div class="hero-cards">
            @foreach($heroPicks as $product)
                <a class="hero-card" href="{{ route('product.show', $product) }}">
                    @include('partials.tile')
                    <h3>{{ $product->name }}</h3>
                    <div class="price">৳{{ number_format($product->price) }}</div>
                </a>
            @endforeach
        </div>
        @endif
    </div>
</section>

{{-- ক্যাটাগরি (ছবিসহ টাইল) --}}
@if($categories->isNotEmpty())
<div class="sec-head reveal reveal-1"><h2>ক্যাটাগরি</h2><a href="{{ route('shop') }}">সব দেখুন <x-icon name="arrow-right" :size="16" /></a></div>
<div class="cat-grid reveal reveal-1">
    @foreach($categories as $c)
        <a class="cat-card" href="{{ route('shop', ['category' => $c->slug]) }}">
            <span class="cat-ic">
                @if(!empty($catImages[$c->slug]))
                    <img src="{{ asset('images/categories/'.$catImages[$c->slug].'.jpg') }}" alt="{{ $c->name }}" loading="lazy" onerror="this.remove()">
                @else
                    <x-icon name="{{ $catIcons[$c->slug] ?? 'grid' }}" :size="26" />
                @endif
            </span>
            <b>{{ $c->name }}</b>
        </a>
    @endforeach
</div>
@endif

{{-- পার্কস --}}
<div class="perks reveal reveal-2">
    <div class="perk"><span class="perk-ic"><x-icon name="truck" :size="22" /></span><div><b>দ্রুত ডেলিভারি</b><span>৳{{ number_format(config('shop.shipping.free_over')) }}+ অর্ডারে ফ্রি</span></div></div>
    <div class="perk"><span class="perk-ic"><x-icon name="cash" :size="22" /></span><div><b>ক্যাশ অন ডেলিভারি</b><span>পণ্য হাতে পেয়ে টাকা দিন</span></div></div>
    <div class="perk"><span class="perk-ic"><x-icon name="shield" :size="22" /></span><div><b>নিরাপদ পেমেন্ট</b><span>bKash ও Nagad সাপোর্ট</span></div></div>
    <div class="perk"><span class="perk-ic"><x-icon name="refresh" :size="22" /></span><div><b>সহজ রিটার্ন</b><span>ত্রুটিপূর্ণ পণ্যে রিটার্ন সুবিধা</span></div></div>
</div>

{{-- ফ্ল্যাশ সেল (কাউন্টডাউনসহ) --}}
<section class="flash-sale reveal reveal-2">
    <h2>ফ্ল্যাশ সেল <span class="hl">আজকের ডিল</span>
        <span class="count" id="flash-count"><b id="fc-h">০০</b><b id="fc-m">০০</b><b id="fc-s">০০</b></span>
    </h2>
    <p>নির্বাচিত পণ্যে ৩০% পর্যন্ত ছাড় — শেষ হওয়ার আগে অর্ডার করুন।</p>
    <a class="btn btn-accent" href="{{ route('shop', ['sort' => 'low']) }}">সব ডিল দেখুন <x-icon name="arrow-right" :size="18" /></a>
</section>

{{-- ফিচারড পণ্য --}}
@if($featured->isNotEmpty())
<div class="sec-head reveal reveal-2"><h2>বাছাই করা পণ্য</h2><a href="{{ route('shop') }}">সব দেখুন <x-icon name="arrow-right" :size="16" /></a></div>
<div class="grid-products reveal reveal-2">@foreach($featured as $product)@include('partials.product-card')@endforeach</div>
@endif

{{-- প্রোমো ব্যানার --}}
<section class="promo reveal reveal-3">
    <h2>আজকের <span class="hl">বিশেষ অফার</span></h2>
    <p>নির্বাচিত পণ্যে ৩০% পর্যন্ত ছাড়। স্টক শেষ হওয়ার আগেই অর্ডার করুন — ক্যাশ অন ডেলিভারি সুবিধাসহ।</p>
    <a class="btn btn-accent" href="{{ route('shop', ['sort' => 'low']) }}">অফার দেখুন <x-icon name="arrow-right" :size="18" /></a>
</section>

{{-- নতুন পণ্য --}}
@if($latest->isNotEmpty())
<div class="sec-head reveal reveal-3"><h2>নতুন এসেছে</h2><a href="{{ route('shop') }}">সব দেখুন <x-icon name="arrow-right" :size="16" /></a></div>
<div class="grid-products reveal reveal-3">@foreach($latest as $product)@include('partials.product-card')@endforeach</div>
@else
<div class="empty card"><div class="empty-ic"><x-icon name="package" :size="34" /></div><h2>এখনো কোনো পণ্য নেই</h2><p>পণ্য যোগ হলে এখানে দেখা যাবে।</p></div>
@endif
<div style="height:24px"></div>
@endsection
@push('scripts')
<script>
(function () {
    var end = Date.now() + 6 * 3600 * 1000;
    var h = document.getElementById('fc-h'), m = document.getElementById('fc-m'), s = document.getElementById('fc-s');
    if (!h) return;
    function tick() {
        var d = Math.max(0, end - Date.now());
        var hh = Math.floor(d / 3600000), mm = Math.floor(d % 3600000 / 60000), ss = Math.floor(d % 60000 / 1000);
        h.textContent = String(hh).padStart(2, '0');
        m.textContent = String(mm).padStart(2, '0');
        s.textContent = String(ss).padStart(2, '0');
    }
    tick();
    setInterval(tick, 1000);
})();
</script>
@endpush
