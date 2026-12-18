<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') | BOOKIFY</title>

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

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'IBM Plex Sans', sans-serif;
            background: var(--bg);
            color: var(--ink);
            min-height: 100vh;
        }

        /* ---------- Page layout ---------- */
        .layout {
            position: relative;
            overflow: hidden;
            display: grid;
            grid-template-columns: 1.05fr 1fr;
            min-height: 100vh;
        }

        /* UPSI photo covering the whole page, with a slow zoom */
        .bg-photo {
            position: absolute;
            inset: -4%;
            background: url('{{ asset('images/upsi-gate.jpg') }}') center 40% / cover no-repeat;
            animation: kenburns 24s ease-in-out infinite alternate;
            z-index: 0;
        }

        /* One continuous gradient: navy on the left, melting into the light form side */
        .bg-shade {
            position: absolute;
            inset: 0;
            z-index: 0;
            background:
                linear-gradient(90deg,
                    rgba(12, 39, 80, .90) 0%,
                    rgba(12, 39, 80, .70) 30%,
                    rgba(23, 63, 120, .40) 46%,
                    rgba(245, 248, 253, .55) 58%,
                    rgba(245, 248, 253, .90) 70%,
                    rgba(245, 248, 253, .97) 100%),
                linear-gradient(180deg, rgba(12, 39, 80, .25) 0%, transparent 30%, transparent 65%, rgba(12, 39, 80, .35) 100%);
        }

        /* UPSI red-yellow line that sweeps in along the bottom */
        .accent {
            position: absolute;
            left: 0;
            bottom: 0;
            height: 5px;
            width: 100%;
            z-index: 2;
            background: linear-gradient(90deg, var(--red), var(--yellow));
            transform-origin: left;
            animation: sweep 1.2s .3s cubic-bezier(.2, .8, .2, 1) both;
        }

        /* ---------- Left: brand ---------- */
        .brand {
            position: relative;
            z-index: 1;
            color: #fff;
            padding: 48px 7%;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .logo {
            font-family: 'Source Serif 4', serif;
            font-size: 30px;
            font-weight: 800;
            color: #fff;
            text-decoration: none;
            letter-spacing: .5px;
        }

        .logo span { color: var(--yellow); }

        .logo {
            display: inline-flex;
            align-items: center;
            gap: 14px;
        }

        .logo-crest {
            width: 54px;
            height: 54px;
            padding: 4px;
            border-radius: 50%;
            background: #fff;
            object-fit: contain;
            box-shadow: 0 4px 14px rgba(12, 39, 80, .35);
        }

        .badge-campus {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(255, 255, 255, .12);
            border: 1px solid rgba(255, 255, 255, .25);
            backdrop-filter: blur(6px);
            padding: 6px 12px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 600;
            letter-spacing: .5px;
            text-transform: uppercase;
            margin-bottom: 18px;
        }

        .badge-campus .dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: var(--yellow);
            animation: pulse 2s infinite;
        }

        .brand h2 {
            font-family: 'Source Serif 4', serif;
            font-size: clamp(30px, 3.4vw, 44px);
            line-height: 1.15;
            margin-bottom: 16px;
            max-width: 480px;
        }

        .brand h2 em { font-style: normal; color: var(--yellow); }

        .brand .lead {
            color: rgba(255, 255, 255, .85);
            line-height: 1.7;
            max-width: 440px;
            margin-bottom: 32px;
        }

        .features { list-style: none; display: grid; gap: 14px; max-width: 440px; }

        .features li {
            display: flex;
            gap: 14px;
            align-items: flex-start;
            background: rgba(12, 39, 80, .45);
            border: 1px solid rgba(255, 255, 255, .16);
            backdrop-filter: blur(8px);
            border-radius: 12px;
            padding: 14px 16px;
            transition: transform .25s, background .25s;
        }

        .features li:hover { transform: translateX(6px); background: rgba(12, 39, 80, .65); }

        .features .icon {
            flex: none;
            width: 36px;
            height: 36px;
            border-radius: 10px;
            background: rgba(245, 197, 66, .16);
            display: grid;
            place-items: center;
            font-size: 18px;
        }

        .features strong { display: block; margin-bottom: 2px; }
        .features small { color: rgba(255, 255, 255, .75); font-size: 13px; }

        .brand footer { color: rgba(255, 255, 255, .6); font-size: 13px; }

        /* ---------- Right: form ---------- */
        .panel {
            position: relative;
            z-index: 1;
            display: flex;
            flex-direction: column;
            padding: 32px 7%;
        }


        .form-wrap {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 0;
        }

        .card {
            width: 100%;
            max-width: 440px;
            background: rgba(255, 255, 255, .78);
            backdrop-filter: blur(14px) saturate(1.2);
            -webkit-backdrop-filter: blur(14px) saturate(1.2);
            border: 1px solid rgba(255, 255, 255, .9);
            border-radius: 20px;
            padding: 38px 36px;
            box-shadow: 0 20px 50px rgba(12, 39, 80, .14), 0 2px 6px rgba(12, 39, 80, .06);
            animation: fadeUp .6s cubic-bezier(.2, .8, .2, 1) both;
        }

        .eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: #fff5d6;
            color: #8a6400;
            font-weight: 600;
            font-size: 12px;
            letter-spacing: .6px;
            text-transform: uppercase;
            padding: 6px 12px;
            border-radius: 999px;
            margin-bottom: 18px;
        }

        h1 {
            font-family: 'Source Serif 4', serif;
            font-size: 34px;
            color: var(--primary);
            margin-bottom: 8px;
        }

        .subtitle { color: var(--muted); line-height: 1.6; margin-bottom: 28px; }

        .alert {
            padding: 12px 14px;
            border-radius: 10px;
            font-size: 14px;
            margin-bottom: 20px;
            line-height: 1.5;
        }

        .alert.error { background: #fff0f0; color: #b42318; border: 1px solid #fcd4d4; }
        .alert.success { background: #ecfdf3; color: #146c43; border: 1px solid #c6f1d6; }

        .field { margin-bottom: 18px; }

        .field-head {
            display: flex;
            justify-content: space-between;
            align-items: baseline;
            margin-bottom: 8px;
        }

        label { font-weight: 600; font-size: 14px; }

        .link { color: var(--primary); font-weight: 600; font-size: 14px; text-decoration: none; }
        .link:hover { text-decoration: underline; }

        .input { position: relative; display: flex; align-items: center; }

        .input .lead-icon {
            position: absolute;
            left: 14px;
            color: #8b97ab;
            font-size: 16px;
            pointer-events: none;
        }

        .input input {
            width: 100%;
            padding: 13px 14px 13px 42px;
            border: 1px solid #d7deea;
            border-radius: 10px;
            font: inherit;
            font-size: 15px;
            background: #fff;
            color: var(--ink);
            transition: border-color .15s, box-shadow .15s;
        }

        .input input:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(23, 63, 120, .12);
        }

        .input input[readonly] { background: var(--bg); color: var(--muted); }
        .input input.invalid { border-color: #e5484d; }

        .toggle-pw {
            position: absolute;
            right: 8px;
            background: transparent;
            border: 0;
            color: var(--muted);
            font: inherit;
            font-size: 13px;
            font-weight: 600;
            padding: 6px 8px;
            border-radius: 6px;
            cursor: pointer;
        }

        .toggle-pw:hover { background: var(--bg); color: var(--primary); }

        .field-error { color: #b42318; font-size: 13px; margin-top: 6px; }

        .row { display: flex; justify-content: space-between; align-items: center; margin: 4px 0 24px; }

        .check { display: flex; gap: 8px; align-items: center; font-size: 14px; color: var(--muted); cursor: pointer; font-weight: 500; }
        .check input { width: 16px; height: 16px; accent-color: var(--primary); }

        .btn {
            position: relative;
            overflow: hidden;
            width: 100%;
            border: 0;
            border-radius: 10px;
            padding: 14px;
            font: inherit;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            background: var(--primary);
            color: #fff;
            transition: background .15s, transform .05s;
        }

        .btn:hover { background: var(--primary-dark); }
        .btn:active { transform: translateY(1px); }

        /* Shine on hover */
        .btn::after {
            content: "";
            position: absolute;
            top: 0;
            left: -60%;
            width: 40%;
            height: 100%;
            background: linear-gradient(120deg, transparent, rgba(255, 255, 255, .35), transparent);
            transform: skewX(-20deg);
            transition: left .6s;
        }

        .btn:hover::after { left: 130%; }

        .help { text-align: center; font-size: 13px; color: var(--muted); margin-top: 24px; line-height: 1.6; }

        /* ---------- Animations ---------- */
        @keyframes kenburns {
            from { transform: scale(1) translate(0, 0); }
            to { transform: scale(1.12) translate(-2%, -1.5%); }
        }

        @keyframes sweep { from { transform: scaleX(0); } to { transform: scaleX(1); } }

        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(18px); }
            to { opacity: 1; transform: none; }
        }

        @keyframes pulse {
            0% { box-shadow: 0 0 0 0 rgba(245, 197, 66, .7); }
            70% { box-shadow: 0 0 0 10px rgba(245, 197, 66, 0); }
            100% { box-shadow: 0 0 0 0 rgba(245, 197, 66, 0); }
        }

        .anim { animation: fadeUp .8s cubic-bezier(.2, .8, .2, 1) both; }
        .d1 { animation-delay: .15s; }
        .d2 { animation-delay: .3s; }
        .d3 { animation-delay: .45s; }
        .d4 { animation-delay: .6s; }
        .d5 { animation-delay: .75s; }
        .d6 { animation-delay: .9s; }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { animation: none !important; transition: none !important; }
        }

        /* ---------- Mobile ---------- */
        @media (max-width: 900px) {
            .layout { grid-template-columns: minmax(0, 1fr); }
            .brand { padding: 28px 6%; min-height: 230px; }
            .brand .hide-mobile { display: none; }
            .brand h2 { font-size: 26px; margin-top: 18px; margin-bottom: 0; }
            .bg-photo { inset: 0 0 auto 0; height: 340px; }
            .bg-shade {
                background: linear-gradient(180deg,
                    rgba(12, 39, 80, .70) 0%,
                    rgba(12, 39, 80, .55) 140px,
                    rgba(245, 248, 253, .6) 260px,
                    var(--bg) 340px);
            }
            .accent { display: none; }
            .panel { padding: 24px 6% 40px; }
            .form-wrap { padding: 28px 0; align-items: flex-start; }
            .card { padding: 28px 22px; }
        }
    </style>
