<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class PesanEmail extends Mailable
{
    public function __construct(
        public string $nama,
        public string $pengirim,
        public string $isi,
        public string $link,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'Pesan baru dari '.$this->pengirim.' - SIMMAGANG');
    }

    public function content(): Content
    {
        return new Content(view: 'emails.pesan');
    }
}