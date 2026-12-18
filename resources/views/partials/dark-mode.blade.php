{{--
    Dark mode colours. Included by the shared navigation only when the
    logged-in user has chosen Dark mode in Profile › Settings.
    Selectors start with "html body" so they win over each page's own styles.
--}}
<style>
    html:root {
        color-scheme: dark;
        --bg: #131c2e;
        --white: #1d2a44;
        --ink: #eef3fb;
        --muted: #a9b8d3;
        --line: #33466b;
        --primary: #93b8f5;
        --primary-dark: #e3ecfc;
        --gold: #f2c14e;
        --surface-raised: linear-gradient(180deg, #22314f 0%, #1c2842 100%);
    }

    html { background-color: #131c2e; }

    html body { color: var(--ink); }

    /* Campus photo behind the pages, darkened */
    html body .site-bg::after {
        background: linear-gradient(180deg,
            rgba(16, 24, 42, .74) 0%,
            rgba(16, 24, 42, .84) 50%,
            rgba(16, 24, 42, .92) 100%);
    }

    /* Navigation */
    html body .site-nav { background: #18233a; border-bottom: 1px solid var(--line); box-shadow: 0 2px 14px rgba(0, 0, 0, .25); }
    html body .site-nav-brand { color: #dbe6fb; }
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

    html body .facility-card:hover,
    html body .detail:hover { border-color: #5b7fc0; }

    html body .detail small { color: var(--gold); }
    html body .detail strong { color: #ffffff; }

    html body .description { color: #d3ddef; }
    html body .facility-art,
    html body .art { background: linear-gradient(135deg, #26406e 0%, #33355f 60%, #4a2c4f 100%); }
    html body .status:not(.pending):not(.approved):not(.rejected) { background: #16213a; }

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
    html body .deadline:not(.overdue):not(.urgent) { background: rgba(242, 193, 78, .16); color: #f7d47f; border-color: rgba(242, 193, 78, .35); }

    html body .admin-note,
    html body .choice:has(input:checked),
    html body .mode-option:has(input:checked) { background: #26365a; color: var(--ink); border-color: var(--primary); }

    html body .notice,
    html body .none,
    html body .review-alert.warning { background: #3d3217; color: #ffdf94; border-color: #7a6326; }

    html body .walkin-panel,
    html body .walkin-note,
    html body .hours,
    html body .message,
    html body .alert.success { background: #143a27; color: #a7e8c2; border-color: #2a6b47; }

    html body .alert.error,
    html body .error-box,
    html body .review-alert,
    html body .reject { background: #421b1e; color: #ffbcb4; border-color: #7a3236; }

    html body .walkin-hours { background: #16213a; color: var(--ink); }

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
    html body h1, html body h2, html body h3 { color: #f3f7ff; }
    html body .hero h1,
    html body .page-hero h1 { color: #ffffff; }

    html body footer { color: var(--muted); border-top-color: var(--line); }
</style>
