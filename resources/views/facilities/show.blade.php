
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ $facility->name }} | BOOKIFY</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans:wght@400;500;600;700&family=Poppins:wght@600;700&family=Source+Serif+4:wght@600;700;800&display=swap" rel="stylesheet">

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
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: var(--bg);
            color: var(--ink);
            font-family: 'IBM Plex Sans', sans-serif;
            min-height: 100vh;
        }








        /* PAGE LAYOUT */

        .page {
            max-width: 1180px;
            width: 84%;
            margin: 45px auto;
        }

        .back {
            display: inline-block;
            color: var(--primary);
            text-decoration: underline;
            text-decoration-thickness: 2px;
            text-underline-offset: 5px;
            font-weight: 700;
            font-size: 14px;
            margin-bottom: 25px;
        }

        .back:hover {
            color: var(--red);
        }

        /* FACILITY CONTENT */

        .facility-layout {
            display: grid;
            grid-template-columns: 1.1fr 1fr;
            gap: 45px;
            align-items: start;
        }

        .art {
            min-height: 390px;
            display: grid;
            place-items: center;
            background: linear-gradient(135deg, #e5edf8, #f8f0e0);
            border-radius: 16px;
            font-size: 110px;
            position: relative;
            overflow: hidden;
        }

        .art img {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .admin-note {
            background: #f3f7fd;
            border: 1px solid #d7e2f2;
            color: var(--primary);
            border-radius: 10px;
            padding: 12px 16px;
            font-size: 14px;
            margin-bottom: 14px;
        }

        .guest-note {
            margin-top: 12px;
            color: #5f6d85;
            font-size: 14px;
            line-height: 1.5;
        }

        .guest-note a {
            color: var(--primary);
            font-weight: 600;
        }

        .thumbs {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 12px;
        }

        .thumb {
            width: 84px;
            height: 62px;
            padding: 0;
            border: 2px solid transparent;
            border-radius: 8px;
            overflow: hidden;
            background: none;
            cursor: pointer;
        }

        .thumb img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .thumb.active,
        .thumb:hover {
            border-color: var(--primary);
        }

        .art::after {
            content: "";
            position: absolute;
            width: 180px;
            height: 180px;
            border-radius: 50%;
            border: 1px solid #173f7818;
        }

        .facility-info {
            padding: 10px 0;
        }

        .label {
            display: inline-block;
            background: #edf2fa;
            color: var(--primary);
            border: 1.5px solid #0c2750;
            border-radius: 6px;
            padding: 7px 12px;
            font-size: 12px;
            font-weight: 700;
            margin-bottom: 16px;
        }

        h1 {
            font-family: 'Poppins', sans-serif;
            font-weight: 700;
            letter-spacing: -.01em;
            font-size: clamp(30px, 4vw, 40px);
            line-height: 1.2;
            color: var(--primary-dark);
            margin-bottom: 15px;
        }

        .description {
            color: #2f3b52;
            line-height: 1.8;
            font-size: 15px;
            margin-bottom: 25px;
        }

        /* DETAILS */

        .details {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 14px;
            margin-bottom: 25px;
        }

        .detail {
            background: var(--white);
            border: 1px solid var(--line);
            border-radius: 10px;
            padding: 18px;
            min-height: 100px;
        }

        .detail small {
            display: block;
            color: var(--muted);
            font-size: 12px;
            margin-bottom: 10px;
        }

        .detail strong {
            font-size: 14px;
            color: var(--ink);
            line-height: 1.5;
        }

        .available {
            color: var(--green) !important;
        }

        .unavailable {
            color: var(--red) !important;
        }

        /* BOOKING NOTICE */

        .notice {
            background: #fff7e4;
            color: #765313;
            border-left: 4px solid var(--yellow);
            border-radius: 8px;
            padding: 16px;
            font-size: 13px;
            line-height: 1.7;
            margin-bottom: 22px;
        }

        .notice strong {
            display: block;
            margin-bottom: 4px;
        }

        /* CLOSED DAYS & HOLIDAYS */

        .closed-days {
            background: #fff2f2;
            border: 1px solid #f3c2c2;
            color: #6b1d1d;
            border-radius: 10px;
            padding: 16px 18px;
            font-size: 14px;
            line-height: 1.6;
            margin-bottom: 22px;
        }

        .closed-days strong { display: block; color: #9f1f1f; margin-bottom: 4px; }
        .closed-days .closed-days-sub { font-size: 13px; font-weight: 600; margin-top: 8px; }
        .closed-days ul { margin: 4px 0 0; padding-left: 18px; font-size: 13px; }
        .closed-days .closed-today { color: #9f1f1f; font-weight: 700; }

        /* WALK-IN (NO BOOKING) */

        .walkin-panel {
            background: #e1f5e9;
            border: 1px solid #b7e4c7;
            color: #0f5132;
            border-radius: 10px;
            padding: 18px;
            font-size: 14px;
            line-height: 1.7;
            margin-bottom: 22px;
        }

        .walkin-panel > strong {
            display: block;
            font-size: 16px;
            margin-bottom: 4px;
        }

        .walkin-status {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 12px;
        }

        .walkin-hours,
        .walkin-open {
            border-radius: 8px;
            padding: 7px 12px;
            font-weight: 700;
            font-size: 13px;
        }

        .walkin-hours {
            background: white;
        }

        .walkin-open {
            background: #146c43;
            color: white;
        }

        .walkin-open.closed {
            background: #b42318;
        }

        /* BUTTONS */

        .button {
            display: inline-block;
            width: 100%;
            padding: 16px;
            border: none;
            border-radius: 8px;
            background: var(--primary);
            color: white;
            text-align: center;
            text-decoration: none;
            font: inherit;
            font-weight: 700;
            transition: 0.2s;
        }

        .button:hover {
            background: var(--primary-dark);
        }

        .button.disabled {
            background: #aab3c0;
            cursor: not-allowed;
            pointer-events: none;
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

        /*
         * NAVY LINE: a moving glowing dark blue line around the
         * information boxes, the big photo and the chosen small photo.
         * The line is its own layer, so dark mode keeps it too.
         */
        @property --neon-angle {
            syntax: '<angle>';
            initial-value: 0deg;
            inherits: false;
        }

        @keyframes neonSpin {
            to { --neon-angle: 360deg; }
        }

        .detail,
        .art,
        .thumb {
            position: relative;
        }

        .detail::before,
        .art.has-photo::before,
        .thumb.active::before {
            content: "";
            position: absolute;
            inset: 0;
            z-index: 1;
            padding: 2px;
            border-radius: inherit;
            background: conic-gradient(from var(--neon-angle), rgba(23, 63, 120, .6) 0deg, rgba(23, 63, 120, .6) 190deg, #0c2750 245deg, #1d4a8c 290deg, #3d6fc0 330deg, rgba(23, 63, 120, .6) 360deg);
            -webkit-mask: linear-gradient(#000 0 0) content-box, linear-gradient(#000 0 0);
            -webkit-mask-composite: xor;
            mask-composite: exclude;
            pointer-events: none;
            animation: neonSpin 9s linear infinite;
        }

        .art.has-photo::before {
            padding: 3px;
        }

        /* Cover the box's own 1px border (dark mode gives it a colour) */
        .detail::before,
        .detail::after {
            inset: -1px;
        }

        .detail {
            border-color: transparent;
            transition: transform .25s;
        }

        /* The glow sits on its own layer so dark mode's shadow does not remove it */
        .detail::after {
            content: "";
            position: absolute;
            inset: 0;
            border-radius: inherit;
            box-shadow: 0 0 14px rgba(12, 39, 80, .4), 0 0 32px rgba(23, 63, 120, .2);
            pointer-events: none;
            transition: box-shadow .25s;
        }

        .detail:hover {
            transform: translateY(-3px);
        }

        .detail:hover::after {
            box-shadow: 0 0 20px rgba(12, 39, 80, .65), 0 0 46px rgba(23, 63, 120, .35);
        }

        .art.has-photo {
            box-shadow: 0 0 18px rgba(12, 39, 80, .45), 0 0 42px rgba(23, 63, 120, .24);
            transition: box-shadow .25s;
        }

        .art.has-photo:hover {
            box-shadow: 0 0 24px rgba(12, 39, 80, .7), 0 0 60px rgba(23, 63, 120, .38);
        }

        .thumb.active {
            border-color: transparent;
            box-shadow: 0 0 12px rgba(12, 39, 80, .5), 0 0 24px rgba(23, 63, 120, .25);
        }

        @media (prefers-reduced-motion: reduce) {
            .detail::before,
            .art.has-photo::before,
            .thumb.active::before {
                animation: none;
            }

            .detail,
            .detail::after,
            .art.has-photo {
                transition: none;
            }

            .detail:hover {
                transform: none;
            }
        }

        /* RESPONSIVE */

        @media (max-width: 800px) {

            .page {
                width: 88%;
                margin: 30px auto;
            }

            .facility-layout {
                grid-template-columns: 1fr;
                gap: 25px;
            }

            .art {
                min-height: 280px;
                font-size: 85px;
            }

            .facility-info {
                padding: 0;
            }
        }

        @media (max-width: 480px) {



            .page {
                width: 90%;
                margin: 25px auto;
            }

            .art {
                min-height: 220px;
            }

            .details {
                grid-template-columns: 1fr;
            }

            h1 {
                font-size: 30px;
            }

            .description {
                font-size: 14px;
            }
        }

        /*
         * Clear glass detail boxes (same look as the Book a Facility list),
         * with the campus photo behind this page a little deeper so the glass
         * shows. "html body" plus a parent wins over the dark-mode colours.
         */
        html body {
            --glass-bg: rgba(255, 255, 255, .38);
            --glass-border: rgba(255, 255, 255, .75);
            --glass-shine: rgba(255, 255, 255, .8);
            --glass-text: #33405e;
        }

        html body .site-bg.site-bg::after {
            background: linear-gradient(180deg, rgba(245, 248, 253, .35) 0%, rgba(245, 248, 253, .55) 45%, rgba(245, 248, 253, .72) 100%);
        }

        @auth
            @if (auth()->user()->prefersDarkMode())
                html body {
                    --glass-bg: linear-gradient(135deg, rgba(255, 255, 255, .16) 0%, rgba(255, 255, 255, .06) 100%);
                    --glass-border: rgba(255, 255, 255, .34);
                    --glass-shine: rgba(255, 255, 255, .28);
                    --glass-text: #d3ddf0;
                }

                /* Navy-to-gold veil thin enough for the campus photo to show through the glass (same as Book a Facility) */
                html body .site-bg.site-bg.site-bg.site-bg::after {
                    background: linear-gradient(110deg, rgba(10, 23, 54, .84) 0%, rgba(19, 35, 74, .80) 40%, rgba(52, 58, 82, .74) 72%, rgba(138, 106, 48, .74) 100%);
                }

                /* Photo placeholder, admin note and booking notice as clear glass too */
                html body main .art:not(.has-photo),
                html body main .admin-note,
                html body main .notice {
                    background: linear-gradient(135deg, rgba(255, 255, 255, .14) 0%, rgba(255, 255, 255, .05) 100%) !important;
                    border-color: rgba(255, 255, 255, .3) !important;
                    -webkit-backdrop-filter: blur(22px) saturate(1.4);
                    backdrop-filter: blur(22px) saturate(1.4);
                    box-shadow: 0 10px 30px rgba(12, 39, 80, .16), inset 0 1px 0 rgba(255, 255, 255, .22);
                }

                html body main .notice { border-left-color: var(--gold) !important; }

                /* Dark blue line a little brighter so it still shows on the dark page */
                html body main .detail::before,
                html body main .art.has-photo::before,
                html body main .thumb.active::before {
                    background: conic-gradient(from var(--neon-angle), rgba(47, 95, 176, .6) 0deg, rgba(47, 95, 176, .6) 190deg, #1d4a8c 245deg, #3d6fc0 290deg, #7fa6e8 330deg, rgba(47, 95, 176, .6) 360deg);
                }

                html body main .detail::after { box-shadow: 0 0 14px rgba(47, 95, 176, .55), 0 0 32px rgba(29, 74, 140, .35); }
                html body main .detail:hover::after { box-shadow: 0 0 20px rgba(61, 111, 192, .75), 0 0 46px rgba(29, 74, 140, .45); }
            @endif
        @endauth

        html body .details .detail {
            background: var(--glass-bg);
            border-color: var(--glass-border);
            -webkit-backdrop-filter: blur(22px) saturate(1.4);
            backdrop-filter: blur(22px) saturate(1.4);
            box-shadow: 0 10px 30px rgba(12, 39, 80, .16), inset 0 1px 0 var(--glass-shine);
        }

        html body .details .detail small { color: var(--glass-text); }

        @auth
            @if (auth()->user()->prefersDarkMode())
                html body .details .detail small { color: var(--gold); }
            @endif
        @endauth
    </style>
</head>

<body>

    <!-- NAVIGATION -->

    @include('partials.nav', ['active' => $facility->isWalkIn() ? 'walk-in' : 'book'])

    <main class="page">

        <!-- BACK BUTTON -->

        <a class="back"
           href="{{ $facility->isWalkIn() ? route('facilities.walk-in') : route('home') }}"
           aria-label="{{ $facility->isWalkIn() ? __('Back to Explore') : __('Back to facilities') }}">{{ __('← Back') }}</a>

        <div class="facility-layout">

            <!-- FACILITY IMAGE -->

            @php($photos = $facility->galleryUrls())

            <div>
                <div @class(['art', 'has-photo' => $photos])>
                    @if ($photos)
                        <img src="{{ $photos[0] }}" alt="{{ $facility->name }}" id="mainPhoto">
                    @else
                        <x-icon name="building" stroke-width="1.15" />
                    @endif
                </div>

                @if (count($photos) > 1)
                    <div class="thumbs" aria-label="More photos">
                        @foreach ($photos as $photo)
                            <button type="button" @class(['thumb', 'active' => $loop->first]) data-photo="{{ $photo }}" aria-label="{{ __('Show photo :number', ['number' => $loop->iteration]) }}">
                                <img src="{{ $photo }}" alt="" loading="lazy">
                            </button>
                        @endforeach
                    </div>
                @endif
            </div>

            <!-- FACILITY INFORMATION -->

            <div class="facility-info">

                <span class="label">
                    {{ __($facility->category) }}
                </span>

                <h1>
                    {{ $facility->name }}
                </h1>

                <p class="description">
                    {{ $facility->description ?: __('Facility description is not available yet.') }}
                </p>

                <!-- FACILITY DETAILS -->

                <div class="details">

                    <div class="detail">

                        <small><x-icon name="pin" /> {{ __('Location') }}</small>

                        <strong>
                            {{ $facility->location }}
                        </strong>

                    </div>

                    <div class="detail">

                        <small><x-icon name="university" /> {{ __('Campus') }}</small>

                        <strong>
                            {{ $facility->campus?->value }} · {{ $facility->campus?->fullName() }}
                        </strong>

                    </div>

                    @if ($facility->setting)
                        <div class="detail">

                            <small><x-icon :name="$facility->setting === \App\Enums\FacilitySetting::Indoor ? 'home' : 'tree'" /> {{ __('Space') }}</small>

                            <strong>
                                {{ $facility->setting->label() }}
                            </strong>

                        </div>
                    @endif

                    @if ($facility->isWalkIn())
                        <div class="detail">

                            <small><x-icon name="clock" /> {{ __('Opening hours') }}</small>

                            <strong>
                                {{ $facility->openingHours() ?? __('Not specified') }}
                            </strong>

                        </div>
                    @else
                        <div class="detail">

                            <small><x-icon name="users" /> {{ __('Capacity') }}</small>

                            <strong>
                                {{ $facility->capacity
                                    ? __(':count people', ['count' => $facility->capacity])
                                    : __('Not specified') }}
                            </strong>

                        </div>

                        <div class="detail">

                            <small><x-icon name="clock" /> {{ __('Booking hours') }}</small>

                            <strong>
                                {{ $facility->bookingHoursLabel() }}
                            </strong>

                        </div>

                        <div class="detail">

                            <small>{{ __('Availability') }}</small>

                            <strong class="{{ $facility->is_available ? 'available' : 'unavailable' }}">
                                {{ $facility->is_available
                                    ? __('Listed as available')
                                    : __('Currently unavailable') }}
                            </strong>

                        </div>
                    @endif

                </div>

                <!-- BOOKING NOTICE -->

                @if ($facility->isWalkIn())
                    @php($isOpenNow = $facility->isOpenNow())

                    <div class="walkin-panel">

                        <strong><x-icon name="check" /> {{ __('No booking needed – just walk in') }}</strong>

                        {{ __('This space is open to all UPSI students. Come any time during opening hours.') }}

                        <span class="walkin-status">
                            @if (! $facility->is_available)
                                <span class="walkin-open closed">{{ __('Currently closed') }}</span>
                            @elseif ($facility->isClosedOn(today()))
                                <span class="walkin-open closed">{{ __('Closed today') }}</span>
                            @elseif ($isOpenNow !== null)
                                <span @class(['walkin-open', 'closed' => ! $isOpenNow])>{{ $isOpenNow ? __('Open now') : __('Closed now') }}</span>
                            @endif
                        </span>

                    </div>
                @elseif (auth()->user()?->role !== 'admin')
                    <div class="notice">

                        <strong>{{ __('Before submitting your booking') }}</strong>

                        {{ __('Please select your preferred booking date and time. Your booking request will be submitted for approval.') }}

                    </div>
                @endif

                <!-- CLOSED DAYS & HOLIDAYS -->

                @php($closedWeekdayNames = $facility->closedWeekdayNames())
                @php($upcomingHolidays = $facility->upcomingHolidays()->take(5))
                @php($closedTodayReason = $facility->closureReasonOn(today()))

                @if ($closedWeekdayNames || $upcomingHolidays->isNotEmpty())
                    <div class="closed-days">
                        <strong>{{ __('Closed days') }}</strong>

                        @if ($closedTodayReason)
                            <div class="closed-today">{{ __('Closed today · :reason', ['reason' => $closedTodayReason]) }}</div>
                        @endif

                        @if ($closedWeekdayNames)
                            <div>{{ __('Every :days', ['days' => $closedWeekdayNames]) }}</div>
                        @endif

                        @if ($upcomingHolidays->isNotEmpty())
                            <div class="closed-days-sub">{{ __('Upcoming holidays') }}</div>
                            <ul>
                                @foreach ($upcomingHolidays as $holiday)
                                    <li>{{ $holiday->dateRange() }} · {{ $holiday->label() }}</li>
                                @endforeach
                            </ul>
                        @endif
                    </div>
                @endif

                <!-- BOOKING BUTTON -->

                @if (auth()->user()?->role === 'admin')

                    <p class="admin-note">You are viewing this page as an admin. Admins manage facilities but cannot make bookings.</p>

                    <a href="{{ route('admin.facilities.edit', $facility) }}" class="button">
                        Edit this facility
                    </a>

                @elseif ($facility->isWalkIn())

                    {{-- Walk-in spaces have no booking button --}}

                @elseif ($facility->is_available && auth()->guest())

                    {{-- Guests can look around; the booking form asks them to log in first and then brings them back --}}
                    <a
                        href="{{ route('bookings.create', $facility) }}"
                        class="button"
                    >
                        Log in to Book →
                    </a>

                    <p class="guest-note">
                        You need a UPSI student account to book.
                        New here? <a href="{{ route('register') }}">Register with your UPSI email</a>
                    </p>

                @elseif ($facility->is_available)

                    <a
                        href="{{ route('bookings.create', $facility) }}"
                        class="button"
                    >
                        {{ __('Request a Booking →') }}
                    </a>

                @else

                    <a
                        href="#"
                        class="button disabled"
                        aria-disabled="true"
                    >
                        {{ __('Facility Currently Unavailable') }}
                    </a>

                @endif

            </div>

        </div>

    </main>

    <footer>
        {{ __('BOOKIFY · Smart Web-Based Facility Booking System in UPSI') }}
    </footer>

    <script>
        // Click a small photo to show it big
        document.querySelectorAll('.thumb').forEach(thumb => {
            thumb.addEventListener('click', () => {
                document.getElementById('mainPhoto').src = thumb.dataset.photo;
                document.querySelectorAll('.thumb').forEach(other => other.classList.toggle('active', other === thumb));
            });
        });
    </script>

</body>
</html>
