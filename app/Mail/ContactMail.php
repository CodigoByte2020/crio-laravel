<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ContactMail extends Mailable
{
    use Queueable, SerializesModels;

    public array $data;

    public function __construct(array $data)
    {
        $this->data = $data;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            from: new \Illuminate\Mail\Mailables\Address('contacto@grupo-crio.com', 'Contacto Grupo Crío'),
            subject: 'Nuevo mensaje de grupo-crio.com - ' . $this->data['name'],
        );
    }

public function content(): Content
{
    return new Content(
        view: 'emails.contact',
        with: ['data' => $this->data],
    );
}
}