</head>
<body>

<div class="layout">
    <div class="bg-photo"></div>
    <div class="bg-shade"></div>
    <div class="accent"></div>

    <aside class="brand">
        <a href="{{ route('login') }}" class="logo anim">
            <img src="{{ asset('images/upsi-crest.png') }}" alt="UPSI logo" class="logo-crest">
            <span style="color: #fff;">BOOK<span>IFY</span></span>
        </a>

        <div>
            <span class="badge-campus anim d1"><span class="dot"></span> Universiti Pendidikan Sultan Idris</span>
            <h2 class="anim d2">Book UPSI facilities <em>in minutes</em>, not days.</h2>
            <p class="lead hide-mobile anim d3">Seminar rooms, lecture halls and sports courts, all in one place. Check availability, request a slot and track approval online.</p>

            <ul class="features hide-mobile">
                <li class="anim d4">
                    <div class="icon">🏛️</div>
                    <div><strong>Explore facilities</strong><small>Capacity, location and availability at a glance.</small></div>
                </li>
                <li class="anim d5">
                    <div class="icon">📅</div>
                    <div><strong>No double bookings</strong><small>Time slots are checked automatically.</small></div>
                </li>
                <li class="anim d6">
                    <div class="icon">✅</div>
                    <div><strong>Track your status</strong><small>See when your request is approved or rejected.</small></div>
                </li>
            </ul>
        </div>

        <footer class="hide-mobile anim d6">© {{ date('Y') }} BOOKIFY · Universiti Pendidikan Sultan Idris</footer>
    </aside>

    <main class="panel">
        <div class="form-wrap">
            <section class="card">
                @yield('content')
            </section>
        </div>
    </main>
</div>

<script>
    // Show / hide password buttons
    document.querySelectorAll('[data-toggle-password]').forEach(function (button) {
        button.addEventListener('click', function () {
            const input = document.getElementById(button.dataset.togglePassword);
            const hidden = input.type === 'password';
            input.type = hidden ? 'text' : 'password';
            button.textContent = hidden ? 'Hide' : 'Show';
        });
    });
</script>
</body>
</html>
