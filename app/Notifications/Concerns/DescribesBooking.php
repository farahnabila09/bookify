<?php

namespace App\Notifications\Concerns;

use App\Models\Booking;
use Illuminate\Notifications\Messages\MailMessage;

/**
 * Shared booking details for the booking emails.
 */
trait DescribesBooking
{
    protected function facilityName(Booking $booking): string
    {
        return $booking->facility?->name ?? 'the facility';
    }

    protected function addBookingDetails(MailMessage $message, Booking $booking): MailMessage
    {
        return $message
            ->line('Facility: '.$this->facilityName($booking))
            ->line('Date: '.$booking->booking_date->format('l, d M Y'))
            ->line('Time: '.substr($booking->start_time, 0, 5).' – '.substr($booking->end_time, 0, 5))
            ->line('Location: '.($booking->facility?->location ?? 'Not available'));
    }

    protected function formatMoment(\DateTimeInterface $moment): string
    {
        return $moment->format('D, d M Y, g:i A');
    }
}
