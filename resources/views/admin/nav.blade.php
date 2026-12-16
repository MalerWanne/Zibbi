<nav class="subnav" aria-label="Admin-Bereich">
    <a href="{{ route('admin.dashboard') }}" @if (request()->routeIs('admin.dashboard')) aria-current="page" @endif>Übersicht</a>
    <a href="{{ route('admin.news.index') }}" @if (request()->routeIs('admin.news.*')) aria-current="page" @endif>News</a>
    <a href="{{ route('admin.users.index') }}" @if (request()->routeIs('admin.users.*')) aria-current="page" @endif>Nutzer</a>
</nav>
