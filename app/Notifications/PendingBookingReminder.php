<?php

namespace App\Notifications;

use App\Models\Booking;
use App\Notifications\Concerns\DescribesBooking;
use Carbon\CarbonInterface;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

/**
 * Reminds admins about a booking request that is still pending (halfway, then urgent near the deadline).
 */
class PendingBookingReminder extends Notification
{
    use DescribesBooking, Queueable;

    public function __construct(public Booking $booking, public bool $urgent = false) {}

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        $booking = $this->booking;
        $deadline = $this->formatMoment($booking->decisionDeadline());

        $message = (new MailMessage)
            ->subject(($this->urgent ? 'URGENT: booking request expires at ' : 'Reminder: booking request waiting for review – decide by ').$booking->decisionDeadline()->format('g:i A, d M'))
            ->greeting('Hello Admin,');

        if ($this->urgent) {
            $message->error()
                ->line('This booking request is still pending and will expire at '.$deadline.' if no decision is made.');
        } else {
            $message->line('This booking request has been pending for '.$booking->created_at->diffForHumans(syntax: CarbonInterface::DIFF_ABSOLUTE, parts: 2).'. Please decide by '.$deadline.'.');
        }

        return $this->addBookingDetails($message, $booking)
            ->line('Requested by: '.$booking->requester_name.' ('.$booking->requester_email.')')
            ->action('Review booking requests', route('admin.bookings'));
    }
}
