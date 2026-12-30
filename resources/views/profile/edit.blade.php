@extends('layouts.app')

@section('title', __('My Profile'))

@section('styles')
    /* Names are saved in capital letters, so show them that way while typing */
    html body input#name { text-transform: uppercase; }
    html body input#name::placeholder { text-transform: none; }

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

    .language-block {
        margin-top: 28px;
        padding-top: 24px;
        border-top: 1px solid var(--line);
    }

    .language-block h3 { font-size: 17px; margin-bottom: 4px; }

    .language-code {
        flex-shrink: 0;
        display: grid;
        place-items: center;
        width: 44px;
        height: 32px;
        border-radius: 8px;
        background: #edf2fa;
        color: var(--primary);
        font-size: 13px;
        font-weight: 800;
        letter-spacing: .04em;
    }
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

    /*
     * Clear glass boxes (same look as Book a Facility and My Bookings), with
     * the campus photo behind this page a little deeper so the glass shows.
     * "html body" plus a parent wins over the shared dark-mode colours. The
     * glass is a little less clear than elsewhere because the top of the
     * boxes sits over the blue header.
     */
    html body {
        --glass-bg: rgba(255, 255, 255, .58);
        --glass-border: rgba(255, 255, 255, .75);
        --glass-shine: rgba(255, 255, 255, .8);
        --glass-text: #33405e;
    }

    html body .site-bg.site-bg::after {
        background: linear-gradient(180deg, rgba(245, 248, 253, .35) 0%, rgba(245, 248, 253, .55) 45%, rgba(245, 248, 253, .72) 100%);
    }

    @auth
        @if (auth()->user()->prefersDarkMode())
            html body {
                --glass-bg: linear-gradient(135deg, rgba(255, 255, 255, .16) 0%, rgba(255, 255, 255, .06) 100%);
                --glass-border: rgba(255, 255, 255, .34);
                --glass-shine: rgba(255, 255, 255, .28);
                --glass-text: #e2e9f7;
            }

            /* Navy-to-gold veil thin enough for the campus photo to show through the glass (same as Book a Facility) */
            html body .site-bg.site-bg.site-bg.site-bg::after {
                background: linear-gradient(110deg, rgba(10, 23, 54, .84) 0%, rgba(19, 35, 74, .80) 40%, rgba(52, 58, 82, .74) 72%, rgba(138, 106, 48, .74) 100%);
            }
            /* Clear glass form fields inside the glass boxes */
            html body .page .card input:not([type="radio"]):not([type="checkbox"]):not([type="file"]):not([readonly]),
            html body .page .card select,
            html body .page .card textarea {
                background: rgba(255, 255, 255, .10);
                border-color: rgba(255, 255, 255, .34);
                color: #ffffff;
                box-shadow: inset 0 1px 0 rgba(255, 255, 255, .18);
            }

            html body .page .card input::placeholder { color: #d3ddf0; }
        @endif
    @endauth

    html body .page .card {
        background: var(--glass-bg);
        border-color: var(--glass-border);
        -webkit-backdrop-filter: blur(22px) saturate(1.4);
        backdrop-filter: blur(22px) saturate(1.4);
        box-shadow: 0 10px 30px rgba(12, 39, 80, .16), inset 0 1px 0 var(--glass-shine);
    }

    html body .page .photo-note { color: var(--glass-text); }
@endsection

@section('content')
    <header class="page-hero photo-hero">
        <img src="{{ asset('images/upsi-cemerlang.png') }}" alt="" class="photo-hero-image">
        <div class="photo-hero-content">
            <span class="label">{{ __('My Account') }}</span>
            <h1>{!! __('My <span>Profile</span>') !!}</h1>
            <p>{{ __('View your account details, change your photo, choose light or dark mode and change your password.') }}</p>
        </div>
    </header>

    <main class="page">
        <div class="profile-grid">

            {{-- Left: summary card --}}
            <aside class="card profile-side">
                @if ($user->avatar_url)
                    <img class="avatar photo" src="{{ $user->avatar_url }}" alt="{{ __('Profile photo of :name', ['name' => $user->name]) }}">
                @else
                    <div class="avatar">{{ $user->initial() }}</div>
                @endif

                @if (session('photo_status'))
                    <div class="alert success">{{ session('photo_status') }}</div>
                @endif

                @error('avatar', 'photo')
                    <div class="alert error">{{ $message }}</div>
                @enderror

                <div class="photo-actions">
                    <form method="POST" action="{{ route('profile.photo') }}" enctype="multipart/form-data" id="photoForm">
                        @csrf
                        <label class="btn small secondary file-btn">
                            {{ $user->avatar ? __('Change photo') : __('Upload photo') }}
                            <input type="file" name="avatar" accept="image/jpeg,image/png,image/webp" class="sr-only" id="avatarInput">
                        </label>
                        <noscript><button type="submit" class="btn small">{{ __('Save photo') }}</button></noscript>
                    </form>

                    @if ($user->avatar)
                        <form method="POST" action="{{ route('profile.photo.destroy') }}">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn small secondary">{{ __('Remove') }}</button>
                        </form>
                    @endif
                </div>
                <p class="photo-note">{{ __('JPG, PNG or WEBP, up to 2 MB.') }}</p>

                <h3>{{ $user->name }}</h3>
                <p class="email">{{ $user->email }}</p>
                <span class="role-badge">{{ $user->role === 'admin' ? __('Administrator') : __('Student') }}</span>

                @if ($user->role !== 'admin')
                    <div class="mini-stats">
                        <div><strong>{{ $bookingCounts->get('pending', 0) }}</strong><span>{{ __('Pending') }}</span></div>
                        <div class="approved"><strong>{{ $bookingCounts->get('approved', 0) }}</strong><span>{{ __('Approved') }}</span></div>
                        <div class="rejected"><strong>{{ $bookingCounts->get('rejected', 0) }}</strong><span>{{ __('Rejected') }}</span></div>
                    </div>
                @endif

                <p class="member-since">{{ __('Member since :date', ['date' => $user->created_at?->translatedFormat('d M Y')]) }}</p>
            </aside>

            <div class="forms">

                {{-- Profile information --}}
                <section class="card">
                    <h2>{{ __('Profile information') }}</h2>
                    <p class="hint">{{ __('Your name appears on your booking requests.') }}</p>

                    @if (session('profile_status'))
                        <div class="alert success">{{ session('profile_status') }}</div>
                    @endif

                    <form method="POST" action="{{ route('profile.update') }}">
                        @csrf
                        @method('PATCH')

                        <div class="two-col">
                            <div class="field">
                                <label for="name">{{ __('Full name') }}</label>
                                <input id="name" type="text" name="name" value="{{ old('name', $user->name) }}"
                                       maxlength="255" autocomplete="name" required
                                       @class(['invalid' => $errors->has('name')])>
                                @error('name')
                                    <p class="error">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="field">
                                <label for="email">{{ __('Email address') }}</label>
                                <input id="email" type="email" value="{{ $user->email }}" readonly>
                                <p class="note">{{ __('Your UPSI email cannot be changed.') }}</p>
                            </div>
                        </div>

                        <button type="submit" class="btn">{{ __('Save changes') }}</button>
                    </form>

                    {{-- Language: English or Malay (students only; admin pages stay in English) --}}
                    @unless ($user->role === 'admin')
                        <div class="language-block" id="language">
                            <h3>{{ __('Language') }}</h3>
                            <p class="hint">{{ __('Choose the language BOOKIFY is shown in.') }}</p>

                            @if (session('language_status'))
                                <div class="alert success">{{ session('language_status') }}</div>
                            @endif

                            <form method="POST" action="{{ route('profile.language') }}" id="languageForm">
                                @csrf
                                @method('PATCH')

                                <div class="theme-options" role="radiogroup" aria-label="{{ __('Language') }}">
                                    @foreach (\App\Enums\Language::cases() as $language)
                                        <label class="theme-option">
                                            <input type="radio" name="language" value="{{ $language->value }}" @checked($user->language === $language)>
                                            <span class="language-code" aria-hidden="true">{{ $language === \App\Enums\Language::Malay ? 'BM' : 'EN' }}</span>
                                            <span lang="{{ $language->value }}"><strong>{{ $language->label() }}</strong><small>{{ $language === \App\Enums\Language::Malay ? 'Paparkan dalam Bahasa Melayu' : 'Show pages in English' }}</small></span>
                                        </label>
                                    @endforeach
                                </div>

                                <noscript><button type="submit" class="btn">{{ __('Save language') }}</button></noscript>
                            </form>
                        </div>
                    @endunless
                </section>

                {{-- Settings: light or dark mode --}}
                <section class="card" id="settings">
                    <h2>{{ __('Settings') }}</h2>
                    <p class="hint">{{ __('Choose how BOOKIFY looks. This is saved to your account.') }}</p>

                    @if (session('theme_status'))
                        <div class="alert success">{{ session('theme_status') }}</div>
                    @endif

                    <form method="POST" action="{{ route('profile.theme') }}" id="themeForm">
                        @csrf
                        @method('PATCH')

                        <div class="theme-options" role="radiogroup" aria-label="{{ __('Display mode') }}">
                            <label class="theme-option">
                                <input type="radio" name="theme" value="light" @checked(! $user->prefersDarkMode())>
                                <span class="theme-preview light" aria-hidden="true"><span></span><span></span></span>
                                <span><strong>{{ __('Light mode') }}</strong><small>{{ __('The normal look') }}</small></span>
                            </label>

                            <label class="theme-option">
                                <input type="radio" name="theme" value="dark" @checked($user->prefersDarkMode())>
                                <span class="theme-preview dark" aria-hidden="true"><span></span><span></span></span>
                                <span><strong>{{ __('Dark mode') }}</strong><small>{{ __('Easier on the eyes at night') }}</small></span>
                            </label>
                        </div>

                        <noscript><button type="submit" class="btn">{{ __('Save setting') }}</button></noscript>
                    </form>
                </section>

                {{-- Change password (form stays hidden until asked for) --}}
                @php($showPasswordForm = $errors->password->any())

                <section class="card">
                    <div class="password-head">
                        <div>
                            <h2>{{ __('Password') }}</h2>
                            <p class="hint">{{ __('Your password is hidden. Use at least 8 characters when you change it.') }}</p>
                        </div>

                        <button type="button" class="btn secondary" id="showPasswordForm"
                                aria-controls="passwordForm" aria-expanded="{{ $showPasswordForm ? 'true' : 'false' }}"
                                @if ($showPasswordForm) hidden @endif>{{ __('Change password') }}</button>
                    </div>

                    @if (session('password_status'))
                        <div class="alert success" style="margin: 18px 0 0;">{{ session('password_status') }}</div>
                    @endif

                    <form method="POST" action="{{ route('profile.password') }}" id="passwordForm" {{ $showPasswordForm ? '' : 'hidden' }}>
                        @csrf
                        @method('PUT')

                        <div class="field">
                            <label for="current_password">{{ __('Current password') }}</label>
                            <input id="current_password" type="password" name="current_password"
                                   autocomplete="current-password" required
                                   @class(['invalid' => $errors->password->has('current_password')])>
                            @error('current_password', 'password')
                                <p class="error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="two-col">
                            <div class="field">
                                <label for="password">{{ __('New password') }}</label>
                                <input id="password" type="password" name="password" minlength="8"
                                       autocomplete="new-password" required
                                       @class(['invalid' => $errors->password->has('password')])>
                                @error('password', 'password')
                                    <p class="error">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="field">
                                <label for="password_confirmation">{{ __('Confirm new password') }}</label>
                                <input id="password_confirmation" type="password" name="password_confirmation"
                                       minlength="8" autocomplete="new-password" required>
                            </div>
                        </div>

                        <div class="form-actions">
                            <button type="submit" class="btn">{{ __('Save new password') }}</button>
                            <button type="button" class="btn secondary" id="hidePasswordForm">{{ __('Cancel') }}</button>
                        </div>
                    </form>
                </section>

            </div>
        </div>
    </main>
@include('partials.light-glass-fields')
@endsection

@section('scripts')
    <script>
        // Upload the profile photo as soon as one is chosen
        document.getElementById('avatarInput').addEventListener('change', event => {
            if (event.target.files.length) {
                document.getElementById('photoForm').submit();
            }
        });

        // Save the language as soon as it is picked
        document.querySelectorAll('#languageForm input[name="language"]').forEach(radio => {
            radio.addEventListener('change', () => document.getElementById('languageForm').submit());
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
