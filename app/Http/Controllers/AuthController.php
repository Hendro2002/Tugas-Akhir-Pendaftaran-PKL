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
     * Staff login through the web guard and Spatie roles.
     */
    public function login(LoginRequest $request)
    {
        return $this->authenticate($request, ['admin', 'instruktur']);
    }

    public function showPesertaLogin()
    {
        return view('auth.login-peserta');
    }

    public function loginPeserta(LoginRequest $request)
    {
        if (Auth::guard('peserta')->attempt($request->validated())) {
            $request->session()->regenerate();
            return redirect()->route('peserta.dashboard');
        }

        return back()->withInput($request->only('email'))
            ->withErrors(['email' => 'Email atau password peserta salah.']);
    }

    private function authenticate(LoginRequest $request, array $roles)
    {
        if (Auth::attempt($request->validated())) {
            $user = Auth::user();
            if ($user->hasAnyRole($roles)) {
                $request->session()->regenerate();
                return redirect($user->hasRole('instruktur') ? route('instruktur.dashboard') : route('dashboard'));
            }
            Auth::guard('web')->logout();
        }
        return back()
            ->withInput($request->only('email'))
            ->withErrors(['email' => 'Email/password salah atau akun tidak sesuai dengan halaman login ini.']);
    }

    /**
     * Logout admin & hapus session.
     */
    public function logout(Request $request)
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        sweetalert()->success('Berhasil keluar!', ['title' => 'Sampai jumpa lagi.']);

        return redirect()->route('login');
    }

    public function logoutPeserta(Request $request)
    {
        Auth::guard('peserta')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login.siswa');
    }
}
