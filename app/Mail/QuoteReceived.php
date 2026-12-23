<?php

namespace App\Mail;

use App\Models\Quote;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

/** Tells the site owner that somebody asked for a quote. */
class QuoteReceived extends Mailable
{
    public function __construct(public Quote $quote) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: __('mail.quote_subject', ['name' => setting('name', config('app.name'))]));
    }

    public function content(): Content
    {
        return new Content(text: 'mail.quote-received');
    }
}
