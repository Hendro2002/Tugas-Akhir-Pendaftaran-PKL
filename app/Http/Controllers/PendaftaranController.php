<?php

namespace App\Http\Controllers;

use App\Http\Requests\PendaftaranRequest;
use App\Models\PesertaPkl;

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

        PesertaPkl::create($data);

        sweetalert()->success('Pendaftaran berhasil dikirim. Silakan menunggu validasi dari admin.');

        return redirect()
            ->route('landing');
    }
}
