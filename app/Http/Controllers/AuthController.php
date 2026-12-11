<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (session()->has('id_user')) {
            if (session('role') == 'admin') {
                return redirect('/admin/dashboard');
            }

            return redirect()->route('user.dashboard');
        }

        return view('auth.login');
    }

    public function register(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'email' => 'required|email|unique:users,email',
            'kontak' => 'required',
            'password' => 'required|min:6'
        ]);

        User::create([
            'nama' => $request->nama,
            'email' => $request->email,
            'kontak' => $request->kontak,
            'password' => Hash::make($request->password),
            'role' => 'user'
        ]);

        return back()->with('success', 'Registrasi berhasil! Silakan login.');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return back()->with('error', 'Email atau password salah');
        }

        try {
            $passwordBenar = Hash::check($request->password, $user->password);
        } catch (\RuntimeException $e) {
            $passwordBenar = false;
        }

        if (!$passwordBenar && $user->password === $request->password) {
            $passwordBenar = true;

            $user->password = Hash::make($request->password);
            $user->save();
        }

        if (!$passwordBenar) {
            return back()->with('error', 'Email atau password salah');
        }

        session([
            'id_user' => $user->id_user,
            'nama' => $user->nama,
            'email' => $user->email,
            'kontak' => $user->kontak,
            'role' => $user->role
        ]);

        if ($user->role == 'admin') {
            return redirect('/admin/dashboard');
        }

        return redirect('/user/dashboard');
    }

    public function logout()
    {
        session()->flush();

        return redirect('/login');
    }
}
