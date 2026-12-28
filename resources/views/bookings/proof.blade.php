<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    {{-- The title becomes the file name when the slip is saved as PDF --}}
    <title>BOOKIFY-{{ $booking->reference() }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans:wght@400;500;600;700&family=IBM+Plex+Mono:wght@600&family=Source+Serif+4:wght@700;800&display=swap" rel="stylesheet">

    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            background: #e9eef6;
            color: #14223b;
            font-family: 'IBM Plex Sans', sans-serif;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }

        /* TOOLBAR (not printed) */
        .proof-toolbar {
            max-width: 794px;
            margin: 24px auto 16px;
            padding: 0 12px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
        }

        .proof-back {
            color: #173f78;
            font-weight: 600;
            font-size: 14px;
            text-decoration: underline;
            text-underline-offset: 3px;
        }

        .proof-actions { display: flex; gap: 10px; flex-wrap: wrap; }

        .proof-actions button {
            border: 1px solid #173f78;
            border-radius: 10px;
            padding: 10px 18px;
            font: inherit;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: .2s;
        }

        .proof-print { background: #173f78; color: #fff; }
        .proof-print:hover { background: #0c2750; }
        .proof-download { background: #fff; color: #173f78; }
        .proof-download:hover { background: #f5f8fd; }

        .proof-hint {
            max-width: 794px;
            margin: 0 auto 16px;
            padding: 0 12px;
            font-size: 13px;
            color: #5f6d85;
        }

        /* THE A4 SLIP */
        .slip {
            width: 794px;
            min-height: 1123px;
            margin: 0 auto 40px;
            padding: 48px 56px;
            background: #fff;
            box-shadow: 0 10px 30px rgba(12, 39, 80, .12);
            display: flex;
            flex-direction: column;
            gap: 24px;
        }

        .slip-head {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 24px;
            padding-bottom: 20px;
            border-bottom: 3px solid #0c2750;
        }

        .slip-brand { display: flex; align-items: center; gap: 14px; }
        .slip-brand img { width: 58px; height: 58px; object-fit: contain; }

        .slip-logo {
            font-family: 'Source Serif 4', serif;
            font-weight: 800;
            font-size: 28px;
            letter-spacing: 1px;
            color: #173f78;
        }

        .slip-logo span { color: #c62828; }

        .slip-small-caps {
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1.4px;
            color: #5f6d85;
            text-transform: uppercase;
        }

        .slip-ref { text-align: right; }

        .slip-ref-number {
            font-family: 'IBM Plex Mono', monospace;
            font-size: 22px;
            font-weight: 600;
            color: #0c2750;
            margin-top: 4px;
        }

        .slip-ref-label { font-size: 12px; color: #5f6d85; margin-top: 2px; }

        .slip-approved {
            display: flex;
            align-items: center;
            gap: 18px;
            padding: 18px 22px;
            border-radius: 14px;
            background: #e7f5ec;
            border: 2px solid #198754;
        }

        .slip-approved-icon {
            width: 52px;
            height: 52px;
            border-radius: 50%;
            background: #198754;
            display: grid;
            place-items: center;
            flex-shrink: 0;
        }

        .slip-approved-title {
            font-family: 'Source Serif 4', serif;
            font-size: 26px;
            font-weight: 800;
            color: #11623a;
            letter-spacing: .5px;
            text-transform: uppercase;
        }

        .slip-approved p { font-size: 14px; color: #1e4d33; }

        .slip-section-title { margin-bottom: 10px; }

        .slip-table { border: 1px solid #dfe5ef; border-radius: 12px; overflow: hidden; }

        .slip-row {
            display: grid;
            grid-template-columns: 190px minmax(0, 1fr);
            border-bottom: 1px solid #dfe5ef;
        }

        .slip-row:last-child { border-bottom: none; }

        .slip-row dt {
            padding: 13px 18px;
            background: #f5f8fd;
            font-size: 13px;
            font-weight: 600;
            color: #5f6d85;
        }

        .slip-row dd { padding: 13px 18px; font-size: 15px; overflow-wrap: anywhere; }
        .slip-row dd span { color: #5f6d85; }
        .slip-row .slip-strong { font-weight: 700; color: #0c2750; }

        .slip-row.highlight { background: #fffaeb; }
        .slip-row.highlight dt { background: #fdf1cc; color: #6b4e00; font-weight: 700; }
        .slip-row.highlight dd { font-size: 17px; font-weight: 700; color: #0c2750; }

        .slip-check {
            padding: 18px 20px;
            border: 1.5px dashed #9fb0cc;
            border-radius: 12px;
        }

        .slip-check h2 { font-size: 14px; font-weight: 700; color: #0c2750; }
        .slip-check p { margin-top: 6px; font-size: 13px; line-height: 1.55; color: #3f4d66; }

        .slip-foot {
            margin-top: auto;
            padding-top: 16px;
            border-top: 1px solid #dfe5ef;
            display: flex;
            justify-content: space-between;
            gap: 24px;
            font-size: 12px;
            line-height: 1.5;
            color: #5f6d85;
        }

        .slip-foot p:first-child { max-width: 430px; }
        .slip-foot p:last-child { text-align: right; }
        .slip-foot strong { color: #14223b; }

        /* Small screens: the slip keeps its layout and scrolls sideways */
        @media (max-width: 820px) {
            body { overflow-x: auto; }
            .slip { margin-left: 12px; margin-right: 12px; }
        }

        @page { size: A4; margin: 0; }

        @media print {
            body { background: #fff; }
            .proof-toolbar, .proof-hint { display: none; }
            .slip { margin: 0; box-shadow: none; width: 210mm; min-height: 296mm; }
        }
    </style>
</head>
<body>
    @php
        $facility = $booking->facility;
        $timeRange = \Illuminate\Support\Carbon::parse($booking->start_time)->format('g:i A')
            .' – '.\Illuminate\Support\Carbon::parse($booking->end_time)->format('g:i A');
        $location = collect([$facility?->location, $facility?->campus?->label()])->filter()->unique()->implode(' · ');
    @endphp

    <div class="proof-toolbar">
        <a href="{{ route('bookings.index') }}" class="proof-back">{{ __('← Back') }}</a>

        <div class="proof-actions">
            <button type="button" class="proof-print" data-print><x-icon name="printer" /> {{ __('Print') }}</button>
            <button type="button" class="proof-download" data-print>⬇ {{ __('Download PDF') }}</button>
        </div>
    </div>

    <p class="proof-hint">{{ __('To download, choose "Save as PDF" as the printer in the window that opens.') }}</p>

    <main class="slip">
        <header class="slip-head">
            <div class="slip-brand">
                <img src="{{ asset('images/upsi-crest.png') }}" alt="{{ __('UPSI logo') }}">
                <div>
                    <div class="slip-logo">BOOK<span>IFY</span></div>
                    <div class="slip-small-caps">Universiti Pendidikan Sultan Idris</div>
                </div>
            </div>

            <div class="slip-ref">
                <div class="slip-small-caps">{{ __('Booking confirmation') }}</div>
                <div class="slip-ref-number">{{ $booking->reference() }}</div>
                <div class="slip-ref-label">{{ __('Reference number') }}</div>
            </div>
        </header>

        <section class="slip-approved">
            <span class="slip-approved-icon">
                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="#ffffff" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12.5l4.5 4.5L19 7.5"></path></svg>
            </span>
            <div>
                <div class="slip-approved-title">{{ __('Approved') }}</div>
                <p>{{ __('This booking was approved by the BOOKIFY facility admin.') }}</p>
            </div>
        </section>

        <section>
            <h2 class="slip-small-caps slip-section-title">{{ __('Booking details') }}</h2>

            <dl class="slip-table">
                <div class="slip-row">
                    <dt>{{ __('Facility') }}</dt>
                    <dd class="slip-strong">{{ $facility?->name ?? __('Facility unavailable') }}</dd>
                </div>
                <div class="slip-row">
                    <dt>{{ __('Location') }}</dt>
                    <dd>{{ $location !== '' ? $location : __('Not available') }}</dd>
                </div>
                <div class="slip-row highlight">
                    <dt>{{ __('Date') }}</dt>
                    <dd>{{ $booking->booking_date->translatedFormat('l, j F Y') }}</dd>
                </div>
                <div class="slip-row highlight">
                    <dt>{{ __('Time') }}</dt>
                    <dd>{{ $timeRange }}</dd>
                </div>
                <div class="slip-row">
                    <dt>{{ __('Purpose') }}</dt>
                    <dd>{{ __($booking->purpose) }}</dd>
                </div>
                @if ($booking->key_collection)
                    <div class="slip-row highlight">
                        <dt>{{ __('Collect the key') }}</dt>
                        <dd style="white-space: pre-line">{{ $booking->key_collection }}</dd>
                    </div>
                @endif
                <div class="slip-row">
                    <dt>{{ __('Booked by') }}</dt>
                    <dd><strong>{{ $booking->requester_name }}</strong><br><span>{{ $booking->requester_email }}</span></dd>
                </div>
                <div class="slip-row">
                    <dt>{{ __('Submitted on') }}</dt>
                    <dd>{{ $booking->created_at?->translatedFormat('D, j M Y, g:i A') }}</dd>
                </div>
                <div class="slip-row">
                    <dt>{{ __('Approved on') }}</dt>
                    <dd>{{ $booking->updated_at?->translatedFormat('D, j M Y, g:i A') }}</dd>
                </div>
            </dl>
        </section>

        <section class="slip-check">
            <h2>{{ __('Check that this slip is real') }}</h2>
            <p>{{ __('Staff can ask the student to open My Bookings in BOOKIFY and show this booking with the status Approved, or ask the facility admin to look up reference :reference.', ['reference' => $booking->reference()]) }}</p>
        </section>

        <footer class="slip-foot">
            <p>{{ __('Show this slip to the facility staff if someone else is using the facility during your booked time. It is valid only for the date and time above.') }}</p>
            <p>{{ __('Printed on') }}<br><strong>{{ now()->translatedFormat('D, j M Y, g:i A') }}</strong></p>
        </footer>
    </main>

    <script>
        document.querySelectorAll('[data-print]').forEach(button => {
            button.addEventListener('click', () => window.print());
        });
    </script>
</body>
</html>
