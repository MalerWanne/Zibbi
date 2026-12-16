@extends('layouts.app')
@section('title', 'Start')

@section('content')
<section class="welcome">
    <x-avatar :color="$user->avatar_color" :size="112" />
    <div class="welcome__text">
        <p class="eyebrow">Schön, dass du da bist</p>
        <h1>Hallo {{ $user->username }}!</h1>
        @if ($user->motto !== '')
            <p class="motto">„{{ $user->motto }}“</p>
        @else
            <p class="muted">Du hast noch kein Motto. <a href="{{ route('profile.edit') }}">Jetzt eins ausdenken</a></p>
        @endif
    </div>
    <div class="welcome__play">
        <a href="{{ route('play') }}" class="btn btn--play">Spielen</a>
        <p class="online"><span class="online__dot" aria-hidden="true"></span><strong>{{ $onlineCount }}</strong> online</p>
    </div>
</section>

<div class="grid">
    <section class="panel">
        <div class="panel__head">
            <h2>Neuigkeiten</h2>
            <a href="{{ route('news.index') }}">Alle News</a>
        </div>
        @forelse ($articles as $article)
            <x-news-card :article="$article" />
        @empty
            <p class="muted">Noch keine Neuigkeiten.</p>
        @endforelse
    </section>

    <section class="panel">
        <h2>Dein Konto</h2>
        <dl class="facts">
            <div><dt>Rang</dt><dd><span class="badge badge--{{ $user->rank->value }}">{{ $user->rank->label() }}</span></dd></div>
            <div><dt>Punkte</dt><dd>{{ number_format($user->points, 0, ',', '.') }}</dd></div>
            <div><dt>Dabei seit</dt><dd>{{ $user->created_at->format('d.m.Y') }}</dd></div>
        </dl>
        <p class="panel__foot">
            <a href="{{ route('profile.show', $user) }}">Mein Profil</a> ·
            <a href="{{ route('profile.edit') }}">Einstellungen</a>
        </p>
    </section>
</div>
@endsection
