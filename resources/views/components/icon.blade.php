@props(['name', 'size' => 22])
<svg width="{{ $size }}" height="{{ $size }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false" {{ $attributes }}>
@switch($name)
@case('home')<path d="M3 11l9-8 9 8"/><path d="M5 10v10h14V10"/>@break
@case('grid')<rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/>@break
@case('heart')<path d="M12 20s-8-4.9-8-11a4.5 4.5 0 018-2.8A4.5 4.5 0 0120 9c0 6.1-8 11-8 11z"/>@break
@case('bag')<path d="M5 8h14l-1 12H6L5 8z"/><path d="M9 8V6a3 3 0 016 0v2"/>@break
@case('user')<circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 3.6-6 8-6s8 2 8 6"/>@break
@case('search')<circle cx="11" cy="11" r="7"/><path d="M20 20l-4-4"/>@break
@case('trash')<path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13"/>@break
@case('plus')<path d="M12 5v14M5 12h14"/>@break
@case('minus')<path d="M5 12h14"/>@break
@case('check')<path d="M5 12l5 5 9-10"/>@break
@case('back')<path d="M15 5l-7 7 7 7"/>@break
@case('truck')<path d="M2 6h12v10H2zM14 10h4l4 3v3h-8"/><circle cx="7" cy="18" r="2"/><circle cx="17" cy="18" r="2"/>@break
@case('cash')<rect x="2" y="6" width="20" height="12" rx="2"/><circle cx="12" cy="12" r="2.5"/>@break
@case('box')<path d="M3 7l9-4 9 4v10l-9 4-9-4z"/><path d="M3 7l9 4 9-4M12 11v10"/>@break
@endswitch
</svg>
