@extends('layouts.app')
@section('title', 'News verwalten')

@section('content')
@include('admin.nav')
<section class="panel">
    <div class="panel__head">
        <h1>News verwalten</h1>
        <a href="{{ route('admin.news.create') }}" class="btn btn--primary">Neue News</a>
    </div>
    @if ($articles->isEmpty())
        <p class="muted">Noch keine News geschrieben.</p>
    @else
        <div class="table-wrap">
            <table class="table">
                <thead><tr><th scope="col">Titel</th><th scope="col">Status</th><th scope="col">Von</th><th scope="col">Aktionen</th></tr></thead>
                <tbody>
                    @foreach ($articles as $article)
                        <tr>
                            <td>{{ $article->title }}</td>
                            <td>
                                @if ($article->isPublished())
                                    <span class="badge badge--online">Veröffentlicht</span>
                                @else
                                    <span class="badge">Entwurf</span>
                                @endif
                            </td>
                            <td>{{ $article->author?->username ?? '–' }}</td>
                            <td class="actions">
                                <a href="{{ route('admin.news.edit', $article) }}" class="btn btn--small">Bearbeiten</a>
                                <form method="POST" action="{{ route('admin.news.destroy', $article) }}"
                                      onsubmit="return confirm('Diese News wirklich löschen?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn--small btn--danger">Löschen</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        {{ $articles->links('pagination') }}
    @endif
</section>
@endsection
