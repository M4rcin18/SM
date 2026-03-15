<?php

namespace App\Services;

use App\Models\Club;
use App\Models\FootballMatch;
use App\Models\LeagueTableEntry;
use App\Models\Season;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class LeagueTableService
{
    /**
     * Generate the full league table for a season from match results.
     * Persists results to league_table_entries for caching.
     */
    public function generateTable(Season $season): Collection
    {
        $matches = FootballMatch::query()
            ->where('season_id', $season->id)
            ->where('status', 'finished')
            ->whereNotNull('home_score')
            ->whereNotNull('away_score')
            ->get();

        $table = [];

        foreach ($matches as $match) {
            foreach (['home', 'away'] as $side) {
                $clubId = $match->{$side . '_club_id'};

                if (!isset($table[$clubId])) {
                    $table[$clubId] = [
                        'club_id'       => $clubId,
                        'played'        => 0,
                        'won'           => 0,
                        'drawn'         => 0,
                        'lost'          => 0,
                        'goals_for'     => 0,
                        'goals_against' => 0,
                    ];
                }

                $goalsFor     = $side === 'home' ? $match->home_score : $match->away_score;
                $goalsAgainst = $side === 'home' ? $match->away_score : $match->home_score;

                $table[$clubId]['played']++;
                $table[$clubId]['goals_for']     += $goalsFor;
                $table[$clubId]['goals_against'] += $goalsAgainst;

                if ($goalsFor > $goalsAgainst) {
                    $table[$clubId]['won']++;
                } elseif ($goalsFor === $goalsAgainst) {
                    $table[$clubId]['drawn']++;
                } else {
                    $table[$clubId]['lost']++;
                }
            }
        }

        // Check for existing point deductions
        $deductions = LeagueTableEntry::where('season_id', $season->id)
            ->pluck('points_deducted', 'club_id');

        // Calculate points and sort
        $sorted = collect($table)->map(function ($row) use ($deductions) {
            $points              = ($row['won'] * 3) + $row['drawn'];
            $pointsDeducted      = $deductions[$row['club_id']] ?? 0;
            $row['points']           = $points - $pointsDeducted;
            $row['points_deducted']  = $pointsDeducted;
            $row['goal_difference']  = $row['goals_for'] - $row['goals_against'];

            return $row;
        })->sortByDesc(function ($row) {
            // Standard football sort: pts, GD, GF
            return sprintf(
                '%06d%06d%06d',
                $row['points'],
                $row['goal_difference'] + 999,
                $row['goals_for']
            );
        })->values();

        // Assign positions and calculate form
        $sorted = $sorted->map(function ($row, $index) use ($season, $matches) {
            $row['position'] = $index + 1;
            $row['season_id'] = $season->id;
            $row['form'] = $this->calculateForm($row['club_id'], $matches);
            return $row;
        });

        // Upsert to DB
        foreach ($sorted as $entry) {
            LeagueTableEntry::updateOrCreate(
                ['season_id' => $entry['season_id'], 'club_id' => $entry['club_id']],
                $entry
            );
        }

        // Load with club relationships
        return $sorted->map(function ($row) {
            $row['club'] = Club::find($row['club_id']);
            return (object) $row;
        });
    }

    /**
     * Calculate form string (last 5 results) for a club.
     */
    private function calculateForm(int $clubId, Collection $matches): string
    {
        $results = $matches
            ->filter(fn($m) => $m->home_club_id === $clubId || $m->away_club_id === $clubId)
            ->sortByDesc('match_datetime')
            ->take(5)
            ->map(function ($match) use ($clubId) {
                $isHome    = $match->home_club_id === $clubId;
                $goalsFor  = $isHome ? $match->home_score : $match->away_score;
                $goalsAgainst = $isHome ? $match->away_score : $match->home_score;

                if ($goalsFor > $goalsAgainst) return 'W';
                if ($goalsFor === $goalsAgainst) return 'D';
                return 'L';
            })
            ->reverse()
            ->implode('');

        return $results;
    }

    /**
     * Get a cached or freshly generated table.
     */
    public function getTable(Season $season): Collection
    {
        $exists = LeagueTableEntry::where('season_id', $season->id)->exists();

        if (!$exists) {
            return $this->generateTable($season);
        }

        return LeagueTableEntry::where('season_id', $season->id)
            ->with('club')
            ->orderBy('position')
            ->get();
    }
}
