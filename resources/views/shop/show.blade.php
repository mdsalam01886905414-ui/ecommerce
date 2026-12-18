@extends('layouts.app')
@section('title', $product->name.' – '.config('shop.name'))
@section('content')
<div class="page">
    <div class="detail">
        @include('partials.tile')
        <div class="stack">
            <a class="muted" href="{{ route('shop', ['category' => $product->category->slug]) }}">{{ $product->category->name }}</a>
            <h1>{{ $product->name }}</h1>
            <div class="price">৳{{ number_format($product->price) }}@if($product->old_price)<s>৳{{ number_format($product->old_price) }}</s>@endif</div>
            @if($product->inStock())
                <p class="stock-ok">স্টকে আছে@if($product->stock <= 5) (মাত্র {{ $product->stock }}টি বাকি)@endif</p>
            @else
                <p class="stock-no">স্টক শেষ</p>
            @endif
            @if($product->description)<p>{{ $product->description }}</p>@endif

            @if($product->inStock())
            <form method="POST" action="{{ route('cart.add', $product) }}" class="stack">
                @csrf
                <div class="qty" role="group" aria-label="পরিমাণ">
                    <button type="button" data-step="-1" aria-label="কমান"><x-icon name="minus" :size="18" /></button>
                    <input type="number" name="qty" value="1" min="1" max="{{ min(20, $product->stock) }}" inputmode="numeric" aria-label="পরিমাণ">
                    <button type="button" data-step="1" aria-label="বাড়ান"><x-icon name="plus" :size="18" /></button>
                </div>
                <div class="actions">
                    <button class="btn btn-ghost" type="submit">কার্টে রাখুন</button>
                    <button class="btn btn-primary" type="submit" name="buy_now" value="1">এখনই কিনুন</button>
                </div>
            </form>
            @endif
        </div>
    </div>

    @if($related->isNotEmpty())
    <div class="sec-head"><h2>আরও দেখুন</h2></div>
    <div class="grid-products">@foreach($related as $product)@include('partials.product-card')@endforeach</div>
    @endif
</div>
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
