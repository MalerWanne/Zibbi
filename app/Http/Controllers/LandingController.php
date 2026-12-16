<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LandingController extends Controller
{
    public function __invoke(Request $request): View|RedirectResponse
    {
        if ($request->user() !== null) {
            return redirect()->route('home');
        }

        return view('landing', [
            'onlineCount' => User::where('online', true)->whereNull('banned_at')->count(),
            'articles' => Article::published()->latest('published_at')->latest('id')->limit(3)->get(),
        ]);
    }
}
