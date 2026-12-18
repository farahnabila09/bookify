<?php

namespace App\Models;

use App\Enums\Campus;
use App\Enums\FacilitySetting;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;

class Facility extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'category',
        'location',
        'campus',
        'setting',
        'requires_booking',
        'is_featured',
        'opens_at',
        'closes_at',
        'capacity',
        'description',
        'image',
        'is_available',
    ];

    protected $attributes = [
        'campus' => 'KSAS',
        'requires_booking' => true,
        'is_featured' => false,
    ];

    protected function casts(): array
    {
        return [
            'capacity' => 'integer',
            'is_available' => 'boolean',
            'campus' => Campus::class,
            'setting' => FacilitySetting::class,
            'requires_booking' => 'boolean',
            'is_featured' => 'boolean',
        ];
    }

    /**
     * Most photos a facility can have in its slideshow: the main photo plus three extra ones.
     */
    public const MAX_PHOTOS = 4;

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    /**
     * Extra photos shown after the main photo in the card slideshow.
     */
    public function photos(): HasMany
    {
        return $this->hasMany(FacilityPhoto::class)->orderBy('sort_order')->orderBy('id');
    }

    /**
     * URLs of every photo, main photo first, for the slideshow.
     *
     * @return array<int, string>
     */
    public function galleryUrls(): array
    {
        return collect([$this->image_url])
            ->merge($this->photos->pluck('url'))
            ->filter()
            ->values()
            ->all();
    }

    /**
     * Only facilities that students book (not walk-in spaces).
     */
    #[Scope]
    protected function bookable(Builder $query): void
    {
        $query->where('requires_booking', true);
    }

    /**
     * Only walk-in spaces (no booking needed).
     */
    #[Scope]
    protected function walkIn(Builder $query): void
    {
        $query->where('requires_booking', false);
    }

    /**
     * A walk-in space (lounge, library…) that students use without booking.
     */
    public function isWalkIn(): bool
    {
        return ! $this->requires_booking;
    }

    /**
     * Opening hours for a walk-in space, e.g. "8:00 AM – 10:00 PM", or null when not set.
     */
    public function openingHours(): ?string
    {
        if (! $this->opens_at || ! $this->closes_at) {
            return null;
        }

        return Carbon::parse($this->opens_at)->format('g:i A').' – '.Carbon::parse($this->closes_at)->format('g:i A');
    }

    /**
     * Whether a walk-in space is open right now, or null when its hours are not set.
     */
    public function isOpenNow(): ?bool
    {
        if (! $this->opens_at || ! $this->closes_at) {
            return null;
        }

        return $this->isOpenAtMinute(self::minutesAfterMidnight(now()->format('H:i')));
    }

    /**
     * Whether the space opens and closes at the same time, which means it never closes.
     */
    public function isOpenAllDay(): bool
    {
        return $this->opens_at && $this->closes_at
            && substr($this->opens_at, 0, 5) === substr($this->closes_at, 0, 5);
    }

    /**
     * The parts of the day the space is open, as minutes after midnight.
     * Hours that run past midnight (e.g. 8:00 PM – 2:00 AM) are split into two parts,
     * and closing at 12:00 AM ends at minute 1440.
     *
     * @return array<int, array{0: int, 1: int}>
     */
    public function openPeriods(): array
    {
        if (! $this->opens_at || ! $this->closes_at) {
            return [];
        }

        if ($this->isOpenAllDay()) {
            return [[0, 1440]];
        }

        $opens = self::minutesAfterMidnight($this->opens_at);
        $closes = self::minutesAfterMidnight($this->closes_at);

        if ($closes > $opens) {
            return [[$opens, $closes]];
        }

        return array_values(array_filter(
            [[$opens, 1440], [0, $closes]],
            fn (array $period) => $period[1] > $period[0],
        ));
    }

    /**
     * Whether the space is open at a minute of the day (0–1439).
     */
    public function isOpenAtMinute(int $minute): bool
    {
        foreach ($this->openPeriods() as [$start, $end]) {
            if ($minute >= $start && $minute < $end) {
                return true;
            }
        }

        return false;
    }

    /**
     * Short opening hours for lists, e.g. "9 AM – 10 PM", "Open 24 hours", or null when not set.
     */
    public function shortHours(): ?string
    {
        if (! $this->opens_at || ! $this->closes_at) {
            return null;
        }

        if ($this->isOpenAllDay()) {
            return 'Open 24 hours';
        }

        return self::clockLabel(self::minutesAfterMidnight($this->opens_at), short: true)
            .' – '.self::clockLabel(self::minutesAfterMidnight($this->closes_at), short: true);
    }

    /**
     * Open/closed status of a walk-in space right now (Malaysia time).
     * "open_label" and "closed_label" let the page update the status without reloading.
     *
     * @return array{state: string, label: string, open_label: string, closed_label: string}
     */
    public function walkInStatus(): array
    {
        if (! $this->is_available) {
            return ['state' => 'closed', 'label' => 'Temporarily closed', 'open_label' => 'Temporarily closed', 'closed_label' => 'Temporarily closed'];
        }

        if (! $this->opens_at || ! $this->closes_at) {
            return ['state' => 'unknown', 'label' => 'Hours not listed', 'open_label' => 'Hours not listed', 'closed_label' => 'Hours not listed'];
        }

        $openLabel = $this->isOpenAllDay()
            ? 'Open 24 hours'
            : 'Open · until '.self::clockLabel(self::minutesAfterMidnight($this->closes_at));
        $closedLabel = 'Closed · opens '.self::clockLabel(self::minutesAfterMidnight($this->opens_at));
        $isOpen = $this->isOpenNow();

        return [
            'state' => $isOpen ? 'open' : 'closed',
            'label' => $isOpen ? $openLabel : $closedLabel,
            'open_label' => $openLabel,
            'closed_label' => $closedLabel,
        ];
    }

    /**
     * Minutes after midnight for a time such as "09:30" or "21:00:00".
     */
    public static function minutesAfterMidnight(string $time): int
    {
        [$hours, $minutes] = array_map('intval', explode(':', $time));

        return $hours * 60 + $minutes;
    }

    /**
     * A minute of the day as a clock time, e.g. 570 → "9:30 AM"; with short, 540 → "9 AM".
     * Minute 1440 (end of the day) is "12:00 AM".
     */
    public static function clockLabel(int $minutes, bool $short = false): string
    {
        $time = Carbon::today()->addMinutes($minutes % 1440);

        return $short && $time->minute === 0 ? $time->format('g A') : $time->format('g:i A');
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
     * best match first: same category, then same campus, then enough capacity, then closest capacity.
     * Walk-in spaces are never suggested because they cannot be booked.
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
            ->bookable()
            ->get()
            ->filter(fn (Facility $other) => $other->isFreeAt($date, $booking->start_time, $booking->end_time))
            ->sortBy([
                fn (Facility $a, Facility $b) => ($b->category === $this->category) <=> ($a->category === $this->category),
                fn (Facility $a, Facility $b) => ($b->campus === $this->campus) <=> ($a->campus === $this->campus),
                fn (Facility $a, Facility $b) => (($b->capacity ?? 0) >= $needed) <=> (($a->capacity ?? 0) >= $needed),
                fn (Facility $a, Facility $b) => abs(($a->capacity ?? 0) - $needed) <=> abs(($b->capacity ?? 0) - $needed),
            ])
            ->take($limit)
            ->values();
    }
}
