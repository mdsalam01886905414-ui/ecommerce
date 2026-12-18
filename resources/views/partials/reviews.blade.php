<section class="card stack" id="reviews">
    <div class="sec-head" style="margin-top:0">
        <h2>কাস্টমার রিভিউ</h2>
        @if($product->reviews_count > 0)
            <span class="muted">{{ bn($product->reviews_count) }}টি রিভিউ</span>
        @endif
    </div>

    <div class="review-summary">
        <div class="review-score">
            <b>{{ $product->avg_rating !== null ? rtrim(rtrim(number_format($product->avg_rating, 1), '0'), '.') : '—' }}</b>
            <span class="muted">এর ৫-এ</span>
        </div>
        <div class="review-score-side">
            @if($product->avg_rating !== null)
                <x-stars :rating="$product->avg_rating" :size="18" />
            @else
                <span class="save-badge"><x-icon name="sparkles" :size="13" /> নতুন পণ্য</span>
            @endif
            @if($product->reviews_count === 0)
                <p class="muted" style="margin-top:8px">এখনো কোনো রিভিউ নেই। প্রথম রিভিউটা আপনিই লিখুন।</p>
            @endif
        </div>
    </div>

    @forelse($product->reviews as $r)
        <article class="review">
            <span class="avatar">{{ mb_strtoupper(mb_substr($r->user->name, 0, 1)) }}</span>
            <div class="review-body">
                <div class="review-head">
                    <b>{{ $r->user->name }}</b>
                    <x-stars :rating="$r->rating" :size="13" />
                    <span class="muted">{{ $r->created_at->diffForHumans() }}</span>
                </div>
                @if($r->comment)<p>{{ $r->comment }}</p>@endif
            </div>
        </article>
    @empty
        <p class="muted" style="text-align:center;padding:8px 0">রিভিউ নেই</p>
    @endforelse

    <div class="review-form-box">
        @auth
            <h3 style="font-size:1rem">{{ $myReview ? 'আপনার রিভিউ আপডেট করুন' : 'রিভিউ লিখুন' }}</h3>
            @include('partials.review-form')
        @else
            <div class="empty-ic" style="margin-bottom:8px"><x-icon name="user" :size="30" /></div>
            <p style="text-align:center">রিভিউ লিখতে <a class="link" href="{{ route('login') }}">লগইন</a> করুন।</p>
        @endauth
    </div>
</section>
