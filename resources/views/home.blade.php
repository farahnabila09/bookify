
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BOOKIFY | {{ __('UPSI Facility Booking') }}</title>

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
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: var(--bg);
            color: var(--ink);
            font-family: 'IBM Plex Sans', sans-serif;
            min-height: 100vh;
        }

        #app {
            width: 100%;
            min-height: 100vh;
        }










        /* HERO */

        .hero {
            position: relative;
            overflow: hidden;
            background: var(--primary-dark);
            color: white;
            padding: 44px 8% 80px;
            min-height: 300px;
        }

        .hero-photo {
            position: absolute;
            top: 0;
            right: 0;
            width: 72%;
            height: 100%;
            object-fit: cover;
            object-position: center 72%;
        }

        .hero-fade {
            position: absolute;
            inset: 0;
            background: linear-gradient(90deg, #0c2750 0%, #0c2750 28%, rgba(12, 39, 80, .82) 36%, rgba(12, 39, 80, .35) 44%, rgba(12, 39, 80, 0) 54%);
        }

        .hero-curves {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
        }

        .hero-content {
            position: relative;
            max-width: 640px;
        }

        .hero-gold {
            color: var(--yellow);
        }

        .hero-rule {
            width: 56px;
            height: 4px;
            border-radius: 4px;
            background: var(--yellow);
            margin: 16px 0;
        }

        .topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 28px;
        }

        .hero-label {
            display: inline-block;
            background: rgba(12, 39, 80, .35);
            border: 1.5px solid rgba(255, 255, 255, .7);
            padding: 8px 14px;
            border-radius: 30px;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: .6px;
            margin-bottom: 20px;
        }

        .hero h1 {
            font-family: 'Source Serif 4', serif;
            font-size: clamp(32px, 4vw, 44px);
            line-height: 1.15;
            max-width: 700px;
            text-shadow: 0 2px 12px rgba(0, 0, 0, .25);
            /* Thin black outline outside the letters, so white and gold stay full */
            -webkit-text-stroke: 2px #000;
            paint-order: stroke fill;
        }

        .hero p {
            color: #e6edf8;
            font-size: 15px;
            line-height: 1.6;
            max-width: 400px;
            text-shadow: 0 1px 8px rgba(0, 0, 0, .3);
            -webkit-text-stroke: 2px #000;
            paint-order: stroke fill;
        }

        /* Same thin black outline on the small label */
        .hero-label {
            -webkit-text-stroke: 2px #000;
            paint-order: stroke fill;
        }

        .avatar {
            width: 48px;
            height: 48px;
            display: grid;
            place-items: center;
            background: #ffffff25;
            border: 1px solid #ffffff55;
            border-radius: 50%;
            font-size: 22px;
        }

        /* MAIN CONTENT */

        .section {
            padding: 38px 8% 0;
        }

        .section-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            margin-bottom: 22px;
        }

        .section-heading h2 {
            font-family: 'Source Serif 4', serif;
            font-size: 27px;
            color: var(--primary-dark);
        }

        .count {
            color: var(--muted);
            font-size: 13px;
        }

        .about-logo {
            display: block;
            height: 72px;
            width: auto;
            margin-bottom: 18px;
        }

        /* SEARCH AND FILTERS */

        .filters {
            display: grid;
            grid-template-columns: minmax(0, 2fr) repeat(3, minmax(0, 1fr));
            gap: 12px;
            background: rgba(255, 255, 255, .94);
            border: 1px solid #c3d0e4;
            border-radius: 14px;
            padding: 14px;
            box-shadow: 0 6px 18px rgba(12, 39, 80, .08);
        }

        .filters.walkin {
            grid-template-columns: minmax(0, 2fr) minmax(0, 1fr);
        }

        .filter {
            display: flex;
            flex-direction: column;
            gap: 6px;
            font-size: 12px;
            font-weight: 700;
            color: var(--muted);
        }

        .filter input,
        .filter select {
            height: 46px;
            width: 100%;
            border: 1px solid #c3d0e4;
            border-radius: 10px;
            background: white;
            color: var(--ink);
            padding: 0 14px;
            font: inherit;
            font-size: 14px;
            font-weight: 400;
        }

        .filter input:focus,
        .filter select:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(23, 63, 120, .12);
        }

        .facility-card[hidden] {
            display: none;
        }

        .walkin-note {
            background: #e1f5e9;
            color: #146c43;
            border-radius: 9px;
            padding: 11px 14px;
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 18px;
        }

        .badges {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
            margin-top: 12px;
        }

        .badge {
            display: inline-block;
            padding: 4px 9px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
            background: #f2f5fa;
            color: #3d4a61;
        }

        .badge.campus-ksas {
            background: var(--primary);
            color: white;
        }

        .badge.campus-ksajs {
            background: #5b3a00;
            color: white;
        }

        /* FACILITY CARDS */

        .facility-list {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(270px, 1fr));
            gap: 22px;
        }

        .facility-card {
            background: var(--white);
            border: 1px solid var(--line);
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 5px 18px #14223b08;
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .facility-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 25px #14223b12;
        }

        .facility-art {
            min-height: 230px;
            padding: 22px;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            background: linear-gradient(135deg, #e5edf8, #f8f0e0);
        }

        .facility-art .emoji {
            font-size: 60px;
        }

        .facility-art .photo {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: opacity .25s;
        }

        .facility-art .photo.fading {
            opacity: .35;
        }

        /* Slideshow dots: one per photo, the white one is showing */
        .slide-dots {
            position: absolute;
            left: 0;
            right: 0;
            bottom: 10px;
            display: flex;
            justify-content: center;
            gap: 6px;
        }

        .slide-dots span {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: rgba(255, 255, 255, .5);
            box-shadow: 0 0 3px rgba(0, 0, 0, .35);
        }

        .slide-dots span.active {
            background: white;
        }

        .photo-count {
            position: absolute;
            top: 14px;
            right: 14px;
            background: rgba(12, 39, 80, .75);
            color: white;
            border-radius: 20px;
            padding: 5px 9px;
            font-size: 11px;
            font-weight: 700;
        }

        .status {
            position: absolute;
            top: 14px;
            left: 14px;
            background: white;
            color: var(--green);
            border-radius: 20px;
            padding: 7px 11px;
            font-size: 11px;
            font-weight: 700;
        }

        .status.unavailable {
            color: var(--red);
        }

        .facility-body {
            padding: 20px;
        }

        .facility-top {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 12px;
        }

        .facility-top h3 {
            font-family: 'Source Serif 4', serif;
            font-size: 21px;
            line-height: 1.3;
            margin-bottom: 9px;
            color: var(--primary-dark);
        }

        .category-label {
            display: inline-block;
            background: #edf2fa;
            color: var(--primary);
            border-radius: 6px;
            padding: 6px 10px;
            font-size: 11px;
            font-weight: 700;
        }

        .heart {
            font-size: 23px;
            color: var(--red);
        }

        .facility-meta {
            margin-top: 14px;
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            color: var(--muted);
            font-size: 12px;
        }

        .facility-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
            border-top: 1px solid var(--line);
            margin-top: 18px;
            padding-top: 16px;
        }

        .availability {
            font-size: 11px;
            font-weight: 700;
            color: var(--green);
        }

        .availability.unavailable {
            color: var(--red);
        }

        .view-btn {
            display: inline-block;
            text-decoration: none;
            background: var(--primary);
            color: white;
            padding: 11px 16px;
            border-radius: 7px;
            font-size: 12px;
            font-weight: 700;
            transition: 0.2s;
        }

        .view-btn:hover {
            background: var(--primary-dark);
        }

        /* EMPTY MESSAGE */

        .empty {
            text-align: center;
            padding: 40px 20px;
            color: var(--muted);
            font-size: 14px;
            background: white;
            border: 1px solid var(--line);
            border-radius: 14px;
            grid-column: 1 / -1;
        }

        /* ABOUT */

        .about {
            padding: 35px;
            margin: 45px 8% 0;
            border-radius: 14px;
            background: white;
            border: 1px solid var(--line);
        }

        .about h2 {
            font-family: 'Source Serif 4', serif;
            font-size: 25px;
            color: var(--primary-dark);
            margin-bottom: 12px;
        }

        .about p {
            font-size: 14px;
            color: var(--muted);
            line-height: 1.8;
        }

        /* FOOTER */

        footer {
            padding: 30px 20px;
            text-align: center;
            color: var(--muted);
            font-size: 12px;
        }

        /* RESPONSIVE */

        @media (min-width: 1100px) {
            .facility-list {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }
        }

        @media (max-width: 767px) {

            .filters,
            .filters.walkin {
                grid-template-columns: 1fr;
            }

            .hero {
                padding: 36px 7% 70px;
            }

            .hero-photo {
                width: 100%;
            }

            .hero-fade {
                background: linear-gradient(180deg, rgba(12, 39, 80, .92), rgba(12, 39, 80, .7));
            }

            .hero h1 {
                font-size: 34px;
            }

            .section {
                padding-left: 7%;
                padding-right: 7%;
            }

            .facility-list {
                grid-template-columns: 1fr;
            }

            .about {
                margin-left: 7%;
                margin-right: 7%;
                padding: 25px;
            }
        }

        @media (max-width: 420px) {



            .section-heading h2 {
                font-size: 23px;
            }

            .facility-footer {
                align-items: flex-start;
                flex-direction: column;
            }
        }

        /* GUEST WELCOME (only for visitors who are not logged in) */

        .gl-hero {
            padding: 88px 8% 96px;
            color: white;
            background:
                linear-gradient(100deg, rgba(12, 39, 80, .93) 0%, rgba(12, 39, 80, .80) 45%, rgba(12, 39, 80, .38) 100%),
                url('{{ asset('images/upsi-gate.jpg') }}') center 40% / cover no-repeat;
        }

        .gl-hero-inner {
            max-width: 1100px;
            display: flex;
            flex-direction: column;
            gap: 22px;
        }

        .gl-eyebrow {
            font-size: 12px;
            font-weight: 700;
            letter-spacing: .16em;
            color: #f2c14e;
        }

        .gl-hero h1 {
            max-width: 660px;
            font-family: 'Source Serif 4', serif;
            font-size: clamp(36px, 5.4vw, 56px);
            line-height: 1.08;
        }

        .gl-hero-lead {
            max-width: 540px;
            font-size: 17px;
            line-height: 1.6;
            color: #dbe5f5;
        }

        .gl-search {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            max-width: 620px;
            padding: 8px;
            background: white;
            border-radius: 16px;
            box-shadow: 0 20px 50px rgba(0, 0, 0, .25);
        }

        .gl-search label {
            flex: 1 1 260px;
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 0 12px;
        }

        .gl-search svg { width: 18px; height: 18px; color: var(--muted); flex-shrink: 0; }

        .gl-search input {
            flex: 1;
            min-width: 0;
            height: 48px;
            border: 0;
            color: var(--ink);
            font: inherit;
            font-size: 15px;
        }

        .gl-search input:focus { outline: none; }
        .gl-search:focus-within { box-shadow: 0 0 0 4px #f2c14e, 0 20px 50px rgba(0, 0, 0, .25); }

        .gl-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 48px;
            padding: 0 24px;
            border: 0;
            border-radius: 12px;
            background: #12306a;
            color: white;
            font: inherit;
            font-size: 15px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
        }

        .gl-btn:hover { background: #0b2150; }

        .gl-facts {
            display: flex;
            flex-wrap: wrap;
            gap: 10px 24px;
            font-size: 14px;
            color: #dbe5f5;
        }

        .gl-facts a { color: white; font-weight: 600; }

        .gl-steps-section { padding: 56px 8% 8px; }

        .gl-steps {
            list-style: none;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 18px;
        }

        .gl-steps li {
            padding: 22px;
            background: white;
            border: 1px solid var(--line);
            border-radius: 16px;
        }

        .gl-step-number {
            display: inline-grid;
            place-items: center;
            width: 36px;
            height: 36px;
            margin-bottom: 12px;
            border-radius: 50%;
            background: #eef4ff;
            color: var(--primary);
            font-weight: 700;
        }

        .gl-steps h3 { font-size: 17px; margin-bottom: 6px; }
        .gl-steps p { font-size: 14px; line-height: 1.55; color: var(--muted); }

        .gl-walkin {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 28px;
            align-items: center;
            margin: 45px 8% 0;
            padding: 32px;
            background: white;
            border: 1px solid var(--line);
            border-radius: 22px;
        }

        .gl-walkin-text { display: flex; flex-direction: column; gap: 12px; align-items: flex-start; }
        .gl-walkin-text .gl-eyebrow { color: #0f6b3b; }
        .gl-walkin h2 { font-family: 'Source Serif 4', serif; font-size: 28px; color: var(--primary-dark); }
        .gl-walkin p { font-size: 15px; line-height: 1.6; color: var(--muted); }
        .gl-walkin-text a { display: inline-flex; align-items: center; min-height: 44px; color: var(--primary); font-weight: 700; }

        .gl-walkin-photos {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 12px;
        }

        .gl-walkin-photos img {
            display: block;
            width: 100%;
            height: 190px;
            object-fit: cover;
            border-radius: 14px;
        }

        .gl-cta {
            margin-top: 45px;
            padding: 56px 8%;
            background: #12306a;
        }

        .gl-cta-inner {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
        }

        .gl-cta h2 { font-family: 'Source Serif 4', serif; font-size: 28px; color: white; margin-bottom: 6px; }
        .gl-cta p { font-size: 15px; color: #d7e2f2; }
        .gl-cta-actions { display: flex; flex-wrap: wrap; gap: 10px; }

        .gl-cta-actions a {
            display: inline-flex;
            align-items: center;
            min-height: 48px;
            padding: 0 24px;
            border-radius: 999px;
            font-size: 15px;
            font-weight: 700;
            text-decoration: none;
        }

        .gl-cta-actions .solid { background: white; color: #12306a; }
        .gl-cta-actions .ghost { border: 1px solid rgba(255, 255, 255, .55); color: white; }
        .gl-cta-actions .ghost:hover { background: rgba(255, 255, 255, .1); }

        /* Guest card buttons: View Details + Book */
        .guest-actions .view-btn { flex: 1; text-align: center; min-height: 42px; }

        .view-btn.outline {
            background: white;
            color: var(--primary);
            border: 1px solid #c9d4e6;
        }

        .view-btn.outline:hover { background: #f3f7fd; }

        .book-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            border: 0;
            font-family: inherit;
            cursor: pointer;
        }

        .book-btn svg { width: 14px; height: 14px; }

        .gl-hero :focus-visible,
        .gl-walkin :focus-visible,
        .gl-cta :focus-visible,
        .guest-actions :focus-visible,
        .login-modal :focus-visible {
            outline: 3px solid #f2c14e;
            outline-offset: 3px;
        }

        /* "Log in to book" pop-up */
        .booking-modal-backdrop[hidden] { display: none; }

        .login-modal { position: relative; }

        .login-modal-close {
            position: absolute;
            top: 12px;
            right: 12px;
            width: 44px;
            height: 44px;
            display: grid;
            place-items: center;
            border: 0;
            border-radius: 50%;
            background: #f1f4f9;
            color: #3c4a63;
            cursor: pointer;
        }

        .login-modal-close svg { width: 18px; height: 18px; }

        .login-modal .booking-modal-icon { background: #eef4ff; color: var(--primary); }
        .login-modal .booking-modal-icon svg { width: 28px; height: 28px; }

        .login-modal-actions { display: flex; flex-direction: column; gap: 10px; }

        .login-modal-actions a {
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 48px;
            border-radius: 10px;
            font-size: 15px;
            font-weight: 700;
            text-decoration: none;
        }

        .login-modal-actions .booking-modal-secondary { font-weight: 600; }

        .login-modal-keep {
            min-height: 44px;
            border: 0;
            background: transparent;
            color: var(--muted);
            font: inherit;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
        }

        @media (max-width: 767px) {
            .gl-hero { padding: 56px 7% 64px; }
            .gl-steps-section { padding-left: 7%; padding-right: 7%; }
            .gl-walkin { margin-left: 7%; margin-right: 7%; padding: 22px; }
            .gl-walkin-photos img { height: 140px; }
            .gl-cta { padding: 44px 7%; }
            .gl-search .gl-btn { flex: 1 1 100%; }
            .gl-facts { flex-direction: column; gap: 6px; }
            .gl-facts [aria-hidden="true"] { display: none; }
        }

        /* SEE MORE (guests see 15 facilities first) */

        .see-more-wrap {
            display: flex;
            justify-content: center;
            margin-top: 28px;
        }

        .see-more-wrap[hidden] { display: none; }

        .see-more {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            min-height: 50px;
            padding: 0 28px;
            border: 1px solid #c9d4e6;
            border-radius: 999px;
            background: white;
            color: #12306a;
            font: inherit;
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
            box-shadow: 0 6px 18px rgba(12, 39, 80, .08);
            transition: background .2s, border-color .2s;
        }

        .see-more:hover {
            background: #f3f7fd;
            border-color: #12306a;
        }

        .see-more:focus-visible {
            outline: 3px solid #f2c14e;
            outline-offset: 3px;
        }

        .see-more svg {
            width: 18px;
            height: 18px;
            transition: transform .2s;
        }

        .see-more[aria-expanded="true"] svg { transform: rotate(180deg); }

        @media (prefers-reduced-motion: reduce) {
            .see-more,
            .see-more svg { transition: none; }
        }

        /* BOOKING SUBMITTED POP-UP */

        .booking-modal-backdrop {
            position: fixed;
            inset: 0;
            z-index: 1000;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            background: rgba(12, 39, 80, 0.45);
            animation: modalFade 0.2s ease-out;
        }

        .booking-modal {
            width: 100%;
            max-width: 430px;
            background: var(--white);
            border-radius: 16px;
            padding: 32px 28px 26px;
            text-align: center;
            box-shadow: 0 20px 50px rgba(12, 39, 80, 0.25);
            animation: modalPop 0.25s ease-out;
        }

        .booking-modal-icon {
            width: 62px;
            height: 62px;
            margin: 0 auto 18px;
            border-radius: 50%;
            background: #e1f5e9;
            color: var(--green);
            font-size: 28px;
            font-weight: 700;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .booking-modal h2 {
            font-family: 'Source Serif 4', serif;
            color: var(--primary);
            font-size: 23px;
            margin-bottom: 12px;
        }

        .booking-modal p {
            color: var(--muted);
            font-size: 14px;
            line-height: 1.7;
            margin-bottom: 24px;
        }

        .booking-modal p strong {
            color: var(--ink);
        }

        .booking-modal-actions {
            display: flex;
            gap: 10px;
        }

        .booking-modal-actions > * {
            flex: 1;
            padding: 12px;
            border-radius: 9px;
            font-family: inherit;
            font-size: 14px;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
        }

        .booking-modal-primary {
            border: none;
            background: var(--primary);
            color: var(--white);
        }

        .booking-modal-primary:hover {
            background: var(--primary-dark);
        }

        .booking-modal-secondary {
            border: 1px solid var(--line);
            background: var(--white);
            color: var(--primary);
        }

        .booking-modal-secondary:hover {
            background: var(--bg);
        }

        @keyframes modalFade {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        @keyframes modalPop {
            from { opacity: 0; transform: translateY(12px) scale(0.97); }
            to { opacity: 1; transform: none; }
        }

        /*
         * Clear glass boxes on Book a Facility, with the campus photo behind
         * this page a little deeper so the glass shows. "html body" plus a
         * parent wins over the shared dark-mode colours.
         */
        html body {
            --glass-bg: rgba(255, 255, 255, .38);
            --glass-border: rgba(255, 255, 255, .75);
            --glass-shine: rgba(255, 255, 255, .8);
            --glass-line: rgba(255, 255, 255, .7);
            --glass-art: linear-gradient(135deg, rgba(229, 237, 248, .7), rgba(248, 240, 224, .7));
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
                    --glass-line: rgba(255, 255, 255, .18);
                    --glass-art: linear-gradient(135deg, rgba(38, 64, 110, .6) 0%, rgba(51, 53, 95, .6) 60%, rgba(74, 44, 79, .6) 100%);
                    --glass-text: #e2e9f7;
                }

                /* Thinner navy-to-gold veil so the campus photo shows through the glass (same as Explore) */
                html body .site-bg.site-bg.site-bg.site-bg::after {
                    background: linear-gradient(110deg, rgba(10, 23, 54, .84) 0%, rgba(19, 35, 74, .80) 40%, rgba(52, 58, 82, .74) 72%, rgba(138, 106, 48, .74) 100%);
                }

                /* Clear glass search box and menus inside the glass filter box */
                html body #facilities .filters input,
                html body #facilities .filters select {
                    background: rgba(255, 255, 255, .10);
                    border-color: rgba(255, 255, 255, .34);
                    color: #ffffff;
                    box-shadow: inset 0 1px 0 rgba(255, 255, 255, .18);
                }

                html body #facilities .filters input::placeholder { color: #d3ddf0; }
                html body #facilities .filters option { background: #13234a; color: #ffffff; }
            @endif
        @endauth

        html body .facility-list .facility-card,
        html body #facilities .filters {
            background: var(--glass-bg);
            border-color: var(--glass-border);
            -webkit-backdrop-filter: blur(22px) saturate(1.4);
            backdrop-filter: blur(22px) saturate(1.4);
            box-shadow: 0 10px 30px rgba(12, 39, 80, .16), inset 0 1px 0 var(--glass-shine);
        }

        html body .facility-list .facility-card:hover {
            border-color: var(--glass-border);
            box-shadow: 0 16px 34px rgba(12, 39, 80, .22), inset 0 1px 0 var(--glass-shine);
        }

        html body .facility-list .facility-art { background: var(--glass-art); }
        html body .facility-list .facility-meta { color: var(--glass-text); }
        html body .facility-list .facility-footer { border-top-color: var(--glass-line); }
        html body #facilities .count { color: var(--glass-text); font-weight: 500; }
    </style>
    @include('partials.popup-theme')
</head>

<body>
<div id="app">

    <!-- TOP NAVIGATION -->

    @include('partials.nav', ['active' => 'book'])

    @if (session('success'))
        <div style="background:#ecfdf3;color:#146c43;border-bottom:1px solid #c6f1d6;padding:14px 8%;font-weight:600;font-size:14px;">
            {{ session('success') }}
        </div>
    @endif

    @if (session('booking_submitted'))
        <div class="booking-modal-backdrop bk-backdrop" id="bookingSubmittedModal" role="dialog" aria-modal="true" aria-labelledby="bookingSubmittedTitle">
            <div class="bk-frame">
                @include('partials.popup-decor')
                <div class="booking-modal bk-inner">
                    @include('partials.popup-icon', ['icon' => 'calendar-check'])
                    <h2 id="bookingSubmittedTitle" class="bk-title">{{ __('Booking Submitted Successfully!') }}</h2>
                    <span class="bk-line" aria-hidden="true"></span>

                    <div class="bk-info">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true"><circle cx="12" cy="12" r="9.5"/><path d="M12 7v5h4"/></svg>
                        <p>
                            @if (is_string(session('booking_submitted')))
                                {!! __('You will receive a decision in <strong>less than 24 hours</strong> – by <strong>:deadline</strong>.', ['deadline' => e(session('booking_submitted'))]) !!}
                            @else
                                {!! __('You will receive a decision in <strong>less than 24 hours</strong>.') !!}
                            @endif
                        </p>
                    </div>

                    <p class="bk-sub">{{ __('If no decision is made by then, the request expires. We will email you either way.') }}</p>

                    <div class="booking-modal-actions bk-btns">
                        <a href="{{ route('bookings.index') }}" class="booking-modal-secondary bk-btn2"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="3"/><path d="M8 3v4M16 3v4M3 10h18M8 14h2M14 14h2M8 17h2"/></svg>{{ __('View My Bookings') }}</a>
                        <button type="button" class="booking-modal-primary bk-btn1" id="bookingSubmittedClose"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9.5"/><path d="M8 12.5l2.8 2.8L16.5 9.5"/></svg>OK</button>
                    </div>
                </div>
            </div>
        </div>
    @endif


    <!-- HERO SECTION -->

    @guest
        {{-- Visitors who are not logged in get a welcome with the campus photo --}}
        <header class="gl-hero">
            <div class="gl-hero-inner">
                <p class="gl-eyebrow">UNIVERSITI PENDIDIKAN SULTAN IDRIS</p>

                <h1>Simplifying Facility Booking at UPSI.</h1>

                <p class="gl-hero-lead">
                    Your central platform to discover university facilities, check availability and manage bookings seamlessly.
                </p>

                <form class="gl-search" id="guestSearch" action="#facilities" role="search">
                    <label>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
                        <input type="search" id="guestSearchInput" aria-label="Search facilities" placeholder="Search rooms, courts, fields...">
                    </label>
                    <button type="submit" class="gl-btn">Find a facility</button>
                </form>

                <div class="gl-facts">
                    <span>{{ $facilities->count() }} {{ \Illuminate\Support\Str::plural('facility', $facilities->count()) }} to book</span>
                    <span aria-hidden="true">·</span>
                    <span>{{ count(\App\Enums\Campus::cases()) }} campuses: KSAJS and KSAS</span>
                    <span aria-hidden="true">·</span>
                    <a href="{{ route('facilities.walk-in') }}">Walk-in spaces need no booking →</a>
                </div>
            </div>
        </header>

        <section class="gl-steps-section" aria-labelledby="howTitle">
            <div class="section-heading">
                <h2 id="howTitle">How booking works</h2>
            </div>

            <ol class="gl-steps">
                <li>
                    <span class="gl-step-number">1</span>
                    <h3>Browse, no login</h3>
                    <p>See every facility, its photos, capacity and campus.</p>
                </li>
                <li>
                    <span class="gl-step-number">2</span>
                    <h3>Log in to book</h3>
                    <p>Use your UPSI student email, then pick a date and time.</p>
                </li>
                <li>
                    <span class="gl-step-number">3</span>
                    <h3>Get a decision in 24 hours</h3>
                    <p>Track it in My Bookings. We email you when it is approved or rejected.</p>
                </li>
            </ol>
        </section>
    @else
        <header class="hero">
            <img src="{{ asset('images/upsi-cemerlang.png') }}" alt="" class="hero-photo">
            <div class="hero-fade" aria-hidden="true"></div>

            <svg class="hero-curves" viewBox="0 0 1280 300" preserveAspectRatio="none" aria-hidden="true">
                <defs>
                    <linearGradient id="heroGold" x1="0" y1="0" x2="1" y2="0">
                        <stop offset="0" stop-color="#d9a42e"/>
                        <stop offset=".5" stop-color="#f7d982"/>
                        <stop offset="1" stop-color="#e2b13c"/>
                    </linearGradient>
                </defs>
                <path d="M0 0 L176 0 C 110 16 50 44 0 84 Z" fill="#0c2750"/>
                <path d="M0 84 C 50 44 110 16 176 0 L 214 0 C 130 22 60 56 0 110 Z" fill="url(#heroGold)"/>
                <path d="M500 300 C 840 299 1090 293 1280 282 L 1280 300 Z" fill="#0c2750"/>
                <path d="M500 300 C 840 299 1090 293 1280 282 L 1280 264 C 1090 280 840 294 430 300 Z" fill="url(#heroGold)"/>
            </svg>

            <div class="hero-content">
                <div class="hero-label">UNIVERSITI PENDIDIKAN SULTAN IDRIS</div>

                <h1>{{ __('Hi, :name!', ['name' => \Illuminate\Support\Str::before(auth()->user()->name, ' ')]) }}<br><span class="hero-gold">{{ __('What do you need today?') }}</span></h1>

                <div class="hero-rule" aria-hidden="true"></div>

                <p>{{ __('Discover university facilities, check their details and submit your booking request easily.') }}</p>
            </div>
        </header>
    @endguest

    <!-- SEARCH AND FILTERS -->

    <section class="section" id="facilities">

        <div class="section-heading">

            <h2>{{ __('Facilities to Book') }}</h2>

            <span class="count" id="facilityCount">
                {{ trans_choice(':count place|:count places', $facilities->count()) }}
            </span>

        </div>

        <p class="walkin-note">
            {!! __('Looking for a lounge, library or surau? They need no booking: find them under <a href=":url">Explore</a>.', ['url' => route('facilities.walk-in')]) !!}
        </p>

        <div class="filters" role="search">

            <label class="filter">
                {{ __('Search') }}
                <input type="search" id="facilitySearch" placeholder="{{ __('Search rooms, courts, fields...') }}">
            </label>

            <label class="filter">
                    {{ __('Type') }}
                    <select data-filter="type">
                        <option value="all">{{ __('All types') }}</option>
                        <option value="sports">{{ __('Sports') }}</option>
                        <option value="meeting">{{ __('Meeting') }}</option>
                        <option value="study">{{ __('Study') }}</option>
                        <option value="lab">{{ __('Lab') }}</option>
                    </select>
                </label>

            <label class="filter">
                {{ __('Campus') }}
                <select data-filter="campus">
                    <option value="all">{{ __('All campuses') }}</option>
                    @foreach (\App\Enums\Campus::cases() as $campus)
                        <option value="{{ $campus->value }}">{{ $campus->label() }}</option>
                    @endforeach
                </select>
            </label>

            <label class="filter">
                    {{ __('Indoor / Outdoor') }}
                    <select data-filter="setting">
                        <option value="all">{{ __('All') }}</option>
                        @foreach (\App\Enums\FacilitySetting::cases() as $setting)
                            <option value="{{ $setting->value }}">{{ $setting->label() }}</option>
                        @endforeach
                    </select>
                </label>

        </div>

    </section>

    <!-- FACILITY LIST -->

    <section class="section" style="padding-top: 20px;">

        {{-- Guests see the first 15 facilities, then "See more" shows the rest --}}
        <div class="facility-list" id="facilityList" @guest data-limit="15" @endguest>

            @forelse ($facilities as $facility)

                @include('partials.facility-card', ['facility' => $facility])

            @empty

                <div class="empty">

                    <div style="font-size: 40px; margin-bottom: 12px;">
                        <x-icon name="building" stroke-width="1.15" />
                    </div>

                    <strong>{{ __('No facilities yet') }}</strong>

                    <p style="margin-top: 8px;">
                        {{ __('Facilities added to the database will appear here.') }}
                    </p>

                </div>

            @endforelse

        </div>

        @guest
            <div class="see-more-wrap" id="seeMoreWrap" hidden>
                <button type="button" class="see-more" id="seeMore" aria-expanded="false" aria-controls="facilityList">
                    <span id="seeMoreLabel">See more facilities</span>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="6 9 12 15 18 9"/></svg>
                </button>
            </div>
        @endguest

        <div class="empty" id="noResults" style="display: none;">
            {{ __('No matching facilities found. Try another search or filter.') }}
        </div>

    </section>

    @guest
        <!-- WALK-IN SPACES TEASER -->

        <section class="gl-walkin" aria-labelledby="walkTitle">
            <div class="gl-walkin-text">
                <p class="gl-eyebrow">NO BOOKING NEEDED</p>
                <h2 id="walkTitle">Just need a place to study?</h2>
                <p>The library, lounges and surau are open to everyone. Check what is open now and walk in.</p>
                <a href="{{ route('facilities.walk-in') }}">Explore walk-in spaces →</a>
            </div>

            @if ($walkInPhotos->isNotEmpty())
                <div class="gl-walkin-photos">
                    @foreach ($walkInPhotos as $space)
                        <img src="{{ $space->image_url }}" alt="{{ $space->name }}" loading="lazy">
                    @endforeach
                </div>
            @endif
        </section>
    @endguest

    <!-- ABOUT -->

    <section class="about" id="about">

        <img src="{{ asset('images/upsi-logo.png') }}" alt="Universiti Pendidikan Sultan Idris" class="about-logo">

        <h2>{{ __('About BOOKIFY') }}</h2>

        <p>{{ __('BOOKIFY is a web-based facility booking system developed for Universiti Pendidikan Sultan Idris (UPSI). Students can explore available facilities, view facility information and submit booking requests through the system.') }}</p>

    </section>

    @guest
        <!-- REGISTER / LOG IN -->

        <section class="gl-cta">
            <div class="gl-cta-inner">
                <div>
                    <h2>Ready to book?</h2>
                    <p>Register once with your @siswa.upsi.edu.my email.</p>
                </div>

                <div class="gl-cta-actions">
                    <a href="{{ route('register') }}" class="solid">Register</a>
                    <a href="{{ route('login') }}" class="ghost">Log in</a>
                </div>
            </div>
        </section>

        <!-- "LOG IN TO BOOK" POP-UP -->

        <div class="booking-modal-backdrop bk-backdrop" id="loginToBookModal" role="dialog" aria-modal="true" aria-labelledby="loginToBookTitle" hidden>
            <div class="bk-frame">
                @include('partials.popup-decor')
                <button type="button" class="login-modal-close bk-close" data-close-login aria-label="Close">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg>
                </button>

                <div class="booking-modal login-modal bk-inner">
                    @include('partials.popup-icon', ['icon' => 'lock'])
                    <h2 id="loginToBookTitle" class="bk-title">Log in to book</h2>
                    <span class="bk-line" aria-hidden="true"></span>

                    <div class="bk-info">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 21V9l8-6 8 6v12"/><path d="M9 21v-7h6v7"/></svg>
                        <p>You are booking <strong id="loginToBookName"></strong>.</p>
                    </div>

                    <p class="bk-sub">Log in with your UPSI student account. You will go straight back to the booking form.</p>

                    <div class="login-modal-actions bk-btns is-stacked">
                        <a href="{{ route('login') }}" class="booking-modal-primary bk-btn1" id="loginToBookLink"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10 17l5-5-5-5M15 12H3M14 4h5a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2h-5"/></svg>Log in →</a>
                        <a href="{{ route('register') }}" class="booking-modal-secondary bk-btn2"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="9" cy="8" r="4"/><path d="M2 21a7 7 0 0 1 14 0M19 8v6M16 11h6"/></svg>New here? Register with your UPSI email</a>
                        <button type="button" class="login-modal-keep bk-link" data-close-login>Keep browsing</button>
                    </div>
                </div>
            </div>
        </div>
    @endguest

    <!-- FOOTER -->

    <footer>
        {{ __('BOOKIFY · Smart Web-Based Facility Booking System in UPSI') }}
    </footer>

</div>

<script>

    const searchInput = document.getElementById('facilitySearch');
    const filterSelects = [...document.querySelectorAll('[data-filter]')];
    const cards = [...document.querySelectorAll('.facility-card')];
    const countLabel = document.getElementById('facilityCount');
    const noResults = document.getElementById('noResults');
    const facilityList = document.getElementById('facilityList');
    const cardLimit = Number(facilityList?.dataset.limit || 0);
    const seeMoreWrap = document.getElementById('seeMoreWrap');
    const seeMoreButton = document.getElementById('seeMore');
    let showAllCards = false;


    // SEARCH AND DROPDOWN FILTERS

    function filterFacilities() {

        const query = searchInput.value.toLowerCase().trim();
        let matchCount = 0;

        cards.forEach(card => {

            const matches =
                card.dataset.name.includes(query) &&
                filterSelects.every(select => select.value === 'all' || card.dataset[select.dataset.filter] === select.value);

            if (matches) {
                matchCount++;
            }

            // Guests: only the first matches show until "See more" is pressed
            const withinLimit = !cardLimit || showAllCards || matchCount <= cardLimit;

            card.hidden = !(matches && withinLimit);

        });

        countLabel.textContent = (matchCount === 1 ? @json(__(':count place|:count places')).split('|')[0] : @json(__(':count place|:count places')).split('|')[1]).replace(':count', matchCount);
        noResults.style.display = cards.length > 0 && matchCount === 0 ? 'block' : 'none';

        if (seeMoreWrap) {
            const hiddenCount = matchCount - cardLimit;

            seeMoreWrap.hidden = hiddenCount <= 0;
            seeMoreButton.setAttribute('aria-expanded', String(showAllCards));
            document.getElementById('seeMoreLabel').textContent = showAllCards
                ? 'Show fewer'
                : 'See ' + hiddenCount + ' more ' + (hiddenCount === 1 ? 'facility' : 'facilities');
        }

    }

    // A new search or filter starts again from the first 15
    function onFilterChange() {
        showAllCards = false;
        filterFacilities();
    }

    searchInput.addEventListener('input', onFilterChange);
    filterSelects.forEach(select => select.addEventListener('change', onFilterChange));

    if (seeMoreButton) {
        seeMoreButton.addEventListener('click', () => {
            showAllCards = !showAllCards;
            filterFacilities();

            if (!showAllCards) {
                document.getElementById('facilities').scrollIntoView({
                    behavior: matchMedia('(prefers-reduced-motion: reduce)').matches ? 'auto' : 'smooth',
                });
            }
        });

    }

    // After Back, the browser puts the previous search and dropdown choices back: apply them again
    window.addEventListener('pageshow', filterFacilities);

    // Apply the 15-facility limit straight away, before photos load
    filterFacilities();


    // PHOTO SLIDESHOW: photos change every second while the mouse is over a card

    cards.filter(card => card.dataset.photos).forEach(card => {

        const photos = JSON.parse(card.dataset.photos);
        const image = card.querySelector('.photo');
        const dots = [...card.querySelectorAll('.slide-dots span')];
        let index = 0;
        let timer = null;

        // Load the other photos early so the change is smooth
        photos.slice(1).forEach(url => { new Image().src = url; });

        function show(next) {
            index = next;
            image.classList.add('fading');

            setTimeout(() => {
                image.src = photos[index];
                image.classList.remove('fading');
            }, 150);

            dots.forEach((dot, dotIndex) => dot.classList.toggle('active', dotIndex === index));
        }

        function start() {
            if (timer) {
                return;
            }

            show((index + 1) % photos.length);
            timer = setInterval(() => show((index + 1) % photos.length), 1000);
        }

        function stop() {
            clearInterval(timer);
            timer = null;

            if (index !== 0) {
                show(0);
            }
        }

        card.addEventListener('mouseenter', start);
        card.addEventListener('mouseleave', stop);
        card.addEventListener('focusin', start);
        card.addEventListener('focusout', stop);

    });


    // GUEST: the big search in the welcome section fills the facility search below

    const guestSearch = document.getElementById('guestSearch');

    if (guestSearch) {
        guestSearch.addEventListener('submit', event => {
            event.preventDefault();
            searchInput.value = document.getElementById('guestSearchInput').value;
            onFilterChange();
            document.getElementById('facilities').scrollIntoView({
                behavior: matchMedia('(prefers-reduced-motion: reduce)').matches ? 'auto' : 'smooth',
            });
        });
    }


    // GUEST: "Book" opens the "Log in to book" pop-up. Log in goes through the booking page,
    // so after logging in the student lands straight on that facility's booking form.

    const loginModal = document.getElementById('loginToBookModal');

    if (loginModal) {

        let lastBookButton = null;

        function closeLoginModal() {
            window.BookifyPopup.hide(loginModal, () => {
                loginModal.hidden = true;
            });

            if (lastBookButton) {
                lastBookButton.focus();
            }
        }

        document.querySelectorAll('[data-guest-book]').forEach(button => {
            button.addEventListener('click', () => {
                lastBookButton = button;
                document.getElementById('loginToBookName').textContent = button.dataset.facilityName;
                document.getElementById('loginToBookLink').href = button.dataset.guestBook;
                loginModal.hidden = false;
                window.BookifyPopup.play('info');
                document.getElementById('loginToBookLink').focus();
            });
        });

        loginModal.querySelectorAll('[data-close-login]').forEach(button => {
            button.addEventListener('click', closeLoginModal);
        });

        loginModal.addEventListener('click', event => {
            if (event.target === loginModal) {
                closeLoginModal();
            }
        });

        document.addEventListener('keydown', event => {
            if (event.key === 'Escape' && !loginModal.hidden) {
                closeLoginModal();
            }
        });

    }


    // BOOKING SUBMITTED POP-UP

    const bookingModal = document.getElementById('bookingSubmittedModal');

    if (bookingModal) {

        let bookingModalClosing = false;

        const closeBookingModal = () => {
            if (bookingModalClosing) {
                return;
            }

            bookingModalClosing = true;
            window.BookifyPopup.hide(bookingModal, () => bookingModal.remove());
        };

        window.BookifyPopup.play('success');


        document.getElementById('bookingSubmittedClose')
            .addEventListener('click', closeBookingModal);

        bookingModal.addEventListener('click', event => {
            if (event.target === bookingModal) {
                closeBookingModal();
            }
        });

        document.addEventListener('keydown', event => {
            if (event.key === 'Escape') {
                closeBookingModal();
            }
        });

    }


</script>

@include('partials.light-glass-fields')
</body>
</html>
