<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\SoftDeletes;

class PesertaPkl extends Authenticatable
{
    use SoftDeletes;

    protected $table = 'tb_peserta_pkl';

    protected $primaryKey = 'id_peserta_pkl';

    protected $hidden = ['password'];

    protected $fillable = [
        'nik',
        'password',
        'nis',
        'nama',
        'foto',
        'jenis_kelamin',
        'tempat_lahir',
        'tanggal_lahir',
        'agama',
        'alamat',
        'kecamatan',
        'kabupaten',
        'kode_pos',
        'telepon',
        'email',
        'nama_ayah',
        'nama_ibu',
        'asal_sekolah',
        'jurusan',
        'tanggal_mulai_pkl',
        'tanggal_selesai_pkl',
        'status_pendaftaran',
        'status_pkl',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'tanggal_lahir' => 'date',
            'tanggal_mulai_pkl' => 'date',
            'tanggal_selesai_pkl' => 'date',
        ];
    }
}
