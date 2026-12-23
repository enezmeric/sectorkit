<?php

namespace App\Mail;

use App\Models\Appointment;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

/** Tells the site owner about a new appointment request. */
class AppointmentReceived extends Mailable
{
    public function __construct(public Appointment $appointment) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: __('mail.received_subject', ['time' => $this->appointment->starts_at->isoFormat('D MMMM, HH:mm')]));
    }

    public function content(): Content
    {
        return new Content(text: 'mail.appointment-received');
    }
}
