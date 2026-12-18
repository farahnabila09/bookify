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

    .avatar.photo {
        object-fit: cover;
        background: var(--white);
    }

    .photo-actions {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 8px;
        margin-bottom: 8px;
    }

    .photo-actions form { margin: 0; }

    .photo-note { color: var(--muted); font-size: 12px; margin-bottom: 16px; }

    .sr-only {
        position: absolute;
        width: 1px;
        height: 1px;
        overflow: hidden;
        clip: rect(0 0 0 0);
        white-space: nowrap;
    }

    .file-btn { position: relative; }
    .file-btn:focus-within { box-shadow: 0 0 0 4px rgba(23, 63, 120, .2); }

    .theme-options {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 14px;
        margin-bottom: 18px;
    }

    .theme-option {
        display: flex;
        align-items: center;
        gap: 14px;
        padding: 14px 16px;
        border: 2px solid var(--line);
        border-radius: 12px;
        cursor: pointer;
        transition: border-color .2s;
    }

    .theme-option:hover { border-color: var(--primary); }
    .theme-option:has(input:checked) { border-color: var(--primary); }
    .theme-option input { accent-color: var(--primary); }

    .theme-preview {
        flex: none;
        width: 64px;
        height: 44px;
        border-radius: 8px;
        padding: 8px;
        display: flex;
        flex-direction: column;
        gap: 5px;
    }

    .theme-preview span { height: 6px; border-radius: 3px; }
    .theme-preview.light { background: #f5f8fd; border: 1px solid #c3d0e4; }
    .theme-preview.light span:first-child { background: #173f78; }
    .theme-preview.light span:last-child { background: #c3d0e4; width: 70%; }
    .theme-preview.dark { background: #0b111e; border: 1px solid #2a3a57; }
    .theme-preview.dark span:first-child { background: #cfe0ff; }
    .theme-preview.dark span:last-child { background: #2a3a57; width: 70%; }

    .theme-option strong { display: block; font-size: 15px; }
    .theme-option small { color: var(--muted); font-size: 13px; }

    .password-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        flex-wrap: wrap;
    }

    .password-head .hint { margin-bottom: 0; }

    #passwordForm { margin-top: 22px; }
    #passwordForm[hidden] { display: none; }

    .form-actions { display: flex; gap: 10px; flex-wrap: wrap; }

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
        .theme-options { grid-template-columns: 1fr; }
    }
@endsection

@section('content')
    <header class="page-hero">
        <span class="label">My Account</span>
        <h1>My Profile</h1>
        <p>View your account details, change your photo, choose light or dark mode and change your password.</p>
    </header>

    <main class="page">
        <div class="profile-grid">

            {{-- Left: summary card --}}
            <aside class="card profile-side">
                @if ($user->avatar_url)
                    <img class="avatar photo" src="{{ $user->avatar_url }}" alt="Profile photo of {{ $user->name }}">
                @else
                    <div class="avatar">{{ $user->initial() }}</div>
                @endif

                @if (session('photo_status'))
                    <div class="alert success">✔ {{ session('photo_status') }}</div>
                @endif

                @error('avatar', 'photo')
                    <div class="alert error">{{ $message }}</div>
                @enderror

                <div class="photo-actions">
                    <form method="POST" action="{{ route('profile.photo') }}" enctype="multipart/form-data" id="photoForm">
                        @csrf
                        <label class="btn small secondary file-btn">
                            {{ $user->avatar ? 'Change photo' : 'Upload photo' }}
                            <input type="file" name="avatar" accept="image/jpeg,image/png,image/webp" class="sr-only" id="avatarInput">
                        </label>
                        <noscript><button type="submit" class="btn small">Save photo</button></noscript>
                    </form>

                    @if ($user->avatar)
                        <form method="POST" action="{{ route('profile.photo.destroy') }}">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn small secondary">Remove</button>
                        </form>
                    @endif
                </div>
                <p class="photo-note">JPG, PNG or WEBP, up to 2 MB.</p>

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

                {{-- Settings: light or dark mode --}}
                <section class="card" id="settings">
                    <h2>Settings</h2>
                    <p class="hint">Choose how BOOKIFY looks. This is saved to your account.</p>

                    @if (session('theme_status'))
                        <div class="alert success">✔ {{ session('theme_status') }}</div>
                    @endif

                    <form method="POST" action="{{ route('profile.theme') }}" id="themeForm">
                        @csrf
                        @method('PATCH')

                        <div class="theme-options" role="radiogroup" aria-label="Display mode">
                            <label class="theme-option">
                                <input type="radio" name="theme" value="light" @checked(! $user->prefersDarkMode())>
                                <span class="theme-preview light" aria-hidden="true"><span></span><span></span></span>
                                <span><strong>Light mode</strong><small>The normal look</small></span>
                            </label>

                            <label class="theme-option">
                                <input type="radio" name="theme" value="dark" @checked($user->prefersDarkMode())>
                                <span class="theme-preview dark" aria-hidden="true"><span></span><span></span></span>
                                <span><strong>Dark mode</strong><small>Easier on the eyes at night</small></span>
                            </label>
                        </div>

                        <noscript><button type="submit" class="btn">Save setting</button></noscript>
                    </form>
                </section>

                {{-- Change password (form stays hidden until asked for) --}}
                @php($showPasswordForm = $errors->password->any())

                <section class="card">
                    <div class="password-head">
                        <div>
                            <h2>Password</h2>
                            <p class="hint">Your password is hidden. Use at least 8 characters when you change it.</p>
                        </div>

                        <button type="button" class="btn secondary" id="showPasswordForm"
                                aria-controls="passwordForm" aria-expanded="{{ $showPasswordForm ? 'true' : 'false' }}"
                                @if ($showPasswordForm) hidden @endif>Change password</button>
                    </div>

                    @if (session('password_status'))
                        <div class="alert success" style="margin: 18px 0 0;">✔ {{ session('password_status') }}</div>
                    @endif

                    <form method="POST" action="{{ route('profile.password') }}" id="passwordForm" {{ $showPasswordForm ? '' : 'hidden' }}>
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

                        <div class="form-actions">
                            <button type="submit" class="btn">Save new password</button>
                            <button type="button" class="btn secondary" id="hidePasswordForm">Cancel</button>
                        </div>
                    </form>
                </section>

            </div>
        </div>
    </main>
@endsection

@section('scripts')
    <script>
        // Upload the profile photo as soon as one is chosen
        document.getElementById('avatarInput').addEventListener('change', event => {
            if (event.target.files.length) {
                document.getElementById('photoForm').submit();
            }
        });

        // Save light/dark mode as soon as it is picked
        document.querySelectorAll('#themeForm input[name="theme"]').forEach(radio => {
            radio.addEventListener('change', () => document.getElementById('themeForm').submit());
        });

        // Show the change-password form only when asked
        const passwordForm = document.getElementById('passwordForm');
        const showPasswordButton = document.getElementById('showPasswordForm');

        showPasswordButton.addEventListener('click', () => {
            passwordForm.hidden = false;
            showPasswordButton.hidden = true;
            showPasswordButton.setAttribute('aria-expanded', 'true');
            document.getElementById('current_password').focus();
        });

        document.getElementById('hidePasswordForm').addEventListener('click', () => {
            passwordForm.reset();
            passwordForm.hidden = true;
            showPasswordButton.hidden = false;
            showPasswordButton.setAttribute('aria-expanded', 'false');
            showPasswordButton.focus();
        });
    </script>
@endsection
