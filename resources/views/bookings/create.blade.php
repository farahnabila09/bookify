
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ __('Book Facility') }} | BOOKIFY</title>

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
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            background: var(--bg);
            color: var(--ink);
            font-family: 'IBM Plex Sans', sans-serif;
            min-height: 100vh;
        }








        /* MAIN PAGE */

        .page {
            max-width: 1100px;
            width: 84%;
            margin: 45px auto;
        }

        .back {
            display: inline-block;
            margin-bottom: 25px;
            color: var(--primary);
            text-decoration: underline;
            text-decoration-thickness: 2px;
            text-underline-offset: 5px;
            font-weight: 700;
            font-size: 14px;
        }

        .back:hover {
            color: var(--red);
        }

        h1 {
            font-family: 'Source Serif 4', serif;
            font-size: 36px;
            color: var(--primary-dark);
            margin-bottom: 10px;
        }

        .subtitle {
            color: var(--muted);
            font-size: 14px;
            line-height: 1.7;
            margin-bottom: 28px;
        }

        /* CONTENT LAYOUT */

        .booking-layout {
            display: grid;
            grid-template-columns: 0.8fr 1.5fr;
            gap: 25px;
            align-items: start;
        }

        /* FACILITY CARD */

        .facility {
            background: var(--primary);
            color: white;
            padding: 25px;
            border-radius: 12px;
        }

        .facility-icon {
            width: 65px;
            height: 65px;
            display: grid;
            place-items: center;
            background: #ffffff20;
            border: 1px solid #ffffff40;
            border-radius: 12px;
            font-size: 32px;
            margin-bottom: 22px;
        }

        .facility-photo {
            width: 100%;
            aspect-ratio: 16 / 10;
            object-fit: cover;
            border-radius: 12px;
            border: 1px solid #ffffff40;
            margin-bottom: 22px;
        }

        .facility small {
            display: block;
            color: #dbe5f4;
            font-size: 12px;
            margin-bottom: 8px;
        }

        .facility strong {
            font-family: 'Source Serif 4', serif;
            font-size: 23px;
            line-height: 1.4;
        }

        .facility-location {
            margin-top: 12px;
            color: #dbe5f4;
            font-size: 13px;
        }

        .facility-capacity {
            margin-top: 22px;
            padding-top: 17px;
            border-top: 1px solid #ffffff35;
            font-size: 13px;
            color: #ffffff;
        }

        /* FORM CARD */

        .form-card {
            background: var(--white);
            padding: 30px;
            border: 1px solid var(--line);
            border-radius: 12px;
        }

        .form-heading {
            font-family: 'Source Serif 4', serif;
            font-size: 23px;
            color: var(--primary-dark);
            margin-bottom: 8px;
        }

        .form-description {
            font-size: 13px;
            color: var(--muted);
            margin-bottom: 25px;
            line-height: 1.6;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 18px;
        }

        .field {
            margin-bottom: 18px;
        }

        .field.full {
            grid-column: 1 / -1;
        }

        label {
            display: block;
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 9px;
            color: var(--ink);
        }

        input,
        select,
        textarea {
            display: block;
            width: 100%;
            padding: 13px 14px;
            border: 1px solid var(--line);
            border-radius: 7px;
            background: #ffffff;
            color: var(--ink);
            font: inherit;
            font-size: 13px;
            transition: 0.2s;
        }

        input:focus,
        select:focus,
        textarea:focus {
            outline: 2px solid #173f7820;
            border-color: var(--primary);
        }

        input[type="date"] {
            cursor: pointer;
        }

        textarea {
            min-height: 100px;
            resize: vertical;
        }

        .hint {
            display: block;
            margin-top: 7px;
            color: var(--muted);
            font-size: 11px;
        }

        .closed-days-hint {
            color: #9f1f1f;
            font-weight: 600;
        }

        /* ERROR MESSAGES */

        .error {
            color: var(--red);
            font-size: 12px;
            margin-top: 7px;
        }

        .error-box {
            background: #fff0ef;
            color: #b42318;
            padding: 15px;
            border-radius: 8px;
            font-size: 13px;
            margin-bottom: 22px;
            line-height: 1.7;
        }

        .error-box ul {
            padding-left: 20px;
            margin-top: 7px;
        }

        /* SUBMIT BUTTON */

        .submit-btn {
            width: 100%;
            padding: 15px;
            border: none;
            border-radius: 7px;
            background: var(--primary);
            color: white;
            font: inherit;
            font-weight: 700;
            font-size: 14px;
            cursor: pointer;
            transition: 0.2s;
        }

        .submit-btn:hover {
            background: var(--primary-dark);
        }

        .booking-rules {
            background: #eef4fc;
            border: 1px solid #d6e3f5;
            border-radius: 10px;
            padding: 13px 16px;
            margin-bottom: 20px;
            color: #173f78;
            font-size: 13px;
            line-height: 1.6;
        }

        .booking-rules ul {
            margin: 6px 0 0 18px;
        }

        .note {
            margin-top: 16px;
            color: var(--muted);
            font-size: 12px;
            line-height: 1.7;
            text-align: center;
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
            .page {
                width: 90%;
                margin: 30px auto;
            }

            .booking-layout {
                grid-template-columns: 1fr;
            }

            .facility {
                padding: 22px;
            }
        }

        @media (max-width: 520px) {



            h1 {
                font-size: 30px;
            }

            .form-card {
                padding: 20px;
            }

            .form-grid {
                grid-template-columns: 1fr;
                gap: 0;
            }

            .field.full {
                grid-column: auto;
            }
        }
    
        /* Name and email come from the account and cannot be edited */
        input[readonly] {
            background: var(--bg);
            color: var(--muted);
            cursor: not-allowed;
        }
        /* "Time clash" pop-up: the student already has a booking at this time */
        .clash-backdrop {
            position: fixed;
            inset: 0;
            z-index: 1000;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            background: rgba(12, 39, 80, 0.45);
            animation: clashFade 0.2s ease-out;
        }

        .clash-backdrop[hidden] { display: none; }

        .clash-modal {
            width: 100%;
            max-width: 480px;
            max-height: calc(100vh - 40px);
            overflow-y: auto;
            background: var(--white);
            border-radius: 16px;
            box-shadow: 0 20px 50px rgba(12, 39, 80, 0.3);
            animation: clashPop 0.25s ease-out;
        }

        .clash-head {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 20px 24px;
            background: #b3261e;
            color: #fff;
        }

        .clash-head svg { width: 34px; height: 34px; flex: none; }
        .clash-head h2 { font-family: 'Source Serif 4', serif; font-size: 20px; }
        .clash-head span { font-size: 13px; opacity: 0.92; }

        .clash-body {
            display: flex;
            flex-direction: column;
            gap: 18px;
            padding: 22px 24px 24px;
        }

        .clash-body > p { color: #3f4d66; font-size: 14px; line-height: 1.6; }
        .clash-body > p strong { color: var(--ink); }

        .clash-timeline { display: flex; flex-direction: column; gap: 10px; }

        .clash-row {
            display: grid;
            grid-template-columns: 130px 1fr;
            align-items: center;
        }

        .clash-row-label { font-size: 13px; font-weight: 600; line-height: 1.35; }
        .clash-row-label small { display: block; color: var(--muted); font-size: 12px; font-weight: 400; }

        .clash-track {
            position: relative;
            height: 28px;
            background: #eef2f8;
            border-radius: 6px;
        }

        .clash-ticks { position: relative; height: 16px; }

        .clash-ticks span {
            position: absolute;
            transform: translateX(-50%);
            color: var(--muted);
            font-size: 11px;
            font-weight: 600;
            white-space: nowrap;
        }

        .clash-ticks span:first-child { transform: none; }
        .clash-ticks span:last-child { transform: translateX(-100%); }

        .clash-bar {
            position: absolute;
            top: 0;
            bottom: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            border-radius: 6px;
            background: var(--primary);
            color: #fff;
            font-size: 11px;
            font-weight: 600;
            white-space: nowrap;
        }

        .clash-bar.is-new {
            background: #e8eef8;
            border: 2px dashed var(--primary);
            color: var(--primary);
        }

        .clash-row-label.is-overlap { color: #b3261e; font-size: 12px; font-weight: 700; }
        .clash-track.is-overlap { height: 10px; background: none; }
        .clash-track.is-overlap .clash-bar { background: #b3261e; border-radius: 4px; }

        .clash-tip { color: var(--muted); font-size: 13px; }
        .clash-tip strong { color: var(--ink); }

        .clash-actions { display: flex; gap: 10px; }

        .clash-actions > * {
            flex: 1;
            padding: 12px;
            border-radius: 9px;
            font-family: inherit;
            font-size: 14px;
            font-weight: 700;
            text-align: center;
            text-decoration: none;
            cursor: pointer;
        }

        .clash-secondary { border: 1px solid var(--line); background: var(--white); color: var(--primary); }
        .clash-secondary:hover { background: var(--bg); }
        .clash-primary { border: none; background: var(--primary); color: #fff; }
        .clash-primary:hover { background: var(--primary-dark); }

        .clash-modal :focus-visible { outline: 3px solid #f5c542; outline-offset: 2px; }

        select.is-clash { border-color: #b3261e; box-shadow: 0 0 0 3px rgba(179, 38, 30, 0.15); }

        @keyframes clashFade { from { opacity: 0; } to { opacity: 1; } }
        @keyframes clashPop { from { opacity: 0; transform: translateY(12px) scale(0.97); } to { opacity: 1; transform: none; } }

        @media (prefers-reduced-motion: reduce) {
            .clash-backdrop, .clash-modal { animation: none; }
        }

        @media (max-width: 520px) {
            .clash-row { grid-template-columns: 100px 1fr; }
            .clash-actions { flex-direction: column; }
        }
    </style>
    @include('partials.popup-theme')

    <style>
        /*
         * Clear glass booking form (same look as My Bookings and Profile), with the
         * campus photo behind the page a little clearer so the glass shows.
         * "html body" plus a parent wins over the shared dark-mode colours.
         */
        html body .site-bg.site-bg::after {
            background: linear-gradient(180deg, rgba(245, 248, 253, .35) 0%, rgba(245, 248, 253, .55) 45%, rgba(245, 248, 253, .72) 100%);
        }

        html body .page .form-card {
            background: rgba(255, 255, 255, .58);
            border-color: rgba(255, 255, 255, .75);
            -webkit-backdrop-filter: blur(22px) saturate(1.4);
            backdrop-filter: blur(22px) saturate(1.4);
            box-shadow: 0 10px 30px rgba(12, 39, 80, .16), inset 0 1px 0 rgba(255, 255, 255, .8);
        }

        html body .page .form-card input,
        html body .page .form-card select,
        html body .page .form-card textarea {
            background: rgba(255, 255, 255, .55);
            border-color: rgba(255, 255, 255, .9);
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, .9), 0 4px 14px rgba(12, 39, 80, .08);
        }

        html body .page .form-card input[readonly] { background: rgba(255, 255, 255, .32); }
        html body .page .form-card .booking-rules { background: rgba(238, 244, 252, .6); border-color: rgba(255, 255, 255, .8); }
        html body .page .form-card select.is-clash { border-color: #b3261e; box-shadow: 0 0 0 3px rgba(179, 38, 30, .15); }

        /* "View schedule" button and the two-day room usage pop-up */
        .schedule-open { display: inline-flex; align-items: center; gap: 8px; align-self: flex-start; min-height: 42px; margin-top: 10px; padding: 0 16px; border-radius: 12px; border: 1.5px solid #173f78; background: #ffffff; color: #173f78; font: inherit; font-size: 14px; font-weight: 700; cursor: pointer; }
        .schedule-open:hover { background: #eef4ff; }
        .schedule-open:focus-visible, .sched-cell:focus-visible, .sched-nav:focus-visible { outline: 3px solid #f5c542; outline-offset: 2px; }
        .sched-backdrop[hidden] { display: none; }
        html body .bk-frame.sched-frame { width: min(620px, 100%); text-align: left; }
        html body .bk-frame > .bk-inner.sched-inner { align-items: stretch; text-align: left; gap: 12px; padding: 40px 28px 22px; }
        .sched-head { display: flex; justify-content: space-between; align-items: flex-start; gap: 12px; padding-left: 18px; }
        .sched-title { margin: 0; font-family: 'Source Serif 4', serif; font-size: 23px; color: #0c2750; }
        .sched-sub { margin: 3px 0 0; font-size: 13.5px; font-weight: 500; color: #33415a; }
        .sched-close { flex: none; width: 42px; height: 42px; border: 0; border-radius: 50%; background: #eef2f8; color: #0c2750; display: grid; place-items: center; cursor: pointer; }
        .sched-weeknav { display: flex; align-items: center; justify-content: center; gap: 14px; font-size: 15px; font-weight: 700; color: #0c2750; }
        .sched-nav { width: 40px; height: 40px; border-radius: 50%; border: 1.5px solid #c9d5e6; background: #ffffff; color: #173f78; display: grid; place-items: center; cursor: pointer; }
        .sched-nav:disabled { opacity: .4; cursor: not-allowed; }
        .sched-legend { display: flex; flex-wrap: wrap; justify-content: center; gap: 6px 16px; font-size: 12.5px; font-weight: 600; color: #33415a; }
        .sched-legend span { display: inline-flex; align-items: center; gap: 6px; }
        .sched-legend i { width: 14px; height: 14px; border-radius: 4px; }
        .sched-scroll { overflow-x: auto; }
        .sched-grid { display: grid; grid-template-columns: 118px repeat(2, minmax(120px, 1fr)); gap: 5px; }
        .sched-colhead { padding: 7px 4px; border-radius: 8px; background: #d5ece9; color: #0c2750; text-align: center; font-size: 12.5px; font-weight: 700; line-height: 1.3; }
        .sched-colhead.is-chosen { background: #173f78; color: #ffffff; }
        .sched-time { display: flex; align-items: center; padding: 0 6px; border-radius: 8px; background: #f2f5fa; color: #14223b; font-size: 12.5px; font-weight: 600; font-variant-numeric: tabular-nums; }
        .sched-cell { min-height: 38px; padding: 0 4px; border-radius: 10px; font: inherit; font-size: 12.5px; font-weight: 700; cursor: pointer; }
        .sched-cell:disabled { cursor: not-allowed; }
        .sched-cell.is-free, .sched-legend .is-free { background: #e6f6ed; border: 1.5px solid #1f9d5a; color: #14532d; }
        .sched-cell.is-free:hover { background: #d3f0df; }
        .sched-cell.is-chosen, .sched-legend .is-chosen { background: #f5c542; border: 1.5px solid #e2b13c; color: #0c2750; }
        .sched-cell.is-pending, .sched-legend .is-pending { background: #fff1c9; border: 1.5px dashed #b7791f; color: #5a4300; }
        .sched-cell.is-approved, .sched-legend .is-approved { background: #e3e7ee; border: 1.5px solid #8a94a6; color: #3a4456; }
        .sched-cell.is-mine, .sched-legend .is-mine { background: #e8f0fc; border: 1.5px solid #1d5fbf; color: #173f78; }
        .sched-cell.is-break, .sched-cell.is-closed, .sched-cell.is-past, .sched-legend .is-break { background: repeating-linear-gradient(135deg, #eef1f6 0 6px, #e1e6ee 6px 12px); border: 1.5px solid #dfe4ec; color: #4a5568; }
        .sched-status { margin: 0; min-height: 20px; font-size: 14px; font-weight: 600; color: #33415a; }
        .sched-status.is-ready { color: #14532d; }
        html body .bk-frame .sched-foot { justify-content: flex-end; }
        html body .bk-frame .sched-foot .bk-btn1, html body .bk-frame .sched-foot .bk-btn2 { flex: 0 1 220px; }
        html body .bk-frame .sched-foot .bk-btn1:disabled { opacity: .5; cursor: not-allowed; }
        @media (prefers-reduced-motion: reduce) { .sched-cell { transition: none; } }
        /* Keep the slot grid at full height so the pop-up scrolls instead of squashing it */
        html body .sched-scroll { flex: none; }
        @media (max-width: 520px) {
            html body .bk-frame > .bk-inner.sched-inner { padding: 40px 14px 16px; gap: 10px; }
            html body .sched-head { padding: 26px 0 0; }
            html body .sched-title { font-size: 19px; }
            html body .sched-grid { grid-template-columns: 76px repeat(2, minmax(0, 1fr)); gap: 4px; }
            html body .sched-time { font-size: 11.5px; padding: 0 4px; }
            html body .bk-frame .sched-foot .bk-btn1, html body .bk-frame .sched-foot .bk-btn2 { flex: none; }
        }

        @auth
            @if (auth()->user()->prefersDarkMode())
                /* Navy-to-gold veil thin enough for the campus photo to show through the glass */
                html body .site-bg.site-bg.site-bg.site-bg::after {
                    background: linear-gradient(110deg, rgba(10, 23, 54, .84) 0%, rgba(19, 35, 74, .80) 40%, rgba(52, 58, 82, .74) 72%, rgba(138, 106, 48, .74) 100%);
                }

                html body .page .form-card {
                    background: linear-gradient(135deg, rgba(255, 255, 255, .16) 0%, rgba(255, 255, 255, .06) 100%);
                    border-color: rgba(255, 255, 255, .34);
                    box-shadow: 0 10px 30px rgba(12, 39, 80, .16), inset 0 1px 0 rgba(255, 255, 255, .28);
                }

                html body .page .form-card input,
                html body .page .form-card select,
                html body .page .form-card textarea {
                    background: rgba(255, 255, 255, .10) !important;
                    border-color: rgba(255, 255, 255, .34) !important;
                    color: #ffffff !important;
                    color-scheme: dark;
                    box-shadow: inset 0 1px 0 rgba(255, 255, 255, .18) !important;
                }

                html body main.page .form-card input[readonly] { background: rgba(255, 255, 255, .05) !important; color: #c3cde0 !important; }
                html body .page .form-card select option { background: #16213a; color: #e2e9f7; }
                html body .page .form-card input::placeholder,
                html body .page .form-card textarea::placeholder { color: #d3ddf0; }
                html body .page .form-card .booking-rules { background: rgba(255, 255, 255, .08); border-color: rgba(255, 255, 255, .22); color: #e2e9f7; }
                html body main.page .form-card select.is-clash { border-color: #ff8f8f !important; box-shadow: 0 0 0 3px rgba(255, 107, 107, .25) !important; }

                html body .schedule-open { background: rgba(255, 255, 255, .08); border-color: rgba(247, 217, 130, .7); color: #f7d982; }
                html body .sched-title, html body .sched-weeknav { color: #ffffff; }
                html body .sched-sub, html body .sched-legend, html body .sched-status { color: #dde6f5; }
                html body .sched-status.is-ready { color: #8ff0bf; }
                html body .sched-close, html body .sched-nav { background: rgba(255, 255, 255, .1); border-color: rgba(255, 255, 255, .3); color: #ffffff; }
                html body .sched-colhead { background: rgba(255, 255, 255, .14); color: #ffffff; }
                html body .sched-colhead.is-chosen { background: #f5c542; color: #0c2750; }
                html body .sched-time { background: rgba(255, 255, 255, .08); color: #e2e9f7; }
                html body .sched-cell.is-free, html body .sched-legend .is-free { background: rgba(95, 224, 160, .16); border-color: #5fe0a0; color: #c9f7df; }
                html body .sched-cell.is-pending, html body .sched-legend .is-pending { background: rgba(255, 200, 87, .16); border-color: #ffc857; color: #ffe3a3; }
                html body .sched-cell.is-approved, html body .sched-legend .is-approved { background: rgba(208, 214, 226, .14); border-color: #9aa3b2; color: #e2e7ef; }
                html body .sched-cell.is-mine, html body .sched-legend .is-mine { background: rgba(120, 170, 255, .18); border-color: #8fb6ff; color: #d6e4ff; }
                html body .sched-cell.is-break, html body .sched-cell.is-closed, html body .sched-cell.is-past, html body .sched-legend .is-break { background: repeating-linear-gradient(135deg, rgba(255,255,255,.06) 0 6px, rgba(255,255,255,.12) 6px 12px); border-color: rgba(255, 255, 255, .18); color: #c3cde0; }
            @endif
        @endauth
    </style>
</head>


<body>

    <!-- NAVIGATION -->

    @include('partials.nav', ['active' => 'book'])

    <main class="page">

        <!-- BACK BUTTON -->

        <a class="back" href="{{ route('facilities.show', $facility) }}" aria-label="{{ __('Back to :name', ['name' => $facility->name]) }}">
            {{ __('← Back') }}
        </a>

        <h1>{{ __('Request a Booking') }}</h1>

        <p class="subtitle">
            {{ __('Complete the form below to submit your facility booking request. Please make sure all information is correct.') }}
        </p>

        <div class="booking-layout">

            <!-- SELECTED FACILITY -->

            <aside class="facility">

                @if ($facility->image_url)
                    <img class="facility-photo" src="{{ $facility->image_url }}" alt="{{ $facility->name }}">
                @else
                    <div class="facility-icon">
                        <x-icon name="building" stroke-width="1.15" />
                    </div>
                @endif

                <small>{{ __('SELECTED FACILITY') }}</small>

                <strong>
                    {{ $facility->name }}
                </strong>

                <p class="facility-location">
                    <x-icon name="pin" /> {{ $facility->location }}
                </p>

                <div class="facility-capacity">
                    <x-icon name="users" /> {{ __('Capacity') }}:
                    {{ $facility->capacity
                        ? __(':count people', ['count' => $facility->capacity])
                        : __('Not specified') }}
                </div>

            </aside>

            <!-- BOOKING FORM -->

            <form class="form-card"
                  method="POST"
                  action="{{ route('bookings.store', $facility) }}">

                @csrf

                <h2 class="form-heading">
                    {{ __('Booking Information') }}
                </h2>

                <p class="form-description">
                    {{ __('Enter your personal information and preferred booking schedule.') }}
                </p>

                <div class="booking-rules" role="note">
                    <strong>{{ __('Before you book:') }}</strong>
                    <ul>
                        <li>{{ __('Bookings must be made at least :hours hours before the start time.', ['hours' => \App\Models\Booking::MIN_NOTICE_HOURS]) }}</li>
                        <li>{{ __('An admin decides within 24 hours of your request (or before the start time, if sooner).') }}</li>
                        <li>{{ __('If no decision is made in time, the request expires and is not confirmed.') }}</li>
                    </ul>
                </div>

                {{-- The time clash is shown in its own pop-up, so it is left out of this list --}}
                @php($formErrors = session('booking_clash') ? collect($errors->getBag('default')->getMessages())->except('booking_clash')->flatten() : collect($errors->all()))

                @if ($formErrors->isNotEmpty())

                    <div class="error-box">

                        <strong>{{ __('Please check your information:') }}</strong>

                        <ul>
                            @foreach ($formErrors as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>

                    </div>

                @endif

                <div class="form-grid">

                    <!-- FULL NAME -->

                    <div class="field full">

                        <label for="requester_name">
                            {{ __('Full Name') }}
                        </label>

                        <input
                            id="requester_name"
                            type="text"
                            name="requester_name"
                            value="{{ auth()->user()->name }}"
                            readonly
                            placeholder="{{ __('Enter your full name') }}"
                            maxlength="255"
                            autocomplete="name"
                            required
                        >

                        @error('requester_name')
                            <p class="error">{{ $message }}</p>
                        @enderror

                    </div>

                    <!-- EMAIL -->

                    <div class="field full">

                        <label for="requester_email">
                            {{ __('Email Address') }}
                        </label>

                        <input
                            id="requester_email"
                            type="email"
                            name="requester_email"
                            value="{{ auth()->user()->email }}"
                            readonly
                            placeholder="name@example.com"
                            maxlength="255"
                            autocomplete="email"
                            required
                        >

                        @error('requester_email')
                            <p class="error">{{ $message }}</p>
                        @enderror

                    </div>

                    <!-- BOOKING DATE -->

                    <div class="field full">

                        <label for="booking_date">
                            {{ __('Booking Date') }}
                        </label>

                        <input
                            id="booking_date"
                            type="date"
                            name="booking_date"
                            min="{{ date('Y-m-d') }}"
                            value="{{ old('booking_date', $prefill['booking_date'] ?? null) }}"
                            required
                        >

                        <span class="hint" id="bookingDateText">
                            {{ __('Click the box to choose a date from the calendar.') }}
                        </span>

                        @if ($facility->closedWeekdayNames() || $facility->upcomingHolidays()->isNotEmpty())
                            <span class="hint closed-days-hint">
                                {{ __('Closed:') }}
                                {{ collect([
                                    $facility->closedWeekdayNames() ? __('every :days', ['days' => $facility->closedWeekdayNames()]) : null,
                                    ...$facility->upcomingHolidays()->take(3)->map(fn ($holiday) => $holiday->dateRange().' ('.$holiday->label().')'),
                                ])->filter()->implode(' · ') }}
                            </span>
                        @endif

                        <button type="button" class="schedule-open" id="scheduleOpen" aria-haspopup="dialog" aria-controls="scheduleModal">
                            <x-icon name="calendar" /> {{ __('View schedule') }}
                        </button>

                        @error('booking_date')
                            <p class="error">{{ $message }}</p>
                        @enderror

                    </div>

                    <!-- START TIME -->

                    <div class="field">

                        <label for="start_time">
                            {{ __('Start Time') }}
                        </label>

                        <select id="start_time" name="start_time" required>

                            <option value="">
                                {{ __('Select start time') }}
                            </option>

                            @foreach ($facility->bookingStartTimes() as $time)

                                <option
                                    value="{{ $time }}"
                                    @selected(old('start_time', $prefill['start_time'] ?? null) === $time)
                                >
                                    {{ $time }}
                                </option>

                            @endforeach

                        </select>

                        <span class="hint">{{ __('Booking hours') }}: {{ $facility->bookingHoursLabel() }}</span>

                        @error('start_time')
                            <p class="error">{{ $message }}</p>
                        @enderror

                    </div>

                    <!-- END TIME -->

                    <div class="field">

                        <label for="end_time">
                            {{ __('End Time') }}
                        </label>

                        <select id="end_time" name="end_time" required>

                            <option value="">
                                {{ __('Select end time') }}
                            </option>

                            @foreach ($facility->bookingEndTimes() as $time)

                                <option
                                    value="{{ $time }}"
                                    @selected(old('end_time', $prefill['end_time'] ?? null) === $time)
                                >
                                    {{ $time }}
                                </option>

                            @endforeach

                        </select>

                        @error('end_time')
                            <p class="error">{{ $message }}</p>
                        @enderror

                    </div>

                    <!-- PURPOSE -->

                    <div class="field full">

                        <label for="purpose">
                            {{ __('Purpose of Booking') }}
                        </label>

                        <select id="purpose" name="purpose" required>

                            <option value="">
                                {{ __('Choose a purpose') }}
                            </option>

                            @foreach (['Study group', 'Club meeting', 'Practice', 'Presentation', 'Workshop', 'Other'] as $purpose)

                                <option
                                    value="{{ $purpose }}"
                                    @selected(old('purpose') === $purpose)
                                >
                                    {{ __($purpose) }}
                                </option>

                            @endforeach

                        </select>

                        @error('purpose')
                            <p class="error">{{ $message }}</p>
                        @enderror

                    </div>

                </div>

                <!-- SUBMIT -->

                <button class="submit-btn" type="submit">
                    {{ __('Submit Booking Request →') }}
                </button>

                <p class="note">
                    {{ __('Your request will be recorded as pending until it is reviewed. Submitting a request does not confirm the booking. Pending requests with no decision within 24 hours expire automatically.') }}
                </p>

            </form>

        </div>

    </main>

    @if (is_array($clash = session('booking_clash')))
        <div class="clash-backdrop bk-backdrop" id="clashModal" role="dialog" aria-modal="true" aria-labelledby="clashTitle" aria-describedby="clashText">
            <div class="bk-frame is-wide">
                @include('partials.popup-decor')
                <div class="clash-modal bk-inner is-form">
                    @include('partials.popup-icon', ['icon' => 'clock-alert', 'tone' => 'red'])
                    <h2 id="clashTitle" class="bk-title">{{ __('Time clash') }}<small>{{ $clash['date'] }}</small></h2>
                    <span class="bk-line" aria-hidden="true"></span>

                    <div class="bk-info is-warn">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true"><circle cx="12" cy="12" r="9.5"/><path d="M12 7v6M12 16.5h.01"/></svg>
                        <p id="clashText">{!! __('You already have a booking at this time. A student can only have <strong>one booking at a time</strong>.') !!}</p>
                    </div>

                    <div class="clash-timeline" role="img" aria-label="{{ __('Your booking: :facility, :time. New request: :new_facility, :new_time.', \Illuminate\Support\Arr::only($clash, ['facility', 'time', 'new_facility', 'new_time'])) }}">

                        <div class="clash-row" aria-hidden="true">
                            <span></span>
                            <div class="clash-ticks">
                                @foreach ($clash['ticks'] as $tick)
                                    <span style="left: {{ $tick['left'] }}%">{{ $tick['label'] }}</span>
                                @endforeach
                            </div>
                        </div>

                        <div class="clash-row" aria-hidden="true">
                            <span class="clash-row-label">{{ __('Your booking') }}<small>{{ $clash['facility'] }} · {{ $clash['status'] }}</small></span>
                            <div class="clash-track">
                                <div class="clash-bar bk-bar bk-bar-navy" style="left: {{ $clash['existing']['left'] }}%; width: {{ $clash['existing']['width'] }}%">{{ $clash['time'] }}</div>
                            </div>
                        </div>

                        <div class="clash-row" aria-hidden="true">
                            <span class="clash-row-label">{{ __('New request') }}<small>{{ $clash['new_facility'] }}</small></span>
                            <div class="clash-track">
                                <div class="clash-bar bk-bar is-new" style="left: {{ $clash['requested']['left'] }}%; width: {{ $clash['requested']['width'] }}%">{{ $clash['new_time'] }}</div>
                            </div>
                        </div>

                        <div class="clash-row" aria-hidden="true">
                            <span class="clash-row-label is-overlap bk-overlap">{{ __('Overlap') }}</span>
                            <div class="clash-track is-overlap">
                                <div class="clash-bar bk-bar" style="left: {{ $clash['overlap']['left'] }}%; width: {{ $clash['overlap']['width'] }}%"></div>
                            </div>
                        </div>

                    </div>

                    <p class="clash-tip bk-sub">{!! __('Tip: you are free from <strong>:time</strong> onwards.', ['time' => e($clash['free_from'])]) !!}</p>

                    <div class="clash-actions bk-btns">
                        <a href="{{ route('bookings.index') }}" class="clash-secondary bk-btn2"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="3"/><path d="M8 3v4M16 3v4M3 10h18M8 14h2M14 14h2M8 17h2"/></svg>{{ __('View My Bookings') }}</a>
                        <button type="button" class="clash-primary bk-btn1" id="clashChangeTime"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9.5"/><path d="M12 7v5l3 2"/></svg>{{ __('Change my time') }}</button>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <footer>
        {{ __('BOOKIFY · Smart Web-Based Facility Booking System in UPSI') }}
    </footer>

    <script>
        /*
         * The browser shows the date as mm/dd/yyyy, which is easy to fill wrongly
         * when typing day first. Open the calendar on click and show the chosen
         * date in words so the student can check it.
         */
        (function () {
            const dateInput = document.getElementById('booking_date');
            const dateText = document.getElementById('bookingDateText');

            if (!dateInput || !dateText) {
                return;
            }

            const defaultText = dateText.textContent.trim();
            // Days the admin closed this facility; the server checks again on submit
            const closures = {{ \Illuminate\Support\Js::from([
                'weekdays' => array_map(fn (int $day) => [
                    'day' => $day % 7,
                    'reason' => __('Closed every :day', ['day' => \App\Models\Facility::weekdayName($day)]),
                ], $facility->closedWeekdays()),
                'holidays' => $facility->upcomingHolidays()->map(fn ($holiday) => [
                    'from' => $holiday->starts_on->toDateString(),
                    'to' => $holiday->ends_on->toDateString(),
                    'reason' => $holiday->label(),
                ])->values(),
            ]) }};
            const textFor = {{ \Illuminate\Support\Js::from([
                'closed' => __('This facility is closed on this date (:reason). Please choose another date.'),
                'passed' => __('This date has already passed. Please choose today or a later date.'),
                'chosen' => __('Chosen date: :date'),
                'locale' => app()->getLocale() === 'ms' ? 'ms-MY' : 'en-GB',
            ]) }};

            dateInput.addEventListener('click', function () {
                if (typeof dateInput.showPicker === 'function') {
                    try {
                        dateInput.showPicker();
                    } catch (error) {
                        // Some browsers block the picker; typing still works.
                    }
                }
            });

            function showChosenDate() {
                if (!dateInput.value) {
                    dateText.textContent = defaultText;
                    dateText.style.color = '';
                    return;
                }

                const chosen = new Date(dateInput.value + 'T00:00:00');

                dateInput.setCustomValidity('');

                if (dateInput.min && dateInput.value < dateInput.min) {
                    dateText.textContent = textFor.passed;
                    dateText.style.color = 'var(--red)';
                    return;
                }

                const holiday = closures.holidays.find(item => dateInput.value >= item.from && dateInput.value <= item.to);
                const weekday = closures.weekdays.find(item => item.day === chosen.getDay());
                const closedReason = holiday ? holiday.reason : (weekday ? weekday.reason : null);

                if (closedReason) {
                    const message = textFor.closed.replace(':reason', closedReason);
                    dateText.textContent = message;
                    dateText.style.color = 'var(--red)';
                    dateInput.setCustomValidity(message);
                    return;
                }

                dateText.textContent = textFor.chosen.replace(':date', chosen.toLocaleDateString(textFor.locale, {
                    weekday: 'long',
                    day: 'numeric',
                    month: 'long',
                    year: 'numeric',
                }));
                dateText.style.color = 'var(--primary)';
            }

            dateInput.addEventListener('change', showChosenDate);
            dateInput.addEventListener('input', showChosenDate);
            showChosenDate();
        })();
    </script>

    <script>
        /*
         * "Time clash" pop-up: closing it puts the student back on the start time,
         * with everything they typed still in the form.
         */
        (function () {
            const modal = document.getElementById('clashModal');

            if (!modal) {
                return;
            }

            const changeButton = document.getElementById('clashChangeTime');
            const timeFields = ['start_time', 'end_time'].map(id => document.getElementById(id)).filter(Boolean);

            function closeModal() {
                window.BookifyPopup.hide(modal, () => {
                    modal.hidden = true;
                    timeFields.forEach(field => field.classList.add('is-clash'));

                    if (timeFields[0]) {
                        timeFields[0].focus();
                    }
                });
            }

            timeFields.forEach(field => field.addEventListener('change', () => {
                timeFields.forEach(item => item.classList.remove('is-clash'));
            }));

            changeButton.addEventListener('click', closeModal);
            modal.addEventListener('click', event => {
                if (event.target === modal) {
                    closeModal();
                }
            });
            modal.addEventListener('keydown', event => {
                if (event.key === 'Escape') {
                    closeModal();
                }
            });

            changeButton.focus();
            window.BookifyPopup.play('warning');

        })();
    </script>

    {{-- "View schedule": two days of free and taken times for this facility --}}
    <div class="sched-backdrop clash-backdrop bk-backdrop" id="scheduleModal" role="dialog" aria-modal="true" aria-labelledby="scheduleTitle" hidden
         data-url="{{ route('facilities.schedule', $facility) }}">
        <div class="bk-frame sched-frame">
            @include('partials.popup-decor')
            <div class="bk-inner sched-inner">
                <div class="sched-head">
                    <div>
                        <h2 id="scheduleTitle" class="sched-title">{{ __('Room usage schedule') }} · {{ $facility->name }}</h2>
                        <p class="sched-sub">{{ __('Tap a free slot to choose it. Tap a later free slot to make your booking longer.') }}</p>
                    </div>
                    <button type="button" class="sched-close" data-schedule-close aria-label="{{ __('Close schedule') }}">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg>
                    </button>
                </div>

                <div class="sched-weeknav">
                    <button type="button" class="sched-nav" id="schedulePrev" aria-label="{{ __('Earlier days') }}"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M15 6l-6 6 6 6"/></svg></button>
                    <span id="scheduleWeek" aria-live="polite">…</span>
                    <button type="button" class="sched-nav" id="scheduleNext" aria-label="{{ __('Later days') }}"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 6l6 6-6 6"/></svg></button>
                </div>

                <div class="sched-legend">
                    <span><i class="is-free"></i>{{ __('Free') }}</span>
                    <span><i class="is-chosen"></i>{{ __('Your choice') }}</span>
                    <span><i class="is-pending"></i>{{ __('Booked · waiting for approval') }}</span>
                    <span><i class="is-approved"></i>{{ __('Booked · approved') }}</span>
                    <span><i class="is-mine"></i>{{ __('Your booking') }}</span>
                    <span><i class="is-break"></i>{{ __('Not available') }}</span>
                </div>

                <div class="sched-scroll">
                    <div class="sched-grid" id="scheduleGrid"></div>
                </div>

                <p class="sched-status" id="scheduleStatus" role="status"></p>

                <div class="bk-btns sched-foot">
                    <button type="button" class="bk-btn2" data-schedule-close>{{ __('Close') }}</button>
                    <button type="button" class="bk-btn1" id="scheduleUse" disabled>{{ __('Use this time') }}</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        /*
         * "View schedule": loads two days of slots (today and tomorrow first), lets the student pick a free
         * run of hours and copies the choice into the date and time fields.
         * The server checks the time again when the form is sent.
         */
        (function () {
            const modal = document.getElementById('scheduleModal');
            const openButton = document.getElementById('scheduleOpen');

            if (!modal || !openButton) {
                return;
            }

            const grid = document.getElementById('scheduleGrid');
            const weekLabel = document.getElementById('scheduleWeek');
            const status = document.getElementById('scheduleStatus');
            const prevButton = document.getElementById('schedulePrev');
            const nextButton = document.getElementById('scheduleNext');
            const useButton = document.getElementById('scheduleUse');
            const dateInput = document.getElementById('booking_date');
            const startSelect = document.getElementById('start_time');
            const endSelect = document.getElementById('end_time');
            const text = {{ \Illuminate\Support\Js::from([
                'time' => __('Time'),
                'loading' => __('Loading the schedule…'),
                'failed' => __('The schedule could not be loaded. Please try again.'),
                'pick' => __('Choose a free slot.'),
                'chosen' => __('Your booking: :day, :start – :end. This time is free.'),
                'labels' => [
                    'free' => '',
                    'pending' => __('Pending'),
                    'approved' => __('Booked'),
                    'mine' => __('Yours'),
                    'break' => __('Break'),
                    'closed' => __('Closed'),
                    'past' => __('Too soon'),
                ],
                'titles' => [
                    'free' => __('Free'),
                    'pending' => __('Booked · waiting for approval'),
                    'approved' => __('Booked · approved'),
                    'mine' => __('Your booking'),
                    'break' => __('Lunch break'),
                    'closed' => __('Closed'),
                    'past' => __('Too soon to book'),
                ],
            ]) }};
            let data = null;
            let choice = null;
            let opener = null;

            function isFree(dayIndex, slotIndex) {
                const slot = data.days[dayIndex] && data.days[dayIndex].slots[slotIndex];

                return Boolean(slot) && slot.state === 'free';
            }

            function runIsFree(dayIndex, from, to) {
                for (let index = from; index <= to; index++) {
                    if (!isFree(dayIndex, index)) {
                        return false;
                    }
                }

                return true;
            }

            function pick(dayIndex, slotIndex) {
                const date = data.days[dayIndex].date;

                if (choice && choice.date === date && slotIndex > choice.from && runIsFree(dayIndex, choice.from, slotIndex)) {
                    choice.to = slotIndex;
                } else {
                    choice = { date, from: slotIndex, to: slotIndex };
                }

                const day = data.days[dayIndex];
                choice.dayText = day.weekday + ' ' + day.label;
                choice.start = day.slots[choice.from].start;
                choice.end = day.slots[choice.to].end;

                render();
            }

            function render() {
                grid.replaceChildren();

                const corner = document.createElement('div');
                corner.className = 'sched-colhead';
                corner.textContent = text.time;
                grid.append(corner);

                data.days.forEach(day => {
                    const head = document.createElement('div');
                    head.className = 'sched-colhead' + (choice && choice.date === day.date ? ' is-chosen' : '');
                    head.textContent = day.weekday + ' ' + day.label;
                    grid.append(head);
                });

                data.days[0].slots.forEach((firstDaySlot, slotIndex) => {
                    const time = document.createElement('div');
                    time.className = 'sched-time';
                    time.textContent = firstDaySlot.start + ' – ' + firstDaySlot.end;
                    grid.append(time);

                    data.days.forEach((day, dayIndex) => {
                        const slot = day.slots[slotIndex];
                        const chosen = choice && choice.date === day.date && slotIndex >= choice.from && slotIndex <= choice.to;
                        const state = chosen ? 'chosen' : slot.state;
                        const cell = document.createElement('button');
                        const title = chosen ? @json(__('Your choice')) : (day.closed && slot.state === 'closed' ? day.closed : text.titles[slot.state]);

                        cell.type = 'button';
                        cell.className = 'sched-cell is-' + state;
                        cell.textContent = chosen ? @json(__('Your choice')) : text.labels[slot.state];
                        cell.title = title;
                        cell.setAttribute('aria-label', day.weekday + ' ' + day.label + ', ' + slot.start + ' – ' + slot.end + ': ' + title);
                        cell.disabled = slot.state !== 'free';

                        if (chosen) {
                            cell.setAttribute('aria-pressed', 'true');
                        }

                        cell.addEventListener('click', () => pick(dayIndex, slotIndex));
                        grid.append(cell);
                    });
                });

                weekLabel.textContent = data.label;
                prevButton.disabled = !data.previous;

                // The choice stays even while the student looks at other days
                if (choice) {
                    status.textContent = text.chosen
                        .replace(':day', choice.dayText)
                        .replace(':start', choice.start)
                        .replace(':end', choice.end);
                    status.classList.add('is-ready');
                } else {
                    status.textContent = text.pick;
                    status.classList.remove('is-ready');
                }

                useButton.disabled = !choice;
            }

            function load(firstDay) {
                status.textContent = text.loading;
                status.classList.remove('is-ready');

                const url = new URL(modal.dataset.url, window.location.origin);

                if (firstDay) {
                    url.searchParams.set('from', firstDay);
                }

                return fetch(url, { headers: { Accept: 'application/json' }, credentials: 'same-origin' })
                    .then(response => {
                        if (!response.ok) {
                            throw new Error(response.status);
                        }

                        return response.json();
                    })
                    .then(json => {
                        data = json;

                        // Keep a choice only if it fits this facility's hours and is still free
                        if (choice) {
                            const dayIndex = data.days.findIndex(day => day.date === choice.date);

                            if (dayIndex !== -1) {
                                const slots = data.days[dayIndex].slots;
                                choice.from = slots.findIndex(slot => slot.start === choice.start);
                                choice.to = slots.findIndex(slot => slot.end === choice.end);

                                if (choice.from === -1 || choice.to < choice.from || !runIsFree(dayIndex, choice.from, choice.to)) {
                                    choice = null;
                                }
                            }
                        }

                        render();
                    })
                    .catch(() => {
                        status.textContent = text.failed;
                    });
            }

            function choiceFromForm() {
                if (!dateInput.value || !startSelect.value || !endSelect.value) {
                    return null;
                }

                if (endSelect.value <= startSelect.value) {
                    return null;
                }

                const shownDate = document.getElementById('bookingDateText');

                return {
                    date: dateInput.value,
                    from: -1,
                    to: -1,
                    dayText: shownDate && shownDate.textContent.trim() ? shownDate.textContent.trim() : dateInput.value,
                    start: startSelect.value,
                    end: endSelect.value,
                };
            }

            function open() {
                opener = document.activeElement;
                choice = choiceFromForm();
                modal.hidden = false;
                window.BookifyPopup.play('info');
                // Start at the date the student already picked, so that day is shown first
                load(dateInput.value || null).then(() => {
                    const target = grid.querySelector('.sched-cell.is-chosen') || grid.querySelector('.sched-cell.is-free') || nextButton;
                    target.focus();
                });
            }

            function close() {
                window.BookifyPopup.hide(modal, () => {
                    modal.hidden = true;

                    if (opener) {
                        opener.focus();
                    }
                });
            }

            function setSelect(select, value) {
                if (![...select.options].some(option => option.value === value)) {
                    const option = document.createElement('option');
                    option.value = value;
                    option.textContent = value;
                    select.append(option);
                }

                select.value = value;
                select.dispatchEvent(new Event('change', { bubbles: true }));
            }

            openButton.addEventListener('click', open);
            prevButton.addEventListener('click', () => data && data.previous && load(data.previous));
            nextButton.addEventListener('click', () => data && load(data.next));

            useButton.addEventListener('click', () => {
                if (!choice) {
                    return;
                }

                dateInput.value = choice.date;
                dateInput.dispatchEvent(new Event('change', { bubbles: true }));
                setSelect(startSelect, choice.start);
                setSelect(endSelect, choice.end);
                opener = endSelect;
                close();
            });

            modal.querySelectorAll('[data-schedule-close]').forEach(button => button.addEventListener('click', close));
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

</body>
</html>
