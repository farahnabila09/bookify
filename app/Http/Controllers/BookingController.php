<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Facility;
use App\Services\BookingNotifier;
use App\Services\PendingBookingProcessor;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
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

    public function create(Facility $facility): View
    {
        // Walk-in spaces (lounge, library…) are used without booking
        abort_if($facility->isWalkIn(), 404);

        return view('bookings.create', compact('facility'));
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
                    'facility' => 'This facility is currently unavailable.',
                ])
                ->withInput();
        }

        // Admins need time to decide, so last-minute requests are not accepted
        $startsAt = Carbon::parse($validated['booking_date'].' '.$validated['start_time']);

        if ($startsAt->lt(now()->addHours(Booking::MIN_NOTICE_HOURS))) {
            return back()
                ->withErrors([
                    'start_time' => 'Bookings must be made at least '.Booking::MIN_NOTICE_HOURS.' hours before the start time.',
                ])
                ->withInput();
        }

        if (! $facility->isFreeAt($validated['booking_date'], $validated['start_time'], $validated['end_time'])) {
            return back()
                ->withErrors([
                    'start_time' => 'This facility already has a booking during the selected time. Please choose another time.',
                ])
                ->withInput();
        }

        $booking = $request->user()->bookings()->create([
            ...$validated,
            'requester_name' => $request->user()->name,
            'requester_email' => $request->user()->email,
            'facility_id' => $facility->id,
            'status' => 'pending',
        ]);

        $this->notifier->submitted($booking->load('facility', 'user'));

        // Shown as a pop-up on the homepage
        return redirect()
            ->route('home')
            ->with('booking_submitted', $booking->decisionDeadline()->format('D, d M Y, g:i A'));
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
                    $booking->status === 'cancelled' => 'This booking has already been cancelled.',
                    ! in_array($booking->status, Booking::ACTIVE_STATUSES, true) => 'Only pending or approved bookings can be cancelled.',
                    default => 'This booking has already started, so it can no longer be cancelled.',
                },
            ]);
        }

        $validated = $request->validateWithBag('cancel', [
            'reason' => ['required', 'string', Rule::in(Booking::CANCELLATION_REASONS)],
            'details' => ['nullable', 'required_if:reason,Other', 'string', 'max:500'],
        ], [
            'reason.required' => 'Please choose a reason for cancelling.',
            'details.required_if' => 'Please tell us the reason for cancelling.',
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
                'cancel' => 'This booking can no longer be cancelled.',
            ]);
        }

        $booking->refresh()->load('facility', 'user');
        $this->notifier->cancelled($booking);

        return redirect()->route('bookings.index')
            ->with('success', 'Your booking for '.($booking->facility?->name ?? 'the facility').' has been cancelled. The time slot is now free for others.');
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
            ->update(['status' => $validated['status'], 'updated_at' => now()]);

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
