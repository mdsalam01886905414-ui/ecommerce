@props(['rating' => 0, 'size' => 16])
@php $rating = max(0, min(5, (float) $rating)); @endphp
<span class="stars" aria-label="{{ bn($rating) }} এর ৫-এ রেটিং">
    @for($i = 1; $i <= 5; $i++)
        <svg width="{{ $size }}" height="{{ $size }}" viewBox="0 0 24 24" fill="{{ $i <= round($rating) ? 'currentColor' : 'none' }}" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3l2.7 5.6 6.1.8-4.5 4.3 1.1 6.1L12 16.9 6.6 19.8l1.1-6.1L3.2 9.4l6.1-.8z"/></svg>
    @endfor
</span>
