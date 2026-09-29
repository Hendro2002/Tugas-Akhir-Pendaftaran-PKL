<?php

namespace App\Http\Controllers;

use App\Http\Requests\PesertaPklUpdateRequest;
use App\Mail\JadwalPklDitentukanMail;
use App\Models\PesertaPkl;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Font;

class DataPesertaController extends Controller
{
    /**
     * Daftar peserta PKL yang sudah diterima.
     * Dilengkapi pencarian, filter tanggal, dan pagination 25 per halaman.
     */
    public function index(Request $request)
    {
        $peserta = $this->queryPeserta($request)->paginate(25)->withQueryString();

        return view('admin.data-peserta.index', compact('peserta'));
    }

    /**
     * Halaman arsip peserta yang sudah dihapus (soft delete).
     */
    public function terhapus()
    {
        $peserta = PesertaPkl::onlyTrashed()
            ->where('status_pendaftaran', 'diterima')
            ->latest('deleted_at')
            ->paginate(25);

        return view('admin.data-peserta.terhapus', compact('peserta'));
    }

    /**
     * Form edit data peserta.
     */
    public function edit($id)
    {
        $peserta = PesertaPkl::where('status_pendaftaran', 'diterima')->findOrFail($id);

        return view('admin.data-peserta.edit', compact('peserta'));
    }

    /**
     * Simpan perubahan data peserta.
     */
    public function update(PesertaPklUpdateRequest $request, $id)
    {
        $peserta = PesertaPkl::where('status_pendaftaran', 'diterima')->findOrFail($id);

        $peserta->update($request->validated());

        return redirect()
            ->route('data-peserta.index')
            ->with('sukses', 'Data peserta "' . $peserta->nama . '" berhasil diperbarui.');
    }

    /**
     * KIRIM JADWAL PKL — kirim notifikasi jadwal (tanggal mulai & selesai)
     * via Email + WhatsApp secara manual. Tidak otomatis saat edit,
     * supaya tidak mengirim berulang kali.
     */
    public function kirimJadwal($id)
    {
        $peserta = PesertaPkl::where('status_pendaftaran', 'diterima')->findOrFail($id);

        if (! $peserta->tanggal_mulai_pkl) {
            return redirect()
                ->route('data-peserta.index')
                ->with('gagal', 'Jadwal PKL "' . $peserta->nama . '" belum lengkap. Isi tanggal mulai dulu.');
        }

        $this->kirimEmailJadwal($peserta);
        $this->kirimWhatsappJadwal($peserta);

        return redirect()
            ->route('data-peserta.index')
            ->with('sukses', 'Jadwal PKL "' . $peserta->nama . '" berhasil dikirim via Email & WhatsApp.');
    }

    /**
     * Kirim email berisi jadwal PKL.
     */
    private function kirimEmailJadwal(PesertaPkl $peserta): void
    {
        try {
            Mail::to($peserta->email)->send(new JadwalPklDitentukanMail($peserta));

            Log::info('Notifikasi jadwal email terkirim', [
                'peserta' => $peserta->nama,
                'email' => $peserta->email,
            ]);
        } catch (\Throwable $e) {
            // Gagal kirim email tidak menggagalkan pengiriman WhatsApp
            Log::error('Gagal kirim notifikasi jadwal email', [
                'peserta' => $peserta->nama,
                'email' => $peserta->email,
                'error' => $e->getMessage(),
            ]);
        }
    }

    /**
     * Kirim WhatsApp berisi jadwal PKL via API Fonnte.
     */
    private function kirimWhatsappJadwal(PesertaPkl $peserta): void
    {
        $nomor = $this->normalisasiNomorWa($peserta->telepon);

        if ($nomor === null) {
            Log::warning('Nomor WhatsApp tidak valid', [
                'peserta' => $peserta->nama,
                'telepon' => $peserta->telepon,
            ]);
            return;
        }

        try {
            $response = Http::withHeaders([
                'Authorization' => config('services.fonnte.token'),
            ])->post(config('services.fonnte.url'), [
                'target' => $nomor,
                'message' => $this->pesanWhatsappJadwal($peserta),
                'countryCode' => '62',
            ]);

            $berhasil = $response->json('status') === true;

            $berhasil
                ? Log::info('Notifikasi jadwal WhatsApp terkirim', [
                    'peserta' => $peserta->nama,
                    'nomor' => $nomor,
                ])
                : Log::error('Gagal kirim notifikasi jadwal WhatsApp', [
                    'peserta' => $peserta->nama,
                    'nomor' => $nomor,
                    'response' => $response->json(),
                ]);
        } catch (\Throwable $e) {
            Log::error('Error kirim notifikasi jadwal WhatsApp', [
                'peserta' => $peserta->nama,
                'nomor' => $nomor,
                'error' => $e->getMessage(),
            ]);
        }
    }

