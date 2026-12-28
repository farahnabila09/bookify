@extends('layouts.app')

@section('title', 'Manage Facilities')

@section('styles')
    .thumb {
        width: 64px;
        height: 46px;
        border-radius: 8px;
        object-fit: cover;
        background: var(--bg);
        display: grid;
        place-items: center;
        font-size: 20px;
        border: 1px solid var(--line);
    }

    .facility-name { font-weight: 700; color: var(--primary); }
    .facility-sub { color: var(--muted); font-size: 13px; margin-top: 2px; }
    .actions { display: flex; gap: 8px; justify-content: flex-end; }
    .warn { color: #8a6400; font-size: 12px; font-weight: 600; }
@endsection

@section('content')
    @include('partials.admin-hero', [
        'label' => 'Admin · Facility Management',
        'title' => 'Facilities',
        'gold' => 'Manage every bookable space',
        'text' => 'Add, edit and remove the facilities that students can book.',
    ])


    <main class="page">
        @if (session('success'))
            <div class="alert success">{{ session('success') }}</div>
        @endif

        <div class="card" style="margin-bottom: 18px;">
            <div class="toolbar-row" style="margin-bottom: 0;">
                <input type="search" class="search" id="facility-search" placeholder="Search by name, category or location…" aria-label="Search facilities">
                <a href="{{ route('admin.facilities.create') }}" class="btn">+ Add facility</a>
            </div>
        </div>

        <div class="card table-wrap">
            <table class="data">
                <thead>
                    <tr>
                        <th>Photo</th>
                        <th>Facility</th>
                        <th>Location</th>
                        <th class="num">Capacity</th>
                        <th>Status</th>
                        <th class="num">Bookings</th>
                        <th style="text-align:right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($facilities as $facility)
                        <tr data-search="{{ strtolower($facility->name.' '.$facility->category.' '.$facility->location.' '.$facility->campus?->value.' '.($facility->isWalkIn() ? 'walk-in' : '')) }}">
                            <td>
                                @if ($facility->image_url)
                                    <img src="{{ $facility->image_url }}" alt="{{ $facility->name }}" class="thumb">
                                @else
                                    <div class="thumb"><x-icon name="building" stroke-width="1.15" /></div>
                                @endif
                            </td>
                            <td>
                                <div class="facility-name">{{ $facility->name }}</div>
                                <div class="facility-sub">
                                    {{ $facility->category }}
                                    @if ($facility->setting)
                                        · {{ $facility->setting->label() }}
                                    @endif
                                    @if ($facility->isWalkIn())
                                        · <strong style="color: #146c43;">Walk-in (no booking)</strong>
                                    @endif
                                </div>
                            </td>
                            <td>
                                {{ $facility->location }}
                                <div class="facility-sub">{{ $facility->campus?->label() }}</div>
                            </td>
                            <td class="num">{{ $facility->capacity ?? '—' }}</td>
                            <td>
                                <span @class(['pill', 'yes' => $facility->is_available, 'no' => ! $facility->is_available])>
                                    {{ $facility->is_available ? 'Available' : 'Unavailable' }}
                                </span>
                            </td>
                            <td class="num">
                                {{ $facility->bookings_count }}
                                @if ($facility->active_bookings_count)
                                    <div class="warn">{{ $facility->active_bookings_count }} upcoming</div>
                                @endif
                            </td>
                            <td>
                                <div class="actions">
                                    <a href="{{ route('facilities.show', $facility) }}" class="btn secondary small">View</a>
                                    <a href="{{ route('admin.facilities.edit', $facility) }}" class="btn secondary small">Edit</a>
                                    <a href="{{ route('admin.facilities.delete', $facility) }}" class="btn danger small">Delete</a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" style="text-align:center; padding: 40px; color: var(--muted);">
                                No facilities yet. Click “Add facility” to create the first one.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </main>

    <script>
        document.getElementById('facility-search').addEventListener('input', function (event) {
            const term = event.target.value.trim().toLowerCase();
            document.querySelectorAll('tr[data-search]').forEach(function (row) {
                row.style.display = row.dataset.search.includes(term) ? '' : 'none';
            });
        });
    </script>
@include('partials.admin-glass')
@endsection
