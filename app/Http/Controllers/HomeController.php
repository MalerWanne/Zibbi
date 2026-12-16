<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(Request $request): View
    {
        return view('home', [
            'user' => $request->user(),
            'onlineCount' => User::where('online', true)->whereNull('banned_at')->count(),
            'articles' => Article::published()->latest('published_at')->latest('id')->limit(3)->get(),
        ]);
    }
}
