<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\View\View;

class NewsController extends Controller
{
    public function index(): View
    {
        return view('news.index', [
            'articles' => Article::published()->latest('published_at')->latest('id')->paginate(10),
        ]);
    }

    public function show(Article $article): View
    {
        abort_unless($article->isPublished(), 404);

        return view('news.show', ['article' => $article->load('author')]);
    }
}
