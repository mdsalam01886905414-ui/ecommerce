@extends('layouts.app')
@section('title', 'প্রোফাইল সেটিংস – '.config('shop.name'))
@section('content')
<div class="page stack">
    <div class="page-head">
        <a class="icon-btn" href="{{ route('dashboard') }}" aria-label="ড্যাশবোর্ডে ফিরুন"><x-icon name="chevron-left" /></a>
        <h1>প্রোফাইল সেটিংস</h1>
    </div>

    <div class="user-chip">
        <span class="avatar">{{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}</span>
        <div>
            <strong style="font-size:1.1rem">{{ $user->name }}</strong>
            <span style="display:block">{{ $user->email }}</span>
        </div>
    </div>

    <div class="menu-grid">
        <a class="menu-card" href="{{ route('dashboard') }}"><span class="perk-ic"><x-icon name="user" :size="20" /></span> ড্যাশবোর্ড</a>
        <a class="menu-card" href="{{ route('addresses.index') }}"><span class="perk-ic"><x-icon name="map" :size="20" /></span> আমার ঠিকানা</a>
        <a class="menu-card" href="{{ route('orders.index') }}"><span class="perk-ic"><x-icon name="package" :size="20" /></span> আমার অর্ডার</a>
        <a class="menu-card" href="{{ route('wishlist') }}"><span class="perk-ic"><x-icon name="heart" :size="20" /></span> পছন্দের তালিকা</a>
    </div>

    <form method="POST" action="{{ route('profile.update') }}" class="card stack" novalidate>
        @csrf @method('PUT')
        <h2>ব্যক্তিগত তথ্য</h2>
        @foreach([['name','নাম','text','name'],['email','ইমেইল','email','email'],['phone','মোবাইল নম্বর','tel','tel']] as [$k,$label,$type,$ac])
        <div class="field {{ $errors->has($k) ? 'has-err' : '' }}">
            <label for="{{ $k }}">{{ $label }}</label>
            <input id="{{ $k }}" name="{{ $k }}" type="{{ $type }}" autocomplete="{{ $ac }}" value="{{ old($k, $user->{$k}) }}" @if($k==='phone') inputmode="numeric" @endif>
            @error($k)<p class="err">{{ $message }}</p>@enderror
        </div>
        @endforeach
        <div class="field">
            <label for="address">ডেলিভারি ঠিকানা</label>
            <textarea id="address" name="address" autocomplete="street-address">{{ old('address', $user->address) }}</textarea>
            @error('address')<p class="err">{{ $message }}</p>@enderror
        </div>
        <button class="btn btn-primary" type="submit"><x-icon name="check" :size="18" /> সেভ করুন</button>
    </form>

    <form method="POST" action="{{ route('profile.password') }}" class="card stack" novalidate>
        @csrf @method('PUT')
        <h2>পাসওয়ার্ড বদলান</h2>
        <div class="field {{ $errors->has('current_password') ? 'has-err' : '' }}">
            <label for="current_password">বর্তমান পাসওয়ার্ড</label>
            <input id="current_password" name="current_password" type="password" autocomplete="current-password">
            @error('current_password')<p class="err">{{ $message }}</p>@enderror
        </div>
        <div class="field {{ $errors->has('password') ? 'has-err' : '' }}">
            <label for="password">নতুন পাসওয়ার্ড</label>
            <input id="password" name="password" type="password" autocomplete="new-password">
            @error('password')<p class="err">{{ $message }}</p>@enderror
        </div>
        <div class="field">
            <label for="password_confirmation">নতুন পাসওয়ার্ড আবার লিখুন</label>
            <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password">
        </div>
        <button class="btn btn-primary" type="submit">পাসওয়ার্ড বদলান</button>
    </form>

    <form method="POST" action="{{ route('logout') }}">@csrf
        <button class="btn btn-danger btn-block" type="submit"><x-icon name="logout" :size="18" /> লগআউট</button>
    </form>
</div>
@endsection
