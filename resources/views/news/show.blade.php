@extends('layouts.app')
@section('title', $article->title)

@section('content')
<article class="panel article">
    <p class="eyebrow">
        <time datetime="{{ $article->published_at->toDateString() }}">{{ $article->published_at->format('d.m.Y') }}</time>
        @if ($article->author) · von {{ $article->author->username }} @endif
    </p>
    <h1>{{ $article->title }}</h1>
    <p class="lead">{{ $article->teaser }}</p>
    <div class="article__body">{!! nl2br(e($article->body)) !!}</div>
    <p class="panel__foot"><a href="{{ route('news.index') }}">« Alle News</a></p>
</article>
@endsection
