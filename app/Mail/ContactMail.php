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

    public $contactData;

    public function __construct($_contactData)
    {
        $this->contactData = $_contactData;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Nuovo messaggio dal sito MailBlog!',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'mail.contact-mail',
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
