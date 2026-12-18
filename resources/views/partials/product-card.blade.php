@php $wished = in_array($product->id, \App\Models\Product::wishedIds(), true); @endphp
<article class="pcard">
    <form class="wish-form" method="POST" action="{{ route('wishlist.toggle', $product) }}">
        @csrf
        <button type="submit" class="wish {{ $wished ? 'on' : '' }}" aria-pressed="{{ $wished ? 'true' : 'false' }}"
                aria-label="{{ $wished ? 'পছন্দের তালিকা থেকে সরান' : 'পছন্দের তালিকায় রাখুন' }}">
            <x-icon name="heart" :size="19" />
        </button>
    </form>
    <a class="pcard-link" href="{{ route('product.show', $product) }}">
        @include('partials.tile')
        <h3>{{ $product->name }}</h3>
        <div class="price">৳{{ number_format($product->price) }}@if($product->old_price)<s>৳{{ number_format($product->old_price) }}</s>@endif</div>
        <div class="pmeta">
            <span class="rate">
                <x-icon name="star" :size="13" />
                @if(($product->reviews_count ?? 0) > 0)
                    {{ rtrim(rtrim(number_format($product->avg_rating, 1), '0'), '.') }}
                @else
                    নতুন
                @endif
            </span>
            <span>{{ $product->inStock() ? 'স্টকে আছে' : 'স্টক শেষ' }}</span>
        </div>
    </a>
    @if($product->inStock())
    <form method="POST" action="{{ route('cart.add', $product) }}">
        @csrf
        <button class="btn btn-primary btn-sm add-cart" type="submit"><x-icon name="bag" :size="16" /> কার্টে রাখুন</button>
    </form>
    @endif
</article>
