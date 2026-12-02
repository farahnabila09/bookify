<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\FacilityRequest;
use App\Models\Booking;
use App\Models\Facility;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class FacilityController extends Controller
{
    /**
     * List all facilities with how many bookings each has.
     */
    public function index(): View
    {
        $facilities = Facility::withCount([
            'bookings',
            'bookings as active_bookings_count' => fn ($query) => $query
                ->whereIn('status', ['pending', 'approved'])
                ->whereDate('booking_date', '>=', today()),
        ])->orderBy('name')->get();

        return view('admin.facilities.index', [
            'facilities' => $facilities,
            'active' => 'facilities',
        ]);
    }

    public function create(): View
    {
        return view('admin.facilities.form', [
            'facility' => new Facility(['is_available' => true]),
            'categories' => $this->categories(),
            'active' => 'facilities',
        ]);
    }

    public function store(FacilityRequest $request): RedirectResponse
    {
        $data = $this->facilityData($request);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('facilities', 'public');
        }

        $facility = Facility::create($data);

        return redirect()->route('admin.facilities.index')
            ->with('success', "Facility \"{$facility->name}\" has been added.");
    }

    public function edit(Facility $facility): View
    {
        return view('admin.facilities.form', [
            'facility' => $facility,
            'categories' => $this->categories(),
            'active' => 'facilities',
        ]);
    }

    public function update(FacilityRequest $request, Facility $facility): RedirectResponse
    {
        $data = $this->facilityData($request);

        if ($request->hasFile('image') || $request->boolean('remove_image')) {
            $this->deleteImage($facility);
            $data['image'] = $request->hasFile('image')
                ? $request->file('image')->store('facilities', 'public')
                : null;
        }

        $facility->update($data);

        return redirect()->route('admin.facilities.index')
            ->with('success', "Facility \"{$facility->name}\" has been updated.");
    }

    /**
     * Before deleting, list upcoming bookings and suggest a replacement room for each.
     */
    public function confirmDelete(Facility $facility): View
    {
        $bookings = $facility->activeUpcomingBookings();

        $suggestions = $bookings->mapWithKeys(fn (Booking $booking) => [
            $booking->id => $facility->alternativesFor($booking),
        ]);

        return view('admin.facilities.delete', [
            'facility' => $facility,
            'bookings' => $bookings,
            'suggestions' => $suggestions,
            'active' => 'facilities',
        ]);
    }

    /**
     * Move (or cancel) every upcoming booking as the admin chose, then delete the facility.
     */
    public function destroy(Request $request, Facility $facility): RedirectResponse
    {
        $bookings = $facility->activeUpcomingBookings();

        $request->validate([
            'reassign' => [$bookings->isEmpty() ? 'nullable' : 'required', 'array'],
            'reassign.*' => ['required', 'string'],
        ]);

        $moved = 0;
        $cancelled = 0;

        DB::transaction(function () use ($request, $facility, $bookings, &$moved, &$cancelled) {
            foreach ($bookings as $booking) {
                $choice = $request->input("reassign.{$booking->id}");

                if ($choice === null) {
                    throw ValidationException::withMessages([
                        "reassign.{$booking->id}" => 'Please choose what to do with every booking.',
                    ]);
                }

                if ($choice === 'cancel') {
                    $booking->update(['status' => 'rejected']);
                    $cancelled++;

                    continue;
                }

                $target = Facility::where('is_available', true)->whereKeyNot($facility->id)->find($choice);

                if (! $target || ! $target->isFreeAt($booking->booking_date->toDateString(), $booking->start_time, $booking->end_time)) {
                    throw ValidationException::withMessages([
                        "reassign.{$booking->id}" => "The room chosen for {$booking->requester_name}'s booking on {$booking->booking_date->format('d M Y')} is no longer free. Please choose another.",
                    ]);
                }

                $booking->update(['facility_id' => $target->id]);
                $moved++;
            }

            $facility->delete();
        });

        $message = "Facility \"{$facility->name}\" has been deleted.";

        if ($moved || $cancelled) {
            $message .= " {$moved} booking(s) moved to another room, {$cancelled} cancelled.";
        }

        return redirect()->route('admin.facilities.index')->with('success', $message);
    }

    /**
     * @return array<string, mixed>
     */
    private function facilityData(FacilityRequest $request): array
    {
        return [
            ...$request->safe()->only(['name', 'category', 'location', 'capacity', 'description']),
            'is_available' => $request->boolean('is_available'),
        ];
    }

    private function deleteImage(Facility $facility): void
    {
        if ($facility->image) {
            Storage::disk('public')->delete($facility->image);
        }
    }

    /**
     * Categories already in use, plus common ones, for the category suggestions list.
     *
     * @return array<int, string>
     */
    private function categories(): array
    {
        return Facility::withTrashed()->pluck('category')
            ->merge(['Lecture Room', 'Seminar Room', 'Meeting Room', 'Computer Lab', 'Sports Facility'])
            ->unique()->sort()->values()->all();
    }
}
