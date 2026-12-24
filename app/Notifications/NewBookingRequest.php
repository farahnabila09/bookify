<?php

namespace App\Notifications;

use App\Models\Booking;
use App\Notifications\Concerns\DescribesBooking;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

/**
 * Tells admins that a student submitted a new booking request.
 */
class NewBookingRequest extends Notification
{
    use DescribesBooking, Queueable;

    public function __construct(public Booking $booking) {}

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

        $message = (new MailMessage)
            ->subject('New booking request: '.$this->facilityName($booking))
            ->greeting('Hello Admin,')
            ->line($booking->requester_name.' ('.$booking->requester_email.') has requested a booking.')
            ->line('Please approve or reject it by '.$this->formatMoment($booking->decisionDeadline()).', otherwise it expires automatically.');

        return $this->addBookingDetails($message, $booking)
            ->line('Purpose: '.$booking->purpose)
            ->action('Review booking requests', route('admin.bookings'));
    }
}
