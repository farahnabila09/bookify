@extends('layouts.app')

@section('title', 'Registered Users')

@section('styles')
    .summary { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 16px; margin-bottom: 24px; }
    .summary .card { padding: 20px 22px; }
    .summary .title { color: var(--muted); font-size: 13px; font-weight: 600; margin-bottom: 6px; }
    .summary .number { font-size: 30px; font-weight: 700; color: var(--primary); }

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

    @media (max-width: 767px) {
        .summary { grid-template-columns: 1fr; }
    }
@endsection

@section('content')
    <header class="page-hero">
        <span class="label">Admin · Users</span>
        <h1>Registered Users</h1>
        <p>Everyone who has an account in BOOKIFY, newest first.</p>
    </header>

    <main class="page">
        <section class="summary">
            <div class="card"><p class="title">Total accounts</p><div class="number">{{ $users->count() }}</div></div>
            <div class="card"><p class="title">Students</p><div class="number">{{ $studentCount }}</div></div>
            <div class="card"><p class="title">New this month</p><div class="number">{{ $newThisMonth }}</div></div>
        </section>

        <div class="toolbar-row">
            <h2>All users</h2>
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
    </main>

    <script>
        document.getElementById('user-search').addEventListener('input', function (event) {
            const term = event.target.value.trim().toLowerCase();
            let visible = 0;
            document.querySelectorAll('tr[data-search]').forEach(function (row) {
                const show = row.dataset.search.includes(term);
                row.style.display = show ? '' : 'none';
                if (show) { visible++; }
            });
            document.getElementById('no-users').style.display = visible ? 'none' : 'block';
        });
    </script>
@endsection
