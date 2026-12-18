@extends('layouts.app')
@section('title', 'লগইন – '.config('shop.name'))
@section('content')
<div class="page auth">
    <h1 class="page-head">লগইন</h1>
    <form method="POST" action="{{ route('login') }}" class="card stack" novalidate>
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
        <button class="btn btn-primary btn-block" type="submit">লগইন করুন</button>
    </form>
    <p class="muted" style="text-align:center;margin-top:16px">নতুন? <a href="{{ route('register') }}" style="color:var(--brand);font-weight:600">অ্যাকাউন্ট খুলুন</a></p>
</div>
@endsection
