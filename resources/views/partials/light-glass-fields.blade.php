{{-- Light mode: clear glass search, filter and form fields, matching the dark-mode look. --}}
@unless (auth()->check() && auth()->user()->prefersDarkMode())
<style>
html body #wsSearch,html body .ws-sort select,html body #facilities .filters input,html body #facilities .filters select,html body .page .card input:not([type=radio]):not([type=checkbox]):not([type=file]):not([readonly]){background:rgba(255,255,255,.55)!important;border-color:rgba(255,255,255,.9)!important;-webkit-backdrop-filter:blur(18px) saturate(1.4);backdrop-filter:blur(18px) saturate(1.4);box-shadow:inset 0 1px 0 rgba(255,255,255,.9),0 4px 14px rgba(12,39,80,.08)!important}
html body .ws-search svg{z-index:1}
html body .summary .card:not(.is-active){background:rgba(255,255,255,.74)!important;border-color:rgba(255,255,255,.85)!important;-webkit-backdrop-filter:blur(22px) saturate(1.4);backdrop-filter:blur(22px) saturate(1.4);box-shadow:0 10px 30px rgba(12,39,80,.16),inset 0 1px 0 rgba(255,255,255,.8)!important}
</style>
@endunless
