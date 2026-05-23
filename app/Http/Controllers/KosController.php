<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class KosController extends Controller
{
    // Halaman Landing
    public function landing()
    {
        if (Auth::check()) {
            return redirect()->route('home');
        }

        return view('landing');
    }
    // Tampilan Halaman Login
    public function showLogin()
    {
        if (Auth::check())
            return redirect()->route('home');
        return view('login');
    }

    // Proses Autentikasi Login
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->route('home');
        }

        return back()->withErrors(['email' => 'Email atau password salah.']);
    }

    // Tampilan Halaman Register
    public function showRegister()
    {
        if (Auth::check())
            return redirect()->route('home');
        return view('register');
    }

    // Proses Registrasi User Baru
    public function register(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('login')->with('success', 'Registrasi berhasil! Silakan login.');
    }

    // Proses Logout
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }

    // Tampilan Halaman Utama / Pencarian Kos
    public function home()
    {
        return view('home');
    }

    // Tampilan Halaman Detail Kos
    public function detail()
    {
        return view('detail');
    }

    // Tampilan Halaman My Bookings
    public function bookings()
    {
        return view('bookings');
    }

    // Tampilan Halaman Dashboard Admin
    public function admin()
    {
        return view('admin');
    }
}