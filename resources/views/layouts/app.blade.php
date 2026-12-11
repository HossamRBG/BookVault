<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') - BookVault</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <script src="{{ asset('js/app.js') }}" defer></script>
</head>
<body>
    <header class="site-header">
        <div class="site-header-inner">
            <a class="brand" href="{{ route('dashboard') }}">BookVault</a>

            <nav class="main-nav" aria-label="Main navigation">
                <a class="{{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">Dashboard</a>
                <a class="{{ request()->routeIs('books.*') ? 'active' : '' }}" href="{{ route('books.index') }}">Books</a>
                <a class="{{ request()->routeIs('members.*') ? 'active' : '' }}" href="{{ route('members.index') }}">Members</a>
                <a class="{{ request()->routeIs('loans.*') ? 'active' : '' }}" href="{{ route('loans.index') }}">Loans</a>
            </nav>

            <div class="account">
                <span>{{ auth()->user()->name }}</span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="button button-secondary button-small" type="submit">Sign out</button>
                </form>
            </div>
        </div>
    </header>

    <main class="container">
        <div class="page-heading">
            <div>
                <h1>@yield('title', 'Dashboard')</h1>
                @hasSection('description')
                    <p class="muted">@yield('description')</p>
                @endif
            </div>
        </div>

        @if (session('status'))
            <div class="alert alert-success" role="status">
                <span>{{ session('status') }}</span>
                <button class="alert-close" type="button" data-dismiss>Close</button>
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-error" role="alert">
                <strong>Please fix these items:</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="site-footer">
        BookVault - Simple library management
    </footer>
</body>
</html>