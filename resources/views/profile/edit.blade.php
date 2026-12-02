@extends('layouts.app')

@section('title', 'My Profile')

@section('styles')
    .profile-grid {
        display: grid;
        grid-template-columns: 320px 1fr;
        gap: 24px;
        align-items: start;
    }

    .profile-side { text-align: center; }

    .avatar {
        width: 86px;
        height: 86px;
        border-radius: 50%;
        margin: 0 auto 14px;
        display: grid;
        place-items: center;
        background: linear-gradient(135deg, var(--primary), var(--primary-dark));
        color: #fff;
        font-family: 'Source Serif 4', serif;
        font-size: 34px;
        font-weight: 800;
        border: 4px solid var(--yellow);
    }

    .profile-side h3 { font-size: 19px; margin-bottom: 4px; overflow-wrap: anywhere; }
    .profile-side .email { color: var(--muted); font-size: 14px; overflow-wrap: anywhere; }

    .role-badge {
        display: inline-block;
        margin: 14px 0 20px;
        padding: 5px 12px;
        border-radius: 999px;
        background: #fff5d6;
        color: #8a6400;
        font-size: 12px;
        font-weight: 700;
        letter-spacing: .5px;
        text-transform: uppercase;
    }

    .mini-stats {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 8px;
        border-top: 1px solid var(--line);
        padding-top: 18px;
    }

    .mini-stats strong { display: block; font-size: 22px; color: var(--primary); }
    .mini-stats span { font-size: 12px; color: var(--muted); }
    .mini-stats .approved strong { color: var(--green); }
    .mini-stats .rejected strong { color: var(--red); }

    .member-since { margin-top: 18px; color: var(--muted); font-size: 12px; }

    .forms { display: grid; gap: 24px; }

    .two-col { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }

    @media (max-width: 900px) {
        .profile-grid { grid-template-columns: 1fr; }
        .two-col { grid-template-columns: 1fr; }
    }
@endsection

@section('content')
    <header class="page-hero">
        <span class="label">My Account</span>
        <h1>My Profile</h1>
        <p>View your account details, update your name and change your password.</p>
    </header>

    <main class="page">
        <div class="profile-grid">

            {{-- Left: summary card --}}
            <aside class="card profile-side">
                <div class="avatar">{{ strtoupper(mb_substr($user->name, 0, 1)) }}</div>
                <h3>{{ $user->name }}</h3>
                <p class="email">{{ $user->email }}</p>
                <span class="role-badge">{{ $user->role === 'admin' ? 'Administrator' : 'Student' }}</span>

                @if ($user->role !== 'admin')
                    <div class="mini-stats">
                        <div><strong>{{ $bookingCounts->get('pending', 0) }}</strong><span>Pending</span></div>
                        <div class="approved"><strong>{{ $bookingCounts->get('approved', 0) }}</strong><span>Approved</span></div>
                        <div class="rejected"><strong>{{ $bookingCounts->get('rejected', 0) }}</strong><span>Rejected</span></div>
                    </div>
                @endif

                <p class="member-since">Member since {{ $user->created_at?->format('d M Y') }}</p>
            </aside>

            <div class="forms">

                {{-- Profile information --}}
                <section class="card">
                    <h2>Profile information</h2>
                    <p class="hint">Your name appears on your booking requests.</p>

                    @if (session('profile_status'))
                        <div class="alert success">✔ {{ session('profile_status') }}</div>
                    @endif

                    <form method="POST" action="{{ route('profile.update') }}">
                        @csrf
                        @method('PATCH')

                        <div class="two-col">
                            <div class="field">
                                <label for="name">Full name</label>
                                <input id="name" type="text" name="name" value="{{ old('name', $user->name) }}"
                                       maxlength="255" autocomplete="name" required
                                       @class(['invalid' => $errors->has('name')])>
                                @error('name')
                                    <p class="error">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="field">
                                <label for="email">Email address</label>
                                <input id="email" type="email" value="{{ $user->email }}" readonly>
                                <p class="note">Your UPSI email cannot be changed.</p>
                            </div>
                        </div>

                        <button type="submit" class="btn">Save changes</button>
                    </form>
                </section>

                {{-- Change password --}}
                <section class="card">
                    <h2>Change password</h2>
                    <p class="hint">Use at least 8 characters. You will stay logged in after changing it.</p>

                    @if (session('password_status'))
                        <div class="alert success">✔ {{ session('password_status') }}</div>
                    @endif

                    <form method="POST" action="{{ route('profile.password') }}">
                        @csrf
                        @method('PUT')

                        <div class="field">
                            <label for="current_password">Current password</label>
                            <input id="current_password" type="password" name="current_password"
                                   autocomplete="current-password" required
                                   @class(['invalid' => $errors->password->has('current_password')])>
                            @error('current_password', 'password')
                                <p class="error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="two-col">
                            <div class="field">
                                <label for="password">New password</label>
                                <input id="password" type="password" name="password" minlength="8"
                                       autocomplete="new-password" required
                                       @class(['invalid' => $errors->password->has('password')])>
                                @error('password', 'password')
                                    <p class="error">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="field">
                                <label for="password_confirmation">Confirm new password</label>
                                <input id="password_confirmation" type="password" name="password_confirmation"
                                       minlength="8" autocomplete="new-password" required>
                            </div>
                        </div>

                        <button type="submit" class="btn">Change password</button>
                    </form>
                </section>

            </div>
        </div>
    </main>
@endsection
