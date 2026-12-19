<?php

namespace App\Mail;

use App\Models\GazettePurchase;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class GazetteInvoiceMail extends Mailable
{
    public function __construct(
        public readonly GazettePurchase $purchase,
        public readonly string $downloadUrl,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: __('website.gazette.invoice.subject'));
    }

    public function content(): Content
    {
        return new Content(text: 'mail.gazette-invoice');
    }
}
