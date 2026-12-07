<?php

namespace App\Http\Controllers;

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
        $data = $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ], [
            'username.required' => 'Username wajib diisi.',
            'password.required' => 'Password wajib diisi.',
        ]);

        // Hanya akun berstatus aktif yang boleh masuk
        $berhasil = Auth::attempt([
            'username' => $data['username'],
            'password' => $data['password'],
            'status'   => 'aktif',
        ], $request->boolean('remember'));

        if (! $berhasil) {
            return back()
                ->withErrors(['username' => 'Username atau password salah, atau akun nonaktif.'])
                ->onlyInput('username');
        }

        $request->session()->regenerate(); // cegah session fixation

        return redirect()->intended(route('beranda'));
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Anda telah keluar dari SIKOMA.');
    }
}