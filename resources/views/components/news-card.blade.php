@props(['article'])
<article class="news-card">
    <time datetime="{{ $article->published_at->toDateString() }}">{{ $article->published_at->format('d.m.Y') }}</time>
    <h3><a href="{{ route('news.show', $article) }}">{{ $article->title }}</a></h3>
    <p>{{ $article->teaser }}</p>
</article>
