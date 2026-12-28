@extends('layouts.auth')

@section('title', 'Login')

@section('content')
    <span class="eyebrow"><x-icon name="lock" /> Secure sign in</span>
    <h1>Welcome back</h1>
    <p class="subtitle">Log in to your BOOKIFY account to manage your facility bookings.</p>

    @if (str_contains((string) session('url.intended'), '/book'))
        <div class="alert info"><x-icon name="calendar" /> Please log in with your UPSI student account to book this facility. You will go straight back to the booking form.</div>
    @endif

    @if (session('status'))
        <div class="alert success">{{ session('status') }}</div>
    @endif

    @if (session('success'))
        <div class="alert success">{{ session('success') }}</div>
    @endif

    @if ($errors->any())
        <div class="alert error">
            @foreach ($errors->all() as $error)
                <p><x-icon name="alert" /> {{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form action="{{ route('login.submit') }}" method="POST">
        @csrf

        <div class="field">
            <div class="field-head"><label for="email">Email address</label></div>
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
                    autofocus
                >
            </div>
        </div>

        <div class="field">
            <div class="field-head">
                <label for="password">Password</label>
                <a href="{{ route('password.request') }}" class="link">Forgot password?</a>
            </div>
            <div class="input">
                <span class="lead-icon"><x-icon name="key" /></span>
                <input
                    id="password"
                    type="password"
                    name="password"
                    placeholder="Enter your password"
                    autocomplete="current-password"
                    required
                >
                <button type="button" class="toggle-pw" data-toggle-password="password">Show</button>
            </div>
        </div>

        <div class="row">
            <label class="check">
                <input type="checkbox" name="remember" value="1" @checked(old('remember'))>
                Remember me
            </label>
        </div>

        <button class="btn" type="submit">Log in →</button>
    </form>

    <p class="help">
        First time using BOOKIFY? <a href="{{ route('register') }}" class="link">Register with your UPSI email</a>
    </p>
@endsection
