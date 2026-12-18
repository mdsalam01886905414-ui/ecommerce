<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function edit()
    {
        return view('profile.edit', ['user' => auth()->user()]);
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'name'    => 'required|string|max:100',
            'email'   => 'required|email|max:150|unique:users,email,'.auth()->id(),
            'phone'   => ['nullable', 'regex:/^01[3-9]\d{8}$/'],
            'address' => 'nullable|string|max:300',
        ], [
            'phone.regex'  => 'সঠিক মোবাইল নম্বর দিন (যেমন 01712345678)।',
            'email.unique' => 'এই ইমেইল অন্য অ্যাকাউন্টে ব্যবহৃত হচ্ছে।',
        ]);

        auth()->user()->update($data);

        return back()->with('status', 'প্রোফাইল আপডেট হয়েছে।');
    }

    public function password(Request $request)
    {
        $data = $request->validate([
            'current_password' => 'required|current_password',
            'password'         => 'required|string|min:8|confirmed',
        ], [
            'current_password.current_password' => 'বর্তমান পাসওয়ার্ড সঠিক নয়।',
            'password.min'       => 'নতুন পাসওয়ার্ড কমপক্ষে ৮ অক্ষরের হতে হবে।',
            'password.confirmed' => 'দুটি পাসওয়ার্ড মিলছে না।',
        ]);

        auth()->user()->update(['password' => $data['password']]);

        return back()->with('status', 'পাসওয়ার্ড বদলানো হয়েছে।');
    }
}
