<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LogbookHarian extends Model
{
    protected $table = 'logbook_harian';
    protected $fillable = ['peserta_id', 'kegiatan', 'waktu_kegiatan', 'status', 'catatan_instruktur', 'divalidasi_oleh'];
    public function peserta()
    {
        return $this->belongsTo(PesertaPkl::class, 'peserta_id', 'id_peserta_pkl');
    }

    protected function casts(): array
    {
        return ['waktu_kegiatan' => 'datetime'];
    }
}
