@extends('layouts.app')
@section('title', $article->exists ? 'News bearbeiten' : 'Neue News')

@section('content')
@include('admin.nav')
<section class="panel">
    <h1>{{ $article->exists ? 'News bearbeiten' : 'Neue News' }}</h1>
    <form method="POST" class="form form--wide"
          action="{{ $article->exists ? route('admin.news.update', $article) : route('admin.news.store') }}">
        @csrf
        @if ($article->exists) @method('PUT') @endif
        <label class="field">
            <span>Titel</span>
            <input type="text" name="title" value="{{ old('title', $article->title) }}" required maxlength="120">
        </label>
        <label class="field">
            <span>Kurztext</span>
            <input type="text" name="teaser" value="{{ old('teaser', $article->teaser) }}" required maxlength="200">
            <small>Erscheint in der News-Liste. Höchstens 200 Zeichen.</small>
        </label>
        <label class="field">
            <span>Text</span>
            <textarea name="body" rows="12" required maxlength="20000">{{ old('body', $article->body) }}</textarea>
            <small>Reiner Text. Zeilenumbrüche bleiben erhalten.</small>
        </label>
        <label class="check">
            <input type="checkbox" name="published" value="1" @checked(old('published', $article->published_at !== null))>
            <span>Veröffentlichen</span>
        </label>
        <div class="actions">
            <button type="submit" class="btn btn--primary">Speichern</button>
            <a href="{{ route('admin.news.index') }}" class="btn">Abbrechen</a>
        </div>
    </form>
</section>
@endsection
