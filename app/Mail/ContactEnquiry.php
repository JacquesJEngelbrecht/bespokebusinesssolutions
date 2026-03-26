<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ContactEnquiry extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     *
     * @param array $data          The validated form data
     * @param bool  $isAcknowledgement  When true, sends the auto-reply to the enquirer
     */
    public function __construct(
        public readonly array $data,
        public readonly bool  $isAcknowledgement = false,
    ) {}

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        if ($this->isAcknowledgement) {
            return new Envelope(
                subject: 'We have received your enquiry — Bespoke Business Solutions',
                replyTo: [config('mail.from.address')],
            );
        }

        return new Envelope(
            subject: 'New Business Enquiry: ' . $this->data['name']
                   . ' (' . ($this->data['company'] ?? 'Individual') . ')',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        $view = $this->isAcknowledgement
            ? 'emails.contact-acknowledgement'
            : 'emails.contact-enquiry';

        return new Content(view: $view);
    }

    /**
     * Get the attachments for the message.
     */
    public function attachments(): array
    {
        return [];
    }
}

