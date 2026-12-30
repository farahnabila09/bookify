<?php

namespace App\Http\Requests;

use App\Enums\Campus;
use App\Enums\FacilitySetting;
use App\Models\Facility;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class FacilityRequest extends FormRequest
{
    /**
     * Only admins reach this request (the route uses the 'admin' middleware).
     */
    public function authorize(): bool
    {
        return $this->user()?->role === 'admin';
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $facility = $this->route('facility');

        return [
            'name' => [
                'required', 'string', 'max:255',
                // The same name may exist on both campuses (e.g. "Gelanggang Tenis 2")
                Rule::unique('facilities', 'name')
                    ->where('campus', $this->input('campus'))
                    ->whereNull('deleted_at')
                    ->ignore($facility?->id),
            ],
            'category' => ['required', 'string', 'max:100'],
            'location' => ['required', 'string', 'max:255'],
            'campus' => ['required', Rule::enum(Campus::class)],
            'setting' => ['nullable', Rule::enum(FacilitySetting::class)],
            'requires_booking' => ['required', 'boolean'],
            'opens_at' => ['nullable', 'required_if:requires_booking,0', 'date_format:H:i'],
            // The same opening and closing time means the space is open 24 hours
            'closes_at' => ['nullable', 'required_if:requires_booking,0', 'date_format:H:i'],
            // Booking hours are whole hours, e.g. 8 = 8:00 AM, 22 = 10:00 PM
            // Left out, the facility keeps its hours (8:00 AM – 6:00 PM for a new one)
            'booking_opens_hour' => ['nullable', 'integer', 'between:'.Facility::EARLIEST_OPENS_HOUR.','.(Facility::LATEST_CLOSES_HOUR - 1)],
            'booking_closes_hour' => ['nullable', 'integer', 'between:'.(Facility::EARLIEST_OPENS_HOUR + 1).','.Facility::LATEST_CLOSES_HOUR],
            'has_lunch_break' => ['nullable', 'boolean'],
            'is_featured' => ['nullable', 'boolean'],
            'capacity' => ['nullable', 'integer', 'min:1', 'max:10000'],
            'description' => ['nullable', 'string', 'max:2000'],
            'key_collection' => ['nullable', 'string', 'max:500'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'remove_image' => ['nullable', 'boolean'],
            'photos' => ['nullable', 'array', 'max:'.(Facility::MAX_PHOTOS - 1)],
            'photos.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'remove_photos' => ['nullable', 'array'],
            'remove_photos.*' => ['integer'],
            'is_available' => ['nullable', 'boolean'],
            // Closed every week: ISO day numbers, 1 = Monday … 7 = Sunday
            'closed_weekdays' => ['nullable', 'array'],
            'closed_weekdays.*' => ['integer', 'between:1,7'],
            // Holiday dates already in the list, and one the admin typed but did not add yet
            'holidays' => ['nullable', 'array', 'max:100'],
            'holidays.*.starts_on' => ['required', 'date_format:Y-m-d'],
            'holidays.*.ends_on' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:holidays.*.starts_on'],
            'holidays.*.reason' => ['nullable', 'string', 'max:100'],
            'new_holiday.starts_on' => ['nullable', 'required_with:new_holiday.ends_on,new_holiday.reason', 'date_format:Y-m-d'],
            'new_holiday.ends_on' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:new_holiday.starts_on'],
            'new_holiday.reason' => ['nullable', 'string', 'max:100'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.unique' => 'A facility with this name already exists on this campus.',
            'opens_at.required_if' => 'Please enter the opening time for a walk-in space.',
            'closes_at.required_if' => 'Please enter the closing time for a walk-in space.',
            'image.max' => 'The photo must be 2 MB or smaller.',
            'image.mimes' => 'The photo must be a JPG, PNG or WEBP file.',
            'photos.max' => 'You can add up to :max more photos.',
            'photos.*.image' => 'Each extra photo must be an image.',
            'photos.*.max' => 'Each extra photo must be 2 MB or smaller.',
            'photos.*.mimes' => 'Each extra photo must be a JPG, PNG or WEBP file.',
            'holidays.*.ends_on.after_or_equal' => 'A holiday cannot end before it starts.',
            'new_holiday.starts_on.required_with' => 'Please choose the first day of the holiday.',
            'new_holiday.ends_on.after_or_equal' => 'A holiday cannot end before it starts.',
        ];
    }

    /**
     * The holiday dates to save: the listed ones plus the one typed in the "add" row.
     * A holiday with no end date lasts one day.
     *
     * @return list<array{starts_on: string, ends_on: string, reason: string|null}>
     */
    public function holidayDates(): array
    {
        $holidays = $this->validated('holidays', []);
        $newHoliday = $this->validated('new_holiday', []);

        if (! empty($newHoliday['starts_on'])) {
            $holidays[] = $newHoliday;
        }

        return collect($holidays)
            ->map(fn (array $holiday) => [
                'starts_on' => $holiday['starts_on'],
                'ends_on' => ($holiday['ends_on'] ?? null) ?: $holiday['starts_on'],
                'reason' => filled($holiday['reason'] ?? null) ? trim($holiday['reason']) : null,
            ])
            ->unique(fn (array $holiday) => $holiday['starts_on'].'|'.$holiday['ends_on'])
            ->sortBy('starts_on')
            ->values()
            ->all();
    }

    /**
     * Booking hours to save: the ones in the form, else the facility's current ones.
     *
     * @return array{booking_opens_hour: int, booking_closes_hour: int, has_lunch_break: bool}
     */
    public function bookingHours(): array
    {
        $facility = $this->route('facility');

        return [
            'booking_opens_hour' => (int) ($this->validated('booking_opens_hour') ?? $facility?->booking_opens_hour ?? Facility::DEFAULT_OPENS_HOUR),
            'booking_closes_hour' => (int) ($this->validated('booking_closes_hour') ?? $facility?->booking_closes_hour ?? Facility::DEFAULT_CLOSES_HOUR),
            'has_lunch_break' => $this->has('has_lunch_break') ? $this->boolean('has_lunch_break') : ($facility?->has_lunch_break ?? true),
        ];
    }

    /**
     * A facility keeps at most three extra photos, counting the ones it already has.
     *
     * @return array<int, callable>
     */
    public function after(): array
    {
        return [
            function (Validator $validator): void {
                if ($validator->errors()->hasAny(['booking_opens_hour', 'booking_closes_hour']) || ! $this->boolean('requires_booking')) {
                    return;
                }

                $hours = $this->bookingHours();

                if ($hours['booking_closes_hour'] <= $hours['booking_opens_hour']) {
                    $validator->errors()->add('booking_closes_hour', 'The closing time must be after the opening time.');
                }
            },
            function (Validator $validator): void {
                $facility = $this->route('facility');
                $removing = collect($this->input('remove_photos', []))->map(fn ($id) => (int) $id);
                $kept = $facility ? $facility->photos()->whereNotIn('id', $removing)->count() : 0;
                $limit = Facility::MAX_PHOTOS - 1;

                if ($kept + count($this->file('photos', [])) > $limit) {
                    $validator->errors()->add('photos', "A facility can have up to {$limit} more photos. Remove some before adding new ones.");
                }
            },
        ];
    }
}
