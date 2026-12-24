<?php

namespace App\Http\Controllers;

use App\Models\LogbookHarian;
use Illuminate\Http\Request;

class LogbookValidasiController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('search', ''));
        $logbooks = LogbookHarian::with('peserta')
            ->when($search !== '', fn ($query) => $query->whereHas('peserta', fn ($peserta) => $peserta->where('nama', 'like', "%{$search}%")))
            ->latest('waktu_kegiatan')->paginate(25)->withQueryString();
        return view('admin.logbook.index', compact('logbooks', 'search'));
    }

    public function validateLogbook(Request $request, LogbookHarian $logbook)
    {
        $data = $request->validate(['status' => 'required|in:diterima,ditolak', 'catatan_instruktur' => 'nullable|string|max:1000']);
        $logbook->update($data + ['divalidasi_oleh' => auth()->id()]);
        return back()->with('success', 'Status logbook diperbarui.');
    }
}
