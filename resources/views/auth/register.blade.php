@extends('layouts.guest')

@section('title', 'Create an account')

@section('content')
    <section class="login-card">
        <a class="brand" href="{{ route('register') }}">BookVault</a>
        <h1>Create an account</h1>
        <p class="muted">Enter your details to create a library account.</p>

        @include('partials.errors')

        <form method="POST" action="{{ route('register.store') }}" class="form-stack">
            @csrf

            <div class="field">
                <label for="name">Your name</label>
                <input class="text-input" type="text" id="name" name="name"
                    value="{{ old('name') }}" required maxlength="255" autocomplete="name" autofocus>
            </div>

            <div class="field">
                <label for="email">Email address</label>
                <input class="text-input" type="email" id="email" name="email"
                    value="{{ old('email') }}" required maxlength="255" autocomplete="email">
            </div>

            <div class="field">
                <label for="password">Password</label>
                <input class="text-input" type="password" id="password" name="password"
                    required minlength="8" autocomplete="new-password">
                <span class="muted small-text">Use at least 8 characters.</span>
            </div>

            <div class="field">
                <label for="password_confirmation">Confirm password</label>
                <input class="text-input" type="password" id="password_confirmation"
                    name="password_confirmation" required minlength="8" autocomplete="new-password">
            </div>

            <button class="button button-primary button-wide" type="submit">Create account</button>
        </form>

        <p class="muted small-text">Already have an account? <a href="{{ route('login') }}">Sign in</a></p>
    </section>
@endsection