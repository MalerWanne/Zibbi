@extends('layouts.app')
@section('title', 'Einloggen')

@section('content')
<section class="panel panel--narrow">
    <h1>Einloggen</h1>

    <form method="POST" action="{{ route('login') }}" class="form">
        @csrf
        <label class="field">
            <span>Nutzername oder E-Mail</span>
            <input type="text" name="login" value="{{ old('login') }}" required autocomplete="username" autofocus>
        </label>
        <label class="field">
            <span>Passwort</span>
            <input type="password" name="password" required autocomplete="current-password">
        </label>
        <label class="check">
            <input type="checkbox" name="remember" value="1">
            <span>Eingeloggt bleiben</span>
        </label>
        <button type="submit" class="btn btn--primary">Einloggen</button>
    </form>

    <p class="panel__foot">
        <a href="{{ route('password.request') }}">Passwort vergessen?</a><br>
        Noch kein Konto? <a href="{{ route('register') }}">Registrieren</a>
    </p>
</section>
@endsection
