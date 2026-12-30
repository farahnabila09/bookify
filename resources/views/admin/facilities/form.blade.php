@extends('layouts.app')

@php($editing = $facility->exists)

@section('title', $editing ? 'Edit Facility' : 'Add Facility')

@section('styles')
    .form-grid { display: grid; grid-template-columns: 1fr 340px; gap: 24px; align-items: start; }
    .two-col { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }

    .field textarea, .field select {
        width: 100%;
        padding: 12px 14px;
        border: 1px solid #d7deea;
        border-radius: 10px;
        font: inherit;
        font-size: 15px;
        color: var(--ink);
        background: #fff;
    }

    .field textarea { min-height: 120px; resize: vertical; line-height: 1.5; }
    .field textarea:focus { outline: none; border-color: var(--primary); box-shadow: 0 0 0 4px rgba(23, 63, 120, .12); }

    .preview {
        width: 100%;
        aspect-ratio: 4 / 3;
        border-radius: 12px;
        border: 2px dashed #d7deea;
        background: var(--bg) center / cover no-repeat;
        display: grid;
        place-items: center;
        color: var(--muted);
        font-size: 14px;
        text-align: center;
        margin-bottom: 14px;
        overflow: hidden;
    }

    .preview.has-image { border-style: solid; color: transparent; }

    .file-input { width: 100%; font: inherit; font-size: 14px; }

    .extra-photos { border-top: 1px solid var(--line); margin-top: 20px; padding-top: 18px; }
    .extra-photos h3 { font-size: 16px; color: var(--primary); margin-bottom: 4px; }
    .extra-photos .hint { margin-bottom: 14px; }
    .extra-grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 10px; margin-bottom: 12px; }
    .extra-grid:empty { display: none; }
    .extra-item { display: flex; flex-direction: column; gap: 6px; font-size: 12px; color: var(--muted); cursor: pointer; }
    .extra-item img, .extra-grid > img { width: 100%; aspect-ratio: 4 / 3; object-fit: cover; border-radius: 8px; border: 1px solid var(--line); }
    .extra-item span { display: flex; align-items: center; gap: 5px; }
    .extra-item.is-removed img { opacity: .35; }

    .new-photo { position: relative; margin: 0; }
    .new-photo img { width: 100%; aspect-ratio: 4 / 3; object-fit: cover; border-radius: 8px; border: 1px solid var(--line); display: block; }
    .new-photo figcaption { font-size: 11px; color: var(--muted); margin-top: 4px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
    .new-photo button {
        position: absolute;
        top: 6px;
        right: 6px;
        min-height: 30px;
        padding: 0 10px;
        border: 0;
        border-radius: 999px;
        background: rgba(20, 34, 59, .85);
        color: #ffffff;
        font: inherit;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
    }
    .new-photo button:hover { background: var(--red); }

    .photo-picker { display: flex; flex-wrap: wrap; align-items: center; gap: 10px; margin-bottom: 8px; }
    .photo-picker input[type="file"] { position: absolute; width: 1px; height: 1px; opacity: 0; pointer-events: none; }
    .photo-picker .btn[aria-disabled="true"] { opacity: .5; cursor: not-allowed; }
    .photo-status { font-size: 13px; color: var(--muted); }
    .photo-error { color: var(--red); font-size: 13px; margin: 4px 0 10px; }
    .photo-error:empty { display: none; }

    .toggle { display: flex; align-items: center; gap: 10px; font-weight: 600; cursor: pointer; }
    .toggle input { width: 18px; height: 18px; accent-color: var(--primary); }

    .form-actions { display: flex; gap: 12px; margin-top: 8px; }

    .mode-choice { border: none; padding: 0; }
    .mode-choice legend { font-weight: 600; margin-bottom: 8px; }
    .field .mode-option {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        padding: 12px 14px;
        border: 1px solid #d7deea;
        border-radius: 10px;
        margin-bottom: 8px;
        cursor: pointer;
        font-size: 14px;
        line-height: 1.5;
        font-weight: 400;
        color: var(--muted);
    }
    .mode-option strong { display: block; color: var(--ink); }
    .mode-option input { margin-top: 4px; width: 18px; height: 18px; accent-color: var(--primary); }
    .mode-option:has(input:checked) { border-color: var(--primary); background: #f3f7fd; }
    .hours { background: #e1f5e9; border-radius: 10px; padding: 14px 14px 0; margin-bottom: 16px; }
    .hours[hidden] { display: none; }
    .booking-hours { background: #fffbea; border: 1.5px solid #f5c542; border-radius: 10px; padding: 14px 14px 4px; margin-bottom: 16px; }
    .booking-hours[hidden] { display: none; }
    .booking-hours h3 { font-size: 15px; color: var(--primary); margin-bottom: 2px; }
    .booking-hours .note { color: var(--muted); font-size: 12px; margin-top: 4px; }
    .booking-hours > .note { margin: 0 0 12px; }
    .booking-hours .hours-preview { font-weight: 600; color: #14532d; }
    .booking-hours .hours-preview.is-wrong { color: #b3261e; }
    .key-field[hidden] { display: none; }

    /* CLOSED DAYS & HOLIDAYS */
    .closures { border: 1px solid var(--line); border-radius: 12px; padding: 18px; margin-bottom: 18px; }
    .closures h3 { font-size: 17px; color: var(--primary); margin-bottom: 2px; }
    .closures .note { color: var(--muted); font-size: 12px; margin-top: 4px; }
    .closures fieldset { border: none; padding: 0; margin: 16px 0 0; }
    .closures legend { font-weight: 600; font-size: 14px; margin-bottom: 2px; }
    .weekday-grid { display: grid; grid-template-columns: repeat(7, minmax(0, 1fr)); gap: 8px; margin-top: 10px; }
    .field .weekday {
        display: flex; align-items: center; justify-content: center; gap: 6px;
        min-height: 44px; border: 1px solid #d7deea; border-radius: 10px;
        font-size: 14px; font-weight: 600; color: var(--ink); cursor: pointer; margin: 0;
    }
    .weekday input { width: 16px; height: 16px; accent-color: var(--red); }
    .weekday:has(input:checked) { border-color: var(--red); background: #fff2f2; color: #9f1f1f; }
    .holiday-block { border-top: 1px solid var(--line); margin-top: 18px; padding-top: 16px; }
    .holiday-list { list-style: none; border: 1px solid var(--line); border-radius: 10px; margin-top: 10px; overflow: hidden; }
    .holiday-list:empty { display: none; }
    .holiday-list li {
        display: grid; grid-template-columns: minmax(0, 190px) minmax(0, 1fr) auto;
        gap: 10px; align-items: center; padding: 10px 14px; border-bottom: 1px solid var(--line); font-size: 14px;
    }
    .holiday-list li:last-child { border-bottom: none; }
    .holiday-list strong { color: var(--primary-dark); }
    .holiday-list .past { color: var(--muted); font-weight: 400; font-size: 12px; }
    .holiday-remove {
        min-height: 34px; padding: 0 12px; border: 1px solid #f3c2c2; background: #fff; color: var(--red);
        border-radius: 8px; font: inherit; font-size: 13px; font-weight: 600; cursor: pointer;
    }
    .holiday-remove:hover { background: #fff0f0; border-color: var(--red); }
    .holiday-add {
        display: grid; grid-template-columns: 150px 150px minmax(0, 1fr) auto; gap: 10px; align-items: end;
        background: var(--bg); border-radius: 10px; padding: 12px 14px; margin-top: 10px;
    }
    .holiday-add .field { margin: 0; }
    .holiday-add label { font-size: 13px; }
    .holiday-add .btn { min-height: 44px; white-space: nowrap; }
    .holiday-error { color: var(--red); font-size: 13px; margin-top: 6px; }
    .holiday-error:empty { display: none; }

    @media (max-width: 900px) {
        .form-grid, .two-col { grid-template-columns: 1fr; }
        .weekday-grid { grid-template-columns: repeat(4, minmax(0, 1fr)); }
        .holiday-add { grid-template-columns: 1fr 1fr; }
        .holiday-add .btn { grid-column: 1 / -1; }
        .holiday-list li { grid-template-columns: minmax(0, 1fr) auto; }
        .holiday-list li span:not(.past) { grid-column: 1; }
    }
@endsection

@section('content')
    <header class="page-hero">
        <span class="label">Admin · Facility Management</span>
        <h1>{{ $editing ? 'Edit '.$facility->name : 'Add a new facility' }}</h1>
        <p>{{ $editing ? 'Update the details or photo of this facility.' : 'Fill in the details below. Students will see this facility on the Explore page.' }}</p>
    </header>

    <main class="page">
        @if ($errors->any())
            <div class="alert error">
                @foreach ($errors->all() as $error)
                    <p><x-icon name="alert" /> {{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form method="POST"
              action="{{ $editing ? route('admin.facilities.update', $facility) : route('admin.facilities.store') }}"
              enctype="multipart/form-data">
            @csrf
            @if ($editing)
                @method('PUT')
            @endif

            <div class="form-grid">
                <section class="card">
                    <h2>Facility details</h2>
                    <p class="hint">Fields marked * are required.</p>

                    <div class="field">
                        <label for="name">Facility name *</label>
                        <input id="name" type="text" name="name" value="{{ old('name', $facility->name) }}"
                               maxlength="255" required placeholder="e.g. Bilik Seminar C"
                               @class(['invalid' => $errors->has('name')])>
                    </div>

                    <div class="two-col">
                        <div class="field">
                            <label for="category">Category *</label>
                            <input id="category" type="text" name="category" list="category-options"
                                   value="{{ old('category', $facility->category) }}" maxlength="100" required
                                   placeholder="Choose or type a category"
                                   @class(['invalid' => $errors->has('category')])>
                            <datalist id="category-options">
                                @foreach ($categories as $category)
                                    <option value="{{ $category }}">
                                @endforeach
                            </datalist>
                        </div>

                        <div class="field">
                            <label for="capacity">Capacity (people)</label>
                            <input id="capacity" type="number" name="capacity" min="1" max="10000"
                                   value="{{ old('capacity', $facility->capacity) }}" placeholder="e.g. 40"
                                   @class(['invalid' => $errors->has('capacity')])>
                        </div>
                    </div>

                    <div class="field">
                        <label for="location">Location *</label>
                        <input id="location" type="text" name="location" value="{{ old('location', $facility->location) }}"
                               maxlength="255" required placeholder="e.g. Kampus Sultan Azlan Shah, Blok A"
                               @class(['invalid' => $errors->has('location')])>
                    </div>

                    <div class="two-col">
                        <div class="field">
                            <label for="campus">Campus *</label>
                            <select id="campus" name="campus" required @class(['invalid' => $errors->has('campus')])>
                                @foreach (\App\Enums\Campus::cases() as $campus)
                                    <option value="{{ $campus->value }}" @selected(old('campus', $facility->campus?->value) === $campus->value)>
                                        {{ $campus->value }} – {{ $campus->fullName() }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="field">
                            <label for="setting">Indoor or outdoor</label>
                            <select id="setting" name="setting" @class(['invalid' => $errors->has('setting')])>
                                <option value="">Not specified</option>
                                @foreach (\App\Enums\FacilitySetting::cases() as $setting)
                                    <option value="{{ $setting->value }}" @selected(old('setting', $facility->setting?->value) === $setting->value)>
                                        {{ $setting->label() }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    @php($requiresBooking = (bool) old('requires_booking', $facility->requires_booking ?? true))

                    <fieldset class="field mode-choice">
                        <legend>How do students use it? *</legend>

                        <label class="mode-option">
                            <input type="radio" name="requires_booking" value="1" @checked($requiresBooking)>
                            <span>
                                <strong>Booking required</strong>
                                Students submit a request and an admin approves it within 24 hours.
                            </span>
                        </label>

                        <label class="mode-option">
                            <input type="radio" name="requires_booking" value="0" @checked(! $requiresBooking)>
                            <span>
                                <strong>Walk-in (no booking)</strong>
                                Students just come during opening hours, e.g. lounge or library.
                            </span>
                        </label>
                    </fieldset>

                    @php($opensHour = (int) old('booking_opens_hour', $facility->booking_opens_hour ?? \App\Models\Facility::DEFAULT_OPENS_HOUR))
                    @php($closesHour = (int) old('booking_closes_hour', $facility->booking_closes_hour ?? \App\Models\Facility::DEFAULT_CLOSES_HOUR))
                    @php($hasLunchBreak = (bool) old('has_lunch_break', $facility->has_lunch_break ?? true))

                    <section class="booking-hours" id="bookingHours" aria-labelledby="bookingHoursTitle" @if (! $requiresBooking) hidden @endif>
                        <h3 id="bookingHoursTitle">Booking hours</h3>
                        <p class="note">Students can only book between these times. The booking form and "View schedule" follow them.</p>

                        <div class="two-col">
                            <div class="field">
                                <label for="booking_opens_hour">Opens at *</label>
                                <select id="booking_opens_hour" name="booking_opens_hour" @class(['invalid' => $errors->has('booking_opens_hour')])>
                                    @for ($hour = \App\Models\Facility::EARLIEST_OPENS_HOUR; $hour < \App\Models\Facility::LATEST_CLOSES_HOUR; $hour++)
                                        <option value="{{ $hour }}" @selected($opensHour === $hour)>{{ \App\Models\Facility::clockLabel($hour * 60) }}</option>
                                    @endfor
                                </select>
                                @error('booking_opens_hour')<p class="error">{{ $message }}</p>@enderror
                            </div>

                            <div class="field">
                                <label for="booking_closes_hour">Closes at *</label>
                                <select id="booking_closes_hour" name="booking_closes_hour" @class(['invalid' => $errors->has('booking_closes_hour')])>
                                    @for ($hour = \App\Models\Facility::EARLIEST_OPENS_HOUR + 1; $hour <= \App\Models\Facility::LATEST_CLOSES_HOUR; $hour++)
                                        <option value="{{ $hour }}" @selected($closesHour === $hour)>{{ \App\Models\Facility::clockLabel($hour * 60) }}</option>
                                    @endfor
                                </select>
                                @error('booking_closes_hour')<p class="error">{{ $message }}</p>@enderror
                            </div>
                        </div>

                        <div class="field">
                            <input type="hidden" name="has_lunch_break" value="0">
                            <label class="toggle">
                                <input type="checkbox" id="has_lunch_break" name="has_lunch_break" value="1" @checked($hasLunchBreak)>
                                Lunch break 1:00 – 2:00 PM (no bookings)
                            </label>
                            <p class="note hours-preview" id="bookingHoursPreview" aria-live="polite"></p>
                        </div>
                    </section>

                    <div class="two-col hours" id="openingHours" @if ($requiresBooking) hidden @endif>
                        <div class="field">
                            <label for="opens_at">Opens at *</label>
                            <input id="opens_at" type="time" name="opens_at"
                                   value="{{ old('opens_at', $facility->opens_at ? substr($facility->opens_at, 0, 5) : '08:00') }}"
                                   @class(['invalid' => $errors->has('opens_at')])>
                        </div>

                        <div class="field">
                            <label for="closes_at">Closes at *</label>
                            <input id="closes_at" type="time" name="closes_at"
                                   value="{{ old('closes_at', $facility->closes_at ? substr($facility->closes_at, 0, 5) : '22:00') }}"
                                   @class(['invalid' => $errors->has('closes_at')])>
                        </div>

                        <p class="note" style="grid-column: 1 / -1; margin-top: -6px;">
                            Closing at 12:00 AM means midnight. Use the same opening and closing time for a space that is open 24 hours.
                        </p>

                        <div class="field" style="grid-column: 1 / -1;">
                            <input type="hidden" name="is_featured" value="0">
                            <label class="toggle">
                                <input type="checkbox" name="is_featured" value="1"
                                       @checked(old('is_featured', $facility->is_featured))>
                                Feature on the Walk-in Spaces page
                            </label>
                            <p class="note">Featured spaces get a large photo near the top of the page. Pick 2–3 spaces that have a good photo.</p>
                        </div>
                    </div>

                    @php($closedWeekdays = array_map('intval', old('closed_weekdays', $facility->closed_weekdays ?? [])))
                    @php($holidayRows = old('holidays', $facility->exists ? $facility->holidays->map(fn ($holiday) => ['starts_on' => $holiday->starts_on->toDateString(), 'ends_on' => $holiday->ends_on->toDateString(), 'reason' => $holiday->reason])->all() : []))

                    <section class="closures" aria-labelledby="closuresTitle">
                        <h3 id="closuresTitle">Closed days &amp; holidays</h3>
                        <p class="note">Students cannot book on these days, and walk-in spaces show “Closed today”.</p>

                        <fieldset class="field">
                            <legend>Closed every week</legend>
                            <p class="note">Tick the days this facility is closed every week. Leave all unticked if it opens every day.</p>

                            <div class="weekday-grid">
                                @foreach (range(1, 7) as $isoDay)
                                    <label class="weekday">
                                        <input type="checkbox" name="closed_weekdays[]" value="{{ $isoDay }}" @checked(in_array($isoDay, $closedWeekdays, true))>
                                        {{ \Illuminate\Support\Carbon::now()->startOfWeek()->addDays($isoDay - 1)->format('D') }}
                                    </label>
                                @endforeach
                            </div>
                        </fieldset>

                        <div class="holiday-block">
                            <strong style="font-size: 14px;">Holiday dates</strong>
                            <p class="note">Public holidays, semester breaks or maintenance. For one day, leave “To” empty.</p>

                            <ul class="holiday-list" id="holidayList">@foreach ($holidayRows as $index => $holiday)
                                @php($startsOn = \Illuminate\Support\Carbon::parse($holiday['starts_on']))
                                @php($endsOn = \Illuminate\Support\Carbon::parse(($holiday['ends_on'] ?? null) ?: $holiday['starts_on']))
                                <li>
                                    <input type="hidden" name="holidays[{{ $index }}][starts_on]" value="{{ $holiday['starts_on'] }}">
                                    <input type="hidden" name="holidays[{{ $index }}][ends_on]" value="{{ $holiday['ends_on'] ?? '' }}">
                                    <input type="hidden" name="holidays[{{ $index }}][reason]" value="{{ $holiday['reason'] ?? '' }}">
                                    <strong>
                                        {{ $startsOn->isSameDay($endsOn) ? $startsOn->format('D, j M Y') : $startsOn->format('j M Y').' – '.$endsOn->format('j M Y') }}
                                        @if ($endsOn->lt(today()))
                                            <span class="past">(past)</span>
                                        @endif
                                    </strong>
                                    <span>{{ ($holiday['reason'] ?? null) ?: 'Holiday' }}</span>
                                    <button type="button" class="holiday-remove" data-remove-holiday>Remove</button>
                                </li>
                            @endforeach</ul>

                            <div class="holiday-add">
                                <div class="field">
                                    <label for="holidayFrom">From</label>
                                    <input id="holidayFrom" type="date" name="new_holiday[starts_on]" value="{{ old('new_holiday.starts_on') }}">
                                </div>
                                <div class="field">
                                    <label for="holidayTo">To</label>
                                    <input id="holidayTo" type="date" name="new_holiday[ends_on]" value="{{ old('new_holiday.ends_on') }}">
                                </div>
                                <div class="field">
                                    <label for="holidayReason">Reason</label>
                                    <input id="holidayReason" type="text" name="new_holiday[reason]" maxlength="100" placeholder="e.g. Deepavali" value="{{ old('new_holiday.reason') }}">
                                </div>
                                <button type="button" class="btn" id="addHoliday">+ Add holiday</button>
                            </div>
                            <p class="holiday-error" id="holidayError" role="alert"></p>
                        </div>
                    </section>

                    <div class="field">
                        <label for="description">Description</label>
                        <textarea id="description" name="description" maxlength="2000"
                                  placeholder="What is this facility suitable for? Any equipment?">{{ old('description', $facility->description) }}</textarea>
                    </div>

                    <div class="field key-field" id="keyCollectionField" @if (! $requiresBooking) hidden @endif>
                        <label for="key_collection">Where to collect the key <span class="note">(optional)</span></label>
                        <textarea id="key_collection" name="key_collection" maxlength="500" rows="2"
                                  placeholder="e.g. Pejabat Pengurusan Kompleks Sukan, front counter. Show your student card.">{{ old('key_collection', $facility->key_collection) }}</textarea>
                        <p class="note">Filled in automatically when you approve a booking for this facility. You can still change it for one booking. The student sees it in My Bookings, the email and the booking proof.</p>
                    </div>

                    <div class="field">
                        <input type="hidden" name="is_available" value="0">
                        <label class="toggle">
                            <input type="checkbox" name="is_available" value="1"
                                   @checked(old('is_available', $facility->is_available))>
                            Available / open
                        </label>
                        <p class="note">Untick to stop new bookings or mark the space as closed (for example during maintenance).</p>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn">{{ $editing ? 'Save changes' : 'Add facility' }}</button>
                        <a href="{{ route('admin.facilities.index') }}" class="btn secondary">Cancel</a>
                    </div>
                </section>

                <aside class="card">
                    <h2>Photo</h2>
                    <p class="hint">JPG, PNG or WEBP, up to 2 MB.</p>

                    <div id="preview" @class(['preview', 'has-image' => $facility->image_url])
                         @if ($facility->image_url) style="background-image: url('{{ $facility->image_url }}')" @endif>
                        No photo yet
                    </div>

                    <div class="field">
                        <input id="image" type="file" name="image" accept="image/jpeg,image/png,image/webp" class="file-input">
                    </div>

                    @if ($facility->image_url)
                        <label class="toggle" style="font-weight: 500; font-size: 14px;">
                            <input type="checkbox" name="remove_image" value="1"> Remove current photo
                        </label>
                    @endif

                    @error('image')
                        <p class="error">{{ $message }}</p>
                    @enderror

                    <div class="extra-photos">
                        <h3>More photos</h3>
                        <p class="hint">Add up to {{ \App\Models\Facility::MAX_PHOTOS - 1 }} more photos (JPG, PNG or WEBP, up to 2 MB each). You can pick them all at once or one at a time. They change every second when the mouse is over the facility card.</p>

                        @if ($facility->exists && $facility->photos->isNotEmpty())
                            <div class="extra-grid">
                                @foreach ($facility->photos as $photo)
                                    <label class="extra-item">
                                        <img src="{{ $photo->url }}" alt="Extra photo {{ $loop->iteration }}">
                                        <span><input type="checkbox" name="remove_photos[]" value="{{ $photo->id }}" @checked(in_array($photo->id, old('remove_photos', []))) data-existing-photo> Remove</span>
                                    </label>
                                @endforeach
                            </div>
                        @endif

                        <div class="field">
                            <div class="photo-picker">
                                <input id="photos" type="file" name="photos[]" accept="image/jpeg,image/png,image/webp" multiple>
                                <button type="button" class="btn secondary small" id="addPhotosButton" aria-describedby="photosStatus">+ Add photos</button>
                                <span class="photo-status" id="photosStatus" aria-live="polite"></span>
                            </div>
                            <p class="photo-error" id="photosClientError" role="alert"></p>
                            @error('photos')
                                <p class="error">{{ $message }}</p>
                            @enderror
                            @error('photos.*')
                                <p class="error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="extra-grid" id="photosPreview"></div>
                    </div>
                </aside>
            </div>
        </form>
    </main>

    <script>
        // Holiday dates: add rows to the list and remove them before saving
        (function () {
            const list = document.getElementById('holidayList');
            const from = document.getElementById('holidayFrom');
            const to = document.getElementById('holidayTo');
            const reason = document.getElementById('holidayReason');
            const error = document.getElementById('holidayError');
            let nextIndex = list.children.length + 1000;

            const formatDate = value => new Date(value + 'T00:00:00')
                .toLocaleDateString('en-GB', { weekday: 'short', day: 'numeric', month: 'short', year: 'numeric' });

            list.addEventListener('click', event => {
                const button = event.target.closest('[data-remove-holiday]');
                if (button) {
                    button.closest('li').remove();
                }
            });

            document.getElementById('addHoliday').addEventListener('click', () => {
                error.textContent = '';

                if (!from.value) {
                    error.textContent = 'Please choose the first day of the holiday.';
                    from.focus();
                    return;
                }

                if (to.value && to.value < from.value) {
                    error.textContent = 'A holiday cannot end before it starts.';
                    to.focus();
                    return;
                }

                const index = nextIndex++;
                const item = document.createElement('li');
                const fields = { starts_on: from.value, ends_on: to.value, reason: reason.value.trim() };

                Object.entries(fields).forEach(([key, value]) => {
                    const input = document.createElement('input');
                    input.type = 'hidden';
                    input.name = 'holidays[' + index + '][' + key + ']';
                    input.value = value;
                    item.appendChild(input);
                });

                const dates = document.createElement('strong');
                dates.textContent = !to.value || to.value === from.value
                    ? formatDate(from.value)
                    : formatDate(from.value) + ' – ' + formatDate(to.value);

                const label = document.createElement('span');
                label.textContent = fields.reason || 'Holiday';

                const remove = document.createElement('button');
                remove.type = 'button';
                remove.className = 'holiday-remove';
                remove.dataset.removeHoliday = '';
                remove.textContent = 'Remove';

                item.append(dates, label, remove);
                list.appendChild(item);

                from.value = '';
                to.value = '';
                reason.value = '';
            });
        })();

        // Opening hours are only needed for walk-in spaces
        document.querySelectorAll('input[name="requires_booking"]').forEach(function (radio) {
            radio.addEventListener('change', function () {
                document.getElementById('openingHours').hidden = radio.value === '1';
                document.getElementById('bookingHours').hidden = radio.value === '0';
                // Walk-in spaces are never approved, so they need no key note
                document.getElementById('keyCollectionField').hidden = radio.value === '0';
            });
        });

        // Tell the admin how many one-hour slots students get, or that the hours are wrong
        (function () {
            const opens = document.getElementById('booking_opens_hour');
            const closes = document.getElementById('booking_closes_hour');
            const lunch = document.getElementById('has_lunch_break');
            const preview = document.getElementById('bookingHoursPreview');

            function update() {
                const from = parseInt(opens.value, 10);
                const to = parseInt(closes.value, 10);
                const wrong = to <= from;
                const breakInside = lunch.checked && from <= 13 && to > 13;
                const slots = wrong ? 0 : to - from - (breakInside ? 1 : 0);

                closes.classList.toggle('invalid', wrong);
                preview.classList.toggle('is-wrong', wrong);
                preview.textContent = wrong
                    ? 'The closing time must be after the opening time.'
                    : 'Students will see ' + slots + ' one-hour slot' + (slots === 1 ? '' : 's') + ' a day.';
            }

            [opens, closes, lunch].forEach(input => input.addEventListener('change', update));
            update();
        })();

        // Show the chosen photo before uploading
        document.getElementById('image').addEventListener('change', function (event) {
            const file = event.target.files[0];
            const preview = document.getElementById('preview');
            if (!file) { return; }
            preview.style.backgroundImage = 'url(' + URL.createObjectURL(file) + ')';
            preview.classList.add('has-image');
        });

        // Extra photos: keep every photo the admin picks (also when picked one at a time),
        // show a preview with a Remove button for each, and check type, size and the limit.
        (function () {
            const maxExtra = {{ \App\Models\Facility::MAX_PHOTOS - 1 }};
            const maxBytes = 2 * 1024 * 1024;
            const allowedTypes = ['image/jpeg', 'image/png', 'image/webp'];

            const input = document.getElementById('photos');
            const addButton = document.getElementById('addPhotosButton');
            const previews = document.getElementById('photosPreview');
            const status = document.getElementById('photosStatus');
            const errorBox = document.getElementById('photosClientError');
            const existing = [...document.querySelectorAll('[data-existing-photo]')];
            let chosen = [];

            function keptExisting() {
                return existing.filter(box => !box.checked).length;
            }

            function slotsLeft() {
                return maxExtra - keptExisting() - chosen.length;
            }

            function syncInput() {
                const transfer = new DataTransfer();
                chosen.forEach(file => transfer.items.add(file));
                input.files = transfer.files;
            }

            function render() {
                previews.replaceChildren();

                chosen.forEach((file, index) => {
                    const figure = document.createElement('figure');
                    figure.className = 'new-photo';

                    const image = document.createElement('img');
                    image.src = URL.createObjectURL(file);
                    image.alt = 'New photo: ' + file.name;

                    const remove = document.createElement('button');
                    remove.type = 'button';
                    remove.textContent = 'Remove';
                    remove.setAttribute('aria-label', 'Remove ' + file.name);
                    remove.addEventListener('click', () => {
                        chosen.splice(index, 1);
                        errorBox.textContent = '';
                        syncInput();
                        render();
                    });

                    const caption = document.createElement('figcaption');
                    caption.textContent = file.name;

                    figure.append(image, remove, caption);
                    previews.appendChild(figure);
                });

                existing.forEach(box => box.closest('.extra-item').classList.toggle('is-removed', box.checked));

                const left = slotsLeft();
                addButton.setAttribute('aria-disabled', String(left <= 0));
                status.textContent = left > 0
                    ? 'You can add ' + left + ' more ' + (left === 1 ? 'photo' : 'photos') + '.'
                    : 'Photo limit reached. Remove a photo to add another.';
            }

            addButton.addEventListener('click', () => {
                if (slotsLeft() <= 0) {
                    errorBox.textContent = 'You already have ' + maxExtra + ' extra photos. Remove one first to replace it.';
                    return;
                }

                input.click();
            });

            input.addEventListener('change', () => {
                const messages = [];
                const picked = [...input.files].filter(file => !chosen.includes(file));

                picked.forEach(file => {
                    if (!allowedTypes.includes(file.type)) {
                        messages.push(file.name + ' is not a JPG, PNG or WEBP file.');
                    } else if (file.size > maxBytes) {
                        messages.push(file.name + ' is larger than 2 MB.');
                    } else if (slotsLeft() <= 0) {
                        messages.push(file.name + ' was not added: the limit is ' + maxExtra + ' extra photos.');
                    } else {
                        chosen.push(file);
                    }
                });

                errorBox.textContent = messages.join(' ');
                syncInput();
                render();
            });

            existing.forEach(box => box.addEventListener('change', () => {
                if (!box.checked && slotsLeft() < 0) {
                    box.checked = true;
                    errorBox.textContent = 'Remove one of the new photos first, to stay within ' + maxExtra + ' extra photos.';
                }

                render();
            }));

            render();
        })();
    </script>
@include('partials.admin-glass')
@endsection
