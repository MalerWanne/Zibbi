@extends('layouts.app')
@section('title', 'Registrieren')

@section('content')
<section class="panel panel--narrow">
    <h1>Registrieren</h1>
    <p class="muted">Erstelle dein Zibbi-Konto. Das dauert nur einen Moment.</p>

    <form method="POST" action="{{ route('register') }}" class="form">
        @csrf
        <label class="field">
            <span>Nutzername</span>
            <input type="text" name="username" value="{{ old('username') }}" required minlength="3" maxlength="20"
                   pattern="[A-Za-z0-9_\-]+" autocomplete="username" autofocus>
            <small>3–20 Zeichen: Buchstaben, Ziffern, - und _</small>
        </label>
        <label class="field">
            <span>E-Mail-Adresse</span>
            <input type="email" name="email" value="{{ old('email') }}" required autocomplete="email">
            <small>Nur für „Passwort vergessen“. Andere sehen sie nicht.</small>
        </label>
        <label class="field">
            <span>Passwort</span>
            <input type="password" name="password" required minlength="8" autocomplete="new-password">
            <small>Mindestens 8 Zeichen</small>
        </label>
        <label class="field">
            <span>Passwort wiederholen</span>
            <input type="password" name="password_confirmation" required minlength="8" autocomplete="new-password">
        </label>
        <button type="submit" class="btn btn--primary">Konto erstellen</button>
    </form>

    <p class="panel__foot">Schon dabei? <a href="{{ route('login') }}">Einloggen</a></p>
</section>
@endsection
