<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DataPesertaController;
use App\Http\Controllers\FotoController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PendaftaranController;
use App\Http\Controllers\PenerimaanPesertaController;
use App\Http\Controllers\PengaturanController;
use App\Http\Controllers\SertifikatPklController;
use App\Models\PesertaPkl;
use App\Models\SertifikatPkl;
use Illuminate\Support\Facades\Route;

// ===== Route publik (peserta, tanpa login) =====
Route::get('/', [HomeController::class, 'index'])->name('landing');

Route::get('/pendaftaran', [PendaftaranController::class, 'create'])->name('pendaftaran.create');
Route::post('/pendaftaran', [PendaftaranController::class, 'store'])
    ->name('pendaftaran.store')
    ->middleware('throttle:3,1');

// Halaman publik sertifikat — diakses lewat link bertoken (tanpa login)
Route::get('/sertifikat/{token}', [SertifikatPklController::class, 'publik'])
    ->name('sertifikat.publik');
Route::get('/sertifikat/{token}/cetak', [SertifikatPklController::class, 'publikCetak'])
    ->name('sertifikat.publik-cetak');
Route::get('/sertifikat/{token}/download', [SertifikatPklController::class, 'publikDownload'])
    ->name('sertifikat.publik-download');

// ===== Route autentikasi admin =====
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// ===== Route admin (wajib login) =====
Route::prefix('admin')->middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        return view('admin.dashboard', [
            'totalMenunggu' => PesertaPkl::where('status_pendaftaran', 'pending')->count(),
            'totalDiterima' => PesertaPkl::where('status_pendaftaran', 'diterima')->count(),
            'totalSertifikat' => SertifikatPkl::count(),
        ]);
    })->name('dashboard');

    // Modul Penerimaan Peserta PKL (Sprint 4)
    Route::get('/penerimaan-peserta', [PenerimaanPesertaController::class, 'index'])
        ->name('penerimaan.index');
    Route::get('/penerimaan-peserta/{id}', [PenerimaanPesertaController::class, 'show'])
        ->name('penerimaan.show');
    Route::post('/penerimaan-peserta/{id}/terima', [PenerimaanPesertaController::class, 'terima'])
        ->name('penerimaan.terima');
    Route::post('/penerimaan-peserta/{id}/tolak', [PenerimaanPesertaController::class, 'tolak'])
        ->name('penerimaan.tolak');

    // Foto peserta (terproteksi login admin)
    Route::get('/foto-peserta/{id}', [FotoController::class, 'show'])->name('admin.foto');

    // Modul Data Peserta PKL (Sprint 5)
    Route::get('/data-peserta', [DataPesertaController::class, 'index'])->name('data-peserta.index');
    Route::post('/data-peserta/export', [DataPesertaController::class, 'export'])->name('data-peserta.export');
    Route::get('/data-peserta/terhapus', [DataPesertaController::class, 'terhapus'])->name('data-peserta.terhapus');
    Route::get('/data-peserta/{id}/edit', [DataPesertaController::class, 'edit'])->name('data-peserta.edit');
    Route::put('/data-peserta/{id}', [DataPesertaController::class, 'update'])->name('data-peserta.update');
    Route::delete('/data-peserta/{id}', [DataPesertaController::class, 'destroy'])->name('data-peserta.destroy');
    Route::post('/data-peserta/{id}/restore', [DataPesertaController::class, 'restore'])->name('data-peserta.restore');
    Route::delete('/data-peserta/{id}/hapus-permanen', [DataPesertaController::class, 'hapusPermanen'])->name('data-peserta.hapus-permanen');
    Route::post('/data-peserta/{id}/kirim-jadwal', [DataPesertaController::class, 'kirimJadwal'])->name('data-peserta.kirim-jadwal');

    // Modul Pembuatan Sertifikat (Sprint 7)
    Route::get('/sertifikat', [SertifikatPklController::class, 'index'])
        ->name('sertifikat.index');
    Route::post('/sertifikat/export', [SertifikatPklController::class, 'export'])
        ->name('sertifikat.export');
    Route::get('/sertifikat/buat/{id_peserta}', [SertifikatPklController::class, 'create'])
        ->name('sertifikat.create');
    Route::post('/sertifikat/buat/{id_peserta}', [SertifikatPklController::class, 'store'])
        ->name('sertifikat.store');
    Route::get('/sertifikat/{id}', [SertifikatPklController::class, 'show'])
        ->name('sertifikat.show');
    Route::get('/sertifikat/{id}/edit', [SertifikatPklController::class, 'edit'])
        ->name('sertifikat.edit');
    Route::put('/sertifikat/{id}', [SertifikatPklController::class, 'update'])
        ->name('sertifikat.update');
    Route::delete('/sertifikat/{id}', [SertifikatPklController::class, 'destroy'])
        ->name('sertifikat.destroy');
    Route::get('/sertifikat/{id}/cetak', [SertifikatPklController::class, 'cetak'])
        ->name('sertifikat.cetak');
    Route::get('/sertifikat/{id}/cetak-print-depan', [SertifikatPklController::class, 'cetakPrintDepan'])
        ->name('sertifikat.cetak-print-depan');
    Route::get('/sertifikat/{id}/cetak-nilai', [SertifikatPklController::class, 'cetakNilai'])
        ->name('sertifikat.cetak-nilai');
    Route::post('/sertifikat/{id}/kirim', [SertifikatPklController::class, 'kirim'])
        ->name('sertifikat.kirim');

    // Modul Pengaturan Aplikasi (Sprint 6)
    Route::get('/pengaturan', [PengaturanController::class, 'index'])->name('pengaturan.index');
    Route::put('/pengaturan/username', [PengaturanController::class, 'updateUsername'])->name('pengaturan.username');
    Route::put('/pengaturan/password', [PengaturanController::class, 'updatePassword'])
        ->name('pengaturan.password')
        ->middleware('throttle:5,1');
});
