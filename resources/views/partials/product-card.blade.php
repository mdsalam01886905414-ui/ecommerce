@php $wished = in_array($product->id, \App\Models\Product::wishedIds(), true); @endphp
<article class="pcard">
    <form class="wish-form" method="POST" action="{{ route('wishlist.toggle', $product) }}">
        @csrf
        <button type="submit" class="wish {{ $wished ? 'on' : '' }}" aria-pressed="{{ $wished ? 'true' : 'false' }}"
                aria-label="{{ $wished ? 'পছন্দের তালিকা থেকে সরান' : 'পছন্দের তালিকায় রাখুন' }}">
            <x-icon name="heart" :size="20" />
        </button>
    </form>
    <a class="pcard-link" href="{{ route('product.show', $product) }}">
        @include('partials.tile')
        <h3>{{ $product->name }}</h3>
        <div class="price">৳{{ number_format($product->price) }}@if($product->old_price)<s>৳{{ number_format($product->old_price) }}</s>@endif</div>
    </a>
</article>
