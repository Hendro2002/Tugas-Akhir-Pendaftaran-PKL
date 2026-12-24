<?php

namespace App\Http\Controllers;

use App\Models\LogbookHarian;
use App\Models\PesertaPkl;
use App\Models\SertifikatPkl;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PesertaPortalController extends Controller
{
    private function peserta(): PesertaPkl
    {
        return auth('peserta')->user();
    }

    public function dashboard()
    {
        $peserta = $this->peserta();
        return view('peserta.dashboard', compact('peserta'));
    }

    public function edit()
    {
        return view('peserta.edit', ['peserta' => $this->peserta()]);
    }

    public function update(Request $request)
    {
        $peserta = $this->peserta();
        $data = $request->validate([
            'nik' => 'required|digits:16', 'nis' => 'required|string|max:20', 'nama' => 'required|string|max:255',
            'jenis_kelamin' => 'required|in:L,P', 'tempat_lahir' => 'required|string|max:255',
            'tanggal_lahir' => 'required|date|before:today', 'agama' => 'required|string|max:50',
            'alamat' => 'required|string', 'kecamatan' => 'required|string|max:255', 'kabupaten' => 'required|string|max:255',
            'kode_pos' => 'required|digits:5', 'telepon' => 'required|string|max:20',
            'email' => ['required', 'email', 'max:255', Rule::unique('tb_peserta_pkl', 'email')->ignore($peserta->id_peserta_pkl, 'id_peserta_pkl')],
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'nama_ayah' => 'required|string|max:255', 'nama_ibu' => 'required|string|max:255',
            'asal_sekolah' => 'required|string|max:255', 'jurusan' => 'required|string|max:255',
        ]);
        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('foto_peserta', 'local');
        }
        $peserta->update($data);
        return redirect()->route('peserta.profil')->with('success', 'Data peserta berhasil diperbarui.');
    }

    public function logbooks()
    {
        $peserta = $this->peserta();
        abort_unless($peserta->status_pendaftaran === 'diterima', 403);
        $logbooks = LogbookHarian::where('peserta_id', $peserta->id_peserta_pkl)->latest('waktu_kegiatan')->get();
        return view('peserta.logbook', compact('logbooks'));
    }

    public function storeLogbook(Request $request)
    {
        $peserta = $this->peserta();
        abort_unless($peserta->status_pendaftaran === 'diterima', 403);
        $data = $request->validate(['kegiatan' => 'required|string|max:5000']);
        LogbookHarian::create($data + ['peserta_id' => $peserta->id_peserta_pkl, 'waktu_kegiatan' => now()]);
        return back()->with('success', 'Logbook berhasil ditambahkan.');
    }

    public function sertifikat()
    {
        $peserta = $this->peserta();
        $sertifikat = SertifikatPkl::where('nis', $peserta->nis)
            ->where('status_kirim', 'terkirim')
            ->first();
        if ($sertifikat && ! $sertifikat->siap_cetak) {
            $sertifikat = null;
        }

        return view('peserta.sertifikat', compact('sertifikat'));
    }

    public function cetakSertifikat()
    {
        $peserta = $this->peserta();
        $sertifikat = SertifikatPkl::where('nis', $peserta->nis)
            ->where('status_kirim', 'terkirim')
            ->firstOrFail();
        abort_unless($sertifikat->siap_cetak, 403, 'Sertifikat belum siap dicetak.');

        return view('admin.sertifikat.cetak-print', compact('sertifikat'));
    }
}
