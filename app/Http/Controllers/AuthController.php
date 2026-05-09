<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|min:6'
        ]);
        // dd($credentials);
        // $email = $request->input('email');
        // dd($email);

        if (Auth::attempt($credentials)) {
            // dd(auth()->check());
            $request->session()->regenerate();
            return redirect('/users');
        }

        // return back()->withErrors([
        //     'email' => 'Invalid credentials'
        // ]);

        return back()->with('error', 'Invalid credentials');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}
