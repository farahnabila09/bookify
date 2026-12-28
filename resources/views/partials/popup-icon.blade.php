{{-- BOOKIFY brand row and illustrated pop-up icon with burst rays. $icon: calendar-check, lock, calendar-x, clock-alert or document-x. $tone: gold or red. --}}
@php($rayColour = ($tone ?? 'gold') === 'red' ? '#e05a4a' : '#e0a91f')
<div class="bk-brand" aria-hidden="true"><span class="bk-bline"></span><span class="bk-word">BOOK<span>IFY</span></span><span class="bk-bline"></span></div>
<div class="bk-iconwrap" aria-hidden="true">
    <svg class="bk-rays" viewBox="0 0 150 100" fill="none" stroke="{{ $rayColour }}" stroke-width="5" stroke-linecap="round"><path d="M32 24l11 10M22 50h16M30 76l12-9M118 24l-11 10M128 50h-16M120 76l-12-9"/></svg>
    @switch($icon)
        @case('lock')
            <svg class="bk-icon bk-icon-pop" viewBox="0 0 96 96" fill="none"><path d="M30 42V30a18 18 0 0 1 36 0v12" stroke="#e0a91f" stroke-width="8" stroke-linecap="round"/><rect class="bk-darkfill" x="16" y="40" width="64" height="46" rx="11" fill="#0c2750"/><circle cx="48" cy="59" r="7" fill="#ffffff"/><rect x="45" y="61" width="6" height="13" rx="3" fill="#ffffff"/></svg>
            @break
        @case('calendar-x')
            <svg class="bk-icon bk-icon-shake" viewBox="0 0 96 96" fill="none"><rect x="14" y="20" width="68" height="62" rx="10" fill="#ffffff" stroke="#0c2750" stroke-width="6"/><path d="M14 30a10 10 0 0 1 10-10h48a10 10 0 0 1 10 10v8H14z" fill="#0c2750"/><rect x="28" y="9" width="8" height="20" rx="4" fill="#e0a91f"/><rect x="60" y="9" width="8" height="20" rx="4" fill="#e0a91f"/><path d="M37 50l22 22M59 50L37 72" stroke="#d32f2f" stroke-width="7" stroke-linecap="round"/></svg>
            @break
        @case('clock-alert')
            <svg class="bk-icon bk-icon-shake" viewBox="0 0 96 96" fill="none"><circle cx="44" cy="46" r="32" fill="#ffffff" stroke="#0c2750" stroke-width="6"/><path d="M44 28v19l12 8" stroke="#0c2750" stroke-width="6" stroke-linecap="round" stroke-linejoin="round"/><circle cx="72" cy="72" r="16" fill="#d32f2f" stroke="#ffffff" stroke-width="4"/><path d="M72 63v10" stroke="#ffffff" stroke-width="5" stroke-linecap="round"/><circle cx="72" cy="80" r="2.8" fill="#ffffff"/></svg>
            @break
        @case('document-x')
            <svg class="bk-icon bk-icon-shake" viewBox="0 0 96 96" fill="none"><path d="M24 10h34l18 18v56a6 6 0 0 1-6 6H24a6 6 0 0 1-6-6V16a6 6 0 0 1 6-6z" fill="#ffffff" stroke="#0c2750" stroke-width="6" stroke-linejoin="round"/><path d="M58 10v18h18" stroke="#0c2750" stroke-width="6" stroke-linejoin="round"/><path d="M30 44h28M30 56h20" stroke="#9fb0cc" stroke-width="5" stroke-linecap="round"/><circle cx="70" cy="72" r="16" fill="#d32f2f" stroke="#ffffff" stroke-width="4"/><path d="M64 66l12 12M76 66L64 78" stroke="#ffffff" stroke-width="4.5" stroke-linecap="round"/></svg>
            @break
        @default
            <svg class="bk-icon bk-icon-pop" viewBox="0 0 96 96" fill="none"><rect x="14" y="20" width="68" height="62" rx="10" fill="#ffffff" stroke="#0c2750" stroke-width="6"/><path d="M14 30a10 10 0 0 1 10-10h48a10 10 0 0 1 10 10v8H14z" fill="#0c2750"/><rect x="28" y="9" width="8" height="20" rx="4" fill="#e0a91f"/><rect x="60" y="9" width="8" height="20" rx="4" fill="#e0a91f"/><path class="bk-draw" d="M32 60l11 11 21-22" stroke="#1d9a52" stroke-width="7" stroke-linecap="round" stroke-linejoin="round"/></svg>
    @endswitch
</div>
