<?php

namespace App\Events;

use App\Models\PesertaPkl;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

/**
 * Dipicu saat admin ACC atau Tolak peserta.
 * Status baru: "diterima" atau "ditolak".
 */
class StatusPendaftaranBerubah
{
    use Dispatchable, SerializesModels;

    public function __construct(
        public PesertaPkl $peserta,
        public string $statusBaru
    ) {}
}
