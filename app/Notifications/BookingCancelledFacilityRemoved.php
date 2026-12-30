<?php

namespace App\Notifications;

use App\Models\Booking;
use App\Models\Facility;
use App\Notifications\Concerns\DescribesBooking;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Collection;

/**
 * Tells the student their booking was cancelled because the admin removed the facility,
 * and lists rooms that are free at the same time. Booking one is up to the student.
 */
class BookingCancelledFacilityRemoved extends Notification
{
    use DescribesBooking, Queueable;

    /**
     * @param  Collection<int, Facility>  $suggestions
     */
    public function __construct(public Booking $booking, public Collection $suggestions) {}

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
            ->subject('Your booking was cancelled: facility no longer available')
            ->greeting('Hello '.$booking->requester_name.',')
            ->line('We are sorry. '.$this->facilityName($booking).' is no longer available, so your booking has been cancelled.')
            ->line('Reference: '.$booking->reference());

        $message = $this->addBookingDetails($message, $booking)
            ->line('Purpose: '.$booking->purpose);

        if ($this->suggestions->isEmpty()) {
            $message->line('No other room is free at this time. Please choose another time or facility on BOOKIFY.');
        } else {
            $message->line('These rooms are free at the same time. Booking one is up to you:');

            foreach ($this->suggestions as $facility) {
                $details = collect([
                    $facility->category,
                    $facility->capacity ? $facility->capacity.' people' : null,
                    $facility->campus?->label(),
                ])->filter()->implode(' · ');

                $link = route('bookings.create', [
                    'facility' => $facility,
                    'date' => $booking->booking_date->toDateString(),
                    'start' => substr($booking->start_time, 0, 5),
                    'end' => substr($booking->end_time, 0, 5),
                ]);

                $message->line('**'.$facility->name.'** ('.$details.') · ['.'Book this room'.']('.$link.')');
            }

            $message->line('The rooms are free now, but someone else may book them first.');
        }

        return $message
            ->action('Browse all facilities', route('home'))
            ->line('Thank you for using BOOKIFY.');
    }
}
