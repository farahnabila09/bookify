@extends('layouts.auth')

@section('title', 'Register')

@section('content')
    <style>
        /* Names are saved in capital letters, so show them that way while typing */
        html body input#name { text-transform: uppercase; }
        html body input#name::placeholder { text-transform: none; }
    </style>

    <span class="eyebrow"><x-icon name="cap" /> UPSI students only</span>
    <h1>Create your account</h1>
    <p class="subtitle">Register with your UPSI student email to start booking facilities.</p>

    @if ($errors->any())
        <div class="alert error">
            @foreach ($errors->all() as $error)
                <p><x-icon name="alert" /> {{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form action="{{ route('register.submit') }}" method="POST">
        @csrf

        <div class="field">
            <div class="field-head"><label for="name">Full name</label></div>
            <div class="input">
                <span class="lead-icon"><x-icon name="user" /></span>
                <input
                    id="name"
                    type="text"
                    name="name"
                    value="{{ old('name') }}"
                    placeholder="Enter your full name"
                    autocomplete="name"
                    maxlength="255"
                    @class(['invalid' => $errors->has('name')])
                    required
                    autofocus
                >
            </div>
        </div>

        <div class="field">
            <div class="field-head"><label for="email">UPSI student email</label></div>
            <div class="input">
                <span class="lead-icon"><x-icon name="mail" /></span>
                <input
                    id="email"
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    placeholder="matricnumber@siswa.upsi.edu.my"
                    autocomplete="email"
                    @class(['invalid' => $errors->has('email')])
                    required
                >
            </div>
        </div>

        <div class="field">
            <div class="field-head"><label for="password">Password</label></div>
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
                >
                <button type="button" class="toggle-pw" data-toggle-password="password">Show</button>
            </div>
        </div>

        <div class="field">
            <div class="field-head"><label for="password_confirmation">Confirm password</label></div>
            <div class="input">
                <span class="lead-icon"><x-icon name="key" /></span>
                <input
                    id="password_confirmation"
                    type="password"
                    name="password_confirmation"
                    placeholder="Re-enter your password"
                    autocomplete="new-password"
                    minlength="8"
                    required
                >
            </div>
        </div>

        <button class="btn" type="submit">Create account →</button>
    </form>

    <p class="help">Already have an account? <a href="{{ route('login') }}" class="link">Log in</a></p>
@endsection
