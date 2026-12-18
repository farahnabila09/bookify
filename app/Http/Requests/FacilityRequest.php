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
            'is_featured' => ['nullable', 'boolean'],
            'capacity' => ['nullable', 'integer', 'min:1', 'max:10000'],
            'description' => ['nullable', 'string', 'max:2000'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'remove_image' => ['nullable', 'boolean'],
            'photos' => ['nullable', 'array', 'max:'.(Facility::MAX_PHOTOS - 1)],
            'photos.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'remove_photos' => ['nullable', 'array'],
            'remove_photos.*' => ['integer'],
            'is_available' => ['nullable', 'boolean'],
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
