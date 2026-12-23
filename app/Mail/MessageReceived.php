<?php

namespace App\Mail;

use App\Models\Message;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

/** Tells the site owner about a new contact message. */
class MessageReceived extends Mailable
{
    public function __construct(public Message $record) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: __('mail.message_subject', ['name' => setting('name', config('app.name'))]));
    }

    public function content(): Content
    {
        return new Content(text: 'mail.message-received');
    }
}
