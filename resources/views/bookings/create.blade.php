
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ __('Book Facility') }} | BOOKIFY</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans:wght@400;500;600;700&family=Source+Serif+4:wght@600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --bg: #f5f8fd;
            --white: #ffffff;
            --ink: #14223b;
            --muted: #5f6d85;
            --primary: #173f78;
            --primary-dark: #0c2750;
            --red: #c62828;
            --yellow: #f5c542;
            --green: #198754;
            --line: #e4e9f2;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            background: var(--bg);
            color: var(--ink);
            font-family: 'IBM Plex Sans', sans-serif;
            min-height: 100vh;
        }








        /* MAIN PAGE */

        .page {
            max-width: 1100px;
            width: 84%;
            margin: 45px auto;
        }

        .back {
            display: inline-block;
            margin-bottom: 25px;
            color: var(--primary);
            text-decoration: underline;
            text-decoration-thickness: 2px;
            text-underline-offset: 5px;
            font-weight: 700;
            font-size: 14px;
        }

        .back:hover {
            color: var(--red);
        }

        h1 {
            font-family: 'Source Serif 4', serif;
            font-size: 36px;
            color: var(--primary-dark);
            margin-bottom: 10px;
        }

        .subtitle {
            color: var(--muted);
            font-size: 14px;
            line-height: 1.7;
            margin-bottom: 28px;
        }

        /* CONTENT LAYOUT */

        .booking-layout {
            display: grid;
            grid-template-columns: 0.8fr 1.5fr;
            gap: 25px;
            align-items: start;
        }

        /* FACILITY CARD */

        .facility {
            background: var(--primary);
            color: white;
            padding: 25px;
            border-radius: 12px;
        }

        .facility-icon {
            width: 65px;
            height: 65px;
            display: grid;
            place-items: center;
            background: #ffffff20;
            border: 1px solid #ffffff40;
            border-radius: 12px;
            font-size: 32px;
            margin-bottom: 22px;
        }

        .facility-photo {
            width: 100%;
            aspect-ratio: 16 / 10;
            object-fit: cover;
            border-radius: 12px;
            border: 1px solid #ffffff40;
            margin-bottom: 22px;
        }

        .facility small {
            display: block;
            color: #dbe5f4;
            font-size: 12px;
            margin-bottom: 8px;
        }

        .facility strong {
            font-family: 'Source Serif 4', serif;
            font-size: 23px;
            line-height: 1.4;
        }

        .facility-location {
            margin-top: 12px;
            color: #dbe5f4;
            font-size: 13px;
        }

        .facility-capacity {
            margin-top: 22px;
            padding-top: 17px;
            border-top: 1px solid #ffffff35;
            font-size: 13px;
            color: #ffffff;
        }

        /* FORM CARD */

        .form-card {
            background: var(--white);
            padding: 30px;
            border: 1px solid var(--line);
            border-radius: 12px;
        }

        .form-heading {
            font-family: 'Source Serif 4', serif;
            font-size: 23px;
            color: var(--primary-dark);
            margin-bottom: 8px;
        }

        .form-description {
            font-size: 13px;
            color: var(--muted);
            margin-bottom: 25px;
            line-height: 1.6;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 18px;
        }

        .field {
            margin-bottom: 18px;
        }

        .field.full {
            grid-column: 1 / -1;
        }

        label {
            display: block;
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 9px;
            color: var(--ink);
        }

        input,
        select,
        textarea {
            display: block;
            width: 100%;
            padding: 13px 14px;
            border: 1px solid var(--line);
            border-radius: 7px;
            background: #ffffff;
            color: var(--ink);
            font: inherit;
            font-size: 13px;
            transition: 0.2s;
        }

        input:focus,
        select:focus,
        textarea:focus {
            outline: 2px solid #173f7820;
            border-color: var(--primary);
        }

        input[type="date"] {
            cursor: pointer;
        }

        textarea {
            min-height: 100px;
            resize: vertical;
        }

        .hint {
            display: block;
            margin-top: 7px;
            color: var(--muted);
            font-size: 11px;
        }

        .closed-days-hint {
            color: #9f1f1f;
            font-weight: 600;
        }

        /* ERROR MESSAGES */

        .error {
            color: var(--red);
            font-size: 12px;
            margin-top: 7px;
        }

        .error-box {
            background: #fff0ef;
            color: #b42318;
            padding: 15px;
            border-radius: 8px;
            font-size: 13px;
            margin-bottom: 22px;
            line-height: 1.7;
        }

        .error-box ul {
            padding-left: 20px;
            margin-top: 7px;
        }

        /* SUBMIT BUTTON */

        .submit-btn {
            width: 100%;
            padding: 15px;
            border: none;
            border-radius: 7px;
            background: var(--primary);
            color: white;
            font: inherit;
            font-weight: 700;
            font-size: 14px;
            cursor: pointer;
            transition: 0.2s;
        }

        .submit-btn:hover {
            background: var(--primary-dark);
        }

        .booking-rules {
            background: #eef4fc;
            border: 1px solid #d6e3f5;
            border-radius: 10px;
            padding: 13px 16px;
            margin-bottom: 20px;
            color: #173f78;
            font-size: 13px;
            line-height: 1.6;
        }

        .booking-rules ul {
            margin: 6px 0 0 18px;
        }

        .note {
            margin-top: 16px;
            color: var(--muted);
            font-size: 12px;
            line-height: 1.7;
            text-align: center;
        }

        /* FOOTER */

        footer {
            padding: 30px 15px;
            text-align: center;
            color: var(--muted);
            font-size: 12px;
            border-top: 1px solid var(--line);
            margin-top: 60px;
        }

        /* RESPONSIVE */

        @media (max-width: 800px) {
            .page {
                width: 90%;
                margin: 30px auto;
            }

            .booking-layout {
                grid-template-columns: 1fr;
            }

            .facility {
                padding: 22px;
            }
        }

        @media (max-width: 520px) {



            h1 {
                font-size: 30px;
            }

            .form-card {
                padding: 20px;
            }

            .form-grid {
                grid-template-columns: 1fr;
                gap: 0;
            }

            .field.full {
                grid-column: auto;
            }
        }
    
        /* Name and email come from the account and cannot be edited */
        input[readonly] {
            background: var(--bg);
            color: var(--muted);
            cursor: not-allowed;
        }
        /* "Time clash" pop-up: the student already has a booking at this time */
        .clash-backdrop {
            position: fixed;
            inset: 0;
            z-index: 1000;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            background: rgba(12, 39, 80, 0.45);
            animation: clashFade 0.2s ease-out;
        }

        .clash-backdrop[hidden] { display: none; }

        .clash-modal {
            width: 100%;
            max-width: 480px;
            max-height: calc(100vh - 40px);
            overflow-y: auto;
            background: var(--white);
            border-radius: 16px;
            box-shadow: 0 20px 50px rgba(12, 39, 80, 0.3);
            animation: clashPop 0.25s ease-out;
        }

        .clash-head {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 20px 24px;
            background: #b3261e;
            color: #fff;
        }

        .clash-head svg { width: 34px; height: 34px; flex: none; }
        .clash-head h2 { font-family: 'Source Serif 4', serif; font-size: 20px; }
        .clash-head span { font-size: 13px; opacity: 0.92; }

        .clash-body {
            display: flex;
            flex-direction: column;
            gap: 18px;
            padding: 22px 24px 24px;
        }

        .clash-body > p { color: #3f4d66; font-size: 14px; line-height: 1.6; }
        .clash-body > p strong { color: var(--ink); }

        .clash-timeline { display: flex; flex-direction: column; gap: 10px; }

        .clash-row {
            display: grid;
            grid-template-columns: 130px 1fr;
            align-items: center;
        }

        .clash-row-label { font-size: 13px; font-weight: 600; line-height: 1.35; }
        .clash-row-label small { display: block; color: var(--muted); font-size: 12px; font-weight: 400; }

        .clash-track {
            position: relative;
            height: 28px;
            background: #eef2f8;
            border-radius: 6px;
        }

        .clash-ticks { position: relative; height: 16px; }

        .clash-ticks span {
            position: absolute;
            transform: translateX(-50%);
            color: var(--muted);
            font-size: 11px;
            font-weight: 600;
            white-space: nowrap;
        }

        .clash-ticks span:first-child { transform: none; }
        .clash-ticks span:last-child { transform: translateX(-100%); }

        .clash-bar {
            position: absolute;
            top: 0;
            bottom: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            border-radius: 6px;
            background: var(--primary);
            color: #fff;
            font-size: 11px;
            font-weight: 600;
            white-space: nowrap;
        }

        .clash-bar.is-new {
            background: #e8eef8;
            border: 2px dashed var(--primary);
            color: var(--primary);
        }

        .clash-row-label.is-overlap { color: #b3261e; font-size: 12px; font-weight: 700; }
        .clash-track.is-overlap { height: 10px; background: none; }
        .clash-track.is-overlap .clash-bar { background: #b3261e; border-radius: 4px; }

        .clash-tip { color: var(--muted); font-size: 13px; }
        .clash-tip strong { color: var(--ink); }

        .clash-actions { display: flex; gap: 10px; }

        .clash-actions > * {
            flex: 1;
            padding: 12px;
            border-radius: 9px;
            font-family: inherit;
            font-size: 14px;
            font-weight: 700;
            text-align: center;
            text-decoration: none;
            cursor: pointer;
        }

        .clash-secondary { border: 1px solid var(--line); background: var(--white); color: var(--primary); }
        .clash-secondary:hover { background: var(--bg); }
        .clash-primary { border: none; background: var(--primary); color: #fff; }
        .clash-primary:hover { background: var(--primary-dark); }

        .clash-modal :focus-visible { outline: 3px solid #f5c542; outline-offset: 2px; }

        select.is-clash { border-color: #b3261e; box-shadow: 0 0 0 3px rgba(179, 38, 30, 0.15); }

        @keyframes clashFade { from { opacity: 0; } to { opacity: 1; } }
        @keyframes clashPop { from { opacity: 0; transform: translateY(12px) scale(0.97); } to { opacity: 1; transform: none; } }

        @media (prefers-reduced-motion: reduce) {
            .clash-backdrop, .clash-modal { animation: none; }
        }

        @media (max-width: 520px) {
            .clash-row { grid-template-columns: 100px 1fr; }
            .clash-actions { flex-direction: column; }
        }
    </style>
    @include('partials.popup-theme')

    <style>
        /*
         * Clear glass booking form (same look as My Bookings and Profile), with the
         * campus photo behind the page a little clearer so the glass shows.
         * "html body" plus a parent wins over the shared dark-mode colours.
         */
        html body .site-bg.site-bg::after {
            background: linear-gradient(180deg, rgba(245, 248, 253, .35) 0%, rgba(245, 248, 253, .55) 45%, rgba(245, 248, 253, .72) 100%);
        }

        html body .page .form-card {
            background: rgba(255, 255, 255, .58);
            border-color: rgba(255, 255, 255, .75);
            -webkit-backdrop-filter: blur(22px) saturate(1.4);
            backdrop-filter: blur(22px) saturate(1.4);
            box-shadow: 0 10px 30px rgba(12, 39, 80, .16), inset 0 1px 0 rgba(255, 255, 255, .8);
        }

        html body .page .form-card input,
        html body .page .form-card select,
        html body .page .form-card textarea {
            background: rgba(255, 255, 255, .55);
            border-color: rgba(255, 255, 255, .9);
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, .9), 0 4px 14px rgba(12, 39, 80, .08);
        }

        html body .page .form-card input[readonly] { background: rgba(255, 255, 255, .32); }
        html body .page .form-card .booking-rules { background: rgba(238, 244, 252, .6); border-color: rgba(255, 255, 255, .8); }
        html body .page .form-card select.is-clash { border-color: #b3261e; box-shadow: 0 0 0 3px rgba(179, 38, 30, .15); }

        @auth
            @if (auth()->user()->prefersDarkMode())
                /* Navy-to-gold veil thin enough for the campus photo to show through the glass */
                html body .site-bg.site-bg.site-bg.site-bg::after {
                    background: linear-gradient(110deg, rgba(10, 23, 54, .84) 0%, rgba(19, 35, 74, .80) 40%, rgba(52, 58, 82, .74) 72%, rgba(138, 106, 48, .74) 100%);
                }

                html body .page .form-card {
                    background: linear-gradient(135deg, rgba(255, 255, 255, .16) 0%, rgba(255, 255, 255, .06) 100%);
                    border-color: rgba(255, 255, 255, .34);
                    box-shadow: 0 10px 30px rgba(12, 39, 80, .16), inset 0 1px 0 rgba(255, 255, 255, .28);
                }

                html body .page .form-card input,
                html body .page .form-card select,
                html body .page .form-card textarea {
                    background: rgba(255, 255, 255, .10) !important;
                    border-color: rgba(255, 255, 255, .34) !important;
                    color: #ffffff !important;
                    color-scheme: dark;
                    box-shadow: inset 0 1px 0 rgba(255, 255, 255, .18) !important;
                }

                html body main.page .form-card input[readonly] { background: rgba(255, 255, 255, .05) !important; color: #c3cde0 !important; }
                html body .page .form-card select option { background: #16213a; color: #e2e9f7; }
                html body .page .form-card input::placeholder,
                html body .page .form-card textarea::placeholder { color: #d3ddf0; }
                html body .page .form-card .booking-rules { background: rgba(255, 255, 255, .08); border-color: rgba(255, 255, 255, .22); color: #e2e9f7; }
                html body main.page .form-card select.is-clash { border-color: #ff8f8f !important; box-shadow: 0 0 0 3px rgba(255, 107, 107, .25) !important; }
            @endif
        @endauth
    </style>
</head>


<body>

    <!-- NAVIGATION -->

    @include('partials.nav', ['active' => 'book'])

    <main class="page">

        <!-- BACK BUTTON -->

        <a class="back" href="{{ route('facilities.show', $facility) }}" aria-label="{{ __('Back to :name', ['name' => $facility->name]) }}">
            {{ __('← Back') }}
        </a>

        <h1>{{ __('Request a Booking') }}</h1>

        <p class="subtitle">
            {{ __('Complete the form below to submit your facility booking request. Please make sure all information is correct.') }}
        </p>

        <div class="booking-layout">

            <!-- SELECTED FACILITY -->

            <aside class="facility">

                @if ($facility->image_url)
                    <img class="facility-photo" src="{{ $facility->image_url }}" alt="{{ $facility->name }}">
                @else
                    <div class="facility-icon">
                        <x-icon name="building" stroke-width="1.15" />
                    </div>
                @endif

                <small>{{ __('SELECTED FACILITY') }}</small>

                <strong>
                    {{ $facility->name }}
                </strong>

                <p class="facility-location">
                    <x-icon name="pin" /> {{ $facility->location }}
                </p>

                <div class="facility-capacity">
                    <x-icon name="users" /> {{ __('Capacity') }}:
                    {{ $facility->capacity
                        ? __(':count people', ['count' => $facility->capacity])
                        : __('Not specified') }}
                </div>

            </aside>

            <!-- BOOKING FORM -->

            <form class="form-card"
                  method="POST"
                  action="{{ route('bookings.store', $facility) }}">

                @csrf

                <h2 class="form-heading">
                    {{ __('Booking Information') }}
                </h2>

                <p class="form-description">
                    {{ __('Enter your personal information and preferred booking schedule.') }}
                </p>

                <div class="booking-rules" role="note">
                    <strong>{{ __('Before you book:') }}</strong>
                    <ul>
                        <li>{{ __('Bookings must be made at least :hours hours before the start time.', ['hours' => \App\Models\Booking::MIN_NOTICE_HOURS]) }}</li>
                        <li>{{ __('An admin decides within 24 hours of your request (or before the start time, if sooner).') }}</li>
                        <li>{{ __('If no decision is made in time, the request expires and is not confirmed.') }}</li>
                    </ul>
                </div>

                {{-- The time clash is shown in its own pop-up, so it is left out of this list --}}
                @php($formErrors = session('booking_clash') ? collect($errors->getBag('default')->getMessages())->except('booking_clash')->flatten() : collect($errors->all()))

                @if ($formErrors->isNotEmpty())

                    <div class="error-box">

                        <strong>{{ __('Please check your information:') }}</strong>

                        <ul>
                            @foreach ($formErrors as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>

                    </div>

                @endif

                <div class="form-grid">

                    <!-- FULL NAME -->

                    <div class="field full">

                        <label for="requester_name">
                            {{ __('Full Name') }}
                        </label>

                        <input
                            id="requester_name"
                            type="text"
                            name="requester_name"
                            value="{{ auth()->user()->name }}"
                            readonly
                            placeholder="{{ __('Enter your full name') }}"
                            maxlength="255"
                            autocomplete="name"
                            required
                        >

                        @error('requester_name')
                            <p class="error">{{ $message }}</p>
                        @enderror

                    </div>

                    <!-- EMAIL -->

                    <div class="field full">

                        <label for="requester_email">
                            {{ __('Email Address') }}
                        </label>

                        <input
                            id="requester_email"
                            type="email"
                            name="requester_email"
                            value="{{ auth()->user()->email }}"
                            readonly
                            placeholder="name@example.com"
                            maxlength="255"
                            autocomplete="email"
                            required
                        >

                        @error('requester_email')
                            <p class="error">{{ $message }}</p>
                        @enderror

                    </div>

                    <!-- BOOKING DATE -->

                    <div class="field full">

                        <label for="booking_date">
                            {{ __('Booking Date') }}
                        </label>

                        <input
                            id="booking_date"
                            type="date"
                            name="booking_date"
                            min="{{ date('Y-m-d') }}"
                            value="{{ old('booking_date') }}"
                            required
                        >

                        <span class="hint" id="bookingDateText">
                            {{ __('Click the box to choose a date from the calendar.') }}
                        </span>

                        @if ($facility->closedWeekdayNames() || $facility->upcomingHolidays()->isNotEmpty())
                            <span class="hint closed-days-hint">
                                {{ __('Closed:') }}
                                {{ collect([
                                    $facility->closedWeekdayNames() ? __('every :days', ['days' => $facility->closedWeekdayNames()]) : null,
                                    ...$facility->upcomingHolidays()->take(3)->map(fn ($holiday) => $holiday->dateRange().' ('.$holiday->label().')'),
                                ])->filter()->implode(' · ') }}
                            </span>
                        @endif

                        @error('booking_date')
                            <p class="error">{{ $message }}</p>
                        @enderror

                    </div>

                    <!-- START TIME -->

                    <div class="field">

                        <label for="start_time">
                            {{ __('Start Time') }}
                        </label>

                        <select id="start_time" name="start_time" required>

                            <option value="">
                                {{ __('Select start time') }}
                            </option>

                            @foreach (['08:00','09:00','10:00','11:00','12:00','14:00','15:00','16:00','17:00'] as $time)

                                <option
                                    value="{{ $time }}"
                                    @selected(old('start_time') === $time)
                                >
                                    {{ $time }}
                                </option>

                            @endforeach

                        </select>

                        @error('start_time')
                            <p class="error">{{ $message }}</p>
                        @enderror

                    </div>

                    <!-- END TIME -->

                    <div class="field">

                        <label for="end_time">
                            {{ __('End Time') }}
                        </label>

                        <select id="end_time" name="end_time" required>

                            <option value="">
                                {{ __('Select end time') }}
                            </option>

                            @foreach (['09:00','10:00','11:00','12:00','13:00','15:00','16:00','17:00','18:00'] as $time)

                                <option
                                    value="{{ $time }}"
                                    @selected(old('end_time') === $time)
                                >
                                    {{ $time }}
                                </option>

                            @endforeach

                        </select>

                        @error('end_time')
                            <p class="error">{{ $message }}</p>
                        @enderror

                    </div>

                    <!-- PURPOSE -->

                    <div class="field full">

                        <label for="purpose">
                            {{ __('Purpose of Booking') }}
                        </label>

                        <select id="purpose" name="purpose" required>

                            <option value="">
                                {{ __('Choose a purpose') }}
                            </option>

                            @foreach (['Study group', 'Club meeting', 'Practice', 'Presentation', 'Workshop', 'Other'] as $purpose)

                                <option
                                    value="{{ $purpose }}"
                                    @selected(old('purpose') === $purpose)
                                >
                                    {{ __($purpose) }}
                                </option>

                            @endforeach

                        </select>

                        @error('purpose')
                            <p class="error">{{ $message }}</p>
                        @enderror

                    </div>

                </div>

                <!-- SUBMIT -->

                <button class="submit-btn" type="submit">
                    {{ __('Submit Booking Request →') }}
                </button>

                <p class="note">
                    {{ __('Your request will be recorded as pending until it is reviewed. Submitting a request does not confirm the booking. Pending requests with no decision within 24 hours expire automatically.') }}
                </p>

            </form>

        </div>

    </main>

    @if (is_array($clash = session('booking_clash')))
        <div class="clash-backdrop bk-backdrop" id="clashModal" role="dialog" aria-modal="true" aria-labelledby="clashTitle" aria-describedby="clashText">
            <div class="bk-frame is-wide">
                @include('partials.popup-decor')
                <div class="clash-modal bk-inner is-form">
                    @include('partials.popup-icon', ['icon' => 'clock-alert', 'tone' => 'red'])
                    <h2 id="clashTitle" class="bk-title">{{ __('Time clash') }}<small>{{ $clash['date'] }}</small></h2>
                    <span class="bk-line" aria-hidden="true"></span>

                    <div class="bk-info is-warn">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true"><circle cx="12" cy="12" r="9.5"/><path d="M12 7v6M12 16.5h.01"/></svg>
                        <p id="clashText">{!! __('You already have a booking at this time. A student can only have <strong>one booking at a time</strong>.') !!}</p>
                    </div>

                    <div class="clash-timeline" role="img" aria-label="{{ __('Your booking: :facility, :time. New request: :new_facility, :new_time.', \Illuminate\Support\Arr::only($clash, ['facility', 'time', 'new_facility', 'new_time'])) }}">

                        <div class="clash-row" aria-hidden="true">
                            <span></span>
                            <div class="clash-ticks">
                                @foreach ($clash['ticks'] as $tick)
                                    <span style="left: {{ $tick['left'] }}%">{{ $tick['label'] }}</span>
                                @endforeach
                            </div>
                        </div>

                        <div class="clash-row" aria-hidden="true">
                            <span class="clash-row-label">{{ __('Your booking') }}<small>{{ $clash['facility'] }} · {{ $clash['status'] }}</small></span>
                            <div class="clash-track">
                                <div class="clash-bar bk-bar bk-bar-navy" style="left: {{ $clash['existing']['left'] }}%; width: {{ $clash['existing']['width'] }}%">{{ $clash['time'] }}</div>
                            </div>
                        </div>

                        <div class="clash-row" aria-hidden="true">
                            <span class="clash-row-label">{{ __('New request') }}<small>{{ $clash['new_facility'] }}</small></span>
                            <div class="clash-track">
                                <div class="clash-bar bk-bar is-new" style="left: {{ $clash['requested']['left'] }}%; width: {{ $clash['requested']['width'] }}%">{{ $clash['new_time'] }}</div>
                            </div>
                        </div>

                        <div class="clash-row" aria-hidden="true">
                            <span class="clash-row-label is-overlap bk-overlap">{{ __('Overlap') }}</span>
                            <div class="clash-track is-overlap">
                                <div class="clash-bar bk-bar" style="left: {{ $clash['overlap']['left'] }}%; width: {{ $clash['overlap']['width'] }}%"></div>
                            </div>
                        </div>

                    </div>

                    <p class="clash-tip bk-sub">{!! __('Tip: you are free from <strong>:time</strong> onwards.', ['time' => e($clash['free_from'])]) !!}</p>

                    <div class="clash-actions bk-btns">
                        <a href="{{ route('bookings.index') }}" class="clash-secondary bk-btn2"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="3"/><path d="M8 3v4M16 3v4M3 10h18M8 14h2M14 14h2M8 17h2"/></svg>{{ __('View My Bookings') }}</a>
                        <button type="button" class="clash-primary bk-btn1" id="clashChangeTime"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9.5"/><path d="M12 7v5l3 2"/></svg>{{ __('Change my time') }}</button>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <footer>
        {{ __('BOOKIFY · Smart Web-Based Facility Booking System in UPSI') }}
    </footer>

    <script>
        /*
         * The browser shows the date as mm/dd/yyyy, which is easy to fill wrongly
         * when typing day first. Open the calendar on click and show the chosen
         * date in words so the student can check it.
         */
        (function () {
            const dateInput = document.getElementById('booking_date');
            const dateText = document.getElementById('bookingDateText');

            if (!dateInput || !dateText) {
                return;
            }

            const defaultText = dateText.textContent.trim();
            // Days the admin closed this facility; the server checks again on submit
            const closures = {{ \Illuminate\Support\Js::from([
                'weekdays' => array_map(fn (int $day) => [
                    'day' => $day % 7,
                    'reason' => __('Closed every :day', ['day' => \App\Models\Facility::weekdayName($day)]),
                ], $facility->closedWeekdays()),
                'holidays' => $facility->upcomingHolidays()->map(fn ($holiday) => [
                    'from' => $holiday->starts_on->toDateString(),
                    'to' => $holiday->ends_on->toDateString(),
                    'reason' => $holiday->label(),
                ])->values(),
            ]) }};
            const textFor = {{ \Illuminate\Support\Js::from([
                'closed' => __('This facility is closed on this date (:reason). Please choose another date.'),
                'passed' => __('This date has already passed. Please choose today or a later date.'),
                'chosen' => __('Chosen date: :date'),
                'locale' => app()->getLocale() === 'ms' ? 'ms-MY' : 'en-GB',
            ]) }};

            dateInput.addEventListener('click', function () {
                if (typeof dateInput.showPicker === 'function') {
                    try {
                        dateInput.showPicker();
                    } catch (error) {
                        // Some browsers block the picker; typing still works.
                    }
                }
            });

            function showChosenDate() {
                if (!dateInput.value) {
                    dateText.textContent = defaultText;
                    dateText.style.color = '';
                    return;
                }

                const chosen = new Date(dateInput.value + 'T00:00:00');

                dateInput.setCustomValidity('');

                if (dateInput.min && dateInput.value < dateInput.min) {
                    dateText.textContent = textFor.passed;
                    dateText.style.color = 'var(--red)';
                    return;
                }

                const holiday = closures.holidays.find(item => dateInput.value >= item.from && dateInput.value <= item.to);
                const weekday = closures.weekdays.find(item => item.day === chosen.getDay());
                const closedReason = holiday ? holiday.reason : (weekday ? weekday.reason : null);

                if (closedReason) {
                    const message = textFor.closed.replace(':reason', closedReason);
                    dateText.textContent = message;
                    dateText.style.color = 'var(--red)';
                    dateInput.setCustomValidity(message);
                    return;
                }

                dateText.textContent = textFor.chosen.replace(':date', chosen.toLocaleDateString(textFor.locale, {
                    weekday: 'long',
                    day: 'numeric',
                    month: 'long',
                    year: 'numeric',
                }));
                dateText.style.color = 'var(--primary)';
            }

            dateInput.addEventListener('change', showChosenDate);
            dateInput.addEventListener('input', showChosenDate);
            showChosenDate();
        })();
    </script>

    <script>
        /*
         * "Time clash" pop-up: closing it puts the student back on the start time,
         * with everything they typed still in the form.
         */
        (function () {
            const modal = document.getElementById('clashModal');

            if (!modal) {
                return;
            }

            const changeButton = document.getElementById('clashChangeTime');
            const timeFields = ['start_time', 'end_time'].map(id => document.getElementById(id)).filter(Boolean);

            function closeModal() {
                window.BookifyPopup.hide(modal, () => {
                    modal.hidden = true;
                    timeFields.forEach(field => field.classList.add('is-clash'));

                    if (timeFields[0]) {
                        timeFields[0].focus();
                    }
                });
            }

            timeFields.forEach(field => field.addEventListener('change', () => {
                timeFields.forEach(item => item.classList.remove('is-clash'));
            }));

            changeButton.addEventListener('click', closeModal);
            modal.addEventListener('click', event => {
                if (event.target === modal) {
                    closeModal();
                }
            });
            modal.addEventListener('keydown', event => {
                if (event.key === 'Escape') {
                    closeModal();
                }
            });

            changeButton.focus();
            window.BookifyPopup.play('warning');

        })();
    </script>

</body>
</html>
