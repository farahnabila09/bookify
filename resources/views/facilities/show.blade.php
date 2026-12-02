
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ $facility->name }} | BOOKIFY</title>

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

        /* NAVIGATION */

        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            padding: 18px 8%;
            background: var(--white);
            border-bottom: 1px solid var(--line);
        }

        .logo {
            font-family: 'Source Serif 4', serif;
            font-size: 27px;
            font-weight: 800;
            color: var(--primary);
            text-decoration: none;
            letter-spacing: 1px;
        }

        .logo span {
            color: var(--red);
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 30px;
        }

        .nav-links a {
            text-decoration: none;
            color: var(--muted);
            font-size: 14px;
            font-weight: 600;
        }

        .nav-links a:hover,
        .nav-links a.active {
            color: var(--primary);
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
            text-decoration: none;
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
            border-radius: 6px;
            padding: 7px 12px;
            font-size: 12px;
            font-weight: 700;
            margin-bottom: 16px;
        }

        h1 {
            font-family: 'Source Serif 4', serif;
            font-size: clamp(30px, 4vw, 40px);
            line-height: 1.2;
            color: var(--primary-dark);
            margin-bottom: 15px;
        }

        .description {
            color: var(--muted);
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

        /* RESPONSIVE */

        @media (max-width: 800px) {
            .navbar {
                padding: 16px 6%;
            }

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
            .navbar {
                flex-direction: column;
                gap: 15px;
            }

            .nav-links {
                gap: 22px;
            }

            .nav-links a {
                font-size: 12px;
            }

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
    </style>
</head>

<body>

    <!-- NAVIGATION -->

    <nav class="navbar">

        <a href="{{ route('home') }}" class="logo">
            BOOK<span>IFY</span>
        </a>

        <div class="nav-links">

            <a href="{{ route('home') }}">
                Explore
            </a>

            <a href="{{ route('bookings.index') }}">
                My Bookings
            </a>

            <a href="{{ route('home') }}#about">
                About
            </a>

        </div>

    </nav>

    <main class="page">

        <!-- BACK BUTTON -->

        <a class="back" href="{{ route('home') }}">
            ← Back to Explore
        </a>

        <div class="facility-layout">

            <!-- FACILITY IMAGE -->

            <div class="art">
                🏢
            </div>

            <!-- FACILITY INFORMATION -->

            <div class="facility-info">

                <span class="label">
                    {{ $facility->category }}
                </span>

                <h1>
                    {{ $facility->name }}
                </h1>

                <p class="description">
                    {{ $facility->description ?: 'Facility description is not available yet.' }}
                </p>

                <!-- FACILITY DETAILS -->

                <div class="details">

                    <div class="detail">

                        <small>📍 Location</small>

                        <strong>
                            {{ $facility->location }}
                        </strong>

                    </div>

                    <div class="detail">

                        <small>👥 Capacity</small>

                        <strong>
                            {{ $facility->capacity
                                ? $facility->capacity . ' people'
                                : 'Not specified' }}
                        </strong>

                    </div>

                    <div class="detail">

                        <small>Availability</small>

                        <strong class="{{ $facility->is_available ? 'available' : 'unavailable' }}">
                            {{ $facility->is_available
                                ? 'Listed as available'
                                : 'Currently unavailable' }}
                        </strong>

                    </div>

                </div>

                <!-- BOOKING NOTICE -->

                <div class="notice">

                    <strong>Before submitting your booking</strong>

                    Please select your preferred booking date and time.
                    Your booking request will be submitted for approval.

                </div>

                <!-- BOOKING BUTTON -->

                @if ($facility->is_available)

                    <a
                        href="{{ route('bookings.create', $facility) }}"
                        class="button"
                    >
                        Request a Booking →
                    </a>

                @else

                    <a
                        href="#"
                        class="button disabled"
                        aria-disabled="true"
                    >
                        Facility Currently Unavailable
                    </a>

                @endif

            </div>

        </div>

    </main>

    <footer>
        BOOKIFY · Smart Web-Based Facility Booking System in UPSI
    </footer>

</body>
</html>
