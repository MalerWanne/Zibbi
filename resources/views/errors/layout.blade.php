@extends('layouts.app')
@section('title', $title)

@section('content')
<section class="panel panel--center">
    <x-avatar color="#b9b3d6" :size="112" />
    <p class="eyebrow">Fehler {{ $code }}</p>
    <h1>{{ $title }}</h1>
    <p class="lead">{{ $text }}</p>
    <a href="{{ url('/') }}" class="btn btn--primary">Zur Startseite</a>
</section>
@endsection
