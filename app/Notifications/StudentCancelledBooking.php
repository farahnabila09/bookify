<?php

namespace App\Notifications;

use App\Models\Booking;
use App\Notifications\Concerns\DescribesBooking;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

/**
 * Tells admins that a student cancelled their booking, with the reason given.
 */
class StudentCancelledBooking extends Notification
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
            ->subject('Booking cancelled by student: '.$this->facilityName($booking))
            ->greeting('Hello Admin,')
            ->line($booking->requester_name.' ('.$booking->requester_email.') cancelled their booking on '.$this->formatMoment($booking->cancelled_at ?? now()).'.')
            ->line('The time slot has been released and no action is needed.');

        return $this->addBookingDetails($message, $booking)
            ->line('Reason: '.($booking->cancellation_reason ?: 'Not given'))
            ->action('View booking requests', route('admin.bookings'));
    }
}
