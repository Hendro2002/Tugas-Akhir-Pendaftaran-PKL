<?php

namespace App\Http\Controllers;

use App\Http\Requests\UbahPasswordRequest;
use App\Http\Requests\UbahUsernameRequest;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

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
        /** @var User $user */
        $user = Auth::user();

        $user->update([
            'name' => $request->name,
        ]);

        sweetalert()->success('Username berhasil diubah menjadi "'.$request->name.'".');

        return redirect()
            ->route('pengaturan.index');
    }

    /**
     * Perbarui password admin.
     */
    public function updatePassword(UbahPasswordRequest $request)
    {
        /** @var User $user */
        $user = Auth::user();

        $user->update([
            'password' => Hash::make($request->password_baru),
        ]);

        sweetalert()->success('Password berhasil diubah.');

        return redirect()
            ->route('pengaturan.index');
    }
}
