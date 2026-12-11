@extends('layouts.guest')

@section('title', 'Sign in')

@section('content')
    <section class="login-card">
        <a class="brand" href="{{ route('login') }}">BookVault</a>
        <h1>Sign in to BookVault</h1>
        <p class="muted">Enter your account details to continue.</p>

        @include('partials.errors')

        <form method="POST" action="{{ route('login.store') }}" class="form-stack">
            @csrf

            <div class="field">
                <label for="email">Email address</label>
                <input class="text-input" type="email" id="email" name="email"
                    value="{{ old('email') }}" required autofocus autocomplete="username">
            </div>

            <div class="field">
                <label for="password">Password</label>
                <input class="text-input" type="password" id="password" name="password"
                    required autocomplete="current-password">
            </div>

            <label class="checkbox-row">
                <input type="checkbox" name="remember" value="1">
                <span>Keep me signed in</span>
            </label>

            <button class="button button-primary button-wide" type="submit">Sign in</button>
        </form>

        <p class="muted small-text">Need an account? <a href="{{ route('register') }}">Create one</a></p>
    </section>
@endsection