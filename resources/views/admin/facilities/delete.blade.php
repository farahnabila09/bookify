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

    .choice {
        display: flex;
        gap: 10px;
        align-items: flex-start;
        padding: 10px 12px;
        border: 1px solid var(--line);
        border-radius: 10px;
        margin-bottom: 8px;
        cursor: pointer;
        transition: border-color .2s, background .2s;
    }

    .choice:hover { border-color: var(--primary); }
    .choice:has(input:checked) { border-color: var(--primary); background: #f3f7fd; }
    .choice input { margin-top: 3px; accent-color: var(--primary); }
    .choice strong { display: block; }
    .choice small { color: var(--muted); }
    .choice .best { color: var(--green); font-weight: 700; font-size: 12px; margin-left: 6px; }
    .choice.cancel:has(input:checked) { border-color: var(--red); background: #fff5f5; }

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
                <h2>{{ $bookings->count() }} upcoming {{ Str::plural('booking', $bookings->count()) }} need a new room</h2>
                <p class="hint">
                    For each booking, choose a replacement room. We suggest available rooms that are free at the same time,
                    starting with the closest match (same category and similar capacity). If no room fits, cancel the booking.
                </p>

                @foreach ($bookings as $booking)
                    @php($options = $suggestions[$booking->id])
                    @php($selected = old("reassign.{$booking->id}", $options->first()?->id ?? 'cancel'))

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
                            @forelse ($options as $option)
                                <label class="choice">
                                    <input type="radio" name="reassign[{{ $booking->id }}]" value="{{ $option->id }}"
                                           @checked((string) $selected === (string) $option->id)>
                                    <span>
                                        <strong>
                                            Move to {{ $option->name }}
                                            @if ($loop->first)<span class="best">Best match</span>@endif
                                        </strong>
                                        <small>{{ $option->category }} · {{ $option->capacity ? $option->capacity.' people' : 'capacity not set' }} · {{ $option->location }}</small>
                                    </span>
                                </label>
                            @empty
                                <div class="none">No other available room is free at this time.</div>
                            @endforelse

                            <label class="choice cancel">
                                <input type="radio" name="reassign[{{ $booking->id }}]" value="cancel"
                                       @checked($selected === 'cancel')>
                                <span>
                                    <strong>Cancel this booking</strong>
                                    <small>The booking will be marked as rejected.</small>
                                </span>
                            </label>
                        </div>
                    </div>
                @endforeach
            @endif

            <div class="form-actions">
                <button type="submit" class="btn danger">
                    {{ $bookings->isEmpty() ? 'Delete facility' : 'Move bookings & delete facility' }}
                </button>
                <a href="{{ route('admin.facilities.index') }}" class="btn secondary">Keep facility</a>
            </div>
        </form>
    </main>
@include('partials.admin-glass')
@endsection
