<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class SmartAlertMail extends Mailable
{
    use Queueable, SerializesModels;

    public $subject = 'Smart Alert Mail';

    protected $alerts = [];

    /**
     * Create a new message instance.
     */
    public function __construct($subject, $alerts)
    {
        $this->subject = $subject;
        $this->alerts = $alerts;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: $this->subject,
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'mails.smart-alert',
        )->with([
            'alerts' => $this->alerts,
        ]);
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}
