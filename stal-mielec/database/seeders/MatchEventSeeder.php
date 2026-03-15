<?php

namespace Database\Seeders;

use App\Models\Club;
use App\Models\FootballMatch;
use App\Models\MatchEvent;
use App\Models\MatchPlayer;
use App\Models\Player;
use App\Models\Season;
use Illuminate\Database\Seeder;

class MatchEventSeeder extends Seeder
{
    public function run(): void
    {
        $stal  = Club::where('is_main_club', true)->first();
        $legia = Club::where('name', 'Legia Warszawa')->first();

        $season = Season::whereHas('competition', fn($q) =>
            $q->where('name', 'Ekstraklasa')
        )->where('season_name', '2023/24')->first();

        if (!$season || !$stal || !$legia) return;

        // Find Stal vs Legia round 1
        $match = FootballMatch::where('season_id', $season->id)
            ->where('home_club_id', $stal->id)
            ->where('away_club_id', $legia->id)
            ->first();

        if (!$match) return;

        // Clear old data
        $match->events()->delete();
        $match->players()->delete();

        // Fetch players
        $baran     = Player::where('full_name', 'Krzysztof Baran')->first();
        $rozanski  = Player::where('full_name', 'Tomasz Różański')->first();
        $poprawa   = Player::where('full_name', 'Konrad Poprawa')->first();
        $matras    = Player::where('full_name', 'Mateusz Matras')->first();
        $flis      = Player::where('full_name', 'Marcin Flis')->first();
        $spiwczka  = Player::where('full_name', 'Bartosz Śpiączka')->first();
        $trojak    = Player::where('full_name', 'Miłosz Trojak')->first();
        $sliwka    = Player::where('full_name', 'Piotr Śliwka')->first();
        $podolski  = Player::where('full_name', 'Łukasz Podolski')->first();
        $tomasiewicz = Player::where('full_name', 'Grzegorz Tomasiewicz')->first();
        $kurzawa   = Player::where('full_name', 'Rafał Kurzawa')->first();

        // --- Lineup for Stal Mielec ---
        $stalStarting = [
            [$baran,       'GK',  1,  90],
            [$matras,      'DEF', 2,  90],
            [$poprawa,     'DEF', 5,  90],
            [$rozanski,    'DEF', 4,  90],
            [$podolski,    'MID', 8,  90],
            [$spiwczka,    'MID', 14, 78],
            [$flis,        'MID', 10, 90],
            [$sliwka,      'FWD', 7,  90],
            [$trojak,      'MID', 17, 68],
            [$kurzawa,     'FWD', 11, 90],
            [$tomasiewicz, 'FWD', 9,  90],
        ];

        foreach ($stalStarting as [$player, $pos, $num, $mins]) {
            if ($player) {
                MatchPlayer::create([
                    'match_id'       => $match->id,
                    'player_id'      => $player->id,
                    'club_id'        => $stal->id,
                    'is_starting'    => true,
                    'position'       => $pos,
                    'shirt_number'   => $num,
                    'minutes_played' => $mins,
                ]);
            }
        }

        // Substitutes
        $niedzielan = Player::where('full_name', 'Andrzej Niedzielan')->first();
        if ($niedzielan) {
            MatchPlayer::create([
                'match_id'       => $match->id,
                'player_id'      => $niedzielan->id,
                'club_id'        => $stal->id,
                'is_starting'    => false,
                'position'       => 'FWD',
                'shirt_number'   => 19,
                'minutes_played' => 22,
            ]);
        }

        // --- Match Events Timeline ---
        $events = [
            // 12' Goal Stal – Tomasiewicz (assisted by Kurzawa)
            [
                'match_id'          => $match->id,
                'player_id'         => $tomasiewicz?->id,
                'club_id'           => $stal->id,
                'event_type'        => 'goal',
                'minute'            => 12,
                'related_player_id' => $kurzawa?->id,
            ],
            // 12' Assist
            [
                'match_id'   => $match->id,
                'player_id'  => $kurzawa?->id,
                'club_id'    => $stal->id,
                'event_type' => 'assist',
                'minute'     => 12,
            ],
            // 31' Yellow Card – Legia player (using Rozanski as placeholder for opponent)
            [
                'match_id'   => $match->id,
                'player_id'  => null,
                'club_id'    => $legia->id,
                'event_type' => 'yellow_card',
                'minute'     => 31,
            ],
            // 37' Yellow Card – Poprawa (Stal)
            [
                'match_id'   => $match->id,
                'player_id'  => $poprawa?->id,
                'club_id'    => $stal->id,
                'event_type' => 'yellow_card',
                'minute'     => 37,
            ],
            // 60' Substitution – Trojak off, Niedzielan on
            [
                'match_id'          => $match->id,
                'player_id'         => $trojak?->id,
                'club_id'           => $stal->id,
                'event_type'        => 'substitution_out',
                'minute'            => 60,
                'related_player_id' => $niedzielan?->id,
            ],
            [
                'match_id'   => $match->id,
                'player_id'  => $niedzielan?->id,
                'club_id'    => $stal->id,
                'event_type' => 'substitution_in',
                'minute'     => 60,
            ],
            // 68' Substitution – Śpiączka off
            [
                'match_id'   => $match->id,
                'player_id'  => $spiwczka?->id,
                'club_id'    => $stal->id,
                'event_type' => 'substitution_out',
                'minute'     => 68,
            ],
            // 72' Legia goal (own club is Legia)
            [
                'match_id'   => $match->id,
                'player_id'  => null,
                'club_id'    => $legia->id,
                'event_type' => 'goal',
                'minute'     => 72,
            ],
            // 81' Goal – Flis (Stal) – Winner
            [
                'match_id'   => $match->id,
                'player_id'  => $flis?->id,
                'club_id'    => $stal->id,
                'event_type' => 'goal',
                'minute'     => 81,
            ],
            // 88' Red Card – Legia
            [
                'match_id'   => $match->id,
                'player_id'  => null,
                'club_id'    => $legia->id,
                'event_type' => 'red_card',
                'minute'     => 88,
            ],
        ];

        foreach ($events as $event) {
            if ($event['club_id']) {
                MatchEvent::create($event);
            }
        }

        $this->command->info('Match events seeded for Stal Mielec vs Legia Warszawa.');
    }
}
