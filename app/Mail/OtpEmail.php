<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class OtpEmail extends Mailable
{
    public function __construct(public string $otp) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'Kode OTP Lupa Password - SIMMAGANG');
    }

    public function content(): Content
    {
        return new Content(view: 'emails.otp');
    }
}