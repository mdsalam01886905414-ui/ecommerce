@extends('layouts.app')
@section('title', 'চেকআউট – '.config('shop.name'))
@section('content')
@php
    $f = config('shop.shipping');
    $freeOver = $f['free_over'];
    $zone = old('zone', 'inside');
    $pay = old('payment_method', 'cod');
    $addrJson = $addresses->map(fn ($a) => [
        'name' => $a->name, 'phone' => $a->phone, 'zone' => $a->zone, 'address' => $a->address,
    ])->values()->all();
@endphp
<div class="page">
    <div class="page-head"><h1>চেকআউট</h1></div>

    <div class="check-steps" aria-label="চেকআউট ধাপ">
        <span class="on"><span class="n">১</span> ডেলিভারি তথ্য</span><span class="bar"></span>
        <span class="on"><span class="n">২</span> পেমেন্ট</span><span class="bar"></span>
        <span><span class="n">৩</span> নিশ্চিত করুন</span>
    </div>

    <form method="POST" action="{{ route('checkout.store') }}" class="two-col" novalidate>
        @csrf
        <div class="stack">
            <section class="card stack">
                <h2>ডেলিভারি তথ্য</h2>
                @if($addresses->isNotEmpty())
                <div class="field">
                    <label for="saved-address">সেভ করা ঠিকানা</label>
                    <select id="saved-address" data-addresses='{{ json_encode($addrJson, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP) }}'>
                        <option value="">— নতুন ঠিকানা লিখুন —</option>
                        @foreach($addresses as $a)
                            <option value="{{ $a->id }}" @selected($a->is_default)>{{ $a->label }} — {{ $a->name }}, {{ $a->phone }}</option>
                        @endforeach
                    </select>
                </div>
                @endif
                @foreach([['name','নাম','text','name'],['phone','মোবাইল নম্বর','tel','tel']] as [$k,$label,$type,$ac])
                <div class="field {{ $errors->has($k) ? 'has-err' : '' }}">
                    <label for="{{ $k }}">{{ $label }}</label>
                    <input id="{{ $k }}" name="{{ $k }}" type="{{ $type }}" autocomplete="{{ $ac }}" @if($k==='phone') inputmode="numeric" placeholder="01XXXXXXXXX" @endif
                           value="{{ old($k, $user->{$k}) }}" required>
                    @error($k)<p class="err">{{ $message }}</p>@enderror
                </div>
                @endforeach
                <div class="field {{ $errors->has('address') ? 'has-err' : '' }}">
                    <label for="address">পূর্ণ ঠিকানা</label>
                    <textarea id="address" name="address" autocomplete="street-address" placeholder="বাড়ি/রোড, এলাকা, থানা, জেলা" required>{{ old('address', $user->address) }}</textarea>
                    @error('address')<p class="err">{{ $message }}</p>@enderror
                </div>
                <fieldset class="opts" style="border:0;padding:0;margin:0">
                    <legend class="field"><label>ডেলিভারি এলাকা</label></legend>
                    <label class="opt"><input type="radio" name="zone" value="inside" data-fee="{{ $f['inside'] }}" @checked($zone === 'inside')><span><b>ঢাকার ভিতরে</b><span>ডেলিভারি চার্জ ৳{{ $f['inside'] }} · ২–৩ দিন</span></span></label>
                    <label class="opt"><input type="radio" name="zone" value="outside" data-fee="{{ $f['outside'] }}" @checked($zone === 'outside')><span><b>ঢাকার বাইরে</b><span>ডেলিভারি চার্জ ৳{{ $f['outside'] }} · ৩–৫ দিন</span></span></label>
                    @error('zone')<p class="err">{{ $message }}</p>@enderror
                </fieldset>
                <div class="field">
                    <label for="note">অর্ডার নোট (ঐচ্ছিক)</label>
                    <textarea id="note" name="note" style="min-height:64px" placeholder="ডেলিভারি সংক্রান্ত কোনো নির্দেশনা থাকলে লিখুন">{{ old('note') }}</textarea>
                </div>
            </section>

            <section class="card stack">
                <h2>পেমেন্ট পদ্ধতি</h2>
                <fieldset class="opts" style="border:0;padding:0;margin:0">
                    <legend class="sr">পেমেন্ট পদ্ধতি</legend>
                    <label class="opt"><input type="radio" name="payment_method" value="cod" @checked($pay === 'cod')><span><b>ক্যাশ অন ডেলিভারি</b><span>পণ্য হাতে পেয়ে টাকা পরিশোধ করুন</span></span></label>
                    <label class="opt"><input type="radio" name="payment_method" value="bkash" @checked($pay === 'bkash')><span><b>bKash</b><span>Send Money করে TrxID দিন</span></span></label>
                    <label class="opt"><input type="radio" name="payment_method" value="nagad" @checked($pay === 'nagad')><span><b>Nagad</b><span>Send Money করে TrxID দিন</span></span></label>
                </fieldset>
                <div id="pay-box" class="stack" hidden>
                    <p class="pay-note" id="pay-note"></p>
                    <div class="field {{ $errors->has('payment_txn') ? 'has-err' : '' }}">
                        <label for="payment_txn">ট্রান্সাকশন আইডি (TrxID)</label>
                        <input id="payment_txn" name="payment_txn" type="text" autocomplete="off" placeholder="যেমন: 9H7K2M4P8Q" value="{{ old('payment_txn') }}">
                        @error('payment_txn')<p class="err">{{ $message }}</p>@enderror
                    </div>
                </div>
            </section>
        </div>

        <aside class="card sticky stack">
            <h2>অর্ডারের সারাংশ</h2>
            @foreach($items as $i)
                <div class="line-row" style="margin:0"><span>{{ $i->product->name }} × {{ $i->qty }}</span><span>৳{{ number_format($i->total) }}</span></div>
            @endforeach
            <div class="sum" id="sum" data-subtotal="{{ $subtotal }}" data-free="{{ $freeOver }}">
                <div><span>সাবটোটাল</span><span>৳{{ number_format($subtotal) }}</span></div>
                <div><span>ডেলিভারি চার্জ</span><span id="ship">—</span></div>
                <div class="total"><span>মোট</span><span id="total">—</span></div>
            </div>
            <button class="btn btn-primary btn-block btn-lg" type="submit"><x-icon name="check" :size="19" /> অর্ডার নিশ্চিত করুন</button>
            <p class="muted" style="font-size:.82rem;text-align:center;display:flex;align-items:center;justify-content:center;gap:6px"><x-icon name="shield" :size="15" /> অর্ডার করলে আমাদের শর্তাবলীতে সম্মত হচ্ছেন</p>
        </aside>
    </form>
