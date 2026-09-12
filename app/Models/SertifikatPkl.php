<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SertifikatPkl extends Model
{
    protected $table = 'tb_sertifikat_pkl';

    protected $fillable = [
        'nomor_sertifikat',
        'nama',
        'tempat_lahir',
        'tanggal_lahir',
        'nis',
        'asal_sekolah',
        'email',
        'telepon',
        'tanggal_mulai_pkl',
        'tanggal_selesai_pkl',
        'mata_pelajaran1',
        'hasil1',
        'mata_pelajaran2',
        'hasil2',
        'mata_pelajaran3',
        'hasil3',
        'mata_pelajaran4',
        'hasil4',
        'mata_pelajaran5',
        'hasil5',
        'tanggal_terbit',
        'tanggal_kirim',
        'status_kirim',
        'token',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_lahir' => 'date',
            'tanggal_mulai_pkl' => 'date',
            'tanggal_selesai_pkl' => 'date',
            'tanggal_terbit' => 'date',
            'tanggal_kirim' => 'date',
        ];
    }
}
