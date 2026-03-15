<?php

namespace App\Services;

use App\Models\Coach;
use App\Models\CoachPeriod;
use App\Models\FootballMatch;
use Illuminate\Support\Facades\DB;

class CoachStatisticsService
{
    public function getStats(Coach $coach, int $clubId): array
    {
        $periods = CoachPeriod::where('coach_id', $coach->id)
            ->where('club_id', $clubId)
            ->get();

        $totalStats = [
            'matches' => 0,
            'wins'    => 0,
            'draws'   => 0,
            'losses'  => 0,
        ];

        foreach ($periods as $period) {
            $query = FootballMatch::query()
                ->where('status', 'finished')
                ->where(function ($q) use ($clubId) {
                    $q->where('home_club_id', $clubId)
                      ->orWhere('away_club_id', $clubId);
                })
                ->where('match_datetime', '>=', $period->start_date)
                ->when($period->end_date, fn($q) =>
                    $q->where('match_datetime', '<=', $period->end_date)
                );

            $matches = $query->get();

            foreach ($matches as $match) {
                $totalStats['matches']++;

                $isHome       = $match->home_club_id === $clubId;
                $goalsFor     = $isHome ? $match->home_score : $match->away_score;
                $goalsAgainst = $isHome ? $match->away_score : $match->home_score;

                if ($goalsFor > $goalsAgainst) {
                    $totalStats['wins']++;
                } elseif ($goalsFor === $goalsAgainst) {
                    $totalStats['draws']++;
                } else {
                    $totalStats['losses']++;
                }
            }
        }

        $totalStats['win_percentage'] = $totalStats['matches'] > 0
            ? round(($totalStats['wins'] / $totalStats['matches']) * 100, 1)
            : 0;

        return $totalStats;
    }
}
