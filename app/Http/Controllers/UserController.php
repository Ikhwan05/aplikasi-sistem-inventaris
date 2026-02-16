<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function loginIndex() {
        return view('login');
    }

    public function authenticate (Request $request) {
        $credentials = $request->validate([
            'username' => 'required',
            'password' => 'required'
        ]);

        if( Auth::attempt($credentials) ) {
            $request->session()->regenerate();

            return redirect()->intended('/inventaris');
        }

        return back()->with('loginError', 'Username atau password salah!');
    }

    public function logout(Request $request) {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')->with('logoutBerhasil', 'Berhasil logout!');
    }

    public function registerIndex() {
        return view('register');
    }

    public function store(Request $request) {
        $validatedData = $request->validate([
            'username' => 'required|min:5|max:255|unique:users,username',
            'password' => 'required|min:5|max:255|confirmed'
        ]);

        $validatedData['password'] = Hash::make($validatedData['password']);

        User::create($validatedData);

        return redirect('/')->with('registerBerhasil', 'Registrasi berhasil, silahkan login!');
    }
}
