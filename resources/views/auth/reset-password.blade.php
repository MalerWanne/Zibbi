@extends('layouts.app')
@section('title', 'Neues Passwort')

@section('content')
<section class="panel panel--narrow">
    <h1>Neues Passwort</h1>

    <form method="POST" action="{{ route('password.update') }}" class="form">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">
        <label class="field">
            <span>E-Mail-Adresse</span>
            <input type="email" name="email" value="{{ old('email', $email) }}" required autocomplete="email">
        </label>
        <label class="field">
            <span>Neues Passwort</span>
            <input type="password" name="password" required minlength="8" autocomplete="new-password" autofocus>
            <small>Mindestens 8 Zeichen</small>
        </label>
        <label class="field">
            <span>Neues Passwort wiederholen</span>
            <input type="password" name="password_confirmation" required minlength="8" autocomplete="new-password">
        </label>
        <button type="submit" class="btn btn--primary">Passwort speichern</button>
    </form>
</section>
@endsection
