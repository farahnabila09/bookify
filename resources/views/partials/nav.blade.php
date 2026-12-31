{{--
    Shared top navigation for BOOKIFY.
    Usage: @include('partials.nav', ['active' => 'book'])
    Active values: walk-in (Explore), book (Book a Facility), bookings, profile, admin, statistics, facilities, users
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
        width: 54px;
        height: 54px;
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
        gap: 11px;
        min-height: 52px;
        padding: 5px 20px 5px 5px;
        border: 0;
        border-radius: 999px;
        background: #12306a;
        color: #ffffff;
        font: inherit;
        font-size: 16px;
        font-weight: 600;
        cursor: pointer;
        transition: background .2s;
    }

    .site-nav-profile:hover { background: #0b2150; }
    .site-nav-profile.active { box-shadow: 0 0 0 3px rgba(200, 16, 46, .35); }

    .site-nav-profile svg {
        width: 18px;
        height: 18px;
        transition: transform .2s;
    }

    .site-nav-profile[aria-expanded="true"] svg { transform: rotate(180deg); }

    .site-nav-avatar {
        width: 42px;
        height: 42px;
        flex-shrink: 0;
        border-radius: 50%;
        object-fit: cover;
        display: grid;
        place-items: center;
        background: #ffffff;
        color: #12306a;
        font-weight: 700;
        font-size: 17px;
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

    /* Pending booking requests (admin only): pulsing red dot on the avatar, red count in the menu */
    .site-nav-avatar-wrap {
        position: relative;
        display: inline-grid;
        flex: none;
    }

    .site-nav-alert-dot {
        position: absolute;
        top: -1px;
        right: -1px;
        width: 12px;
        height: 12px;
        border-radius: 50%;
        background: #c8102e;
        border: 2px solid #ffffff;
        animation: siteNavPulse 3s ease-out infinite;
    }

    @keyframes siteNavPulse {
        0% { box-shadow: 0 0 0 0 rgba(200, 16, 46, .55); }
        70% { box-shadow: 0 0 0 10px rgba(200, 16, 46, 0); }
        100% { box-shadow: 0 0 0 0 rgba(200, 16, 46, 0); }
    }

    .site-nav-dropdown a.has-alert {
        justify-content: space-between;
        gap: 10px;
        background: rgba(200, 16, 46, .06);
    }

    .site-nav-count {
        display: inline-grid;
        place-items: center;
        min-width: 22px;
        height: 22px;
        padding: 0 6px;
        box-sizing: border-box;
        border-radius: 999px;
        background: #c8102e;
        color: #ffffff;
        font-size: 12px;
        font-weight: 700;
        line-height: 1;
    }

    .site-nav-alert-dot[hidden],
    .site-nav-count[hidden] { display: none; }

    .site-nav-sr {
        position: absolute;
        width: 1px;
        height: 1px;
        overflow: hidden;
        clip: rect(0 0 0 0);
        white-space: nowrap;
    }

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

    .site-nav-btn.register {
        background: transparent;
        color: #12306a;
        border: 1px solid #c9d4e6;
    }

    .site-nav-btn.register:hover { border-color: #12306a; }

    .site-nav-btn:focus-visible {
        outline: 3px solid #f2c14e;
        outline-offset: 3px;
    }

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
        .site-nav-logo { width: 44px; height: 44px; }
        .site-nav-brand small { display: none; }
        .site-nav-profile .site-nav-profile-label { display: none; }
        .site-nav-profile { min-height: 48px; padding-right: 14px; }
        .site-nav-avatar { width: 38px; height: 38px; }
        .site-nav-links { gap: 0 16px; }
        .site-nav-item { font-size: 13px; }
        .site-nav-user { gap: 8px; }
        .site-nav-btn { padding: 0 14px; font-size: 14px; }
    }

    @media (prefers-reduced-motion: reduce) {
        .site-nav-item,
        .site-nav-profile,
        .site-nav-profile svg { transition: none; }
        .site-nav-alert-dot { animation: none; }
    }

    /* Clear glass Profile button and account menu (same glass look as the page boxes) */
    html body .site-nav .site-nav-profile {
        background: linear-gradient(135deg, rgba(18, 48, 106, .16) 0%, rgba(18, 48, 106, .06) 100%);
        border: 1px solid rgba(18, 48, 106, .28);
        color: #12306a;
        -webkit-backdrop-filter: blur(18px) saturate(1.4);
        backdrop-filter: blur(18px) saturate(1.4);
        box-shadow: inset 0 1px 0 rgba(255, 255, 255, .9), 0 4px 14px rgba(12, 39, 80, .12);
    }

    html body .site-nav .site-nav-profile:hover { background: linear-gradient(135deg, rgba(18, 48, 106, .24) 0%, rgba(18, 48, 106, .1) 100%); }
    html body .site-nav .site-nav-profile.active { box-shadow: inset 0 1px 0 rgba(255, 255, 255, .9), 0 0 0 3px rgba(200, 16, 46, .3); }
    html body .site-nav .site-nav-profile .site-nav-avatar:not(img) { background: #12306a; color: #ffffff; }

    html body .site-nav .site-nav-dropdown {
        background: linear-gradient(135deg, rgba(248, 250, 254, .99) 0%, rgba(236, 242, 250, .985) 100%);
        border-color: rgba(18, 48, 106, .12);
        -webkit-backdrop-filter: blur(12px) saturate(1.2);
        backdrop-filter: blur(12px) saturate(1.2);
        box-shadow: 0 18px 40px rgba(18, 48, 106, .2), inset 0 1px 0 rgba(255, 255, 255, .9);
    }

    html body .site-nav .site-nav-dropdown a:hover,
    html body .site-nav .site-nav-dropdown button:hover { background: rgba(18, 48, 106, .08); }

    /*
     * Glass top bar over the campus photo: icons on the links, the open page as a
     * glass pill with a gold edge, and a slowly shining red-gold line underneath.
     */
    @keyframes siteNavShine { from { background-position: 0% 0; } to { background-position: 200% 0; } }

    html body nav.site-nav {
        position: relative;
        z-index: 40;
        background: rgba(255, 255, 255, .62);
        border-bottom: 1px solid rgba(255, 255, 255, .8);
        -webkit-backdrop-filter: blur(20px) saturate(1.4);
        backdrop-filter: blur(20px) saturate(1.4);
        box-shadow: 0 6px 22px rgba(12, 39, 80, .1);
    }

    html body nav.site-nav::after {
        content: "";
        position: absolute;
        left: 0;
        right: 0;
        bottom: -1px;
        height: 3px;
        background: linear-gradient(90deg, #c8102e, #d9a93a 25%, #f7d982 50%, #d9a93a 75%, #c8102e);
        background-size: 200% 100%;
        animation: siteNavShine 12s linear infinite;
        pointer-events: none;
    }

    html body .site-nav .site-nav-links { gap: 6px; }

    html body .site-nav .site-nav-item {
        gap: 8px;
        padding: 0 16px;
        border-radius: 999px;
        transition: background .2s, color .2s, box-shadow .2s;
    }

    html body .site-nav .site-nav-item::before {
        content: "";
        width: 17px;
        height: 17px;
        flex: none;
        background: currentColor;
        -webkit-mask: var(--site-nav-icon) center / contain no-repeat;
        mask: var(--site-nav-icon) center / contain no-repeat;
    }

    .site-nav-item[data-icon="explore"] { --site-nav-icon: url("data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='black' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'><circle cx='12' cy='12' r='9'/><path d='M15.5 8.5l-2 5-5 2 2-5z'/></svg>"); }
    .site-nav-item[data-icon="book"] { --site-nav-icon: url("data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='black' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'><rect x='4' y='4' width='16' height='17' rx='2'/><path d='M8 2v4M16 2v4M4 10h16M12 13v5M9.5 15.5h5'/></svg>"); }
    .site-nav-item[data-icon="bookings"] { --site-nav-icon: url("data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='black' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'><path d='M9 6h11M9 12h11M9 18h11M4.5 6h.01M4.5 12h.01M4.5 18h.01'/></svg>"); }

    html body .site-nav .site-nav-item:hover { color: #0c2750; background: rgba(23, 63, 120, .06); }

    html body .site-nav .site-nav-item.active {
        color: #0c2750;
        background: rgba(23, 63, 120, .08);
        box-shadow: inset 0 0 0 1px rgba(217, 169, 58, .75);
    }

    html body .site-nav .site-nav-item.active::after { display: none; }

    @media (max-width: 860px) {
        html body .site-nav .site-nav-links { gap: 4px; }
        html body .site-nav .site-nav-item { padding: 0 12px; }
    }

    @media (max-width: 420px) {
        html body .site-nav .site-nav-item { gap: 6px; padding: 0 9px; }
        html body .site-nav .site-nav-item::before { width: 15px; height: 15px; }
    }

    @media (prefers-reduced-motion: reduce) {
        html body nav.site-nav::after { animation: none; }
    }

    @if (auth()->check() && auth()->user()->prefersDarkMode())
        html body nav.site-nav {
            background: linear-gradient(135deg, rgba(255, 255, 255, .12) 0%, rgba(255, 255, 255, .04) 100%);
            border-bottom-color: rgba(255, 255, 255, .2);
            box-shadow: 0 6px 22px rgba(0, 0, 0, .35);
        }

        html body .site-nav .site-nav-item { color: #e8eef9; }
        html body .site-nav .site-nav-item:hover { color: #ffffff; background: rgba(255, 255, 255, .08); }

        html body .site-nav .site-nav-item.active {
            color: #f7d982;
            background: rgba(245, 197, 66, .14);
            box-shadow: inset 0 0 0 1px rgba(245, 197, 66, .45);
        }

        html body .site-nav .site-nav-profile {

            background: linear-gradient(135deg, rgba(255, 255, 255, .16) 0%, rgba(255, 255, 255, .06) 100%);
            border-color: rgba(255, 255, 255, .34);
            color: #ffffff;
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, .28), 0 4px 14px rgba(0, 0, 0, .25);
        }

        html body .site-nav .site-nav-profile:hover { background: linear-gradient(135deg, rgba(255, 255, 255, .24) 0%, rgba(255, 255, 255, .1) 100%); }
        html body .site-nav .site-nav-profile.active { box-shadow: inset 0 1px 0 rgba(255, 255, 255, .28), 0 0 0 3px rgba(255, 138, 155, .35); }
        html body .site-nav .site-nav-profile .site-nav-avatar:not(img) { background: #ffffff; color: #12306a; }

        html body .site-nav .site-nav-dropdown {
            background: linear-gradient(135deg, rgba(26, 37, 64, .985) 0%, rgba(15, 23, 44, .98) 100%);
            border-color: rgba(255, 255, 255, .16);
            -webkit-backdrop-filter: blur(12px) saturate(1.2);
            backdrop-filter: blur(12px) saturate(1.2);
            box-shadow: 0 18px 40px rgba(0, 0, 0, .45), inset 0 1px 0 rgba(255, 255, 255, .18);
        }

        html body .site-nav .site-nav-dropdown a:hover,
        html body .site-nav .site-nav-dropdown button:hover { background: rgba(255, 255, 255, .1); }

        html body .site-nav .site-nav-alert-dot { border-color: #1a2540; }
        html body .site-nav .site-nav-dropdown a.has-alert { background: rgba(200, 16, 46, .16); }
    @endif
</style>


@auth
    @if (auth()->user()->prefersDarkMode())
        @include('partials.dark-mode')
    @endif
@endauth

@include('partials.text-outline')

<div class="site-bg" aria-hidden="true"></div>

<nav class="site-nav" aria-label="Main">
    <a href="{{ route('home') }}" class="site-nav-brand">
        <img src="{{ asset('images/bookify-logo.png') }}" alt="BOOKIFY logo" class="site-nav-logo">
        <span style="color: inherit;">
            BOOK<span>IFY</span>
            <small>{{ __('Universiti Pendidikan Sultan Idris') }}</small>
        </span>
    </a>

    <div class="site-nav-links">
        {{-- Explore: browse campus spaces (no booking). Book a Facility: facilities that need a booking. Both are open to guests. --}}
        <a data-icon="explore" @class(['site-nav-item', 'active' => $active === 'walk-in']) href="{{ route('facilities.walk-in') }}" aria-current="{{ $active === 'walk-in' ? 'page' : 'false' }}">{{ __('Explore') }}</a>

        <a data-icon="book" @class(['site-nav-item', 'active' => $active === 'book']) href="{{ route('home') }}" aria-current="{{ $active === 'book' ? 'page' : 'false' }}">{{ __('Book a Facility') }}</a>

        @auth
            @unless (auth()->user()->role === 'admin')
                <a data-icon="bookings" @class(['site-nav-item', 'active' => $active === 'bookings']) href="{{ route('bookings.index') }}" aria-current="{{ $active === 'bookings' ? 'page' : 'false' }}">{{ __('My Bookings') }}</a>
            @endunless
        @endauth
    </div>

    <div class="site-nav-user">
        @auth
            @php($isAdmin = auth()->user()->role === 'admin')
            @php($pendingRequests = $isAdmin ? \App\Models\Booking::pending()->count() : 0)

            <div class="site-nav-menu">
                <button type="button"
                        @class(['site-nav-profile', 'active' => in_array($active, ['profile', 'admin', 'statistics', 'facilities', 'users'], true)])
                        id="siteNavProfile"
                        aria-expanded="false"
                        aria-controls="siteNavDropdown">
                    <span class="site-nav-avatar-wrap">
                        @if (auth()->user()->avatar_url)
                            <img src="{{ auth()->user()->avatar_url }}" alt="" class="site-nav-avatar">
                        @else
                            <span class="site-nav-avatar" aria-hidden="true">{{ auth()->user()->initial() }}</span>
                        @endif
                        @if ($isAdmin)
                            <span class="site-nav-alert-dot" id="siteNavPendingDot" aria-hidden="true" @if ($pendingRequests === 0) hidden @endif></span>
                        @endif
                    </span>
                    <span class="site-nav-profile-label">{{ __('Profile') }}</span>
                    @if ($isAdmin)
                        <span class="site-nav-sr" id="siteNavPendingText">{{ $pendingRequests > 0 ? ', '.$pendingRequests.' pending booking '.Str::plural('request', $pendingRequests) : '' }}</span>
                    @endif
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="6 9 12 15 18 9"/></svg>
                </button>

                <div class="site-nav-dropdown" id="siteNavDropdown" hidden>
                    <div class="site-nav-dropdown-head">
                        {{ auth()->user()->name }}
                        <small>{{ $isAdmin ? 'Admin' : __('Student') }}</small>
                    </div>

                    <a @class(['active' => $active === 'profile']) href="{{ route('profile.edit') }}">{{ __('My profile') }}</a>

                    @if ($isAdmin)
                        <a @class(['active' => $active === 'admin', 'has-alert' => $pendingRequests > 0]) href="{{ route('admin.bookings') }}" id="siteNavDashboardLink"
                           data-pending-url="{{ route('admin.pending-count') }}">
                            Admin Dashboard
                            <span class="site-nav-count" id="siteNavPendingCount" @if ($pendingRequests === 0) hidden @endif><span id="siteNavPendingNumber">{{ $pendingRequests > 9 ? '9+' : $pendingRequests }}</span><span class="site-nav-sr"> pending</span></span>
                        </a>
                        <a @class(['active' => $active === 'statistics']) href="{{ route('admin.statistics') }}">Statistics &amp; Users</a>
                        <a @class(['active' => $active === 'facilities']) href="{{ route('admin.facilities.index') }}">Manage Facilities</a>
                    @endif


                    <div class="site-nav-divider" aria-hidden="true"></div>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="site-nav-logout">{{ __('Log out') }}</button>
                    </form>
                </div>
            </div>
        @else
            <a href="{{ route('register') }}" class="site-nav-btn register">{{ __('Register') }}</a>
            <a href="{{ route('login') }}" class="site-nav-btn login">{{ __('Log in') }}</a>
        @endauth
    </div>
</nav>

<script>
    /*
     * Keep the scroll position when the user comes back with the browser's Back button
     * (or reloads). The browser restores it on its own only when it kept the page in memory;
     * otherwise the page is loaded again and its photos are not there yet, so it lands at the
     * wrong place or at the top. The position is saved per page and put back once everything
     * has loaded.
     */
    (function () {
        if (!('sessionStorage' in window) || !('scrollRestoration' in history)) {
            return;
        }

        const key = 'bookify-scroll:' + location.pathname + location.search;
        const navigation = performance.getEntriesByType('navigation')[0];
        const cameBack = navigation && (navigation.type === 'back_forward' || navigation.type === 'reload');

        history.scrollRestoration = 'manual';

        let saveTimer = null;

        function save() {
            try {
                sessionStorage.setItem(key, String(Math.round(window.scrollY)));
            } catch (error) {
                // Storage full or blocked: nothing to restore later.
            }
        }

        window.addEventListener('scroll', () => {
            clearTimeout(saveTimer);
            saveTimer = setTimeout(save, 150);
        }, { passive: true });

        window.addEventListener('pagehide', save);

        if (!cameBack || location.hash) {
            return;
        }

        const target = Number(sessionStorage.getItem(key) || 0);

        if (target <= 0) {
            return;
        }

        let userScrolled = false;
        const stopOnUserScroll = () => { userScrolled = true; };
        ['wheel', 'touchstart', 'keydown'].forEach(type => window.addEventListener(type, stopOnUserScroll, { once: true, passive: true }));

        function restore() {
            if (!userScrolled) {
                window.scrollTo({ top: target, behavior: 'instant' });
            }
        }

        restore();
        document.addEventListener('DOMContentLoaded', restore);
        window.addEventListener('load', () => {
            restore();
            // Late photos can still change the page height
            setTimeout(restore, 250);
        });
    })();
</script>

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

        @if (auth()->user()->role === 'admin')
        // Admin only: ask for the number of pending requests every 20 seconds and update the red dot and count
        (function () {
            const link = document.getElementById('siteNavDashboardLink');

            if (!link) {
                return;
            }

            const dot = document.getElementById('siteNavPendingDot');
            const count = document.getElementById('siteNavPendingCount');
            const number = document.getElementById('siteNavPendingNumber');
            const text = document.getElementById('siteNavPendingText');

            function render(pending) {
                const hasPending = pending > 0;
                dot.hidden = !hasPending;
                count.hidden = !hasPending;
                number.textContent = pending > 9 ? '9+' : String(pending);
                link.classList.toggle('has-alert', hasPending);
                text.textContent = hasPending ? ', ' + pending + ' pending booking ' + (pending === 1 ? 'request' : 'requests') : '';
            }

            async function check() {
                if (document.hidden) {
                    return;
                }

                try {
                    const response = await fetch(link.dataset.pendingUrl, {
                        headers: { Accept: 'application/json' },
                        credentials: 'same-origin',
                    });

                    if (response.ok) {
                        const data = await response.json();
                        render(Number(data.count) || 0);
                    }
                } catch (error) {
                    // Offline or the server is busy: keep the last number and try again next time
                }
            }

            setInterval(check, 20000);

            document.addEventListener('visibilitychange', () => {
                if (!document.hidden) {
                    check();
                }
            });
        })();
        @endif

    </script>

@endauth
