<?php

namespace App\Http\Controllers;

use App\Http\Requests\SertifikatRequest;
use App\Mail\SertifikatTerkirim;
use App\Models\PesertaPkl;
use App\Models\SertifikatPkl;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class SertifikatPklController extends Controller
{
    /**
     * Daftar sertifikat + pencarian + filter tanggal + pagination 25.
     */
    public function index(Request $request)
    {
        $sertifikat = $this->querySertifikat($request)->paginate(25)->withQueryString();

        if (auth()->user()->hasRole('instruktur')) {
            $tersedia = PesertaPkl::where('status_pendaftaran', 'diterima')
                ->whereNotIn('nis', SertifikatPkl::select('nis'))
                ->orderBy('nama')->get();
            return view('instruktur.sertifikat', compact('sertifikat', 'tersedia'));
        }

        return view('admin.sertifikat.index', compact('sertifikat'));
    }

    /**
     * Form buat sertifikat — data peserta di-auto-fill.
     *
     * Sertifikat baru hanya bisa dibuat dari Data Peserta PKL,
     * tidak ada tombol "Tambah" mandiri.
     */
    public function create($id_peserta)
    {
        $peserta = PesertaPkl::where('status_pendaftaran', 'diterima')->findOrFail($id_peserta);

        // Tanggal PKL opsional saat edit peserta, tapi sertifikat tetap
        // membutuhkan keduanya. Dicek di sini (bukan di form) supaya pesan
        // muncul sebagai flash di halaman Data Peserta, bukan error per field.
        if (! $peserta->tanggal_mulai_pkl || ! $peserta->tanggal_selesai_pkl) {
            sweetalert()->warning('Mohon isi tanggal mulai dan selesai PKL peserta "'.$peserta->nama.'" terlebih dahulu.');

            return redirect()
                ->route('data-peserta.index');
        }

        return view('admin.sertifikat.create', compact('peserta'));
    }

    /**
     * Simpan sertifikat baru.
     */
    public function store(SertifikatRequest $request, $id_peserta)
    {
        $peserta = PesertaPkl::where('status_pendaftaran', 'diterima')->findOrFail($id_peserta);

        $data = $request->validated();
        $data['token'] = Str::uuid()->toString();
        $data['status_kirim'] = 'belum_terkirim';

        SertifikatPkl::create($data);

        sweetalert()->success('Sertifikat untuk "'.$data['nama'].'" berhasil dibuat.');

        return redirect()->route(auth()->user()->hasRole('instruktur') ? 'instruktur.sertifikat.index' : 'sertifikat.index');
    }

    /**
     * Detail sertifikat.
     */
    public function show($id)
    {
        $sertifikat = SertifikatPkl::findOrFail($id);

        return view('admin.sertifikat.show', compact('sertifikat'));
    }

    /**
     * Form edit sertifikat.
     */
    public function edit($id)
    {
        $sertifikat = SertifikatPkl::findOrFail($id);

        if (auth()->user()->hasRole('instruktur')) {
            return view('instruktur.sertifikat-edit', compact('sertifikat'));
        }

        return view('admin.sertifikat.edit', compact('sertifikat'));
    }

    /**
     * Simpan perubahan sertifikat.
     */
    public function update(Request $request, $id)
    {
        $sertifikat = SertifikatPkl::findOrFail($id);

        if (auth()->user()->hasRole('instruktur')) {
            $rules = [];
            for ($index = 1; $index <= 5; $index++) {
                $rules['mata_pelajaran'.$index] = $index === 1 ? 'required|string|max:100' : 'nullable|required_with:hasil'.$index.'|string|max:100';
                $rules['hasil'.$index] = $index === 1 ? 'required|numeric' : 'nullable|required_with:mata_pelajaran'.$index.'|numeric';
            }
            $sertifikat->update($request->validate($rules));
            return redirect()->route('instruktur.sertifikat.index')->with('success', 'Nilai dan mata pelajaran berhasil diperbarui.');
        }

        $sertifikat->update($request->validate((new SertifikatRequest)->rules()));

        sweetalert()->success('Sertifikat "'.$sertifikat->nama.'" berhasil diperbarui.');

        return redirect()->route('sertifikat.index');
    }

    /**
     * Hapus sertifikat permanen (HARD DELETE — tidak ada soft delete
     * untuk tabel tb_sertifikat_pkl).
     */
    public function destroy($id)
    {
        $sertifikat = SertifikatPkl::findOrFail($id);
        $nama = $sertifikat->nama;

        $sertifikat->delete();

        sweetalert()->success('Sertifikat "'.$nama.'" berhasil dihapus permanen.');

        return redirect()
            ->route('sertifikat.index');
    }

    /**
     * CETAK SERTIFIKAT — halaman web 2 halaman (depan + daftar nilai)
     * untuk dicetak langsung lewat window.print() di browser admin.
     * Halaman depan memakai background img/sertifikat.webp.
     */
    public function cetak($id)
    {
        $sertifikat = SertifikatPkl::findOrFail($id);
        abort_unless($sertifikat->siap_cetak, 403, 'Sertifikat belum memiliki pasangan mata pelajaran dan nilai yang lengkap.');

        return view('admin.sertifikat.cetak-print', compact('sertifikat'));
    }

    /**
     * CETAK PRINT DEPAN — halaman depan saja, TANPA background,
     * untuk dicetak di atas kertas sertifikat yang sudah didesain.
     */
    public function cetakPrintDepan($id)
    {
        $sertifikat = SertifikatPkl::findOrFail($id);
        abort_unless($sertifikat->siap_cetak, 403, 'Sertifikat belum siap cetak.');

        return view('admin.sertifikat.print-depan', compact('sertifikat'));
    }

    /**
     * CETAK NILAI — halaman daftar nilai saja.
     */
    public function cetakNilai($id)
    {
        $sertifikat = SertifikatPkl::findOrFail($id);
        abort_unless($sertifikat->siap_cetak, 403, 'Sertifikat belum siap cetak.');

        return view('admin.sertifikat.print-nilai', compact('sertifikat'));
    }

    /**
     * KIRIM SERTIFIKAT — kirim link download bertoken via Email + WhatsApp,
     * lalu update tanggal_kirim & status_kirim. Bisa dikirim ulang (resend).
     */
    public function kirim($id)
    {
        $sertifikat = SertifikatPkl::findOrFail($id);
        abort_unless($sertifikat->siap_cetak, 403, 'Sertifikat belum siap dikirim.');

        // Link langsung ke halaman cetak (A4 landscape, auto-print) agar siswa bisa cetak mandiri.
        $linkDownload = url('/sertifikat/'.$sertifikat->token.'/cetak');

        $emailOk = $this->kirimEmail($sertifikat, $linkDownload);
        $waOk = $this->kirimWhatsapp($sertifikat, $linkDownload);

        if (! $emailOk && ! $waOk) {
            $sertifikat->update([
                'tanggal_kirim' => now(),
                'status_kirim' => 'gagal',
            ]);

            sweetalert()->error('Gagal mengirim sertifikat "'.$sertifikat->nama.'". Periksa koneksi email/WhatsApp.');

            return redirect()
                ->route('sertifikat.index');
        }

        $sertifikat->update([
            'tanggal_kirim' => now(),
            'status_kirim' => 'terkirim',
        ]);

        sweetalert()->success('Sertifikat "'.$sertifikat->nama.'" berhasil dikirim via Email & WhatsApp.');

        return redirect()
            ->route('sertifikat.index');
    }

    /**
     * Halaman publik sertifikat — diakses lewat link bertoken tanpa login.
     */
    public function publik($token)
    {
        $sertifikat = SertifikatPkl::where('token', $token)->firstOrFail();
        abort_unless($sertifikat->siap_cetak, 403, 'Sertifikat belum siap dicetak.');

        return view('sertifikat.publik', compact('sertifikat'));
    }

    /**
     * Halaman cetak publik — render 2 halaman (depan + nilai) untuk window.print().
     */
    public function publikCetak($token)
    {
        $sertifikat = SertifikatPkl::where('token', $token)->firstOrFail();
        abort_unless($sertifikat->siap_cetak, 403, 'Sertifikat belum siap dicetak.');

        return view('admin.sertifikat.cetak-print', compact('sertifikat'));
    }

    /**
     * Kirim email berisi link download sertifikat.
     */
    private function kirimEmail(SertifikatPkl $sertifikat, string $linkDownload): bool
    {
        try {
            Mail::to($sertifikat->email)->send(new SertifikatTerkirim($sertifikat, $linkDownload));

            Log::info('Email sertifikat terkirim', [
                'sertifikat' => $sertifikat->nomor_sertifikat,
                'email' => $sertifikat->email,
            ]);

            return true;
        } catch (\Throwable $e) {
            Log::error('Gagal kirim email sertifikat', [
                'sertifikat' => $sertifikat->nomor_sertifikat,
                'email' => $sertifikat->email,
                'error' => $e->getMessage(),
            ]);

            return false;
        }
    }

    /**
     * Kirim WhatsApp berisi link download sertifikat via API Fonnte.
     */
    private function kirimWhatsapp(SertifikatPkl $sertifikat, string $linkDownload): bool
    {
        $nomor = $this->normalisasiNomorWa($sertifikat->telepon);

        if ($nomor === null) {
            Log::warning('Nomor WhatsApp tidak valid', [
                'sertifikat' => $sertifikat->nomor_sertifikat,
                'telepon' => $sertifikat->telepon,
            ]);

            return false;
        }

        $pesan = "Assalamu'alaikum, *{$sertifikat->nama}* 🎉\n\n"
            ."Selamat, Anda telah menyelesaikan Praktik Kerja Lapangan (PKL) di *LKP ELMUNA*.\n"
            ."Sertifikat Anda sudah diterbitkan.\n\n"
            ."Silakan unduh/lihat sertifikat Anda melalui link berikut:\n"
            ."{$linkDownload}\n\n"
            .'Terima kasih. Sukses selalu! 🙏';

        try {
            Http::withHeaders(['Authorization' => config('services.fonnte.token')])
                ->post(config('services.fonnte.url'), [
                    'target' => $nomor,
                    'message' => $pesan,
                ]);

            Log::info('WhatsApp sertifikat terkirim', [
                'sertifikat' => $sertifikat->nomor_sertifikat,
                'nomor' => $nomor,
            ]);

            return true;
        } catch (\Throwable $e) {
            Log::error('Gagal kirim WhatsApp sertifikat', [
                'sertifikat' => $sertifikat->nomor_sertifikat,
                'nomor' => $nomor,
                'error' => $e->getMessage(),
            ]);

            return false;
        }
    }

    /**
     * Normalisasi nomor WA: 08xx / 8xx / +628xx → 628xx.
     */
    private function normalisasiNomorWa(?string $telepon): ?string
    {
        if (! $telepon) {
            return null;
        }

        $nomor = preg_replace('/\D/', '', $telepon);

        if (strlen($nomor) < 9) {
            return null;
        }

        if (str_starts_with($nomor, '0')) {
            $nomor = substr($nomor, 1);
        }

        if (! str_starts_with($nomor, '62')) {
            $nomor = '62'.$nomor;
        }

        return $nomor;
    }

    /**
     * Export data sertifikat ke Excel sesuai filter aktif.
     */
    public function export(Request $request)
    {
        $data = $this->querySertifikat($request)->get();

        $spreadsheet = new Spreadsheet;
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Data Sertifikat PKL');

        $header = [
            'No', 'Nomor Sertifikat', 'Nama', 'NIS', 'Asal Sekolah',
            'Tanggal Lahir', 'Tanggal Mulai PKL', 'Tanggal Selesai PKL',
            'Tanggal Terbit', 'Tanggal Kirim', 'Status Kirim',
        ];

        $kolom = 'A';
        foreach ($header as $judul) {
            $sheet->setCellValue($kolom.'1', $judul);
            $kolom++;
        }

        $sheet->getStyle('A1:K1')->getFont()->setBold(true);
        $sheet->getStyle('A1:K1')->getFont()->getColor()->setRGB('FFFFFF');
        $sheet->getStyle('A1:K1')->getFill()
            ->setFillType(Fill::FILL_SOLID)
            ->getStartColor()->setRGB('123B63');

        $baris = 2;
        foreach ($data as $i => $s) {
            $sheet->setCellValue('A'.$baris, $i + 1);
            $sheet->setCellValue('B'.$baris, $s->nomor_sertifikat);
            $sheet->setCellValue('C'.$baris, $s->nama);
            $sheet->setCellValue('D'.$baris, $s->nis);
            $sheet->setCellValue('E'.$baris, $s->asal_sekolah);
            $sheet->setCellValue('F'.$baris, $s->tanggal_lahir?->format('d-m-Y'));
            $sheet->setCellValue('G'.$baris, $s->tanggal_mulai_pkl?->format('d-m-Y'));
            $sheet->setCellValue('H'.$baris, $s->tanggal_selesai_pkl?->format('d-m-Y'));
            $sheet->setCellValue('I'.$baris, $s->tanggal_terbit?->format('d-m-Y'));
            $sheet->setCellValue('J'.$baris, $s->tanggal_kirim?->format('d-m-Y') ?? '—');
            $sheet->setCellValue('K'.$baris, str_replace('_', ' ', $s->status_kirim));
            $baris++;
        }

        foreach (range('A', 'K') as $k) {
            $sheet->getColumnDimension($k)->setAutoSize(true);
        }

        $namaFile = 'data-sertifikat-pkl-'.date('Ymd-His').'.xlsx';

        $writer = new Xlsx($spreadsheet);

        return response()->streamDownload(function () use ($writer) {
            $writer->save('php://output');
        }, $namaFile, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }

    /**
     * Query dasar modul Sertifikat: pencarian + filter tanggal.
     * Dipakai bersama oleh index() dan export() supaya filternya konsisten.
     */
    private function querySertifikat(Request $request)
    {
        $query = SertifikatPkl::query();

        // Pencarian: nomor / nama / nis / asal sekolah
        if ($request->filled('q')) {
            $cari = $request->query('q');
            $query->where(function ($sub) use ($cari) {
                $sub->where('nomor_sertifikat', 'like', '%'.$cari.'%')
                    ->orWhere('nama', 'like', '%'.$cari.'%')
                    ->orWhere('nis', 'like', '%'.$cari.'%')
                    ->orWhere('asal_sekolah', 'like', '%'.$cari.'%');
            });
        }

        // Filter tanggal: admin pilih kolom, lalu isi dari-sampai
        $kolomDiizinkan = ['tanggal_terbit', 'tanggal_kirim', 'created_at'];
        $kolom = $request->query('kolom_tanggal');

        if ($kolom && in_array($kolom, $kolomDiizinkan)) {
            if ($request->filled('dari')) {
                $query->whereDate($kolom, '>=', $request->query('dari'));
            }
            if ($request->filled('sampai')) {
                $query->whereDate($kolom, '<=', $request->query('sampai'));
            }
        }

        return $query->latest();
    }
}
