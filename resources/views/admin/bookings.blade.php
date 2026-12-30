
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
            grid-template-columns: repeat(6, 1fr);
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

        .stat-card.expired .stat-number {
            color: #4a5568;
        }

        .stat-card.cancelled .stat-number {
            color: #5b3d99;
        }

        /* Link to the separate Most Booked Facilities page */
        .stats-link {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            margin-bottom: 35px;
            padding: 18px 22px;
            background: #ffffff;
            border: 1px solid #e4e9f2;
            border-radius: 16px;
            color: #5f6d85;
            font-size: 14px;
            text-decoration: none;
            transition: border-color .2s, box-shadow .2s;
        }

        .stats-link strong {
            display: block;
            color: #173f78;
            font-family: 'Source Serif 4', serif;
            font-size: 19px;
            margin-bottom: 2px;
        }

        .stats-link > span:last-child { color: #173f78; font-size: 22px; font-weight: 700; }
        .stats-link:hover { border-color: #173f78; box-shadow: 0 8px 20px rgba(23, 63, 120, .10); }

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

        .status.expired {
            background: #eceef2;
            color: #4a5568;
        }

        .status.cancelled {
            background: #f1ecfa;
            color: #5b3d99;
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

        /* Red: past 20 of the 24 hours (or overdue). Amber: past the halfway point. */
        .booking.overdue,
        .booking.urgent {
            border: 2px solid var(--red);
            box-shadow: 0 4px 16px rgba(198, 40, 40, 0.12);
        }

        .booking.warning {
            border: 2px solid #e0a106;
        }

        .deadline {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 10px 12px;
            border-radius: 8px;
            margin-bottom: 15px;
            font-size: 13px;
            font-weight: 600;
            background: #f2f5fa;
            color: var(--muted);
        }

        .deadline {
            flex-wrap: wrap;
            line-height: 1.5;
        }

        .deadline.overdue,
        .deadline.urgent {
            background: #fff0f0;
            color: #b42318;
        }

        .deadline.warning {
            background: #fff3d6;
            color: #946200;
        }

        .review-alert {
            background: #fff0f0;
            color: #b42318;
            border: 1px solid #fcd4d4;
            border-left: 5px solid var(--red);
            padding: 15px 18px;
            border-radius: 10px;
            margin-bottom: 22px;
            font-size: 14px;
            line-height: 1.6;
        }

        .review-alert.warning {
            background: #fff8e6;
            color: #7a5200;
            border-color: #f6dfa3;
            border-left-color: #e0a106;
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
            text-decoration: underline;
            text-decoration-thickness: 2px;
            text-underline-offset: 5px;
            font-size: 13px;
            font-weight: 600;
            margin-top: 30px;
        }

        @media (max-width: 850px) {
            .stats {
                grid-template-columns: repeat(3, 1fr);
            }

            .booking-list {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 520px) {



            .container {
                padding: 28px 16px 45px;
            }

            h1 {
                font-size: 28px;
            }

            .dashboard-tag {
                display: none;
            }

            .stats {
                grid-template-columns: repeat(2, 1fr);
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
        /* Reject pop-up: the admin must give the student a reason */
        .reject-backdrop {
            position: fixed;
            inset: 0;
            z-index: 1000;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            background: rgba(12, 39, 80, 0.45);
        }

        .reject-backdrop[hidden] { display: none; }

        .reject-modal {
            width: 100%;
            max-width: 520px;
            max-height: calc(100vh - 40px);
            overflow-y: auto;
            display: flex;
            flex-direction: column;
            gap: 16px;
            padding: 26px;
            border-radius: 16px;
            background: #ffffff;
            color: var(--ink, #14223b);
            box-shadow: 0 20px 50px rgba(12, 39, 80, 0.3);
        }

        .reject-modal h2 { font-family: 'Source Serif 4', serif; font-size: 22px; color: #0c2750; margin: 0; }
        .reject-summary { color: #5f6d85; font-size: 13px; margin-top: 4px; }

        .reject-modal fieldset { border: none; padding: 0; margin: 0; }
        .reject-modal legend,
        .reject-note-label { font-size: 14px; font-weight: 600; margin-bottom: 8px; }

        .reject-reasons { display: flex; flex-wrap: wrap; gap: 8px; }

        .reject-reason input { position: absolute; opacity: 0; pointer-events: none; }

        .reject-reason span {
            display: inline-flex;
            align-items: center;
            min-height: 38px;
            padding: 8px 12px;
            border: 1px solid #dbe3ef;
            border-radius: 20px;
            color: #3f4d66;
            font-size: 13px;
            cursor: pointer;
        }

        .reject-reason input:checked + span { border: 1.5px solid #173f78; background: #eef4ff; color: #173f78; font-weight: 600; }
        .reject-reason input:focus-visible + span { outline: 3px solid #f5c542; outline-offset: 2px; }

        .reject-modal textarea {
            width: 100%;
            min-height: 90px;
            padding: 10px 12px;
            border: 1px solid #dbe3ef;
            border-radius: 10px;
            font: inherit;
            font-size: 14px;
            line-height: 1.5;
            resize: vertical;
        }

        .reject-note-meta { display: flex; justify-content: space-between; gap: 10px; color: #5f6d85; font-size: 12px; margin-top: 6px; }
        .reject-error { color: #b42318; font-size: 13px; font-weight: 600; }
        .reject-error[hidden] { display: none; }

        .reject-buttons { display: flex; gap: 10px; }

        .reject-buttons button {
            flex: 1;
            padding: 12px;
            border-radius: 9px;
            font-family: inherit;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
        }

        .reject-keep { border: 1px solid #dbe3ef; background: #ffffff; color: #173f78; }
        .reject-keep:hover { background: #f5f8fd; }
        .reject-confirm { border: none; background: #b3261e; color: #ffffff; }
        .reject-confirm:hover { background: #8f1d17; }

        .rejection-reason { display: block; margin-top: 6px; font-weight: 500; }
        .rejection-reason em { display: block; margin-top: 2px; }

        @media (max-width: 520px) {
            .reject-buttons { flex-direction: column-reverse; }
        }

        /* Status boxes filter the booking list; the selected box turns solid gold (same as My Bookings) */
        button.stat-card {
            width: 100%;
            font: inherit;
            color: inherit;
            cursor: pointer;
            transition: transform .15s, box-shadow .15s;
        }

        button.stat-card:hover { transform: translateY(-2px); }
        button.stat-card:focus-visible { outline: 3px solid #f5c542; outline-offset: 3px; }

        html body .stats .stat-card.is-active {
            background: #f5c542 !important;
            border-color: #e2b13c !important;
            -webkit-backdrop-filter: none;
            backdrop-filter: none;
            box-shadow: 0 12px 28px rgba(217, 164, 46, .35) !important;
        }

        html body .stats .stat-card.is-active .stat-title { color: #0c2750 !important; font-weight: 700; }
        html body .stats .stat-card.is-active .stat-number { color: #0c2750 !important; }


        .booking-list .filter-empty { grid-column: 1 / -1; }
        .booking-list .filter-empty[hidden] { display: none !important; }
        .booking-list .booking[hidden] { display: none !important; }

        /* Approve pop-up: where the student collects the key */
        html body .bk-frame .approve-key { width: 100%; text-align: left; display: flex; flex-direction: column; gap: 6px; }
        html body .bk-frame .approve-key label { display: flex; align-items: center; gap: 6px; font-size: 13px; font-weight: 700; color: #0c2750; }
        html body .bk-frame .approve-key textarea { width: 100%; box-sizing: border-box; min-height: 64px; padding: 8px 11px; border: 1px solid #c9d5e6; border-radius: 10px; background: #ffffff; color: #14223b; font: inherit; font-size: 13.5px; line-height: 1.5; resize: vertical; }
        html body .bk-frame .approve-key textarea:focus { outline: 3px solid rgba(245, 197, 66, .55); outline-offset: 1px; border-color: #173f78; }
        html body .bk-frame .approve-key-meta { display: flex; justify-content: space-between; gap: 10px; font-size: 12px; color: #4a5a74; }
        html body .bk-frame .approve-key-meta span:last-child { flex: none; white-space: nowrap; }
        @if (auth()->user()->prefersDarkMode())
        html body .bk-frame .approve-key label { color: #ffffff; }
        html body .bk-frame .approve-key textarea { background: rgba(255, 255, 255, .07); border-color: rgba(255, 255, 255, .3); color: #ffffff; }
        html body .bk-frame .approve-key-meta { color: #c3cde0; }
        @endif

        /* Smaller booking cards, three per row on wide screens */
        @media (min-width: 851px) {
            .booking-list { grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 14px; }
            .booking { padding: 16px 17px; border-radius: 12px; }
            .booking-top { margin-bottom: 11px; gap: 8px; }
            .facility-name { font-size: 15.5px; margin-bottom: 3px; }
            .status { padding: 5px 9px; font-size: 10.5px; }
            .details { padding-top: 10px; margin-bottom: 12px; font-size: 12.5px; line-height: 1.7; overflow-wrap: anywhere; }
            .actions { gap: 8px; }
            .actions button { padding: 9px; font-size: 12.5px; }
        }

        @media (min-width: 851px) and (max-width: 1100px) {
            .booking-list { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        }


        @media (prefers-reduced-motion: reduce) {
            button.stat-card { transition: none; }
            button.stat-card:hover { transform: none; }
        }
    </style>
    @include('partials.popup-theme')
</head>

<body>

@php
    $totalCount = $bookings->count();
    $pendingCount = $bookings->where('status', 'pending')->count();
    $approvedCount = $bookings->where('status', 'approved')->count();
    $rejectedCount = $bookings->where('status', 'rejected')->count();
    $expiredCount = $bookings->where('status', 'expired')->count();
    $cancelledCount = $bookings->where('status', 'cancelled')->count();
    $urgentCount = $bookings->filter(fn ($booking) => $booking->isReviewUrgent() || $booking->isReviewOverdue())->count();
    $warningCount = $bookings->filter->isReviewWarning()->count();
    $waitedFor = fn ($moment) => $moment->diffForHumans(syntax: \Carbon\CarbonInterface::DIFF_ABSOLUTE, parts: 2);
@endphp

@include('partials.nav', ['active' => 'admin'])

<main class="container">

    <div class="heading">
        <div>
            <h1>Admin Dashboard</h1>
            <p class="subtitle">Manage and monitor university facility bookings.</p>
        </div>

        <span class="dashboard-tag">UPSI FACILITY MANAGEMENT</span>
    </div>

    @if (session('success'))
        <div class="message" data-bk-alert="success">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="message" data-bk-alert="error" style="background:#fff0f0;color:#b42318;border-color:#fcd4d4;">

            @foreach ($errors->all() as $error)
                <p><x-icon name="alert" /> {{ $error }}</p>
            @endforeach
        </div>
    @endif

    @if ($urgentCount > 0)
        <div class="review-alert">
            <strong><x-icon name="alert" /> Action needed:</strong>
            {{ $urgentCount }} pending {{ Str::plural('request', $urgentCount) }}
            {{ $urgentCount === 1 ? 'is' : 'are' }} about to expire.
            Please approve or reject {{ $urgentCount === 1 ? 'it' : 'them' }} now. Requests with no decision expire automatically.
        </div>
    @endif

    @if ($warningCount > 0)
        <div class="review-alert warning">
            <strong><x-icon name="clock" /> Reminder:</strong>
            {{ $warningCount }} pending {{ Str::plural('request', $warningCount) }}
            {{ $warningCount === 1 ? 'has' : 'have' }} used more than half of {{ $warningCount === 1 ? 'its' : 'their' }} decision time.
        </div>
    @endif

    @php
        $statusBoxes = [
            'all' => ['Total Bookings', $totalCount],
            'pending' => ['Pending', $pendingCount],
            'approved' => ['Approved', $approvedCount],
            'rejected' => ['Rejected', $rejectedCount],
            'expired' => ['Expired', $expiredCount],
            'cancelled' => ['Cancelled', $cancelledCount],
        ];
    @endphp

    <section class="stats" role="group" aria-label="Filter bookings by status">
        @foreach ($statusBoxes as $status => [$label, $count])
            <button type="button"
                    @class(['stat-card', $status => $status !== 'all', 'is-active' => $status === 'all'])
                    data-filter="{{ $status }}"
                    data-label="{{ $label }}"
                    aria-pressed="{{ $status === 'all' ? 'true' : 'false' }}">
                <span class="stat-title">{{ $label }}</span>
                <span class="stat-number">{{ $count }}</span>
            </button>
        @endforeach
    </section>

    <a href="{{ route('admin.statistics') }}" class="stats-link">
        <span>
            <strong>Most Booked Facilities</strong>
            See which facilities students book the most, as a ranked chart.
        </span>
        <span aria-hidden="true">→</span>
    </a>

    <section>

        <div class="section-heading">
            <h2>Booking Approval Management</h2>
            <span class="booking-count" id="bookingCount" data-total="{{ $totalCount }}">
                {{ $totalCount }} booking requests
            </span>
        </div>

        <div class="booking-list">

            @forelse ($bookings as $booking)

                @php
                    $reviewState = match (true) {
                        $booking->isReviewOverdue() => 'overdue',
                        $booking->isReviewUrgent() => 'urgent',
                        $booking->isReviewWarning() => 'warning',
                        default => '',
                    };
                @endphp

                <article class="booking {{ $reviewState }}" data-status="{{ $booking->status }}">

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
                        <strong>Reference:</strong>
                        {{ $booking->reference() }}<br>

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

                        <div class="deadline {{ $reviewState }}">
                            <span>
                                @if ($reviewState === 'overdue')
                                    <x-icon name="alert" /> Decision deadline passed – this request is expiring
                                @elseif ($reviewState === 'urgent')
                                    <x-icon name="alert" /> Expires in {{ $waitedFor($booking->decisionDeadline()) }}
                                @elseif ($reviewState === 'warning')
                                    <x-icon name="clock" /> {{ $waitedFor($booking->decisionDeadline()) }} left to decide
                                @else
                                    <x-icon name="clock" /> {{ $waitedFor($booking->decisionDeadline()) }} left to decide
                                @endif
                            </span>
                            <span style="font-weight:500">Pending for {{ $waitedFor($booking->created_at) }} · decide by {{ $booking->decisionDeadline()->format('D, d M, g:i A') }}</span>
                        </div>

                        <div class="actions">

                            {{-- Approve asks for confirmation in a pop-up first --}}
                            <form method="POST"
                                  action="{{ route('admin.bookings.update', $booking) }}"
                                  data-approve-form
                                  data-key-default="{{ $booking->facility?->key_collection }}"
                                  data-approve-summary="{{ $booking->requester_name }} · {{ $booking->facility?->name ?? 'Facility unavailable' }} · {{ $booking->booking_date->format('D, d M Y') }}, {{ substr($booking->start_time, 0, 5) }} – {{ substr($booking->end_time, 0, 5) }}">
                                @csrf
                                @method('PATCH')

                                <input type="hidden" name="status" value="approved">
                                <input type="hidden" name="key_collection" value="">

                                <button class="approve" type="submit">
                                    Approve
                                </button>
                            </form>

                            {{-- Opens the reject pop-up, which asks for the reason --}}
                            <form>
                                <button class="reject" type="button"
                                        data-reject-booking="{{ $booking->id }}"
                                        data-reject-action="{{ route('admin.bookings.update', $booking) }}"
                                        data-reject-summary="{{ $booking->requester_name }} · {{ $booking->facility?->name ?? 'Facility unavailable' }} · {{ $booking->booking_date->format('D, d M Y') }}, {{ substr($booking->start_time, 0, 5) }} – {{ substr($booking->end_time, 0, 5) }}">
                                    Reject
                                </button>
                            </form>

                        </div>

                    @else

                        <div class="processed">
                            @if ($booking->status === 'expired')
                                Expired {{ $booking->expired_at?->format('d M Y, g:i A') }}: no decision was made in time. It can no longer be approved or rejected.
                            @elseif ($booking->wasCancelledForFacilityRemoval())
                                Cancelled {{ $booking->cancelled_at?->format('d M Y, g:i A') }} because the facility was deleted. The student was emailed other free rooms.
                            @elseif ($booking->status === 'cancelled')
                                Cancelled by the student {{ $booking->cancelled_at?->format('d M Y, g:i A') }}. The time slot was released.
                                @if ($booking->cancellation_reason)
                                    <br><span style="font-weight:500">Reason: {{ $booking->cancellation_reason }}</span>
                                @endif
                            @else
                                This booking has been {{ $booking->status }}.
                                @if ($booking->status === 'approved' && $booking->key_collection)
                                    <span class="rejection-reason"><x-icon name="key" /> Key: {{ $booking->key_collection }}</span>
                                @endif
                                @if ($booking->status === 'rejected' && $booking->rejection_reason)
                                    <span class="rejection-reason">Reason: {{ $booking->rejection_reason }}@if ($booking->rejection_note)<em>“{{ $booking->rejection_note }}”</em>@endif</span>
                                @endif
                            @endif
                        </div>

                    @endif

                </article>

            @empty

                <div class="empty">
                    <h3>No Booking Requests</h3>
                    <p>There are currently no facility booking requests.</p>
                </div>

            @endforelse

            <div class="empty filter-empty" id="filterEmpty" hidden>
                <p>No <span id="filterEmptyName">matching</span> bookings right now.</p>
            </div>

        </div>

    </section>

    <a href="{{ route('home') }}" class="back-link" aria-label="Back to facilities">
        ← Back
    </a>

</main>

{{-- Reject pop-up, shared by every pending booking --}}
<div class="reject-backdrop bk-backdrop" id="rejectModal" role="dialog" aria-modal="true" aria-labelledby="rejectTitle" hidden
     data-reopen="{{ $errors->hasAny(['rejection_reason', 'rejection_note']) ? old('reject_booking') : '' }}">
  <div class="bk-frame is-wide">
    @include('partials.popup-decor')
    <form class="reject-modal bk-inner is-form" method="POST" action="" id="rejectForm">
        @include('partials.popup-icon', ['icon' => 'document-x', 'tone' => 'red'])
        <h2 id="rejectTitle" class="bk-title">Reject this booking?</h2>
        <span class="bk-line" aria-hidden="true"></span>

        <div class="bk-info">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="3"/><path d="M8 3v4M16 3v4M3 10h18"/></svg>
            <p class="reject-summary" id="rejectSummary"></p>
        </div>

        @csrf
        @method('PATCH')
        <input type="hidden" name="status" value="rejected">
        <input type="hidden" name="reject_booking" id="rejectBooking" value="{{ old('reject_booking') }}">

        <fieldset>
            <legend>Reason (shown to the student) *</legend>
            <div class="reject-reasons bk-reasons">
                @foreach (\App\Models\Booking::REJECTION_REASONS as $reason)
                    <label class="reject-reason">
                        <input type="radio" name="rejection_reason" value="{{ $reason }}" required @checked(old('rejection_reason') === $reason)>
                        <span>{{ $reason }}</span>
                    </label>
                @endforeach
            </div>
        </fieldset>

        <div>
            <label class="reject-note-label" for="rejectNote">Note to the student <span id="rejectNoteHint">(optional)</span></label>
            <textarea id="rejectNote" name="rejection_note" maxlength="500" placeholder="For example: another time or facility that is free.">{{ old('rejection_note') }}</textarea>
            <div class="reject-note-meta">
                <span>The student sees this in My Bookings and in the email.</span>
                <span id="rejectCount">0 / 500</span>
            </div>
        </div>

        <p class="reject-error" id="rejectError" role="alert" @if (! $errors->hasAny(['rejection_reason', 'rejection_note'])) hidden @endif>
            {{ $errors->first('rejection_reason') ?: $errors->first('rejection_note') }}
        </p>

        <div class="reject-buttons bk-btns">
            <button type="button" class="reject-keep bk-btn2" data-reject-close><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><circle cx="12" cy="12" r="9.5"/><path d="M12 7v5l3 2"/></svg>Keep pending</button>
            <button type="submit" class="reject-confirm bk-btn1 is-danger"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true"><circle cx="12" cy="12" r="9.5"/><path d="M8.5 8.5l7 7M15.5 8.5l-7 7"/></svg>Reject booking</button>
        </div>
    </form>
  </div>
</div>

{{-- "Approve this booking?" confirmation pop-up --}}
<div class="reject-backdrop bk-backdrop" id="approveModal" role="dialog" aria-modal="true" aria-labelledby="approveTitle" hidden>
  <div class="bk-frame">
    @include('partials.popup-decor')
    <div class="bk-inner">
        @include('partials.popup-icon', ['icon' => 'calendar-check'])
        <h2 id="approveTitle" class="bk-title">Approve this booking?</h2>
        <span class="bk-line" aria-hidden="true"></span>

        <div class="bk-info">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="3"/><path d="M8 3v4M16 3v4M3 10h18"/></svg>
            <p id="approveSummary"></p>
        </div>

        <div class="approve-key">
            <label for="approveKey"><x-icon name="key" /> Where to collect the key <span style="font-weight: 500">(optional)</span></label>
            <textarea id="approveKey" maxlength="500" rows="2" placeholder="e.g. Pejabat Pengurusan Kompleks Sukan, front counter. Show your student card."></textarea>
            <div class="approve-key-meta">
                <span id="approveKeyHint">The student sees this in My Bookings, the email and the booking proof.</span>
                <span id="approveKeyCount">0 / 500</span>
            </div>
        </div>

        <p class="bk-sub">The student will see the approval in My Bookings and get an email.</p>

        <div class="bk-btns">
            <button type="button" class="bk-btn2" data-approve-close><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><circle cx="12" cy="12" r="9.5"/><path d="M12 7v5l3 2"/></svg>Keep pending</button>
            <button type="button" class="bk-btn1 is-success" id="approveConfirm"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9.5"/><path d="M8 12.5l2.8 2.8L16.5 9.5"/></svg>Yes, approve</button>
        </div>
    </div>
  </div>
</div>

<script>
    /*
     * "Approve" opens a confirmation pop-up; the booking is only approved
     * when the admin presses "Yes, approve".
     */
    (function () {
        const modal = document.getElementById('approveModal');
        const confirmButton = document.getElementById('approveConfirm');
        const keyField = document.getElementById('approveKey');
        const keyCount = document.getElementById('approveKeyCount');
        const keyHint = document.getElementById('approveKeyHint');
        let pendingForm = null;

        function updateKeyCount() {
            keyCount.textContent = keyField.value.length + ' / 500';
        }

        keyField.addEventListener('input', updateKeyCount);
        let opener = null;

        if (!modal) {
            return;
        }

        function close() {
            window.BookifyPopup.hide(modal, () => {
                modal.hidden = true;
                pendingForm = null;

                if (opener) {
                    opener.focus();
                }
            });
        }

        document.querySelectorAll('[data-approve-form]').forEach(form => {
            form.addEventListener('submit', event => {
                event.preventDefault();
                pendingForm = form;
                opener = form.querySelector('button');
                document.getElementById('approveSummary').textContent = form.dataset.approveSummary;
                keyField.value = form.dataset.keyDefault || '';
                keyHint.textContent = keyField.value
                    ? 'Filled in from the facility settings. Change it for this booking if needed.'
                    : 'The student sees this in My Bookings, the email and the booking proof.';
                updateKeyCount();
                modal.hidden = false;
                window.BookifyPopup.play('info');
                confirmButton.focus();
            });
        });

        confirmButton.addEventListener('click', () => {
            if (pendingForm) {
                confirmButton.disabled = true;
                pendingForm.querySelector('input[name="key_collection"]').value = keyField.value.trim();
                pendingForm.submit();
            }
        });

        modal.querySelector('[data-approve-close]').addEventListener('click', close);
        modal.addEventListener('click', event => {
            if (event.target === modal) {
                close();
            }
        });
        modal.addEventListener('keydown', event => {
            if (event.key === 'Escape') {
                close();
            }
        });
    })();
</script>

<script>

    (function () {
        const modal = document.getElementById('rejectModal');
        const form = document.getElementById('rejectForm');
        const note = document.getElementById('rejectNote');
        const count = document.getElementById('rejectCount');
        const noteHint = document.getElementById('rejectNoteHint');
        const error = document.getElementById('rejectError');
        const bookingField = document.getElementById('rejectBooking');
        let opener = null;

        function updateNote() {
            const isOther = form.querySelector('input[name="rejection_reason"]:checked')?.value === 'Other';
            note.required = isOther;
            noteHint.textContent = isOther ? '(required for "Other") *' : '(optional)';
            count.textContent = note.value.length + ' / 500';
        }

        function open(button, keepInput) {
            opener = button;
            form.action = button.dataset.rejectAction;
            bookingField.value = button.dataset.rejectBooking;
            document.getElementById('rejectSummary').textContent = button.dataset.rejectSummary;

            if (!keepInput) {
                form.querySelectorAll('input[name="rejection_reason"]').forEach(input => input.checked = false);
                note.value = '';
                error.hidden = true;
            }

            updateNote();
            modal.hidden = false;
            window.BookifyPopup.play('warning');
            (form.querySelector('input[name="rejection_reason"]:checked') || form.querySelector('input[name="rejection_reason"]')).focus();
        }

        function close() {
            window.BookifyPopup.hide(modal, () => {
                modal.hidden = true;

                if (opener) {
                    opener.focus();
                }
            });
        }

        document.querySelectorAll('[data-reject-booking]').forEach(button => {
            button.addEventListener('click', () => open(button, false));
        });

        form.addEventListener('change', updateNote);
        note.addEventListener('input', updateNote);
        modal.querySelector('[data-reject-close]').addEventListener('click', close);
        modal.addEventListener('click', event => {
            if (event.target === modal) {
                close();
            }
        });
        modal.addEventListener('keydown', event => {
            if (event.key === 'Escape') {
                close();
            }
        });

        // After a validation error, open the pop-up again for the same booking
        const reopen = modal.dataset.reopen && document.querySelector('[data-reject-booking="' + modal.dataset.reopen + '"]');

        if (reopen) {
            open(reopen, true);
        }
    })();
</script>

<script>
    // Status boxes filter the booking list; press the same box again (or Total Bookings) to show everything
    (function () {
        const boxes = [...document.querySelectorAll('.stats [data-filter]')];
        const count = document.getElementById('bookingCount');
        const empty = document.getElementById('filterEmpty');
        const total = Number(count.dataset.total);

        function apply(filter) {
            let visible = 0;

            boxes.forEach(box => {
                const selected = box.dataset.filter === filter;
                box.classList.toggle('is-active', selected);
                box.setAttribute('aria-pressed', String(selected));
            });

            document.querySelectorAll('.booking-list .booking[data-status]').forEach(card => {
                const show = filter === 'all' || card.dataset.status === filter;
                card.hidden = !show;
                if (show) { visible++; }
            });

            count.textContent = filter === 'all'
                ? total + ' booking requests'
                : visible + ' of ' + total + ' booking requests';

            const label = boxes.find(box => box.dataset.filter === filter).dataset.label.toLowerCase();
            document.getElementById('filterEmptyName').textContent = label;
            empty.hidden = !(filter !== 'all' && visible === 0 && total > 0);
        }

        boxes.forEach(box => box.addEventListener('click', () => {
            const current = boxes.find(other => other.classList.contains('is-active')).dataset.filter;
            apply(box.dataset.filter === current ? 'all' : box.dataset.filter);
        }));
    })();
</script>

@include('partials.admin-glass')
</body>

</html>
