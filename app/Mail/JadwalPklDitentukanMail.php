<?php

namespace App\Mail;

use App\Models\PesertaPkl;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/**
 * Email pemberitahuan jadwal PKL peserta di Elmuna.
 */
class JadwalPklDitentukanMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public PesertaPkl $peserta) {}

    public function content(): Content
    {
        return new Content(view: 'emails.jadwal-pkl');
    }

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'Jadwal PKL Elmuna — ' . $this->peserta->nama);
    }
}
