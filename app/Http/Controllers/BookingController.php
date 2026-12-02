<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Facility;
use Illuminate\Http\Request;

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
        return view('bookings.create', compact('facility'));
    }

    public function store(Request $request, Facility $facility)
    {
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

        $overlap = Booking::where('facility_id', $facility->id)
            ->whereDate('booking_date', $validated['booking_date'])
            ->whereIn('status', ['pending', 'approved'])
            ->where('start_time', '<', $validated['end_time'])
            ->where('end_time', '>', $validated['start_time'])
            ->exists();

        if ($overlap) {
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

        return redirect()
            ->route('home')
            ->with('success', 'Booking request submitted successfully!');

    }

    public function adminIndex()
    {
        $bookings = Booking::with('facility')->latest()->get();

        return view('admin.bookings', compact('bookings'));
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

        return redirect()->route('admin.bookings')
            ->with('success', 'Booking status updated successfully.');
    }
}
