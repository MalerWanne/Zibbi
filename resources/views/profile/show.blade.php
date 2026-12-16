@extends('layouts.app')
@section('title', $profile->username)

@section('content')
<section class="panel profile">
    <x-avatar :color="$profile->avatar_color" :size="160" :label="'Avatar von '.$profile->username" />
    <div class="profile__text">
        <h1>{{ $profile->username }}</h1>
        <p>
            <span class="badge badge--{{ $profile->rank->value }}">{{ $profile->rank->label() }}</span>
            @if ($profile->online)
                <span class="badge badge--online">Online</span>
            @endif
            @if ($profile->isBanned())
                <span class="badge badge--banned">Gesperrt</span>
            @endif
        </p>
        @if ($profile->motto !== '')
            <p class="motto">„{{ $profile->motto }}“</p>
        @endif
        <dl class="facts">
            <div><dt>Punkte</dt><dd>{{ number_format($profile->points, 0, ',', '.') }}</dd></div>
            <div><dt>Dabei seit</dt><dd>{{ $profile->created_at->format('d.m.Y') }}</dd></div>
        </dl>
        @if ($profile->is(auth()->user()))
            <a href="{{ route('profile.edit') }}" class="btn">Profil bearbeiten</a>
        @endif
    </div>
</section>
@endsection
