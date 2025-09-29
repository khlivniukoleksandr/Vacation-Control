<?php

namespace App\Mail;

use App\Models\WorkSchedule;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Collection;

class ScheduleUpdatedMail extends Mailable
{
    use Queueable, SerializesModels;

    public WorkSchedule $schedule;
    public Collection $weeklySchedules;

    /**
     * Create a new message instance.
     */
    public function __construct(WorkSchedule $schedule, Collection $weeklySchedules)
    {
        $this->schedule = $schedule;
        $this->weeklySchedules = $weeklySchedules;

    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Your work schedule has been updated',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.schedule.updated',
            with: [
            'employee' => $this->schedule->employee,
            'date' => $this->schedule->date,
            'start' => $this->schedule->start_time,
            'end' => $this->schedule->end_time,
            'hours' => $this->schedule->total_hours,
            'weeklySchedules' => $this->weeklySchedules,
        ],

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
