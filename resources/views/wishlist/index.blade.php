@extends('layouts.app')
@section('title', 'পছন্দের তালিকা – '.config('shop.name'))
@section('content')
<div class="page">
    <div class="page-head"><h1>পছন্দের তালিকা</h1></div>
    @if($products->isEmpty())
        <div class="empty card">
            <div class="empty-ic"><x-icon name="heart" :size="34" /></div>
            <h2>তালিকা খালি</h2>
            <p>পণ্যের হার্ট আইকনে চাপ দিলে এখানে জমা হবে।</p>
            <a class="btn btn-primary" href="{{ route('shop') }}">পণ্য দেখুন</a>
        </div>
    @else
        <div class="grid-products">@foreach($products as $product)@include('partials.product-card')@endforeach</div>
    @endif
</div>
@endsection
