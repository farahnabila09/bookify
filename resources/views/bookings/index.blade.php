
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Bookings | BOOKIFY</title>

    <link href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@600;700;800&family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --bg: #f3f1ff;
            --ink: #1c1840;
            --mut: #6b678f;
            --pri: #5b3df5;
            --coral: #ff6b57;
            --line: #e3e0f5;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            background: var(--bg);
            color: var(--ink);
            font-family: 'DM Sans', sans-serif;
        }

        .page {
            max-width: 480px;
            min-height: 100vh;
            margin: auto;
            padding: 25px 20px 40px;
        }

        a { text-decoration: none; }

        .back {
            display: inline-block;
            color: var(--pri);
            font-weight: 700;
            margin-bottom: 22px;
        }

        .logo {
            font-family: 'Baloo 2', sans-serif;
            font-size: 25px;
            font-weight: 800;
            margin-bottom: 22px;
        }

        .logo span { color: var(--coral); }

        h1 {
            font-family: 'Baloo 2', sans-serif;
            font-size: 30px;
            margin-bottom: 6px;
        }

        .subtitle {
            color: var(--mut);
            font-size: 13px;
            line-height: 1.6;
            margin-bottom: 24px;
        }

        .booking {
            background: white;
            border: 1px solid var(--line);
            border-radius: 20px;
            padding: 18px;
            margin-bottom: 15px;
        }

        .booking h2 {
            font-family: 'Baloo 2', sans-serif;
            font-size: 20px;
            margin-bottom: 8px;
        }

        .facility {
            color: var(--pri);
            font-size: 12px;
            font-weight: 700;
            margin-bottom: 13px;
        }

        .detail {
            color: var(--mut);
            font-size: 12px;
            line-height: 1.9;
        }

        .status {
            display: inline-block;
            margin-top: 13px;
            padding: 7px 11px;
            border-radius: 20px;
            background: #fff2d8;
            color: #8a5a00;
            font-size: 11px;
            font-weight: 700;
            text-transform: capitalize;
        }

        .empty {
            background: white;
            border: 1px solid var(--line);
            border-radius: 20px;
            padding: 35px 20px;
            text-align: center;
            color: var(--mut);
            line-height: 1.7;
            font-size: 13px;
        }

        .button {
            display: block;
            text-align: center;
            background: var(--pri);
            color: white;
            padding: 14px;
            border-radius: 14px;
            margin-top: 22px;
            font-weight: 700;
        }
    </style>
</head>
<body>
@include('partials.nav', ['active' => 'bookings'])
<main class="page">

    <a class="back" href="{{ route('home') }}">← Back to Explore</a>

    <div class="logo">BOOK<span>IFY</span></div>

    <h1>My Bookings 📋</h1>
    <p class="subtitle">
        View booking requests recorded in BOOKIFY.
    </p>

    @forelse ($bookings as $booking)
        <article class="booking">
            <h2>
                {{ $booking->facility?->name ?? 'Facility unavailable' }}
            </h2>

            <p class="facility">
                {{ $booking->facility?->category ?? 'Facility' }}
            </p>

            <div class="detail">
                📅 Date:
                {{ $booking->booking_date->format('d M Y') }}
                <br>

                🕒 Time:
                {{ substr($booking->start_time, 0, 5) }}
                –
                {{ substr($booking->end_time, 0, 5) }}
                <br>

                📍 Location:
                {{ $booking->facility?->location ?? 'Not available' }}
                <br>

                📝 Purpose:
                {{ $booking->purpose }}
            </div>

            <span class="status">
                {{ $booking->status }}
            </span>
        </article>
    @empty
        <div class="empty">
            <div style="font-size: 36px; margin-bottom: 10px">📅</div>
            <strong>No booking requests yet</strong>
            <p>Submit a facility booking request to see it here.</p>
        </div>
    @endforelse

    <a class="button" href="{{ route('home') }}">
        Explore facilities →
    </a>

</main>
</body>
</html>
