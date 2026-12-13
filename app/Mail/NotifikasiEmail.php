<?php

namespace App\Mail;

use App\Models\Notifikasi;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class NotifikasiEmail extends Mailable
{
    public function __construct(public Notifikasi $notifikasi) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: $this->notifikasi->judul.' - SIMMAGANG');
    }

    public function content(): Content
    {
        return new Content(view: 'emails.notifikasi');
    }
}