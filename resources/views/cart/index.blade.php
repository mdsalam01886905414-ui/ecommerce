@extends('layouts.app')
@section('title', 'কার্ট – '.config('shop.name'))
@section('content')
@php
    $freeOver = config('shop.shipping.free_over');
    $pct = min(100, $subtotal > 0 ? round($subtotal / $freeOver * 100) : 0);
@endphp
<div class="page">
    <div class="page-head"><h1>আপনার কার্ট</h1><span class="muted">{{ $items->count() }}টি পণ্য</span></div>
    @if($items->isEmpty())
        <div class="empty card">
            <div class="empty-ic"><x-icon name="bag" :size="34" /></div>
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
                    <div class="muted">৳{{ number_format($product->price) }} /টি</div>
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
            <h2>অর্ডারের সারাংশ</h2>
            <div>
                @if($subtotal >= $freeOver)
                    <p class="ship-note"><b>অভিনন্দন!</b> আপনার অর্ডারে ডেলিভারি সম্পূর্ণ ফ্রি।</p>
                @else
                    <p class="ship-note">আরও <b>৳{{ number_format($freeOver - $subtotal) }}</b> যোগ করলে ডেলিভারি ফ্রি পাবেন</p>
                @endif
                <div class="ship-progress" style="margin-top:8px"><i style="width:{{ $pct }}%"></i></div>
            </div>
            <div class="sum">
                <div><span>সাবটোটাল</span><span>৳{{ number_format($subtotal) }}</span></div>
                <div class="muted"><span>ডেলিভারি চার্জ</span><span>চেকআউটে দেখাবে</span></div>
            </div>
            <a class="btn btn-primary btn-block btn-lg" href="{{ route('checkout') }}">চেকআউট করুন <x-icon name="arrow-right" :size="18" /></a>
            <a class="btn btn-ghost btn-block" href="{{ route('shop') }}">আরও পণ্য দেখুন</a>
            <p class="muted" style="font-size:.82rem;text-align:center;display:flex;align-items:center;justify-content:center;gap:6px"><x-icon name="shield" :size="15" /> নিরাপদ পেমেন্ট · COD / bKash / Nagad</p>
        </div>
    </div>
    @endif
</div>
@endsection
