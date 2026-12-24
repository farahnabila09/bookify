<?php

namespace App\Services;

use App\Models\Booking;

/**
 * Applies the 24-hour decision rule to pending booking requests:
 * reminds admins halfway and at 20/24 of the decision window, and expires
 * requests that reach their deadline (24 hours after submission, or the
 * booking start time if that is sooner).
 *
 * Every change is claimed with a conditional update, so a reminder or expiry
 * email is sent only once even if two runs overlap.
 */
class PendingBookingProcessor
{
    public function __construct(private BookingNotifier $notifier) {}

    /**
     * Expire overdue requests, then send any reminders that are due.
     *
     * @return array{expired: int, reminders: int, urgent_reminders: int}
     */
    public function run(): array
    {
        $expired = $this->expireOverdue();

        return ['expired' => $expired, ...$this->sendDueReminders()];
    }

    /**
     * Expire every pending request whose decision deadline has passed. Returns how many expired.
     */
    public function expireOverdue(): int
    {
        return Booking::pending()
            ->with(['facility', 'user'])
            ->get()
            ->filter(fn (Booking $booking) => $booking->isReviewOverdue())
            ->filter(fn (Booking $booking) => $this->expire($booking))
            ->count();
    }

    /**
     * Mark one pending request as expired and email the student.
     * Returns false if it was no longer pending (already decided, cancelled or expired).
     */
    public function expire(Booking $booking, bool $notifyStudent = true): bool
    {
        $claimed = Booking::whereKey($booking->id)
            ->where('status', 'pending')
            ->update([
                'status' => 'expired',
                'expired_at' => $booking->decisionDeadline(),
                'updated_at' => now(),
            ]);

        if ($claimed === 0) {
            return false;
        }

        $booking->refresh();

        if ($notifyStudent) {
            $this->notifier->expired($booking);
        }

        return true;
    }

    /**
     * Send the halfway and urgent admin reminders that are due, once per booking.
     *
     * @return array{reminders: int, urgent_reminders: int}
     */
    public function sendDueReminders(): array
    {
        $sent = ['reminders' => 0, 'urgent_reminders' => 0];

        $pending = Booking::pending()->with(['facility', 'user'])->get()
            ->reject(fn (Booking $booking) => $booking->isReviewOverdue());

        foreach ($pending as $booking) {
            if (now()->gte($booking->urgentReminderDueAt())) {
                if ($booking->urgent_reminder_sent_at === null && $this->claim($booking, 'urgent_reminder_sent_at')) {
                    $this->notifier->reminder($booking, urgent: true);
                    $sent['urgent_reminders']++;
                }

                continue;
            }

            if (now()->gte($booking->reminderDueAt())
                && $booking->reminder_sent_at === null
                && $this->claim($booking, 'reminder_sent_at')) {
                $this->notifier->reminder($booking, urgent: false);
                $sent['reminders']++;
            }
        }

        return $sent;
    }

    /**
     * Record that a reminder is being sent, unless another run already did.
     * The urgent reminder also fills in the halfway one, so a late halfway reminder is never sent after it.
     */
    private function claim(Booking $booking, string $column): bool
    {
        $values = [$column => now(), 'updated_at' => now()];

        if ($column === 'urgent_reminder_sent_at') {
            $values['reminder_sent_at'] = $booking->reminder_sent_at ?? now();
        }

        return Booking::whereKey($booking->id)
            ->where('status', 'pending')
            ->whereNull($column)
            ->update($values) === 1;
    }
}
