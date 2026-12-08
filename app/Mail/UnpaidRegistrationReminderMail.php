<?php

namespace App\Mail;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class UnpaidRegistrationReminderMail extends Mailable
{
    use Queueable, SerializesModels;

    public string $pricingUrl;

    public function __construct(
        public User $user,
        public string $subjectLine,
        public string $viewName,
    ) {
        $this->pricingUrl = route('pricing');
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: $this->subjectLine,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: $this->viewName,
        );
    }
}