    /**
     * Ubah nomor ke format internasional Fonnte: 08xxx / 8xxx / +628xxx → 628xxx.
     * Kembalikan null kalau bukan nomor yang valid.
     */
    private function normalisasiNomorWa(?string $telepon): ?string
    {
        if (! $telepon) {
            return null;
        }

        // Hapus spasi, strip, titik, kurung, dan karakter non-digit
        $nomor = preg_replace('/\D/', '', $telepon);

        // Kalau kurang dari 9 digit, dianggap tidak valid
        if (strlen($nomor) < 9) {
            return null;
        }

        // 08xxx → 8xxx, lalu tambahkan prefix 62
        if (str_starts_with($nomor, '0')) {
            $nomor = substr($nomor, 1);
        }

        // 62xxx yang sudah benar tidak diubah
        if (! str_starts_with($nomor, '62')) {
            $nomor = '62' . $nomor;
        }

        return $nomor;
    }

    /**
     * Isi pesan WhatsApp jadwal PKL.
     */
    private function pesanWhatsappJadwal(PesertaPkl $peserta): string
    {
        $mulai = $peserta->tanggal_mulai_pkl?->isoFormat('DD MMMM Y');
        $selesai = $peserta->tanggal_selesai_pkl?->isoFormat('DD MMMM Y');

        $pesan = "Halo, {$peserta->nama}!\n\n"
            . "Jadwal PKL (Praktik Kerja Lapangan) Anda di *Elmuna* telah ditentukan:\n\n"
            . "• Tanggal Mulai: *{$mulai}*\n";

        // Tanggal selesai opsional — kadang ada perpanjangan PKL
        if ($selesai) {
            $pesan .= "• Tanggal Selesai: *{$selesai}*\n";
        }

        $pesan .= "\nMohon hadir tepat waktu dan siapkan perlengkapan yang diperlukan.\n\n"
            . "Terima kasih telah memilih Elmuna. Sampai jumpa! 🙌";

        return $pesan;
    }

    /**
     * Hapus peserta (soft delete).
     */
    public function destroy($id)
    {        $peserta = PesertaPkl::where('status_pendaftaran', 'diterima')->findOrFail($id);
        $nama = $peserta->nama;

        $peserta->delete();

        return redirect()
            ->route('data-peserta.index')
            ->with('sukses', 'Peserta "' . $nama . '" berhasil dihapus.');
    }

    /**
     * Kembalikan peserta yang sudah dihapus.
     */
    public function restore($id)
    {
        $peserta = PesertaPkl::onlyTrashed()->findOrFail($id);
        $peserta->restore();

        return redirect()
            ->route('data-peserta.terhapus')
            ->with('sukses', 'Peserta "' . $peserta->nama . '" berhasil dikembalikan.');
    }

    /**
     * Hapus permanen peserta dari database (tidak bisa dikembalikan).
     * Sekalian hapus file fotonya dari storage.
     */
    public function hapusPermanen($id)
    {
        $peserta = PesertaPkl::onlyTrashed()->findOrFail($id);
        $nama = $peserta->nama;

        // Hapus file foto dari storage supaya tidak menumpuk
        if ($peserta->foto && Storage::disk('local')->exists($peserta->foto)) {
            Storage::disk('local')->delete($peserta->foto);
        }

        $peserta->forceDelete();

        return redirect()
            ->route('data-peserta.terhapus')
            ->with('sukses', 'Peserta "' . $nama . '" dihapus permanen.');
    }

