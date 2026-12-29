<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Queue\SerializesModels;

class KontakLppmMail extends Mailable
{
    use Queueable, SerializesModels;

    public string $namaPengirim;
    public string $emailPengirim;
    public string $pesanKontak;
    public string $logoDataUri;

    /**
     * Create a new message instance.
     */
    public function __construct(string $nama, string $email, string $pesan)
    {
        $this->namaPengirim  = $nama;
        $this->emailPengirim = $email;
        $this->pesanKontak   = $pesan;
        $logoPath = public_path('img/lppmlogo.png');
        $this->logoDataUri = file_exists($logoPath)
            ? 'data:image/png;base64,' . base64_encode(file_get_contents($logoPath))
            : '';
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Pesan untuk LPPM',
            replyTo: [
                new Address($this->emailPengirim, $this->namaPengirim),
            ],
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.kontak_lppm',
        );
    }

    /**
     * Get the attachments for the message.
     */
    public function attachments(): array
    {
        return [];
    }
}
