<?php

namespace App\Http\Controllers\Admin;

use App\Enums\Rank;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));

        $users = User::query()
            ->when($q !== '', function ($query) use ($q): void {
                // "!" als Escape-Zeichen: ein Backslash wäre auf MariaDB in
                // einem SQL-Literal selbst ein Escape und ergäbe einen Syntaxfehler.
                $like = '%'.str_replace(['!', '%', '_'], ['!!', '!%', '!_'], mb_strtolower($q)).'%';
                $query->where(fn ($inner) => $inner
                    ->whereRaw("username_lower LIKE ? ESCAPE '!'", [$like])
                    ->orWhereRaw("email LIKE ? ESCAPE '!'", [$like]));
            })
            ->orderBy('username_lower')
            ->paginate(25)
            ->withQueryString();

        return view('admin.users.index', ['users' => $users, 'q' => $q, 'ranks' => Rank::cases()]);
    }

    public function rank(Request $request, User $user): RedirectResponse
    {
        $data = $request->validate(['rank' => ['required', Rule::enum(Rank::class)]]);

        if ($user->is($request->user())) {
            return back()->withErrors(['rank' => 'Du kannst deinen eigenen Rang nicht ändern.']);
        }

        $user->forceFill(['rank' => $data['rank']])->save();

        return back()->with('status', "{$user->username} ist jetzt {$user->rank->label()}.");
    }

    public function ban(Request $request, User $user): RedirectResponse
    {
        if ($user->is($request->user())) {
            return back()->withErrors(['user' => 'Du kannst dich nicht selbst sperren.']);
        }

        $user->forceFill(['banned_at' => now(), 'online' => false])->save();

        return back()->with('status', "{$user->username} wurde gesperrt.");
    }

    public function unban(User $user): RedirectResponse
    {
        $user->forceFill(['banned_at' => null])->save();

        return back()->with('status', "{$user->username} wurde entsperrt.");
    }
}
