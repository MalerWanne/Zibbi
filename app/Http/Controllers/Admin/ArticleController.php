<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ArticleController extends Controller
{
    public function index(): View
    {
        return view('admin.news.index', [
            'articles' => Article::with('author')->latest('id')->paginate(20),
        ]);
    }

    public function create(): View
    {
        return view('admin.news.form', ['article' => new Article]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);

        $article = new Article($data);
        $article->slug = Article::uniqueSlug($data['title']);
        $article->user_id = $request->user()->id;
        $article->published_at = $request->boolean('published') ? now() : null;
        $article->save();

        return redirect()->route('admin.news.index')->with('status', 'Die News wurde angelegt.');
    }

    public function edit(Article $news): View
    {
        return view('admin.news.form', ['article' => $news]);
    }

    public function update(Request $request, Article $news): RedirectResponse
    {
        $news->fill($this->validated($request));

        // Der Slug bleibt, damit bestehende Links weiter funktionieren; das
        // Veröffentlichungsdatum bleibt, solange die News veröffentlicht ist.
        if (! $request->boolean('published')) {
            $news->published_at = null;
        } elseif ($news->published_at === null) {
            $news->published_at = now();
        }

        $news->save();

        return redirect()->route('admin.news.index')->with('status', 'Die News wurde gespeichert.');
    }

    public function destroy(Article $news): RedirectResponse
    {
        $news->delete();

        return redirect()->route('admin.news.index')->with('status', 'Die News wurde gelöscht.');
    }

    /**
     * @return array{title: string, teaser: string, body: string}
     */
    private function validated(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:120'],
            'teaser' => ['required', 'string', 'max:200'],
            'body' => ['required', 'string', 'max:20000'],
        ]);
    }
}
