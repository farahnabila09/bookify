
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BOOKIFY | UPSI Facility Booking</title>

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
            background: linear-gradient(120deg, var(--primary-dark), var(--primary));
            color: white;
            padding: 55px 8% 60px;
        }

        .topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 28px;
        }

        .hero-label {
            display: inline-block;
            background: #ffffff20;
            border: 1px solid #ffffff45;
            padding: 7px 13px;
            border-radius: 30px;
            font-size: 12px;
            margin-bottom: 18px;
        }

        .hero h1 {
            font-family: 'Source Serif 4', serif;
            font-size: clamp(32px, 5vw, 48px);
            line-height: 1.15;
            max-width: 700px;
            margin-bottom: 15px;
        }

        .hero p {
            color: #dbe5f4;
            font-size: 15px;
            line-height: 1.7;
            max-width: 550px;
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
            min-height: 155px;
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

        .facility-description {
            color: var(--muted);
            font-size: 13px;
            line-height: 1.7;
            margin: 15px 0;
        }

        .facility-meta {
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
                padding: 40px 7% 65px;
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
    </style>
</head>

<body>
<div id="app">

    <!-- TOP NAVIGATION -->

    @include('partials.nav', ['active' => 'book'])

    @if (session('success'))
        <div style="background:#ecfdf3;color:#146c43;border-bottom:1px solid #c6f1d6;padding:14px 8%;font-weight:600;font-size:14px;">
            ✔ {{ session('success') }}
        </div>
    @endif

    @if (session('booking_submitted'))
        <div class="booking-modal-backdrop" id="bookingSubmittedModal" role="dialog" aria-modal="true" aria-labelledby="bookingSubmittedTitle">
            <div class="booking-modal">
                <div class="booking-modal-icon">✔</div>

                <h2 id="bookingSubmittedTitle">Booking Submitted Successfully!</h2>

                <p>
                    Your booking request has been received, but it is <strong>not confirmed until an admin approves it</strong>.
                    You will receive a decision in <strong>less than 24 hours</strong>@if (is_string(session('booking_submitted'))) – by <strong>{{ session('booking_submitted') }}</strong>@endif.
                    If no decision is made by then, the request expires. We will email you either way.
                </p>

                <div class="booking-modal-actions">
                    <a href="{{ route('bookings.index') }}" class="booking-modal-secondary">View My Bookings</a>
                    <button type="button" class="booking-modal-primary" id="bookingSubmittedClose">OK</button>
                </div>
            </div>
        </div>
    @endif


    <!-- HERO SECTION -->

    <header class="hero">

        <div class="topbar">
            <div class="hero-label">
                UNIVERSITI PENDIDIKAN SULTAN IDRIS
            </div>

            <div class="avatar">👋</div>
        </div>

        <h1>@auth Hi, {{ \Illuminate\Support\Str::before(auth()->user()->name, ' ') }}! @else Hi there! @endauth 👋<br>What do you need today?</h1>

        <p>
            Discover university facilities, check their details
            and submit your booking request easily.
        </p>

    </header>

    <!-- SEARCH AND FILTERS -->

    <section class="section" id="facilities">

        <div class="section-heading">

            <h2>Facilities to Book</h2>

            <span class="count" id="facilityCount">
                {{ $facilities->count() }} {{ \Illuminate\Support\Str::plural('place', $facilities->count()) }}
            </span>

        </div>

        <p class="walkin-note">
            Looking for a lounge, library or surau? They need no booking:
            find them under <a href="{{ route('facilities.walk-in') }}">Explore</a>.
        </p>

        <div class="filters" role="search">

            <label class="filter">
                Search
                <input type="search" id="facilitySearch" placeholder="Search rooms, courts, fields...">
            </label>

            <label class="filter">
                    Type
                    <select data-filter="type">
                        <option value="all">All types</option>
                        <option value="sports">Sports</option>
                        <option value="meeting">Meeting</option>
                        <option value="study">Study</option>
                        <option value="lab">Lab</option>
                    </select>
                </label>

            <label class="filter">
                Campus
                <select data-filter="campus">
                    <option value="all">All campuses</option>
                    @foreach (\App\Enums\Campus::cases() as $campus)
                        <option value="{{ $campus->value }}">{{ $campus->label() }}</option>
                    @endforeach
                </select>
            </label>

            <label class="filter">
                    Indoor / Outdoor
                    <select data-filter="setting">
                        <option value="all">All</option>
                        @foreach (\App\Enums\FacilitySetting::cases() as $setting)
                            <option value="{{ $setting->value }}">{{ $setting->label() }}</option>
                        @endforeach
                    </select>
                </label>

        </div>

    </section>

    <!-- FACILITY LIST -->

    <section class="section" style="padding-top: 20px;">

        <div class="facility-list" id="facilityList">

            @forelse ($facilities as $facility)

                @include('partials.facility-card', ['facility' => $facility])

            @empty

                <div class="empty">

                    <div style="font-size: 40px; margin-bottom: 12px;">
                        🏢
                    </div>

                    <strong>No facilities yet</strong>

                    <p style="margin-top: 8px;">
                        Facilities added to the database will appear here.
                    </p>

                </div>

            @endforelse

        </div>

        <div class="empty" id="noResults" style="display: none;">
            No matching facilities found. Try another search or filter.
        </div>

    </section>

    <!-- ABOUT -->

    <section class="about" id="about">

        <img src="{{ asset('images/upsi-logo.png') }}" alt="Universiti Pendidikan Sultan Idris" class="about-logo">

        <h2>About BOOKIFY</h2>

        <p>
            BOOKIFY is a web-based facility booking system
            developed for Universiti Pendidikan Sultan Idris (UPSI).
            Students can explore available facilities, view facility
            information and submit booking requests through the system.
        </p>

    </section>

    <!-- FOOTER -->

    <footer>
        BOOKIFY · Smart Web-Based Facility Booking System in UPSI
    </footer>

</div>

<script>

    const searchInput = document.getElementById('facilitySearch');
    const filterSelects = [...document.querySelectorAll('[data-filter]')];
    const cards = [...document.querySelectorAll('.facility-card')];
    const countLabel = document.getElementById('facilityCount');
    const noResults = document.getElementById('noResults');


    // SEARCH AND DROPDOWN FILTERS

    function filterFacilities() {

        const query = searchInput.value.toLowerCase().trim();
        let visibleCount = 0;

        cards.forEach(card => {

            const show =
                card.dataset.name.includes(query) &&
                filterSelects.every(select => select.value === 'all' || card.dataset[select.dataset.filter] === select.value);

            card.hidden = !show;

            if (show) {
                visibleCount++;
            }

        });

        countLabel.textContent = visibleCount + (visibleCount === 1 ? ' place' : ' places');
        noResults.style.display = cards.length > 0 && visibleCount === 0 ? 'block' : 'none';

    }

    searchInput.addEventListener('input', filterFacilities);
    filterSelects.forEach(select => select.addEventListener('change', filterFacilities));

    // After Back, the browser puts the previous search and dropdown choices back: apply them again
    window.addEventListener('pageshow', filterFacilities);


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


    // BOOKING SUBMITTED POP-UP

    const bookingModal = document.getElementById('bookingSubmittedModal');

    if (bookingModal) {

        const closeBookingModal = () => bookingModal.remove();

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

</body>
</html>
