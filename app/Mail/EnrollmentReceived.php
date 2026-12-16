<?php

namespace App\Mail;

use App\Models\Enrollment;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class EnrollmentReceived extends Mailable
{
    public function __construct(public Enrollment $enrollment) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: __('Votre inscription à DIGITIVA Academy'));
    }

    public function content(): Content
    {
        return new Content(view: 'mail.enrollment-received');
    }
}
