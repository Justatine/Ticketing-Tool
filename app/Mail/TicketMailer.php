<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class TicketMailer extends Mailable
{
    use Queueable, SerializesModels;

    public $mailData;
    public $senderEmail;

    /**
     * Create a new message instance.
     */
    public function __construct($mailData, $senderEmail)
    {
        $this->mailData = $mailData;
        $this->senderEmail = $senderEmail;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            from: new Address($this->senderEmail, $this->mailData['ticket_reporter']),
            replyTo: [
                new Address($this->senderEmail, $this->mailData['ticket_reporter']),
            ],
            subject: 'New Ticket: ' . $this->mailData['ticket_title'],
        );
        // return new Envelope(
        //     subject: 'Ticket Mailer',
        // );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.mailer',
        );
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
