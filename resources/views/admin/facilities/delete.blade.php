@extends('layouts.app')

@section('title', 'Delete '.$facility->name)

@section('styles')
    .danger-card { border-top: 5px solid var(--red); }
    .danger-card h2 { color: var(--red); }

    .booking-row {
        display: grid;
        grid-template-columns: 1.1fr 1.4fr;
        gap: 20px;
        padding: 18px 0;
        border-bottom: 1px solid var(--line);
    }

    .booking-row:last-of-type { border-bottom: 0; }
    .who { font-weight: 700; }
    .when { color: var(--muted); font-size: 14px; margin-top: 4px; line-height: 1.6; }

    .cancel-warning { background: #fff1f0; border: 1px solid #f3b8b3; color: #7a1d17; border-radius: 12px; padding: 12px 14px; font-size: 14px; line-height: 1.5; margin: 6px 0 8px; }
    .suggest-title { font-size: 13px; font-weight: 700; color: var(--primary); margin-bottom: 8px; }
    .suggest-list { list-style: none; margin: 0; padding: 0; display: flex; flex-direction: column; gap: 8px; }
    .suggest-list li { border: 1px solid var(--line); border-radius: 10px; padding: 9px 12px; }
    .suggest-list strong { display: block; font-size: 14px; }
    .suggest-list small { color: var(--muted); }

    .none { color: #8a6400; background: #fff8e1; border-radius: 10px; padding: 10px 12px; font-size: 14px; margin-bottom: 8px; }

    .form-actions { display: flex; gap: 12px; margin-top: 22px; flex-wrap: wrap; }

    @media (max-width: 767px) {
        .booking-row { grid-template-columns: 1fr; }
    }
@endsection

@section('content')
    <header class="page-hero">
        <span class="label">Admin · Facility Management</span>
        <h1>Delete {{ $facility->name }}?</h1>
        <p>Students will no longer see this facility. Past booking history is kept for your records and statistics.</p>
    </header>

    <main class="page">
        @if ($errors->any())
            <div class="alert error">
                @foreach ($errors->all() as $error)
                    <p><x-icon name="alert" /> {{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('admin.facilities.destroy', $facility) }}" class="card danger-card">
            @csrf
            @method('DELETE')

            @if ($bookings->isEmpty())
                <h2>No upcoming bookings</h2>
                <p class="hint">This facility has no pending or approved bookings from today onwards, so it can be deleted safely.</p>
            @else
                <h2>{{ $bookings->count() }} upcoming {{ Str::plural('booking', $bookings->count()) }} will be cancelled</h2>
                <p class="cancel-warning">
                    <strong>No booking is moved for the student.</strong>
                    Each booking below is cancelled, and the student gets an email with the rooms listed here.
                    These rooms are open and free at the same time; booking one is up to the student.
                </p>

                @foreach ($bookings as $booking)
                    @php($options = $suggestions[$booking->id])

                    <div class="booking-row">
                        <div>
                            <div class="who">{{ $booking->requester_name }}</div>
                            <div class="when">
                                <x-icon name="calendar" /> {{ $booking->booking_date->format('D, d M Y') }}<br>
                                <x-icon name="clock" /> {{ substr($booking->start_time, 0, 5) }} – {{ substr($booking->end_time, 0, 5) }}<br>
                                <x-icon name="note" /> {{ $booking->purpose }}<br>
                                <span class="status {{ $booking->status }}">{{ $booking->status }}</span>
                            </div>
                        </div>

                        <div>
                            @if ($options->isEmpty())
                                <div class="none">No other room is open and free at this time. The student will be asked to choose another time or facility.</div>
                            @else
                                <div class="suggest-title">Rooms we will suggest to the student</div>
                                <ul class="suggest-list">
                                    @foreach ($options as $option)
                                        <li>
                                            <strong>{{ $option->name }}</strong>
                                            <small>{{ $option->category }} · {{ $option->capacity ? $option->capacity.' people' : 'capacity not set' }} · {{ $option->location }}</small>
                                        </li>
                                    @endforeach
                                </ul>
                            @endif
                        </div>
                    </div>
                @endforeach
            @endif

            <div class="form-actions">
                <button type="submit" class="btn danger">
                    {{ $bookings->isEmpty() ? 'Delete facility' : 'Cancel bookings, email students & delete' }}
                </button>
                <a href="{{ route('admin.facilities.index') }}" class="btn secondary">Keep facility</a>
            </div>
        </form>
    </main>
@include('partials.admin-glass')
@endsection
