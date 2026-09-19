<?php

namespace App\Listeners;

use App\Events\StatusPendaftaranBerubah;
use App\Jobs\KirimNotifikasiPeserta;
use Illuminate\Support\Facades\Log;

/**
 * Tangkap event perubahan status pendaftaran,
 * lalu masukkan pengiriman notifikasi ke antrian (queue).
 *
 * Pakai queue supaya admin tidak menunggu pengiriman
 * email/WhatsApp selesai saat klik ACC atau Tolak.
 */
class KirimNotifikasiListener
{
    public function handle(StatusPendaftaranBerubah $event): void
    {
        // Hanya kirim notifikasi untuk status yang punya template pesan
        if (! in_array($event->statusBaru, ['diterima', 'ditolak'])) {
            return;
        }

        KirimNotifikasiPeserta::dispatch($event->peserta, $event->statusBaru);

        Log::info('Notifikasi peserta masuk antrian', [
            'peserta' => $event->peserta->nama,
            'status' => $event->statusBaru,
        ]);
    }
}
