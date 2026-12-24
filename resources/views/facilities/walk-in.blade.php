<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Walk-in Spaces | BOOKIFY</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Source+Serif+4:ital,wght@0,600;0,700;1,700&display=swap" rel="stylesheet">

    <style>
        * { box-sizing: border-box; }

        body { margin: 0; }

        @media (prefers-reduced-motion: no-preference) {
            html { scroll-behavior: smooth; }
        }

        /* ---------- Design tokens ---------- */

        .ws-page {
            --ws-cream: #F4EFE6;
            --ws-white: #FFFFFF;
            --ws-navy: #12306A;
            --ws-navy-button: #12306A;
            --ws-navy-band: #12306A;
            --ws-heading: #12306A;
            --ws-red: #C8102E;
            --ws-red-text: #C8102E;
            --ws-ink: #16213A;
            --ws-muted: #4A5672;
            --ws-line: #E2DBCD;
            --ws-open-fg: #0F6B3B;
            --ws-open-bg: #E3F3EA;
            --ws-closed-fg: #A3122A;
            --ws-closed-bg: #FBE4E7;
            --ws-plain-bg: #EEE8DC;
            --ws-shadow: 0 18px 40px rgba(18, 48, 106, .16);

            background: var(--ws-cream);
            color: var(--ws-ink);
            font-family: 'Inter', system-ui, sans-serif;
            font-size: 16px;
            line-height: 1.6;
        }

        /* Dark mode (chosen in Profile › Settings) */
        .ws-dark .ws-page {
            --ws-cream: #131C2E;
            --ws-white: #1B2741;
            --ws-navy-button: #2F5EA8;
            --ws-navy-band: #0E1D3D;
            --ws-heading: #F3F7FF;
            --ws-red-text: #FF8A9B;
            --ws-ink: #E8EEF9;
            --ws-muted: #B4C1DA;
            --ws-line: #33466B;
            --ws-open-fg: #9BE7BE;
            --ws-open-bg: #173A2A;
            --ws-closed-fg: #FFB8C2;
            --ws-closed-bg: #43202A;
            --ws-plain-bg: #26365A;
            --ws-shadow: 0 18px 40px rgba(0, 0, 0, .40);
        }

        .ws-page [hidden] { display: none !important; }

        .ws-wrap {
            width: 100%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 24px;
        }

        .ws-sr {
            position: absolute;
            width: 1px;
            height: 1px;
            overflow: hidden;
            clip: rect(0 0 0 0);
            white-space: nowrap;
        }

        .ws-eyebrow {
            margin: 0 0 14px;
            color: var(--ws-red-text);
            font-size: 13px;
            font-weight: 700;
            letter-spacing: 1.6px;
            text-transform: uppercase;
        }

        .ws-h2 {
            margin: 0;
            color: var(--ws-heading);
            font-family: 'Source Serif 4', Georgia, serif;
            font-size: clamp(32px, 4vw, 48px);
            font-weight: 700;
            line-height: 1.1;
        }

        .ws-page em {
            color: var(--ws-red-text);
            font-style: italic;
        }

        /* ---------- Buttons, pills and chips ---------- */

        .ws-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            min-height: 48px;
            padding: 0 26px;
            border-radius: 999px;
            border: 2px solid transparent;
            font: inherit;
            font-size: 15px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            transition: background .2s, color .2s, border-color .2s;
        }

        .ws-btn svg { width: 18px; height: 18px; flex-shrink: 0; }

        .ws-btn-navy { background: var(--ws-navy-button); color: #FFFFFF; }
        .ws-btn-navy:hover { background: #0B2150; }

        .ws-btn-red { background: var(--ws-red); color: #FFFFFF; }
        .ws-btn-red:hover { background: #A30D25; }

        .ws-btn-outline { background: transparent; color: var(--ws-heading); border-color: var(--ws-heading); }
        .ws-btn-outline:hover { background: var(--ws-heading); color: var(--ws-white); }

        .ws-btn-light { background: transparent; color: #FFFFFF; border-color: rgba(255, 255, 255, .7); }
        .ws-btn-light:hover { background: #FFFFFF; color: var(--ws-navy); }

        .ws-btn:focus-visible,
        .ws-chip:focus-visible,
        .ws-toggle:focus-visible,
        .ws-row:focus-visible,
        .ws-tl-name a:focus-visible {
            outline: 3px solid #F2C14E;
            outline-offset: 3px;
        }

        .ws-pill {
            display: inline-flex;
            align-items: center;
            min-height: 28px;
            padding: 3px 12px;
            border-radius: 999px;
            font-size: 13px;
            font-weight: 600;
            line-height: 1.3;
            white-space: nowrap;
        }

        .ws-pill-open { color: var(--ws-open-fg); background: var(--ws-open-bg); }
        .ws-pill-closed { color: var(--ws-closed-fg); background: var(--ws-closed-bg); }
        .ws-pill-unknown,
        .ws-pill-plain { color: var(--ws-ink); background: var(--ws-plain-bg); }

        /* ---------- 2. Hero ---------- */

        .ws-hero { padding: 72px 0 96px; }

        .ws-hero-grid {
            display: grid;
            grid-template-columns: minmax(0, 1.1fr) minmax(0, .9fr);
            gap: 56px;
            align-items: center;
        }

        .ws-hero-title {
            margin: 0 0 22px;
            color: var(--ws-heading);
            font-family: 'Source Serif 4', Georgia, serif;
            font-size: clamp(46px, 7vw, 84px);
            font-weight: 700;
            line-height: 1.02;
            letter-spacing: -1px;
        }

        .ws-hero-sub {
            max-width: 520px;
            margin: 0 0 32px;
            color: var(--ws-muted);
            font-size: 18px;
        }

        .ws-hero-actions {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 18px 24px;
        }

        .ws-live {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            margin: 0;
            color: var(--ws-ink);
            font-size: 15px;
            font-weight: 500;
        }

        .ws-live-dot {
            width: 10px;
            height: 10px;
            border-radius: 50%;
            background: #1E9E5A;
            box-shadow: 0 0 0 4px rgba(30, 158, 90, .18);
            flex-shrink: 0;
        }

        @media (prefers-reduced-motion: no-preference) {
            .ws-live-dot { animation: wsPulse 2s ease-in-out infinite; }
        }

        @keyframes wsPulse {
            50% { box-shadow: 0 0 0 8px rgba(30, 158, 90, 0); }
        }

        .ws-collage {
            position: relative;
            width: 100%;
            max-width: 500px;
            margin-left: auto;
            padding: 0 0 36px 64px;
        }

        .ws-collage-main {
            display: block;
            width: 100%;
            aspect-ratio: 4 / 5;
            object-fit: cover;
            border-radius: 220px 220px 12px 12px;
            background: var(--ws-plain-bg);
        }

        .ws-collage-empty {
            display: grid;
            place-items: center;
            color: var(--ws-heading);
        }

        .ws-collage-empty svg { width: 72px; height: 72px; opacity: .6; }

        .ws-collage-small {
            position: absolute;
            left: 0;
            bottom: 0;
            width: 46%;
            aspect-ratio: 1 / 1;
            object-fit: cover;
            border-radius: 20px;
            border: 8px solid var(--ws-cream);
            background: var(--ws-plain-bg);
        }

        .ws-badge {
            position: absolute;
            top: 9%;
            left: 6px;
            width: 132px;
            height: 132px;
            margin: 0;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            background: var(--ws-red);
            color: #FFFFFF;
            text-align: center;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 1px;
            line-height: 1.25;
            text-transform: uppercase;
            transform: rotate(-8deg);
            box-shadow: 0 10px 24px rgba(200, 16, 46, .28);
        }

        .ws-badge strong {
            font-family: 'Source Serif 4', Georgia, serif;
            font-size: 42px;
            line-height: 1;
            letter-spacing: 0;
        }

        /* ---------- 3. Timeline ---------- */

        .ws-timeline {
            padding: 80px 0;
            background: var(--ws-navy-band);
            color: #FFFFFF;
        }

        .ws-timeline .ws-eyebrow { color: #FFB3BF; }
        .ws-timeline .ws-h2 { color: #FFFFFF; }

        .ws-timeline-head {
            display: flex;
            flex-wrap: wrap;
            align-items: flex-end;
            justify-content: space-between;
            gap: 16px 32px;
            margin-bottom: 36px;
        }

        .ws-hint {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            margin: 0;
            color: #D5DEEF;
            font-size: 14px;
        }

        .ws-hint-line {
            width: 3px;
            height: 22px;
            border-radius: 2px;
            background: #FF5A6E;
        }

        .ws-tl {
            --ws-tl-name: 280px;
            --now: 0%;
        }

        .ws-tl-row {
            display: grid;
            grid-template-columns: var(--ws-tl-name) minmax(0, 1fr);
            gap: 24px;
            align-items: center;
        }

        .ws-tl-scale { padding-bottom: 10px; }

        .ws-tl-hours {
            position: relative;
            height: 20px;
            color: #D5DEEF;
            font-size: 12px;
            font-weight: 600;
        }

        .ws-tl-hours span {
            position: absolute;
            top: 0;
            transform: translateX(-50%);
            white-space: nowrap;
        }

        .ws-tl-hours span:first-child { transform: none; }
        .ws-tl-hours span:last-child { transform: translateX(-100%); }

        .ws-tl-item {
            padding: 14px 0;
            border-top: 1px solid rgba(255, 255, 255, .14);
        }

        .ws-tl-name {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            gap: 6px;
            min-width: 0;
        }

        .ws-tl-name a {
            max-width: 100%;
            color: #FFFFFF;
            font-weight: 600;
            text-decoration: none;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .ws-tl-name a:hover { text-decoration: underline; }

        .ws-tl-col {
            position: relative;
            align-self: stretch;
            display: flex;
            align-items: center;
            margin: -14px 0;
            padding: 14px 0;
        }

        .ws-tl-track {
            position: relative;
            width: 100%;
            height: 26px;
            border-radius: 999px;
            background: rgba(255, 255, 255, .10);
        }

        .ws-tl-bar {
            position: absolute;
            top: 0;
            bottom: 0;
            border-radius: 999px;
            background: #FFFFFF;
        }

        .ws-tl-bar.is-off { background: rgba(255, 255, 255, .35); }

        .ws-tl-none {
            position: absolute;
            inset: 0;
            display: flex;
            align-items: center;
            padding-left: 14px;
            color: #D5DEEF;
            font-size: 12px;
        }

        /* Red "now" line; rows touch so the line looks continuous */
        .ws-tl-col::after,
        .ws-tl-hours::after {
            content: '';
            position: absolute;
            top: 0;
            bottom: 0;
            left: var(--now);
            width: 3px;
            margin-left: -1px;
            background: #FF5A6E;
            pointer-events: none;
        }

        .ws-tl-hours::after { top: 26px; bottom: -10px; }

        .ws-tl.is-now-off .ws-tl-col::after,
        .ws-tl.is-now-off .ws-tl-hours::after { display: none; }

        .ws-tl-more { margin-top: 28px; }

        .ws-tl-empty { margin: 0; color: #D5DEEF; }

        /* ---------- 4. Featured spaces ---------- */

        .ws-featured { padding: 96px 0 40px; }

        .ws-featured-head { margin-bottom: 36px; }

        .ws-feature {
            position: relative;
            display: flex;
            align-items: flex-end;
            min-height: 600px;
            margin-bottom: 40px;
            padding: 40px;
            border-radius: 20px;
            overflow: hidden;
            background: var(--ws-plain-bg);
        }

        .ws-feature.is-right { justify-content: flex-end; }

        .ws-feature-photo {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .ws-feature-nophoto {
            display: grid;
            place-items: center;
            color: var(--ws-heading);
        }

        .ws-feature-nophoto svg { width: 96px; height: 96px; opacity: .35; }

        .ws-feature-card {
            position: relative;
            width: 100%;
            max-width: 460px;
            padding: 30px;
            border-radius: 16px;
            background: var(--ws-white);
            box-shadow: var(--ws-shadow);
        }

        .ws-feature-label {
            margin: 0 0 10px;
            color: var(--ws-red-text);
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 1.4px;
            text-transform: uppercase;
        }

        .ws-feature-card h3 {
            margin: 0 0 10px;
            color: var(--ws-heading);
            font-family: 'Source Serif 4', Georgia, serif;
            font-size: 32px;
            line-height: 1.15;
        }

        .ws-feature-card p.ws-feature-text {
            margin: 0 0 18px;
            color: var(--ws-muted);
            font-size: 15px;
        }

        .ws-pills {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin: 0 0 22px;
            padding: 0;
            list-style: none;
        }

        .ws-feature-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
        }

        /* ---------- 5. All spaces directory ---------- */

        .ws-directory {
            padding: 88px 0;
            background: var(--ws-white);
        }

        .ws-dir-head {
            display: flex;
            flex-wrap: wrap;
            align-items: flex-end;
            justify-content: space-between;
            gap: 10px 24px;
            margin-bottom: 28px;
        }

        .ws-dir-head p {
            margin: 0;
            color: var(--ws-muted);
            font-size: 15px;
        }

        .ws-filters {
            display: flex;
            flex-direction: column;
            gap: 16px;
            margin-bottom: 40px;
            padding-bottom: 28px;
            border-bottom: 1px solid var(--ws-line);
        }

        .ws-search {
            position: relative;
            display: block;
            max-width: 520px;
        }

        .ws-search svg {
            position: absolute;
            top: 50%;
            left: 18px;
            width: 20px;
            height: 20px;
            transform: translateY(-50%);
            color: var(--ws-muted);
            pointer-events: none;
        }

        .ws-search input {
            width: 100%;
            min-height: 50px;
            padding: 0 20px 0 48px;
            border: 1.5px solid var(--ws-line);
            border-radius: 999px;
            background: var(--ws-cream);
            color: var(--ws-ink);
            font: inherit;
            font-size: 15px;
        }

        .ws-search input::placeholder { color: var(--ws-muted); opacity: 1; }

        .ws-search input:focus {
            outline: none;
            border-color: var(--ws-heading);
            box-shadow: 0 0 0 3px rgba(18, 48, 106, .18);
        }

        .ws-filter-row {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 10px;
        }

        .ws-filter-label {
            min-width: 76px;
            color: var(--ws-muted);
            font-size: 13px;
            font-weight: 600;
        }

        .ws-chip {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            min-height: 44px;
            padding: 0 18px;
            border: 1.5px solid var(--ws-line);
            border-radius: 999px;
            background: transparent;
            color: var(--ws-ink);
            font: inherit;
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            transition: background .2s, color .2s, border-color .2s;
        }

        .ws-chip:hover { border-color: var(--ws-heading); }

        .ws-chip[aria-pressed="true"] {
            background: var(--ws-navy-button);
            border-color: var(--ws-navy-button);
            color: #FFFFFF;
        }

        .ws-chip-count {
            min-width: 22px;
            padding: 0 6px;
            border-radius: 999px;
            background: var(--ws-plain-bg);
            color: var(--ws-ink);
            font-size: 12px;
            font-weight: 600;
            text-align: center;
        }

        .ws-chip[aria-pressed="true"] .ws-chip-count { background: rgba(255, 255, 255, .2); color: #FFFFFF; }

        .ws-toggle {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            align-self: flex-start;
            min-height: 44px;
            padding: 0 18px 0 8px;
            border: 1.5px solid var(--ws-line);
            border-radius: 999px;
            background: transparent;
            color: var(--ws-ink);
            font: inherit;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
        }

        .ws-toggle-track {
            position: relative;
            width: 44px;
            height: 26px;
            border-radius: 999px;
            background: var(--ws-plain-bg);
            border: 1.5px solid var(--ws-muted);
            transition: background .2s;
        }

        .ws-toggle-thumb {
            position: absolute;
            top: 2px;
            left: 2px;
            width: 19px;
            height: 19px;
            border-radius: 50%;
            background: var(--ws-muted);
            transition: transform .2s, background .2s;
        }

        .ws-toggle[aria-pressed="true"] .ws-toggle-track { background: #1E9E5A; border-color: #1E9E5A; }
        .ws-toggle[aria-pressed="true"] .ws-toggle-thumb { transform: translateX(18px); background: #FFFFFF; }

        .ws-group + .ws-group { margin-top: 44px; }

        .ws-group-title {
            display: inline-block;
            margin: 0 0 8px;
            padding-bottom: 6px;
            border-bottom: 2px solid var(--ws-heading);
            color: var(--ws-heading);
            font-size: 13px;
            font-weight: 700;
            letter-spacing: 1.4px;
            text-transform: uppercase;
        }

        .ws-rows {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            column-gap: 48px;
            margin: 0;
            padding: 0;
            list-style: none;
        }

        .ws-row {
            display: grid;
            grid-template-columns: 64px minmax(0, 1fr) auto;
            align-items: center;
            gap: 16px;
            padding: 16px 4px;
            border-bottom: 1px solid var(--ws-line);
            color: inherit;
            text-decoration: none;
            border-radius: 4px;
        }

        .ws-row:hover strong { text-decoration: underline; }

        .ws-thumb {
            width: 64px;
            height: 64px;
            border-radius: 14px;
            object-fit: cover;
            background: var(--ws-plain-bg);
        }

        .ws-thumb-empty {
            display: grid;
            place-items: center;
            color: var(--ws-heading);
        }

        .ws-thumb-empty svg { width: 26px; height: 26px; opacity: .6; }

        .ws-row-text { min-width: 0; display: flex; flex-direction: column; gap: 2px; }

        .ws-row-text strong {
            color: var(--ws-heading);
            font-size: 16px;
            font-weight: 700;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .ws-row-text span { color: var(--ws-muted); font-size: 14px; }

        .ws-empty {
            margin: 8px 0 0;
            padding: 28px;
            border-radius: 16px;
            background: var(--ws-cream);
            color: var(--ws-muted);
            text-align: center;
        }

        /* ---------- 6. Call to action ---------- */

        .ws-cta { padding: 88px 0; }

        .ws-cta-inner {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 24px 40px;
        }

        .ws-cta-title { max-width: 640px; }

        /* ---------- 7. Footer ---------- */

        .ws-footer {
            padding: 32px 0 40px;
            border-top: 1px solid var(--ws-line);
            color: var(--ws-muted);
            font-size: 14px;
        }

        .ws-footer p { margin: 0 0 4px; }
        .ws-footer p:first-child { color: var(--ws-ink); font-weight: 600; }

        /* ---------- Responsive ---------- */

        @media (max-width: 960px) {
            .ws-hero { padding: 48px 0 72px; }
            .ws-hero-grid { grid-template-columns: 1fr; gap: 48px; }
            .ws-collage { max-width: 440px; margin: 0 auto; }
            .ws-tl { --ws-tl-name: 200px; }
            .ws-rows { grid-template-columns: 1fr; }
        }

        @media (max-width: 640px) {
            .ws-wrap { padding: 0 18px; }
            .ws-hero-sub { font-size: 16px; }
            .ws-collage { max-width: 340px; padding: 0 0 28px 44px; }
            .ws-badge { width: 104px; height: 104px; font-size: 10px; }
            .ws-badge strong { font-size: 32px; }
            .ws-timeline,
            .ws-directory,
            .ws-cta { padding: 64px 0; }
            .ws-tl { --ws-tl-name: 112px; }
            .ws-tl-row { gap: 12px; }
            .ws-tl-name a { font-size: 14px; white-space: normal; }
            .ws-tl-name .ws-pill { font-size: 11px; padding: 2px 8px; white-space: normal; }
            .ws-tl-hours { font-size: 10px; }
            .ws-tl-hours span:nth-child(even) { display: none; }
            .ws-feature { min-height: 600px; padding: 16px; }
            .ws-feature-card { max-width: none; padding: 22px; }
            .ws-feature-card h3 { font-size: 26px; }
            .ws-row { grid-template-columns: 56px minmax(0, 1fr); }
            .ws-thumb { width: 56px; height: 56px; }
            .ws-row .ws-pill { grid-column: 2; justify-self: start; }
            .ws-filter-label { width: 100%; }
        }

        @media (prefers-reduced-motion: reduce) {
            .ws-btn,
            .ws-chip,
            .ws-toggle-track,
            .ws-toggle-thumb { transition: none; }
        }
    </style>
</head>

@php
    $scaleStart = 360;
    $scaleLength = 1080;
    $timelineVisible = 6;
    $campusShort = fn ($campus) => $campus ? str_replace(' · ', ' ', $campus->label()) : '';
    $directionsUrl = fn ($space) => 'https://www.google.com/maps/search/?api=1&query='.urlencode($space->name.', '.$space->location.', Universiti Pendidikan Sultan Idris');
    $spaceData = $spaces->map(function ($space) {
        $status = $space->walkInStatus();

        return [
            'id' => $space->id,
            'live' => $space->is_available && $space->opens_at && $space->closes_at,
            'state' => $status['state'],
            'label' => $status['label'],
            'open_label' => $status['open_label'],
            'closed_label' => $status['closed_label'],
            'periods' => $space->openPeriods(),
        ];
    })->values();
    $statuses = $spaces->mapWithKeys(fn ($space) => [$space->id => $space->walkInStatus()]);
@endphp

<body @class(['ws-dark' => auth()->user()->prefersDarkMode()])>

    @include('partials.nav', ['active' => 'walk-in'])

    <div class="ws-page">

        <!-- HERO -->

        <section class="ws-hero" aria-labelledby="wsHeroTitle">
            <div class="ws-wrap ws-hero-grid">

                <div>
                    <p class="ws-eyebrow">Walk-in spaces · No booking needed</p>

                    <h1 class="ws-hero-title" id="wsHeroTitle">Find your spot at <em>UPSI.</em></h1>

                    <p class="ws-hero-sub">
                        Libraries, lounges and study corners open to every student. Check the hours, then just walk in.
                    </p>

                    <div class="ws-hero-actions">
                        <a href="#timeline" class="ws-btn ws-btn-navy">See what's open now</a>

                        <p class="ws-live">
                            <span class="ws-live-dot" aria-hidden="true"></span>
                            <span id="wsLiveText">{{ $openCount }} of {{ $spaces->count() }} open · now {{ $nowLabel }}</span>
                        </p>
                    </div>
                </div>

                <div class="ws-collage">
                    @if ($heroPhotos->isNotEmpty())
                        <img src="{{ $heroPhotos[0]['url'] }}" alt="{{ $heroPhotos[0]['alt'] }}" class="ws-collage-main">
                    @else
                        <div class="ws-collage-main ws-collage-empty" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M3 21h18"/><path d="M5 21V8l7-5 7 5v13"/><path d="M9 21v-6h6v6"/></svg>
                        </div>
                    @endif

                    @if ($heroPhotos->count() > 1)
                        <img src="{{ $heroPhotos[1]['url'] }}" alt="{{ $heroPhotos[1]['alt'] }}" class="ws-collage-small">
                    @endif

                    <p class="ws-badge"><strong>0</strong> forms to<br>fill in</p>
                </div>

            </div>
        </section>

        <!-- TIMELINE -->

        <section class="ws-timeline" id="timeline" aria-labelledby="wsTimelineTitle">
            <div class="ws-wrap">

                <div class="ws-timeline-head">
                    <div>
                        <p class="ws-eyebrow">Today at a glance</p>
                        <h2 class="ws-h2" id="wsTimelineTitle">When can you go?</h2>
                    </div>

                    <p class="ws-hint">
                        <span class="ws-hint-line" aria-hidden="true"></span>
                        <span id="wsNowHint">Red line = right now</span>
                    </p>
                </div>

                @if ($spaces->isEmpty())
                    <p class="ws-tl-empty">No walk-in spaces have been added yet.</p>
                @else
                    <div @class(['ws-tl', 'is-now-off' => $nowMinute < $scaleStart])
                         id="wsTimeline"
                         style="--now: {{ round(max(0, $nowMinute - $scaleStart) / $scaleLength * 100, 2) }}%;">

                        <div class="ws-tl-row ws-tl-scale" aria-hidden="true">
                            <span></span>
                            <div class="ws-tl-hours">
                                @foreach ([6, 9, 12, 15, 18, 21, 24] as $hour)
                                    <span style="left: {{ round(($hour * 60 - $scaleStart) / $scaleLength * 100, 2) }}%;">
                                        {{ \App\Models\Facility::clockLabel($hour * 60, short: true) }}
                                    </span>
                                @endforeach
                            </div>
                        </div>

                        @foreach ($spaces as $index => $space)
                            <div class="ws-tl-row ws-tl-item" @if ($index >= $timelineVisible) data-tl-extra hidden @endif>
                                <div class="ws-tl-name">
                                    <a href="{{ route('facilities.show', $space) }}">{{ $space->name }}</a>
                                    <span class="ws-pill ws-pill-{{ $statuses[$space->id]['state'] }}" data-status-for="{{ $space->id }}">
                                        {{ $statuses[$space->id]['label'] }}
                                    </span>
                                </div>

                                <div class="ws-tl-col">
                                    <div class="ws-tl-track" role="img"
                                         aria-label="{{ $space->name }}: {{ $space->shortHours() ? 'open '.$space->shortHours() : 'hours not listed' }}">
                                        @forelse ($space->openPeriods() as [$start, $end])
                                            @php($barStart = max($start, $scaleStart))
                                            @if ($end > $barStart)
                                                <span @class(['ws-tl-bar', 'is-off' => ! $space->is_available])
                                                      style="left: {{ round(($barStart - $scaleStart) / $scaleLength * 100, 2) }}%; width: {{ round(($end - $barStart) / $scaleLength * 100, 2) }}%;"></span>
                                            @endif
                                        @empty
                                            <span class="ws-tl-none">Hours not listed</span>
                                        @endforelse
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    @if ($spaces->count() > $timelineVisible)
                        <div class="ws-tl-more">
                            <button type="button" class="ws-btn ws-btn-light" id="wsShowAll" aria-expanded="false"
                                    data-more="Show all {{ $spaces->count() }} spaces" data-less="Show fewer">
                                Show all {{ $spaces->count() }} spaces
                            </button>
                        </div>
                    @endif
                @endif

            </div>
        </section>

        <!-- FEATURED SPACES -->

        @if ($featured->isNotEmpty())
            <section class="ws-featured" aria-labelledby="wsFeaturedTitle">
                <div class="ws-wrap">

                    <div class="ws-featured-head">
                        <p class="ws-eyebrow">Featured</p>
                        <h2 class="ws-h2" id="wsFeaturedTitle">Spaces worth the walk</h2>
                    </div>

                    @foreach ($featured as $index => $space)
                        <article @class(['ws-feature', 'is-right' => $index % 2 === 1]) aria-labelledby="wsFeature{{ $space->id }}">
                            @if ($space->image_url)
                                <img src="{{ $space->image_url }}" alt="{{ $space->name }}, {{ $space->location }}" class="ws-feature-photo">
                            @else
                                <div class="ws-feature-photo ws-feature-nophoto" aria-hidden="true">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M3 21h18"/><path d="M5 21V8l7-5 7 5v13"/><path d="M9 21v-6h6v6"/></svg>
                                </div>
                            @endif

                            <div class="ws-feature-card">
                                <p class="ws-feature-label">
                                    {{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }} · {{ $space->category }} · {{ $campusShort($space->campus) }}
                                </p>

                                <h3 id="wsFeature{{ $space->id }}">{{ $space->name }}</h3>

                                <p class="ws-feature-text">
                                    {{ \Illuminate\Support\Str::limit($space->description ?: 'A walk-in space open to every UPSI student.', 170) }}
                                </p>

                                <ul class="ws-pills">
                                    <li class="ws-pill ws-pill-plain">{{ $space->shortHours() ?? 'Hours not listed' }}</li>
                                    @if ($space->setting)
                                        <li class="ws-pill ws-pill-plain">{{ $space->setting->label() }}</li>
                                    @endif
                                    <li class="ws-pill ws-pill-{{ $statuses[$space->id]['state'] }}" data-status-for="{{ $space->id }}">
                                        {{ $statuses[$space->id]['label'] }}
                                    </li>
                                </ul>

                                <div class="ws-feature-actions">
                                    <a href="{{ route('facilities.show', $space) }}" class="ws-btn ws-btn-navy">View details →</a>
                                    <a href="{{ $directionsUrl($space) }}" class="ws-btn ws-btn-outline" target="_blank" rel="noopener">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 21s-7-6.2-7-11.5A7 7 0 0 1 19 9.5C19 14.8 12 21 12 21z"/><circle cx="12" cy="9.5" r="2.5"/></svg>
                                        Directions
                                        <span class="ws-sr">(opens Google Maps in a new tab)</span>
                                    </a>
                                </div>
                            </div>
                        </article>
                    @endforeach

                </div>
            </section>
        @endif

        <!-- ALL SPACES -->

        <section class="ws-directory" id="all-spaces" aria-labelledby="wsDirectoryTitle">
            <div class="ws-wrap">

                <div class="ws-dir-head">
                    <h2 class="ws-h2" id="wsDirectoryTitle">All spaces</h2>
                    <p id="wsShowing" aria-live="polite">Showing {{ $spaces->count() }} of {{ $spaces->count() }} spaces</p>
                </div>

                <div class="ws-filters">
                    <label class="ws-search">
                        <span class="ws-sr">Search spaces by name or category</span>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
                        <input type="search" id="wsSearch" placeholder="Search by name or category" autocomplete="off">
                    </label>

                    <div class="ws-filter-row" role="group" aria-labelledby="wsCampusLabel">
                        <span class="ws-filter-label" id="wsCampusLabel">Campus</span>
                        <button type="button" class="ws-chip" data-filter-campus="all" aria-pressed="true">All</button>
                        <button type="button" class="ws-chip" data-filter-campus="KSAJS" aria-pressed="false">Kampus Lama KSAJS</button>
                        <button type="button" class="ws-chip" data-filter-campus="KSAS" aria-pressed="false">Kampus Baru KSAS</button>
                    </div>

                    <div class="ws-filter-row" role="group" aria-labelledby="wsCategoryLabel">
                        <span class="ws-filter-label" id="wsCategoryLabel">Category</span>
                        <button type="button" class="ws-chip" data-filter-category="all" aria-pressed="true">
                            All <span class="ws-chip-count">{{ $spaces->count() }}</span>
                        </button>
                        @foreach ($categories as $category)
                            <button type="button" class="ws-chip" data-filter-category="{{ $category['slug'] }}" aria-pressed="false">
                                {{ $category['name'] }} <span class="ws-chip-count">{{ $category['count'] }}</span>
                            </button>
                        @endforeach
                    </div>

                    <button type="button" class="ws-toggle" id="wsOpenNow" aria-pressed="false">
                        <span class="ws-toggle-track" aria-hidden="true"><span class="ws-toggle-thumb"></span></span>
                        Open now
                    </button>
                </div>

                @forelse ($groups as $group)
                    <section class="ws-group" data-group aria-labelledby="wsGroup{{ $group['slug'] }}">
                        <h3 class="ws-group-title" id="wsGroup{{ $group['slug'] }}">
                            {{ $group['name'] }} · <span data-group-count>{{ $group['count'] }}</span>
                        </h3>

                        <ul class="ws-rows">
                            @foreach ($group['spaces'] as $space)
                                <li data-space
                                    data-id="{{ $space->id }}"
                                    data-name="{{ mb_strtolower($space->name.' '.$space->location) }}"
                                    data-category="{{ $group['slug'] }}"
                                    data-category-name="{{ mb_strtolower($space->category) }}"
                                    data-campus="{{ $space->campus?->value }}">
                                    <a href="{{ route('facilities.show', $space) }}" class="ws-row">
                                        @if ($space->image_url)
                                            <img src="{{ $space->image_url }}" alt="" class="ws-thumb" loading="lazy">
                                        @else
                                            <span class="ws-thumb ws-thumb-empty" aria-hidden="true">
                                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M3 21h18"/><path d="M5 21V8l7-5 7 5v13"/><path d="M9 21v-6h6v6"/></svg>
                                            </span>
                                        @endif

                                        <span class="ws-row-text">
                                            <strong>{{ $space->name }}</strong>
                                            <span>
                                                {{ $space->campus?->value }}
                                                @if ($space->setting) · {{ $space->setting->label() }} @endif
                                                · {{ $space->shortHours() ?? 'Hours not listed' }}
                                            </span>
                                        </span>

                                        <span class="ws-pill ws-pill-{{ $statuses[$space->id]['state'] }}" data-status-for="{{ $space->id }}">
                                            {{ $statuses[$space->id]['label'] }}
                                        </span>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </section>
                @empty
                    <p class="ws-empty">No walk-in spaces have been added yet.</p>
                @endforelse

                <p class="ws-empty" id="wsEmpty" hidden>
                    No spaces match. Try another campus or category, or turn off Open now.
                </p>

            </div>
        </section>

        <!-- CALL TO ACTION -->

        <section class="ws-cta" aria-labelledby="wsCtaTitle">
            <div class="ws-wrap ws-cta-inner">
                <h2 class="ws-h2 ws-cta-title" id="wsCtaTitle">Planning an event instead? <em>Book a room.</em></h2>
                <a href="{{ route('home') }}#facilities" class="ws-btn ws-btn-red">Browse bookable facilities →</a>
            </div>
        </section>

        <!-- FOOTER -->

        <footer class="ws-footer">
            <div class="ws-wrap">
                <p>© BOOKIFY · Universiti Pendidikan Sultan Idris</p>
                <p>Hours shown are the usual opening times and may change during exams and breaks.</p>
            </div>
        </footer>

    </div>

    <script type="application/json" id="wsSpaces">@json($spaceData)</script>

    <script>
        (function () {
            const spaces = JSON.parse(document.getElementById('wsSpaces').textContent);
            const timeZone = 'Asia/Kuala_Lumpur';
            const clock = new Intl.DateTimeFormat('en-GB', { timeZone, hour: '2-digit', minute: '2-digit', hourCycle: 'h23' });
            const clockLabel = new Intl.DateTimeFormat('en-US', { timeZone, hour: 'numeric', minute: '2-digit' });
            const scaleStart = {{ $scaleStart }};
            const scaleLength = {{ $scaleLength }};

            const liveText = document.getElementById('wsLiveText');
            const timeline = document.getElementById('wsTimeline');
            const nowHint = document.getElementById('wsNowHint');
            const isOpen = {};

            const search = document.getElementById('wsSearch');
            const openToggle = document.getElementById('wsOpenNow');
            const items = [...document.querySelectorAll('[data-space]')];
            const groups = [...document.querySelectorAll('[data-group]')];
            const showing = document.getElementById('wsShowing');
            const emptyMessage = document.getElementById('wsEmpty');
            const filters = { campus: 'all', category: 'all', openOnly: false };

            /** Minutes after midnight in Malaysia right now. */
            function minuteNow() {
                const [hours, minutes] = clock.format(new Date()).split(':').map(Number);

                return (hours % 24) * 60 + minutes;
            }

            /** Recalculate every Open/Closed label, the live count and the red "now" line. */
            function refreshStatus() {
                const minute = minuteNow();
                let openCount = 0;

                spaces.forEach(space => {
                    let state = space.state;

                    if (space.live) {
                        state = space.periods.some(([start, end]) => minute >= start && minute < end) ? 'open' : 'closed';
                    }

                    isOpen[space.id] = state === 'open';

                    if (state === 'open') {
                        openCount++;
                    }

                    const label = space.live ? (state === 'open' ? space.open_label : space.closed_label) : space.label;

                    document.querySelectorAll('[data-status-for="' + space.id + '"]').forEach(pill => {
                        pill.textContent = label;
                        pill.classList.remove('ws-pill-open', 'ws-pill-closed', 'ws-pill-unknown');
                        pill.classList.add('ws-pill-' + state);
                    });
                });

                liveText.textContent = openCount + ' of ' + spaces.length + ' open · now ' + clockLabel.format(new Date());

                if (timeline) {
                    const inScale = minute >= scaleStart;
                    timeline.style.setProperty('--now', ((Math.max(minute, scaleStart) - scaleStart) / scaleLength * 100) + '%');
                    timeline.classList.toggle('is-now-off', !inScale);
                    nowHint.textContent = inScale ? 'Red line = right now' : 'It is before 6 AM, so the red line is hidden';
                }

                applyFilters();
            }

            /** Show only the rows that match the search, chips and Open now toggle. */
            function applyFilters() {
                const query = search.value.toLowerCase().trim();
                let shown = 0;

                items.forEach(item => {
                    const matches =
                        (filters.campus === 'all' || item.dataset.campus === filters.campus) &&
                        (filters.category === 'all' || item.dataset.category === filters.category) &&
                        (!filters.openOnly || isOpen[item.dataset.id]) &&
                        (query === '' || item.dataset.name.includes(query) || item.dataset.categoryName.includes(query));

                    item.hidden = !matches;

                    if (matches) {
                        shown++;
                    }
                });

                groups.forEach(group => {
                    const visible = group.querySelectorAll('[data-space]:not([hidden])').length;
                    group.hidden = visible === 0;
                    group.querySelector('[data-group-count]').textContent = visible;
                });

                showing.textContent = 'Showing ' + shown + ' of ' + items.length + ' ' + (items.length === 1 ? 'space' : 'spaces');
                emptyMessage.hidden = items.length === 0 || shown > 0;
            }

            /** Chips in one group act like radio buttons: only one is pressed. */
            function setupChips(attribute, key) {
                const chips = [...document.querySelectorAll('[' + attribute + ']')];

                chips.forEach(chip => chip.addEventListener('click', () => {
                    filters[key] = chip.getAttribute(attribute);
                    chips.forEach(other => other.setAttribute('aria-pressed', String(other === chip)));
                    applyFilters();
                }));
            }

            setupChips('data-filter-campus', 'campus');
            setupChips('data-filter-category', 'category');

            search.addEventListener('input', applyFilters);

            openToggle.addEventListener('click', () => {
                filters.openOnly = !filters.openOnly;
                openToggle.setAttribute('aria-pressed', String(filters.openOnly));
                applyFilters();
            });

            const showAll = document.getElementById('wsShowAll');

            if (showAll) {
                showAll.addEventListener('click', () => {
                    const expanded = showAll.getAttribute('aria-expanded') !== 'true';
                    document.querySelectorAll('[data-tl-extra]').forEach(row => { row.hidden = !expanded; });
                    showAll.setAttribute('aria-expanded', String(expanded));
                    showAll.textContent = expanded ? showAll.dataset.less : showAll.dataset.more;
                });
            }

            refreshStatus();
            setInterval(refreshStatus, 60000);

            // After Back, the browser puts the previous search text back: apply it again
            window.addEventListener('pageshow', applyFilters);
        })();
    </script>

</body>
</html>
