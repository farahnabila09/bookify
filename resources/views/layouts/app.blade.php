<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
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
            background: var(--bg);
            color: var(--ink);
            font-family: 'IBM Plex Sans', sans-serif;
            min-height: 100vh;
        }

        /* Page header band */
        .page-hero {
            background: linear-gradient(120deg, var(--primary-dark), var(--primary));
            color: #fff;
            padding: 42px 8% 70px;
        }

        .page-hero .label {
            display: inline-block;
            border: 1px solid rgba(255, 255, 255, .3);
            background: rgba(255, 255, 255, .08);
            border-radius: 999px;
            padding: 6px 14px;
            font-size: 12px;
            font-weight: 600;
            letter-spacing: .5px;
            text-transform: uppercase;
            margin-bottom: 16px;
        }

        .page-hero h1 {
            font-family: 'Source Serif 4', serif;
            font-size: 38px;
            margin-bottom: 8px;
        }

        .page-hero p { color: rgba(255, 255, 255, .8); line-height: 1.6; max-width: 620px; }

        .page {
            padding: 0 8% 60px;
            margin-top: -40px;
        }

        /* Page header with the UPSI photo under a blue layer (My Bookings, My Profile) */
        .page-hero.photo-hero {
            position: relative;
            isolation: isolate;
            overflow: hidden;
            padding: 48px 8% 118px;
            text-align: center;
            background: #0c2750;
        }

        .photo-hero-image {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center 60%;
        }

        .photo-hero::before {
            content: '';
            position: absolute;
            z-index: 1;
            inset: 0;
            background: linear-gradient(180deg, rgba(12, 39, 80, .55) 0%, rgba(12, 39, 80, .78) 55%, rgba(12, 39, 80, .95) 100%);
        }

        .photo-hero::after {
            content: '';
            position: absolute;
            z-index: 1;
            left: 0;
            right: 0;
            bottom: 0;
            height: 5px;
            background: linear-gradient(90deg, #d9a42e, #f7d982, #e2b13c);
        }

        .photo-hero-content {
            position: relative;
            z-index: 2;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .page-hero.photo-hero .label {
            background: transparent;
            border: 1.5px solid rgba(255, 255, 255, .7);
            font-weight: 700;
            letter-spacing: .6px;
            margin-bottom: 18px;
        }

        .page-hero.photo-hero h1 {
            font-size: 46px;
            line-height: 1.15;
            margin-bottom: 12px;
            text-shadow: 0 2px 12px rgba(0, 0, 0, .3);
            /* Thin black outline outside the letters, so white and gold stay full */
            -webkit-text-stroke: 2px #000;
            paint-order: stroke fill;
        }

        .photo-hero h1 span { color: var(--yellow); }

        .page-hero.photo-hero p {
            max-width: 520px;
            color: #e6edf8;
            font-size: 15px;
            text-shadow: 0 1px 8px rgba(0, 0, 0, .3);
            -webkit-text-stroke: 2px #000;
            paint-order: stroke fill;
        }

        .page-hero.photo-hero .label {
            -webkit-text-stroke: 2px #000;
            paint-order: stroke fill;
        }

        .photo-hero + .page { margin-top: -70px; position: relative; }


        .card {
            background: var(--white);
            border: 1px solid var(--line);
            border-radius: 16px;
            padding: 28px;
            box-shadow: 0 8px 30px rgba(20, 34, 59, .06);
        }

        .card h2 {
            font-family: 'Source Serif 4', serif;
            color: var(--primary);
            font-size: 22px;
            margin-bottom: 6px;
        }

        .card .hint { color: var(--muted); font-size: 14px; margin-bottom: 22px; line-height: 1.5; }

        .alert {
            padding: 13px 16px;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 20px;
            line-height: 1.5;
        }

        .alert.success { background: #ecfdf3; color: #146c43; border: 1px solid #c6f1d6; }
        .alert.error { background: #fff0f0; color: #b42318; border: 1px solid #fcd4d4; font-weight: 500; }

        .field { margin-bottom: 18px; }

        .field label { display: block; font-weight: 600; font-size: 14px; margin-bottom: 8px; }

        .field input {
            width: 100%;
            padding: 12px 14px;
            border: 1px solid #d7deea;
            border-radius: 10px;
            font: inherit;
            font-size: 15px;
            color: var(--ink);
            background: #fff;
        }

        .field input:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(23, 63, 120, .12);
        }

        .field input[readonly] { background: var(--bg); color: var(--muted); cursor: not-allowed; }
        .field input.invalid { border-color: #e5484d; }
        .field .note { color: var(--muted); font-size: 12px; margin-top: 6px; }
        .field .error { color: #b42318; font-size: 13px; margin-top: 6px; }

        .btn {
            display: inline-block;
            border: 0;
            border-radius: 10px;
            padding: 12px 22px;
            font: inherit;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            background: var(--primary);
            color: #fff;
            transition: background .2s;
        }

        .btn:hover { background: var(--primary-dark); }

        .btn.secondary { background: var(--white); color: var(--primary); border: 1px solid #d7deea; }
        .btn.secondary:hover { background: var(--bg); }
        .btn.danger { background: var(--red); }
        .btn.danger:hover { background: #9f1f1f; }
        .btn.small { padding: 7px 14px; font-size: 13px; border-radius: 8px; }

        .toolbar-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
            flex-wrap: wrap;
            margin-bottom: 18px;
        }

        .toolbar-row h2 { font-family: 'Source Serif 4', serif; color: var(--primary); font-size: 24px; }

        .search {
            padding: 10px 14px;
            border: 1px solid #d7deea;
            border-radius: 10px;
            font: inherit;
            font-size: 14px;
            min-width: 260px;
            background: #fff;
        }

        .search:focus { outline: none; border-color: var(--primary); box-shadow: 0 0 0 4px rgba(23, 63, 120, .12); }

        .table-wrap { overflow-x: auto; padding: 0; }

        table.data { width: 100%; border-collapse: collapse; font-size: 14px; }

        table.data th {
            text-align: left;
            color: var(--muted);
            font-size: 12px;
            font-weight: 700;
            letter-spacing: .5px;
            text-transform: uppercase;
            padding: 14px 18px;
            background: #f9fbfe;
            border-bottom: 1px solid var(--line);
            white-space: nowrap;
        }

        table.data td { padding: 14px 18px; border-bottom: 1px solid var(--line); vertical-align: middle; }
        table.data tr:last-child td { border-bottom: 0; }
        table.data tr:hover td { background: #fbfcfe; }
        table.data .num { text-align: right; font-variant-numeric: tabular-nums; }

        .pill {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 700;
        }

        .pill.yes { background: #e6f6ed; color: #146c43; }
        .pill.no { background: #fdecec; color: #b42318; }
        .pill.admin { background: #fff5d6; color: #8a6400; }
        .pill.student { background: #e8eef8; color: var(--primary); }

        .status {
            display: inline-block;
            padding: 5px 12px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 700;
            text-transform: capitalize;
        }

        .status.pending { background: #fff5d6; color: #8a6400; }
        .status.approved { background: #e6f6ed; color: #146c43; }
        .status.rejected { background: #fdecec; color: #b42318; }
        .status.expired { background: #eceef2; color: #4a5568; }
        .status.cancelled { background: #f1ecfa; color: #5b3d99; }

        @media (max-width: 767px) {
            .page-hero { padding: 32px 6% 64px; }
            .page-hero h1 { font-size: 30px; }
            .page { padding: 0 5% 40px; }
            .page-hero.photo-hero { padding: 36px 6% 100px; }
            .page-hero.photo-hero h1 { font-size: 32px; }
            .page-hero.photo-hero p { font-size: 14px; }
            .card { padding: 22px 18px; }
        }

        @yield('styles')
    </style>
    @include('partials.popup-theme')
</head>
<body>

@include('partials.nav', ['active' => $active ?? null])

@yield('content')

@yield('scripts')

</body>
</html>
