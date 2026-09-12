<?php

namespace App\Http\Controllers;

use App\Http\Requests\PesertaPklUpdateRequest;
use App\Models\PesertaPkl;
use Illuminate\Http\Request;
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
     * Hapus peserta (soft delete).
     */
    public function destroy($id)
    {
        $peserta = PesertaPkl::where('status_pendaftaran', 'diterima')->findOrFail($id);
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