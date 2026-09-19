<?php

namespace App\Mail;

use App\Models\PesertaPkl;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/**
 * Email pemberitahuan peserta DITOLAK PKL di Elmuna.
 */
class PesertaDitolak extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public PesertaPkl $peserta) {}

    public function content(): Content
    {
        return new Content(view: 'emails.ditolak');
    }

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'Pendaftaran PKL Elmuna DITOLAK');
    }
}
