@extends('layouts.app')
@section('title', 'আমার অর্ডার – '.config('shop.name'))
@section('content')
<div class="page">
    <h1 class="page-head">আমার অর্ডার</h1>
    @if($orders->isEmpty())
        <div class="empty card">
            <h2>এখনো কোনো অর্ডার নেই</h2>
            <p>প্রথম অর্ডার করলে এখানে অবস্থা দেখতে পারবেন।</p>
            <a class="btn btn-primary" href="{{ route('shop') }}">কেনাকাটা শুরু করুন</a>
        </div>
    @else
        <div class="stack">
        @foreach($orders as $o)
            <a class="order-row" href="{{ route('orders.show', $o) }}">
                <div>
                    <strong>{{ $o->number }}</strong>
                    <div class="muted">{{ $o->created_at->format('d/m/Y') }} · {{ $o->items_count }}টি পণ্য</div>
                </div>
                <div class="right">
                    <strong>৳{{ number_format($o->total) }}</strong><br>
                    <span class="status {{ $o->status }}">{{ $o->statusLabel() }}</span>
                </div>
            </a>
        @endforeach
        </div>
        {{ $orders->links('partials.pager') }}
    @endif
</div>
@endsection
