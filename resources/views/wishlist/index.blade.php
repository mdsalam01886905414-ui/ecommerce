@extends('layouts.app')
@section('title', 'পছন্দের তালিকা – '.config('shop.name'))
@section('content')
<div class="page">
    <h1 class="page-head">পছন্দের তালিকা</h1>
    @if($products->isEmpty())
        <div class="empty card">
            <h2>তালিকা খালি</h2>
            <p>পণ্যের হার্ট আইকনে চাপ দিলে এখানে জমা হবে।</p>
            <a class="btn btn-primary" href="{{ route('shop') }}">পণ্য দেখুন</a>
        </div>
    @else
        <div class="grid-products">@foreach($products as $product)@include('partials.product-card')@endforeach</div>
    @endif
</div>
@endsection
