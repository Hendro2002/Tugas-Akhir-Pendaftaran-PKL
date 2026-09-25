<?php

namespace App\Http\Controllers;

use App\Http\Requests\SertifikatRequest;
use App\Models\PesertaPkl;
use App\Models\SertifikatPkl;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class SertifikatPklController extends Controller
{
    /**
     * Daftar sertifikat + pencarian + filter tanggal + pagination 25.
     */
    public function index(Request $request)
    {
        $sertifikat = $this->querySertifikat($request)->paginate(25)->withQueryString();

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

        return redirect()
            ->route('sertifikat.index')
            ->with('sukses', 'Sertifikat untuk "' . $data['nama'] . '" berhasil dibuat.');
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

        return view('admin.sertifikat.edit', compact('sertifikat'));
    }

    /**
     * Simpan perubahan sertifikat.
     */
    public function update(SertifikatRequest $request, $id)
    {
        $sertifikat = SertifikatPkl::findOrFail($id);

        $sertifikat->update($request->validated());

        return redirect()
            ->route('sertifikat.index')
            ->with('sukses', 'Sertifikat "' . $sertifikat->nama . '" berhasil diperbarui.');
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

        return redirect()
            ->route('sertifikat.index')
            ->with('sukses', 'Sertifikat "' . $nama . '" berhasil dihapus permanen.');
    }

    /**
     * CETAK SERTIFIKAT — halaman web 2 halaman (depan + daftar nilai)
     * untuk dicetak langsung lewat window.print() di browser admin.
     * Halaman depan memakai background img/sertifikat.webp.
     */
    public function cetak($id)
    {
        $sertifikat = SertifikatPkl::findOrFail($id);

        return view('admin.sertifikat.cetak-print', compact('sertifikat'));
    }

    /**
     * CETAK PRINT DEPAN — halaman depan saja, TANPA background,
     * untuk dicetak di atas kertas sertifikat yang sudah didesain.
     */
    public function cetakPrintDepan($id)
    {
        $sertifikat = SertifikatPkl::findOrFail($id);

        return view('admin.sertifikat.print-depan', compact('sertifikat'));
    }

    /**
     * CETAK NILAI — halaman daftar nilai saja.
     */
    public function cetakNilai($id)
    {
        $sertifikat = SertifikatPkl::findOrFail($id);

        return view('admin.sertifikat.print-nilai', compact('sertifikat'));
    }

    /**
     * Export data sertifikat ke Excel sesuai filter aktif.
     */
    public function export(Request $request)
    {
        $data = $this->querySertifikat($request)->get();

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Data Sertifikat PKL');

        $header = [
            'No', 'Nomor Sertifikat', 'Nama', 'NIS', 'Asal Sekolah',
            'Tanggal Lahir', 'Tanggal Mulai PKL', 'Tanggal Selesai PKL',
            'Tanggal Terbit', 'Tanggal Kirim', 'Status Kirim',
        ];

        $kolom = 'A';
        foreach ($header as $judul) {
            $sheet->setCellValue($kolom . '1', $judul);
            $kolom++;
        }

        $sheet->getStyle('A1:K1')->getFont()->setBold(true);
        $sheet->getStyle('A1:K1')->getFont()->getColor()->setRGB('FFFFFF');
        $sheet->getStyle('A1:K1')->getFill()
            ->setFillType(Fill::FILL_SOLID)
            ->getStartColor()->setRGB('123B63');

        $baris = 2;
        foreach ($data as $i => $s) {
            $sheet->setCellValue('A' . $baris, $i + 1);
            $sheet->setCellValue('B' . $baris, $s->nomor_sertifikat);
            $sheet->setCellValue('C' . $baris, $s->nama);
            $sheet->setCellValue('D' . $baris, $s->nis);
            $sheet->setCellValue('E' . $baris, $s->asal_sekolah);
            $sheet->setCellValue('F' . $baris, $s->tanggal_lahir?->format('d-m-Y'));
            $sheet->setCellValue('G' . $baris, $s->tanggal_mulai_pkl?->format('d-m-Y'));
            $sheet->setCellValue('H' . $baris, $s->tanggal_selesai_pkl?->format('d-m-Y'));
            $sheet->setCellValue('I' . $baris, $s->tanggal_terbit?->format('d-m-Y'));
            $sheet->setCellValue('J' . $baris, $s->tanggal_kirim?->format('d-m-Y') ?? '—');
            $sheet->setCellValue('K' . $baris, str_replace('_', ' ', $s->status_kirim));
            $baris++;
        }

        foreach (range('A', 'K') as $k) {
            $sheet->getColumnDimension($k)->setAutoSize(true);
        }

        $namaFile = 'data-sertifikat-pkl-' . date('Ymd-His') . '.xlsx';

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
                $sub->where('nomor_sertifikat', 'like', '%' . $cari . '%')
                    ->orWhere('nama', 'like', '%' . $cari . '%')
                    ->orWhere('nis', 'like', '%' . $cari . '%')
                    ->orWhere('asal_sekolah', 'like', '%' . $cari . '%');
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
