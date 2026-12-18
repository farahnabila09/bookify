<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Facility;
use App\Notifications\BookingStatusUpdated;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Notification;
use Throwable;

class BookingController extends Controller
{
    public function index(Request $request)
    {
        $bookings = $request->user()
            ->bookings()
            ->with('facility')
            ->latest()
            ->get();

        return view('bookings.index', compact('bookings'));
    }

    public function create(Facility $facility)
    {
        // Walk-in spaces (lounge, library…) are used without booking
        abort_if($facility->isWalkIn(), 404);

        return view('bookings.create', compact('facility'));
    }

    public function store(Request $request, Facility $facility)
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

        if (! $facility->isFreeAt($validated['booking_date'], $validated['start_time'], $validated['end_time'])) {
            return back()
                ->withErrors([
                    'start_time' => 'This facility already has a booking during the selected time. Please choose another time.',
                ])
                ->withInput();
        }

        $request->user()->bookings()->create([
            ...$validated,
            'requester_name' => $request->user()->name,
            'requester_email' => $request->user()->email,
            'facility_id' => $facility->id,
            'status' => 'pending',
        ]);

        // Shown as a pop-up on the homepage
        return redirect()
            ->route('home')
            ->with('booking_submitted', true);
    }

    public function adminIndex()
    {
        // Pending bookings first, oldest first (closest to the 24-hour deadline);
        // then processed bookings, newest first.
        $bookings = Booking::with('facility')
            ->orderByRaw("case when status = 'pending' then 0 else 1 end")
            ->orderByRaw("case when status = 'pending' then created_at end asc")
            ->latest()
            ->get();

        return view('admin.bookings', [
            'bookings' => $bookings,
            'facilityUsage' => $this->facilityUsage(),
        ]);
    }

    /**
     * Bookings per facility (pending + approved), most used first, for the dashboard chart.
     *
     * @return Collection<int, array{name: string, total: int, approved: int, pending: int, students: int, deleted: bool}>
     */
    private function facilityUsage(): Collection
    {
        $studentsPerFacility = Booking::whereIn('status', ['pending', 'approved'])
            ->groupBy('facility_id')
            ->selectRaw('facility_id, count(distinct user_id) as students')
            ->pluck('students', 'facility_id');

        return Facility::withTrashed()
            ->withCount([
                'bookings as approved_count' => fn ($query) => $query->where('status', 'approved'),
                'bookings as pending_count' => fn ($query) => $query->where('status', 'pending'),
            ])
            ->get()
            ->map(fn (Facility $facility) => [
                'name' => $facility->name,
                'total' => $facility->approved_count + $facility->pending_count,
                'approved' => $facility->approved_count,
                'pending' => $facility->pending_count,
                'students' => (int) ($studentsPerFacility[$facility->id] ?? 0),
                'deleted' => $facility->trashed(),
            ])
            // Deleted rooms only appear if they were actually used
            ->reject(fn (array $row) => $row['deleted'] && $row['total'] === 0)
            ->sortBy([['total', 'desc'], ['name', 'asc']])
            ->values();
    }

    public function updateStatus(Request $request, Booking $booking)
    {
        $validated = $request->validate([
            'status' => 'required|in:approved,rejected',
        ]);

        if ($booking->status !== 'pending') {
            return back()->withErrors([
                'status' => 'This booking has already been processed and cannot be changed.',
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

        $booking->update([
            'status' => $validated['status'],
        ]);

        $emailSent = $this->notifyStudent($booking);

        return redirect()->route('admin.bookings')
            ->with('success', $emailSent
                ? 'Booking status updated successfully. The student has been notified by email.'
                : 'Booking status updated successfully, but the notification email could not be sent. Please check the mail settings.');
    }

    /**
     * Email the student about the admin's decision.
     *
     * A mail problem (e.g. wrong Gmail app password) must not undo the decision,
     * so failures are logged and reported back instead of thrown.
     */
    private function notifyStudent(Booking $booking): bool
    {
        try {
            if ($booking->user) {
                $booking->user->notify(new BookingStatusUpdated($booking));
            } else {
                Notification::route('mail', $booking->requester_email)
                    ->notify(new BookingStatusUpdated($booking));
            }
        } catch (Throwable $exception) {
            report($exception);

            return false;
        }

        return true;
    }
}
