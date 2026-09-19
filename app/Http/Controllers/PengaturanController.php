<?php

namespace App\Http\Controllers;

use App\Http\Requests\UbahPasswordRequest;
use App\Http\Requests\UbahUsernameRequest;
use Illuminate\Support\Facades\Auth;

class PengaturanController extends Controller
{
    /**
     * Tampilkan halaman Pengaturan Aplikasi.
     */
    public function index()
    {
        return view('admin.pengaturan.index');
    }

    /**
     * Perbarui username admin.
     */
    public function updateUsername(UbahUsernameRequest $request)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        $user->update([
            'name' => $request->username,
        ]);

        return redirect()
            ->route('pengaturan.index')
            ->with('suksesUsername', 'Username berhasil diubah menjadi "' . $request->username . '".');
    }

    /**
     * Perbarui password admin.
     */
    public function updatePassword(UbahPasswordRequest $request)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        $user->update([
            'password' => $request->password_baru,
        ]);

        return redirect()
            ->route('pengaturan.index')
            ->with('suksesPassword', 'Password berhasil diubah.');
    }
}
