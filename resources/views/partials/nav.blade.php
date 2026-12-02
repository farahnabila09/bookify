{{--
    Shared top navigation for BOOKIFY.
    Usage: @include('partials.nav', ['active' => 'explore'])
    Active values: explore, bookings, profile, admin, facilities, users
--}}
@php($active = $active ?? null)

<link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans:wght@400;500;600;700&family=Source+Serif+4:wght@700;800&display=swap" rel="stylesheet">

<style>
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
        color: #173f78;
        font-family: 'Source Serif 4', serif;
        font-size: 27px;
        font-weight: 800;
        letter-spacing: 1px;
        text-decoration: none;
    }

    .site-nav-brand span { color: #c62828; }

    .site-nav-links {
        display: flex;
        align-items: center;
        gap: 32px;
    }

    .site-nav-item {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        color: #5f6d85;
        text-decoration: none;
        font-size: 14px;
        font-weight: 600;
        padding-bottom: 5px;
        border-bottom: 2px solid transparent;
        transition: color .2s, border-color .2s;
    }

    .site-nav-item:hover,
    .site-nav-item.active { color: #173f78; }

    .site-nav-item.active { border-bottom-color: #f5c542; }

    .site-nav-icon { font-size: 18px; }

    .site-nav-user {
        display: flex;
        align-items: center;
        gap: 14px;
    }

    .site-nav-name {
        color: #14223b;
        font-size: 14px;
        font-weight: 600;
        max-width: 160px;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .site-nav-name small {
        display: block;
        color: #5f6d85;
        font-size: 11px;
        font-weight: 600;
        letter-spacing: .5px;
        text-transform: uppercase;
    }

    .site-nav-btn {
        display: inline-block;
        border-radius: 8px;
        padding: 9px 18px;
        font: inherit;
        font-size: 14px;
        font-weight: 600;
        text-decoration: none;
        cursor: pointer;
        transition: background .2s, color .2s, border-color .2s;
    }

    .site-nav-btn.login {
        background: #173f78;
        color: #ffffff;
        border: 1px solid #173f78;
    }

    .site-nav-btn.login:hover { background: #0c2750; }

    .site-nav-btn.logout {
        background: #ffffff;
        color: #c62828;
        border: 1px solid #f3c4c4;
    }

    .site-nav-btn.logout:hover { background: #fff0f0; border-color: #c62828; }

    .site-nav form { margin: 0; }

    @media (max-width: 767px) {
        .site-nav {
            padding: 16px 5%;
            flex-wrap: wrap;
            gap: 14px;
        }

        .site-nav-links {
            order: 3;
            width: 100%;
            justify-content: center;
            gap: 22px;
        }

        .site-nav-item { font-size: 12px; }
        .site-nav-name { display: none; }
    }

    @media (max-width: 420px) {
        .site-nav-links { gap: 15px; }
        .site-nav-item { gap: 4px; font-size: 11px; }
        .site-nav-icon { font-size: 16px; }
    }
</style>

<nav class="site-nav">
    <a href="{{ route('home') }}" class="site-nav-brand">BOOK<span>IFY</span></a>

    <div class="site-nav-links">
        <a @class(['site-nav-item', 'active' => $active === 'explore']) href="{{ route('home') }}">
            <span class="site-nav-icon">⌂</span>
            <span>Explore</span>
        </a>

        @auth
            @if (auth()->user()->role === 'admin')
                <a @class(['site-nav-item', 'active' => $active === 'admin']) href="{{ route('admin.bookings') }}">
                    <span class="site-nav-icon">▦</span>
                    <span>Admin Dashboard</span>
                </a>

                <a @class(['site-nav-item', 'active' => $active === 'facilities']) href="{{ route('admin.facilities.index') }}">
                    <span class="site-nav-icon">🏛</span>
                    <span>Facilities</span>
                </a>

                <a @class(['site-nav-item', 'active' => $active === 'users']) href="{{ route('admin.users.index') }}">
                    <span class="site-nav-icon">👥</span>
                    <span>Users</span>
                </a>
            @else
                <a @class(['site-nav-item', 'active' => $active === 'bookings']) href="{{ route('bookings.index') }}">
                    <span class="site-nav-icon">▤</span>
                    <span>My Bookings</span>
                </a>
            @endif

            <a @class(['site-nav-item', 'active' => $active === 'profile']) href="{{ route('profile.edit') }}">
                <span class="site-nav-icon">☺</span>
                <span>Profile</span>
            </a>
        @endauth
    </div>

    <div class="site-nav-user">
        @auth
            <span class="site-nav-name">
                {{ auth()->user()->name }}
                <small>{{ auth()->user()->role === 'admin' ? 'Admin' : 'Student' }}</small>
            </span>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="site-nav-btn logout">Log out</button>
            </form>
        @else
            <a href="{{ route('login') }}" class="site-nav-btn login">Log in</a>
        @endauth
    </div>
</nav>
