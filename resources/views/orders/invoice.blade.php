@extends('layouts.app')
@section('title', 'ইনভয়েস '.$order->number.' – '.config('shop.name'))
@section('content')
<div class="page stack" id="invoice">
    <div class="page-head no-print">
        <a class="icon-btn" href="{{ route('orders.show', $order) }}" aria-label="অর্ডারে ফিরুন"><x-icon name="chevron-left" /></a>
        <h1>ইনভয়েস</h1>
        <button class="btn btn-primary btn-sm" type="button" onclick="window.print()"><x-icon name="printer" :size="17" /> প্রিন্ট</button>
    </div>

    <div class="card invoice-sheet">
        <div class="inv-head">
            <div class="brand">
                <span class="brand-mark"><x-icon name="bag" :size="20" /></span>
                <span><span class="brand-name">Shop<em>ora</em></span>
                <span class="brand-tag">Shop Smart</span></span>
            </div>
            <div class="inv-meta">
                <strong class="en">{{ $order->number }}</strong>
                <span>তারিখ: {{ $order->created_at->format('d/m/Y') }}</span>
                <span class="status {{ $order->status }}">{{ $order->statusLabel() }}</span>
            </div>
        </div>

        <div class="inv-cols">
            <div>
                <h4>ডেলিভারি ঠিকানা</h4>
                <b>{{ $order->name }}</b>
                <span>{{ $order->phone }}</span>
                <span>{{ $order->address }}</span>
                <span>{{ $order->zoneLabel() }}</span>
            </div>
            <div>
                <h4>পেমেন্ট</h4>
                <b>{{ $order->paymentLabel() }}</b>
                @if($order->payment_txn)<span>TrxID: {{ $order->payment_txn }}</span>@endif
                @if($order->note)<span>নোট: {{ $order->note }}</span>@endif
            </div>
        </div>

        <table class="inv-table">
            <thead>
                <tr><th>#</th><th>পণ্য</th><th class="num">পরিমাণ</th><th class="num">দাম</th><th class="num">মোট</th></tr>
            </thead>
            <tbody>
                @foreach($order->items as $i => $item)
                <tr>
                    <td class="num">{{ $i + 1 }}</td>
                    <td>{{ $item->name }}</td>
                    <td class="num">{{ $item->qty }}</td>
                    <td class="num">৳{{ number_format($item->price) }}</td>
                    <td class="num">৳{{ number_format($item->price * $item->qty) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div class="inv-sum">
            <div><span>সাবটোটাল</span><span>৳{{ number_format($order->subtotal) }}</span></div>
            <div><span>ডেলিভারি চার্জ</span><span>{{ $order->shipping ? '৳'.number_format($order->shipping) : 'ফ্রি' }}</span></div>
            <div class="total"><span>মোট</span><span>৳{{ number_format($order->total) }}</span></div>
        </div>

        <div class="inv-foot">
            <span>{{ config('shop.name') }} · {{ config('shop.phone') }} · {{ config('shop.email') }}</span>
            <span>সারা দেশে হোম ডেলিভারি</span>
        </div>
    </div>
</div>
<div style="height:24px"></div>
@endsection
