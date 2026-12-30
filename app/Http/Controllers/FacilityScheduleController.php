<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Facility;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class FacilityScheduleController extends Controller
{
    /** Hours a slot can start at; 13:00 is the lunch break. */
    public const FIRST_HOUR = 8;

    public const LAST_HOUR = 17;

    public const BREAK_HOUR = 13;

    /** How many days the pop-up shows at a time. */
    public const DAYS_SHOWN = 2;

    /**
     * Two days of hourly slots for the "View schedule" pop-up on the booking form,
     * starting today. Students see only whether a slot is taken, never who took it.
     */
    public function __invoke(Request $request, Facility $facility): JsonResponse
    {
        abort_if($facility->isWalkIn(), 404);

        $validated = $request->validate([
            'from' => ['nullable', 'date_format:Y-m-d'],
        ]);

        $today = today();
        $firstDay = Carbon::parse($validated['from'] ?? $today);

        if ($firstDay->lt($today)) {
            $firstDay = $today->copy();
        }

        $lastDay = $firstDay->copy()->addDays(self::DAYS_SHOWN - 1);

        $bookings = $facility->bookings()
            ->whereIn('status', Booking::ACTIVE_STATUSES)
            ->whereDate('booking_date', '>=', $firstDay->toDateString())
            ->whereDate('booking_date', '<=', $lastDay->toDateString())
            ->get(['user_id', 'booking_date', 'start_time', 'end_time', 'status']);

        $facility->load('holidays');
        $earliestStart = now()->addHours(Booking::MIN_NOTICE_HOURS);
        $userId = $request->user()->id;
        $days = [];

        for ($date = $firstDay->copy(); $date->lte($lastDay); $date->addDay()) {
            $closedReason = $facility->closureReasonOn($date);
            $dayBookings = $bookings->filter(fn (Booking $booking) => $booking->booking_date->isSameDay($date));
            $slots = [];

            for ($hour = self::FIRST_HOUR; $hour <= self::LAST_HOUR; $hour++) {
                $start = sprintf('%02d:00', $hour);
                $end = sprintf('%02d:00', $hour + 1);
                $taken = $dayBookings->first(
                    fn (Booking $booking) => substr($booking->start_time, 0, 5) < $end && substr($booking->end_time, 0, 5) > $start
                );

                $slots[] = [
                    'start' => $start,
                    'end' => $end,
                    'state' => match (true) {
                        $closedReason !== null => 'closed',
                        $hour === self::BREAK_HOUR => 'break',
                        $taken !== null && $taken->user_id === $userId => 'mine',
                        $taken !== null => $taken->status,
                        Carbon::parse($date->toDateString().' '.$start)->lt($earliestStart) => 'past',
                        default => 'free',
                    },
                ];
            }

            $days[] = [
                'date' => $date->toDateString(),
                'weekday' => match (true) {
                    $date->isToday() => __('Today').' · '.$date->translatedFormat('D'),
                    $date->isTomorrow() => __('Tomorrow').' · '.$date->translatedFormat('D'),
                    default => $date->translatedFormat('D'),
                },
                'label' => $date->translatedFormat('j M'),
                'closed' => $closedReason,
                'slots' => $slots,
            ];
        }

        return response()->json([
            'from' => $firstDay->toDateString(),
            'label' => $firstDay->translatedFormat('j M').' – '.$lastDay->translatedFormat('j M Y'),
            'previous' => $firstDay->gt($today) ? $firstDay->copy()->subDays(self::DAYS_SHOWN)->max($today)->toDateString() : null,
            'next' => $firstDay->copy()->addDays(self::DAYS_SHOWN)->toDateString(),
            'days' => $days,
        ]);
    }
}
