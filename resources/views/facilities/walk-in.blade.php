<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ __('Walk-in Spaces') }} | BOOKIFY</title>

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
            --ws-tl-shade: 12, 39, 80;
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
            --ws-cream: #1C3268;
            --ws-white: #1B2741;
            --ws-navy-button: #2F5EA8;
            --ws-navy-band: #0E1D3D;
            --ws-tl-shade: 14, 29, 61;
            --ws-heading: #F3F7FF;
            --ws-red-text: #FF8A9B;
            --ws-ink: #E8EEF9;
            --ws-muted: #C9D5EA;
            --ws-line: #33466B;
            --ws-open-fg: #9BE7BE;
            --ws-open-bg: #173A2A;
            --ws-closed-fg: #FFB8C2;
            --ws-closed-bg: #43202A;
            --ws-plain-bg: #26365A;
            --ws-shadow: 0 18px 40px rgba(0, 0, 0, .40);

            /* Navy that blends into soft gold, left to right (same as the other dark pages) */
            background: linear-gradient(110deg, #0A1736 0%, #13234A 40%, #343A52 72%, #8A6A30 100%) fixed;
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
        .ws-campus:focus-visible,
        .ws-cat:focus-visible,
        .ws-toggle:focus-visible,
        .ws-clear:focus-visible,
        .ws-filter-pill:focus-visible,
        .ws-filter-done:focus-visible,
        .ws-card-title a:focus-visible,
        .ws-card-actions a:focus-visible,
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

        .ws-hero {
            --ws-hero-bg: radial-gradient(ellipse at 60% 40%, #FFFCF5 0%, #F8F2E6 50%, #F2EADB 100%);
            --ws-hero-title: #0E1D3D;
            --ws-hero-sub: #34425E;
            --ws-hero-gold: #E3AD3F;
            --ws-hero-gold-text: #B07C1C;
            --ws-hero-pill-bg: rgba(255, 255, 255, .7);
            --ws-hero-pill-text: #7A5410;
            --ws-hero-gold-a: #F5CD6A;
            --ws-hero-gold-b: #CF972C;
            --ws-hero-red-line: #C23447;
            --ws-hero-spark: #B3263A;
            --ws-hero-card-bg: linear-gradient(180deg, rgba(255, 255, 255, .95) 0%, rgba(252, 247, 236, .95) 100%);
            --ws-hero-card-border: rgba(207, 151, 44, .55);
            --ws-hero-card-text: #0E1D3D;
            --ws-hero-open: #146C43;
            --ws-hero-open-bg: #E1F4E8;
            --ws-hero-open-border: #8FD0AA;
            --ws-hero-closed: #34425E;
            --ws-hero-closed-bg: #ECEFF4;
            --ws-hero-closed-border: #C9D0DC;

            position: relative;
            overflow: hidden;
            padding: 60px 0 44px;
            background: var(--ws-hero-bg);
        }

        .ws-dark .ws-hero {
            --ws-hero-bg: radial-gradient(ellipse at 60% 40%, #111D3A 0%, #0C1630 50%, #0A1228 100%);
            --ws-hero-title: #FFFFFF;
            --ws-hero-sub: #E3E9F4;
            --ws-hero-gold: #F2C14E;
            --ws-hero-gold-text: #F2C14E;
            --ws-hero-pill-bg: rgba(12, 22, 48, .6);
            --ws-hero-pill-text: #F6D27A;
            --ws-hero-gold-a: #F8D77F;
            --ws-hero-gold-b: #C99230;
            --ws-hero-red-line: #D9475A;
            --ws-hero-spark: #E5485B;
            --ws-hero-card-bg: linear-gradient(180deg, rgba(52, 62, 86, .62) 0%, rgba(22, 30, 50, .82) 100%);
            --ws-hero-card-border: rgba(214, 170, 90, .55);
            --ws-hero-card-text: #FFFFFF;
            --ws-hero-open: #A8F0C6;
            --ws-hero-open-bg: #1D4A32;
            --ws-hero-open-border: #3F8F61;
            --ws-hero-closed: #E6EAF2;
            --ws-hero-closed-bg: #33394A;
            --ws-hero-closed-border: #5B6378;
        }

        .ws-hero-waves {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
        }

        .ws-hero .ws-wrap { position: relative; }

        .ws-hero-grid {
            display: grid;
            grid-template-columns: minmax(0, 1.12fr) minmax(0, .88fr);
            gap: 32px;
            align-items: center;
        }

        .ws-hero-pill {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            margin: 0 0 14px;
            padding: 4px 18px 4px 6px;
            border: 1.5px solid var(--ws-hero-gold);
            border-radius: 999px;
            background: var(--ws-hero-pill-bg);
            color: var(--ws-hero-pill-text);
            font-size: 15px;
            letter-spacing: .2px;
        }

        .ws-hero-pill svg { width: 30px; height: 30px; flex-shrink: 0; fill: var(--ws-hero-gold); }

        .ws-hero-title {
            position: relative;
            display: inline-block;
            margin: 0 0 22px;
            color: var(--ws-hero-title);
            font-family: 'Source Serif 4', Georgia, serif;
            font-size: clamp(44px, 5.4vw, 78px);
            font-weight: 800;
            line-height: 1.02;
            letter-spacing: -.5px;
        }

        .ws-page .ws-hero-title em { color: var(--ws-hero-gold-text); }

        .ws-hero-spark {
            position: absolute;
            top: -20px;
            right: -44px;
            width: 40px;
            height: 44px;
            fill: none;
            stroke: var(--ws-hero-spark);
            stroke-width: 2.6;
            stroke-linecap: round;
        }

        .ws-hero-sub {
            max-width: 560px;
            margin: 0 0 32px;
            color: var(--ws-hero-sub);
            font-size: 19px;
            line-height: 1.65;
        }

        .ws-hero-actions {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 18px 36px;
        }

        .ws-btn-gold {
            min-height: 54px;
            padding: 0 30px;
            background: linear-gradient(180deg, var(--ws-hero-gold-a), var(--ws-hero-gold-b));
            color: #0E1D3D;
            font-size: 17px;
            box-shadow: 0 10px 22px rgba(201, 146, 48, .30);
        }

        .ws-btn-gold:hover { filter: brightness(1.05); }

        .ws-live {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            margin: 0;
            color: var(--ws-hero-title);
            font-size: 17px;
            font-weight: 500;
        }

        .ws-live-dot {
            width: 14px;
            height: 14px;
            border-radius: 50%;
            background: #3CCF6E;
            box-shadow: 0 0 0 4px rgba(60, 207, 110, .25);
            flex-shrink: 0;
        }

        @media (prefers-reduced-motion: no-preference) {
            .ws-live-dot { animation: wsPulse 3.5s ease-in-out infinite; }
        }

        @keyframes wsPulse {
            50% { box-shadow: 0 0 0 8px rgba(60, 207, 110, 0); }
        }

        /* Arch photo collage, laid out in percentages of one fixed-ratio box */
        .ws-collage {
            position: relative;
            width: 100%;
            max-width: 605px;
            margin-left: auto;
            aspect-ratio: 605 / 440;
        }

        .ws-collage-arch,
        .ws-collage-outline,
        .ws-collage-main,
        .ws-collage-small,
        .ws-badge { position: absolute; margin: 0; }

        .ws-collage-arch {
            left: 23.8%;
            top: 0;
            width: 69.4%;
            height: 68.2%;
            border-radius: 50% 50% 0 0 / 70% 70% 0 0;
            background: linear-gradient(160deg, var(--ws-hero-gold-a), var(--ws-hero-gold-b));
        }

        .ws-collage-outline {
            left: 30.9%;
            top: 4.3%;
            width: 69.1%;
            height: 92.3%;
            border: 2px solid var(--ws-hero-red-line);
            border-bottom: 0;
            border-radius: 50% 50% 0 0 / 51.5% 51.5% 0 0;
        }

        .ws-collage-main {
            left: 15.2%;
            top: 3.6%;
            width: 78.8%;
            height: 93%;
            object-fit: cover;
            border-radius: 50% 50% 6px 6px / 58% 58% 6px 6px;
            border-bottom: 2px solid var(--ws-hero-gold-b);
            background: var(--ws-plain-bg);
        }

        .ws-collage-empty {
            display: grid;
            place-items: center;
            color: var(--ws-hero-title);
        }

        .ws-collage-empty svg { width: 72px; height: 72px; opacity: .6; }

        .ws-collage-small {
            left: 0;
            top: 64.5%;
            width: 39.7%;
            height: 34.1%;
            object-fit: cover;
            border: 3px solid #FFFFFF;
            border-radius: 18px;
            transform: skewX(-8deg) rotate(-1deg);
            box-shadow: 0 16px 30px rgba(0, 0, 0, .35);
            background: var(--ws-plain-bg);
        }

        .ws-badge {
            left: 9.6%;
            top: 10.5%;
            width: clamp(96px, 22.5%, 136px);
            aspect-ratio: 1 / 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            background: radial-gradient(circle at 35% 30%, var(--ws-hero-gold-a), var(--ws-hero-gold-b));
            color: #0E1D3D;
            text-align: center;
            font-size: 13px;
            font-weight: 800;
            line-height: 1.2;
            text-transform: uppercase;
            transform: rotate(-12deg);
            box-shadow: 0 12px 26px rgba(0, 0, 0, .30);
        }

        .ws-badge strong {
            font-family: 'Source Serif 4', Georgia, serif;
            font-size: 48px;
            line-height: 1;
        }

        /* Quick-look cards: one per walk-in space, with a live Open / Closed pill */
        .ws-hero-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(170px, 1fr));
            gap: 16px;
            margin: 44px 0 0;
            padding: 0;
            list-style: none;
        }

        .ws-hero-card {
            height: 100%;
            min-height: 147px;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 8px;
            padding: 22px 12px 18px;
            border: 1px solid var(--ws-hero-card-border);
            border-radius: 16px;
            background: var(--ws-hero-card-bg);
            color: var(--ws-hero-card-text);
            text-align: center;
            text-decoration: none;
            box-shadow: 0 14px 30px rgba(0, 0, 0, .22), inset 0 1px 0 rgba(255, 255, 255, .10);
            -webkit-backdrop-filter: blur(12px);
            backdrop-filter: blur(12px);
            transition: transform .2s ease, border-color .2s ease;
        }

        .ws-hero-card:hover { transform: translateY(-3px); border-color: var(--ws-hero-gold); }

        .ws-hero-card:focus-visible {
            outline: 3px solid #F2C14E;
            outline-offset: 3px;
        }

        .ws-hero-card svg {
            width: 46px;
            height: 46px;
            flex-shrink: 0;
            fill: none;
            stroke: var(--ws-hero-gold);
            stroke-width: 1.7;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .ws-hero-card .ws-icon-fill { fill: var(--ws-hero-gold); stroke: none; }
        .ws-hero-card .ws-icon-tint { fill: var(--ws-hero-gold); fill-opacity: .18; }

        .ws-hero-card-name {
            font-size: 17px;
            font-weight: 600;
            line-height: 1.3;
        }

        .ws-hero-status {
            margin-top: auto;
            padding: 2px 14px;
            border: 1px solid var(--ws-hero-closed-border);
            border-radius: 999px;
            background: var(--ws-hero-closed-bg);
            color: var(--ws-hero-closed);
            font-size: 15px;
            font-weight: 600;
        }

        .ws-hero-status.is-open {
            border-color: var(--ws-hero-open-border);
            background: var(--ws-hero-open-bg);
            color: var(--ws-hero-open);
        }

        /* ---------- 3. Timeline ---------- */

        .ws-timeline {
            position: relative;
            overflow: hidden;
            isolation: isolate;
            padding: 80px 0;
            background: var(--ws-navy-band);
            color: #FFFFFF;
        }

        .ws-timeline-photo {
            position: absolute;
            inset: 0;
            z-index: -2;
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center 60%;
            opacity: .22;
        }

        .ws-timeline-shade {
            position: absolute;
            inset: 0;
            z-index: -1;
            background: linear-gradient(180deg, rgba(var(--ws-tl-shade), .55) 0%, rgba(var(--ws-tl-shade), .35) 45%, rgba(var(--ws-tl-shade), .7) 100%);
        }

        .ws-timeline-curve {
            position: absolute;
            z-index: -1;
            pointer-events: none;
        }

        .ws-timeline-curve.top-left {
            top: 0;
            left: 0;
            width: 214px;
            height: 110px;
        }

        .ws-timeline-curve.bottom {
            right: 0;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 40px;
        }

        .ws-timeline .ws-eyebrow {
            display: inline-block;
            margin-bottom: 20px;
            padding: 8px 14px;
            border: 1.5px solid rgba(255, 255, 255, .7);
            border-radius: 30px;
            background: rgba(var(--ws-tl-shade), .4);
            color: #FFFFFF;
            font-size: 12px;
            letter-spacing: .6px;
        }

        .ws-timeline .ws-h2 {
            color: #F5C542;
            text-shadow: 0 2px 12px rgba(0, 0, 0, .3);
        }

        .ws-timeline-rule {
            width: 56px;
            height: 4px;
            margin-top: 16px;
            border-radius: 4px;
            background: #F5C542;
        }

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
            background: rgba(255, 255, 255, .18);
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
            --ws-ground: #F3F6FB;
            --ws-tint: #EAF0FA;
            --ws-soft: #F1F4F9;
            --ws-dir-text: #1E2B48;
            --ws-dir-veil: linear-gradient(180deg, rgba(243, 246, 251, .32) 0%, rgba(243, 246, 251, .58) 45%, rgba(243, 246, 251, .80) 100%);
            --ws-glass-bg: rgba(255, 255, 255, .38);
            --ws-glass-border: rgba(255, 255, 255, .75);
            --ws-glass-shine: rgba(255, 255, 255, .8);
            --ws-glass-soft: rgba(255, 255, 255, .45);
            --ws-glass-button: rgba(255, 255, 255, .40);
            position: relative;
            isolation: isolate;
            overflow: hidden;
            padding: 88px 0;
            background: var(--ws-ground);
        }

        .ws-dark .ws-directory {
            --ws-ground: #0F1729;
            --ws-tint: #22355C;
            --ws-soft: #22304D;
            --ws-dir-text: #E2E9F7;
            --ws-dir-veil: linear-gradient(110deg, rgba(10, 23, 54, .74) 0%, rgba(19, 35, 74, .68) 40%, rgba(52, 58, 82, .62) 72%, rgba(138, 106, 48, .62) 100%);
            --ws-glass-bg: linear-gradient(135deg, rgba(255, 255, 255, .16) 0%, rgba(255, 255, 255, .06) 100%);
            --ws-glass-border: rgba(255, 255, 255, .34);
            --ws-glass-shine: rgba(255, 255, 255, .28);
            --ws-glass-soft: rgba(255, 255, 255, .16);
            --ws-glass-button: rgba(255, 255, 255, .10);
        }

        /* Blurred UPSI courts-and-mountains photo behind All spaces */
        .ws-directory::before {
            content: "";
            position: absolute;
            inset: -40px;
            z-index: -2;
            background: url("{{ asset('images/upsi-courts-mountains.jpg') }}") center 35% / cover no-repeat;
            filter: blur(12px);
        }

        .ws-directory::after {
            content: "";
            position: absolute;
            inset: 0;
            z-index: -1;
            background: var(--ws-dir-veil);
        }

        .ws-dir-head {
            display: flex;
            flex-wrap: wrap;
            align-items: flex-end;
            justify-content: space-between;
            gap: 10px 24px;
            margin-bottom: 32px;
        }

        .ws-dir-head p { margin: 8px 0 0; color: var(--ws-dir-text); font-size: 16px; font-weight: 500; }

        .ws-dir-layout {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        /* Filters: one button like the Profile button, opening a panel */
        .ws-filterbar {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 12px 14px;
        }

        .ws-filter-menu { position: relative; flex: none; }

        .ws-filter-pill {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            min-height: 52px;
            padding: 0 18px 0 6px;
            border: none;
            border-radius: 999px;
            background: var(--ws-navy-button);
            color: #FFFFFF;
            font: inherit;
            font-size: 16px;
            font-weight: 700;
            cursor: pointer;
            box-shadow: 0 8px 20px rgba(18, 48, 106, .18);
            transition: background .2s;
        }

        .ws-filter-pill:hover { background: #0C2750; }

        .ws-filter-pill-icon {
            display: grid;
            place-items: center;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #FFFFFF;
            color: #12306A;
        }

        .ws-filter-pill-icon svg { width: 20px; height: 20px; }

        .ws-filter-badge {
            display: grid;
            place-items: center;
            min-width: 22px;
            height: 22px;
            padding: 0 6px;
            border-radius: 999px;
            background: #F5C542;
            color: #12306A;
            font-size: 12px;
            font-weight: 800;
        }

        .ws-filter-chevron { width: 16px; height: 16px; transition: transform .2s; }
        .ws-filter-pill[aria-expanded="true"] .ws-filter-chevron { transform: rotate(180deg); }

        .ws-filter-panel {
            position: absolute;
            top: calc(100% + 12px);
            left: 0;
            z-index: 20;
            display: flex;
            flex-direction: column;
            gap: 20px;
            width: 460px;
            max-width: calc(100vw - 36px);
            padding: 22px;
            border: 1px solid var(--ws-line);
            border-radius: 20px;
            background: var(--ws-white);
            box-shadow: 0 22px 48px rgba(18, 48, 106, .22);
        }

        .ws-filterbar .ws-search { flex: 1 1 260px; max-width: 440px; }
        .ws-filterbar .ws-sort { margin-left: auto; }

        .ws-chip-row { display: flex; flex-wrap: wrap; gap: 8px; }

        .ws-filter-actions { display: flex; gap: 10px; }

        .ws-filter-done {
            flex: 1.4;
            min-height: 46px;
            border: none;
            border-radius: 12px;
            background: var(--ws-navy-button);
            color: #FFFFFF;
            font: inherit;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
        }

        .ws-filter-done:hover { background: #0C2750; }

        .ws-search { position: relative; display: block; }

        .ws-search svg {
            position: absolute;
            top: 50%;
            left: 16px;
            width: 18px;
            height: 18px;
            transform: translateY(-50%);
            color: var(--ws-muted);
            pointer-events: none;
        }

        .ws-search input {
            width: 100%;
            min-height: 48px;
            padding: 0 16px 0 44px;
            border: 1px solid var(--ws-line);
            border-radius: 12px;
            background: var(--ws-soft);
            color: var(--ws-ink);
            font: inherit;
            font-size: 15px;
        }

        .ws-search input::placeholder { color: var(--ws-muted); opacity: 1; }
        .ws-search input:focus { outline: none; border-color: var(--ws-heading); box-shadow: 0 0 0 3px rgba(18, 48, 106, .18); }

        .ws-open-card {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 14px;
            border: 1px solid var(--ws-line);
            border-radius: 14px;
            background: var(--ws-soft);
            transition: background .2s, border-color .2s;
        }

        .ws-open-card.is-on { background: var(--ws-open-bg); border-color: #A8DCBD; }

        .ws-open-icon {
            display: grid;
            place-items: center;
            flex: none;
            width: 36px;
            height: 36px;
            border-radius: 10px;
            background: var(--ws-white);
            color: var(--ws-heading);
            border: 1px solid var(--ws-line);
        }

        .ws-open-card.is-on .ws-open-icon { background: #198754; border-color: #198754; color: #FFFFFF; }
        .ws-open-icon svg { width: 18px; height: 18px; }

        .ws-open-text { flex: 1; display: flex; flex-direction: column; line-height: 1.35; }
        .ws-open-text strong { font-size: 15px; }
        .ws-open-text span { color: var(--ws-muted); font-size: 13px; }

        .ws-toggle {
            position: relative;
            flex: none;
            width: 48px;
            height: 28px;
            padding: 0;
            border: none;
            border-radius: 999px;
            background: #C6CFDD;
            cursor: pointer;
            transition: background .2s;
        }

        .ws-toggle-thumb {
            position: absolute;
            top: 3px;
            left: 3px;
            width: 22px;
            height: 22px;
            border-radius: 50%;
            background: #FFFFFF;
            box-shadow: 0 1px 3px rgba(0, 0, 0, .25);
            transition: transform .2s;
        }

        .ws-toggle[aria-pressed="true"] { background: #198754; }
        .ws-toggle[aria-pressed="true"] .ws-toggle-thumb { transform: translateX(20px); }

        .ws-fieldset { margin: 0; padding: 0; border: none; display: flex; flex-direction: column; min-width: 0; }

        .ws-legend {
            margin-bottom: 10px;
            padding: 0;
            color: var(--ws-muted);
            font-size: 12px;
            font-weight: 700;
            letter-spacing: .12em;
            text-transform: uppercase;
        }

        .ws-campus,
        .ws-cat {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            min-height: 40px;
            padding: 0 14px;
            border: 1.5px solid var(--ws-line);
            border-radius: 999px;
            background: var(--ws-white);
            color: var(--ws-ink);
            font: inherit;
            font-size: 14px;
            cursor: pointer;
            transition: background .2s, border-color .2s, color .2s;
        }

        .ws-cat { padding-left: 8px; }
        .ws-campus strong { font-weight: 600; }
        .ws-campus span { color: var(--ws-muted); font-size: 13px; }
        .ws-campus:hover,
        .ws-cat:hover:not(:disabled) { border-color: var(--ws-heading); }

        .ws-campus[aria-pressed="true"],
        .ws-cat[aria-pressed="true"] {
            background: var(--ws-navy-button);
            border-color: var(--ws-navy-button);
            color: #FFFFFF;
            font-weight: 600;
        }

        .ws-campus[aria-pressed="true"] span { color: #DCE6F7; }
        .ws-cat:disabled { border-style: dashed; color: var(--ws-muted); opacity: .6; cursor: default; }

        .ws-cat-icon {
            display: grid;
            place-items: center;
            flex: none;
            width: 26px;
            height: 26px;
            border-radius: 50%;
            background: var(--ws-soft);
            color: var(--ws-heading);
        }

        .ws-cat-icon svg { width: 14px; height: 14px; }
        .ws-cat[aria-pressed="true"] .ws-cat-icon { background: #FFFFFF; color: #12306A; }

        .ws-chip-count {
            min-width: 22px;
            padding: 1px 7px;
            border-radius: 999px;
            background: var(--ws-soft);
            color: var(--ws-ink);
            font-size: 12px;
            font-weight: 700;
            text-align: center;
        }

        .ws-cat[aria-pressed="true"] .ws-chip-count { background: #FFFFFF; color: #12306A; }
        .ws-cat:disabled .ws-chip-count { background: transparent; }

        .ws-clear {
            flex: 1;
            min-height: 46px;
            border: 1.5px solid var(--ws-line);
            border-radius: 12px;
            background: transparent;
            color: var(--ws-heading);
            font: inherit;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
        }

        .ws-clear:hover:not(:disabled) { border-color: var(--ws-heading); }
        .ws-clear:disabled { opacity: .5; cursor: default; }

        /* Results */
        .ws-results { display: flex; flex-direction: column; gap: 20px; min-width: 0; }

        .ws-results-bar {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px 16px;
            min-height: 44px;
        }

        .ws-results-bar p { margin: 0; color: var(--ws-dir-text); font-size: 15px; font-weight: 500; }
        .ws-results-bar p strong { color: var(--ws-heading); font-size: 18px; }

        .ws-sort { display: flex; align-items: center; gap: 8px; color: var(--ws-dir-text); font-size: 14px; font-weight: 500; }

        .ws-sort select {
            min-height: 40px;
            padding: 0 12px;
            border: 1px solid var(--ws-line);
            border-radius: 10px;
            background: var(--ws-white);
            color: var(--ws-ink);
            font: inherit;
            font-size: 14px;
            font-weight: 600;
        }

        /* Dark mode: clear glass search box and sort menu, matching the glass cards */
        html body.ws-dark .ws-directory .ws-search input[type="search"],
        .ws-dark .ws-directory .ws-sort select {
            border-color: var(--ws-glass-border);
            background: var(--ws-glass-bg);
            color: #FFFFFF;
            -webkit-backdrop-filter: blur(18px) saturate(1.4);
            backdrop-filter: blur(18px) saturate(1.4);
            box-shadow: inset 0 1px 0 var(--ws-glass-shine);
        }

        html body.ws-dark .ws-directory .ws-search input[type="search"]::placeholder,
        .ws-dark .ws-directory .ws-search svg { z-index: 1; color: #D3DDF0; }
        html body.ws-dark .ws-directory .ws-search input[type="search"]:focus { border-color: rgba(255, 255, 255, .6); box-shadow: 0 0 0 3px rgba(255, 255, 255, .16); }
        .ws-dark .ws-directory .ws-sort option { background: #13234A; color: #FFFFFF; }

        .ws-cards { display: flex; flex-direction: column; gap: 20px; margin: 0; padding: 0; list-style: none; }

        .ws-card {
            display: grid;
            grid-template-columns: 290px minmax(0, 1fr);
            gap: 24px;
            padding: 14px;
            border: 1px solid var(--ws-line);
            border-radius: 22px;
            background: var(--ws-white);
            box-shadow: 0 6px 20px rgba(20, 34, 59, .05);
            transition: box-shadow .2s, transform .2s;
        }

        .ws-card:hover { box-shadow: 0 18px 40px rgba(20, 34, 59, .12); transform: translateY(-2px); }

        /* Clear glass cards over the blurred UPSI photo */
        .ws-directory .ws-card {
            border-color: var(--ws-glass-border);
            background: var(--ws-glass-bg);
            -webkit-backdrop-filter: blur(22px) saturate(1.4);
            backdrop-filter: blur(22px) saturate(1.4);
            box-shadow: 0 10px 30px rgba(12, 39, 80, .16), inset 0 1px 0 var(--ws-glass-shine);
        }

        .ws-directory .ws-card:hover { box-shadow: 0 18px 40px rgba(12, 39, 80, .22), inset 0 1px 0 var(--ws-glass-shine); }
        .ws-directory .ws-card-desc,
        .ws-directory .ws-card-meta svg,
        .ws-directory .ws-day-scale { color: var(--ws-dir-text); }
        .ws-directory .ws-day { background: var(--ws-glass-soft); }
        .ws-directory .ws-link-outline { border-color: var(--ws-glass-border); background: var(--ws-glass-button); }

        .ws-card-photo {
            position: relative;
            min-height: 250px;
            border-radius: 16px;
            overflow: hidden;
            background: var(--ws-soft);
        }

        .ws-card-photo img,
        .ws-card-photo .ws-card-nophoto {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform .4s;
        }

        .ws-card:hover .ws-card-photo img { transform: scale(1.04); }

        .ws-card-nophoto { display: grid; place-items: center; color: var(--ws-heading); }
        .ws-card-nophoto svg { width: 44px; height: 44px; opacity: .45; }

        .ws-card-tag {
            position: absolute;
            left: 12px;
            bottom: 12px;
            display: flex;
            align-items: center;
            gap: 6px;
            padding: 6px 12px;
            border-radius: 999px;
            background: rgba(255, 255, 255, .94);
            color: #0C2750;
            font-size: 13px;
            font-weight: 600;
        }

        .ws-card-tag svg { width: 14px; height: 14px; }

        .ws-card-body { display: flex; flex-direction: column; gap: 12px; min-width: 0; padding: 10px 10px 8px 0; }

        .ws-card-status { display: flex; align-items: center; gap: 8px; font-size: 14px; font-weight: 600; color: var(--ws-muted); }
        .ws-card-status::before { content: ''; flex: none; width: 9px; height: 9px; border-radius: 50%; background: var(--ws-muted); }
        .ws-card-status.is-open { color: var(--ws-open-fg); }
        .ws-card-status.is-open::before { background: #198754; }
        .ws-card-status.is-closed { color: var(--ws-closed-fg); }
        .ws-card-status.is-closed::before { background: #C62828; }

        .ws-card-title { margin: 0; font-family: 'Source Serif 4', Georgia, serif; font-size: 25px; line-height: 1.2; }
        .ws-card-title a { color: var(--ws-heading); text-decoration: none; }
        .ws-card-title a:hover { text-decoration: underline; }

        .ws-card-desc { margin: 0; color: var(--ws-muted); font-size: 15px; line-height: 1.6; }

        .ws-card-meta { display: flex; flex-wrap: wrap; gap: 8px 18px; margin: 0; padding: 0; list-style: none; color: var(--ws-ink); font-size: 14px; }
        .ws-card-meta li { display: flex; align-items: center; gap: 6px; }
        .ws-card-meta svg { width: 16px; height: 16px; color: var(--ws-muted); }

        .ws-day { position: relative; height: 6px; border-radius: 999px; background: var(--ws-soft); }
        .ws-day-open { position: absolute; top: 0; bottom: 0; border-radius: 999px; background: #8FCFAE; }

        .ws-day-now {
            position: absolute;
            top: -4px;
            left: var(--now, 0%);
            width: 3px;
            height: 14px;
            border-radius: 2px;
            background: var(--ws-heading);
        }

        .ws-dir-layout.is-now-off .ws-day-now { display: none; }

        .ws-day-scale { display: flex; justify-content: space-between; margin-top: 6px; color: var(--ws-muted); font-size: 11px; }

        .ws-card-actions { display: flex; flex-wrap: wrap; gap: 10px; margin-top: auto; }

        .ws-card-actions a {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            min-height: 44px;
            padding: 0 20px;
            border-radius: 11px;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
        }

        .ws-card-actions svg { width: 16px; height: 16px; }
        .ws-link-outline { border: 1px solid var(--ws-line); color: var(--ws-heading); }
        .ws-link-outline:hover { border-color: var(--ws-heading); }
        .ws-link-solid { background: var(--ws-navy-button); color: #FFFFFF; }
        .ws-link-solid:hover { filter: brightness(1.15); }

        .ws-empty {
            margin: 0;
            padding: 48px 28px;
            border: 1.5px dashed var(--ws-line);
            border-radius: 22px;
            background: var(--ws-white);
            color: var(--ws-muted);
            text-align: center;
        }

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
            .ws-hero { padding: 44px 0 40px; }
            .ws-hero-grid { grid-template-columns: 1fr; gap: 48px; }
            .ws-collage { max-width: 520px; margin: 0 auto; }
            .ws-tl { --ws-tl-name: 200px; }
            .ws-dir-layout { grid-template-columns: 1fr; }
        }

        @media (max-width: 640px) {
            .ws-wrap { padding: 0 18px; }
            .ws-hero-sub { font-size: 16px; }
            .ws-hero-waves { display: none; }
            .ws-hero-spark { display: none; }
            .ws-badge { font-size: 10px; }
            .ws-badge strong { font-size: 34px; }
            .ws-hero-cards { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 12px; }
            .ws-hero-card { min-height: 0; padding: 16px 8px 14px; }
            .ws-hero-card svg { width: 36px; height: 36px; }
            .ws-hero-card-name { font-size: 15px; }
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
            .ws-filterbar .ws-search { order: 3; flex-basis: 100%; max-width: none; }
            .ws-filter-panel { padding: 18px; }
            .ws-card { grid-template-columns: 1fr; gap: 16px; }
            .ws-card-photo { min-height: 200px; }
            .ws-card-body { padding: 0 6px 6px; }
            .ws-card-title { font-size: 22px; }
            .ws-card-actions a { flex: 1; }
        }

        @media (prefers-reduced-motion: reduce) {
            .ws-btn,
            .ws-toggle,
            .ws-toggle-thumb,
            .ws-filter-chevron,
            .ws-card,
            .ws-card-photo img { transition: none; }
            .ws-card:hover { transform: none; }
            .ws-card:hover .ws-card-photo img { transform: none; }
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
            // A space closed today (weekly closed day or holiday) keeps its "Closed today" label
            'live' => $space->is_available && $space->opens_at && $space->closes_at && ! $space->isClosedOn(today()),
            'state' => $status['state'],
            'label' => $status['label'],
            'open_label' => $status['open_label'],
            'closed_label' => $status['closed_label'],
            'periods' => $space->openPeriods(),
        ];
    })->values();
    $statuses = $spaces->mapWithKeys(fn ($space) => [$space->id => $space->walkInStatus()]);
    $categoryIcons = [
        'all' => 'M4 4h6v6H4zM14 4h6v6h-6zM4 14h6v6H4zM14 14h6v6h-6z',
        'library' => 'M4 19V5a2 2 0 0 1 2-2h13v16H6a2 2 0 0 0-2 2 2 2 0 0 0 2 2h13M8 7h7',
        'study-space' => 'M4 20h4L19 9l-4-4L4 16zM13.5 6.5l4 4',
        'lounge' => 'M5 11V8a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2v3M3 11a2 2 0 0 1 2 2v2h14v-2a2 2 0 0 1 4 0v5H1v-5a2 2 0 0 1 2-2zM5 18v2M19 18v2',
        'surau' => 'M20 14.5A8 8 0 1 1 9.5 4a6.5 6.5 0 0 0 10.5 10.5z',
        'cafe' => 'M4 8h13v5a5 5 0 0 1-5 5H9a5 5 0 0 1-5-5zM17 9h2a2 2 0 0 1 0 4h-2M8 2v3M12 2v3',
        'outdoor' => 'M12 22v-6M12 2l6 9h-3l4 5H5l4-5H6z',
    ];
    $categoryIcon = fn (string $slug) => $categoryIcons[$slug] ?? 'M3 21h18M5 21V8l7-5 7 5v13M10 21v-6h4v6';
    // Opening periods drawn on a 6 AM – 12 AM bar: [left %, width %]
    $dayBars = fn ($space) => collect($space->openPeriods())
        ->map(fn (array $period) => [max($period[0], $scaleStart), min($period[1], $scaleStart + $scaleLength)])
        ->filter(fn (array $period) => $period[1] > $period[0])
        ->map(fn (array $period) => [round(($period[0] - $scaleStart) / $scaleLength * 100, 2), round(($period[1] - $period[0]) / $scaleLength * 100, 2)])
        ->values();
@endphp

<body @class(['ws-dark' => (bool) auth()->user()?->prefersDarkMode()])>

    @include('partials.nav', ['active' => 'walk-in'])

    <div class="ws-page">

        <!-- HERO -->

        <section class="ws-hero" aria-labelledby="wsHeroTitle">
            <svg class="ws-hero-waves" viewBox="0 73 1440 679" preserveAspectRatio="none" aria-hidden="true">
                <defs>
                    <linearGradient id="wsHeroWave1" x1="0" y1="0" x2="1" y2="1">
                        <stop offset="0" stop-color="var(--ws-hero-gold-a)"/>
                        <stop offset=".6" stop-color="var(--ws-hero-gold-b)"/>
                        <stop offset="1" stop-color="var(--ws-hero-gold-b)" stop-opacity=".9"/>
                    </linearGradient>
                    <linearGradient id="wsHeroWave2" x1="1" y1="0" x2="0" y2="1">
                        <stop offset="0" stop-color="var(--ws-hero-gold-b)" stop-opacity=".2"/>
                        <stop offset=".35" stop-color="var(--ws-hero-gold-a)"/>
                        <stop offset=".75" stop-color="var(--ws-hero-gold-b)"/>
                        <stop offset="1" stop-color="var(--ws-hero-gold-b)" stop-opacity="0"/>
                    </linearGradient>
                </defs>
                <path d="M0 620 C 90 615, 200 660, 300 752 L 0 752 Z" fill="url(#wsHeroWave1)"/>
                <path d="M0 676 C 60 672, 140 700, 200 752 L 0 752 Z" fill="var(--ws-hero-gold-a)" opacity=".55"/>
                <path d="M1440 300 C 1400 330, 1370 400, 1340 450 C 1300 515, 1250 550, 1190 575 C 1270 565, 1340 530, 1390 470 C 1415 440, 1430 420, 1440 412 Z" fill="url(#wsHeroWave2)"/>
                <path d="M1440 465 C 1390 500, 1350 545, 1290 570 C 1350 560, 1405 535, 1440 515 Z" fill="var(--ws-hero-gold-a)" opacity=".7"/>
            </svg>

            <div class="ws-wrap">
                <div class="ws-hero-grid">

                    <div>
                        <p class="ws-eyebrow ws-hero-pill">
                            <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="13.5" cy="4" r="2.2"/><path d="M10.6 7.4l3.2.5c.7.1 1.3.6 1.6 1.2l1.2 2.6 2.6.9-.6 1.7-3.3-1.1-.8-1.6-.9 3.9 2.3 2.4V22h-1.9v-3.5l-2.6-2.6-1.3 3.1-3.7 1.9-.8-1.7 3.1-1.6 2.2-7.6-1.2.6-.7 2.9-1.8-.4.9-3.9z"/></svg>
                            {{ __('Walk-in spaces · No booking needed') }}
                        </p>

                        <div>
                            <h1 class="ws-hero-title" id="wsHeroTitle">{!! __('Find your spot at <em>UPSI.</em>') !!}<svg class="ws-hero-spark" viewBox="0 0 40 44" aria-hidden="true"><path d="M11 2L6 14M25 12L15 20M38 30H24"/></svg></h1>
                        </div>

                        <p class="ws-hero-sub">
                            {{ __('Libraries, lounges and study corners open to every student. Check the hours, then just walk in.') }}
                        </p>

                        <div class="ws-hero-actions">
                            <a href="#timeline" class="ws-btn ws-btn-gold">
                                {{ __('See what\'s open now') }}
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                            </a>

                            <p class="ws-live">
                                <span class="ws-live-dot" aria-hidden="true"></span>
                                <span id="wsLiveText">{{ __(':open of :total open · now :time', ['open' => $openCount, 'total' => $spaces->count(), 'time' => $nowLabel]) }}</span>
                            </p>
                        </div>
                    </div>

                    <div class="ws-collage">
                        <div class="ws-collage-arch" aria-hidden="true"></div>
                        <div class="ws-collage-outline" aria-hidden="true"></div>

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

                        <p class="ws-badge">{!! __('<strong>0</strong> forms to<br>fill in') !!}</p>
                    </div>

                </div>

                @if ($heroCards->isNotEmpty())
                    <ul class="ws-hero-cards" aria-label="{{ __('Walk-in spaces') }}">
                        @foreach ($heroCards as $card)
                            @php
                                $heroState = $statuses[$card['space']->id]['state'];
                            @endphp
                            <li>
                                <a href="{{ route('facilities.show', $card['space']) }}" class="ws-hero-card">
                                    <svg viewBox="0 0 24 24" aria-hidden="true">
                                        @switch($card['icon'])
                                            @case('library')
                                                <path class="ws-icon-tint" d="M2.5 5.2C5.5 4 8.8 4.3 12 6.3c3.2-2 6.5-2.3 9.5-1.1v13.3c-3-1.2-6.3-.9-9.5 1.1-3.2-2-6.5-2.3-9.5-1.1z"/><path d="M12 6.3v13.3M5 8.2c1.8-.3 3.8 0 5 .8M14 9c1.2-.8 3.2-1.1 5-.8"/>
                                                @break
                                            @case('gym')
                                                <rect class="ws-icon-fill" x="5" y="6.5" width="3" height="11" rx="1"/><rect class="ws-icon-fill" x="16" y="6.5" width="3" height="11" rx="1"/><rect class="ws-icon-fill" x="2.2" y="9" width="2.6" height="6" rx="1"/><rect class="ws-icon-fill" x="19.2" y="9" width="2.6" height="6" rx="1"/><path d="M8 12h8" stroke-width="2.4"/>
                                                @break
                                            @case('pool')
                                                <circle class="ws-icon-fill" cx="17.5" cy="5.5" r="2.2"/><path d="M4 12.5l5-4.5 3.5 2.5L9.5 13" stroke-width="2.2"/><path d="M2 15.5c2 0 2-1.5 4-1.5s2 1.5 4 1.5 2-1.5 4-1.5 2 1.5 4 1.5 2-1.5 4-1.5M2 19.5c2 0 2-1.5 4-1.5s2 1.5 4 1.5 2-1.5 4-1.5 2 1.5 4 1.5 2-1.5 4-1.5" stroke-width="2"/>
                                                @break
                                            @case('stadium')
                                                <ellipse class="ws-icon-tint" cx="12" cy="8.5" rx="9.5" ry="4"/><ellipse cx="12" cy="8.5" rx="4.5" ry="1.7"/><path d="M2.5 8.5v6.5c0 2.3 4.3 4 9.5 4s9.5-1.7 9.5-4V8.5M6 12v6M10 12.8v6.2M14 12.8v6.2M18 12v6M2.5 12c0 2.2 4.3 4 9.5 4s9.5-1.8 9.5-4"/>
                                                @break
                                            @case('lounge')
                                                <path d="M5.5 11V8.5A3 3 0 0 1 8.5 5.5h7a3 3 0 0 1 3 3V11"/><path class="ws-icon-tint" d="M3 12.5a2 2 0 0 1 4 0v2h10v-2a2 2 0 0 1 4 0V18H3z"/><path d="M5.5 18v2M18.5 18v2"/>
                                                @break
                                            @default
                                                <path class="ws-icon-tint" d="M5 21V8l7-5 7 5v13z"/><path d="M3 21h18M10 21v-6h4v6"/>
                                        @endswitch
                                    </svg>
                                    <span class="ws-hero-card-name">{{ $card['space']->name }}</span>
                                    <span @class(['ws-hero-status', 'is-open' => $heroState === 'open']) data-hero-status="{{ $card['space']->id }}">{{ match ($heroState) { 'open' => __('Open'), 'closed' => __('Closed'), default => __('Hours not listed') } }}</span>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>
        </section>

        <!-- TIMELINE -->

        <section class="ws-timeline" id="timeline" aria-labelledby="wsTimelineTitle">
            <img src="{{ asset('images/upsi-cemerlang.png') }}" alt="" class="ws-timeline-photo">
            <div class="ws-timeline-shade" aria-hidden="true"></div>

            <svg class="ws-timeline-curve top-left" viewBox="0 0 214 110" aria-hidden="true">
                <defs>
                    <linearGradient id="wsGoldTop" x1="0" y1="0" x2="1" y2="0">
                        <stop offset="0" stop-color="#d9a42e"/>
                        <stop offset="1" stop-color="#f7d982"/>
                    </linearGradient>
                </defs>
                <path d="M0 84 C 50 44 110 16 176 0 L 214 0 C 130 22 60 56 0 110 Z" fill="url(#wsGoldTop)"/>
            </svg>

            <svg class="ws-timeline-curve bottom" viewBox="0 0 1280 40" preserveAspectRatio="none" aria-hidden="true">
                <defs>
                    <linearGradient id="wsGoldBottom" x1="0" y1="0" x2="1" y2="0">
                        <stop offset="0" stop-color="#d9a42e"/>
                        <stop offset=".5" stop-color="#f7d982"/>
                        <stop offset="1" stop-color="#e2b13c"/>
                    </linearGradient>
                </defs>
                <path d="M500 40 C 840 39 1090 33 1280 20 L 1280 4 C 1090 18 840 34 430 40 Z" fill="url(#wsGoldBottom)"/>
            </svg>

            <div class="ws-wrap">

                <div class="ws-timeline-head">
                    <div>
                        <p class="ws-eyebrow">{{ __('Today at a glance') }}</p>
                        <h2 class="ws-h2" id="wsTimelineTitle">{{ __('When can you go?') }}</h2>
                        <div class="ws-timeline-rule" aria-hidden="true"></div>
                    </div>

                    <p class="ws-hint">
                        <span class="ws-hint-line" aria-hidden="true"></span>
                        <span id="wsNowHint">{{ __('Red line = right now') }}</span>
                    </p>
                </div>

                @if ($spaces->isEmpty())
                    <p class="ws-tl-empty">{{ __('No walk-in spaces have been added yet.') }}</p>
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
                                         aria-label="{{ $space->name }}: {{ $space->shortHours() ? __('open :hours', ['hours' => $space->shortHours()]) : __('hours not listed') }}">
                                        @forelse ($space->openPeriods() as [$start, $end])
                                            @php($barStart = max($start, $scaleStart))
                                            @if ($end > $barStart)
                                                <span @class(['ws-tl-bar', 'is-off' => ! $space->is_available || $space->isClosedOn(today())])
                                                      style="left: {{ round(($barStart - $scaleStart) / $scaleLength * 100, 2) }}%; width: {{ round(($end - $barStart) / $scaleLength * 100, 2) }}%;"></span>
                                            @endif
                                        @empty
                                            <span class="ws-tl-none">{{ __('Hours not listed') }}</span>
                                        @endforelse
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    @if ($spaces->count() > $timelineVisible)
                        <div class="ws-tl-more">
                            <button type="button" class="ws-btn ws-btn-light" id="wsShowAll" aria-expanded="false"
                                    data-more="{{ __('Show all :count spaces', ['count' => $spaces->count()]) }}" data-less="{{ __('Show fewer') }}">
                                {{ __('Show all :count spaces', ['count' => $spaces->count()]) }}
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
                        <p class="ws-eyebrow">{{ __('Featured') }}</p>
                        <h2 class="ws-h2" id="wsFeaturedTitle">{{ __('Spaces worth the walk') }}</h2>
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
                                    {{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }} · {{ __($space->category) }} · {{ $campusShort($space->campus) }}
                                </p>

                                <h3 id="wsFeature{{ $space->id }}">{{ $space->name }}</h3>

                                <p class="ws-feature-text">
                                    {{ \Illuminate\Support\Str::limit($space->description ?: __('A walk-in space open to every UPSI student.'), 170) }}
                                </p>

                                <ul class="ws-pills">
                                    <li class="ws-pill ws-pill-plain">{{ $space->shortHours() ?? __('Hours not listed') }}</li>
                                    @if ($space->setting)
                                        <li class="ws-pill ws-pill-plain">{{ $space->setting->label() }}</li>
                                    @endif
                                    <li class="ws-pill ws-pill-{{ $statuses[$space->id]['state'] }}" data-status-for="{{ $space->id }}">
                                        {{ $statuses[$space->id]['label'] }}
                                    </li>
                                </ul>

                                <div class="ws-feature-actions">
                                    <a href="{{ route('facilities.show', $space) }}" class="ws-btn ws-btn-navy">{{ __('View details →') }}</a>
                                    <a href="{{ $directionsUrl($space) }}" class="ws-btn ws-btn-outline" target="_blank" rel="noopener">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 21s-7-6.2-7-11.5A7 7 0 0 1 19 9.5C19 14.8 12 21 12 21z"/><circle cx="12" cy="9.5" r="2.5"/></svg>
                                        {{ __('Directions') }}
                                        <span class="ws-sr">{{ __('(opens Google Maps in a new tab)') }}</span>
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
                    <div>
                        <h2 class="ws-h2" id="wsDirectoryTitle">{{ __('All spaces') }}</h2>
                        <p>{{ __('No booking needed. Check what is open and just walk in.') }}</p>
                    </div>
                </div>

                <div class="ws-dir-layout" id="wsDirectory">

                    <div class="ws-filterbar">
                        <div class="ws-filter-menu" id="wsFilterMenu">
                            <button type="button" class="ws-filter-pill" id="wsFilterToggle" aria-expanded="false" aria-controls="wsFilterPanel">
                                <span class="ws-filter-pill-icon" aria-hidden="true">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><path d="M4 7h16M7 12h10M10 17h4"/></svg>
                                </span>
                                <span>{{ __('Filters') }}</span>
                                <span class="ws-filter-badge" id="wsFilterBadge" hidden>0</span>
                                <svg class="ws-filter-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
                            </button>

                            <div class="ws-filter-panel" id="wsFilterPanel" role="group" aria-label="{{ __('Filter spaces') }}" hidden>
                                <div class="ws-open-card" id="wsOpenCard">
                                    <span class="ws-open-icon" aria-hidden="true">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>
                                    </span>
                                    <span class="ws-open-text" id="wsOpenLabel">
                                        <strong>{{ __('Open now') }}</strong>
                                        <span>{{ __('Hide closed spaces') }}</span>
                                    </span>
                                    <button type="button" class="ws-toggle" id="wsOpenNow" aria-pressed="false" aria-labelledby="wsOpenLabel">
                                        <span class="ws-toggle-thumb" aria-hidden="true"></span>
                                    </button>
                                </div>

                                <fieldset class="ws-fieldset">
                                    <legend class="ws-legend">{{ __('Campus') }}</legend>
                                    <div class="ws-chip-row">
                                        @foreach ([['all', __('All campuses'), null], ['KSAJS', 'KSAJS', 'Kampus Lama'], ['KSAS', 'KSAS', 'Kampus Baru']] as [$value, $code, $campusName])
                                            <button type="button" class="ws-campus" data-filter-campus="{{ $value }}" aria-pressed="{{ $value === 'all' ? 'true' : 'false' }}">
                                                <strong>{{ $code }}</strong>
                                                @if ($campusName)
                                                    <span>{{ $campusName }}</span>
                                                @endif
                                            </button>
                                        @endforeach
                                    </div>
                                </fieldset>

                                <fieldset class="ws-fieldset">
                                    <legend class="ws-legend">{{ __('Category') }}</legend>
                                    <div class="ws-chip-row">
                                        <button type="button" class="ws-cat" data-filter-category="all" aria-pressed="true">
                                            <span class="ws-cat-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $categoryIcons['all'] }}"/></svg></span>
                                            <span class="ws-cat-name">{{ __('All') }}</span>
                                            <span class="ws-chip-count" data-count-for="all">{{ $spaces->count() }}</span>
                                        </button>
                                        @foreach ($categories as $category)
                                            <button type="button" class="ws-cat" data-filter-category="{{ $category['slug'] }}" aria-pressed="false" @disabled($category['count'] === 0)>
                                                <span class="ws-cat-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $categoryIcon($category['slug']) }}"/></svg></span>
                                                <span class="ws-cat-name">{{ __($category['name']) }}</span>
                                                <span class="ws-chip-count" data-count-for="{{ $category['slug'] }}">{{ $category['count'] }}</span>
                                            </button>
                                        @endforeach
                                    </div>
                                </fieldset>

                                <div class="ws-filter-actions">
                                    <button type="button" class="ws-clear" id="wsClear" disabled>{{ __('Clear all filters') }}</button>
                                    <button type="button" class="ws-filter-done" id="wsFilterDone">{{ __('Show :count spaces', ['count' => $spaces->count()]) }}</button>
                                </div>
                            </div>
                        </div>

                        <label class="ws-search">
                            <span class="ws-sr">{{ __('Search spaces by name or category') }}</span>
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
                            <input type="search" id="wsSearch" placeholder="{{ __('Search spaces') }}" autocomplete="off">
                        </label>

                        <label class="ws-sort">
                            {{ __('Sort by') }}
                            <select id="wsSort">
                                <option value="open">{{ __('Open first') }}</option>
                                <option value="name">{{ __('Name A–Z') }}</option>
                            </select>
                        </label>
                    </div>

                    <div class="ws-results">
                        <div class="ws-results-bar">
                            <p id="wsShowing" aria-live="polite">{{ __('Showing :shown of :total spaces', ['shown' => $spaces->count(), 'total' => $spaces->count()]) }}</p>
                        </div>

                        <ul class="ws-cards" id="wsCards">
                            @foreach ($spaces as $space)
                                <li data-space
                                    data-id="{{ $space->id }}"
                                    data-sort-name="{{ mb_strtolower($space->name) }}"
                                    data-name="{{ mb_strtolower($space->name.' '.$space->location) }}"
                                    data-category="{{ Str::slug($space->category) }}"
                                    data-category-name="{{ mb_strtolower($space->category) }}"
                                    data-campus="{{ $space->campus?->value }}">
                                    <article class="ws-card" aria-labelledby="wsCard{{ $space->id }}">
                                        <div class="ws-card-photo">
                                            @if ($space->image_url)
                                                <img src="{{ $space->image_url }}" alt="{{ $space->name }}" loading="lazy">
                                            @else
                                                <span class="ws-card-nophoto" aria-hidden="true">
                                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M3 21h18"/><path d="M5 21V8l7-5 7 5v13"/><path d="M9 21v-6h6v6"/></svg>
                                                </span>
                                            @endif
                                            <span class="ws-card-tag">
                                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="{{ $categoryIcon(Str::slug($space->category)) }}"/></svg>
                                                {{ __($space->category) }}
                                            </span>
                                        </div>

                                        <div class="ws-card-body">
                                            <p class="ws-card-status is-{{ $statuses[$space->id]['state'] }}" data-card-status="{{ $space->id }}">
                                                {{ $statuses[$space->id]['label'] }}
                                            </p>

                                            <h3 class="ws-card-title" id="wsCard{{ $space->id }}">
                                                <a href="{{ route('facilities.show', $space) }}">{{ $space->name }}</a>
                                            </h3>

                                            @if ($space->description)
                                                <p class="ws-card-desc">{{ Str::limit($space->description, 160) }}</p>
                                            @endif

                                            <ul class="ws-card-meta">
                                                <li>
                                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M12 21s-7-6.2-7-12a7 7 0 0 1 14 0c0 5.8-7 12-7 12z"/><circle cx="12" cy="9" r="2.5"/></svg>
                                                    {{ $campusShort($space->campus) ?: $space->location }}
                                                </li>
                                                @if ($space->setting)
                                                    <li>
                                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M3 21h18M5 21V8l7-5 7 5v13M10 21v-6h4v6"/></svg>
                                                        {{ $space->setting->label() }}
                                                    </li>
                                                @endif
                                                <li>
                                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>
                                                    {{ $space->shortHours() ?? __('Hours not listed') }}
                                                </li>
                                            </ul>

                                            @if ($space->openPeriods())
                                                <div aria-hidden="true">
                                                    <div class="ws-day">
                                                        @foreach ($dayBars($space) as [$left, $width])
                                                            <span class="ws-day-open" style="left: {{ $left }}%; width: {{ $width }}%"></span>
                                                        @endforeach
                                                        <span class="ws-day-now"></span>
                                                    </div>
                                                    <div class="ws-day-scale"><span>6 AM</span><span>12 PM</span><span>6 PM</span><span>12 AM</span></div>
                                                </div>
                                            @endif

                                            <div class="ws-card-actions">
                                                <a href="{{ $directionsUrl($space) }}" class="ws-link-outline" target="_blank" rel="noopener">
                                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m3 11 18-8-8 18-2-8z"/></svg>
                                                    {{ __('Directions') }}<span class="ws-sr">{{ __(' to :name (opens Google Maps)', ['name' => $space->name]) }}</span>
                                                </a>
                                                <a href="{{ route('facilities.show', $space) }}" class="ws-link-solid">
                                                    {{ __('View details →') }}<span class="ws-sr">{{ __(' about :name', ['name' => $space->name]) }}</span>
                                                </a>
                                            </div>
                                        </div>
                                    </article>
                                </li>
                            @endforeach
                        </ul>

                        @if ($spaces->isEmpty())
                            <p class="ws-empty">{{ __('No walk-in spaces have been added yet.') }}</p>
                        @endif

                        <p class="ws-empty" id="wsEmpty" hidden>
                            {{ __('No spaces match. Try another campus or category, or turn off Open now.') }}
                        </p>
                    </div>
                </div>

            </div>
        </section>

        <!-- CALL TO ACTION -->

        <section class="ws-cta" aria-labelledby="wsCtaTitle">
            <div class="ws-wrap ws-cta-inner">
                <h2 class="ws-h2 ws-cta-title" id="wsCtaTitle">{!! __('Planning an event instead? <em>Book a room.</em>') !!}</h2>
                <a href="{{ route('home') }}#facilities" class="ws-btn ws-btn-red">{{ __('Browse bookable facilities →') }}</a>
            </div>
        </section>

        <!-- FOOTER -->

        <footer class="ws-footer">
            <div class="ws-wrap">
                <p>{{ __('© BOOKIFY · Universiti Pendidikan Sultan Idris') }}</p>
                <p>{{ __('Hours shown are the usual opening times and may change during exams and breaks.') }}</p>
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
            const textFor = {{ \Illuminate\Support\Js::from([
                'closesIn' => __('Open now · closes in :time'),
                'live' => __(':open of :total open · now :time'),
                'nowHint' => __('Red line = right now'),
                'beforeSix' => __('It is before 6 AM, so the red line is hidden'),
                'showing' => __('Showing :shown of :total spaces'),
                'showingOne' => __('Showing :shown of :total space'),
                'showSpaces' => __('Show :count spaces'),
                'showSpace' => __('Show :count space'),
                'open' => __('Open'),
                'closed' => __('Closed'),
                'noHours' => __('Hours not listed'),
            ]) }};
            const scaleLength = {{ $scaleLength }};

            const liveText = document.getElementById('wsLiveText');
            const timeline = document.getElementById('wsTimeline');
            const nowHint = document.getElementById('wsNowHint');
            const isOpen = {};

            const search = document.getElementById('wsSearch');
            const openToggle = document.getElementById('wsOpenNow');
            const openCard = document.getElementById('wsOpenCard');
            const sortSelect = document.getElementById('wsSort');
            const clearButton = document.getElementById('wsClear');
            const filterMenu = document.getElementById('wsFilterMenu');
            const filterToggle = document.getElementById('wsFilterToggle');
            const filterPanel = document.getElementById('wsFilterPanel');
            const filterBadge = document.getElementById('wsFilterBadge');
            const filterDone = document.getElementById('wsFilterDone');
            const directory = document.getElementById('wsDirectory');
            const cardList = document.getElementById('wsCards');
            const items = [...document.querySelectorAll('[data-space]')];
            const categoryButtons = [...document.querySelectorAll('[data-filter-category]')];
            const showing = document.getElementById('wsShowing');
            const emptyMessage = document.getElementById('wsEmpty');
            const filters = { campus: 'all', category: 'all', openOnly: false };
            const spacesById = Object.fromEntries(spaces.map(space => [space.id, space]));

            /** Minutes after midnight in Malaysia right now. */
            function minuteNow() {
                const [hours, minutes] = clock.format(new Date()).split(':').map(Number);

                return (hours % 24) * 60 + minutes;
            }

            /** "2h 18m" until the space closes, or null when it never closes (open 24 hours). */
            function closesIn(space, minute) {
                const period = space.periods.find(([start, end]) => minute >= start && minute < end);

                if (!period || (period[0] === 0 && period[1] === 1440)) {
                    return null;
                }

                let end = period[1];
                const nextDay = space.periods.find(([start]) => start === 0);

                if (end === 1440 && nextDay && nextDay !== period) {
                    end += nextDay[1];
                }

                const left = end - minute;
                const hours = Math.floor(left / 60);

                return (hours ? hours + 'h ' : '') + (left % 60) + 'm';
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

                document.querySelectorAll('[data-hero-status]').forEach(pill => {
                    const space = spacesById[pill.dataset.heroStatus];
                    const state = space.live ? (isOpen[space.id] ? 'open' : 'closed') : space.state;

                    pill.textContent = state === 'open' ? textFor.open : (state === 'closed' ? textFor.closed : textFor.noHours);
                    pill.classList.toggle('is-open', state === 'open');
                });

                document.querySelectorAll('[data-card-status]').forEach(status => {
                    const space = spacesById[status.dataset.cardStatus];
                    let text = space.label;
                    let state = space.state;

                    if (space.live) {
                        state = isOpen[space.id] ? 'open' : 'closed';
                        const left = isOpen[space.id] ? closesIn(space, minute) : null;
                        text = isOpen[space.id] ? (left ? textFor.closesIn.replace(':time', left) : space.open_label) : space.closed_label;
                    }

                    status.textContent = text;
                    status.classList.remove('is-open', 'is-closed', 'is-unknown');
                    status.classList.add('is-' + state);
                });

                directory.style.setProperty('--now', ((Math.max(minute, scaleStart) - scaleStart) / scaleLength * 100) + '%');
                directory.classList.toggle('is-now-off', minute < scaleStart);

                liveText.textContent = textFor.live.replace(':open', openCount).replace(':total', spaces.length).replace(':time', clockLabel.format(new Date()));

                if (timeline) {
                    const inScale = minute >= scaleStart;
                    timeline.style.setProperty('--now', ((Math.max(minute, scaleStart) - scaleStart) / scaleLength * 100) + '%');
                    timeline.classList.toggle('is-now-off', !inScale);
                    nowHint.textContent = inScale ? textFor.nowHint : textFor.beforeSix;
                }

                applyFilters();
            }

            /** Show only the cards that match the search and filters, update the counts, then sort. */
            function applyFilters() {
                const query = search.value.toLowerCase().trim();

                const base = items.filter(item =>
                    (filters.campus === 'all' || item.dataset.campus === filters.campus) &&
                    (!filters.openOnly || isOpen[item.dataset.id]) &&
                    (query === '' || item.dataset.name.includes(query) || item.dataset.categoryName.includes(query)));

                categoryButtons.forEach(button => {
                    const slug = button.dataset.filterCategory;
                    const count = slug === 'all' ? base.length : base.filter(item => item.dataset.category === slug).length;
                    button.querySelector('.ws-chip-count').textContent = count;
                    button.disabled = count === 0 && slug !== 'all' && filters.category !== slug;
                });

                const shown = base.filter(item => filters.category === 'all' || item.dataset.category === filters.category);
                items.forEach(item => { item.hidden = !shown.includes(item); });

                const byName = (a, b) => a.dataset.sortName.localeCompare(b.dataset.sortName);
                const sorted = sortSelect.value === 'name'
                    ? [...items].sort(byName)
                    : [...items].sort((a, b) => (Number(!!isOpen[b.dataset.id]) - Number(!!isOpen[a.dataset.id])) || byName(a, b));
                sorted.forEach(item => cardList.appendChild(item));

                showing.textContent = (items.length === 1 ? textFor.showingOne : textFor.showing).replace(':shown', shown.length).replace(':total', items.length);
                emptyMessage.hidden = items.length === 0 || shown.length > 0;
                const activeFilters = [filters.campus !== 'all', filters.category !== 'all', filters.openOnly].filter(Boolean).length;
                filterBadge.textContent = activeFilters;
                filterBadge.hidden = activeFilters === 0;
                filterDone.textContent = (shown.length === 1 ? textFor.showSpace : textFor.showSpaces).replace(':count', shown.length);
                clearButton.disabled = !(query || activeFilters);
            }

            /** Buttons in one group act like radio buttons: only one is pressed. */
            function pressOnly(attribute, value) {
                document.querySelectorAll('[' + attribute + ']').forEach(button => {
                    button.setAttribute('aria-pressed', String(button.getAttribute(attribute) === value));
                });
            }

            function setupChips(attribute, key) {
                document.querySelectorAll('[' + attribute + ']').forEach(chip => chip.addEventListener('click', () => {
                    filters[key] = chip.getAttribute(attribute);
                    pressOnly(attribute, filters[key]);
                    applyFilters();
                }));
            }

            function setOpenOnly(on) {
                filters.openOnly = on;
                openToggle.setAttribute('aria-pressed', String(on));
                openCard.classList.toggle('is-on', on);
            }

            setupChips('data-filter-campus', 'campus');
            setupChips('data-filter-category', 'category');

            search.addEventListener('input', applyFilters);
            sortSelect.addEventListener('change', applyFilters);

            openToggle.addEventListener('click', () => {
                setOpenOnly(!filters.openOnly);
                applyFilters();
            });

            clearButton.addEventListener('click', () => {
                search.value = '';
                filters.campus = 'all';
                filters.category = 'all';
                pressOnly('data-filter-campus', 'all');
                pressOnly('data-filter-category', 'all');
                setOpenOnly(false);
                applyFilters();
                filterDone.focus();
            });

            /** Open or close the Filters panel under the Filters button. */
            function setFilterPanel(open, returnFocus = false) {
                filterPanel.hidden = !open;
                filterToggle.setAttribute('aria-expanded', String(open));

                if (!open && returnFocus) {
                    filterToggle.focus();
                }
            }

            filterToggle.addEventListener('click', () => setFilterPanel(filterPanel.hidden));
            filterDone.addEventListener('click', () => setFilterPanel(false, true));

            document.addEventListener('click', event => {
                if (!filterPanel.hidden && !filterMenu.contains(event.target)) {
                    setFilterPanel(false);
                }
            });

            filterMenu.addEventListener('keydown', event => {
                if (event.key === 'Escape' && !filterPanel.hidden) {
                    setFilterPanel(false, true);
                }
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

@include('partials.light-glass-fields')
</body>
</html>
