@extends('layouts.app')
@section('title', 'কার্ট – '.config('shop.name'))
@section('content')
<div class="page">
    <h1 class="page-head">আপনার কার্ট</h1>
    @if($items->isEmpty())
        <div class="empty card">
            <h2>কার্ট খালি</h2>
            <p>পছন্দের পণ্য কার্টে রাখলে এখানে দেখা যাবে।</p>
            <a class="btn btn-primary" href="{{ route('shop') }}">কেনাকাটা শুরু করুন</a>
        </div>
    @else
    <div class="two-col">
        <div class="card">
            @foreach($items as $i)
            @php $product = $i->product; @endphp
            <div class="line">
                @include('partials.tile')
                <div>
                    <a href="{{ route('product.show', $product) }}"><strong>{{ $product->name }}</strong></a>
                    <div class="muted">৳{{ number_format($product->price) }}</div>
                    <div class="line-row">
                        <div class="qty-mini">
                            <form method="POST" action="{{ route('cart.update', $product) }}">@csrf @method('PATCH')
                                <input type="hidden" name="qty" value="{{ $i->qty - 1 }}">
                                <button type="submit" aria-label="কমান"><x-icon name="minus" :size="16" /></button>
                            </form>
                            <span aria-live="polite">{{ $i->qty }}</span>
                            <form method="POST" action="{{ route('cart.update', $product) }}">@csrf @method('PATCH')
                                <input type="hidden" name="qty" value="{{ $i->qty + 1 }}">
                                <button type="submit" aria-label="বাড়ান" @disabled($i->qty >= min(20, $product->stock))><x-icon name="plus" :size="16" /></button>
                            </form>
                        </div>
                        <strong>৳{{ number_format($i->total) }}</strong>
                        <form method="POST" action="{{ route('cart.remove', $product) }}">@csrf @method('DELETE')
                            <button class="icon-btn" type="submit" aria-label="{{ $product->name }} সরান"><x-icon name="trash" :size="20" /></button>
                        </form>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        <div class="card sticky stack">
            <div class="sum">
                <div><span>সাবটোটাল</span><span>৳{{ number_format($subtotal) }}</span></div>
                <div class="muted"><span>ডেলিভারি চার্জ</span><span>চেকআউটে দেখাবে</span></div>
            </div>
            <a class="btn btn-primary btn-block" href="{{ route('checkout') }}">চেকআউট করুন</a>
            <a class="btn btn-ghost btn-block" href="{{ route('shop') }}">আরও পণ্য দেখুন</a>
        </div>
    </div>
    @endif
</div>
@endsection
