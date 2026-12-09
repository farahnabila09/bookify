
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
            background: var(--bg);
        }










        /* HERO */

        .hero {
            background: linear-gradient(120deg, var(--primary-dark), var(--primary));
            color: white;
            padding: 65px 8% 85px;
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

        /* SEARCH */

        .search-wrap {
            width: 84%;
            max-width: 850px;
            margin: -30px auto 0;
            position: relative;
        }

        .search-box {
            display: flex;
            align-items: center;
            gap: 13px;
            background: white;
            padding: 17px 20px;
            border: 1px solid var(--line);
            border-radius: 12px;
            box-shadow: 0 8px 25px #14223b12;
        }

        .search-box span {
            font-size: 20px;
        }

        .search-box input {
            width: 100%;
            border: none;
            outline: none;
            background: transparent;
            color: var(--ink);
            font: inherit;
            font-size: 14px;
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

        /* CATEGORY FILTER */

        .categories {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            padding-bottom: 8px;
        }

        .category {
            border: 1px solid var(--line);
            border-radius: 30px;
            padding: 10px 17px;
            background: white;
            color: var(--muted);
            font-family: inherit;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: 0.2s;
        }

        .category:hover {
            border-color: var(--primary);
            color: var(--primary);
        }

        .category.active {
            background: var(--primary);
            color: white;
            border-color: var(--primary);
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



            .hero {
                padding: 40px 7% 65px;
            }

            .hero h1 {
                font-size: 34px;
            }

            .search-wrap {
                width: 88%;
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

    @include('partials.nav', ['active' => 'explore'])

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
                    Your booking request has been received and is now <strong>being reviewed</strong>.
                    You will receive a decision in <strong>less than 24 hours</strong>, and we will email you once it is approved or rejected.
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

    <!-- SEARCH -->

    <div class="search-wrap">

        <div class="search-box">
            <span>🔎</span>

            <input
                type="search"
                id="facilitySearch"
                placeholder="Search rooms, halls, sports..."
            >
        </div>

    </div>

    <!-- FACILITY HEADING AND FILTERS -->

    <section class="section">

        <div class="section-heading">

            <h2>Explore Facilities</h2>

            <span class="count" id="facilityCount">
                {{ $facilities->count() }} places
            </span>

        </div>

        <div class="categories" id="categoryFilters">

            <button class="category active" data-category="all">
                All Facilities
            </button>

            <button class="category" data-category="study">
                📚 Study
            </button>

            <button class="category" data-category="meeting">
                🤝 Meeting
            </button>

            <button class="category" data-category="lab">
                🧪 Lab
            </button>

            <button class="category" data-category="sports">
                ⚽ Sports
            </button>

        </div>

    </section>

    <!-- FACILITY LIST -->

    <section class="section" style="padding-top: 20px;">

        <div class="facility-list" id="facilityList">

            @forelse ($facilities as $facility)

                @php
                    $category = strtolower($facility->category);

                    if (str_contains($category, 'sport')) {
                        $filterCategory = 'sports';
                        $emoji = '⚽';
                        $displayCategory = 'Sports';

                    } elseif (str_contains($category, 'seminar')) {
                        $filterCategory = 'meeting';
                        $emoji = '🗣️';
                        $displayCategory = 'Meeting';

                    } elseif (str_contains($category, 'lab')) {
                        $filterCategory = 'lab';
                        $emoji = '🧪';
                        $displayCategory = 'Lab';

                    } else {
                        $filterCategory = 'study';
                        $emoji = '📚';
                        $displayCategory = 'Study';
                    }
                @endphp

                <article
                    class="facility-card"
                    data-name="{{ strtolower($facility->name) }}"
                    data-category="{{ $filterCategory }}"
                >

                    <div class="facility-art">

                        @if ($facility->image_url)
                            <img class="photo" src="{{ $facility->image_url }}" alt="{{ $facility->name }}" loading="lazy">
                        @else
                            <span class="emoji">{{ $emoji }}</span>
                        @endif

                        @if ($facility->is_available)
                            <span class="status">
                                ● Listed as available
                            </span>
                        @else
                            <span class="status unavailable">
                                ● Unavailable
                            </span>
                        @endif

                    </div>

                    <div class="facility-body">

                        <div class="facility-top">

                            <div>
                                <h3>{{ $facility->name }}</h3>

                                <span class="category-label">
                                    {{ $displayCategory }}
                                </span>
                            </div>

                            <span class="heart">♡</span>

                        </div>

                        <p class="facility-description">
                            {{ $facility->description ?: 'Facility information will be updated soon.' }}
                        </p>

                        <div class="facility-meta">

                            <span>
                                📍 {{ $facility->location }}
                            </span>

                            @if ($facility->capacity)
                                <span>
                                    👥 Up to {{ $facility->capacity }} people
                                </span>
                            @endif

                        </div>

                        <div class="facility-footer">

                            <span class="availability {{ $facility->is_available ? '' : 'unavailable' }}">
                                {{ $facility->is_available ? 'Listed as available' : 'Currently unavailable' }}
                            </span>

                            <a
                                href="{{ route('facilities.show', $facility) }}"
                                class="view-btn"
                            >
                                View Details →
                            </a>

                        </div>

                    </div>

                </article>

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
            No matching facilities found. Try another search.
        </div>

    </section>

    <!-- ABOUT -->

    <section class="about" id="about">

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

    const cards = [
        ...document.querySelectorAll('.facility-card')
    ];

    const categoryButtons = [
        ...document.querySelectorAll('.category')
    ];

    const countLabel = document.getElementById('facilityCount');

    const noResults = document.getElementById('noResults');

    let selectedCategory = 'all';


    // SEARCH AND CATEGORY FILTER

    function filterFacilities() {

        const query = searchInput.value.toLowerCase().trim();

        let visibleCount = 0;

        cards.forEach(card => {

            const matchesName =
                card.dataset.name.includes(query);

            const matchesCategory =
                selectedCategory === 'all' ||
                card.dataset.category === selectedCategory;

            const show =
                matchesName && matchesCategory;

            card.style.display = show ? '' : 'none';

            if (show) {
                visibleCount++;
            }

        });

        countLabel.textContent =
            visibleCount +
            (visibleCount === 1 ? ' place' : ' places');

        noResults.style.display =
            cards.length > 0 && visibleCount === 0
                ? 'block'
                : 'none';

    }


    searchInput.addEventListener('input', filterFacilities);


    categoryButtons.forEach(button => {

        button.addEventListener('click', () => {

            selectedCategory = button.dataset.category;

            categoryButtons.forEach(item => {

                item.classList.toggle(
                    'active',
                    item === button
                );

            });

            filterFacilities();

        });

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


    // PROFILE PLACEHOLDER


</script>

</body>
</html>
