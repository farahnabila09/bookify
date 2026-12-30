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
        'closed_weekdays',
        'booking_opens_hour',
        'booking_closes_hour',
        'has_lunch_break',
        'capacity',
        'description',
        'key_collection',
        'image',
        'is_available',
    ];

    protected $attributes = [
        'campus' => 'KSAS',
        'requires_booking' => true,
        'is_featured' => false,
        'booking_opens_hour' => self::DEFAULT_OPENS_HOUR,
        'booking_closes_hour' => self::DEFAULT_CLOSES_HOUR,
        'has_lunch_break' => true,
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
            'closed_weekdays' => 'array',
            'booking_opens_hour' => 'integer',
            'booking_closes_hour' => 'integer',
            'has_lunch_break' => 'boolean',
        ];
    }

    /**
     * Most photos a facility can have in its slideshow: the main photo plus three extra ones.
     */
    public const MAX_PHOTOS = 4;

    /** Booking hours a new facility starts with: 8:00 AM – 6:00 PM. */
    public const DEFAULT_OPENS_HOUR = 8;

    public const DEFAULT_CLOSES_HOUR = 18;

    /** Earliest opening and latest closing hour an admin can pick. */
    public const EARLIEST_OPENS_HOUR = 6;

    public const LATEST_CLOSES_HOUR = 23;

    /** The lunch break is 1:00 – 2:00 PM. */
    public const LUNCH_BREAK_HOUR = 13;

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    /**
     * Extra photos shown after the main photo in the card slideshow.
     */
    /**
     * Dates the facility is closed (public holidays, maintenance), earliest first.
     */
    public function holidays(): HasMany
    {
        return $this->hasMany(FacilityHoliday::class)->orderBy('starts_on');
    }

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
     * Whether no booking may use this hour (e.g. 13 for 1:00 – 2:00 PM) because of the lunch break.
     */
    public function isLunchBreakHour(int $hour): bool
    {
        return $this->has_lunch_break && $hour === self::LUNCH_BREAK_HOUR;
    }

    /**
     * Hours a booking can start at, e.g. [8, 9, 10, 11, 12, 14, 15, 16, 17].
     *
     * @return list<int>
     */
    public function bookingStartHours(): array
    {
        $hours = [];

        for ($hour = $this->booking_opens_hour; $hour < $this->booking_closes_hour; $hour++) {
            if (! $this->isLunchBreakHour($hour)) {
                $hours[] = $hour;
            }
        }

        return $hours;
    }

    /**
     * Times a booking can start at, e.g. ['08:00', '09:00', …].
     *
     * @return list<string>
     */
    public function bookingStartTimes(): array
    {
        return array_map(fn (int $hour) => sprintf('%02d:00', $hour), $this->bookingStartHours());
    }

    /**
     * Times a booking can end at: one hour after each start time.
     *
     * @return list<string>
     */
    public function bookingEndTimes(): array
    {
        return array_map(fn (int $hour) => sprintf('%02d:00', $hour + 1), $this->bookingStartHours());
    }

    /**
     * Booking hours for people, e.g. "8:00 AM – 6:00 PM · Lunch break 1:00 – 2:00 PM".
     */
    public function bookingHoursLabel(): string
    {
        $label = self::clockLabel($this->booking_opens_hour * 60).' – '.self::clockLabel($this->booking_closes_hour * 60);

        if ($this->has_lunch_break) {
            $label .= ' · '.__('Lunch break :from – :to', [
                'from' => self::clockLabel(self::LUNCH_BREAK_HOUR * 60),
                'to' => self::clockLabel((self::LUNCH_BREAK_HOUR + 1) * 60),
            ]);
        }

        return $label;
    }

    /**
     * Whether a booking from $startTime to $endTime ("09:00", "11:00") fits the booking hours:
     * whole hours, inside opening hours and not over the lunch break.
     */
    public function isWithinBookingHours(string $startTime, string $endTime): bool
    {
        if (! preg_match('/^\d{2}:00$/', substr($startTime, 0, 5)) || ! preg_match('/^\d{2}:00$/', substr($endTime, 0, 5))) {
            return false;
        }

        $startHour = (int) substr($startTime, 0, 2);
        $endHour = (int) substr($endTime, 0, 2);

        if ($startHour < $this->booking_opens_hour || $endHour > $this->booking_closes_hour || $endHour <= $startHour) {
            return false;
        }

        for ($hour = $startHour; $hour < $endHour; $hour++) {
            if ($this->isLunchBreakHour($hour)) {
                return false;
            }
        }

        return true;
    }

    /**
     * Whether students could book this facility on $date from $startTime to $endTime:
     * it is listed as available, not closed that day and the time fits its booking hours.
     * Other bookings are not checked here; see isFreeAt().
     */
    public function isOpenFor(string $date, string $startTime, string $endTime): bool
    {
        return $this->is_available
            && ! $this->isWalkIn()
            && $this->closureReasonOn($date) === null
            && $this->isWithinBookingHours($startTime, $endTime);
    }

    /**
     * Whether a walk-in space is open right now, or null when its hours are not set.
     */
    public function isOpenNow(): ?bool
    {
        if (! $this->opens_at || ! $this->closes_at) {
            return null;
        }

        if ($this->isClosedOn(today())) {
            return false;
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
            return __('Open 24 hours');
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
            return ['state' => 'closed', 'label' => __('Temporarily closed'), 'open_label' => __('Temporarily closed'), 'closed_label' => __('Temporarily closed')];
        }

        // Just "Closed today": the reason (holiday, weekly closed day) is on the facility page
        if ($this->isClosedOn(today())) {
            $label = __('Closed today');

            return ['state' => 'closed', 'label' => $label, 'open_label' => $label, 'closed_label' => $label];
        }

        if (! $this->opens_at || ! $this->closes_at) {
            return ['state' => 'unknown', 'label' => __('Hours not listed'), 'open_label' => __('Hours not listed'), 'closed_label' => __('Hours not listed')];
        }

        $openLabel = $this->isOpenAllDay()
            ? __('Open 24 hours')
            : __('Open · until :time', ['time' => self::clockLabel(self::minutesAfterMidnight($this->closes_at))]);
        $closedLabel = __('Closed · opens :time', ['time' => self::clockLabel(self::minutesAfterMidnight($this->opens_at))]);
        $isOpen = $this->isOpenNow();

        return [
            'state' => $isOpen ? 'open' : 'closed',
            'label' => $isOpen ? $openLabel : $closedLabel,
            'open_label' => $openLabel,
            'closed_label' => $closedLabel,
        ];
    }

    /**
     * Days of the week the facility is closed every week, as ISO numbers (1 = Monday … 7 = Sunday).
     *
     * @return list<int>
     */
    public function closedWeekdays(): array
    {
        $days = array_map('intval', $this->closed_weekdays ?? []);
        sort($days);

        return array_values(array_unique($days));
    }

    /**
     * Name of a day of the week in the current language, e.g. 5 → "Friday" (or "Jumaat").
     */
    public static function weekdayName(int $isoDay): string
    {
        return Carbon::now()->startOfWeek()->addDays($isoDay - 1)->translatedFormat('l');
    }

    /**
     * The weekly closed days in words, e.g. "Friday, Saturday", or null when it opens every day.
     */
    public function closedWeekdayNames(): ?string
    {
        $names = array_map(fn (int $day) => self::weekdayName($day), $this->closedWeekdays());

        return $names ? implode(', ', $names) : null;
    }

    /**
     * Why the facility is closed on a date: the holiday's reason, "Closed every Friday",
     * or null when it is open that day.
     */
    public function closureReasonOn(Carbon|string $date): ?string
    {
        $date = Carbon::parse($date)->startOfDay();

        $holiday = $this->holidays->first(fn (FacilityHoliday $holiday) => $holiday->covers($date));

        if ($holiday) {
            return $holiday->label();
        }

        if (in_array($date->dayOfWeekIso, $this->closedWeekdays(), true)) {
            return __('Closed every :day', ['day' => self::weekdayName($date->dayOfWeekIso)]);
        }

        return null;
    }

    /**
     * Whether the facility is closed all day on a date (weekly closed day or holiday).
     */
    public function isClosedOn(Carbon|string $date): bool
    {
        return $this->closureReasonOn($date) !== null;
    }

    /**
     * Holidays that have not ended yet, earliest first.
     *
     * @return Collection<int, FacilityHoliday>
     */
    public function upcomingHolidays(): Collection
    {
        $today = today()->toDateString();

        return $this->holidays
            ->filter(fn (FacilityHoliday $holiday) => $holiday->ends_on->toDateString() >= $today)
            ->values();
    }

    /**
     * Upcoming pending or approved bookings that fall on a closed day, for the admin's heads-up.
     *
     * @return Collection<int, Booking>
     */
    public function bookingsOnClosedDays(): Collection
    {
        return $this->bookings()
            ->whereIn('status', Booking::ACTIVE_STATUSES)
            ->whereDate('booking_date', '>=', today())
            ->orderBy('booking_date')
            ->get()
            ->filter(fn (Booking $booking) => $this->isClosedOn($booking->booking_date))
            ->values();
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
     * Suggest other available facilities that are open and free at the booking's time,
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
            ->filter(fn (Facility $other) => $other->isOpenFor($date, $booking->start_time, $booking->end_time)
                && $other->isFreeAt($date, $booking->start_time, $booking->end_time))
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
