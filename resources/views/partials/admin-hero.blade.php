{{--
    Blue header band for the admin pages: gold curves and a gold second line under the title.

    @param string $label    Small pill text, e.g. "Admin · Users"
    @param string $title    Page title (h1)
    @param string $gold     Short gold line under the title
    @param string $text     Description under the gold rule
--}}
@php
    $adminHeroDark = auth()->check() && auth()->user()->prefersDarkMode();
@endphp

<style>
    html body .page-hero.admin-hero {
        position: relative;
        overflow: hidden;
        background: {{ $adminHeroDark ? '#0a1736' : '#0c2750' }};
        border-bottom: none;
        padding: 42px 8% 84px;
    }

    .admin-hero-curves {
        position: absolute;
        inset: 0;
        width: 100%;
        height: 100%;
        pointer-events: none;
    }

    .admin-hero-curves .admin-hero-navy { fill: {{ $adminHeroDark ? '#0a1736' : '#0c2750' }}; }

    .admin-hero-text { position: relative; max-width: 620px; }

    html body .page-hero.admin-hero .label {
        background: rgba(12, 39, 80, .35);
        border: 1.5px solid rgba(255, 255, 255, .7);
        color: #ffffff;
        font-weight: 700;
    }

    html body .page-hero.admin-hero h1 {
        color: #ffffff;
        line-height: 1.12;
        margin-bottom: 0;
        text-shadow: 0 2px 12px rgba(0, 0, 0, .3);
    }

    .admin-hero-gold {
        display: block;
        margin-top: 6px;
        color: #f5c542;
        font-size: 24px;
    }

    .admin-hero-rule {
        width: 56px;
        height: 4px;
        border-radius: 4px;
        background: #f5c542;
        margin: 16px 0 14px;
    }

    html body .page-hero.admin-hero p { color: #e6edf8; }

    @media (max-width: 767px) {
        html body .page-hero.admin-hero { padding: 32px 6% 72px; }
        .admin-hero-gold { font-size: 19px; }
    }
</style>

<header class="page-hero admin-hero">
    <svg class="admin-hero-curves" viewBox="0 0 1280 300" preserveAspectRatio="none" aria-hidden="true">
        <defs>
            <linearGradient id="adminHeroGold" x1="0" y1="0" x2="1" y2="0">
                <stop offset="0" stop-color="#d9a42e"/>
                <stop offset=".5" stop-color="#f7d982"/>
                <stop offset="1" stop-color="#e2b13c"/>
            </linearGradient>
        </defs>
        <path class="admin-hero-navy" d="M0 0 L176 0 C 110 16 50 44 0 84 Z"/>
        <path d="M0 84 C 50 44 110 16 176 0 L 214 0 C 130 22 60 56 0 110 Z" fill="url(#adminHeroGold)"/>
        <path class="admin-hero-navy" d="M500 300 C 840 299 1090 293 1280 282 L 1280 300 Z"/>
        <path d="M500 300 C 840 299 1090 293 1280 282 L 1280 264 C 1090 280 840 294 430 300 Z" fill="url(#adminHeroGold)"/>
    </svg>

    <div class="admin-hero-text">
        <span class="label">{{ $label }}</span>
        <h1>{{ $title }}<span class="admin-hero-gold">{{ $gold }}</span></h1>
        <div class="admin-hero-rule" aria-hidden="true"></div>
        <p>{{ $text }}</p>
    </div>
</header>
