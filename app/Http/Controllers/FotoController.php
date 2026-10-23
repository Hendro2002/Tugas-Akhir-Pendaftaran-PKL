<?php

namespace App\Http\Controllers;

use App\Models\PesertaPkl;
use Illuminate\Support\Facades\Storage;

class FotoController extends Controller
{
    /**
     * Kirim file foto peserta ke browser.
     * Foto tersimpan di storage/app/private, jadi harus lewat controller ini.
     * Route-nya dipasang di dalam group admin (wajib login).
     */
    public function show($id)
    {
        $peserta = PesertaPkl::findOrFail($id);

        // Cegah path traversal: pastikan path selalu di bawah direktori foto_peserta
        if (! str_starts_with($peserta->foto, 'foto_peserta/')) {
            abort(404, 'File foto tidak ditemukan.');
        }

        if (! Storage::disk('local')->exists($peserta->foto)) {
            abort(404, 'File foto tidak ditemukan.');
        }

        $isi = Storage::disk('local')->get($peserta->foto);
        $mime = Storage::disk('local')->mimeType($peserta->foto);

        return response($isi)
            ->header('Content-Type', $mime)
            ->header('Content-Disposition', 'inline');
    }
}