</div>
@endsection
@push('scripts')
<script>
(function () {
    var sum = document.getElementById('sum');
    var subtotal = +sum.dataset.subtotal, freeOver = +sum.dataset.free;
    var nums = {bkash: @json(config('shop.pay.bkash')), nagad: @json(config('shop.pay.nagad'))};
    var fmt = function (n) { return '৳' + n.toLocaleString('en-US'); };

    function money() {
        var z = document.querySelector('input[name=zone]:checked');
        var fee = subtotal >= freeOver ? 0 : (z ? +z.dataset.fee : 0);
        document.getElementById('ship').textContent = fee ? fmt(fee) : 'ফ্রি';
        document.getElementById('total').textContent = fmt(subtotal + fee);
    }
    function pay() {
        var m = document.querySelector('input[name=payment_method]:checked').value;
        var box = document.getElementById('pay-box');
        box.hidden = m === 'cod';
        if (m !== 'cod') {
            document.getElementById('pay-note').textContent =
                nums[m] + ' নম্বরে Send Money করে নিচে ট্রান্সাকশন আইডি দিন।';
        }
    }
    document.querySelectorAll('input[name=zone]').forEach(function (e) { e.addEventListener('change', money); });
    document.querySelectorAll('input[name=payment_method]').forEach(function (e) { e.addEventListener('change', pay); });

    // সেভ করা ঠিকানা বাছাই করলে ফর্ম পূরণ
    var saved = document.getElementById('saved-address');
    if (saved) {
        saved.addEventListener('change', function () {
            if (!saved.value) return;
            var list = JSON.parse(saved.dataset.addresses);
            var a = list[saved.value];
            if (!a) return;
            document.getElementById('name').value = a.name;
            document.getElementById('phone').value = a.phone;
            document.getElementById('address').value = a.address;
            document.querySelectorAll('input[name=zone]').forEach(function (r) { r.checked = r.value === a.zone; });
            money();
        });
        if (saved.value) saved.dispatchEvent(new Event('change'));
    }
    money(); pay();
})();
</script>
@endpush
