<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\PasswordResetController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\PlayController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RankingController;
use Illuminate\Support\Facades\Route;

Route::get('/', LandingController::class)->name('landing');
Route::get('/news', [NewsController::class, 'index'])->name('news.index');
Route::get('/news/{article:slug}', [NewsController::class, 'show'])->name('news.show');

Route::middleware('guest')->group(function (): void {
    Route::get('/registrieren', [RegisterController::class, 'create'])->name('register');
    Route::post('/registrieren', [RegisterController::class, 'store'])->middleware('throttle:10,1');

    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->middleware('throttle:20,1');

    Route::get('/passwort-vergessen', [PasswordResetController::class, 'request'])->name('password.request');
    Route::post('/passwort-vergessen', [PasswordResetController::class, 'email'])
        ->middleware('throttle:5,1')
        ->name('password.email');
    Route::get('/passwort-zuruecksetzen/{token}', [PasswordResetController::class, 'edit'])->name('password.reset');
    Route::post('/passwort-zuruecksetzen', [PasswordResetController::class, 'update'])
        ->middleware('throttle:10,1')
        ->name('password.update');
});

Route::middleware('auth')->group(function (): void {
    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');

    Route::get('/start', HomeController::class)->name('home');
    Route::get('/spielen', PlayController::class)->middleware('throttle:30,1')->name('play');
    Route::get('/rangliste', RankingController::class)->name('ranking');
    Route::get('/profil/{user}', [ProfileController::class, 'show'])->name('profile.show');
    Route::get('/einstellungen', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/einstellungen', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/einstellungen/passwort', [ProfileController::class, 'updatePassword'])
        ->middleware('throttle:10,1')
        ->name('profile.password');

    Route::middleware('admin')->prefix('admin')->name('admin.')->group(function (): void {
        Route::get('/', Admin\DashboardController::class)->name('dashboard');
        Route::resource('news', Admin\ArticleController::class)->except('show');
        Route::get('/nutzer', [Admin\UserController::class, 'index'])->name('users.index');
        Route::put('/nutzer/{user}/rang', [Admin\UserController::class, 'rank'])->name('users.rank');
        Route::post('/nutzer/{user}/sperren', [Admin\UserController::class, 'ban'])->name('users.ban');
        Route::post('/nutzer/{user}/entsperren', [Admin\UserController::class, 'unban'])->name('users.unban');
    });
});
