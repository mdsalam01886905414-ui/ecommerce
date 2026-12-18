<?php

namespace App\Http\Controllers;

use App\Models\Address;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AddressController extends Controller
{
    public function index()
    {
        return view('addresses.index', [
            'addresses' => auth()->user()->addresses,
        ]);
    }

    public function create()
    {
        return view('addresses.form', ['address' => new Address()]);
    }

    public function store(Request $request)
    {
        $data = $this->validatePayload($request);
        $isDefault = $request->boolean('is_default');

        DB::transaction(function () use ($data, $isDefault) {
            if ($isDefault) {
                auth()->user()->addresses()->update(['is_default' => false]);
            }

            auth()->user()->addresses()->create($data + ['is_default' => $isDefault]);
        });

        return redirect()->route('addresses.index')->with('status', 'ঠিকানা যোগ হয়েছে।');
    }

    public function edit(Address $address)
    {
        $this->authorizeAddress($address);

        return view('addresses.form', ['address' => $address]);
    }

    public function update(Request $request, Address $address)
    {
        $this->authorizeAddress($address);

        $data = $this->validatePayload($request);
        $isDefault = $request->boolean('is_default');

        DB::transaction(function () use ($address, $data, $isDefault) {
            if ($isDefault) {
                auth()->user()->addresses()->whereKeyNot($address->id)->update(['is_default' => false]);
            }

            $address->update($data + ['is_default' => $isDefault]);
        });

        return redirect()->route('addresses.index')->with('status', 'ঠিকানা আপডেট হয়েছে।');
    }

    public function destroy(Address $address)
    {
        $this->authorizeAddress($address);

        $address->delete();

        return back()->with('status', 'ঠিকানা মুছে ফেলা হয়েছে।');
    }

    public function default(Address $address)
    {
        $this->authorizeAddress($address);

        DB::transaction(function () use ($address) {
            auth()->user()->addresses()->whereKeyNot($address->id)->update(['is_default' => false]);
            $address->update(['is_default' => true]);
        });

        return back()->with('status', 'ডিফল্ট ঠিকানা বদলে হয়েছে।');
    }

    /** শুধু নিজের ঠিকানা নিয়ে কাজ করা যাবে */
    private function authorizeAddress(Address $address): void
    {
        abort_unless($address->user_id === auth()->id(), 403);
    }

    /** @return array<string, mixed> */
    private function validatePayload(Request $request): array
    {
        return $request->validate([
            'label'   => 'required|string|max:40',
            'name'    => 'required|string|max:100',
            'phone'   => ['required', 'regex:/^01[3-9]\d{8}$/'],
            'zone'    => 'required|in:inside,outside',
            'address' => 'required|string|max:300',
        ], [
            'label.required'   => 'ঠিকানার নাম দিন (যেমন: বাসা, অফিস)।',
            'name.required'    => 'নাম লিখুন।',
            'phone.required'   => 'মোবাইল নম্বর লিখুন।',
            'phone.regex'      => 'সঠিক মোবাইল নম্বর দিন (যেমন 01712345678)।',
            'address.required' => 'পূর্ণ ঠিকানা লিখুন।',
        ]);
    }
}
