<?php

namespace App\Mail;


use App\Models\VacationUsage;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class VacationRequestCreated extends Mailable implements ShouldQueue

{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     */
    public VacationUsage $vacation;
    public function __construct(VacationUsage $vacation)
    {
        $this->vacation = $vacation;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'New Vacation Request Created from ' . $this->vacation->user->employee->full_name(),
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.vacation.created',
            with: ['vacation' => $this->vacation],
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
