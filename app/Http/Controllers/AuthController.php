<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Siswa;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'nis' => 'required|unique:users,nis',
            'kelas' => 'required',
            'password' => 'required'
        ]);

        Siswa::firstOrCreate([
            'nis' => $request->nis,
            'kelas' => $request->kelas
        ]);

        User::create([
            'nis' => $request->nis,
            'role' => 'siswa',
            'password' => bcrypt($request->password)
        ]);

        return redirect('/login')->with('success', 'Register berhasil');
    }

    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
{
    $request->validate([
        'nis' => 'required',
        'password' => 'required'
    ]);

    $user = User::where('nis', $request->nis)->first();

    if (!$user) {
        return back()->with('error', 'NIS tidak ditemukan, silakan register terlebih dahulu');
    }

    if (!Auth::attempt(['nis' => $request->nis, 'password' => $request->password])) {
        return back()->with('error', 'Password salah');
    }

    return redirect('/form')->with('success', 'Login berhasil');
}

    public function showAdminLogin()
    {
        return view('auth.admin_login');
    }

    public function adminLogin(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required'
        ]);

        if (Auth::attempt([
            'username' => $request->username,
            'password' => $request->password,
            'role' => 'admin'
        ])) {
            return redirect('/admin/dashboard');
        }

        return back()->with('error', 'Login admin gagal');
    }

    public function logout()
    {
        $role = Auth::user()->role;

        Auth::logout();

        if ($role === 'admin') {
            return redirect('/admin/login');
        }
        return redirect('/login');
    }

    public function showForgot()
{
    return view('auth.forgot');
}

public function forgot(Request $request)
{
    $request->validate([
        'nis' => 'required',
        'password' => 'required|min:4'
    ]);

    $user = User::where('nis', $request->nis)->first();

    if (!$user) {
        return back()->with('error', 'NIS tidak ditemukan');
    }

    $user->password = bcrypt($request->password);
    $user->save();

    return redirect('/login')->with('success', 'Password berhasil diubah, silakan login');
}
}
