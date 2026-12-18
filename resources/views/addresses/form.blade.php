@extends('layouts.app')
@section('title', isset($address) && $address->exists ? 'ঠিকানা সম্পাদনা – '.config('shop.name') : 'নতুন ঠিকানা – '.config('shop.name'))
@section('content')
@php $editing = $address->exists; @endphp
<div class="page stack" style="max-width:640px;margin-inline:auto">
    <div class="page-head">
        <h1>{{ $editing ? 'ঠিকানা সম্পাদনা' : 'নতুন ঠিকানা' }}</h1>
    </div>

    <form method="POST" action="{{ $editing ? route('addresses.update', $address) : route('addresses.store') }}" class="card stack" novalidate>
        @csrf
        @if($editing)@method('PUT')@endif

        <div class="field {{ $errors->has('label') ? 'has-err' : '' }}">
            <label for="label">ঠিকানার নাম</label>
            <input id="label" name="label" type="text" maxlength="40" placeholder="যেমন: বাসা, অফিস, প্রবাস" value="{{ old('label', $address->label) }}" required>
            @error('label')<p class="err">{{ $message }}</p>@enderror
        </div>

        <div class="field {{ $errors->has('name') ? 'has-err' : '' }}">
            <label for="name">নাম</label>
            <input id="name" name="name" type="text" autocomplete="name" maxlength="100" value="{{ old('name', $address->name) }}" required>
            @error('name')<p class="err">{{ $message }}</p>@enderror
        </div>

        <div class="field {{ $errors->has('phone') ? 'has-err' : '' }}">
            <label for="phone">মোবাইল নম্বর</label>
            <input id="phone" name="phone" type="tel" autocomplete="tel" inputmode="numeric" placeholder="01XXXXXXXXX" value="{{ old('phone', $address->phone) }}" required>
            @error('phone')<p class="err">{{ $message }}</p>@enderror
        </div>

        <fieldset class="opts" style="border:0;padding:0;margin:0">
            <legend class="field"><label>ডেলিভারি এলাকা</label></legend>
            <label class="opt"><input type="radio" name="zone" value="inside" @checked(old('zone', $address->zone) === 'inside')><span><b>ঢাকার ভিতরে</b><span>৳{{ config('shop.shipping.inside') }} · ২–৩ দিন</span></span></label>
            <label class="opt"><input type="radio" name="zone" value="outside" @checked(old('zone', $address->zone) === 'outside')><span><b>ঢাকার বাইরে</b><span>৳{{ config('shop.shipping.outside') }} · ৩–৫ দিন</span></span></label>
            @error('zone')<p class="err">{{ $message }}</p>@enderror
        </fieldset>

        <div class="field {{ $errors->has('address') ? 'has-err' : '' }}">
            <label for="address">পূর্ণ ঠিকানা</label>
            <textarea id="address" name="address" autocomplete="street-address" maxlength="300" placeholder="বাড়ি/রোড, এলাকা, থানা, জেলা" required>{{ old('address', $address->address) }}</textarea>
            @error('address')<p class="err">{{ $message }}</p>@enderror
        </div>

        <label class="opt" style="align-items:center">
            <input type="checkbox" name="is_default" value="1" @checked(old('is_default', $address->is_default))>
            <span><b>ডিফল্ট ঠিকানা হিসেবে রাখুন</b><span>চেকআউটে আগে থেকে এটিই বাছাই থাকবে</span></span>
        </label>

        <div class="actions">
            <a class="btn btn-ghost btn-lg" href="{{ route('addresses.index') }}"><x-icon name="chevron-left" :size="18" /> ফিরে যান</a>
            <button class="btn btn-primary btn-lg" type="submit"><x-icon name="check" :size="18" /> {{ $editing ? 'আপডেট করুন' : 'ঠিকানা সেভ করুন' }}</button>
        </div>
    </form>
</div>
<div style="height:24px"></div>
@endsection
