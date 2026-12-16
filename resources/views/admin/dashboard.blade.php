@extends('layouts.app')
@section('title', 'Admin')

@section('content')
@include('admin.nav')
<section class="panel">
    <h1>Admin-Übersicht</h1>
    <dl class="stats">
        <div><dt>Nutzer</dt><dd>{{ $userCount }}</dd></div>
        <div><dt>Online</dt><dd>{{ $onlineCount }}</dd></div>
        <div><dt>Gesperrt</dt><dd>{{ $bannedCount }}</dd></div>
        <div><dt>News</dt><dd>{{ $articleCount }}</dd></div>
    </dl>
    <h2>Neueste Nutzer</h2>
    <ul class="list">
        @foreach ($newestUsers as $user)
            <li>
                <a href="{{ route('profile.show', $user) }}" class="player"><x-avatar :color="$user->avatar_color" :size="32" /><span>{{ $user->username }}</span></a>
                <span class="muted">{{ $user->created_at->format('d.m.Y H:i') }}</span>
            </li>
        @endforeach
    </ul>
</section>
@endsection
