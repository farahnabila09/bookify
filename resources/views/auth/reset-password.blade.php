@extends('layouts.auth')

@section('title', 'Reset Password')

@section('content')
    <span class="eyebrow"><x-icon name="lock" /> New password</span>
    <h1>Set a new password</h1>
    <p class="subtitle">Choose a strong password with at least 8 characters.</p>

    @if ($errors->any())
        <div class="alert error">
            @foreach ($errors->all() as $error)
                <p><x-icon name="alert" /> {{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form action="{{ route('password.update') }}" method="POST">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">

        <div class="field">
            <div class="field-head"><label for="email">Email address</label></div>
            <div class="input">
                <span class="lead-icon"><x-icon name="mail" /></span>
                <input
                    id="email"
                    type="email"
                    name="email"
                    value="{{ old('email', $email) }}"
                    autocomplete="email"
                    @class(['invalid' => $errors->has('email')])
                    required
                >
            </div>
        </div>

        <div class="field">
            <div class="field-head"><label for="password">New password</label></div>
            <div class="input">
                <span class="lead-icon"><x-icon name="key" /></span>
                <input
                    id="password"
                    type="password"
                    name="password"
                    placeholder="At least 8 characters"
                    autocomplete="new-password"
                    minlength="8"
                    @class(['invalid' => $errors->has('password')])
                    required
                    autofocus
                >
                <button type="button" class="toggle-pw" data-toggle-password="password">Show</button>
            </div>
        </div>

        <div class="field">
            <div class="field-head"><label for="password_confirmation">Confirm new password</label></div>
            <div class="input">
                <span class="lead-icon"><x-icon name="key" /></span>
                <input
                    id="password_confirmation"
                    type="password"
                    name="password_confirmation"
                    placeholder="Re-enter new password"
                    autocomplete="new-password"
                    minlength="8"
                    required
                >
            </div>
        </div>

        <button class="btn" type="submit">Reset password</button>
    </form>

    <p class="help"><a href="{{ route('login') }}" class="link back-link" aria-label="Back to log in">← Back</a></p>
@endsection
