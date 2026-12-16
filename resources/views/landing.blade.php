@extends('layouts.app')

@section('content')
<section class="hero">
    <div class="hero__text">
        <p class="eyebrow">Deine Pixel-Welt im Browser</p>
        <h1>Willkommen in Zibbi</h1>
        <p class="lead">Such dir deine Farbe aus, triff andere und mach die Welt zu deiner. Kostenlos und ohne Download.</p>
        <div class="hero__actions">
            <a href="{{ route('register') }}" class="btn btn--primary btn--big">Registrieren</a>
            <a href="{{ route('login') }}" class="btn btn--big">Einloggen</a>
        </div>
        <p class="online"><span class="online__dot" aria-hidden="true"></span><strong>{{ $onlineCount }}</strong> Spieler gerade online</p>
    </div>
    <div class="hero__art" aria-hidden="true">
        <x-avatar color="#3ddc97" :size="96" class="hero__zibbi hero__zibbi--a" />
        <x-avatar color="#ff6b5b" :size="160" class="hero__zibbi hero__zibbi--b" />
        <x-avatar color="#ffd23f" :size="112" class="hero__zibbi hero__zibbi--c" />
    </div>
</section>

<section class="panel">
    <div class="panel__head">
        <h2>Neuigkeiten</h2>
        <a href="{{ route('news.index') }}">Alle News</a>
    </div>
    @forelse ($articles as $article)
        <x-news-card :article="$article" />
    @empty
        <p class="muted">Noch keine Neuigkeiten. Schau bald wieder vorbei!</p>
    @endforelse
</section>
@endsection
