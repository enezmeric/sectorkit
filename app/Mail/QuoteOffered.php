<?php

namespace App\Mail;

use App\Models\Quote;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

/** Sends the price to the visitor, in their own language. */
class QuoteOffered extends Mailable
{
    public function __construct(public Quote $quote)
    {
        $this->locale($quote->locale);
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            replyTo: setting('email') ? [new Address(setting('email'))] : [],
            subject: __('mail.offer_subject', ['name' => setting('name', config('app.name'))]),
        );
    }

    public function content(): Content
    {
        return new Content(text: 'mail.quote-offered');
    }
}
