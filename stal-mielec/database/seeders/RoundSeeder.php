<?php

namespace Database\Seeders;

use App\Models\Round;
use App\Models\Season;
use Illuminate\Database\Seeder;

class RoundSeeder extends Seeder
{
    public function run(): void
    {
        $season = Season::whereHas('competition', fn($q) =>
            $q->where('name', 'Ekstraklasa')
        )->where('season_name', '2023/24')->first();

        if (!$season) return;

        for ($i = 1; $i <= 34; $i++) {
            Round::updateOrCreate(
                ['season_id' => $season->id, 'round_number' => $i],
                ['round_name' => "Kolejka {$i}"]
            );
        }

        $this->command->info('Rounds seeded for Ekstraklasa 2023/24.');
    }
}
