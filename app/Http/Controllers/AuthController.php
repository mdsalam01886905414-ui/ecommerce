<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $cred = $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ], [
            'email.required'    => 'ইমেইল লিখুন।',
            'email.email'       => 'সঠিক ইমেইল দিন।',
            'password.required' => 'পাসওয়ার্ড লিখুন।',
        ]);

        if (Auth::attempt($cred, $request->boolean('remember'))) {
            $request->session()->regenerate();
            return redirect()->intended(route('home'));
        }

        return back()->withErrors(['email' => 'ইমেইল বা পাসওয়ার্ড সঠিক নয়।'])->onlyInput('email');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name'     => 'required|string|max:100',
            'email'    => 'required|email|max:150|unique:users,email',
            'phone'    => ['nullable', 'regex:/^01[3-9]\d{8}$/'],
            'password' => 'required|string|min:8|confirmed',
        ], [
            'name.required'      => 'নাম লিখুন।',
            'email.required'     => 'ইমেইল লিখুন।',
            'email.email'        => 'সঠিক ইমেইল দিন।',
            'email.unique'       => 'এই ইমেইল দিয়ে আগেই অ্যাকাউন্ট খোলা হয়েছে।',
            'phone.regex'        => 'সঠিক মোবাইল নম্বর দিন (যেমন 01712345678)।',
            'password.required'  => 'পাসওয়ার্ড দিন।',
            'password.min'       => 'পাসওয়ার্ড কমপক্ষে ৮ অক্ষরের হতে হবে।',
            'password.confirmed' => 'দুটি পাসওয়ার্ড মিলছে না।',
        ]);

        $user = User::create($data);
        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->intended(route('home'))->with('status', 'স্বাগতম! অ্যাকাউন্ট তৈরি হয়েছে।');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}
