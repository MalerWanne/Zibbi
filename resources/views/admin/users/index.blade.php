@extends('layouts.app')
@section('title', 'Nutzer verwalten')

@section('content')
@include('admin.nav')
<section class="panel">
    <h1>Nutzer verwalten</h1>
    <form method="GET" action="{{ route('admin.users.index') }}" class="search" role="search">
        <label class="field">
            <span>Suche nach Name oder E-Mail</span>
            <input type="search" name="q" value="{{ $q }}" maxlength="100">
        </label>
        <button type="submit" class="btn">Suchen</button>
    </form>

    @if ($users->isEmpty())
        <p class="muted">Keine Nutzer gefunden.</p>
    @else
        <div class="table-wrap">
            <table class="table">
                <thead><tr><th scope="col">Nutzer</th><th scope="col">E-Mail</th><th scope="col">Rang</th><th scope="col">Sperre</th></tr></thead>
                <tbody>
                    @foreach ($users as $user)
                        @php $self = $user->is(auth()->user()); @endphp
                        <tr>
                            <td>
                                <a href="{{ route('profile.show', $user) }}" class="player"><x-avatar :color="$user->avatar_color" :size="32" /><span>{{ $user->username }}</span></a>
                            </td>
                            <td>{{ $user->email }}</td>
                            <td>
                                @if ($self)
                                    <span class="badge badge--{{ $user->rank->value }}">{{ $user->rank->label() }}</span> <span class="muted">(du)</span>
                                @else
                                    <form method="POST" action="{{ route('admin.users.rank', $user) }}" class="inline">
                                        @csrf
                                        @method('PUT')
                                        <label class="sr-only" for="rank-{{ $user->id }}">Rang von {{ $user->username }}</label>
                                        <select name="rank" id="rank-{{ $user->id }}">
                                            @foreach ($ranks as $rank)
                                                <option value="{{ $rank->value }}" @selected($user->rank === $rank)>{{ $rank->label() }}</option>
                                            @endforeach
                                        </select>
                                        <button type="submit" class="btn btn--small">Setzen</button>
                                    </form>
                                @endif
                            </td>
                            <td>
                                @if ($self)
                                    –
                                @elseif ($user->isBanned())
                                    <form method="POST" action="{{ route('admin.users.unban', $user) }}" class="inline">
                                        @csrf
                                        <span class="badge badge--banned">Gesperrt</span>
                                        <button type="submit" class="btn btn--small">Entsperren</button>
                                    </form>
                                @else
                                    <form method="POST" action="{{ route('admin.users.ban', $user) }}" class="inline"
                                          onsubmit="return confirm('{{ $user->username }} wirklich sperren?')">
                                        @csrf
                                        <button type="submit" class="btn btn--small btn--danger">Sperren</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        {{ $users->links('pagination') }}
    @endif
</section>
@endsection
