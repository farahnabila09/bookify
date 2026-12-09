<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

class Booking extends Model
{
    /**
     * Admins promise students a decision within this many hours of submitting.
     */
    public const REVIEW_HOURS = 24;

    /**
     * A pending booking is flagged as urgent when this many hours (or fewer) are left to review it.
     */
    public const URGENT_REVIEW_HOURS = 6;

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
    ];

    protected function casts(): array
    {
        return [
            'booking_date' => 'date',
        ];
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
     * The time by which the admin should approve or reject this booking.
     */
    public function reviewDeadline(): Carbon
    {
        return $this->created_at->copy()->addHours(self::REVIEW_HOURS);
    }

    /**
     * Whether this pending booking has passed its 24-hour review deadline.
     */
    public function isReviewOverdue(): bool
    {
        return $this->status === 'pending' && $this->reviewDeadline()->isPast();
    }

    /**
     * Whether this pending booking is close to (but not past) its review deadline.
     */
    public function isReviewUrgent(): bool
    {
        return $this->status === 'pending'
            && ! $this->isReviewOverdue()
            && now()->diffInHours($this->reviewDeadline()) <= self::URGENT_REVIEW_HOURS;
    }
}
