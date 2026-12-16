@extends('layouts.app')
@section('title', 'News')

@section('content')
<section class="panel">
    <h1>News</h1>
    @forelse ($articles as $article)
        <x-news-card :article="$article" />
    @empty
        <p class="muted">Noch keine Neuigkeiten. Schau bald wieder vorbei!</p>
    @endforelse

    @if ($articles->hasPages())
        <nav class="pager" aria-label="Seiten">
            @if ($articles->onFirstPage())
                <span class="btn btn--disabled" aria-disabled="true">« Neuere</span>
            @else
                <a class="btn" href="{{ $articles->previousPageUrl() }}" rel="prev">« Neuere</a>
            @endif
            <span>Seite {{ $articles->currentPage() }} von {{ $articles->lastPage() }}</span>
            @if ($articles->hasMorePages())
                <a class="btn" href="{{ $articles->nextPageUrl() }}" rel="next">Ältere »</a>
            @else
                <span class="btn btn--disabled" aria-disabled="true">Ältere »</span>
            @endif
        </nav>
    @endif
</section>
@endsection
