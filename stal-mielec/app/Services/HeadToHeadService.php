<?php

namespace App\Services;

use App\Models\Club;
use App\Models\FootballMatch;
use Illuminate\Support\Collection;

class HeadToHeadService
{
    public function getStats(Club $clubA, Club $clubB): array
    {
        $matches = FootballMatch::query()
            ->where('status', 'finished')
            ->where(function ($q) use ($clubA, $clubB) {
                $q->where(function ($q2) use ($clubA, $clubB) {
                    $q2->where('home_club_id', $clubA->id)
                       ->where('away_club_id', $clubB->id);
                })->orWhere(function ($q2) use ($clubA, $clubB) {
                    $q2->where('home_club_id', $clubB->id)
                       ->where('away_club_id', $clubA->id);
                });
            })
            ->with(['homeClub', 'awayClub', 'season.competition'])
            ->orderByDesc('match_datetime')
            ->get();

        $stats = [
            'total'          => $matches->count(),
            'club_a_wins'    => 0,
            'draws'          => 0,
            'club_b_wins'    => 0,
            'club_a_goals'   => 0,
            'club_b_goals'   => 0,
            'matches'        => $matches,
        ];

        foreach ($matches as $match) {
            $aIsHome   = $match->home_club_id === $clubA->id;
            $aGoals    = $aIsHome ? $match->home_score : $match->away_score;
            $bGoals    = $aIsHome ? $match->away_score : $match->home_score;

            $stats['club_a_goals'] += $aGoals;
            $stats['club_b_goals'] += $bGoals;

            if ($aGoals > $bGoals) {
                $stats['club_a_wins']++;
            } elseif ($aGoals === $bGoals) {
                $stats['draws']++;
            } else {
                $stats['club_b_wins']++;
            }
        }

        return $stats;
    }
}
