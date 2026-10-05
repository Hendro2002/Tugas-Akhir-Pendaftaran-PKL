<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    /**
     * Tampilkan halaman login admin.
     */
    public function showLogin()
    {
        return view('auth.login');
    }

    /**
     * Proses login admin.
     * Pakai Auth::attempt() bawaan Laravel (tanpa package auth tambahan).
     */
    public function login(LoginRequest $request)
    {
        $credentials = $request->validated();

        if (Auth::attempt($credentials)) {
            // Regenerate session untuk cegah session fixation
            $request->session()->regenerate();

            sweetalert()->success('Berhasil masuk!', ['title' => 'Selamat datang kembali, Admin.']);

            return redirect()->intended('/admin/dashboard');
        }

        // Kredensial salah
        return back()
            ->withInput($request->only('email'))
            ->withErrors(['email' => 'Email atau password salah.']);
    }

    /**
     * Logout admin & hapus session.
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        sweetalert()->success('Berhasil keluar!', ['title' => 'Sampai jumpa lagi.']);

        return redirect('/login');
    }
}
