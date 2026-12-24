<?php

namespace App\Notifications;

use App\Models\Booking;
use App\Notifications\Concerns\DescribesBooking;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

/**
 * Emails the student that their booking request was received and is waiting for an admin decision.
 */
class BookingSubmitted extends Notification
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
            ->subject('We received your booking request')
            ->greeting('Hello '.$booking->requester_name.',')
            ->line('Your booking request for '.$this->facilityName($booking).' has been submitted.')
            ->line('It is NOT confirmed yet. An admin will approve or reject it by '.$this->formatMoment($booking->decisionDeadline()).'.')
            ->line('If no decision is made by then, the request expires and the time slot is released.');

        return $this->addBookingDetails($message, $booking)
            ->action('View My Bookings', route('bookings.index'))
            ->line('Thank you for using BOOKIFY.');
    }
}
