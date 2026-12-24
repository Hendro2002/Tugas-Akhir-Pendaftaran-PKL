<?php

namespace App\Http\Controllers;

use App\Http\Requests\PendaftaranRequest;
use App\Models\PesertaPkl;
use Illuminate\Support\Facades\Auth;

class PendaftaranController extends Controller
{
    /**
     * Tampilkan form pendaftaran peserta PKL.
     */
    public function create()
    {
        return view('pendaftaran.create');
    }

    /**
     * Simpan data pendaftaran.
     * Status pendaftaran default "pending" (diatur di migration).
     */
    public function store(PendaftaranRequest $request)
    {
        $data = $request->validated();

        // Simpan foto ke storage/app/private/foto_peserta (tidak bisa diakses publik)
        $data['foto'] = $request->file('foto')->store('foto_peserta', 'local');

        $peserta = PesertaPkl::create($data);
        Auth::guard('peserta')->login($peserta);
        $request->session()->regenerate();
        sweetalert()->success('Akun berhasil dibuat. Logbook tersedia setelah pendaftaran diterima.');

        return redirect()->route('peserta.dashboard');
    }
}
