
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | BOOKIFY</title>

    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans:wght@400;500;600;700&family=Source+Serif+4:wght@600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --bg: #f5f8fd;
            --white: #ffffff;
            --ink: #14223b;
            --muted: #5f6d85;
            --primary: #173f78;
            --primary-dark: #0c2750;
            --red: #c62828;
            --green: #198754;
            --yellow: #f5c542;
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
        }

        .navbar {
            background: var(--white);
            border-bottom: 1px solid var(--line);
            padding: 17px 6%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
        }

        .logo {
            color: var(--primary);
            font-size: 25px;
            font-weight: 700;
            text-decoration: none;
        }

        .logo span {
            color: var(--red);
        }

        .nav-right {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .admin-label {
            color: var(--primary);
            font-size: 13px;
            font-weight: 700;
        }

        .logout-btn {
            background: #fff0f0;
            color: var(--red);
            border: 0;
            padding: 10px 16px;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            font-size: 13px;
        }

        .container {
            max-width: 1200px;
            margin: auto;
            padding: 40px 25px 60px;
        }

        .heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 28px;
            gap: 15px;
        }

        h1 {
            font-family: 'Source Serif 4', serif;
            color: var(--primary);
            font-size: 34px;
            margin-bottom: 7px;
        }

        .subtitle {
            color: var(--muted);
            font-size: 14px;
        }

        .dashboard-tag {
            background: #e9f0fa;
            color: var(--primary);
            padding: 10px 15px;
            border-radius: 9px;
            font-size: 12px;
            font-weight: 700;
        }

        .message {
            background: #e1f5e9;
            color: #146c43;
            border: 1px solid #b7e4c7;
            padding: 14px 18px;
            border-radius: 10px;
            margin-bottom: 22px;
            font-size: 14px;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 17px;
            margin-bottom: 35px;
        }

        .stat-card {
            background: var(--white);
            border: 1px solid var(--line);
            border-radius: 13px;
            padding: 21px;
            box-shadow: 0 3px 12px rgba(20, 34, 59, 0.03);
        }

        .stat-title {
            color: var(--muted);
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 12px;
        }

        .stat-number {
            color: var(--primary);
            font-size: 30px;
            font-weight: 700;
        }

        .stat-card.pending .stat-number {
            color: #b7791f;
        }

        .stat-card.approved .stat-number {
            color: var(--green);
        }

        .stat-card.rejected .stat-number {
            color: var(--red);
        }

        .section-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 18px;
            gap: 12px;
        }

        h2 {
            font-family: 'Source Serif 4', serif;
            font-size: 23px;
            color: var(--primary);
        }

        .booking-count {
            color: var(--muted);
            font-size: 13px;
        }

        .booking-list {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 18px;
        }

        .booking {
            background: var(--white);
            border: 1px solid var(--line);
            border-radius: 13px;
            padding: 22px;
            box-shadow: 0 3px 12px rgba(20, 34, 59, 0.03);
        }

        .booking-top {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 12px;
            margin-bottom: 17px;
        }

        .facility-name {
            font-size: 18px;
            font-weight: 700;
            color: var(--primary);
            margin-bottom: 5px;
        }

        .facility-category {
            color: var(--muted);
            font-size: 12px;
        }

        .status {
            display: inline-block;
            padding: 7px 11px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
            text-transform: capitalize;
            white-space: nowrap;
            background: #fff3d6;
            color: #946200;
        }

        .status.approved {
            background: #e1f5e9;
            color: #146c43;
        }

        .status.rejected {
            background: #fff0f0;
            color: #b42318;
        }

        .details {
            border-top: 1px solid var(--line);
            padding-top: 15px;
            margin-bottom: 17px;
            font-size: 13px;
            line-height: 1.9;
            color: var(--muted);
        }

        .details strong {
            color: var(--ink);
            font-weight: 600;
        }

        .actions {
            display: flex;
            gap: 10px;
        }

        .actions form {
            flex: 1;
        }

        .actions button {
            width: 100%;
            padding: 11px;
            border: none;
            border-radius: 8px;
            font-family: inherit;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            transition: 0.2s;
        }

        .approve {
            background: var(--green);
            color: white;
        }

        .approve:hover {
            background: #146c43;
        }

        .reject {
            background: #fff0f0;
            color: var(--red);
        }

        .reject:hover {
            background: #ffe0e0;
        }

        .processed {
            color: var(--muted);
            font-size: 12px;
            font-weight: 600;
            border-top: 1px solid var(--line);
            padding-top: 14px;
        }

        .empty {
            grid-column: 1 / -1;
            background: var(--white);
            padding: 45px 20px;
            border: 1px solid var(--line);
            border-radius: 13px;
            text-align: center;
            color: var(--muted);
        }

        .empty h3 {
            color: var(--primary);
            margin-bottom: 8px;
        }

        .back-link {
            display: inline-block;
            color: var(--primary);
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
            margin-top: 30px;
        }

        @media (max-width: 850px) {
            .stats {
                grid-template-columns: repeat(2, 1fr);
            }

            .booking-list {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 520px) {
            .navbar {
                padding: 15px 18px;
            }

            .nav-right {
                gap: 10px;
            }

            .admin-label {
                display: none;
            }

            .container {
                padding: 28px 16px 45px;
            }

            h1 {
                font-size: 28px;
            }

            .dashboard-tag {
                display: none;
            }

            .stat-card {
                padding: 16px;
            }

            .stat-number {
                font-size: 25px;
            }

            .booking {
                padding: 17px;
            }

            .booking-top {
                flex-direction: column;
            }
        }
    </style>
</head>

<body>

@php
    $totalCount = $bookings->count();
    $pendingCount = $bookings->where('status', 'pending')->count();
    $approvedCount = $bookings->where('status', 'approved')->count();
    $rejectedCount = $bookings->where('status', 'rejected')->count();
@endphp

<header class="navbar">
    <a href="{{ route('home') }}" class="logo">BOOK<span>IFY</span></a>

    <div class="nav-right">
        <span class="admin-label">ADMIN PANEL</span>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="logout-btn">Logout</button>
        </form>
    </div>
</header>

<main class="container">

    <div class="heading">
        <div>
            <h1>Admin Dashboard</h1>
            <p class="subtitle">Manage and monitor university facility bookings.</p>
        </div>

        <span class="dashboard-tag">UPSI FACILITY MANAGEMENT</span>
    </div>

    @if (session('success'))
        <div class="message">
            {{ session('success') }}
        </div>
    @endif

    <section class="stats">

        <div class="stat-card">
            <p class="stat-title">Total Bookings</p>
            <div class="stat-number">{{ $totalCount }}</div>
        </div>

        <div class="stat-card pending">
            <p class="stat-title">Pending</p>
            <div class="stat-number">{{ $pendingCount }}</div>
        </div>

        <div class="stat-card approved">
            <p class="stat-title">Approved</p>
            <div class="stat-number">{{ $approvedCount }}</div>
        </div>

        <div class="stat-card rejected">
            <p class="stat-title">Rejected</p>
            <div class="stat-number">{{ $rejectedCount }}</div>
        </div>

    </section>

    <section>

        <div class="section-heading">
            <h2>Booking Management</h2>
            <span class="booking-count">
                {{ $totalCount }} booking requests
            </span>
        </div>

        <div class="booking-list">

            @forelse ($bookings as $booking)

                <article class="booking">

                    <div class="booking-top">
                        <div>
                            <h3 class="facility-name">
                                {{ $booking->facility?->name ?? 'Facility unavailable' }}
                            </h3>

                            <p class="facility-category">
                                {{ $booking->facility?->category ?? 'Facility' }}
                            </p>
                        </div>

                        <span class="status {{ $booking->status }}">
                            {{ $booking->status }}
                        </span>
                    </div>

                    <div class="details">
                        <strong>Applicant:</strong>
                        {{ $booking->requester_name }}<br>

                        <strong>Email:</strong>
                        {{ $booking->requester_email }}<br>

                        <strong>Date:</strong>
                        {{ $booking->booking_date->format('d M Y') }}<br>

                        <strong>Time:</strong>
                        {{ substr($booking->start_time, 0, 5) }}
                        – {{ substr($booking->end_time, 0, 5) }}<br>

                        <strong>Location:</strong>
                        {{ $booking->facility?->location ?? 'Not available' }}<br>

                        <strong>Purpose:</strong>
                        {{ $booking->purpose }}
                    </div>

                    @if ($booking->status === 'pending')

                        <div class="actions">

                            <form method="POST"
                                  action="{{ route('admin.bookings.update', $booking) }}">
                                @csrf
                                @method('PATCH')

                                <input type="hidden" name="status" value="approved">

                                <button class="approve" type="submit">
                                    Approve
                                </button>
                            </form>

                            <form method="POST"
                                  action="{{ route('admin.bookings.update', $booking) }}">
                                @csrf
                                @method('PATCH')

                                <input type="hidden" name="status" value="rejected">

                                <button class="reject" type="submit">
                                    Reject
                                </button>
                            </form>

                        </div>

                    @else

                        <div class="processed">
                            This booking has been {{ $booking->status }}.
                        </div>

                    @endif

                </article>

            @empty

                <div class="empty">
                    <h3>No Booking Requests</h3>
                    <p>There are currently no facility booking requests.</p>
                </div>

            @endforelse

        </div>

    </section>

    <a href="{{ route('home') }}" class="back-link">
        ← Back to Explore Facilities
    </a>

</main>

</body>
</html>
