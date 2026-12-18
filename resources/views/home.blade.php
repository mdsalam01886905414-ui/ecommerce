@extends('layouts.app')
@section('title', config('shop.name').' – অনলাইন শপিং')
@section('content')
<section class="hero">
    <h1>প্রয়োজনের সবকিছু,<br>এক জায়গায়</h1>
    <p>ক্যাশ অন ডেলিভারি, bKash ও Nagad পেমেন্টে সারা দেশে ডেলিভারি।</p>
    <a class="btn btn-accent" href="{{ route('shop') }}">কেনাকাটা শুরু করুন</a>
</section>

<nav class="chips" aria-label="ক্যাটাগরি">
    @foreach($categories as $c)
        <a class="chip" href="{{ route('shop', ['category' => $c->slug]) }}">{{ $c->name }}</a>
    @endforeach
</nav>

<div class="perks">
    <div class="perk"><x-icon name="truck" /><span>৳{{ number_format(config('shop.shipping.free_over')) }} এর উপরে ডেলিভারি ফ্রি</span></div>
    <div class="perk"><x-icon name="cash" /><span>পণ্য হাতে পেয়ে টাকা দিন</span></div>
</div>

@if($featured->isNotEmpty())
<div class="sec-head"><h2>বাছাই করা পণ্য</h2><a href="{{ route('shop') }}">সব দেখুন</a></div>
<div class="grid-products">@foreach($featured as $product)@include('partials.product-card')@endforeach</div>
@endif

@if($latest->isNotEmpty())
<div class="sec-head"><h2>নতুন এসেছে</h2><a href="{{ route('shop') }}">সব দেখুন</a></div>
<div class="grid-products">@foreach($latest as $product)@include('partials.product-card')@endforeach</div>
@else
<div class="empty card"><h2>এখনো কোনো পণ্য নেই</h2><p>পণ্য যোগ হলে এখানে দেখা যাবে।</p></div>
@endif
<div style="height:24px"></div>
@endsection
