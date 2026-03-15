<?php
// routes/console.php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;
use App\Models\Season;
use App\Services\LeagueTableService;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

/*
 * Regenerate all league tables nightly.
 * Useful when backfilling historical data.
 */
Artisan::command('tables:regenerate', function () {
    $service = app(LeagueTableService::class);
    $seasons = Season::all();

    foreach ($seasons as $season) {
        $service->generateTable($season);
        $this->info("Table regenerated for: {$season->season_name}");
    }
})->purpose('Regenerate all league table caches');

Schedule::command('tables:regenerate')->dailyAt('03:00');
