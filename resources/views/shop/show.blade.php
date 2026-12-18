@extends('layouts.app')
@section('title', $product->name.' – '.config('shop.name'))
@section('content')
<div class="page">
    <nav class="crumbs" aria-label="ব্রেডক্রাম্ব">
        <a href="{{ route('home') }}">হোম</a><span class="sep">/</span>
        <a href="{{ route('shop') }}">শপ</a><span class="sep">/</span>
        <a href="{{ route('shop', ['category' => $product->category->slug]) }}">{{ $product->category->name }}</a><span class="sep">/</span>
        <span aria-current="page">{{ $product->name }}</span>
    </nav>

    <div class="detail">
        @include('partials.tile')
        <div class="stack">
            <div>
                <a class="muted" style="font-size:.88rem;font-weight:600" href="{{ route('shop', ['category' => $product->category->slug]) }}">{{ $product->category->name }}</a>
                <h1 style="margin-top:4px">{{ $product->name }}</h1>
                <div class="pmeta" style="padding:8px 0 0">
                    <span class="rate">
                        <x-icon name="star" :size="14" />
                        {{ $product->avg_rating !== null ? rtrim(rtrim(number_format($product->avg_rating, 1), '0'), '.') : '—' }}
                        ({{ bn($product->reviews_count) }} রেটিং)
                    </span>
                    <span>SKU: {{ strtoupper($product->slug) }}</span>
                </div>
            </div>

            <div class="card" style="padding:16px">
                <div class="price">৳{{ number_format($product->price) }}@if($product->old_price)<s class="old">৳{{ number_format($product->old_price) }}</s>@endif</div>
                @if($product->discountPercent())
                    <span class="save-badge" style="margin-top:8px"><x-icon name="check" :size="14" /> {{ $product->discountPercent() }}% সাশ্রয়</span>
                @endif
                <div style="margin-top:10px">
                    @if($product->inStock())
                        <p class="stock-ok"><x-icon name="check-circle" :size="18" /> স্টকে আছে @if($product->stock <= 5)<span class="muted" style="font-weight:500">(মাত্র {{ $product->stock }}টি বাকি — তাড়াতাড়ি অর্ডার করুন)</span>@endif</p>
                    @else
                        <p class="stock-no"><x-icon name="x" :size="18" /> স্টক শেষ</p>
                    @endif
                </div>
                @if($product->description)<p class="muted" style="margin-top:10px">{{ $product->description }}</p>@endif
            </div>

            @if($product->inStock())
            <form method="POST" action="{{ route('cart.add', $product) }}" class="stack">
                @csrf
                <div class="qty" role="group" aria-label="পরিমাণ">
                    <button type="button" data-step="-1" aria-label="কমান"><x-icon name="minus" :size="18" /></button>
                    <input type="number" name="qty" value="1" min="1" max="{{ min(20, $product->stock) }}" inputmode="numeric" aria-label="পরিমাণ">
                    <button type="button" data-step="1" aria-label="বাড়ান"><x-icon name="plus" :size="18" /></button>
                </div>
                <div class="actions">
                    <button class="btn btn-ghost btn-lg" type="submit"><x-icon name="bag" :size="19" /> কার্টে রাখুন</button>
                    <button class="btn btn-primary btn-lg" type="submit" name="buy_now" value="1">এখনই কিনুন</button>
                </div>
            </form>
            @endif

            <div class="trust">
                <div><x-icon name="truck" :size="20" /><span><b>ডেলিভারি:</b> ঢাকার ভিতরে ৳{{ config('shop.shipping.inside') }} · বাইরে ৳{{ config('shop.shipping.outside') }} · ৳{{ number_format(config('shop.shipping.free_over')) }}+ অর্ডারে ফ্রি</span></div>
                <div><x-icon name="cash" :size="20" /><span><b>পেমেন্ট:</b> ক্যাশ অন ডেলিভারি, bKash, Nagad</span></div>
                <div><x-icon name="refresh" :size="20" /><span><b>রিটার্ন:</b> ত্রুটিপূর্ণ পণ্যে ৭ দিনের রিটার্ন সুবিধা</span></div>
            </div>
        </div>
    </div>

    @if($related->isNotEmpty())
    <div class="sec-head"><h2>আরও দেখুন</h2><a href="{{ route('shop', ['category' => $product->category->slug]) }}">সব দেখুন <x-icon name="arrow-right" :size="16" /></a></div>
    <div class="grid-products">@foreach($related as $product)@include('partials.product-card')@endforeach</div>
    @endif

    @include('partials.reviews')
</div>

{{-- মোবাইল স্টিকি বাই বার --}}
@if($product->inStock())
<div class="sticky-buy">
    <div class="price">৳{{ number_format($product->price) }}</div>
    <form method="POST" action="{{ route('cart.add', $product) }}" style="flex:1;display:flex">
        @csrf
        <input type="hidden" name="qty" value="1">
        <button class="btn btn-primary" type="submit" style="flex:1"><x-icon name="bag" :size="18" /> কার্টে রাখুন</button>
    </form>
</div>
@endif
@endsection
@push('scripts')
<script>
document.querySelectorAll('.qty').forEach(function (box) {
    var input = box.querySelector('input');
    box.querySelectorAll('[data-step]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var v = (parseInt(input.value, 10) || 1) + parseInt(btn.dataset.step, 10);
            input.value = Math.min(parseInt(input.max, 10) || 20, Math.max(1, v));
        });
    });
});
</script>
@endpush
