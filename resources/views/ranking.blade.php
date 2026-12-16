@extends('layouts.app')
@section('title', 'Rangliste')

@section('content')
<section class="panel">
    <h1>Rangliste</h1>
    <p class="muted">Die 50 Spieler mit den meisten Punkten. Punkte sammelst du in der Spielwelt.</p>
    @if ($users->isEmpty())
        <p class="muted">Noch niemand hier.</p>
    @else
        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr><th scope="col" class="num">Platz</th><th scope="col">Spieler</th><th scope="col">Rang</th><th scope="col" class="num">Punkte</th></tr>
                </thead>
                <tbody>
                    @foreach ($users as $user)
                        <tr @class(['is-me' => $user->is(auth()->user())])>
                            <td class="num">{{ $loop->iteration }}</td>
                            <td>
                                <a href="{{ route('profile.show', $user) }}" class="player">
                                    <x-avatar :color="$user->avatar_color" :size="32" /><span>{{ $user->username }}</span>
                                </a>
                            </td>
                            <td><span class="badge badge--{{ $user->rank->value }}">{{ $user->rank->label() }}</span></td>
                            <td class="num">{{ number_format($user->points, 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</section>
@endsection
