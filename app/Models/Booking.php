<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

class Booking extends Model
{
    /**
     * Admins must decide within this many hours of submission (or before the booking starts, if sooner).
     */
    public const REVIEW_HOURS = 24;

    /**
     * Students must book at least this many hours before the start time.
     */
    public const MIN_NOTICE_HOURS = 12;

    /**
     * Share of the decision window after which admins get the first reminder (12 of 24 hours).
     */
    public const REMINDER_AT = 12 / 24;

    /**
     * Share of the decision window after which admins get the urgent reminder (20 of 24 hours).
     */
    public const URGENT_REMINDER_AT = 20 / 24;

    /**
     * Statuses that hold the time slot. Expired, cancelled and rejected requests free it.
     *
     * @var array<int, string>
     */
    /**
     * Quick reasons a student can pick when cancelling. "Other" requires details.
     *
     * @var list<string>
     */
    public const CANCELLATION_REASONS = [
        'My schedule changed',
        'The event was cancelled or postponed',
        'I booked the wrong date or time',
        'I found another venue',
        'Other',
    ];

    /**
     * Reasons an admin picks when rejecting. Shown to the student; "Other" requires a note.
     *
     * @var list<string>
     */
    public const REJECTION_REASONS = [
        'Facility needed for an official event',
        'Under maintenance',
        'Purpose not suitable for this facility',
        'Too many people for the capacity',
        'Other',
    ];

    public const ACTIVE_STATUSES = ['pending', 'approved'];

    /**
     * Saved as the cancellation reason when an admin deletes the facility,
     * so pages can tell it apart from a booking the student cancelled.
     */
    public const FACILITY_REMOVED_REASON = 'The facility is no longer available.';

    protected $fillable = [
        'user_id',
        'facility_id',
        'requester_name',
        'requester_email',
        'booking_date',
        'start_time',
        'end_time',
        'purpose',
        'status',
        'key_collection',
        'reminder_sent_at',
        'urgent_reminder_sent_at',
        'expired_at',
        'cancelled_at',
        'cancellation_reason',
        'rejection_reason',
        'rejection_note',
    ];

    protected function casts(): array
    {
        return [
            'booking_date' => 'date',
            'reminder_sent_at' => 'datetime',
            'urgent_reminder_sent_at' => 'datetime',
            'expired_at' => 'datetime',
            'cancelled_at' => 'datetime',
        ];
    }

    /**
     * Whether the booking was cancelled because an admin deleted the facility, not by the student.
     */
    public function wasCancelledForFacilityRemoval(): bool
    {
        return $this->status === 'cancelled' && $this->cancellation_reason === self::FACILITY_REMOVED_REASON;
    }

    public function facility(): BelongsTo
    {
        // Keep showing the facility name even after it has been deleted
        return $this->belongsTo(Facility::class)->withTrashed();
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Only requests still waiting for an admin decision.
     */
    #[Scope]
    protected function pending(Builder $query): void
    {
        $query->where('status', 'pending');
    }

    /**
     * When the booked time starts (booking date + start time, Malaysia time).
     */
    public function startsAt(): Carbon
    {
        return Carbon::parse($this->booking_date->toDateString().' '.$this->start_time);
    }

    /**
     * The moment an admin must decide by: 24 hours after submission,
     * or the booking start time if that comes first.
     */
    public function decisionDeadline(): Carbon
    {
        return $this->created_at->copy()->addHours(self::REVIEW_HOURS)->min($this->startsAt());
    }

    /**
     * Alias kept for older code: the decision deadline.
     */
    public function reviewDeadline(): Carbon
    {
        return $this->decisionDeadline();
    }

    /**
     * When the first admin reminder is due: halfway through the decision window.
     */
    public function reminderDueAt(): Carbon
    {
        return $this->pointInDecisionWindow(self::REMINDER_AT);
    }

    /**
     * When the urgent admin reminder is due: 20/24 of the way through the decision window.
     */
    public function urgentReminderDueAt(): Carbon
    {
        return $this->pointInDecisionWindow(self::URGENT_REMINDER_AT);
    }

    /**
     * Whether this pending request has passed its decision deadline and should expire.
     */
    public function isReviewOverdue(): bool
    {
        return $this->status === 'pending' && now()->gte($this->decisionDeadline());
    }

    /**
     * Whether this pending request is in the last part of its window (after the urgent reminder).
     */
    public function isReviewUrgent(): bool
    {
        return $this->status === 'pending'
            && ! $this->isReviewOverdue()
            && now()->gte($this->urgentReminderDueAt());
    }

    /**
     * Whether this pending request is past the halfway reminder but not yet urgent.
     */
    public function isReviewWarning(): bool
    {
        return $this->status === 'pending'
            && ! $this->isReviewUrgent()
            && ! $this->isReviewOverdue()
            && now()->gte($this->reminderDueAt());
    }

    /**
     * Whether the student can still cancel this booking: it is pending or approved and has not started.
     */
    public function isCancellable(): bool
    {
        return in_array($this->status, self::ACTIVE_STATUSES, true) && now()->lt($this->startsAt());
    }

    /**
     * The reference number printed on the booking proof slip, e.g. BKF-000123.
     */
    public function reference(): string
    {
        return 'BKF-'.str_pad((string) $this->id, 6, '0', STR_PAD_LEFT);
    }

    /**
     * Whether the student can print a proof slip: only approved bookings have one.
     */
    public function hasProofSlip(): bool
    {
        return $this->status === 'approved';
    }

    /**
     * A moment part of the way between submission and the decision deadline.
     */
    private function pointInDecisionWindow(float $fraction): Carbon
    {
        $windowSeconds = $this->created_at->diffInSeconds($this->decisionDeadline(), absolute: true);

        return $this->created_at->copy()->addSeconds((int) round($windowSeconds * $fraction));
    }
}
