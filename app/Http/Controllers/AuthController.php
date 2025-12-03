<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // Halaman Login
    public function index()
    {
        return view('auth.login');
    }

    // Halaman Register
    public function showRegisterForm()
    {
        return view('auth.register');
    }

    // Proses Registrasi
    public function registerPost(Request $request)
    {
        $request->validate([
            'nama'                   => 'required|string|max:255',
            'username'               => 'required|string|max:255|unique:users,username',
            'password'               => 'required|string|min:6|confirmed',
            'kelamin'                => 'required',
            'alamat'                 => 'required|string',
            'level'                  => 'required'
        ]);

        User::create([
            'nama'      => $request->nama,
            'username'  => $request->username,
            'password'  => Hash::make($request->password),
            'kelamin'   => $request->kelamin,
            'alamat'    => $request->alamat,
            'level'     => $request->level,
        ]);

        return redirect()->route('login')->with('success', 'Akun berhasil dibuat! Silakan login.');
    }

    // Proses Login
    public function authenticate(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required'
        ]);

        $credentials = $request->only('username', 'password');

        if (Auth::attempt($credentials)) {
            return redirect()->route('home');
        }

        return back()->withErrors([
            'username' => 'Username atau password salah.',
        ]);
    }

    // Logout
    public function logout()
    {
        Auth::logout();
        return redirect()->route('login');
    }
}
