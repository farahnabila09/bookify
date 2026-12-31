{{--
    Dark mode colours. Included by the shared navigation only when the
    logged-in user has chosen Dark mode in Profile › Settings.
    Selectors start with "html body" so they win over each page's own styles.
--}}
<style>
    html:root {
        color-scheme: dark;
        --bg: #0a1736;
        --white: #1d2a44;
        --ink: #eef3fb;
        --muted: #c9d5ea;
        --line: #33466b;
        --primary: #93b8f5;
        --primary-dark: #e3ecfc;
        --gold: #f2c14e;
        --surface-raised: linear-gradient(180deg, #22314f 0%, #1c2842 100%);
    }

    html { background-color: #0a1736; }

    html body { color: var(--ink); }

    /* Navy that blends into soft gold, left to right, over the campus photo */
    html body .site-bg.site-bg.site-bg::after {
        background: linear-gradient(110deg,
            rgba(10, 23, 54, .97) 0%,
            rgba(19, 35, 74, .97) 40%,
            rgba(52, 58, 82, .97) 72%,
            rgba(138, 106, 48, .97) 100%);
    }

    /* Navigation */
    html body .site-nav { background: #18233a; border-bottom: 1px solid var(--line); box-shadow: 0 2px 14px rgba(0, 0, 0, .25); }
    html body .site-nav-brand { color: #dbe6fb; }
    html body .site-nav-logo { background: #ffffff; border-radius: 50%; padding: 3px; }
    html body .site-nav-brand small,
    html body .site-nav-dropdown-head small { color: var(--muted); }
    html body .site-nav-item { color: #dbe6fb; }
    html body .site-nav-item:hover,
    html body .site-nav-item.active { color: #ff8a9b; }
    html body .site-nav-item.active::after { background: #ff8a9b; }
    html body .site-nav-profile { background: #2f5ea8; }
    html body .site-nav-profile:hover { background: #3b70c4; }
    html body .site-nav-avatar:not(img) { background: #ffffff; color: #2f5ea8; }
    html body .site-nav-dropdown { background: #1d2a44; border-color: var(--line); box-shadow: 0 18px 40px rgba(0, 0, 0, .45); }
    html body .site-nav-dropdown-head { color: var(--ink); border-bottom-color: var(--line); }
    html body .site-nav-dropdown a,
    html body .site-nav-dropdown button { color: var(--ink); }
    html body .site-nav-dropdown a:hover,
    html body .site-nav-dropdown button:hover { background: #26365a; }
    html body .site-nav-dropdown a.active,
    html body .site-nav-dropdown .site-nav-logout { color: #ff8a9b; }
    html body .site-nav-divider { background: var(--line); }

    /* Blue page headers */
    html body .hero,
    html body .page-hero {
        background: linear-gradient(120deg, #163066 0%, #24498f 55%, #5b2340 100%);
        border-bottom: 3px solid var(--gold);
    }

    /* Surfaces that were white */
    html body .card,
    html body .facility-card,
    html body .filters,
    html body .empty,
    html body .about,
    html body .search-box,
    html body .booking-modal,
    html body .usage-card,
    html body .usage-toggle,
    html body .stat-card,
    html body .stats-link,
    html body .booking,
    html body .detail,
    html body .container > .card,
    html body .form-card,
    html body .summary .card {
        background: var(--surface-raised);
        border-color: var(--line);
        color: var(--ink);
        box-shadow: 0 10px 26px rgba(0, 0, 0, .28);
    }

    html body .stats-link strong,
    html body .stats-link > span:last-child { color: #e3ecfc; }
    html body .rank-bar { background: #6d9be6; }
    html body .rank-number { background: #26365a; color: #e3ecfc; }
    html body .rank-row.top .rank-number { background: #6d9be6; color: #0e1a33; }
    html body .rank-row:hover { background: #26365a; }
    html body .rank-track { border-left-color: var(--line); }
    html body .view-toggle button[aria-pressed="true"] { background: #3566b8; }

    html body .facility-card:hover,
    html body .detail:hover { border-color: #5b7fc0; }

    html body .detail small { color: var(--gold); }
    html body .detail strong { color: #ffffff; }

    html body .description { color: #d3ddef; }
    html body .facility-art,
    html body .art { background: linear-gradient(135deg, #26406e 0%, #33355f 60%, #4a2c4f 100%); }
    html body .status:not(.pending):not(.approved):not(.rejected):not(.expired):not(.cancelled) { background: #0f3d28; color: #8ef0bd; border: 1px solid rgba(142, 240, 189, .45); }
    html body .status.unavailable:not(.pending):not(.approved):not(.rejected):not(.expired):not(.cancelled) { background: #4a1d22; color: #ffb3bf !important; border-color: rgba(255, 179, 191, .45); }
    html body .status.expired { background: #2a3142; color: #c3cad8; }
    html body .status.cancelled { background: #2e2547; color: #cbb8f5; }
    html body .status-note { background: #1b2740; color: #b7c3d8; }
    html body .status-note.pending { background: #3a2f12; color: #f3d58a; }
    html body .status-note.approved { background: #123d26; color: #a8f0c6; }
    html body .status-note.rejected { background: #4a1d22; color: #ffd0d0; }
    html body .status-note.expired { background: #2a3142; color: #c3cad8; }
    html body .status-note.cancelled { background: #2e2547; color: #cbb8f5; }
    html body .booking-rules { background: #1b2a47; border-color: #2c4170; color: #c9d8f2; }
    html body .cancel-form button { background: transparent; border-color: #7a3434; color: #f4a6a6; }
    html body .proof-link { background: #2f5ea8; border-color: #4a78c2; color: #fff; }
    html body .closed-days { background: #3a1d24; border-color: #7a3434; color: #f3c9c9; }
    html body .closed-days strong,
    html body .closed-days .closed-today,
    html body .closed-days-hint { color: #f4a6a6; }
    html body .weekday:has(input:checked) { background: #3a1d24; border-color: #c96565; color: #f4a6a6; }
    html body .holiday-remove { background: transparent; border-color: #7a3434; color: #f4a6a6; }
    html body .proof-link:hover { background: #3a6dbd; border-color: #6b93d6; }
    html body .clash-modal { background: var(--surface-raised); color: var(--ink); }
    html body .clash-head { background: #8f2a24; }
    html body .clash-body > p { color: var(--muted); }
    html body .clash-track { background: #26365a; }
    html body .clash-track.is-overlap { background: none; }
    html body .clash-bar { background: #3566b8; }
    html body .clash-bar.is-new { background: #1d2a46; border-color: #6b93d6; color: #cfe0ff; }
    html body .clash-row-label.is-overlap { color: #f4a6a6; }
    html body .clash-track.is-overlap .clash-bar { background: #e06b63; }
    html body .clash-primary { background: #3566b8; }
    html body .clash-primary:hover { background: #4a80d6; }
    html body .clash-secondary { background: transparent; color: var(--primary); border-color: var(--line); }
    html body .clash-secondary:hover { background: #26365a; }
    html body .reject-modal { background: var(--surface-raised); color: var(--ink); }
    html body .reject-modal h2 { color: var(--ink); }
    html body .reject-summary,
    html body .reject-note-meta { color: var(--muted); }
    html body .reject-reason span { border-color: var(--line); color: var(--ink); }
    html body .reject-reason input:checked + span { background: #1d2a46; border-color: #6b93d6; color: #cfe0ff; }
    html body .reject-modal textarea { background: #16213a; border-color: var(--line); color: var(--ink); }
    html body .reject-error { color: #f4a6a6; }
    html body .reject-keep { background: transparent; border-color: var(--line); color: var(--primary); }
    html body .reject-keep:hover { background: #26365a; }
    html body .reject-confirm { background: #c0392b; }
    html body .status-note .reject-reason,
    html body .status-note .reject-note { color: #f4c4c4; }
    html body .page-hero.photo-hero { background: #0c2750; border-bottom: none; }
    html body .summary .number { color: #a8c8ff; }
    html body .summary .pending .number { color: #ffc857; }
    html body .summary .approved .number { color: #5fe0a0; }
    html body .summary .rejected .number { color: #ff8f8f; }
    html body .summary .expired .number { color: #d0d6e2; }
    html body .summary .cancelled .number { color: #cdb4ff; }
    html body .summary .title { color: #e2e9f7; }
    html body .mini-stats strong { color: #a8c8ff; }
    html body .mini-stats .pending strong { color: #ffc857; }
    html body .mini-stats .approved strong { color: #5fe0a0; }
    html body .mini-stats .rejected strong { color: #ff8f8f; }
    html body .booking h3,
    html body .toolbar h2,
    html body .page .card h2 { color: #ffffff; }
    html body .summary .card.is-active { background: #f5c542; border-color: #e2b13c; }
    html body .summary .card.is-active .title,
    html body .summary .card.is-active .number { color: #0c2750; }
    html body .summary .card:focus-visible { outline-color: #f5c542; }
    html body .cancel-modal-icon { background: #3a1a1a; color: #f4a6a6; }
    html body .cancel-summary { background: #16213a; border-color: #2c3b5c; }
    html body .cancel-summary strong { color: #9cc0f5; }
    html body .cancel-summary-status { background: #24365c; color: #c9d8f2; }
    html body .cancel-reasons legend, html body .cancel-details-label { color: #e4eaf5; }
    html body .reason-option { border-color: #2c3b5c; color: #dbe3f0; }
    html body .reason-option:has(input:checked) { border-color: #e06b6b; background: #2e1a1f; }
    html body .cancel-modal textarea { background: #16213a; border-color: #2c3b5c; color: #e4eaf5; }
    html body .cancel-error { background: #3a1a1a; border-color: #7a3434; color: #f4a6a6; }
    html body .cancel-confirm { background: #c94545; }
    html body .cancel-modal .booking-modal-secondary { background: transparent; color: var(--primary); border-color: var(--line); }
    html body .cancel-modal .booking-modal-secondary:hover { background: #26365a; }
    html body .deadline.warning { background: #3a2f12; color: #f3d58a; }
    html body .deadline.urgent, html body .deadline.overdue { background: #3a1a1a; color: #f4a6a6; }

    /* Form fields */
    html body input:not([type="radio"]):not([type="checkbox"]):not([type="file"]),
    html body select:not([multiple]),
    html body textarea:not([hidden]),
    html body .search { background: #141e33; color: var(--ink); border-color: #3d5280; }
    html body input:focus, html body select:focus, html body textarea:focus { border-color: var(--primary); }
    html body .field input[readonly]:not([type="radio"]):not([type="checkbox"]):not([type="file"]) { background: #18233a; color: var(--muted); }
    html body .avatar:not(img) { background: linear-gradient(135deg, #3b70c4, #6a5acd); color: #ffffff; }
    html body ::placeholder { color: #7d8db0; }

    /* Buttons that use the UPSI blue as background */
    html body .btn:not(.secondary):not(.danger),
    html body .view-btn,
    html body .button:not(.disabled),
    html body .submit-btn,
    html body .booking-modal-primary,
    html body .chip.active,
    html body .badge.campus-ksas,
    html body .facility { background: #3566b8; color: #ffffff; border-color: #3566b8; }

    html body .btn:not(.secondary):not(.danger):hover,
    html body .view-btn:hover,
    html body .button:not(.disabled):hover,
    html body .submit-btn:hover,
    html body .booking-modal-primary:hover { background: #4a80d6; }

    html body .btn.secondary,
    html body .booking-modal-secondary,
    html body .chip:not(.active) { background: transparent; color: var(--primary); border-color: var(--line); }
    html body .btn.secondary:hover,
    html body .booking-modal-secondary:hover { background: #26365a; }

    /* Soft tinted boxes */
    html body .category-label,
    html body .label,
    html body .badge:not(.campus-ksas):not(.campus-ksajs),
    html body .dashboard-tag,
    html body .pill.student,
    html body .initial,
    html body .deadline:not(.overdue):not(.urgent) { background: rgba(255, 214, 102, .20); color: #ffe08a; border-color: rgba(255, 214, 102, .40); }

    html body .admin-note,
    html body .choice:has(input:checked),
    html body .mode-option:has(input:checked) { background: #26365a; color: var(--ink); border-color: var(--primary); }

    html body .notice,
    html body .booking-hours,
    html body .none,
    html body .review-alert.warning { background: #3d3217; color: #ffdf94; border-color: #7a6326; }

    html body .walkin-panel,
    html body .walkin-note,
    html body .hours,
    html body .message,
    html body .alert.success { background: #143a27; color: #a7e8c2; border-color: #2a6b47; }

    html body .cancel-warning,
    html body .alert.error,
    html body .error-box,
    html body .review-alert,
    html body .reject { background: #421b1e; color: #ffbcb4; border-color: #7a3236; }

    html body .walkin-hours { background: #16213a; color: var(--ink); }

    html body .booking-hours h3 { color: #ffdf94; }
    html body .booking-hours .note { color: #f3e2b0; }
    html body .booking-hours .hours-preview { color: #8ff0bf; }
    html body .booking-hours .hours-preview.is-wrong { color: #ffbcb4; }

    html body input[type="file"] { background: transparent; color: var(--muted); border-color: var(--line); }
    html body .about-logo { background: #ffffff; border-radius: 10px; padding: 8px 12px; }

    /* Tables */
    html body table.data th { background: #18233a; color: var(--gold); }
    html body table.data tr:hover td { background: #26365a; }
    html body .usage-row:hover,
    html body .usage-toggle:hover { background: #26365a; }

    /* Text that used dark colours */
    html body .available { color: #5fd69b !important; }
    html body .unavailable { color: #ff8a80 !important; }
    html body .availability { color: #5fd69b; }
    html body .availability.unavailable { color: #ff8a80; }
    html body .heading h1,
    html body h1, html body h2, html body h3 { color: #ffffff; }
    html body .hero h1,
    html body .page-hero h1 { color: #ffffff; }

    html body footer { color: var(--muted); border-top-color: var(--line); }
</style>
