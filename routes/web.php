<?php

use Illuminate\Support\Facades\Route;

// Route publik
Route::get('/', function () {
    return view('welcome');
});

Route::get('/pendaftaran', function () {
    return 'Halaman pendaftaran - Sprint 3';
});

// Route admin (memerlukan autentikasi)
Route::prefix('admin')->middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        return 'Dashboard Admin - Sprint 2';
    });

    Route::get('/penerimaan-peserta', function () {
        return 'Penerimaan Peserta PKL - Sprint 4';
    });

    Route::get('/data-peserta', function () {
        return 'Data Peserta PKL - Sprint 5';
    });

    Route::get('/sertifikat', function () {
        return 'Pembuatan Sertifikat - Sprint 7';
    });

    Route::get('/pengaturan', function () {
        return 'Pengaturan Aplikasi - Sprint 6';
    });
});
