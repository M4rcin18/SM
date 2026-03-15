<?php

namespace Database\Seeders;

use App\Models\Competition;
use App\Models\Round;
use App\Models\Season;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CompetitionSeeder extends Seeder
{
    public function run(): void
    {
        $competitions = [
            [
                'name'        => 'Ekstraklasa',
                'short_name'  => 'EKS',
                'country'     => 'Poland',
                'type'        => 'league',
                'level'       => 1,
                'description' => 'Top football division in Poland.',
            ],
            [
                'name'        => 'I liga',
                'short_name'  => 'I liga',
                'country'     => 'Poland',
                'type'        => 'league',
                'level'       => 2,
                'description' => 'Second division of Polish football.',
            ],
            [
                'name'        => 'Puchar Polski',
                'short_name'  => 'PP',
                'country'     => 'Poland',
                'type'        => 'cup',
                'level'       => null,
                'description' => 'Polish national cup competition.',
            ],
            [
                'name'        => 'Superpuchar Polski',
                'short_name'  => 'SP',
                'country'     => 'Poland',
                'type'        => 'supercup',
                'level'       => null,
                'description' => 'Polish Super Cup.',
            ],
        ];

        foreach ($competitions as $data) {
            Competition::updateOrCreate(
                ['name' => $data['name']],
                array_merge($data, ['slug' => Str::slug($data['name'])])
            );
        }
    }
}

class SeasonSeeder extends Seeder
{
    public function run(): void
    {
        $ekstraklasa = Competition::where('name', 'Ekstraklasa')->first();
        $iLiga       = Competition::where('name', 'I liga')->first();
        $puchar      = Competition::where('name', 'Puchar Polski')->first();

        $seasons = [
            // Ekstraklasa seasons
            ['competition_id' => $ekstraklasa->id, 'season_name' => '2023/24', 'start_year' => 2023, 'end_year' => 2024],
            ['competition_id' => $ekstraklasa->id, 'season_name' => '2022/23', 'start_year' => 2022, 'end_year' => 2023],
            ['competition_id' => $ekstraklasa->id, 'season_name' => '2021/22', 'start_year' => 2021, 'end_year' => 2022],
            // I Liga
            ['competition_id' => $iLiga->id,       'season_name' => '2020/21', 'start_year' => 2020, 'end_year' => 2021],
            // Puchar Polski
            ['competition_id' => $puchar->id,      'season_name' => '2023/24', 'start_year' => 2023, 'end_year' => 2024],
        ];

        foreach ($seasons as $data) {
            Season::updateOrCreate(
                ['competition_id' => $data['competition_id'], 'season_name' => $data['season_name']],
                $data
            );
        }
    }
}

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
    }
}
