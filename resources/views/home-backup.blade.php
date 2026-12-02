
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BOOKIFY | UPSI Facility Booking</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f5f7fb;
            color: #172554;
        }

        nav {
            background: #102347;
            color: white;
            padding: 20px 8%;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            font-size: 25px;
            font-weight: bold;
            letter-spacing: 1px;
        }

        .logo span {
            color: #d6b783;
        }

        nav a {
            color: white;
            text-decoration: none;
            margin-left: 22px;
            font-size: 14px;
        }

        .hero {
            background: #102347;
            color: white;
            padding: 75px 8% 90px;
        }

        .hero h1 {
            font-size: 42px;
            max-width: 650px;
            line-height: 1.2;
            margin-bottom: 20px;
        }

        .hero p {
            color: #dbe4f4;
            line-height: 1.8;
            max-width: 560px;
            margin-bottom: 28px;
        }

        .btn {
            display: inline-block;
            background: #d6b783;
            color: #102347;
            padding: 14px 23px;
            border-radius: 6px;
            text-decoration: none;
            font-weight: bold;
        }

        .container {
            padding: 45px 8%;
        }

        .container h2 {
            margin-bottom: 12px;
            font-size: 27px;
        }

        .subtitle {
            color: #64748b;
            margin-bottom: 28px;
            line-height: 1.6;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 22px;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 5px 18px #1023470a;
        }

        .card .icon {
            font-size: 35px;
            margin-bottom: 18px;
        }

        .card h3 {
            margin-bottom: 12px;
        }

        .card p {
            color: #64748b;
            line-height: 1.7;
            font-size: 14px;
        }

        footer {
            text-align: center;
            background: #102347;
            color: #dbe4f4;
            padding: 24px;
            font-size: 13px;
        }

        @media (max-width: 700px) {
            nav {
                padding: 18px 5%;
                flex-wrap: wrap;
                gap: 15px;
            }

            nav a {
                margin-left: 0;
                margin-right: 12px;
            }

            .hero {
                padding: 55px 6%;
            }

            .hero h1 {
                font-size: 33px;
            }

            .container {
                padding: 35px 6%;
            }

            .cards {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

    <nav>
        <div class="logo">BOOK<span>IFY</span></div>

        <div>
            <a href="/">Home</a>
            <a href="#facilities">Facilities</a>
            <a href="#about">About</a>
            <a href="#login">Login</a>
        </div>
    </nav>

    <section class="hero">
        <h1>Book Your University Facilities Easily</h1>

        <p>
            Welcome to BOOKIFY, a proposed web-based facility
            booking system designed to help UPSI students and
            lecturers explore facilities and manage booking requests.
        </p>

        <a href="#facilities" class="btn">Explore Facilities →</a>
    </section>

    <section class="container" id="facilities">
        <h2>Explore Our Facilities</h2>

        <p class="subtitle">
            Find a suitable space for your academic activities
            and university programmes.
        </p>

        <div class="cards">
            <div class="card">
                <div class="icon">🏫</div>
                <h3>Lecture Rooms</h3>
                <p>
                    Spaces for academic activities, discussions
                    and learning sessions.
                </p>
            </div>

            <div class="card">
                <div class="icon">🎤</div>
                <h3>Seminar Rooms</h3>
                <p>
                    Spaces for seminars, workshops and
                    group presentations.
                </p>
            </div>

            <div class="card">
                <div class="icon">🏟️</div>
                <h3>Sports Facilities</h3>
                <p>
                    Spaces for sports activities and
                    student recreation.
                </p>
            </div>
        </div>
    </section>

    <section class="container" id="about">
        <h2>About BOOKIFY</h2>

        <p class="subtitle">
            BOOKIFY is a proposed final-year project that aims
            to simplify facility information access and booking
            requests through a centralized web platform.
            Facility availability and booking features will be
            developed as the project progresses.
        </p>
    </section>

    <footer>
        BOOKIFY | Smart Web-Based Facility Booking System in UPSI
    </footer>

</body>
</html>
