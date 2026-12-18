@extends('layouts.app')
@section('title', 'আমার ঠিকানা – '.config('shop.name'))
@section('content')
<div class="page stack">
    <div class="page-head">
        <h1>আমার ঠিকানা</h1>
        <a class="btn btn-primary btn-sm" href="{{ route('addresses.create') }}"><x-icon name="plus" :size="17" /> নতুন ঠিকানা</a>
    </div>

    @if($addresses->isEmpty())
        <div class="empty card">
            <div class="empty-ic"><x-icon name="map" :size="34" /></div>
            <h2>কোনো ঠিকানা নেই</h2>
            <p>ঠিকানা সেভ করলে পরের অর্ডারে আর লিখতে হবে না — এক ক্লিকে বেছে নিতে পারবেন।</p>
            <a class="btn btn-primary" href="{{ route('addresses.create') }}"><x-icon name="plus" :size="18" /> ঠিকানা যোগ করুন</a>
        </div>
    @else
        <div class="addr-grid">
            @foreach($addresses as $a)
                <article class="card addr {{ $a->is_default ? 'default' : '' }}">
                    <div class="addr-head">
                        <span class="addr-label"><x-icon name="map" :size="15" /> {{ $a->label }}</span>
                        @if($a->is_default)<span class="save-badge"><x-icon name="check" :size="13" /> ডিফল্ট</span>@endif
                    </div>
                    <div class="addr-body">
                        <b>{{ $a->name }}</b>
                        <span class="muted">{{ $a->phone }}</span>
                        <span>{{ $a->address }}</span>
                        <span class="muted">{{ $a->zoneLabel() }}</span>
                    </div>
                    <div class="addr-actions">
                        @unless($a->is_default)
                        <form method="POST" action="{{ route('addresses.default', $a) }}">@csrf
                            <button class="btn btn-ghost btn-sm" type="submit">ডিফল্ট করুন</button>
                        </form>
                        @endunless
                        <a class="btn btn-ghost btn-sm" href="{{ route('addresses.edit', $a) }}"><x-icon name="pencil" :size="15" /> সম্পাদনা</a>
                        <form method="POST" action="{{ route('addresses.destroy', $a) }}" onsubmit="return confirm('এই ঠিকানাটি মুছে ফেলবেন?')">@csrf @method('DELETE')
                            <button class="btn btn-danger btn-sm" type="submit"><x-icon name="trash" :size="15" /> মুছুন</button>
                        </form>
                    </div>
                </article>
            @endforeach
        </div>
    @endif

    <div style="text-align:center;margin-top:18px">
        <a class="btn btn-ghost" href="{{ route('dashboard') }}"><x-icon name="chevron-left" :size="18" /> ড্যাশবোর্ডে ফিরুন</a>
    </div>
</div>
<div style="height:24px"></div>
@endsection
