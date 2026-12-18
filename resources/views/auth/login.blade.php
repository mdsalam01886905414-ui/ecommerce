@extends('layouts.app')
@section('title', 'লগইন – '.config('shop.name'))
@section('content')
<div class="page auth">
    <div class="card auth-card">
        <div class="auth-head">
            <span class="brand-mark"><x-icon name="bag" :size="24" /></span>
            <h1>ফিরে আসায় স্বাগতম</h1>
            <p>লগইন করে কেনাকাটা চালিয়ে যান</p>
        </div>
        <form method="POST" action="{{ route('login') }}" class="auth-body stack" novalidate>
            @csrf
            <div class="field {{ $errors->has('email') ? 'has-err' : '' }}">
                <label for="email">ইমেইল</label>
                <input id="email" name="email" type="email" autocomplete="email" value="{{ old('email') }}" required autofocus>
                @error('email')<p class="err">{{ $message }}</p>@enderror
            </div>
            <div class="field {{ $errors->has('password') ? 'has-err' : '' }}">
                <label for="password">পাসওয়ার্ড</label>
                <input id="password" name="password" type="password" autocomplete="current-password" required>
                @error('password')<p class="err">{{ $message }}</p>@enderror
            </div>
            <label class="check"><input type="checkbox" name="remember" value="1"> আমাকে মনে রাখুন</label>
            <button class="btn btn-primary btn-block btn-lg" type="submit">লগইন করুন</button>
        </form>
    </div>
    <p class="auth-alt">নতুন? <a href="{{ route('register') }}">অ্যাকাউন্ট খুলুন</a></p>
</div>
@endsection
