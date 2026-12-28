<?php

namespace App\Policies;

use App\Models\Booking;
use App\Models\User;

class BookingPolicy
{
    /**
     * Only the student who made the booking may cancel it.
     * Whether it can still be cancelled (status, start time) is checked by the controller.
     */
    public function cancel(User $user, Booking $booking): bool
    {
        return $booking->user_id !== null && $user->id === $booking->user_id;
    }

    /**
     * Only the student who made the booking may open its proof slip.
     * Whether a slip exists (approved status) is checked by the controller.
     */
    public function viewProof(User $user, Booking $booking): bool
    {
        return $booking->user_id !== null && $user->id === $booking->user_id;
    }
}
