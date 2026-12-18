<div class="tile t{{ $product->id % 6 }}">
    @if($product->imageUrl())
        <img src="{{ $product->imageUrl() }}" alt="{{ $product->name }}" loading="lazy" onerror="this.remove()">
    @else
        <span aria-hidden="true">{{ mb_substr($product->name, 0, 1) }}</span>
    @endif
    @if(! $product->inStock())
        <span class="tag out">স্টক শেষ</span>
    @elseif($product->discountPercent())
        <span class="tag">-{{ $product->discountPercent() }}%</span>
    @endif
</div>
