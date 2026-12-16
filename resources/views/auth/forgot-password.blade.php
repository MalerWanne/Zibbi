@extends('layouts.app')
@section('title', 'Passwort vergessen')

@section('content')
<section class="panel panel--narrow">
    <h1>Passwort vergessen</h1>
    <p class="muted">Gib die E-Mail-Adresse deines Kontos ein. Wir schicken dir einen Link, mit dem du ein neues Passwort festlegen kannst.</p>

    <form method="POST" action="{{ route('password.email') }}" class="form">
        @csrf
        <label class="field">
            <span>E-Mail-Adresse</span>
            <input type="email" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus>
        </label>
        <button type="submit" class="btn btn--primary">Link schicken</button>
    </form>

    <p class="panel__foot"><a href="{{ route('login') }}">Zurück zum Login</a></p>
</section>
@endsection
