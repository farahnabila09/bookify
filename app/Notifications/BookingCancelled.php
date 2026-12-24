<?php

namespace App\Notifications;

use App\Models\Booking;
use App\Notifications\Concerns\DescribesBooking;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

/**
 * Confirms to the student that they cancelled their booking.
 */
class BookingCancelled extends Notification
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
            ->subject('Your booking has been cancelled')
            ->greeting('Hello '.$booking->requester_name.',')
            ->line('You cancelled your booking for '.$this->facilityName($booking).'. The time slot is now free for others.');

        $message = $this->addBookingDetails($message, $booking);

        if ($booking->cancellation_reason) {
            $message->line('Reason: '.$booking->cancellation_reason);
        }

        return $message
            ->action('View My Bookings', route('bookings.index'))
            ->line('Thank you for using BOOKIFY.');
    }
}
