@extends('layouts.app', ['active' => 'bookings'])

@section('title', 'My Bookings')

@section('styles')
    .summary {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 16px;
        margin-bottom: 28px;
    }

    .summary .card { padding: 20px 22px; }
    .summary .title { color: var(--muted); font-size: 13px; font-weight: 600; margin-bottom: 6px; }
    .summary .number { font-size: 30px; font-weight: 700; color: var(--primary); }
    .summary .pending .number { color: #b7791f; }
    .summary .approved .number { color: var(--green); }
    .summary .rejected .number { color: var(--red); }

    .toolbar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 16px;
        flex-wrap: wrap;
        margin-bottom: 18px;
    }

    .toolbar h2 { font-family: 'Source Serif 4', serif; color: var(--primary); font-size: 24px; }

    .chips { display: flex; gap: 8px; flex-wrap: wrap; }

    .chip {
        border: 1px solid var(--line);
        background: var(--white);
        color: var(--muted);
        border-radius: 999px;
        padding: 8px 16px;
        font: inherit;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        transition: .2s;
    }

    .chip:hover { color: var(--primary); border-color: var(--primary); }
    .chip.active { background: var(--primary); border-color: var(--primary); color: #fff; }

    .booking-list {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
        gap: 18px;
    }

    .booking {
        background: var(--white);
        border: 1px solid var(--line);
        border-left: 5px solid var(--yellow);
        border-radius: 14px;
        padding: 22px;
        box-shadow: 0 6px 20px rgba(20, 34, 59, .05);
    }

    .booking[data-status="approved"] { border-left-color: var(--green); }
    .booking[data-status="rejected"] { border-left-color: var(--red); }

    .booking-head {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 12px;
        padding-bottom: 14px;
        margin-bottom: 14px;
        border-bottom: 1px solid var(--line);
    }

    .booking h3 { color: var(--primary); font-size: 18px; margin-bottom: 3px; }
    .booking .category { color: var(--muted); font-size: 13px; }

    .booking dl { display: grid; grid-template-columns: auto 1fr; gap: 8px 12px; font-size: 14px; }
    .booking dt { color: var(--muted); }
    .booking dd { font-weight: 500; overflow-wrap: anywhere; }

    .booking .submitted { margin-top: 14px; font-size: 12px; color: var(--muted); }

    .empty {
        text-align: center;
        padding: 50px 24px;
    }

    .empty .icon { font-size: 40px; margin-bottom: 10px; }
    .empty h3 { color: var(--primary); margin-bottom: 6px; }
    .empty p { color: var(--muted); margin-bottom: 20px; }

    .no-match { display: none; color: var(--muted); padding: 30px 0; text-align: center; }

    @media (max-width: 767px) {
        .summary { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        .booking-list { grid-template-columns: 1fr; }
    }
@endsection

@section('content')
    @php
        $counts = [
            'all' => $bookings->count(),
            'pending' => $bookings->where('status', 'pending')->count(),
            'approved' => $bookings->where('status', 'approved')->count(),
            'rejected' => $bookings->where('status', 'rejected')->count(),
        ];
    @endphp

    <header class="page-hero">
        <span class="label">Booking History</span>
        <h1>My Bookings</h1>
        <p>Track the status of your facility booking requests. Only you can see the bookings on this page.</p>
    </header>

    <main class="page">
        <section class="summary">
            <div class="card"><p class="title">Total requests</p><div class="number">{{ $counts['all'] }}</div></div>
            <div class="card pending"><p class="title">Pending</p><div class="number">{{ $counts['pending'] }}</div></div>
            <div class="card approved"><p class="title">Approved</p><div class="number">{{ $counts['approved'] }}</div></div>
            <div class="card rejected"><p class="title">Rejected</p><div class="number">{{ $counts['rejected'] }}</div></div>
        </section>

        @if ($bookings->isEmpty())
            <div class="card empty">
                <div class="icon">📅</div>
                <h3>No booking requests yet</h3>
                <p>Submit a facility booking request and it will appear here.</p>
                <a class="btn" href="{{ route('home') }}">Explore facilities →</a>
            </div>
        @else
            <div class="toolbar">
                <h2>Your requests</h2>

                <div class="chips" role="group" aria-label="Filter by status">
                    <button type="button" class="chip active" data-filter="all">All ({{ $counts['all'] }})</button>
                    <button type="button" class="chip" data-filter="pending">Pending ({{ $counts['pending'] }})</button>
                    <button type="button" class="chip" data-filter="approved">Approved ({{ $counts['approved'] }})</button>
                    <button type="button" class="chip" data-filter="rejected">Rejected ({{ $counts['rejected'] }})</button>
                </div>
            </div>

            <div class="booking-list">
                @foreach ($bookings as $booking)
                    <article class="booking" data-status="{{ $booking->status }}">
                        <div class="booking-head">
                            <div>
                                <h3>{{ $booking->facility?->name ?? 'Facility unavailable' }}</h3>
                                <p class="category">{{ $booking->facility?->category ?? 'Facility' }}</p>
                            </div>
                            <span class="status {{ $booking->status }}">{{ $booking->status }}</span>
                        </div>

                        <dl>
                            <dt>📅 Date</dt>
                            <dd>{{ $booking->booking_date->format('d M Y') }}</dd>

                            <dt>🕒 Time</dt>
                            <dd>{{ substr($booking->start_time, 0, 5) }} – {{ substr($booking->end_time, 0, 5) }}</dd>

                            <dt>📍 Location</dt>
                            <dd>{{ $booking->facility?->location ?? 'Not available' }}</dd>

                            <dt>📝 Purpose</dt>
                            <dd>{{ $booking->purpose }}</dd>
                        </dl>

                        <p class="submitted">Submitted {{ $booking->created_at?->format('d M Y, h:i A') }}</p>
                    </article>
                @endforeach
            </div>

            <p class="no-match" id="no-match">No bookings with this status.</p>
        @endif
    </main>

    <script>
        document.querySelectorAll('.chip').forEach(function (chip) {
            chip.addEventListener('click', function () {
                const filter = chip.dataset.filter;
                let visible = 0;

                document.querySelectorAll('.chip').forEach(c => c.classList.toggle('active', c === chip));
                document.querySelectorAll('.booking').forEach(function (card) {
                    const show = filter === 'all' || card.dataset.status === filter;
                    card.style.display = show ? '' : 'none';
                    if (show) { visible++; }
                });

                document.getElementById('no-match').style.display = visible ? 'none' : 'block';
            });
        });
    </script>
@endsection
