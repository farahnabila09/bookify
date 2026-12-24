
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Book Facility | BOOKIFY</title>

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
            text-decoration: none;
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
    </style>
</head>

<body>

    <!-- NAVIGATION -->

    @include('partials.nav', ['active' => 'book'])

    <main class="page">

        <!-- BACK BUTTON -->

        <a class="back" href="{{ route('facilities.show', $facility) }}">
            ← Back to Facility
        </a>

        <h1>Request a Booking</h1>

        <p class="subtitle">
            Complete the form below to submit your facility booking request.
            Please make sure all information is correct.
        </p>

        <div class="booking-layout">

            <!-- SELECTED FACILITY -->

            <aside class="facility">

                @if ($facility->image_url)
                    <img class="facility-photo" src="{{ $facility->image_url }}" alt="{{ $facility->name }}">
                @else
                    <div class="facility-icon">
                        🏢
                    </div>
                @endif

                <small>SELECTED FACILITY</small>

                <strong>
                    {{ $facility->name }}
                </strong>

                <p class="facility-location">
                    📍 {{ $facility->location }}
                </p>

                <div class="facility-capacity">
                    👥 Capacity:
                    {{ $facility->capacity
                        ? $facility->capacity . ' people'
                        : 'Not specified' }}
                </div>

            </aside>

            <!-- BOOKING FORM -->

            <form class="form-card"
                  method="POST"
                  action="{{ route('bookings.store', $facility) }}">

                @csrf

                <h2 class="form-heading">
                    Booking Information
                </h2>

                <p class="form-description">
                    Enter your personal information and preferred booking schedule.
                </p>

                <div class="booking-rules" role="note">
                    <strong>Before you book:</strong>
                    <ul>
                        <li>Bookings must be made at least {{ \App\Models\Booking::MIN_NOTICE_HOURS }} hours before the start time.</li>
                        <li>An admin decides within 24 hours of your request (or before the start time, if sooner).</li>
                        <li>If no decision is made in time, the request expires and is not confirmed.</li>
                    </ul>
                </div>

                @if ($errors->any())

                    <div class="error-box">

                        <strong>Please check your information:</strong>

                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>

                    </div>

                @endif

                <div class="form-grid">

                    <!-- FULL NAME -->

                    <div class="field full">

                        <label for="requester_name">
                            Full Name
                        </label>

                        <input
                            id="requester_name"
                            type="text"
                            name="requester_name"
                            value="{{ auth()->user()->name }}"
                            readonly
                            placeholder="Enter your full name"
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
                            Email Address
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
                            Booking Date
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
                            Click the box to choose a date from the calendar.
                        </span>

                        @error('booking_date')
                            <p class="error">{{ $message }}</p>
                        @enderror

                    </div>

                    <!-- START TIME -->

                    <div class="field">

                        <label for="start_time">
                            Start Time
                        </label>

                        <select id="start_time" name="start_time" required>

                            <option value="">
                                Select start time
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
                            End Time
                        </label>

                        <select id="end_time" name="end_time" required>

                            <option value="">
                                Select end time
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
                            Purpose of Booking
                        </label>

                        <select id="purpose" name="purpose" required>

                            <option value="">
                                Choose a purpose
                            </option>

                            @foreach (['Study group', 'Club meeting', 'Practice', 'Presentation', 'Workshop', 'Other'] as $purpose)

                                <option
                                    value="{{ $purpose }}"
                                    @selected(old('purpose') === $purpose)
                                >
                                    {{ $purpose }}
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
                    Submit Booking Request →
                </button>

                <p class="note">
                    Your request will be recorded as pending until it is reviewed.
                    Submitting a request does not confirm the booking. Pending requests with no decision within 24 hours expire automatically.
                </p>

            </form>

        </div>

    </main>

    <footer>
        BOOKIFY · Smart Web-Based Facility Booking System in UPSI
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

                if (dateInput.min && dateInput.value < dateInput.min) {
                    dateText.textContent = 'This date has already passed. Please choose today or a later date.';
                    dateText.style.color = 'var(--red)';
                    return;
                }

                dateText.textContent = 'Chosen date: ' + chosen.toLocaleDateString('en-GB', {
                    weekday: 'long',
                    day: 'numeric',
                    month: 'long',
                    year: 'numeric',
                });
                dateText.style.color = 'var(--primary)';
            }

            dateInput.addEventListener('change', showChosenDate);
            dateInput.addEventListener('input', showChosenDate);
            showChosenDate();
        })();
    </script>

</body>
</html>
