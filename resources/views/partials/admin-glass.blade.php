{{-- Clear glass boxes over the campus photo for the admin pages, in light and dark mode. --}}
@php($adminGlassDark = auth()->check() && auth()->user()->prefersDarkMode())
<style>
@if ($adminGlassDark)
html body .site-bg.site-bg.site-bg.site-bg::after{background:linear-gradient(110deg,rgba(10,23,54,.84) 0%,rgba(19,35,74,.80) 40%,rgba(52,58,82,.74) 72%,rgba(138,106,48,.74) 100%)}
html body .stat-card,html body .stats-link,html body .booking-list .booking,html body .empty,html body main.page .card{background:linear-gradient(135deg,rgba(255,255,255,.16) 0%,rgba(255,255,255,.06) 100%)!important;border-color:rgba(255,255,255,.34)!important;-webkit-backdrop-filter:blur(22px) saturate(1.4);backdrop-filter:blur(22px) saturate(1.4);box-shadow:0 10px 30px rgba(12,39,80,.16),inset 0 1px 0 rgba(255,255,255,.28)!important}
html body .stat-card{text-align:center;display:flex;flex-direction:column;align-items:center;justify-content:center}
html body main.page .stats .card,html body main.page > .grid .card{text-align:center}
html body table.data th{background:rgba(255,255,255,.06)!important;border-bottom-color:rgba(255,255,255,.18)!important}
html body table.data td{border-bottom-color:rgba(255,255,255,.12)!important}
html body table.data tr:hover td{background:rgba(255,255,255,.06)!important}
html body main.page input.search,html body main.page .search{background:rgba(255,255,255,.10)!important;border-color:rgba(255,255,255,.34)!important;color:#fff!important;box-shadow:inset 0 1px 0 rgba(255,255,255,.18)!important}
html body main.page .summary .card{text-align:center}
html body .stat-card .stat-number{color:#a8c8ff}
html body .stat-card.pending .stat-number{color:#ffc857}
html body .stat-card.approved .stat-number{color:#5fe0a0}
html body .stat-card.rejected .stat-number{color:#ff8f8f}
html body .stat-card.expired .stat-number{color:#d0d6e2}
html body .stat-card.cancelled .stat-number{color:#cdb4ff}
html body .stat-card .stat-title{color:#e2e9f7}
html body main.page .search::placeholder{color:#d3ddf0!important}
html body main.page .warn{color:#ffc857}
html body main.page .form-grid .field input:not([type=radio]):not([type=checkbox]):not([type=file]):not([type=hidden]),html body main.page .form-grid .field select,html body main.page .form-grid .field textarea{background:rgba(255,255,255,.10)!important;border-color:rgba(255,255,255,.34)!important;color:#fff!important;color-scheme:dark;-webkit-backdrop-filter:blur(18px) saturate(1.4);backdrop-filter:blur(18px) saturate(1.4);box-shadow:inset 0 1px 0 rgba(255,255,255,.18)!important}
html body main.page .form-grid .field ::placeholder{color:#d3ddf0!important}
html body main.page .form-grid .field select option{background:#13234a;color:#fff}
html body main.page .form-grid .holiday-add{background:rgba(255,255,255,.06)!important;border:1px solid rgba(255,255,255,.18)}
html body main.page .form-grid .closures{border-color:rgba(255,255,255,.22)}
html body main.page .form-grid .mode-option:has(input:checked){background:rgba(255,255,255,.12)!important}
html body main.page .danger-card{border-top:5px solid #ff6b6b!important}
html body main.page .danger-card h2{color:#ff8f8f!important}
html body main.page .danger-card .choice .best{color:#5fe0a0}
html body main.page .danger-card .choice:has(input:checked){background:rgba(255,255,255,.12)!important}
html body main.page .danger-card .choice.cancel:has(input:checked){background:rgba(255,107,107,.16)!important;border-color:#ff8f8f}
html body main.page .danger-card .none{background:rgba(255,200,87,.14);color:#ffc857}
html body main.page:has(#user-search) .summary .card .title{color:#e2e9f7}
html body main.page:has(#user-search) .summary .card:nth-child(1) .number{color:#a8c8ff}
html body main.page:has(#user-search) .summary .card:nth-child(2) .number{color:#5fe0a0}
html body main.page:has(#user-search) .summary .card:nth-child(3) .number{color:#ffc857}
html body main.page:has(#user-search) .initial{background:rgba(255,255,255,.14);border:1px solid rgba(255,255,255,.34);color:#fff}
html body main.page:has(#user-search) .pill.student{background:rgba(168,200,255,.16)!important;border:1px solid rgba(168,200,255,.45);color:#d6e4ff!important}
html body main.page:has(#user-search) .pill.admin{background:rgba(255,200,87,.18)!important;border:1px solid rgba(255,200,87,.55);color:#ffd27a!important}
html body main.page:has(#user-search) .email{color:#a8c8ff}
html body main.page:has(.chart-card) .summary .card .title{color:#e2e9f7}
html body main.page:has(.chart-card) .summary .card:nth-child(1) .number{color:#a8c8ff}
html body main.page:has(.chart-card) .summary .card:nth-child(2) .number{color:#5fe0a0}
html body main.page:has(.chart-card) .summary .card:nth-child(3) .number{color:#ffc857}
html body main.page:has(.chart-card) .summary .card:nth-child(4) .number{color:#cdb4ff}
html body main.page:has(.chart-card) .rank-row:not(.top) .rank-number{background:rgba(255,255,255,.14)!important;border:1px solid rgba(255,255,255,.34);color:#fff!important}
html body main.page:has(.chart-card) .view-toggle{background:rgba(255,255,255,.08);border-color:rgba(255,255,255,.34)}
html body main.page:has(.chart-card) .rank-tag{background:rgba(255,200,87,.18)!important;border:1px solid rgba(255,200,87,.55);color:#ffd27a!important}
@else
html body .site-bg.site-bg.site-bg.site-bg::after{background:linear-gradient(180deg,rgba(245,248,253,.35) 0%,rgba(245,248,253,.55) 45%,rgba(245,248,253,.72) 100%)}
html body .stat-card,html body .stats-link,html body .booking-list .booking,html body .empty,html body main.page .card{background:rgba(255,255,255,.38)!important;border-color:rgba(255,255,255,.75)!important;-webkit-backdrop-filter:blur(22px) saturate(1.4);backdrop-filter:blur(22px) saturate(1.4);box-shadow:0 10px 30px rgba(12,39,80,.16),inset 0 1px 0 rgba(255,255,255,.8)!important}
html body .stat-card{text-align:center;display:flex;flex-direction:column;align-items:center;justify-content:center}
html body main.page .stats .card,html body main.page > .grid .card{text-align:center}
html body table.data th{background:rgba(255,255,255,.35)!important;border-bottom-color:rgba(255,255,255,.7)!important}
html body table.data td{border-bottom-color:rgba(255,255,255,.6)!important}
html body table.data tr:hover td{background:rgba(255,255,255,.25)!important}
html body main.page input.search,html body main.page .search,html body #wsSearch,html body .ws-sort select,html body #facilities .filters input,html body #facilities .filters select,html body .page .card input:not([type=radio]):not([type=checkbox]):not([type=file]):not([readonly]){background:rgba(255,255,255,.55)!important;border-color:rgba(255,255,255,.9)!important;-webkit-backdrop-filter:blur(18px) saturate(1.4);backdrop-filter:blur(18px) saturate(1.4);box-shadow:inset 0 1px 0 rgba(255,255,255,.9),0 4px 14px rgba(12,39,80,.08)!important}
html body .summary .card:not(.is-active){background:rgba(255,255,255,.38)!important;border-color:rgba(255,255,255,.75)!important;-webkit-backdrop-filter:blur(22px) saturate(1.4);backdrop-filter:blur(22px) saturate(1.4);box-shadow:0 10px 30px rgba(12,39,80,.16),inset 0 1px 0 rgba(255,255,255,.8)!important}
html body main.page .summary .card,html body .stat-card{background:rgba(255,255,255,.74)!important}
html body main.page .summary .card{text-align:center}
html body main.page .form-grid .field input:not([type=radio]):not([type=checkbox]):not([type=file]):not([type=hidden]),html body main.page .form-grid .field select,html body main.page .form-grid .field textarea{background:rgba(255,255,255,.55)!important;border-color:rgba(255,255,255,.9)!important;-webkit-backdrop-filter:blur(18px) saturate(1.4);backdrop-filter:blur(18px) saturate(1.4);box-shadow:inset 0 1px 0 rgba(255,255,255,.9),0 4px 14px rgba(12,39,80,.08)!important}
html body main.page .form-grid .holiday-add{background:rgba(255,255,255,.35)!important;border:1px solid rgba(255,255,255,.7)}
html body main.page .form-grid .closures{border-color:rgba(255,255,255,.75)}
html body main.page .form-grid .mode-option:has(input:checked){background:rgba(243,247,253,.75)!important}
html body main.page .danger-card{border-top:5px solid var(--red)!important}
html body main.page .danger-card .choice:has(input:checked){background:rgba(243,247,253,.75)!important}
html body main.page .danger-card .choice.cancel:has(input:checked){background:rgba(255,245,245,.8)!important}
html body main.page .danger-card .none{background:rgba(255,248,225,.75)}
html body main.page:has(#user-search) .summary .card:nth-child(1) .number{color:var(--primary)}
html body main.page:has(#user-search) .summary .card:nth-child(2) .number{color:var(--green)}
html body main.page:has(#user-search) .summary .card:nth-child(3) .number{color:#b7791f}
html body main.page:has(#user-search) .initial{background:rgba(255,255,255,.55);border:1px solid rgba(255,255,255,.9);box-shadow:inset 0 1px 0 rgba(255,255,255,.9),0 2px 8px rgba(12,39,80,.08)}
html body main.page:has(#user-search) .pill.student{background:rgba(232,238,248,.6)!important;border:1px solid rgba(23,63,120,.25)}
html body main.page:has(#user-search) .pill.admin{background:rgba(255,245,214,.7)!important;border:1px solid rgba(183,121,31,.4)}
html body main.page:has(.chart-card) .summary .card:nth-child(1) .number{color:var(--primary)}
html body main.page:has(.chart-card) .summary .card:nth-child(2) .number{color:var(--green)}
html body main.page:has(.chart-card) .summary .card:nth-child(3) .number{color:#b7791f}
html body main.page:has(.chart-card) .summary .card:nth-child(4) .number{color:#5b3d99}
html body main.page:has(.chart-card) .rank-row:not(.top) .rank-number{background:rgba(255,255,255,.55)!important;border:1px solid rgba(255,255,255,.9);box-shadow:inset 0 1px 0 rgba(255,255,255,.9),0 2px 8px rgba(12,39,80,.08)}
html body main.page:has(.chart-card) .view-toggle{background:rgba(255,255,255,.45);border-color:rgba(255,255,255,.9)}
html body main.page:has(.chart-card) .rank-tag{background:rgba(255,245,214,.7)!important;border:1px solid rgba(183,121,31,.4)}
@endif
</style>
