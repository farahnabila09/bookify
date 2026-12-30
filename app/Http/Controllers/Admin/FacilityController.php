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
            'facility' => new Facility(['is_available' => true, 'requires_booking' => true, 'campus' => 'KSAS']),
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

        $this->addPhotos($request, $facility);
        $this->saveHolidays($request, $facility);

        return redirect()->route('admin.facilities.index')
            ->with('success', "Facility \"{$facility->name}\" has been added.".$this->closedDayWarning($facility));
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

        $this->removePhotos($request, $facility);
        $this->addPhotos($request, $facility);
        $this->saveHolidays($request, $facility);

        return redirect()->route('admin.facilities.index')
            ->with('success', "Facility \"{$facility->name}\" has been updated.".$this->closedDayWarning($facility));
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

                $target = Facility::where('is_available', true)->bookable()->whereKeyNot($facility->id)->find($choice);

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
        $requiresBooking = $request->boolean('requires_booking');

        return [
            ...$request->safe()->only(['name', 'category', 'location', 'campus', 'capacity', 'description', 'key_collection']),
            'setting' => $request->validated('setting') ?: null,
            'is_available' => $request->boolean('is_available'),
            'requires_booking' => $requiresBooking,
            // Only walk-in spaces are featured on the Walk-in Spaces page
            'is_featured' => ! $requiresBooking && $request->boolean('is_featured'),
            // Opening hours only apply to walk-in spaces
            'opens_at' => $requiresBooking ? null : $request->validated('opens_at'),
            'closes_at' => $requiresBooking ? null : $request->validated('closes_at'),
            // Booking hours only apply to facilities that need a booking
            ...($requiresBooking ? $request->bookingHours() : []),
            'closed_weekdays' => collect($request->validated('closed_weekdays', []))
                ->map(fn ($day) => (int) $day)->unique()->sort()->values()->all() ?: null,
        ];
    }

    /**
     * Replace the facility's holiday dates with the ones in the form.
     */
    private function saveHolidays(FacilityRequest $request, Facility $facility): void
    {
        DB::transaction(function () use ($request, $facility): void {
            $facility->holidays()->delete();
            $facility->holidays()->createMany($request->holidayDates());
        });

        $facility->unsetRelation('holidays');
    }

    /**
     * A note for the admin when upcoming bookings fall on a closed day.
     * Those bookings are not cancelled automatically, so no booking record is lost.
     */
    private function closedDayWarning(Facility $facility): string
    {
        $bookings = $facility->bookingsOnClosedDays();

        if ($bookings->isEmpty()) {
            return '';
        }

        $dates = $bookings->map(fn (Booking $booking) => $booking->booking_date->format('j M Y'))->unique()->take(3)->implode(', ');

        return " Heads-up: {$bookings->count()} upcoming booking(s) fall on a closed day ({$dates}). They were not cancelled: please check them in the Admin Dashboard.";
    }

    /**
     * Save the extra slideshow photos after the ones the facility already has.
     */
    private function addPhotos(FacilityRequest $request, Facility $facility): void
    {
        $nextOrder = (int) $facility->photos()->max('sort_order');

        foreach ($request->file('photos', []) as $photo) {
            $facility->photos()->create([
                'path' => $photo->store('facilities', 'public'),
                'sort_order' => ++$nextOrder,
            ]);
        }
    }

    /**
     * Delete the extra photos the admin ticked, along with their files.
     */
    private function removePhotos(FacilityRequest $request, Facility $facility): void
    {
        $photos = $facility->photos()->whereIn('id', $request->validated('remove_photos', []))->get();

        foreach ($photos as $photo) {
            Storage::disk('public')->delete($photo->path);
            $photo->delete();
        }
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
            ->merge(['Lecture Room', 'Seminar Room', 'Meeting Room', 'Computer Lab', 'Sports Facility', 'Study Space', 'Library'])
            ->unique()->sort()->values()->all();
    }
}
