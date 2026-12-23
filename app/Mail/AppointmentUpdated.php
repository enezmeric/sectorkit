<?php

namespace App\Mail;

use App\Models\Appointment;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

/** Tells the visitor where their appointment stands, in their own language. */
class AppointmentUpdated extends Mailable
{
    public function __construct(public Appointment $appointment)
    {
        $this->locale($appointment->locale);
    }

    public function envelope(): Envelope
    {
        return new Envelope(subject: __('mail.updated_subject.'.$this->appointment->status, ['name' => setting('name', config('app.name'))]));
    }

    public function content(): Content
    {
        return new Content(text: 'mail.appointment-updated');
    }
}
