<?php

namespace App\Http\Controllers;

use App\Models\LogbookHarian;
use Illuminate\Http\Request;

class LogbookValidasiController extends Controller
{
    public function index()
    {
        $logbooks = LogbookHarian::with('peserta')->latest('waktu_kegiatan')->paginate(25);
        return view('admin.logbook.index', compact('logbooks'));
    }

    public function validateLogbook(Request $request, LogbookHarian $logbook)
    {
        $data = $request->validate(['status' => 'required|in:diterima,ditolak', 'catatan_instruktur' => 'nullable|string|max:1000']);
        $logbook->update($data + ['divalidasi_oleh' => auth()->id()]);
        return back()->with('success', 'Status logbook diperbarui.');
    }
}
