{{--
    "Most booked facilities" - ranked horizontal bars, one hue.
    Expects $facilityUsage: list of [name, total, approved, pending, students, deleted], sorted by total desc.
--}}
@php($maxTotal = max(1, $facilityUsage->max('total') ?? 0))

<style>
    .usage-card {
        background: #ffffff;
        border: 1px solid #e4e9f2;
        border-radius: 16px;
        padding: 24px 26px;
        margin-bottom: 35px;
        position: relative;
    }

    .usage-head {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 16px;
        flex-wrap: wrap;
        margin-bottom: 20px;
    }

    .usage-head h2 { font-family: 'Source Serif 4', serif; color: #173f78; font-size: 22px; margin-bottom: 4px; }
    .usage-head p { color: #5f6d85; font-size: 14px; }

    .usage-toggle {
        background: #ffffff;
        border: 1px solid #d7deea;
        color: #173f78;
        border-radius: 8px;
        padding: 7px 14px;
        font: inherit;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
    }

    .usage-toggle:hover { background: #f5f8fd; }

    .usage-rows { display: grid; gap: 10px; }

    .usage-row {
        display: grid;
        grid-template-columns: minmax(140px, 220px) 1fr;
        align-items: center;
        gap: 16px;
        padding: 4px 6px;
        border-radius: 8px;
        outline: none;
        cursor: default;
    }

    .usage-row:hover, .usage-row:focus-visible { background: #f5f8fd; }
    .usage-row:focus-visible { box-shadow: 0 0 0 2px #173f78; }

    .usage-name { font-size: 14px; font-weight: 600; color: #14223b; overflow-wrap: anywhere; }
    .usage-name small { display: block; color: #5f6d85; font-weight: 500; font-size: 12px; }

    .usage-track {
        display: flex;
        align-items: center;
        gap: 8px;
        min-height: 24px;
        border-left: 1px solid #c9d3e3;  /* the shared baseline */
    }

    .usage-bar {
        height: 18px;                    /* thin bar, under the 24px cap */
        background: #173f78;
        border-radius: 0 4px 4px 0;      /* square at the baseline, rounded data end */
        min-width: 0;
        transition: width .6s cubic-bezier(.2, .8, .2, 1);
    }

    .usage-value { font-size: 14px; font-weight: 700; color: #14223b; font-variant-numeric: tabular-nums; }
    .usage-top { font-size: 11px; font-weight: 700; color: #8a6400; background: #fff5d6; padding: 2px 8px; border-radius: 999px; }

    .usage-tooltip {
        position: absolute;
        pointer-events: none;
        background: #14223b;
        color: #ffffff;
        font-size: 13px;
        line-height: 1.6;
        padding: 10px 12px;
        border-radius: 8px;
        box-shadow: 0 8px 24px rgba(20, 34, 59, .2);
        opacity: 0;
        transform: translateY(4px);
        transition: opacity .12s, transform .12s;
        z-index: 5;
        white-space: nowrap;
    }

    .usage-tooltip.show { opacity: 1; transform: none; }
    .usage-tooltip strong { display: block; margin-bottom: 2px; }

    .usage-table { width: 100%; border-collapse: collapse; font-size: 14px; }
    .usage-table th { text-align: left; color: #5f6d85; font-size: 12px; text-transform: uppercase; letter-spacing: .5px; padding: 10px 12px; border-bottom: 1px solid #e4e9f2; }
    .usage-table td { padding: 10px 12px; border-bottom: 1px solid #e4e9f2; }
    .usage-table .num { text-align: right; font-variant-numeric: tabular-nums; }

    .usage-empty { color: #5f6d85; text-align: center; padding: 24px; }

    @media (max-width: 767px) {
        .usage-row { grid-template-columns: 1fr; gap: 6px; }
    }

    @media (prefers-reduced-motion: reduce) {
        .usage-bar { transition: none; }
    }
</style>

<section class="usage-card" id="usage-card">
    <div class="usage-head">
        <div>
            <h2>Most booked facilities</h2>
            <p>Number of pending and approved booking requests per facility. Hover a bar for details.</p>
        </div>

        @if ($facilityUsage->sum('total') > 0)
            <button type="button" class="usage-toggle" id="usage-toggle" aria-controls="usage-chart usage-table">Show as table</button>
        @endif
    </div>

    @if ($facilityUsage->sum('total') === 0)
        <p class="usage-empty">No bookings yet. The chart will appear once students start booking.</p>
    @else
        <div class="usage-rows" id="usage-chart" role="list" aria-label="Bookings per facility, most booked first">
            @foreach ($facilityUsage as $row)
                <div class="usage-row" role="listitem" tabindex="0"
                     data-name="{{ $row['name'] }}{{ $row['deleted'] ? ' (deleted)' : '' }}"
                     data-total="{{ $row['total'] }}"
                     data-approved="{{ $row['approved'] }}"
                     data-pending="{{ $row['pending'] }}"
                     data-students="{{ $row['students'] }}"
                     aria-label="{{ $row['name'] }}: {{ $row['total'] }} bookings ({{ $row['approved'] }} approved, {{ $row['pending'] }} pending) by {{ $row['students'] }} {{ Str::plural('student', $row['students']) }}">
                    <div class="usage-name">
                        {{ $row['name'] }}
                        @if ($row['deleted'])<small>Deleted facility</small>@endif
                    </div>
                    <div class="usage-track">
                        <div class="usage-bar" style="width: {{ round($row['total'] / $maxTotal * 85, 2) }}%"></div>
                        <span class="usage-value">{{ $row['total'] }}</span>
                        @if ($loop->first && $row['total'] > 0)
                            <span class="usage-top">Most popular</span>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>

        <table class="usage-table" id="usage-table" hidden>
            <thead>
                <tr>
                    <th>Facility</th>
                    <th class="num">Bookings</th>
                    <th class="num">Approved</th>
                    <th class="num">Pending</th>
                    <th class="num">Different students</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($facilityUsage as $row)
                    <tr>
                        <td>{{ $row['name'] }}{{ $row['deleted'] ? ' (deleted)' : '' }}</td>
                        <td class="num">{{ $row['total'] }}</td>
                        <td class="num">{{ $row['approved'] }}</td>
                        <td class="num">{{ $row['pending'] }}</td>
                        <td class="num">{{ $row['students'] }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="usage-tooltip" id="usage-tooltip" role="presentation"></div>
    @endif
</section>

@if ($facilityUsage->sum('total') > 0)
    <script>
        (function () {
            const card = document.getElementById('usage-card');
            const tip = document.getElementById('usage-tooltip');
            const chart = document.getElementById('usage-chart');
            const table = document.getElementById('usage-table');
            const toggle = document.getElementById('usage-toggle');

            function showTip(row) {
                const d = row.dataset;
                tip.innerHTML = '';
                const title = document.createElement('strong');
                title.textContent = d.name;
                tip.appendChild(title);
                tip.appendChild(document.createTextNode(
                    d.total + ' bookings · ' + d.approved + ' approved · ' + d.pending + ' pending'
                ));
                tip.appendChild(document.createElement('br'));
                tip.appendChild(document.createTextNode(d.students + ' different student' + (d.students === '1' ? '' : 's')));

                const cardBox = card.getBoundingClientRect();
                const bar = row.querySelector('.usage-bar').getBoundingClientRect();
                tip.style.left = Math.max(8, bar.right - cardBox.left + 12) + 'px';
                tip.style.top = (bar.top - cardBox.top - 10) + 'px';
                tip.classList.add('show');
            }

            function hideTip() { tip.classList.remove('show'); }

            chart.querySelectorAll('.usage-row').forEach(function (row) {
                row.addEventListener('mouseenter', function () { showTip(row); });
                row.addEventListener('focus', function () { showTip(row); });
                row.addEventListener('mouseleave', hideTip);
                row.addEventListener('blur', hideTip);
            });

            toggle.addEventListener('click', function () {
                const showTable = table.hidden;
                table.hidden = !showTable;
                chart.hidden = showTable;
                hideTip();
                toggle.textContent = showTable ? 'Show as chart' : 'Show as table';
            });
        })();
    </script>
@endif
