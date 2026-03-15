<?php

use App\Http\Controllers\Api\MatchController;
use App\Http\Controllers\Api\PlayerController;
use App\Http\Controllers\Api\SeasonController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->name('api.v1.')->group(function () {

    /*
    |------------------------------------------------------------------
    | PUBLIC — read-only, no authentication required
    |------------------------------------------------------------------
    */

    Route::get('matches',               [MatchController::class, 'index'])->name('matches.index');
    Route::get('matches/{match}',       [MatchController::class, 'show'])->name('matches.show');

    Route::get('players',               [PlayerController::class, 'index'])->name('players.index');
    Route::get('players/{player}',      [PlayerController::class, 'show'])->name('players.show');
    Route::get('players/{player}/stats',[PlayerController::class, 'stats'])->name('players.stats');

    Route::get('seasons',               [SeasonController::class, 'index'])->name('seasons.index');
    Route::get('seasons/{season}',      [SeasonController::class, 'show'])->name('seasons.show');
    Route::get('seasons/{season}/table',[SeasonController::class, 'table'])->name('seasons.table');

    Route::get('clubs', fn() =>
        \App\Models\Club::orderBy('name')->get()
    )->name('clubs.index');

    Route::get('clubs/{club}', fn(\App\Models\Club $club) =>
        response()->json($club)
    )->name('clubs.show');

    Route::get('competitions', fn() =>
        \App\Models\Competition::withCount('seasons')->orderBy('name')->get()
    )->name('competitions.index');

    Route::get('coaches', fn() =>
        \App\Models\Coach::with('periods.club')->orderBy('full_name')->paginate(20)
    )->name('coaches.index');

    Route::get('coaches/{coach}', fn(\App\Models\Coach $coach) =>
        $coach->load('periods.club')
    )->name('coaches.show');

    Route::get('h2h/{clubA}/{clubB}', function (
        \App\Models\Club $clubA,
        \App\Models\Club $clubB,
        \App\Services\HeadToHeadService $service
    ) {
        return response()->json($service->getStats($clubA, $clubB));
    })->name('h2h');

    /*
    |------------------------------------------------------------------
    | PROTECTED — require valid Sanctum token
    | Header: Authorization: Bearer {your_token}
    |------------------------------------------------------------------
    */
    Route::middleware('auth:sanctum')->group(function () {

        Route::post('seasons/{season}/table/regenerate', function (
            \App\Models\Season $season,
            \App\Services\LeagueTableService $service
        ) {
            $table = $service->generateTable($season);
            return response()->json(['message' => 'Table regenerated.', 'table' => $table]);
        })->name('seasons.table.regenerate');

        Route::post('players/{player}/stats/invalidate', function (
            \App\Models\Player $player,
            \App\Services\PlayerStatisticsService $service
        ) {
            $service->invalidateCache($player);
            return response()->json(['message' => 'Cache invalidated.']);
        })->name('players.stats.invalidate');

        Route::post('tokens', function (\Illuminate\Http\Request $request) {
            $request->validate(['token_name' => 'required|string|max:100']);
            $token = $request->user()->createToken($request->token_name);
            return response()->json(['token' => $token->plainTextToken], 201);
        })->name('tokens.create');

        Route::delete('tokens', function (\Illuminate\Http\Request $request) {
            $request->user()->tokens()->delete();
            return response()->json(['message' => 'All tokens revoked.']);
        })->name('tokens.destroy');
    });
});
