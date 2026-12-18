@php
    $my = $myReview ?? null;
    $rating = old('rating', $my->rating ?? 5);
@endphp
<form method="POST" action="{{ $my ? route('review.update', $my) : route('review.store', $product) }}" class="stack" novalidate>
    @csrf
    @if($my)@method('PUT')@endif

    <div class="field {{ $errors->has('rating') ? 'has-err' : '' }}">
        <label>আপনার রেটিং</label>
        <div class="star-input" role="radiogroup" aria-label="রেটিং">
            @for($i = 5; $i >= 1; $i--)
                <label class="star-opt">
                    <input type="radio" name="rating" value="{{ $i }}" @checked((int) $rating === $i)>
                    <x-icon name="star" :size="26" />
                </label>
            @endfor
        </div>
        @error('rating')<p class="err">{{ $message }}</p>@enderror
    </div>

    <div class="field {{ $errors->has('comment') ? 'has-err' : '' }}">
        <label for="comment">মতামত (ঐচ্ছিক)</label>
        <textarea id="comment" name="comment" maxlength="500" placeholder="পণ্যটা কেমন পেলেন লিখুন…">{{ old('comment', $my->comment ?? '') }}</textarea>
        @error('comment')<p class="err">{{ $message }}</p>@enderror
    </div>

    <div class="actions">
        <button class="btn btn-primary" type="submit"><x-icon name="send" :size="17" /> {{ $my ? 'আপডেট করুন' : 'রিভিউ প্রকাশ করুন' }}</button>
        @if($my)
        <button class="btn btn-danger" type="submit" form="del-review-{{ $my->id }}" onclick="return confirm('রিভিউটি মুছে ফেলবেন?')"><x-icon name="trash" :size="17" /> মুছুন</button>
        @endif
    </div>
</form>
@if($my)
<form id="del-review-{{ $my->id }}" method="POST" action="{{ route('review.destroy', $my) }}" class="hidden">@csrf @method('DELETE')</form>
@endif
