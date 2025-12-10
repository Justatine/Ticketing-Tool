<?php

namespace App\Services;

use App\Mail\TicketMailer;
use App\Mail\TicketStatusUpdateMailer;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class EmailService
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }

    /**
     * Send a ticket email.
     *
     * @param $ticket
     * @param $sender - The user sending the email (reporter)
     * @param $receiver - The user receiving the email (assignee)
     * @return bool
     */
    public function send($ticket, $sender, $receiver): bool
    {
        try {
            $data = [
                "ticket_title" => $ticket->title,
                "ticket_number" => $ticket->id,
                "ticket_content" => $ticket->description,
                "ticket_reporter" => $sender->name,
                "sender_email" => $sender->email,
            ];

            Mail::to($receiver->email)
                ->send(new TicketMailer($data, $sender->email));

            return true;
        } catch (\Exception $e) {
            Log::error('Email sending failed: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Send a ticket status update email (replies to original thread).
     *
     * @param $ticket
     * @param $sender - The user sending the update
     * @param $receiver - The user receiving the update
     * @param $oldStatus - Previous status
     * @return bool
     */
    public function sendStatusUpdate($ticket, $sender, $receiver, $oldStatus): bool
    {
        try {
            $data = [
                "ticket_title" => $ticket->title,
                "ticket_number" => $ticket->id,
                "ticket_content" => $ticket->description,
                "old_status" => $oldStatus,
                "new_status" => $ticket->status,
                "updated_by" => $sender->name,
                "sender_email" => $sender->email,
            ];

            Mail::to($receiver->email)
                ->send(new TicketStatusUpdateMailer($data, $sender->email, $ticket->id));

            return true;
        } catch (\Exception $e) {
            Log::error('Status update email sending failed: ' . $e->getMessage());
            return false;
        }
    }
}
