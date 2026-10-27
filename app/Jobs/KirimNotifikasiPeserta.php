<?php

namespace App\Jobs;

use App\Mail\PesertaDiterima;
use App\Mail\PesertaDitolak;
use App\Models\PesertaPkl;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

/**
 * Mengirim notifikasi Email + WhatsApp ke peserta
 * setelah admin ACC atau Tolak pendaftarannya.
 *
 * Dijalankan di queue (database) supaya tidak memblokir
 * proses admin di halaman Penerimaan Peserta.
 */
class KirimNotifikasiPeserta implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Cegah retry ganda: notifikasi hanya dikirim sekali.
     * Jika gagal, cukup lihat log; ulangi manual lewat tombol kirim ulang.
     */
    public int $tries = 1;

    public function __construct(public PesertaPkl $peserta, public string $statusBaru) {}

    public function handle(): void
    {
        $this->kirimEmail();
        $this->kirimWhatsapp();
    }

    /**
     * Kirim email sesuai hasil keputusan.
     */
    private function kirimEmail(): void
    {
        $mailable = $this->statusBaru === 'diterima'
            ? new PesertaDiterima($this->peserta)
            : new PesertaDitolak($this->peserta);

        try {
            Mail::to($this->peserta->email)->send($mailable);

            Log::info('Notifikasi email terkirim', [
                'peserta' => $this->peserta->nama,
                'email' => $this->peserta->email,
                'status' => $this->statusBaru,
            ]);
        } catch (\Throwable $e) {
            // Gagal kirim email tidak menggagalkan pengiriman WhatsApp
            Log::error('Gagal kirim notifikasi email', [
                'peserta' => $this->peserta->nama,
                'email' => $this->peserta->email,
                'error' => $e->getMessage(),
            ]);
        }
    }

    /**
     * Kirim WhatsApp langsung ke API Fonnte (tanpa library tambahan).
     * Dokumentasi: https://docs.fonnte.com/api-send-message/
     */
    private function kirimWhatsapp(): void
    {
        $nomor = $this->normalisasiNomorWa($this->peserta->telepon);

        if ($nomor === null) {
            Log::warning('Nomor WhatsApp tidak valid', [
                'peserta' => $this->peserta->nama,
                'telepon' => $this->peserta->telepon,
            ]);

            return;
        }

        try {
            $response = Http::withHeaders([
                'Authorization' => config('services.fonnte.token'),
            ])->post(config('services.fonnte.url'), [
                'target' => $nomor,
                'message' => $this->pesanWhatsapp(),
                'countryCode' => '62',
            ]);

            $berhasil = $response->json('status') === true;

            $berhasil
                ? Log::info('Notifikasi WhatsApp terkirim', [
                    'peserta' => $this->peserta->nama,
                    'nomor' => $nomor,
                ])
                : Log::error('Gagal kirim notifikasi WhatsApp', [
                    'peserta' => $this->peserta->nama,
                    'nomor' => $nomor,
                    'response' => $response->json(),
                ]);
        } catch (\Throwable $e) {
            Log::error('Error kirim notifikasi WhatsApp', [
                'peserta' => $this->peserta->nama,
                'nomor' => $nomor,
                'error' => $e->getMessage(),
            ]);
        }
    }

    /**
     * Ubah nomor ke format internasional Fonnte: 08xxx / 8xxx / +628xxx → 628xxx.
     * Kembalikan null kalau bukan nomor yang valid.
     */
    private function normalisasiNomorWa(?string $telepon): ?string
    {
        if (! $telepon) {
            return null;
        }

        // Hapus spasi, strip, titik, kurung, dan karakter non-digit
        $nomor = preg_replace('/\D/', '', $telepon);

        // Kalau kurang dari 9 digit, dianggap tidak valid
        if (strlen($nomor) < 9) {
            return null;
        }

        // 08xxx → 8xxx, lalu tambahkan prefix 62
        if (str_starts_with($nomor, '0')) {
            $nomor = substr($nomor, 1);
        }

        // 62xxx yang sudah benar tidak diubah
        if (! str_starts_with($nomor, '62')) {
            $nomor = '62'.$nomor;
        }

        return $nomor;
    }

    /**
     * Isi pesan WhatsApp sesuai hasil keputusan (2 template).
     */
    private function pesanWhatsapp(): string
    {
        $nama = $this->peserta->nama;

        if ($this->statusBaru === 'diterima') {
            return "Selamat, {$nama}! 🎉\n\n"
                ."Pendaftaran PKL (Praktik Kerja Lapangan) Anda di *Elmuna* telah *DITERIMA*.\n\n"
                ."Berikut data pendaftaran Anda:\n"
                ."• NIS: {$this->peserta->nis}\n"
                ."• Asal Sekolah: {$this->peserta->asal_sekolah}\n"
                ."• Jurusan: {$this->peserta->jurusan}\n\n"
                .'Jadwal PKL (tanggal mulai & selesai) akan diinformasikan kemudian oleh admin Elmuna. '
                ."Mohon pantau pesan WhatsApp/email Anda.\n\n"
                .'Terima kasih telah memilih Elmuna. Sampai jumpa! 🙌';
        }

        return "Halo, {$nama}.\n\n"
            .'Terima kasih telah mendaftar PKL (Praktik Kerja Lapangan) di *Elmuna*. '
            ."Setelah kami tinjau, mohon maaf pendaftaran Anda *DITOLAK* pada kesempatan ini.\n\n"
            ."Untuk informasi lebih lanjut, silakan hubungi pihak Elmuna melalui kontak resmi.\n\n"
            .'Terima kasih atas pengertian Anda.';
    }
}
