{{--
    Shared top navigation for BOOKIFY.
    Usage: @include('partials.nav', ['active' => 'explore'])
    Active values: explore, walk-in, bookings, profile, admin, facilities, users
    Admin pages and Log out live in the Profile dropdown.
--}}
@php($active = $active ?? null)

<link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans:wght@400;500;600;700&family=Source+Serif+4:wght@700;800&display=swap" rel="stylesheet">

<style>
    /* Soft UPSI campus photo behind every page (same photo as the login page, but faded) */
    .site-bg {
        position: fixed;
        inset: 0;
        z-index: -1;
        background: url('{{ asset('images/upsi-gate.jpg') }}') center 40% / cover no-repeat;
        pointer-events: none;
    }

    .site-bg::after {
        content: '';
        position: absolute;
        inset: 0;
        background: linear-gradient(180deg,
            rgba(245, 248, 253, .70) 0%,
            rgba(245, 248, 253, .80) 45%,
            rgba(245, 248, 253, .88) 100%);
    }

    body { background-color: transparent !important; }
    html { background-color: #f5f8fd; }

    .site-nav {
        width: 100%;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 24px;
        padding: 18px 8%;
        background: #ffffff;
        border-bottom: 1px solid #e4e9f2;
        font-family: 'IBM Plex Sans', sans-serif;
    }

    .site-nav * { box-sizing: border-box; }

    .site-nav-brand {
        display: inline-flex;
        align-items: center;
        gap: 12px;
        color: #173f78;
        font-family: 'Source Serif 4', serif;
        font-size: 27px;
        font-weight: 800;
        letter-spacing: 1px;
        text-decoration: none;
    }

    .site-nav-brand span { color: #c62828; }

    .site-nav-logo {
        width: 42px;
        height: 42px;
        object-fit: contain;
        flex-shrink: 0;
    }

    .site-nav-brand small {
        display: block;
        color: #5f6d85;
        font-family: 'IBM Plex Sans', sans-serif;
        font-size: 10px;
        font-weight: 600;
        letter-spacing: .6px;
        text-transform: uppercase;
        margin-top: 2px;
    }

    .site-nav-links {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 6px 28px;
    }

    /* Plain text links; the open page is red */
    .site-nav-item {
        position: relative;
        display: inline-flex;
        align-items: center;
        min-height: 44px;
        color: #14223b;
        text-decoration: none;
        font-size: 15px;
        font-weight: 600;
        white-space: nowrap;
        transition: color .2s;
    }

    .site-nav-item:hover { color: #c8102e; }

    .site-nav-item.active { color: #c8102e; }

    .site-nav-item.active::after {
        content: '';
        position: absolute;
        left: 0;
        right: 0;
        bottom: 6px;
        height: 2px;
        border-radius: 2px;
        background: #c8102e;
    }

    .site-nav-item:focus-visible,
    .site-nav-profile:focus-visible,
    .site-nav-dropdown a:focus-visible,
    .site-nav-dropdown button:focus-visible {
        outline: 3px solid #f2c14e;
        outline-offset: 3px;
    }

    .site-nav-brand small { white-space: nowrap; }

    .site-nav-user {
        display: flex;
        align-items: center;
        gap: 14px;
    }

    .site-nav-menu { position: relative; }

    /* Rounded navy Profile button that opens the account menu */
    .site-nav-profile {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        min-height: 44px;
        padding: 4px 16px 4px 4px;
        border: 0;
        border-radius: 999px;
        background: #12306a;
        color: #ffffff;
        font: inherit;
        font-size: 15px;
        font-weight: 600;
        cursor: pointer;
        transition: background .2s;
    }

    .site-nav-profile:hover { background: #0b2150; }
    .site-nav-profile.active { box-shadow: 0 0 0 3px rgba(200, 16, 46, .35); }

    .site-nav-profile svg {
        width: 16px;
        height: 16px;
        transition: transform .2s;
    }

    .site-nav-profile[aria-expanded="true"] svg { transform: rotate(180deg); }

    .site-nav-avatar {
        width: 36px;
        height: 36px;
        flex-shrink: 0;
        border-radius: 50%;
        object-fit: cover;
        display: grid;
        place-items: center;
        background: #ffffff;
        color: #12306a;
        font-weight: 700;
        font-size: 15px;
    }

    .site-nav-dropdown {
        position: absolute;
        top: calc(100% + 10px);
        right: 0;
        z-index: 50;
        width: 240px;
        padding: 8px;
        border: 1px solid #e4e9f2;
        border-radius: 16px;
        background: #ffffff;
        box-shadow: 0 18px 40px rgba(18, 48, 106, .18);
    }

    .site-nav-dropdown[hidden] { display: none; }

    .site-nav-dropdown-head {
        padding: 10px 12px 12px;
        margin-bottom: 6px;
        border-bottom: 1px solid #e4e9f2;
        color: #14223b;
        font-size: 14px;
        font-weight: 700;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .site-nav-dropdown-head small {
        display: block;
        color: #5f6d85;
        font-size: 11px;
        font-weight: 600;
        letter-spacing: .5px;
        text-transform: uppercase;
    }

    .site-nav-dropdown a,
    .site-nav-dropdown button {
        display: flex;
        align-items: center;
        width: 100%;
        min-height: 44px;
        padding: 0 12px;
        border: 0;
        border-radius: 10px;
        background: transparent;
        color: #14223b;
        font: inherit;
        font-size: 14px;
        font-weight: 600;
        text-align: left;
        text-decoration: none;
        cursor: pointer;
    }

    .site-nav-dropdown a:hover,
    .site-nav-dropdown button:hover { background: #f4efe6; }

    .site-nav-dropdown a.active { color: #c8102e; }

    .site-nav-dropdown .site-nav-logout { color: #c8102e; }

    .site-nav-divider {
        height: 1px;
        margin: 6px 4px;
        background: #e4e9f2;
    }

    .site-nav-btn {
        display: inline-flex;
        align-items: center;
        min-height: 44px;
        border-radius: 999px;
        padding: 0 22px;
        font: inherit;
        font-size: 15px;
        font-weight: 600;
        text-decoration: none;
        white-space: nowrap;
        cursor: pointer;
    }

    .site-nav-btn.login {
        background: #12306a;
        color: #ffffff;
        border: 1px solid #12306a;
    }

    .site-nav-btn.login:hover { background: #0b2150; }

    .site-nav form { margin: 0; }

    @media (max-width: 1100px) {
        .site-nav { padding-left: 5%; padding-right: 5%; }
        .site-nav-links { gap: 4px 20px; }
    }

    @media (max-width: 860px) {
        .site-nav {
            padding: 14px 5%;
            flex-wrap: wrap;
            gap: 8px 14px;
        }

        .site-nav-links {
            order: 3;
            width: 100%;
            justify-content: flex-start;
            gap: 0 20px;
        }

        .site-nav-item { font-size: 14px; }
    }

    @media (max-width: 420px) {
        .site-nav-brand { font-size: 23px; }
        .site-nav-brand small { display: none; }
        .site-nav-profile .site-nav-profile-label { display: none; }
        .site-nav-links { gap: 0 16px; }
        .site-nav-item { font-size: 13px; }
    }

    @media (prefers-reduced-motion: reduce) {
        .site-nav-item,
        .site-nav-profile,
        .site-nav-profile svg { transition: none; }
    }
</style>

@auth
    @if (auth()->user()->prefersDarkMode())
        @include('partials.dark-mode')
    @endif
@endauth

<div class="site-bg" aria-hidden="true"></div>

<nav class="site-nav" aria-label="Main">
    <a href="{{ route('home') }}" class="site-nav-brand">
        <img src="{{ asset('images/upsi-crest.png') }}" alt="UPSI logo" class="site-nav-logo">
        <span style="color: inherit;">
            BOOK<span>IFY</span>
            <small>Universiti Pendidikan Sultan Idris</small>
        </span>
    </a>

    <div class="site-nav-links">
        <a @class(['site-nav-item', 'active' => $active === 'explore']) href="{{ route('home') }}" aria-current="{{ $active === 'explore' ? 'page' : 'false' }}">Explore</a>

        @auth
            <a @class(['site-nav-item', 'active' => $active === 'book']) href="{{ route('home') }}#facilities">Book a Facility</a>

            <a @class(['site-nav-item', 'active' => $active === 'walk-in']) href="{{ route('facilities.walk-in') }}" aria-current="{{ $active === 'walk-in' ? 'page' : 'false' }}">Walk-in Spaces</a>

            @unless (auth()->user()->role === 'admin')
                <a @class(['site-nav-item', 'active' => $active === 'bookings']) href="{{ route('bookings.index') }}" aria-current="{{ $active === 'bookings' ? 'page' : 'false' }}">My Bookings</a>
            @endunless
        @endauth
    </div>

    <div class="site-nav-user">
        @auth
            @php($isAdmin = auth()->user()->role === 'admin')

            <div class="site-nav-menu">
                <button type="button"
                        @class(['site-nav-profile', 'active' => in_array($active, ['profile', 'admin', 'facilities', 'users'], true)])
                        id="siteNavProfile"
                        aria-expanded="false"
                        aria-controls="siteNavDropdown">
                    @if (auth()->user()->avatar_url)
                        <img src="{{ auth()->user()->avatar_url }}" alt="" class="site-nav-avatar">
                    @else
                        <span class="site-nav-avatar" aria-hidden="true">{{ auth()->user()->initial() }}</span>
                    @endif
                    <span class="site-nav-profile-label">Profile</span>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="6 9 12 15 18 9"/></svg>
                </button>

                <div class="site-nav-dropdown" id="siteNavDropdown" hidden>
                    <div class="site-nav-dropdown-head">
                        {{ auth()->user()->name }}
                        <small>{{ $isAdmin ? 'Admin' : 'Student' }}</small>
                    </div>

                    <a @class(['active' => $active === 'profile']) href="{{ route('profile.edit') }}">My profile</a>

                    @if ($isAdmin)
                        <a @class(['active' => $active === 'admin']) href="{{ route('admin.bookings') }}">Admin Dashboard</a>
                        <a @class(['active' => $active === 'facilities']) href="{{ route('admin.facilities.index') }}">Manage Facilities</a>
                        <a @class(['active' => $active === 'users']) href="{{ route('admin.users.index') }}">Users</a>
                    @endif

                    <div class="site-nav-divider" aria-hidden="true"></div>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="site-nav-logout">Log out</button>
                    </form>
                </div>
            </div>
        @else
            <a href="{{ route('login') }}" class="site-nav-btn login">Log in</a>
        @endauth
    </div>
</nav>

@auth
    <script>
        (function () {
            const button = document.getElementById('siteNavProfile');
            const dropdown = document.getElementById('siteNavDropdown');

            function setOpen(open) {
                dropdown.hidden = !open;
                button.setAttribute('aria-expanded', String(open));
            }

            button.addEventListener('click', event => {
                event.stopPropagation();
                setOpen(dropdown.hidden);
            });

            document.addEventListener('click', event => {
                if (!dropdown.hidden && !dropdown.contains(event.target)) {
                    setOpen(false);
                }
            });

            document.addEventListener('keydown', event => {
                if (event.key === 'Escape' && !dropdown.hidden) {
                    setOpen(false);
                    button.focus();
                }
            });
        })();
    </script>
@endauth
