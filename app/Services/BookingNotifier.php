<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\Facility;
use App\Models\User;
use App\Notifications\BookingCancelled;
use App\Notifications\BookingCancelledFacilityRemoved;
use App\Notifications\BookingExpired;
use App\Notifications\BookingStatusUpdated;
use App\Notifications\BookingSubmitted;
use App\Notifications\NewBookingRequest;
use App\Notifications\PendingBookingReminder;
use App\Notifications\StudentCancelledBooking;
use Illuminate\Notifications\Notification as BaseNotification;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Notification;
use Throwable;

/**
 * Sends the booking emails. A mail problem (e.g. wrong Gmail app password) never undoes
 * a booking action: failures are logged and reported back as false instead of thrown.
 */
class BookingNotifier
{
    /**
     * Student: request received. Admins: new request to review.
     */
    public function submitted(Booking $booking): bool
    {
        $studentNotified = $this->toStudent($booking, new BookingSubmitted($booking));
        $adminsNotified = $this->toAdmins(new NewBookingRequest($booking));

        return $studentNotified && $adminsNotified;
    }

    /**
     * Student: the admin approved or rejected the request.
     */
    public function decided(Booking $booking): bool
    {
        return $this->toStudent($booking, new BookingStatusUpdated($booking));
    }

    /**
     * Student: the request expired without a decision.
     */
    public function expired(Booking $booking): bool
    {
        return $this->toStudent($booking, new BookingExpired($booking));
    }

    /**
     * Student: confirmation that they cancelled the booking. Admins: the booking was cancelled, with the reason.
     */
    public function cancelled(Booking $booking): bool
    {
        $studentNotified = $this->toStudent($booking, new BookingCancelled($booking));
        $adminsNotified = $this->toAdmins(new StudentCancelledBooking($booking));

        return $studentNotified && $adminsNotified;
    }

    /**
     * Student: the booking was cancelled because the admin deleted the facility, with rooms they could book instead.
     *
     * @param  Collection<int, Facility>  $suggestions
     */
    public function facilityRemoved(Booking $booking, Collection $suggestions): bool
    {
        return $this->toStudent($booking, new BookingCancelledFacilityRemoved($booking, $suggestions));
    }

    /**
     * Admins: a request is still pending (halfway reminder, or urgent near the deadline).
     */
    public function reminder(Booking $booking, bool $urgent): bool
    {
        return $this->toAdmins(new PendingBookingReminder($booking, $urgent));
    }

    private function toStudent(Booking $booking, BaseNotification $notification): bool
    {
        try {
            if ($booking->user) {
                $booking->user->notify($notification);
            } else {
                Notification::route('mail', $booking->requester_email)->notify($notification);
            }
        } catch (Throwable $exception) {
            report($exception);

            return false;
        }

        return true;
    }

    private function toAdmins(BaseNotification $notification): bool
    {
        $admins = User::where('role', 'admin')->get();

        if ($admins->isEmpty()) {
            return true;
        }

        try {
            Notification::send($admins, $notification);
        } catch (Throwable $exception) {
            report($exception);

            return false;
        }

        return true;
    }
}
