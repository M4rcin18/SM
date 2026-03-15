<?php

use App\Http\Controllers\CoachController;
use App\Http\Controllers\CompetitionController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MatchController;
use App\Http\Controllers\PlayerController;
use App\Http\Controllers\SeasonController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index'])->name('home');

// Matches
Route::prefix('matches')->name('matches.')->group(function () {
    Route::get('/', [MatchController::class, 'index'])->name('index');
    Route::get('/{match}', [MatchController::class, 'show'])->name('show');
});

// Players
Route::prefix('players')->name('players.')->group(function () {
    Route::get('/', [PlayerController::class, 'index'])->name('index');
    Route::get('/{player}', [PlayerController::class, 'show'])->name('show');
});

// Seasons
Route::prefix('seasons')->name('seasons.')->group(function () {
    Route::get('/', [SeasonController::class, 'index'])->name('index');
    Route::get('/{season}', [SeasonController::class, 'show'])->name('show');
});

// Competitions
Route::prefix('competitions')->name('competitions.')->group(function () {
    Route::get('/', [CompetitionController::class, 'index'])->name('index');
    Route::get('/{competition}', [CompetitionController::class, 'show'])->name('show');
});

// Coaches
Route::prefix('coaches')->name('coaches.')->group(function () {
    Route::get('/', [CoachController::class, 'index'])->name('index');
    Route::get('/{coach}', [CoachController::class, 'show'])->name('show');
});

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/

Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {

    Route::get('/', fn() => redirect()->route('admin.matches.index'))->name('dashboard');

    // Matches
    Route::resource('matches', \App\Http\Controllers\Admin\MatchController::class);
    Route::post('/matches/{match}/events', [\App\Http\Controllers\Admin\MatchController::class, 'storeEvent'])
        ->name('matches.events.store');
    Route::delete('/matches/{match}/events/{event}', [\App\Http\Controllers\Admin\MatchController::class, 'destroyEvent'])
        ->name('matches.events.destroy');
    Route::post('/matches/{match}/players', [\App\Http\Controllers\Admin\MatchController::class, 'storePlayer'])
        ->name('matches.players.store');

    // Players
    Route::resource('players', \App\Http\Controllers\Admin\PlayerController::class);
    Route::post('/players/{player}/transfers', [\App\Http\Controllers\Admin\PlayerController::class, 'storeTransfer'])
        ->name('players.transfers.store');

    // Seasons & Competitions
    Route::resource('seasons', \App\Http\Controllers\Admin\SeasonController::class);
    Route::resource('competitions', \App\Http\Controllers\Admin\CompetitionController::class);
    Route::resource('clubs', \App\Http\Controllers\Admin\ClubController::class);
    Route::resource('coaches', \App\Http\Controllers\Admin\CoachController::class);
    Route::post('/coaches/{coach}/periods', [\App\Http\Controllers\Admin\CoachController::class, 'storePeriod'])
        ->name('coaches.storePeriod');
});

// Auth routes
require __DIR__ . '/auth.php';
// Photo upload routes (appended at bottom of admin group)
// These are separate from the resource routes above
Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    Route::post('/players/{player}/photo', [\App\Http\Controllers\Admin\PlayerPhotoController::class, 'update'])
        ->name('players.photo.update');
    Route::delete('/players/{player}/photo', [\App\Http\Controllers\Admin\PlayerPhotoController::class, 'destroy'])
        ->name('players.photo.destroy');
});
