<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use Laravel\Socialite\Socialite;

class AuthController extends Controller
{
    public function login()
    {
        return Inertia::render('Auth/Login');
    }

    public function authcheck(Request $request)
    {
        $valiUser = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required']
        ]);

        if (Auth::attempt($valiUser)) {
            $request->session()->regenerate();
            return redirect()->intended('/posts');
        }
        return back()->withErrors('Email or Password not match');
    }

    public function register(Request $request) {}

    public function redirect()
    {
        return Socialite::driver('google')->redirect();
    }

    public function callback()
    {
        $googleUser = Socialite::driver('google')->user();
        $user = User::updateOrCreate([
            'google_id' => $googleUser->getId(),
        ], [
            'name' => $googleUser->getName(),
            'email' => $googleUser->getEmail(),
        ]);
        $user->profile()->updateOrCreate([
           
        ],[
            'name'=>$user->name,
            'pic'=>$googleUser->getAvatar()
        ]);
        Auth::login($user);
        request()->session()->regenerate();
        return redirect('/posts');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }
}
