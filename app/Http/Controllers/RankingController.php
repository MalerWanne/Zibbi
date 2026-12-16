<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\View\View;

class RankingController extends Controller
{
    public function __invoke(): View
    {
        return view('ranking', [
            'users' => User::whereNull('banned_at')
                ->orderByDesc('points')
                ->orderBy('id')
                ->limit(50)
                ->get(),
        ]);
    }
}
