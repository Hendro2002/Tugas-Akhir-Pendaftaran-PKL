<?php

namespace App\Mail;

use App\Models\PesertaPkl;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/**
 * Email pemberitahuan peserta DITERIMA PKL di Elmuna.
 */
class PesertaDiterima extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public PesertaPkl $peserta) {}

    public function content(): Content
    {
        return new Content(view: 'emails.diterima');
    }

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'Pendaftaran PKL Elmuna DITERIMA');
    }
}
