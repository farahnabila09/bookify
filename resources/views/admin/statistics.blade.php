@extends('layouts.app')

@section('title', 'Statistics & Users')

@php
    $statsDark = auth()->check() && auth()->user()->prefersDarkMode();
@endphp

@section('styles')
    .summary { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 16px; margin-bottom: 24px; }
    .summary .card { padding: 20px 22px; }
    .summary .title { color: var(--muted); font-size: 13px; font-weight: 600; margin-bottom: 6px; }
    .summary .number { font-size: 30px; font-weight: 700; color: var(--primary); line-height: 1.2; }
    .summary .number.small { font-size: 18px; padding-top: 6px; overflow-wrap: anywhere; }
    .summary .sub { color: var(--muted); font-size: 12px; margin-top: 4px; }

    .chart-card { padding: 24px 26px; }

    .chart-head {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        flex-wrap: wrap;
        gap: 14px;
        margin-bottom: 22px;
    }

    .chart-head h2 { margin: 0 0 4px; }
    .chart-head p { margin: 0; color: var(--muted); font-size: 14px; }

    .view-toggle { display: inline-flex; border: 1px solid var(--line); border-radius: 999px; padding: 3px; }

    .view-toggle button {
        min-height: 36px;
        padding: 0 16px;
        border: 0;
        border-radius: 999px;
        background: transparent;
        color: var(--primary);
        font: inherit;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
    }

    .view-toggle button[aria-pressed="true"] { background: var(--primary); color: #ffffff; }

    .rank-list { list-style: none; margin: 0; padding: 0; display: grid; gap: 6px; }

    .rank-row {
        display: grid;
        grid-template-columns: 40px minmax(150px, 240px) minmax(0, 1fr);
        align-items: center;
        gap: 14px;
        padding: 10px 8px;
        border-radius: 10px;
    }

    .rank-row:hover { background: var(--bg); }

    .rank-number {
        width: 34px;
        height: 34px;
        border-radius: 50%;
        display: grid;
        place-items: center;
        background: #e8eef8;
        color: var(--primary);
        font-weight: 700;
        font-size: 14px;
        font-variant-numeric: tabular-nums;
    }

    .rank-row.top .rank-number { background: var(--primary); color: #ffffff; }

    .rank-name { font-weight: 600; font-size: 14px; overflow-wrap: anywhere; }
    .rank-name small { display: block; color: var(--muted); font-size: 12px; font-weight: 500; }

    .rank-bar-wrap { min-width: 0; }

    .rank-track {
        display: flex;
        align-items: center;
        gap: 10px;
        border-left: 1px solid #c9d3e3;
        min-height: 26px;
    }

    .rank-bar {
        height: 20px;
        border-radius: 0 5px 5px 0;
        background: var(--primary);
        min-width: 3px;
    }

    .rank-value { font-weight: 700; font-size: 15px; white-space: nowrap; font-variant-numeric: tabular-nums; }

    .rank-tag {
        font-size: 11px;
        font-weight: 700;
        color: #8a6400;
        background: #fff5d6;
        padding: 2px 8px;
        border-radius: 999px;
        white-space: nowrap;
    }

    .rank-details { margin: 6px 0 0; color: var(--muted); font-size: 12px; }

    .rank-more { margin-top: 16px; }

    .rank-row[hidden] { display: none; }

    .stats-table td.num, .stats-table th.num { text-align: right; font-variant-numeric: tabular-nums; }

    .empty-state { text-align: center; padding: 36px 16px; color: var(--muted); }

    .back-link { display: inline-block; margin-top: 22px; color: var(--primary); font-weight: 600; text-decoration: none; }
    .back-link:hover { text-decoration: underline; }

    /* Two tabs: Most Booked Facilities and Users */
    .insight-tabs {
        display: inline-flex;
        gap: 6px;
        padding: 6px;
        margin-bottom: 22px;
        border-radius: 999px;
        background: {{ $statsDark ? 'linear-gradient(135deg, rgba(255, 255, 255, .16) 0%, rgba(255, 255, 255, .06) 100%)' : 'rgba(255, 255, 255, .62)' }};
        border: 1px solid {{ $statsDark ? 'rgba(255, 255, 255, .34)' : 'rgba(255, 255, 255, .9)' }};
        -webkit-backdrop-filter: blur(22px) saturate(1.4);
        backdrop-filter: blur(22px) saturate(1.4);
        box-shadow: 0 10px 26px rgba(12, 39, 80, .16);
    }

    .insight-tab {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        min-height: 44px;
        padding: 0 20px;
        border-radius: 999px;
        font-size: 15px;
        font-weight: 700;
        text-decoration: none;
        color: {{ $statsDark ? '#e8eef9' : 'var(--primary)' }};
        transition: background .2s, color .2s;
    }

    .insight-tab:hover { background: {{ $statsDark ? 'rgba(255, 255, 255, .1)' : 'rgba(23, 63, 120, .08)' }}; }

    .insight-tab[aria-selected="true"] {
        background: #0c2750;
        color: #f7d982;
        box-shadow: inset 0 0 0 1.5px rgba(245, 197, 66, .7);
    }

    .insight-tab:focus-visible { outline: 3px solid #f5c542; outline-offset: 2px; }

    .insight-tab svg { width: 17px; height: 17px; flex: none; }

    .insight-panel[hidden] { display: none; }

    /* Users tab */
    .summary.users-summary { grid-template-columns: repeat(3, minmax(0, 1fr)); }

    .user-cell { display: flex; align-items: center; gap: 12px; }

    .initial {
        flex: none;
        width: 36px;
        height: 36px;
        border-radius: 50%;
        background: #e8eef8;
        color: var(--primary);
        display: grid;
        place-items: center;
        font-weight: 700;
    }

    .user-name { font-weight: 600; }
    .email { color: var(--primary); text-decoration: none; }
    .email:hover { text-decoration: underline; }
    .muted { color: var(--muted); font-size: 13px; }

    @media (max-width: 900px) {
        .summary { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    }

    @media (max-width: 640px) {
        .insight-tabs { display: flex; }
        .insight-tab { flex: 1 1 0; padding: 0 10px; font-size: 14px; }
        .summary,
        .summary.users-summary { grid-template-columns: 1fr; }
        .chart-card { padding: 18px; }
        .rank-row { grid-template-columns: 34px minmax(0, 1fr); gap: 10px; }
        .rank-bar-wrap { grid-column: 2; }
        .rank-number { width: 30px; height: 30px; font-size: 13px; }
    }

    @media (prefers-reduced-motion: reduce) {
        .insight-tab { transition: none; }
    }
@endsection

@section('content')
    @php
        $maxTotal = max(1, $ranking->max('total') ?? 0);
        $visibleRows = 10;
        $top = $ranking->first();
    @endphp

    @include('partials.admin-hero', [
        'label' => 'Admin · Statistics & Users',
        'title' => 'Statistics & Users',
        'gold' => 'Bookings and accounts at a glance',
        'text' => 'Which facilities students book the most, and everyone who has an account in BOOKIFY. To approve or reject requests, go to the Admin Dashboard.',
    ])

    <main class="page">
        <div class="insight-tabs" role="tablist" aria-label="Statistics and users">
            <a class="insight-tab" role="tab" id="tab-statistics" href="{{ route('admin.statistics') }}"
               aria-controls="panel-statistics" aria-selected="{{ $tab === 'statistics' ? 'true' : 'false' }}"
               tabindex="{{ $tab === 'statistics' ? '0' : '-1' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M4 20V11M10 20V5M16 20v-7M21 20H3"/></svg>
                Most Booked Facilities
            </a>
            <a class="insight-tab" role="tab" id="tab-users" href="{{ route('admin.users.index') }}"
               aria-controls="panel-users" aria-selected="{{ $tab === 'users' ? 'true' : 'false' }}"
               tabindex="{{ $tab === 'users' ? '0' : '-1' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M16 20v-1a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v1M9 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8zM22 20v-1a4 4 0 0 0-3-3.9M16 3.1a4 4 0 0 1 0 7.8"/></svg>
                Users
            </a>
        </div>

        <div class="insight-panel" role="tabpanel" id="panel-statistics" aria-labelledby="tab-statistics" @if ($tab !== 'statistics') hidden @endif>
            <section class="summary" aria-label="Booking summary">
                <div class="card">
                    <p class="title">Active bookings</p>
                    <div class="number">{{ $totalBookings }}</div>
                    <p class="sub">Pending and approved</p>
                </div>
                <div class="card">
                    <p class="title">Last {{ $recentDays }} days</p>
                    <div class="number">{{ $recentBookings }}</div>
                    <p class="sub">New bookings made</p>
                </div>
                <div class="card">
                    <p class="title">Facilities booked</p>
                    <div class="number">{{ $facilitiesBooked }}</div>
                    <p class="sub">of {{ $facilityCount }} bookable {{ Str::plural('facility', $facilityCount) }}</p>
                </div>
                <div class="card">
                    <p class="title">Most popular</p>
                    <div class="number small">{{ $top['name'] ?? '—' }}</div>
                    @if ($top)
                        <p class="sub">{{ $top['total'] }} {{ Str::plural('booking', $top['total']) }}</p>
                    @endif
                </div>
            </section>

            <section class="card chart-card" aria-labelledby="chartTitle">
                <div class="chart-head">
                    <div>
                        <h2 id="chartTitle">Ranking by number of bookings</h2>
                        <p>Pending and approved bookings per facility. Rejected requests are not counted.</p>
                    </div>

                    @if ($ranking->isNotEmpty())
                        <div class="view-toggle" role="group" aria-label="Show statistics as">
                            <button type="button" data-view="chart" aria-pressed="true">Chart</button>
                            <button type="button" data-view="table" aria-pressed="false">Table</button>
                        </div>
                    @endif
                </div>

                @if ($ranking->isEmpty())
                    <p class="empty-state">No bookings yet. The chart will appear once students start booking.</p>
                @else
                    <div id="statsChart">
                        <ol class="rank-list" aria-label="Facilities ranked by bookings, most booked first">
                            @foreach ($ranking as $row)
                                <li @class(['rank-row', 'top' => $row['rank'] === 1])
                                    @if ($loop->index >= $visibleRows) data-extra hidden @endif>
                                    <span class="rank-number" aria-label="Rank {{ $row['rank'] }}">{{ $row['rank'] }}</span>

                                    <span class="rank-name">
                                        {{ $row['name'] }}
                                        @if ($row['deleted'])<small>Deleted facility</small>@endif
                                    </span>

                                    <div class="rank-bar-wrap">
                                        <div class="rank-track">
                                            <span class="rank-bar" style="width: {{ round($row['total'] / $maxTotal * 80, 2) }}%;"></span>
                                            <span class="rank-value">{{ $row['total'] }} {{ Str::plural('booking', $row['total']) }}</span>
                                            @if ($row['rank'] === 1)
                                                <span class="rank-tag">Most popular</span>
                                            @endif
                                        </div>
                                        <p class="rank-details">
                                            {{ $row['approved'] }} approved · {{ $row['pending'] }} pending ·
                                            {{ $row['recent'] }} in the last {{ $recentDays }} days ·
                                            {{ $row['students'] }} {{ Str::plural('student', $row['students']) }} ·
                                            {{ $row['share'] }}% of all bookings
                                        </p>
                                    </div>
                                </li>
                            @endforeach
                        </ol>

                        @if ($ranking->count() > $visibleRows)
                            <div class="rank-more">
                                <button type="button" class="btn secondary" id="showAllRanks" aria-expanded="false"
                                        data-more="Show all {{ $ranking->count() }} facilities" data-less="Show top {{ $visibleRows }} only">
                                    Show all {{ $ranking->count() }} facilities
                                </button>
                            </div>
                        @endif
                    </div>

                    <div class="table-wrap" id="statsTable" hidden>
                        <table class="data stats-table">
                            <thead>
                                <tr>
                                    <th class="num">Rank</th>
                                    <th>Facility</th>
                                    <th class="num">Bookings</th>
                                    <th class="num">Approved</th>
                                    <th class="num">Pending</th>
                                    <th class="num">Last {{ $recentDays }} days</th>
                                    <th class="num">Students</th>
                                    <th class="num">% of bookings</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($ranking as $row)
                                    <tr>
                                        <td class="num">{{ $row['rank'] }}</td>
                                        <td>{{ $row['name'] }}{{ $row['deleted'] ? ' (deleted)' : '' }}</td>
                                        <td class="num">{{ $row['total'] }}</td>
                                        <td class="num">{{ $row['approved'] }}</td>
                                        <td class="num">{{ $row['pending'] }}</td>
                                        <td class="num">{{ $row['recent'] }}</td>
                                        <td class="num">{{ $row['students'] }}</td>
                                        <td class="num">{{ $row['share'] }}%</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </section>

            <a href="{{ route('admin.bookings') }}" class="back-link">← Go to Booking Approval Management</a>
        </div>

        <div class="insight-panel" role="tabpanel" id="panel-users" aria-labelledby="tab-users" @if ($tab !== 'users') hidden @endif>
            <section class="summary users-summary" aria-label="Users summary">
                <div class="card"><p class="title">Total accounts</p><div class="number">{{ $users->count() }}</div></div>
                <div class="card"><p class="title">Students</p><div class="number">{{ $studentCount }}</div></div>
                <div class="card"><p class="title">New this month</p><div class="number">{{ $newThisMonth }}</div></div>
            </section>

            <div class="toolbar-row">
                <h2>Registered Users</h2>
                <input type="search" class="search" id="user-search" placeholder="Search by name or email…" aria-label="Search users">
            </div>

            <div class="card table-wrap">
                <table class="data">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Registered</th>
                            <th class="num">Bookings</th>
                            <th class="num">Approved</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($users as $user)
                            <tr data-search="{{ strtolower($user->name.' '.$user->email) }}">
                                <td>
                                    <div class="user-cell">
                                        <span class="initial">{{ strtoupper(mb_substr($user->name, 0, 1)) }}</span>
                                        <span class="user-name">{{ $user->name }}</span>
                                    </div>
                                </td>
                                <td><a class="email" href="mailto:{{ $user->email }}">{{ $user->email }}</a></td>
                                <td>
                                    <span @class(['pill', 'admin' => $user->role === 'admin', 'student' => $user->role !== 'admin'])>
                                        {{ $user->role === 'admin' ? 'Admin' : 'Student' }}
                                    </span>
                                </td>
                                <td>
                                    {{ $user->created_at?->format('d M Y') }}
                                    <div class="muted">{{ $user->created_at?->diffForHumans() }}</div>
                                </td>
                                <td class="num">{{ $user->bookings_count }}</td>
                                <td class="num">{{ $user->approved_bookings_count }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                <p id="no-users" style="display:none; text-align:center; padding: 30px; color: var(--muted);">No users match your search.</p>
            </div>
        </div>
    </main>
@include('partials.admin-glass')
@endsection

@section('scripts')
    <script>
        (function () {
            const chart = document.getElementById('statsChart');
            const table = document.getElementById('statsTable');
            const buttons = [...document.querySelectorAll('[data-view]')];

            buttons.forEach(button => button.addEventListener('click', () => {
                const showTable = button.dataset.view === 'table';
                chart.hidden = showTable;
                table.hidden = !showTable;
                buttons.forEach(other => other.setAttribute('aria-pressed', String(other === button)));
            }));

            // Tabs: switch without reloading, keep the address in step so a refresh opens the same tab
            const tabs = [...document.querySelectorAll('.insight-tab')];

            const selectTab = (tab, moveFocus) => {
                tabs.forEach(other => {
                    const selected = other === tab;
                    other.setAttribute('aria-selected', String(selected));
                    other.tabIndex = selected ? 0 : -1;
                    document.getElementById(other.getAttribute('aria-controls')).hidden = !selected;
                });
                history.replaceState(null, '', tab.href);
                if (moveFocus) { tab.focus(); }
            };

            tabs.forEach((tab, index) => {
                tab.addEventListener('click', event => {
                    if (event.metaKey || event.ctrlKey || event.shiftKey || event.button !== 0) { return; }
                    event.preventDefault();
                    selectTab(tab, false);
                });

                tab.addEventListener('keydown', event => {
                    const step = { ArrowRight: 1, ArrowLeft: -1 }[event.key];
                    if (!step) { return; }
                    event.preventDefault();
                    selectTab(tabs[(index + step + tabs.length) % tabs.length], true);
                });
            });

            // Search the users list by name or email
            document.getElementById('user-search').addEventListener('input', event => {
                const term = event.target.value.trim().toLowerCase();
                let visible = 0;
                document.querySelectorAll('tr[data-search]').forEach(row => {
                    const show = row.dataset.search.includes(term);
                    row.style.display = show ? '' : 'none';
                    if (show) { visible++; }
                });
                document.getElementById('no-users').style.display = visible ? 'none' : 'block';
            });

            const showAll = document.getElementById('showAllRanks');


            if (showAll) {
                showAll.addEventListener('click', () => {
                    const expand = showAll.getAttribute('aria-expanded') !== 'true';
                    document.querySelectorAll('[data-extra]').forEach(row => { row.hidden = !expand; });
                    showAll.setAttribute('aria-expanded', String(expand));
                    showAll.textContent = expand ? showAll.dataset.less : showAll.dataset.more;
                });
            }
        })();
    </script>
@endsection
