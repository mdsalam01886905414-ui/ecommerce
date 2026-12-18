@extends('layouts.app')
@section('title', 'অ্যাকাউন্ট খুলুন – '.config('shop.name'))
@section('content')
<div class="page auth">
    <div class="card auth-card">
        <div class="auth-head">
            <span class="brand-mark"><x-icon name="bag" :size="24" /></span>
            <h1>অ্যাকাউন্ট খুলুন</h1>
            <p>মাত্র এক মিনিটে — অর্ডার ট্র্যাকিংসহ সব সুবিধা</p>
        </div>
        <form method="POST" action="{{ route('register') }}" class="auth-body stack" novalidate>
            @csrf
            @foreach([['name','নাম','text','name'],['email','ইমেইল','email','email'],['phone','মোবাইল নম্বর (ঐচ্ছিক)','tel','tel']] as [$k,$label,$type,$ac])
            <div class="field {{ $errors->has($k) ? 'has-err' : '' }}">
                <label for="{{ $k }}">{{ $label }}</label>
                <input id="{{ $k }}" name="{{ $k }}" type="{{ $type }}" autocomplete="{{ $ac }}" value="{{ old($k) }}" @if($k==='phone') inputmode="numeric" placeholder="01XXXXXXXXX" @else required @endif>
                @error($k)<p class="err">{{ $message }}</p>@enderror
            </div>
            @endforeach
            <div class="field {{ $errors->has('password') ? 'has-err' : '' }}">
                <label for="password">পাসওয়ার্ড (কমপক্ষে ৮ অক্ষর)</label>
                <input id="password" name="password" type="password" autocomplete="new-password" required>
                @error('password')<p class="err">{{ $message }}</p>@enderror
            </div>
            <div class="field">
                <label for="password_confirmation">পাসওয়ার্ড আবার লিখুন</label>
                <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" required>
            </div>
            <button class="btn btn-primary btn-block btn-lg" type="submit">অ্যাকাউন্ট খুলুন</button>
        </form>
    </div>
    <p class="auth-alt">আগেই অ্যাকাউন্ট আছে? <a href="{{ route('login') }}">লগইন করুন</a></p>
</div>
@endsection
