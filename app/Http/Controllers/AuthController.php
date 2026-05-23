<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use App\Models\Pegawai;

class AuthController extends Controller
{
    // tampilkan form login pegawai
    public function showLogin()
    {
        return view('auth.login');
    }

    // proses login pegawai
   public function login(Request $request)
{
    $credentials = $request->validate([
        'email'    => 'required|email',
        'password' => 'required'
    ]);

    // 🔵 1️⃣ Coba login sebagai pegawai (users table)
    if (Auth::guard('web')->attempt($credentials)) {

        $request->session()->regenerate();

        $user = Auth::guard('web')->user();

        if (!$user->is_active) {
            Auth::guard('web')->logout();
            return back()->with('error', 'Akun Anda nonaktif');
        }

        return redirect()->route('pegawai.dashboard');
    }

    // 🟢 2️⃣ Coba login sebagai operator (operator table)
    if (Auth::guard('operator')->attempt($credentials)) {

        $request->session()->regenerate();

        $operator = Auth::guard('operator')->user();

        if (!$operator->is_active) {
            Auth::guard('operator')->logout();
            return back()->with('error', 'Akun nonaktif');
        }

        return redirect()->route('admin.dashboard');
    }

    return back()->with('error', 'Email atau password salah');
}

    // tampilkan form register pegawai
    public function showRegister()
    {
        return view('auth.register');
    }

    // proses register pegawai
    public function register(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:100',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|min:6|confirmed'
        ]);

        $user = User::create([
            'name'      => $request->name,
            'email'     => $request->email,
            'password'  => Hash::make($request->password),
            'is_active' => 1
        ]);

        Pegawai::create([
            'user_id' => $user->user_id,
            'nip'     => null,
            'jabatan' => null,
            'unit'    => null,
            'no_hp'   => null,
            'alamat'  => null
        ]);

        return redirect()->route('login')
            ->with('success', 'Registrasi berhasil.');
    }

    // logout pegawai
    public function logout(Request $request)
    {
        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}