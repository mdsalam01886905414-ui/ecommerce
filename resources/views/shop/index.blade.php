@extends('layouts.app')
@section('title', 'সব পণ্য – '.config('shop.name'))
@section('content')
<div class="page">
    <h1>{{ $q !== '' ? "“{$q}” এর ফলাফল" : 'সব পণ্য' }}</h1>

    <nav class="chips" aria-label="ক্যাটাগরি">
        <a class="chip {{ $slug ? '' : 'on' }}" href="{{ route('shop', array_filter(['q' => $q, 'sort' => $sort !== 'new' ? $sort : null])) }}">সব</a>
        @foreach($categories as $c)
            <a class="chip {{ $slug === $c->slug ? 'on' : '' }}" href="{{ route('shop', array_filter(['category' => $c->slug, 'q' => $q, 'sort' => $sort !== 'new' ? $sort : null])) }}">{{ $c->name }}</a>
        @endforeach
    </nav>

    <form class="toolbar" method="GET" action="{{ route('shop') }}">
        <input type="hidden" name="q" value="{{ $q }}">
        @if($slug)<input type="hidden" name="category" value="{{ $slug }}">@endif
        <label class="sr" for="sort">সাজান</label>
        <select id="sort" name="sort" onchange="this.form.submit()">
            <option value="new" @selected($sort === 'new')>নতুন আগে</option>
            <option value="low" @selected($sort === 'low')>দাম: কম থেকে বেশি</option>
            <option value="high" @selected($sort === 'high')>দাম: বেশি থেকে কম</option>
        </select>
        <noscript><button class="btn btn-ghost" type="submit">প্রয়োগ</button></noscript>
    </form>

    @if($products->isEmpty())
        <div class="empty card">
            <h2>কিছু পাওয়া যায়নি</h2>
            <p>অন্য শব্দ দিয়ে খুঁজুন বা সব পণ্য দেখুন।</p>
            <a class="btn btn-primary" href="{{ route('shop') }}">সব পণ্য দেখুন</a>
        </div>
    @else
        <div class="grid-products">@foreach($products as $product)@include('partials.product-card')@endforeach</div>
        {{ $products->links('partials.pager') }}
    @endif
</div>
@endsection
