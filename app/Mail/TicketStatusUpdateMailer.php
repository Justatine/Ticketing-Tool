<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class TicketStatusUpdateMailer extends Mailable
{
    use Queueable, SerializesModels;

    public $mailData;
    public $senderEmail;
    public $ticketId;

    public function __construct($mailData, $senderEmail, $ticketId)
    {
        $this->mailData = $mailData;
        $this->senderEmail = $senderEmail;
        $this->ticketId = $ticketId;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            from: new Address($this->senderEmail, $this->mailData['updated_by']),
            replyTo: [
                new Address($this->senderEmail, $this->mailData['updated_by']),
            ],
            subject: 'Re: Ticket #' . $this->mailData['ticket_number'] . ': ' . $this->mailData['ticket_title'],
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.status-update',
        );
    }

    public function attachments(): array
    {
        return [];
    }

    public function build()
    {
        $messageId = 'ticket-' . $this->ticketId . '-update-' . time() . '@' . parse_url(config('app.url'), PHP_URL_HOST);
        $inReplyTo = 'ticket-' . $this->ticketId . '@' . parse_url(config('app.url'), PHP_URL_HOST);

        return $this->withSymfonyMessage(function ($message) use ($messageId, $inReplyTo) {
            $headers = $message->getHeaders();
            $headers->addIdHeader('Message-ID', $messageId);
            $headers->addIdHeader('In-Reply-To', $inReplyTo);
            $headers->addIdHeader('References', $inReplyTo);
        });
    }
}
