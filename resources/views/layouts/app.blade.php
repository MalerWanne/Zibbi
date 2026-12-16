<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@hasSection('title')@yield('title') – @endif{{ config('app.name') }}</title>
    <meta name="description" content="Zibbi – deine Pixel-Welt im Browser.">
    <meta name="theme-color" content="#1b1437">
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link rel="stylesheet" href="{{ asset('css/zibbi.css') }}">
</head>
<body>
<a class="skip" href="#inhalt">Zum Inhalt springen</a>
<header class="top">
    <div class="top__inner">
        <a href="{{ auth()->check() ? route('home') : route('landing') }}" class="top__brand" aria-label="Zibbi Startseite"><x-logo /></a>
        <nav class="nav" aria-label="Hauptnavigation">
            @auth
                <a href="{{ route('home') }}" @if (request()->routeIs('home')) aria-current="page" @endif>Start</a>
                <a href="{{ route('news.index') }}" @if (request()->routeIs('news.*')) aria-current="page" @endif>News</a>
                <a href="{{ route('ranking') }}" @if (request()->routeIs('ranking')) aria-current="page" @endif>Rangliste</a>
                <a href="{{ route('profile.show', auth()->user()) }}" @if (request()->routeIs('profile.*')) aria-current="page" @endif>Profil</a>
                @if (auth()->user()->isAdmin())
                    <a href="{{ route('admin.dashboard') }}" @if (request()->routeIs('admin.*')) aria-current="page" @endif>Admin</a>
                @endif
                <form method="POST" action="{{ route('logout') }}" class="nav__form">
                    @csrf
                    <button type="submit" class="nav__link">Logout</button>
                </form>
            @else
                <a href="{{ route('news.index') }}" @if (request()->routeIs('news.*')) aria-current="page" @endif>News</a>
                <a href="{{ route('login') }}" @if (request()->routeIs('login')) aria-current="page" @endif>Einloggen</a>
                <a href="{{ route('register') }}" class="nav__cta">Registrieren</a>
            @endauth
        </nav>
    </div>
</header>

<main class="page" id="inhalt">
    <x-flash />
    @yield('content')
</main>

<footer class="foot">
    <p>© {{ date('Y') }} Zibbi · Eine eigenständige Pixel-Welt.</p>
</footer>
</body>
</html>
