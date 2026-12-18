@extends('layouts.app')
@section('title', 'সব পণ্য – '.config('shop.name'))
@section('content')
<div class="page">
    <div class="page-head">
        <h1>{{ $q !== '' ? "“{$q}” এর ফলাফল" : 'সব পণ্য' }}</h1>
    </div>

    <div class="shop-layout">
        {{-- ডেস্কটপ সাইডবার --}}
        <aside class="card shop-side" style="padding:14px">
            <h2 style="font-size:.95rem;margin-bottom:10px">ক্যাটাগরি</h2>
            <nav class="cat-list" aria-label="ক্যাটাগরি">
                <a class="{{ $slug ? '' : 'on' }}" href="{{ route('shop', array_filter(['q' => $q, 'sort' => $sort !== 'new' ? $sort : null])) }}">সব পণ্য</a>
                @foreach($categories as $c)
                    <a class="{{ $slug === $c->slug ? 'on' : '' }}" href="{{ route('shop', array_filter(['category' => $c->slug, 'q' => $q, 'sort' => $sort !== 'new' ? $sort : null])) }}">
                        <img src="{{ asset('images/categories/'.$c->slug.'.jpg') }}" alt="" loading="lazy" onerror="this.remove()">
                        {{ $c->name }}
                    </a>
                @endforeach
            </nav>
        </aside>

        <div>
            {{-- মোবাইল ক্যাটাগরি চিপ --}}
            <nav class="chips" aria-label="ক্যাটাগরি" style="display:none" id="mobile-chips">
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
                <span class="count">{{ $products->total() }}টি পণ্য</span>
                <noscript><button class="btn btn-ghost btn-sm" type="submit">প্রয়োগ</button></noscript>
            </form>

            @if($products->isEmpty())
                <div class="empty card">
                    <div class="empty-ic"><x-icon name="search" :size="34" /></div>
                    <h2>কিছু পাওয়া যায়নি</h2>
                    <p>অন্য শব্দ দিয়ে খুঁজুন বা সব পণ্য দেখুন।</p>
                    <a class="btn btn-primary" href="{{ route('shop') }}">সব পণ্য দেখুন</a>
                </div>
            @else
                <div class="grid-products">@foreach($products as $product)@include('partials.product-card')@endforeach</div>
                {{ $products->links('partials.pager') }}
            @endif
        </div>
    </div>
</div>
@endsection
