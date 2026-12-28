@extends('layouts.auth')

@section('title', 'Forgot Password')

@section('content')
    <span class="eyebrow"><x-icon name="key" /> Account recovery</span>
    <h1>Forgot password?</h1>
    <p class="subtitle">Enter the email you registered with. We'll send you a link to reset your password.</p>

    @if (session('status'))
        <div class="alert success">{{ session('status') }}</div>
    @endif

    @if ($errors->any())
        <div class="alert error">
            @foreach ($errors->all() as $error)
                <p><x-icon name="alert" /> {{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form action="{{ route('password.email') }}" method="POST">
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

        <button class="btn" type="submit">Send reset link</button>
    </form>

    <p class="help"><a href="{{ route('login') }}" class="link back-link" aria-label="Back to log in">← Back</a></p>
@endsection