    /**
     * Export data peserta ke Excel sesuai filter yang aktif.
     * Memakai PhpSpreadsheet.
     */
    public function export(Request $request)
    {
        $data = $this->queryPeserta($request)->get();

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Data Peserta PKL');

        // Header kolom
        $header = [
            'No', 'NIK', 'NIS', 'Nama', 'Jenis Kelamin', 'Tempat Lahir',
            'Tanggal Lahir', 'Agama', 'Alamat', 'Kecamatan', 'Kabupaten',
            'Kode Pos', 'Telepon', 'Email', 'Nama Ayah', 'Nama Ibu',
            'Asal Sekolah', 'Jurusan', 'Tanggal Mulai PKL', 'Tanggal Selesai PKL',
            'Status PKL',
        ];

        $kolom = 'A';
        foreach ($header as $judul) {
            $sheet->setCellValue($kolom . '1', $judul);
            $kolom++;
        }

        // Style header: bold, background navy, font putih
        $sheet->getStyle('A1:U1')->getFont()->setBold(true);
        $sheet->getStyle('A1:U1')->getFont()->getColor()->setRGB('FFFFFF');
        $sheet->getStyle('A1:U1')->getFill()
            ->setFillType(Fill::FILL_SOLID)
            ->getStartColor()->setRGB('123B63');

        // Isi data
        $baris = 2;
        foreach ($data as $i => $p) {
            $sheet->setCellValue('A' . $baris, $i + 1);
            $sheet->setCellValue('B' . $baris, $p->nik);
            $sheet->setCellValue('C' . $baris, $p->nis);
            $sheet->setCellValue('D' . $baris, $p->nama);
            $sheet->setCellValue('E' . $baris, $p->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan');
            $sheet->setCellValue('F' . $baris, $p->tempat_lahir);
            $sheet->setCellValue('G' . $baris, $p->tanggal_lahir?->format('d-m-Y'));
            $sheet->setCellValue('H' . $baris, $p->agama);
            $sheet->setCellValue('I' . $baris, $p->alamat);
            $sheet->setCellValue('J' . $baris, $p->kecamatan);
            $sheet->setCellValue('K' . $baris, $p->kabupaten);
            $sheet->setCellValue('L' . $baris, $p->kode_pos);
            $sheet->setCellValue('M' . $baris, $p->telepon);
            $sheet->setCellValue('N' . $baris, $p->email);
            $sheet->setCellValue('O' . $baris, $p->nama_ayah);
            $sheet->setCellValue('P' . $baris, $p->nama_ibu);
            $sheet->setCellValue('Q' . $baris, $p->asal_sekolah);
            $sheet->setCellValue('R' . $baris, $p->jurusan);
            $sheet->setCellValue('S' . $baris, $p->tanggal_mulai_pkl?->format('d-m-Y'));
            $sheet->setCellValue('T' . $baris, $p->tanggal_selesai_pkl?->format('d-m-Y'));
            $sheet->setCellValue('U' . $baris, str_replace('_', ' ', $p->status_pkl));
            $baris++;
        }

        // Auto-size kolom
        foreach (range('A', 'U') as $k) {
            $sheet->getColumnDimension($k)->setAutoSize(true);
        }

        // Nama file
        $namaFile = 'data-peserta-pkl-' . date('Ymd-His') . '.xlsx';

        // Stream download
        $writer = new Xlsx($spreadsheet);

        return response()->streamDownload(function () use ($writer) {
            $writer->save('php://output');
        }, $namaFile, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }

    /**
     * Query dasar modul Data Peserta: hanya status "diterima",
     * plus pencarian dan filter tanggal.
     * Dipakai bersama oleh index() dan export() supaya filternya konsisten.
     */
    private function queryPeserta(Request $request)
    {
        $query = PesertaPkl::where('status_pendaftaran', 'diterima');

        // Pencarian: nama / nis / asal sekolah
        if ($request->filled('q')) {
            $cari = $request->query('q');
            $query->where(function ($sub) use ($cari) {
                $sub->where('nama', 'like', '%' . $cari . '%')
                    ->orWhere('nis', 'like', '%' . $cari . '%')
                    ->orWhere('asal_sekolah', 'like', '%' . $cari . '%');
            });
        }

        // Filter tanggal: admin pilih kolom, lalu isi dari-sampai
        $kolomDiizinkan = ['tanggal_mulai_pkl', 'tanggal_selesai_pkl', 'created_at'];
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