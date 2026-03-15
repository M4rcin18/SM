<?php

namespace Database\Seeders;

use App\Models\Competition;
use App\Models\Season;
use Illuminate\Database\Seeder;

class SeasonSeeder extends Seeder
{
    public function run(): void
    {
        $ekstraklasa = Competition::where('name', 'Ekstraklasa')->first();
        $iLiga       = Competition::where('name', 'I liga')->first();
        $puchar      = Competition::where('name', 'Puchar Polski')->first();

        if (!$ekstraklasa) return;

        $seasons = [
            ['competition_id' => $ekstraklasa->id, 'season_name' => '2023/24', 'start_year' => 2023, 'end_year' => 2024],
            ['competition_id' => $ekstraklasa->id, 'season_name' => '2022/23', 'start_year' => 2022, 'end_year' => 2023],
            ['competition_id' => $ekstraklasa->id, 'season_name' => '2021/22', 'start_year' => 2021, 'end_year' => 2022],
        ];

        if ($iLiga) {
            $seasons[] = ['competition_id' => $iLiga->id, 'season_name' => '2020/21', 'start_year' => 2020, 'end_year' => 2021];
        }
        if ($puchar) {
            $seasons[] = ['competition_id' => $puchar->id, 'season_name' => '2023/24', 'start_year' => 2023, 'end_year' => 2024];
        }

        foreach ($seasons as $data) {
            Season::updateOrCreate(
                ['competition_id' => $data['competition_id'], 'season_name' => $data['season_name']],
                $data
            );
        }
    }
}
