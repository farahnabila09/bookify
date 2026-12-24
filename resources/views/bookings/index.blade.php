@extends('layouts.app', ['active' => 'bookings'])

@section('title', 'My Bookings')

@section('styles')
    .summary {
        display: grid;
        grid-template-columns: repeat(6, minmax(0, 1fr));
        gap: 16px;
        margin-bottom: 28px;
    }

    .summary .card { padding: 20px 22px; }
    .summary .title { color: var(--muted); font-size: 13px; font-weight: 600; margin-bottom: 6px; }
    .summary .number { font-size: 30px; font-weight: 700; color: var(--primary); }
    .summary .pending .number { color: #b7791f; }
    .summary .approved .number { color: var(--green); }
    .summary .rejected .number { color: var(--red); }
    .summary .expired .number { color: #4a5568; }
    .summary .cancelled .number { color: #5b3d99; }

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
    .booking[data-status="expired"] { border-left-color: #9aa3b2; }
    .booking[data-status="cancelled"] { border-left-color: #8a6fc4; }

    .status-note {
        margin-top: 14px;
        padding: 11px 13px;
        border-radius: 10px;
        font-size: 13px;
        line-height: 1.55;
        background: #f2f5fa;
        color: var(--muted);
    }

    .status-note strong { color: inherit; }
    .status-note.pending { background: #fff8e6; color: #7a5200; }
    .status-note.approved { background: #ecfdf3; color: #146c43; }
    .status-note.rejected { background: #fff0f0; color: #b42318; }
    .status-note.expired { background: #eceef2; color: #4a5568; }
    .status-note.cancelled { background: #f1ecfa; color: #5b3d99; }

    .booking-foot {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
        margin-top: 14px;
    }

    .booking-foot .submitted { margin-top: 0; }

    .cancel-form button {
        border: 1px solid #f3c2c2;
        background: #fff;
        color: var(--red);
        border-radius: 8px;
        padding: 7px 14px;
        font: inherit;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        transition: .2s;
    }

    .cancel-form button:hover { background: #fff0f0; border-color: var(--red); }

    .status-note .cancel-reason { display: block; margin-top: 4px; font-style: italic; }

    /* CANCEL BOOKING POP-UP */
    .cancel-modal-backdrop {
        position: fixed;
        inset: 0;
        z-index: 1000;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 20px;
        background: rgba(12, 39, 80, .45);
        animation: cancelFade .2s ease-out;
    }

    .cancel-modal-backdrop[hidden] { display: none; }

    .cancel-modal {
        width: 100%;
        max-width: 470px;
        max-height: calc(100vh - 40px);
        overflow-y: auto;
        background: var(--white);
        border-radius: 16px;
        padding: 30px 28px 24px;
        box-shadow: 0 20px 50px rgba(12, 39, 80, .25);
        animation: cancelPop .25s ease-out;
    }

    .cancel-modal-icon {
        width: 58px;
        height: 58px;
        margin: 0 auto 14px;
        border-radius: 50%;
        background: #fdecec;
        color: var(--red);
        font-size: 28px;
        font-weight: 700;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .cancel-modal h2 {
        font-family: 'Source Serif 4', serif;
        color: var(--primary);
        font-size: 23px;
        text-align: center;
        margin-bottom: 6px;
    }

    .cancel-modal-lead { color: var(--muted); font-size: 14px; line-height: 1.6; text-align: center; margin-bottom: 18px; }

    .cancel-summary {
        display: grid;
        gap: 2px;
        padding: 12px 14px;
        margin-bottom: 18px;
        border-radius: 10px;
        background: var(--bg);
        border: 1px solid var(--line);
        font-size: 13px;
        color: var(--muted);
        position: relative;
    }

    .cancel-summary strong { color: var(--primary); font-size: 15px; padding-right: 80px; }

    .cancel-summary-status {
        position: absolute;
        top: 12px;
        right: 14px;
        font-size: 11px;
        font-weight: 700;
        padding: 3px 9px;
        border-radius: 999px;
        background: #e8eef8;
        color: var(--primary);
    }

    .cancel-reasons { border: none; margin-bottom: 14px; }
    .cancel-reasons legend { font-size: 14px; font-weight: 600; color: var(--ink); margin-bottom: 9px; }
    .cancel-reasons legend span { color: var(--red); }

    .reason-option {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 10px 12px;
        margin-bottom: 7px;
        border: 1px solid var(--line);
        border-radius: 9px;
        font-size: 14px;
        cursor: pointer;
        transition: border-color .15s, background .15s;
    }

    .reason-option:hover { border-color: #b8c6dd; }
    .reason-option input { accent-color: var(--red); width: 16px; height: 16px; }
    .reason-option:has(input:checked) { border-color: var(--red); background: #fff6f6; }

    .cancel-details-label { display: block; font-size: 14px; font-weight: 600; margin-bottom: 7px; }
    .cancel-details-label span { color: var(--muted); font-weight: 400; font-size: 13px; }

    .cancel-modal textarea {
        width: 100%;
        padding: 10px 12px;
        border: 1px solid var(--line);
        border-radius: 9px;
        font: inherit;
        font-size: 14px;
        resize: vertical;
        background: var(--white);
        color: var(--ink);
    }

    .cancel-modal textarea:focus { outline: 2px solid #b8c6dd; border-color: var(--primary); }
    .cancel-counter { text-align: right; font-size: 12px; color: var(--muted); margin: 4px 0 14px; }

    .cancel-error {
        background: #fff0f0;
        color: #b42318;
        border: 1px solid #fcd4d4;
        border-radius: 9px;
        padding: 10px 12px;
        font-size: 13px;
        margin-bottom: 14px;
    }

    .cancel-modal .booking-modal-actions { display: flex; gap: 10px; }

    .cancel-modal .booking-modal-actions > * {
        flex: 1;
        padding: 12px;
        border-radius: 9px;
        font: inherit;
        font-size: 14px;
        font-weight: 700;
        cursor: pointer;
    }

    .cancel-modal .booking-modal-secondary { border: 1px solid var(--line); background: var(--white); color: var(--primary); }
    .cancel-modal .booking-modal-secondary:hover { background: var(--bg); }
    .cancel-confirm { border: none; background: var(--red); color: #fff; }
    .cancel-confirm:hover { background: #9f1f1f; }

    @keyframes cancelFade { from { opacity: 0; } to { opacity: 1; } }
    @keyframes cancelPop { from { opacity: 0; transform: translateY(12px) scale(.97); } to { opacity: 1; transform: none; } }

    @media (max-width: 480px) {
        .cancel-modal { padding: 24px 18px 18px; }
        .cancel-modal .booking-modal-actions { flex-direction: column-reverse; }
    }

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
        .summary .card { padding: 16px; }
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
            'expired' => $bookings->where('status', 'expired')->count(),
            'cancelled' => $bookings->where('status', 'cancelled')->count(),
        ];
    @endphp

    <header class="page-hero">
        <span class="label">Booking History</span>
        <h1>My Bookings</h1>
        <p>Track the status of your facility booking requests. Only you can see the bookings on this page.</p>
    </header>

    <main class="page">
        @if (session('success'))
            <div class="alert success" role="status">{{ session('success') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert error" role="alert">
                @foreach ($errors->all() as $error)
                    <p>⚠ {{ $error }}</p>
                @endforeach
            </div>
        @endif

        <section class="summary">
            <div class="card"><p class="title">Total requests</p><div class="number">{{ $counts['all'] }}</div></div>
            <div class="card pending"><p class="title">Pending</p><div class="number">{{ $counts['pending'] }}</div></div>
            <div class="card approved"><p class="title">Approved</p><div class="number">{{ $counts['approved'] }}</div></div>
            <div class="card rejected"><p class="title">Rejected</p><div class="number">{{ $counts['rejected'] }}</div></div>
            <div class="card expired"><p class="title">Expired</p><div class="number">{{ $counts['expired'] }}</div></div>
            <div class="card cancelled"><p class="title">Cancelled</p><div class="number">{{ $counts['cancelled'] }}</div></div>
        </section>

        @if ($bookings->isEmpty())
            <div class="card empty">
                <div class="icon">📅</div>
                <h3>No booking requests yet</h3>
                <p>Submit a facility booking request and it will appear here.</p>
                <a class="btn" href="{{ route('home') }}">Book a facility →</a>
            </div>
        @else
            <div class="toolbar">
                <h2>Your requests</h2>

                <div class="chips" role="group" aria-label="Filter by status">
                    <button type="button" class="chip active" data-filter="all">All ({{ $counts['all'] }})</button>
                    <button type="button" class="chip" data-filter="pending">Pending ({{ $counts['pending'] }})</button>
                    <button type="button" class="chip" data-filter="approved">Approved ({{ $counts['approved'] }})</button>
                    <button type="button" class="chip" data-filter="rejected">Rejected ({{ $counts['rejected'] }})</button>
                    <button type="button" class="chip" data-filter="expired">Expired ({{ $counts['expired'] }})</button>
                    <button type="button" class="chip" data-filter="cancelled">Cancelled ({{ $counts['cancelled'] }})</button>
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

                        <p class="status-note {{ $booking->status }}">
                            @switch ($booking->status)
                                @case ('pending')
                                    <strong>Not confirmed yet.</strong> Waiting for an admin to approve it.
                                    A decision will be made by <strong>{{ $booking->decisionDeadline()->format('D, d M Y, g:i A') }}</strong>;
                                    if not, the request expires and the time slot is released.
                                    @break
                                @case ('approved')
                                    <strong>Confirmed.</strong> Your booking has been approved.
                                    @break
                                @case ('rejected')
                                    <strong>Not approved.</strong> The admin rejected this request.
                                    @break
                                @case ('expired')
                                    <strong>Expired – not confirmed.</strong> No decision was made within 24 hours, so the time slot was released. You can submit a new request.
                                    @break
                                @case ('cancelled')
                                    <strong>Cancelled by you</strong> on {{ $booking->cancelled_at?->format('d M Y, g:i A') }}. The time slot was released.
                                    @if ($booking->cancellation_reason)
                                        <span class="cancel-reason">Reason: {{ $booking->cancellation_reason }}</span>
                                    @endif
                                    @break
                            @endswitch
                        </p>

                        <div class="booking-foot">
                            <p class="submitted">Submitted {{ $booking->created_at?->format('d M Y, h:i A') }}</p>

                            @if ($booking->isCancellable())
                                <div class="cancel-form">
                                    <button type="button"
                                            data-cancel-booking="{{ $booking->id }}"
                                            data-action="{{ route('bookings.cancel', $booking) }}"
                                            data-facility="{{ $booking->facility?->name ?? 'this facility' }}"
                                            data-when="{{ $booking->booking_date->format('D, d M Y') }} · {{ substr($booking->start_time, 0, 5) }} – {{ substr($booking->end_time, 0, 5) }}"
                                            data-status="{{ ucfirst($booking->status) }}">
                                        Cancel booking
                                    </button>
                                </div>
                            @endif
                        </div>
                    </article>
                @endforeach
            </div>

            <p class="no-match" id="no-match">No bookings with this status.</p>
        @endif

        @php
            $cancelErrors = $errors->getBag('cancel');
        @endphp

        <div class="cancel-modal-backdrop" id="cancelModal" role="dialog" aria-modal="true" aria-labelledby="cancelModalTitle"
             @if ($cancelErrors->isEmpty()) hidden @endif
             data-reopen="{{ $cancelErrors->isNotEmpty() ? old('cancel_booking_id') : '' }}">
            <form class="booking-modal cancel-modal" method="POST" action="" id="cancelForm">
                @csrf
                @method('PATCH')
                <input type="hidden" name="cancel_booking_id" id="cancelBookingId" value="{{ old('cancel_booking_id') }}">

                <div class="cancel-modal-icon" aria-hidden="true">!</div>
                <h2 id="cancelModalTitle">Cancel this booking?</h2>
                <p class="cancel-modal-lead">The time slot will be released for other students. This cannot be undone.</p>

                <div class="cancel-summary">
                    <strong id="cancelFacility">Facility</strong>
                    <span id="cancelWhen"></span>
                    <span class="cancel-summary-status" id="cancelStatus"></span>
                </div>

                <fieldset class="cancel-reasons">
                    <legend>Why are you cancelling? <span aria-hidden="true">*</span></legend>
                    @foreach (\App\Models\Booking::CANCELLATION_REASONS as $reason)
                        <label class="reason-option">
                            <input type="radio" name="reason" value="{{ $reason }}" required @checked(old('reason') === $reason)>
                            <span>{{ $reason }}</span>
                        </label>
                    @endforeach
                </fieldset>

                <label class="cancel-details-label" for="cancelDetails">
                    More details <span id="detailsHint">(optional)</span>
                </label>
                <textarea name="details" id="cancelDetails" rows="3" maxlength="500"
                          placeholder="Add anything the admin should know">{{ old('details') }}</textarea>
                <div class="cancel-counter"><span id="detailsCount">0</span>/500</div>

                @if ($cancelErrors->isNotEmpty())
                    <div class="cancel-error" role="alert">
                        @foreach ($cancelErrors->all() as $error)
                            <p>⚠ {{ $error }}</p>
                        @endforeach
                    </div>
                @endif

                <div class="booking-modal-actions">
                    <button type="button" class="booking-modal-secondary" id="cancelKeep">Keep booking</button>
                    <button type="submit" class="cancel-confirm">Yes, cancel booking</button>
                </div>
            </form>
        </div>
    </main>

    <script>
        (function () {
            const modal = document.getElementById('cancelModal');
            const form = document.getElementById('cancelForm');
            const details = document.getElementById('cancelDetails');
            const hint = document.getElementById('detailsHint');
            const count = document.getElementById('detailsCount');
            let opener = null;

            if (!modal) { return; }

            function syncDetails() {
                const other = form.querySelector('input[name="reason"]:checked')?.value === 'Other';
                details.required = other;
                hint.textContent = other ? '(required)' : '(optional)';
                details.placeholder = other ? 'Please tell us the reason for cancelling' : 'Add anything the admin should know';
                count.textContent = details.value.length;
            }

            function openFor(button, keepValues) {
                opener = button;
                form.action = button.dataset.action;
                document.getElementById('cancelBookingId').value = button.dataset.cancelBooking;
                document.getElementById('cancelFacility').textContent = button.dataset.facility;
                document.getElementById('cancelWhen').textContent = button.dataset.when;
                document.getElementById('cancelStatus').textContent = button.dataset.status;

                if (!keepValues) {
                    form.querySelectorAll('input[name="reason"]').forEach(r => { r.checked = false; });
                    details.value = '';
                    modal.querySelector('.cancel-error')?.remove();
                }

                syncDetails();
                modal.hidden = false;
                document.body.style.overflow = 'hidden';
                (form.querySelector('input[name="reason"]:checked') || form.querySelector('input[name="reason"]')).focus();
            }

            function close() {
                modal.hidden = true;
                document.body.style.overflow = '';
                opener?.focus();
            }

            document.querySelectorAll('[data-cancel-booking]').forEach(button => {
                button.addEventListener('click', () => openFor(button, false));
            });

            document.getElementById('cancelKeep').addEventListener('click', close);
            modal.addEventListener('click', event => { if (event.target === modal) { close(); } });
            document.addEventListener('keydown', event => { if (event.key === 'Escape' && !modal.hidden) { close(); } });
            form.addEventListener('change', syncDetails);
            details.addEventListener('input', syncDetails);

            // After a validation error, reopen the pop-up for the same booking with the student's answers kept
            const reopen = document.querySelector('[data-cancel-booking="' + modal.dataset.reopen + '"]');
            if (modal.dataset.reopen && reopen) {
                openFor(reopen, true);
            } else {
                modal.hidden = true;
            }
        })();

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
