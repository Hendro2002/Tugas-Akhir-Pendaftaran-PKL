<?php

namespace App\Mail;

use App\Models\SertifikatPkl;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/**
 * Email berisi link download sertifikat PKL bertoken.
 */
class SertifikatTerkirim extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public SertifikatPkl $sertifikat, public string $linkDownload) {}

    public function content(): Content
    {
        return new Content(view: 'emails.sertifikat-terkirim');
    }

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'Sertifikat PKL Elmuna — ' . $this->sertifikat->nama);
    }
}