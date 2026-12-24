@extends('layouts.app')

@section('title', 'Most Booked Facilities')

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

    @media (max-width: 900px) {
        .summary { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    }

    @media (max-width: 640px) {
        .summary { grid-template-columns: 1fr; }
        .chart-card { padding: 18px; }
        .rank-row { grid-template-columns: 34px minmax(0, 1fr); gap: 10px; }
        .rank-bar-wrap { grid-column: 2; }
        .rank-number { width: 30px; height: 30px; font-size: 13px; }
    }
@endsection

@section('content')
    @php
        $maxTotal = max(1, $ranking->max('total') ?? 0);
        $visibleRows = 10;
        $top = $ranking->first();
    @endphp

    <header class="page-hero">
        <span class="label">Admin · Statistics</span>
        <h1>Most Booked Facilities</h1>
        <p>Which facilities students book the most. To approve or reject requests, go to the Admin Dashboard.</p>
    </header>

    <main class="page">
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
                                <th class="num">Share</th>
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
    </main>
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
