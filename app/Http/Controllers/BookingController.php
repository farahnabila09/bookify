<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Facility;
use App\Services\BookingNotifier;
use App\Services\PendingBookingProcessor;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class BookingController extends Controller
{
    public function __construct(
        private BookingNotifier $notifier,
        private PendingBookingProcessor $pendingBookings,
    ) {}

    /**
     * The student's own bookings, newest first.
     */
    public function index(Request $request): View
    {
        // Safety net in case the scheduler is not running: show the real status
        $this->pendingBookings->expireOverdue();

        $bookings = $request->user()
            ->bookings()
            ->with('facility')
            ->latest()
            ->get();

        return view('bookings.index', compact('bookings'));
    }

    /**
     * The printable proof slip of one of the student's approved bookings.
     */
    public function proof(Booking $booking): View
    {
        Gate::authorize('viewProof', $booking);

        abort_unless($booking->hasProofSlip(), 404);

        $booking->load('facility');

        return view('bookings.proof', compact('booking'));
    }

    public function create(Request $request, Facility $facility): View
    {
        // Walk-in spaces (lounge, library…) are used without booking
        abort_if($facility->isWalkIn(), 404);

        // Links in emails (e.g. "Book this room") can fill in the date and time; anything invalid is ignored
        $date = (string) $request->query('date', '');
        $prefill = [
            'booking_date' => preg_match('/^\d{4}-\d{2}-\d{2}$/', $date) && strtotime($date) !== false ? $date : null,
            'start_time' => in_array($request->query('start'), $facility->bookingStartTimes(), true) ? $request->query('start') : null,
            'end_time' => in_array($request->query('end'), $facility->bookingEndTimes(), true) ? $request->query('end') : null,
        ];

        return view('bookings.create', compact('facility', 'prefill'));
    }

    public function store(Request $request, Facility $facility): RedirectResponse
    {
        abort_if($facility->isWalkIn(), 404);

        $validated = $request->validate([
            'booking_date' => 'required|date|after_or_equal:today',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
            'purpose' => 'required|string|max:1000',
        ]);

        if (! $facility->is_available) {
            return back()
                ->withErrors([
                    'facility' => __('This facility is currently unavailable.'),
                ])
                ->withInput();
        }

        // Times must be whole hours inside the facility's booking hours, and not over lunch
        if (! $facility->isWithinBookingHours($validated['start_time'], $validated['end_time'])) {
            return back()
                ->withErrors([
                    'start_time' => __('Please choose a time within the booking hours: :hours.', ['hours' => $facility->bookingHoursLabel()]),
                ])
                ->withInput();
        }

        // Weekly closed days and holidays set by the admin cannot be booked
        if ($reason = $facility->closureReasonOn($validated['booking_date'])) {
            return back()
                ->withErrors([
                    'booking_date' => __('This facility is closed on this date (:reason). Please choose another date.', ['reason' => $reason]),
                ])
                ->withInput();
        }

        // Admins need time to decide, so last-minute requests are not accepted
        $startsAt = Carbon::parse($validated['booking_date'].' '.$validated['start_time']);

        if ($startsAt->lt(now()->addHours(Booking::MIN_NOTICE_HOURS))) {
            return back()
                ->withErrors([
                    'start_time' => __('Bookings must be made at least :hours hours before the start time.', ['hours' => Booking::MIN_NOTICE_HOURS]),
                ])
                ->withInput();
        }

        // One booking per student at a time, across all facilities
        $clash = $request->user()->bookingOverlapping($validated['booking_date'], $validated['start_time'], $validated['end_time']);

        if ($clash) {
            $clashDetails = $this->clashDetails($request, $clash, $facility, $validated);

            return back()
                ->with('booking_clash', $clashDetails)
                ->withErrors([
                    'booking_clash' => __('You already have a booking at this time: :facility, :date, :time. You can only have one booking at a time.', Arr::only($clashDetails, ['facility', 'date', 'time'])),
                ])
                ->withInput();
        }

        // Lock the facility while checking and saving, so two students who press
        // Submit at the same moment cannot both get the same time
        $booking = DB::transaction(function () use ($request, $facility, $validated): ?Booking {
            Facility::whereKey($facility->id)->lockForUpdate()->first();

            if (! $facility->isFreeAt($validated['booking_date'], $validated['start_time'], $validated['end_time'])) {
                return null;
            }

            return $request->user()->bookings()->create([
                ...$validated,
                'requester_name' => $request->user()->name,
                'requester_email' => $request->user()->email,
                'facility_id' => $facility->id,
                'status' => 'pending',
            ]);
        });

        if (! $booking) {
            return back()
                ->withErrors([
                    'start_time' => __('This facility already has a booking during the selected time. Please choose another time.'),
                ])
                ->withInput();
        }

        $this->notifier->submitted($booking->load('facility', 'user'));

        // Shown as a pop-up on the homepage
        return redirect()
            ->route('home')
            ->with('booking_submitted', $booking->decisionDeadline()->translatedFormat('D, d M Y, g:i A'));
    }

    /**
     * What the "Time clash" pop-up on the booking form shows: both bookings on a
     * small timeline (positions in % of its width), the overlap and the next free time.
     *
     * @param  array{booking_date: string, start_time: string, end_time: string}  $validated
     * @return array{facility: string, date: string, time: string, status: string, new_facility: string, new_time: string, existing: array{left: float, width: float}, requested: array{left: float, width: float}, overlap: array{left: float, width: float}, ticks: list<array{label: string, left: float}>, free_from: string}
     */
    private function clashDetails(Request $request, Booking $clash, Facility $facility, array $validated): array
    {
        $day = $validated['booking_date'];
        $existingStart = Carbon::parse($day.' '.$clash->start_time);
        $existingEnd = Carbon::parse($day.' '.$clash->end_time);
        $requestedStart = Carbon::parse($day.' '.$validated['start_time']);
        $requestedEnd = Carbon::parse($day.' '.$validated['end_time']);

        // One spare hour on each side, on whole hours
        $windowStart = $existingStart->min($requestedStart)->copy()->startOfHour()->subHour();
        $windowEnd = $existingEnd->max($requestedEnd)->copy()->subSecond()->startOfHour()->addHours(2);
        $windowMinutes = max(60, $windowStart->diffInMinutes($windowEnd));

        $position = fn (Carbon $from, Carbon $to): array => [
            'left' => round($windowStart->diffInMinutes($from) / $windowMinutes * 100, 2),
            'width' => round($from->diffInMinutes($to) / $windowMinutes * 100, 2),
        ];

        $tickEvery = (int) ceil($windowMinutes / 60 / 4);
        $ticks = [];

        for ($tick = $windowStart->copy(); $tick->lte($windowEnd); $tick->addHours($tickEvery)) {
            $ticks[] = [
                'label' => $tick->format('g A'),
                'left' => round($windowStart->diffInMinutes($tick) / $windowMinutes * 100, 2),
            ];
        }

        // Earliest time after the clash when the student has no other booking of the same length
        $length = $requestedStart->diffInMinutes($requestedEnd);
        $freeFrom = $existingEnd->copy();

        for ($attempt = 0; $attempt < 10; $attempt++) {
            $next = $request->user()->bookingOverlapping($day, $freeFrom->format('H:i'), $freeFrom->copy()->addMinutes($length)->format('H:i'));

            if (! $next) {
                break;
            }

            $freeFrom = Carbon::parse($day.' '.$next->end_time);
        }

        return [
            'facility' => $clash->facility?->name ?? __('Facility'),
            'date' => $clash->booking_date->translatedFormat('D, d M Y'),
            'time' => $existingStart->format('g:i A').' – '.$existingEnd->format('g:i A'),
            'status' => __(ucfirst($clash->status)),
            'new_facility' => $facility->name,
            'new_time' => $requestedStart->format('g:i A').' – '.$requestedEnd->format('g:i A'),
            'existing' => $position($existingStart, $existingEnd),
            'requested' => $position($requestedStart, $requestedEnd),
            'overlap' => $position($existingStart->max($requestedStart), $existingEnd->min($requestedEnd)),
            'ticks' => $ticks,
            'free_from' => $freeFrom->format('g:i A'),
        ];
    }

    /**
     * Cancel the student's own pending or approved booking before it starts.
     * The record is kept with status "cancelled" and the time slot is released.
     */
    public function cancel(Request $request, Booking $booking): RedirectResponse
    {
        Gate::authorize('cancel', $booking);

        if (! $booking->isCancellable()) {
            return redirect()->route('bookings.index')->withErrors([
                'cancel' => match (true) {
                    $booking->status === 'cancelled' => __('This booking has already been cancelled.'),
                    ! in_array($booking->status, Booking::ACTIVE_STATUSES, true) => __('Only pending or approved bookings can be cancelled.'),
                    default => __('This booking has already started, so it can no longer be cancelled.'),
                },
            ]);
        }

        $validated = $request->validateWithBag('cancel', [
            'reason' => ['required', 'string', Rule::in(Booking::CANCELLATION_REASONS)],
            'details' => ['nullable', 'required_if:reason,Other', 'string', 'max:500'],
        ], [
            'reason.required' => __('Please choose a reason for cancelling.'),
            'details.required_if' => __('Please tell us the reason for cancelling.'),
        ]);

        $details = trim($validated['details'] ?? '');
        $reason = match (true) {
            $validated['reason'] === 'Other' => $details,
            $details !== '' => $validated['reason'].' – '.$details,
            default => $validated['reason'],
        };

        $cancelled = Booking::whereKey($booking->id)
            ->whereIn('status', Booking::ACTIVE_STATUSES)
            ->update([
                'status' => 'cancelled',
                'cancelled_at' => now(),
                'cancellation_reason' => $reason,
                'updated_at' => now(),
            ]);

        if ($cancelled === 0) {
            return redirect()->route('bookings.index')->withErrors([
                'cancel' => __('This booking can no longer be cancelled.'),
            ]);
        }

        $booking->refresh()->load('facility', 'user');
        $this->notifier->cancelled($booking);

        return redirect()->route('bookings.index')
            ->with('success', __('Your booking for :facility has been cancelled. The time slot is now free for others.', ['facility' => $booking->facility?->name ?? __('the facility')]));
    }

    public function adminIndex(): View
    {
        // Safety net in case the scheduler is not running: expire overdue requests first
        $this->pendingBookings->expireOverdue();

        $bookings = Booking::with('facility')->latest()->get();

        // Pending requests first, nearest decision deadline first; then the rest, newest first
        $bookings = $bookings->where('status', 'pending')
            ->sortBy(fn (Booking $booking) => $booking->decisionDeadline()->getTimestamp())
            ->concat($bookings->where('status', '!=', 'pending'))
            ->values();

        return view('admin.bookings', [
            'bookings' => $bookings,
        ]);
    }

    public function updateStatus(Request $request, Booking $booking): RedirectResponse
    {
        $validated = $request->validate([
            'status' => 'required|in:approved,rejected',
            'rejection_reason' => ['required_if:status,rejected', 'nullable', 'string', Rule::in(Booking::REJECTION_REASONS)],
            'rejection_note' => ['required_if:rejection_reason,Other', 'nullable', 'string', 'max:500'],
            'key_collection' => ['nullable', 'string', 'max:500'],
        ], [
            'rejection_reason.required_if' => 'Please choose why this booking is rejected.',
            'rejection_reason.in' => 'Please choose one of the listed reasons.',
            'rejection_note.required_if' => 'Please write a note to the student when the reason is "Other".',
            'rejection_note.max' => 'The note to the student may not be longer than 500 characters.',
            'key_collection.max' => 'Where to collect the key may not be longer than 500 characters.',
        ]);

        // A request that reached its deadline expires now, even if the scheduler has not run yet
        if ($booking->isReviewOverdue()) {
            $this->pendingBookings->expire($booking->load('facility', 'user'));
        }

        if ($booking->status !== 'pending') {
            return back()->withErrors([
                'status' => match ($booking->status) {
                    'expired' => 'This request expired at '.$booking->expired_at?->format('g:i A, d M Y').' because no decision was made in time. It can no longer be approved or rejected.',
                    'cancelled' => 'The student cancelled this booking, so it can no longer be approved or rejected.',
                    default => 'This booking has already been processed and cannot be changed.',
                },
            ]);
        }

        if ($validated['status'] === 'approved') {
            $conflict = Booking::where('facility_id', $booking->facility_id)
                ->whereKeyNot($booking->id)
                ->whereDate('booking_date', $booking->booking_date)
                ->where('status', 'approved')
                ->where('start_time', '<', $booking->end_time)
                ->where('end_time', '>', $booking->start_time)
                ->exists();

            if ($conflict) {
                return back()->withErrors([
                    'status' => 'Cannot approve: this time overlaps with another approved booking for the same facility.',
                ]);
            }
        }

        $decided = Booking::whereKey($booking->id)
            ->where('status', 'pending')
            ->update([
                'status' => $validated['status'],
                'rejection_reason' => $validated['status'] === 'rejected' ? $validated['rejection_reason'] : null,
                'rejection_note' => $validated['status'] === 'rejected' ? (trim((string) ($validated['rejection_note'] ?? '')) ?: null) : null,
                'key_collection' => $validated['status'] === 'approved' ? (trim((string) ($validated['key_collection'] ?? '')) ?: null) : null,
                'updated_at' => now(),
            ]);

        if ($decided === 0) {
            return back()->withErrors([
                'status' => 'This booking was changed by someone else. Please check its status again.',
            ]);
        }

        $emailSent = $this->notifier->decided($booking->refresh());

        return redirect()->route('admin.bookings')
            ->with('success', $emailSent
                ? 'Booking status updated successfully. The student has been notified by email.'
                : 'Booking status updated successfully, but the notification email could not be sent. Please check the mail settings.');
    }
}
