@extends('layouts.app', ['active' => 'bookings'])

@section('title', __('My Bookings'))

@section('styles')
    /* Status boxes: tap one to show only that status, "Total requests" shows all */
    .summary {
        display: grid;
        grid-template-columns: repeat(6, minmax(0, 1fr));
        gap: 14px;
        margin-bottom: 28px;
    }

    .summary .card {
        display: flex;
        flex-direction: column;
        gap: 4px;
        padding: 18px 20px;
        border-radius: 14px;
        font: inherit;
        align-items: center;
        justify-content: center;
        text-align: center;
        cursor: pointer;
        box-shadow: 0 10px 26px rgba(12, 39, 80, .16);
        transition: transform .15s, box-shadow .15s, background .15s;
    }

    .summary .card:hover:not(:disabled) { transform: translateY(-2px); }
    .summary .card:focus-visible { outline: 3px solid var(--primary); outline-offset: 2px; }
    .summary .card:disabled { cursor: default; }
    .summary .title { color: var(--muted); font-size: 13px; font-weight: 600; margin-bottom: 6px; }
    .summary .number { font-size: 30px; font-weight: 700; color: var(--primary); }
    .summary .pending .number { color: #b7791f; }
    .summary .approved .number { color: var(--green); }
    .summary .rejected .number { color: var(--red); }
    .summary .expired .number { color: #4a5568; }
    .summary .cancelled .number { color: #5b3d99; }

    .summary .card.is-active {
        background: #f5c542;
        border-color: #e2b13c;
        box-shadow: 0 12px 28px rgba(217, 164, 46, .35);
    }

    .summary .card.is-active .title { color: #0c2750; font-weight: 700; }
    .summary .card.is-active .number { color: #0c2750; }

    .toolbar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 16px;
        flex-wrap: wrap;
        margin-bottom: 18px;
    }

    .toolbar h2 { font-family: 'Source Serif 4', serif; color: var(--primary); font-size: 24px; }
    .toolbar-hint { color: var(--muted); font-size: 13px; }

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
    .status-note .reject-reason,
    .status-note .reject-note { display: block; margin-top: 6px; color: #7a1d16; }
    .status-note .reject-note { font-style: italic; overflow-wrap: anywhere; }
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

    .booking-foot .submitted { margin-top: 0; margin-right: auto; }

    .proof-link {
        border: 1px solid var(--primary);
        background: var(--primary);
        color: #fff;
        border-radius: 8px;
        padding: 7px 14px;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
        transition: .2s;
    }

    .proof-link:hover { background: var(--primary-dark); border-color: var(--primary-dark); }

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

    /* Where to collect the key, written by the admin when approving */
    .key-note { display: flex; gap: 12px; align-items: flex-start; margin-top: 10px; padding: 12px 14px; border-radius: 12px; background: #fff8e1; border: 1px solid #f1d58a; }
    .key-note-icon { flex: none; width: 36px; height: 36px; border-radius: 10px; display: grid; place-items: center; background: #f5c542; color: #0c2750; font-size: 20px; }
    .key-note-title { display: block; font-size: 12px; font-weight: 700; letter-spacing: .05em; text-transform: uppercase; color: #8a6400; }
    .key-note-text { display: block; margin-top: 3px; font-size: 14px; font-weight: 500; line-height: 1.5; color: #14223b; overflow-wrap: anywhere; white-space: pre-line; }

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

    /*
     * Clear glass booking boxes (same look as Book a Facility), with the campus photo
     * behind this page a little deeper so the glass shows. "html body" plus a
     * parent wins over the shared dark-mode colours. The status boxes stay
     * solid because they sit over the blue header.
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
                --glass-text: #e2e9f7;
            }

            html body .key-note { background: rgba(245, 197, 66, .14); border-color: rgba(247, 217, 130, .45); }
            html body .key-note-title { color: #f7d982; }
            html body .key-note-text { color: #ffffff; }

            /* Navy-to-gold veil thin enough for the campus photo to show through the glass (same as Book a Facility) */
            html body .site-bg.site-bg.site-bg.site-bg::after {
                background: linear-gradient(110deg, rgba(10, 23, 54, .90) 0%, rgba(19, 35, 74, .87) 40%, rgba(52, 58, 82, .82) 72%, rgba(138, 106, 48, .82) 100%);
            }

            /* Clear glass summary boxes; the selected box stays solid gold */
            html body .summary .card:not(.is-active) {
                background: var(--glass-bg);
                border-color: var(--glass-border);
                -webkit-backdrop-filter: blur(22px) saturate(1.4);
                backdrop-filter: blur(22px) saturate(1.4);
                box-shadow: 0 10px 30px rgba(12, 39, 80, .16), inset 0 1px 0 var(--glass-shine);
            }
        @endif
    @endauth

    html body .booking-list .booking,
    html body .page > .card.empty {
        background: var(--glass-bg);
        border-top-color: var(--glass-border);
        border-right-color: var(--glass-border);
        border-bottom-color: var(--glass-border);
        -webkit-backdrop-filter: blur(22px) saturate(1.4);
        backdrop-filter: blur(22px) saturate(1.4);
        box-shadow: 0 10px 30px rgba(12, 39, 80, .16), inset 0 1px 0 var(--glass-shine);
    }

    html body .booking-list .booking dt,
    html body .booking-list .booking .submitted,
    html body .page .toolbar-hint { color: var(--glass-text); }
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

    <header class="page-hero photo-hero">
        <img src="{{ asset('images/upsi-cemerlang.png') }}" alt="" class="photo-hero-image">
        <div class="photo-hero-content">
            <span class="label">{{ __('Booking History') }}</span>
            <h1>{!! __('My <span>Bookings</span>') !!}</h1>
            <p>{{ __('Track the status of your facility booking requests. Only you can see the bookings on this page.') }}</p>
        </div>
    </header>

    <main class="page">
        @if (session('success'))
            <div class="alert success" role="status">{{ session('success') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert error" role="alert">
                @foreach ($errors->all() as $error)
                    <p><x-icon name="alert" /> {{ $error }}</p>
                @endforeach
            </div>
        @endif

        @php
            $statusBoxes = ['all' => __('Total requests'), 'pending' => __('Pending'), 'approved' => __('Approved'), 'rejected' => __('Rejected'), 'expired' => __('Expired'), 'cancelled' => __('Cancelled')];
        @endphp

        <section class="summary" role="group" aria-label="{{ __('Filter by status') }}">
            @foreach ($statusBoxes as $status => $label)
                <button type="button"
                        class="card {{ $status === 'all' ? '' : $status }} {{ $status === 'all' ? 'is-active' : '' }}"
                        data-filter="{{ $status }}"
                        data-heading="{{ $status === 'all' ? __('Your requests') : __(':status requests', ['status' => $label]) }}"
                        aria-pressed="{{ $status === 'all' ? 'true' : 'false' }}"
                        @disabled($bookings->isEmpty())>
                    <span class="title">{{ $label }}</span>
                    <span class="number">{{ $counts[$status] }}</span>
                </button>
            @endforeach
        </section>

        @if ($bookings->isEmpty())
            <div class="card empty">
                <div class="icon"><x-icon name="calendar-check" stroke-width="1.15" /></div>
                <h3>{{ __('No booking requests yet') }}</h3>
                <p>{{ __('Submit a facility booking request and it will appear here.') }}</p>
                <a class="btn" href="{{ route('home') }}">{{ __('Book a facility →') }}</a>
            </div>
        @else
            <div class="toolbar">
                <h2 id="listHeading">{{ __('Your requests') }}</h2>
                <span class="toolbar-hint">{{ __('Tap a box above to filter · Total requests shows all') }}</span>
            </div>

            <div class="booking-list">
                @foreach ($bookings as $booking)
                    <article class="booking" data-status="{{ $booking->status }}">
                        <div class="booking-head">
                            <div>
                                <h3>{{ $booking->facility?->name ?? __('Facility unavailable') }}</h3>
                                <p class="category">{{ __($booking->facility?->category ?? 'Facility') }}</p>
                            </div>
                            <span class="status {{ $booking->status }}">{{ __(ucfirst($booking->status)) }}</span>
                        </div>

                        <dl>
                            <dt><x-icon name="calendar" /> {{ __('Date') }}</dt>
                            <dd>{{ $booking->booking_date->translatedFormat('d M Y') }}</dd>

                            <dt><x-icon name="clock" /> {{ __('Time') }}</dt>
                            <dd>{{ substr($booking->start_time, 0, 5) }} – {{ substr($booking->end_time, 0, 5) }}</dd>

                            <dt><x-icon name="pin" /> {{ __('Location') }}</dt>
                            <dd>{{ $booking->facility?->location ?? __('Not available') }}</dd>

                            <dt><x-icon name="note" /> {{ __('Purpose') }}</dt>
                            <dd>{{ __($booking->purpose) }}</dd>
                        </dl>

                        <p class="status-note {{ $booking->status }}">
                            @switch ($booking->status)
                                @case ('pending')
                                    {!! __('<strong>Not confirmed yet.</strong> Waiting for an admin to approve it. A decision will be made by <strong>:deadline</strong>; if not, the request expires and the time slot is released.', ['deadline' => e($booking->decisionDeadline()->translatedFormat('D, d M Y, g:i A'))]) !!}
                                    @break
                                @case ('approved')
                                    {!! __('<strong>Confirmed.</strong> Your booking has been approved.') !!}
                                    @break
                                @case ('rejected')
                                    {!! __('<strong>Not approved.</strong> The admin rejected this request.') !!}
                                    @if ($booking->rejection_reason)
                                        <span class="reject-reason">{{ __('Reason: :reason', ['reason' => __($booking->rejection_reason)]) }}</span>
                                    @endif
                                    @if ($booking->rejection_note)
                                        <span class="reject-note">“{{ $booking->rejection_note }}”</span>
                                    @endif
                                    @break
                                @case ('expired')
                                    {!! __('<strong>Expired – not confirmed.</strong> No decision was made within 24 hours, so the time slot was released. You can submit a new request.') !!}
                                    @break
                                @case ('cancelled')
                                    @if ($booking->wasCancelledForFacilityRemoval())
                                        {!! __('<strong>Cancelled – facility no longer available.</strong> The admin removed this facility on :date. We emailed you rooms that are free at the same time.', ['date' => e($booking->cancelled_at?->translatedFormat('d M Y, g:i A'))]) !!}
                                        @break
                                    @endif
                                    {!! __('<strong>Cancelled by you</strong> on :date. The time slot was released.', ['date' => e($booking->cancelled_at?->translatedFormat('d M Y, g:i A'))]) !!}
                                    @if ($booking->cancellation_reason)
                                        <span class="cancel-reason">{{ __('Reason: :reason', ['reason' => __($booking->cancellation_reason)]) }}</span>
                                    @endif
                                    @break
                            @endswitch
                        </p>

                        @if ($booking->status === 'approved' && $booking->key_collection)
                            <div class="key-note">
                                <span class="key-note-icon"><x-icon name="key" /></span>
                                <span>
                                    <span class="key-note-title">{{ __('Collect the key') }}</span>
                                    <span class="key-note-text">{{ $booking->key_collection }}</span>
                                </span>
                            </div>
                        @endif

                        <div class="booking-foot">
                            <p class="submitted">{{ __('Submitted :date', ['date' => $booking->created_at?->translatedFormat('d M Y, h:i A')]) }}</p>

                            @if ($booking->hasProofSlip())
                                <a href="{{ route('bookings.proof', $booking) }}" class="proof-link"><x-icon name="note" /> {{ __('Booking proof') }}</a>
                            @endif

                            @if ($booking->isCancellable())
                                <div class="cancel-form">
                                    <button type="button"
                                            data-cancel-booking="{{ $booking->id }}"
                                            data-action="{{ route('bookings.cancel', $booking) }}"
                                            data-facility="{{ $booking->facility?->name ?? __('this facility') }}"
                                            data-when="{{ $booking->booking_date->translatedFormat('D, d M Y') }} · {{ substr($booking->start_time, 0, 5) }} – {{ substr($booking->end_time, 0, 5) }}"
                                            data-status="{{ __(ucfirst($booking->status)) }}">
                                        {{ __('Cancel booking') }}
                                    </button>
                                </div>
                            @endif
                        </div>
                    </article>
                @endforeach
            </div>

            <p class="no-match" id="no-match">{{ __('No bookings with this status.') }}</p>
        @endif

        @php
            $cancelErrors = $errors->getBag('cancel');
        @endphp

        <div class="cancel-modal-backdrop bk-backdrop" id="cancelModal" role="dialog" aria-modal="true" aria-labelledby="cancelModalTitle"
             @if ($cancelErrors->isEmpty()) hidden @endif
             data-reopen="{{ $cancelErrors->isNotEmpty() ? old('cancel_booking_id') : '' }}">
          <div class="bk-frame">
            @include('partials.popup-decor')
            <form class="booking-modal cancel-modal bk-inner is-form" method="POST" action="" id="cancelForm">
                @include('partials.popup-icon', ['icon' => 'calendar-x', 'tone' => 'red'])
                <h2 id="cancelModalTitle" class="bk-title">{{ __('Cancel this booking?') }}</h2>
                <span class="bk-line" aria-hidden="true"></span>

                <div class="bk-info is-warn">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3l10 18H2z"/><path d="M12 10v5M12 18h.01"/></svg>
                    <p class="cancel-modal-lead">{{ __('The time slot will be released for other students. This cannot be undone.') }}</p>
                </div>

                @csrf
                @method('PATCH')
                <input type="hidden" name="cancel_booking_id" id="cancelBookingId" value="{{ old('cancel_booking_id') }}">

                <div class="cancel-summary bk-summary">
                    <strong id="cancelFacility">{{ __('Facility') }}</strong>
                    <span id="cancelWhen"></span>
                    <span class="cancel-summary-status" id="cancelStatus"></span>
                </div>

                <fieldset class="cancel-reasons bk-reasons">
                    <legend>{{ __('Why are you cancelling?') }} <span aria-hidden="true">*</span></legend>
                    @foreach (\App\Models\Booking::CANCELLATION_REASONS as $reason)
                        <label class="reason-option">
                            <input type="radio" name="reason" value="{{ $reason }}" required @checked(old('reason') === $reason)>
                            <span>{{ __($reason) }}</span>
                        </label>
                    @endforeach
                </fieldset>

                <label class="cancel-details-label" for="cancelDetails">
                    {{ __('More details') }} <span id="detailsHint">{{ __('(optional)') }}</span>
                </label>
                <textarea name="details" id="cancelDetails" rows="3" maxlength="500"
                          placeholder="{{ __('Add anything the admin should know') }}">{{ old('details') }}</textarea>
                <div class="cancel-counter"><span id="detailsCount">0</span>/500</div>

                @if ($cancelErrors->isNotEmpty())
                    <div class="cancel-error" role="alert">
                        @foreach ($cancelErrors->all() as $error)
                            <p><x-icon name="alert" /> {{ $error }}</p>
                        @endforeach
                    </div>
                @endif

                <div class="booking-modal-actions bk-btns">
                    <button type="button" class="booking-modal-secondary bk-btn2" id="cancelKeep"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 14L4 9l5-5"/><path d="M4 9h11a5 5 0 0 1 0 10h-3"/></svg>{{ __('Keep booking') }}</button>
                    <button type="submit" class="cancel-confirm bk-btn1 is-danger"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 7h16M10 11v6M14 11v6M6 7l1 13h10l1-13M9 7V4h6v3"/></svg>{{ __('Yes, cancel booking') }}</button>
                </div>
            </form>
          </div>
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
            const textFor = {{ \Illuminate\Support\Js::from([
                'required' => __('(required)'),
                'optional' => __('(optional)'),
                'reasonPlaceholder' => __('Please tell us the reason for cancelling'),
                'detailsPlaceholder' => __('Add anything the admin should know'),
            ]) }};

            if (!modal) { return; }

            function syncDetails() {
                const other = form.querySelector('input[name="reason"]:checked')?.value === 'Other';
                details.required = other;
                hint.textContent = other ? textFor.required : textFor.optional;
                details.placeholder = other ? textFor.reasonPlaceholder : textFor.detailsPlaceholder;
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
                window.BookifyPopup.play('warning');
                document.body.style.overflow = 'hidden';
                (form.querySelector('input[name="reason"]:checked') || form.querySelector('input[name="reason"]')).focus();
            }

            function close() {
                window.BookifyPopup.hide(modal, () => {
                    modal.hidden = true;
                    document.body.style.overflow = '';
                    opener?.focus();
                });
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

        // Status boxes filter the list; "Total requests" shows everything again
        document.querySelectorAll('.summary [data-filter]').forEach(function (box) {
            box.addEventListener('click', function () {
                const filter = box.dataset.filter;
                let visible = 0;

                document.querySelectorAll('.summary [data-filter]').forEach(function (other) {
                    other.classList.toggle('is-active', other === box);
                    other.setAttribute('aria-pressed', other === box ? 'true' : 'false');
                });
                document.querySelectorAll('.booking').forEach(function (card) {
                    const show = filter === 'all' || card.dataset.status === filter;
                    card.style.display = show ? '' : 'none';
                    if (show) { visible++; }
                });

                document.getElementById('listHeading').textContent = box.dataset.heading;
                document.getElementById('no-match').style.display = visible ? 'none' : 'block';
            });
        });
    </script>
@include('partials.light-glass-fields')
@endsection
