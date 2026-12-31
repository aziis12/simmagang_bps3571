<?php

namespace App\Mail;

use App\Models\Notifikasi;
use App\Models\Situs;
use App\Models\User;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class NotifikasiEmail extends Mailable
{
    public function __construct(public Notifikasi $notifikasi, public ?User $pengirim = null) {}

    public function envelope(): Envelope
    {
        $subjek = $this->notifikasi->judul.' - SIMMAGANG';

        // Email otomatis (misalnya booking hangus): balasan ke admin.
        if (! $this->pengirim) {
            $emailAdmin = User::where('role', 'admin')->value('email') ?? Situs::ambil('email');

            return new Envelope(
                replyTo: [new Address($emailAdmin, 'Admin BPS Kota Kediri')],
                subject: $subjek,
            );
        }

        // Ada pengirimnya: balasan ke orang itu.
        return new Envelope(
            from: new Address(config('mail.from.address'), $this->pengirim->name.' via SIMMAGANG'),
            replyTo: [new Address($this->pengirim->email, $this->pengirim->name)],
            subject: $subjek,
        );
    }

    public function content(): Content
    {
        return new Content(view: 'emails.notifikasi', text: 'emails.notifikasi-teks');
    }
}