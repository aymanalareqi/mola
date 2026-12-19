<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class ServiceRequestAccessMail extends Mailable
{
    public function __construct(
        public readonly int $reference,
        public readonly string $accessUrl,
        public readonly bool $newReply,
        public readonly bool $isConsultation = true,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: __($this->translationPrefix().($this->newReply ? 'reply_subject' : 'access_subject')));
    }

    public function content(): Content
    {
        return new Content(text: 'mail.service-request-access', with: ['translationPrefix' => $this->translationPrefix()]);
    }

    private function translationPrefix(): string
    {
        return $this->isConsultation ? 'website.consultation_mail.' : 'website.service_requests.mail.';
    }
}
