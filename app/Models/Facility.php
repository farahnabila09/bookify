<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

class Facility extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'category',
        'location',
        'capacity',
        'description',
        'image',
        'is_available',
    ];

    protected function casts(): array
    {
        return [
            'capacity' => 'integer',
            'is_available' => 'boolean',
        ];
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    /**
     * Public URL of the uploaded photo, or null when there is none.
     */
    protected function imageUrl(): Attribute
    {
        return Attribute::get(fn () => $this->image ? Storage::disk('public')->url($this->image) : null);
    }

    /**
     * Whether this facility is free (no pending or approved booking) for a time slot.
     */
    public function isFreeAt(string $date, string $startTime, string $endTime, ?int $ignoreBookingId = null): bool
    {
        return ! $this->bookings()
            ->when($ignoreBookingId, fn ($query) => $query->whereKeyNot($ignoreBookingId))
            ->whereDate('booking_date', $date)
            ->whereIn('status', ['pending', 'approved'])
            ->where('start_time', '<', $endTime)
            ->where('end_time', '>', $startTime)
            ->exists();
    }

    /**
     * Upcoming pending/approved bookings that must be moved or cancelled before deleting.
     *
     * @return Collection<int, Booking>
     */
    public function activeUpcomingBookings(): Collection
    {
        return $this->bookings()
            ->with('user')
            ->whereIn('status', ['pending', 'approved'])
            ->whereDate('booking_date', '>=', today())
            ->orderBy('booking_date')
            ->orderBy('start_time')
            ->get();
    }

    /**
     * Suggest other available facilities that are free at the booking's time,
     * best match first: same category, then enough capacity, then closest capacity.
     *
     * @return Collection<int, Facility>
     */
    public function alternativesFor(Booking $booking, int $limit = 3): Collection
    {
        $date = $booking->booking_date->toDateString();
        $needed = $this->capacity ?? 0;

        return static::query()
            ->whereKeyNot($this->id)
            ->where('is_available', true)
            ->get()
            ->filter(fn (Facility $other) => $other->isFreeAt($date, $booking->start_time, $booking->end_time))
            ->sortBy([
                fn (Facility $a, Facility $b) => ($b->category === $this->category) <=> ($a->category === $this->category),
                fn (Facility $a, Facility $b) => (($b->capacity ?? 0) >= $needed) <=> (($a->capacity ?? 0) >= $needed),
                fn (Facility $a, Facility $b) => abs(($a->capacity ?? 0) - $needed) <=> abs(($b->capacity ?? 0) - $needed),
            ])
            ->take($limit)
            ->values();
    }
}
