<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('admin.dashboard', [
            'userCount' => User::count(),
            'onlineCount' => User::where('online', true)->count(),
            'bannedCount' => User::whereNotNull('banned_at')->count(),
            'articleCount' => Article::count(),
            'newestUsers' => User::latest('id')->limit(5)->get(),
        ]);
    }
}
