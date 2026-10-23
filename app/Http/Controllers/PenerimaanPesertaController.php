<?php

namespace App\Http\Controllers;

use App\Events\StatusPendaftaranBerubah;
use App\Models\PesertaPkl;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PenerimaanPesertaController extends Controller
{
    /**
     * Daftar pendaftar dengan 2 tab: Menunggu (pending) dan Ditolak.
     * 25 data per halaman.
     */
    public function index(Request $request)
    {
        // Tab aktif dari query string, default "menunggu"
        $tab = $request->query('tab', 'menunggu');
        if (! in_array($tab, ['menunggu', 'ditolak'])) {
            $tab = 'menunggu';
        }

        // Angka badge tiap tab
        $countMenunggu = PesertaPkl::where('status_pendaftaran', 'pending')->count();
        $countDitolak = PesertaPkl::where('status_pendaftaran', 'ditolak')->count();

        $status = $tab === 'menunggu' ? 'pending' : 'ditolak';

        $peserta = PesertaPkl::where('status_pendaftaran', $status)
            ->latest()
            ->paginate(25)
            ->withQueryString();

        return view('admin.penerimaan.index', compact(
            'tab',
            'peserta',
            'countMenunggu',
            'countDitolak'
        ));
    }

    /**
     * Detail peserta (hanya untuk yang masih pending atau ditolak).
     */
    public function show($id)
    {
        $peserta = PesertaPkl::findOrFail($id);

        // Peserta yang sudah diterima bukan bagian modul ini
        if (! in_array($peserta->status_pendaftaran, ['pending', 'ditolak'])) {
            sweetalert()->error('Data peserta ini sudah diproses.');

            return redirect()
                ->route('penerimaan.index');
        }

        return view('admin.penerimaan.show', compact('peserta'));
    }

    /**
     * ACC peserta: status_pendaftaran menjadi "diterima".
     */
    public function terima($id)
    {
        $affected = DB::table('tb_peserta_pkl')
            ->where('id_peserta_pkl', $id)
            ->where('status_pendaftaran', 'pending')
            ->update(['status_pendaftaran' => 'diterima']);

        if ($affected === 0) {
            sweetalert()->error('Status peserta sudah diproses sebelumnya.');

            return redirect()
                ->route('penerimaan.index');
        }

        $peserta = PesertaPkl::findOrFail($id);

        // Picu notifikasi otomatis (email + WhatsApp) lewat queue
        StatusPendaftaranBerubah::dispatch($peserta, 'diterima');

        sweetalert()->success('Peserta "'.$peserta->nama.'" berhasil diterima.');

        return redirect()
            ->route('penerimaan.index');
    }

    /**
     * Tolak peserta: status_pendaftaran menjadi "ditolak".
     */
    public function tolak($id)
    {
        $affected = DB::table('tb_peserta_pkl')
            ->where('id_peserta_pkl', $id)
            ->where('status_pendaftaran', 'pending')
            ->update(['status_pendaftaran' => 'ditolak']);

        if ($affected === 0) {
            sweetalert()->error('Status peserta sudah diproses sebelumnya.');

            return redirect()
                ->route('penerimaan.index');
        }

        $peserta = PesertaPkl::findOrFail($id);

        // Picu notifikasi otomatis (email + WhatsApp) lewat queue
        StatusPendaftaranBerubah::dispatch($peserta, 'ditolak');

        sweetalert()->success('Peserta "'.$peserta->nama.'" ditolak.');

        return redirect()
            ->route('penerimaan.index');
    }
}
