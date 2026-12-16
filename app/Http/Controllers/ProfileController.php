<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function show(User $user): View
    {
        return view('profile.show', ['profile' => $user]);
    }

    public function edit(Request $request): View
    {
        return view('profile.edit', ['user' => $request->user()]);
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'motto' => ['nullable', 'string', 'max:80'],
            'avatar_color' => ['required', 'string', 'regex:/\A#[0-9a-fA-F]{6}\z/'],
        ], [
            'avatar_color.regex' => 'Avatar-Farbe muss eine Farbe im Format #rrggbb sein.',
        ]);

        $request->user()->update([
            'motto' => trim((string) ($data['motto'] ?? '')),
            'avatar_color' => strtolower($data['avatar_color']),
        ]);

        return redirect()->route('profile.edit')->with('status', 'Dein Profil wurde gespeichert.');
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'current_password' => ['required', 'string', 'current_password'],
            'password' => ['required', 'string', 'min:8', 'max:255', 'confirmed'],
        ], [
            'current_password.current_password' => 'Das aktuelle Passwort stimmt nicht.',
        ], [
            'current_password' => 'Aktuelles Passwort',
            'password' => 'Neues Passwort',
        ]);

        // Neues Passwort und neuer "Eingeloggt bleiben"-Schlüssel: andere
        // Geräte werden dadurch abgemeldet, dieses bleibt eingeloggt.
        $request->user()->forceFill([
            'password' => $data['password'],
            'remember_token' => Str::random(60),
        ])->save();

        return redirect()->route('profile.edit')->with('status', 'Dein Passwort wurde geändert.');
    }
}
