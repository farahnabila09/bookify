<?php

namespace App\Notifications;

use App\Models\Booking;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

/**
 * Emails the student when an admin approves or rejects their booking.
 */
class BookingStatusUpdated extends Notification
{
    use Queueable;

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
        $isApproved = $booking->status === 'approved';
        $facilityName = $booking->facility?->name ?? 'the facility';

        $message = (new MailMessage)
            ->subject($isApproved ? 'Your booking has been approved' : 'Your booking was not approved')
            ->greeting('Hello '.$booking->requester_name.',');

        if ($isApproved) {
            $message->line("Good news! Your booking for {$facilityName} has been approved.");

            if ($booking->key_collection) {
                $message->line('Collect the key: '.$booking->key_collection);
            }
        } else {
            $message->error()
                ->line("Sorry, your booking for {$facilityName} was not approved.");

            if ($booking->rejection_reason) {
                $message->line('Reason: '.$booking->rejection_reason.'.');
            }

            if ($booking->rejection_note) {
                $message->line('Note from the admin: '.$booking->rejection_note);
            }

            $message->line('You are welcome to submit a new booking for another date or facility.');
        }

        return $message
            ->line('Date: '.$booking->booking_date->format('d M Y'))
            ->line('Time: '.substr($booking->start_time, 0, 5).' – '.substr($booking->end_time, 0, 5))
            ->line('Location: '.($booking->facility?->location ?? 'Not available'))
            ->action('View My Bookings', route('bookings.index'))
            ->line('Thank you for using BOOKIFY.');
    }
}
