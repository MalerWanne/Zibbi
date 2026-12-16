@extends('layouts.app')
@section('title', 'Spielen')

@section('content')
<section class="panel panel--center">
    {{-- Der Spiel-Client (Etappe 2) liest das einmalige Login-Ticket aus data-ticket. --}}
    <div id="spiel" class="stage" data-ticket="{{ $ticket }}">
        <x-avatar :color="auth()->user()->avatar_color" :size="128" class="stage__zibbi" />
    </div>
    <h1>Die Welt öffnet bald</h1>
    <p class="lead">Wir bauen gerade an den ersten Räumen. Dein Konto ist schon bereit, sobald es losgeht.</p>
    <a href="{{ route('home') }}" class="btn">Zurück zum Start</a>
</section>
@endsection
