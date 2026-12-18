@extends('layouts.app')
@section('title', $order->number.' – '.config('shop.name'))
@section('content')
@php
    $flow = ['pending', 'confirmed', 'shipped', 'delivered'];
    $at = array_search($order->status, $flow, true);
@endphp
<div class="page stack">
    <div class="page-head">
        <a class="icon-btn" href="{{ route('orders.index') }}" aria-label="অর্ডার তালিকায় ফিরুন"><x-icon name="back" /></a>
        <h1 class="en">{{ $order->number }}</h1>
        <span class="status {{ $order->status }}" style="margin-left:auto">{{ $order->statusLabel() }}</span>
    </div>

    @if($order->status !== 'cancelled')
    <section class="card">
        <h2 style="margin-bottom:6px">অর্ডারের অবস্থা</h2>
        <ol class="steps" aria-label="অর্ডারের অবস্থা">
            @foreach($flow as $k => $s)
                <li class="{{ $at !== false && $k <= $at ? 'done' : '' }}">{{ \App\Models\Order::STATUSES[$s] }}</li>
            @endforeach
        </ol>
    </section>
    @endif

    <section class="card">
        <h2 style="margin-bottom:8px">পণ্যের তালিকা</h2>
        @foreach($order->items as $item)
            <div class="line-row" style="margin:0;padding:8px 0"><span>{{ $item->name }} × {{ $item->qty }}</span><span>৳{{ number_format($item->price * $item->qty) }}</span></div>
        @endforeach
        <div class="sum" style="margin-top:12px;padding-top:12px;border-top:1px solid var(--line)">
            <div><span>সাবটোটাল</span><span>৳{{ number_format($order->subtotal) }}</span></div>
            <div><span>ডেলিভারি চার্জ</span><span>{{ $order->shipping ? '৳'.number_format($order->shipping) : 'ফ্রি' }}</span></div>
            <div class="total"><span>মোট</span><span>৳{{ number_format($order->total) }}</span></div>
        </div>
    </section>

    <section class="card">
        <h2 style="margin-bottom:10px">ডেলিভারি ও পেমেন্ট</h2>
        <dl class="kv">
            <dt>নাম</dt><dd>{{ $order->name }}</dd>
            <dt>মোবাইল</dt><dd>{{ $order->phone }}</dd>
            <dt>ঠিকানা</dt><dd>{{ $order->address }} ({{ $order->zoneLabel() }})</dd>
            <dt>পেমেন্ট</dt><dd>{{ $order->paymentLabel() }}@if($order->payment_txn) · TrxID: {{ $order->payment_txn }}@endif</dd>
            @if($order->note)<dt>নোট</dt><dd>{{ $order->note }}</dd>@endif
            <dt>তারিখ</dt><dd>{{ $order->created_at->format('d/m/Y, h:i A') }}</dd>
        </dl>
    </section>

    <div class="actions no-print">
        <a class="btn btn-ghost btn-lg" href="{{ route('orders.invoice', $order) }}"><x-icon name="printer" :size="18" /> ইনভয়েস</a>
        <form method="POST" action="{{ route('orders.reorder', $order) }}">@csrf
            <button class="btn btn-primary btn-lg" type="submit"><x-icon name="repeat" :size="18" /> আবার অর্ডার করুন</button>
        </form>
    </div>

    @if($order->canCancel())
    <form method="POST" action="{{ route('orders.cancel', $order) }}" onsubmit="return confirm('অর্ডারটি বাতিল করবেন?')">
        @csrf
        <button class="btn btn-danger btn-block" type="submit">অর্ডার বাতিল করুন</button>
    </form>
    @endif
</div>
<div style="height:24px"></div>
@endsection
