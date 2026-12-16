@extends('layouts.app')
@section('title', 'Einstellungen')

@section('content')
<div class="grid">
    <section class="panel">
        <h1>Profil</h1>
        <form method="POST" action="{{ route('profile.update') }}" class="form">
            @csrf
            @method('PUT')
            <label class="field">
                <span>Motto</span>
                <input type="text" name="motto" value="{{ old('motto', $user->motto) }}" maxlength="80">
                <small>Höchstens 80 Zeichen. Alle können es auf deinem Profil lesen.</small>
            </label>
            <label class="field field--color">
                <span>Avatar-Farbe</span>
                <input type="color" name="avatar_color" value="{{ old('avatar_color', $user->avatar_color) }}" required>
            </label>
            <div class="preview">
                <x-avatar :color="$user->avatar_color" :size="96" />
                <small>So siehst du gerade aus.</small>
            </div>
            <button type="submit" class="btn btn--primary">Profil speichern</button>
        </form>
    </section>

    <section class="panel">
        <h2>Passwort ändern</h2>
        <form method="POST" action="{{ route('profile.password') }}" class="form">
            @csrf
            @method('PUT')
            <label class="field">
                <span>Aktuelles Passwort</span>
                <input type="password" name="current_password" required autocomplete="current-password">
            </label>
            <label class="field">
                <span>Neues Passwort</span>
                <input type="password" name="password" required minlength="8" autocomplete="new-password">
                <small>Mindestens 8 Zeichen</small>
            </label>
            <label class="field">
                <span>Neues Passwort wiederholen</span>
                <input type="password" name="password_confirmation" required minlength="8" autocomplete="new-password">
            </label>
            <button type="submit" class="btn">Passwort ändern</button>
        </form>
        <dl class="facts">
            <div><dt>Nutzername</dt><dd>{{ $user->username }}</dd></div>
            <div><dt>E-Mail</dt><dd>{{ $user->email }}</dd></div>
        </dl>
    </section>
</div>
@endsection
