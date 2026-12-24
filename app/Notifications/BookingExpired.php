<?php

namespace App\Notifications;

use App\Models\Booking;
use App\Notifications\Concerns\DescribesBooking;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

/**
 * Emails the student that their request expired because no admin decided in time.
 */
class BookingExpired extends Notification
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
            ->subject('Your booking request has expired')
            ->greeting('Hello '.$booking->requester_name.',')
            ->error()
            ->line('Your booking request for '.$this->facilityName($booking).' expired because it was not reviewed in time.')
            ->line('The booking is NOT confirmed and the time slot has been released.');

        return $this->addBookingDetails($message, $booking)
            ->line('You are welcome to submit a new request (at least '.Booking::MIN_NOTICE_HOURS.' hours before the start time).')
            ->action('Book a facility', route('home'));
    }
}
