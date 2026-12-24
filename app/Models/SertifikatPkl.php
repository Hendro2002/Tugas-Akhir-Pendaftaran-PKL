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

    public function getSiapCetakAttribute(): bool
    {
        for ($index = 1; $index <= 5; $index++) {
            $mapel = $this->{'mata_pelajaran'.$index};
            $nilai = $this->{'hasil'.$index};
            if ((filled($mapel) xor filled($nilai)) || ($index === 1 && (! filled($mapel) || ! filled($nilai)))) {
                return false;
            }
        }
        return true;
    }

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
