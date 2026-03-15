<?php

namespace Database\Seeders;

use App\Models\Club;
use App\Models\FootballMatch;
use App\Models\MatchEvent;
use App\Models\MatchPlayer;
use App\Models\Player;
use App\Models\Round;
use App\Models\Season;
use App\Services\LeagueTableService;
use Illuminate\Database\Seeder;

class MatchSeeder extends Seeder
{
    public function run(): void
    {
        $stal   = Club::where('is_main_club', true)->first();
        $legia  = Club::where('name', 'Legia Warszawa')->first();
        $wisla  = Club::where('name', 'Wisła Kraków')->first();
        $lech   = Club::where('name', 'Lech Poznań')->first();
        $gornik = Club::where('name', 'Górnik Zabrze')->first();
        $raków  = Club::where('name', 'Raków Częstochowa')->first();
        $pogoń  = Club::where('name', 'Pogoń Szczecin')->first();
        $slask  = Club::where('name', 'Śląsk Wrocław')->first();

        $season = Season::whereHas('competition', fn($q) =>
            $q->where('name', 'Ekstraklasa')
        )->where('season_name', '2023/24')->first();

        if (!$season || !$stal) return;

        $rounds = Round::where('season_id', $season->id)
            ->orderBy('round_number')
            ->get()
            ->keyBy('round_number');

        $matchData = [
            [
                'round'          => 1,
                'home'           => $stal,
                'away'           => $legia,
                'datetime'       => '2023-07-22 17:00:00',
                'stadium'        => 'Stadion Miejski w Mielcu',
                'attendance'     => 7200,
                'home_score'     => 2,
                'away_score'     => 1,
                'home_score_ht'  => 1,
                'away_score_ht'  => 0,
                'status'         => 'finished',
                'referee'        => 'Szymon Marciniak',
                'weather'        => 'Sunny, 24°C',
                'tv_broadcast'   => 'Canal+ Sport',
            ],
            [
                'round'          => 2,
                'home'           => $wisla,
                'away'           => $stal,
                'datetime'       => '2023-07-29 20:30:00',
                'stadium'        => 'Stadion im. Henryka Reymana',
                'attendance'     => 15400,
                'home_score'     => 1,
                'away_score'     => 1,
                'home_score_ht'  => 0,
                'away_score_ht'  => 1,
                'status'         => 'finished',
                'referee'        => 'Tomasz Kwiatkowski',
                'weather'        => 'Cloudy, 19°C',
                'tv_broadcast'   => 'Canal+ Sport',
            ],
            [
                'round'          => 3,
                'home'           => $stal,
                'away'           => $lech,
                'datetime'       => '2023-08-05 17:30:00',
                'stadium'        => 'Stadion Miejski w Mielcu',
                'attendance'     => 8100,
                'home_score'     => 0,
                'away_score'     => 2,
                'home_score_ht'  => 0,
                'away_score_ht'  => 1,
                'status'         => 'finished',
                'referee'        => 'Paweł Gil',
                'weather'        => 'Partly cloudy, 21°C',
                'tv_broadcast'   => 'Canal+ Sport 2',
            ],
            [
                'round'          => 4,
                'home'           => $gornik,
                'away'           => $stal,
                'datetime'       => '2023-08-12 17:30:00',
                'stadium'        => 'Arena Zabrze',
                'attendance'     => 22300,
                'home_score'     => 1,
                'away_score'     => 3,
                'home_score_ht'  => 1,
                'away_score_ht'  => 1,
                'status'         => 'finished',
                'referee'        => 'Damian Sylwestrzak',
                'weather'        => 'Clear, 26°C',
                'tv_broadcast'   => 'Canal+ Sport',
            ],
            [
                'round'          => 5,
                'home'           => $stal,
                'away'           => $raków,
                'datetime'       => '2023-08-19 20:00:00',
                'stadium'        => 'Stadion Miejski w Mielcu',
                'attendance'     => 9500,
                'home_score'     => 2,
                'away_score'     => 2,
                'home_score_ht'  => 1,
                'away_score_ht'  => 1,
                'status'         => 'finished',
                'referee'        => 'Piotr Lasyk',
                'weather'        => 'Evening, 18°C',
                'tv_broadcast'   => 'Polsat Sport Premium',
            ],
            [
                'round'          => 6,
                'home'           => $pogoń,
                'away'           => $stal,
                'datetime'       => '2023-08-26 17:30:00',
                'stadium'        => 'Stadion Florian Krygier',
                'attendance'     => 11200,
                'home_score'     => 3,
                'away_score'     => 0,
                'home_score_ht'  => 2,
                'away_score_ht'  => 0,
                'status'         => 'finished',
                'referee'        => 'Łukasz Szczech',
                'weather'        => 'Overcast, 17°C',
                'tv_broadcast'   => 'Canal+ Sport',
            ],
            [
                'round'          => 7,
                'home'           => $stal,
                'away'           => $slask,
                'datetime'       => '2023-09-02 17:30:00',
                'stadium'        => 'Stadion Miejski w Mielcu',
                'attendance'     => 7800,
                'home_score'     => 1,
                'away_score'     => 0,
                'home_score_ht'  => 0,
                'away_score_ht'  => 0,
                'status'         => 'finished',
                'referee'        => 'Bartosz Frankowski',
                'weather'        => 'Sunny, 22°C',
                'tv_broadcast'   => 'Canal+ Sport 2',
            ],
            // Upcoming
            [
                'round'         => 8,
                'home'          => $legia,
                'away'          => $stal,
                'datetime'      => '2025-04-05 20:30:00',
                'stadium'       => 'Stadion im. Marszałka Józefa Piłsudskiego',
                'status'        => 'scheduled',
                'tv_broadcast'  => 'Canal+ Sport',
            ],
        ];

        $createdMatches = [];

        foreach ($matchData as $data) {
            $round = $rounds[$data['round']] ?? null;

            $match = FootballMatch::updateOrCreate(
                [
                    'season_id'    => $season->id,
                    'round_id'     => $round?->id,
                    'home_club_id' => $data['home']->id,
                    'away_club_id' => $data['away']->id,
                ],
                [
                    'match_datetime' => $data['datetime'],
                    'stadium'        => $data['stadium'] ?? null,
                    'attendance'     => $data['attendance'] ?? null,
                    'home_score'     => $data['home_score'] ?? null,
                    'away_score'     => $data['away_score'] ?? null,
                    'home_score_ht'  => $data['home_score_ht'] ?? null,
                    'away_score_ht'  => $data['away_score_ht'] ?? null,
                    'status'         => $data['status'],
                    'referee'        => $data['referee'] ?? null,
                    'weather'        => $data['weather'] ?? null,
                    'tv_broadcast'   => $data['tv_broadcast'] ?? null,
                ]
            );

            $createdMatches[$data['round']] = $match;
        }

        // Add other clubs' matches so league table has full data
        $otherMatches = [
            ['home' => $legia, 'away' => $wisla,  'hs' => 2, 'as' => 0, 'round' => 1],
            ['home' => $lech,  'away' => $gornik,  'hs' => 1, 'as' => 1, 'round' => 1],
            ['home' => $raków, 'away' => $pogoń,   'hs' => 2, 'as' => 1, 'round' => 1],
            ['home' => $slask, 'away' => $legia,   'hs' => 0, 'as' => 1, 'round' => 2],
            ['home' => $lech,  'away' => $raków,   'hs' => 3, 'as' => 1, 'round' => 2],
        ];

        foreach ($otherMatches as $data) {
            $round = $rounds[$data['round']] ?? null;
            FootballMatch::updateOrCreate(
                [
                    'season_id'    => $season->id,
                    'round_id'     => $round?->id,
                    'home_club_id' => $data['home']->id,
                    'away_club_id' => $data['away']->id,
                ],
                [
                    'home_score' => $data['hs'],
                    'away_score' => $data['as'],
                    'status'     => 'finished',
                ]
            );
        }

        // Generate league table
        $tableService = app(LeagueTableService::class);
        $tableService->generateTable($season);

        $this->command->info('Matches seeded and league table generated.');
    }
}
