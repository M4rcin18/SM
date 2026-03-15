<?php

namespace App\Services;

use App\Models\Player;
use App\Models\MatchEvent;
use App\Models\MatchPlayer;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class PlayerStatisticsService
{
    /**
     * Get comprehensive statistics for a player,
     * optionally scoped to a season or competition.
     */
    public function getStats(Player $player, ?int $seasonId = null, ?int $competitionId = null): array
    {
        $cacheKey = "player_stats_{$player->id}_s{$seasonId}_c{$competitionId}";

        return Cache::remember($cacheKey, now()->addMinutes(30), function () use ($player, $seasonId, $competitionId) {
            return $this->calculateStats($player, $seasonId, $competitionId);
        });
    }

    private function calculateStats(Player $player, ?int $seasonId, ?int $competitionId): array
    {
        // Build the base match-player query
        $mpQuery = MatchPlayer::query()
            ->where('player_id', $player->id)
            ->join('matches', 'match_players.match_id', '=', 'matches.id')
            ->where('matches.status', 'finished');

        if ($seasonId) {
            $mpQuery->where('matches.season_id', $seasonId);
        }

        if ($competitionId) {
            $mpQuery->join('seasons', 'matches.season_id', '=', 'seasons.id')
                ->where('seasons.competition_id', $competitionId);
        }

        $matchPlayers = $mpQuery->select(
            'match_players.*',
            'matches.home_club_id',
            'matches.away_club_id',
            'matches.home_score',
            'matches.away_score',
            'matches.season_id'
        )->get();

        $totalMatches     = $matchPlayers->count();
        $startingMatches  = $matchPlayers->where('is_starting', true)->count();
        $substituteIn     = $matchPlayers->where('is_starting', false)->count();
        $minutesPlayed    = $matchPlayers->sum('minutes_played');

        // Clean sheets (goalkeepers only)
        $cleanSheets = 0;
        if ($player->position === 'GK') {
            $cleanSheets = $matchPlayers->filter(function ($mp) {
                $isHome = $mp->club_id === $mp->home_club_id;
                $goalsAgainst = $isHome ? $mp->away_score : $mp->home_score;
                return (int) $goalsAgainst === 0 && $mp->minutes_played >= 60;
            })->count();
        }

        // Build events query
        $eventsQuery = MatchEvent::query()
            ->where('player_id', $player->id)
            ->join('matches', 'match_events.match_id', '=', 'matches.id')
            ->where('matches.status', 'finished');

        if ($seasonId) {
            $eventsQuery->where('matches.season_id', $seasonId);
        }

        if ($competitionId) {
            if (!$seasonId) {
                $eventsQuery->join('seasons', 'matches.season_id', '=', 'seasons.id');
            }
            $eventsQuery->where('seasons.competition_id', $competitionId);
        }

        $eventCounts = $eventsQuery->select('match_events.event_type', DB::raw('count(*) as total'))
            ->groupBy('match_events.event_type')
            ->pluck('total', 'event_type');

        return [
            'total_matches'    => $totalMatches,
            'starting_matches' => $startingMatches,
            'substitute_in'    => $substituteIn,
            'minutes_played'   => $minutesPlayed,
            'goals'            => ($eventCounts['goal'] ?? 0) + ($eventCounts['penalty_scored'] ?? 0),
            'own_goals'        => $eventCounts['own_goal'] ?? 0,
            'assists'          => $eventCounts['assist'] ?? 0,
            'yellow_cards'     => ($eventCounts['yellow_card'] ?? 0) + ($eventCounts['second_yellow'] ?? 0),
            'red_cards'        => ($eventCounts['red_card'] ?? 0) + ($eventCounts['second_yellow'] ?? 0),
            'clean_sheets'     => $cleanSheets,
            'goals_per_match'  => $totalMatches > 0
                ? round(($eventCounts['goal'] ?? 0) / $totalMatches, 2)
                : 0,
        ];
    }

    /**
     * Get all-time top scorers for Stal Mielec.
     */
    public function getTopScorers(int $stalMielecId, int $limit = 20): Collection
    {
        return DB::table('match_events')
            ->join('matches', 'match_events.match_id', '=', 'matches.id')
            ->join('players', 'match_events.player_id', '=', 'players.id')
            ->where('match_events.club_id', $stalMielecId)
            ->where('matches.status', 'finished')
            ->whereIn('match_events.event_type', ['goal', 'penalty_scored'])
            ->select(
                'players.id',
                'players.full_name',
                'players.slug',
                'players.position',
                'players.photo_path',
                DB::raw('count(*) as goals')
            )
            ->groupBy('players.id', 'players.full_name', 'players.slug', 'players.position', 'players.photo_path')
            ->orderByDesc('goals')
            ->limit($limit)
            ->get();
    }

    /**
     * Get player stats broken down by season.
     */
    public function getStatsBySeason(Player $player): Collection
    {
        return DB::table('match_players')
            ->join('matches', 'match_players.match_id', '=', 'matches.id')
            ->join('seasons', 'matches.season_id', '=', 'seasons.id')
            ->join('competitions', 'seasons.competition_id', '=', 'competitions.id')
            ->where('match_players.player_id', $player->id)
            ->where('matches.status', 'finished')
            ->select(
                'seasons.id as season_id',
                'seasons.season_name',
                'competitions.name as competition_name',
                'match_players.club_id',
                DB::raw('count(distinct match_players.match_id) as matches'),
                DB::raw('sum(match_players.minutes_played) as minutes'),
                DB::raw('sum(case when match_players.is_starting then 1 else 0 end) as starts'),
            )
            ->groupBy(
                'seasons.id', 'seasons.season_name',
                'competitions.name', 'match_players.club_id'
            )
            ->orderByDesc('seasons.start_year')
            ->get()
            ->map(function ($row) use ($player) {
                $goals = DB::table('match_events')
                    ->join('matches', 'match_events.match_id', '=', 'matches.id')
                    ->where('match_events.player_id', $player->id)
                    ->where('matches.season_id', $row->season_id)
                    ->whereIn('match_events.event_type', ['goal', 'penalty_scored'])
                    ->count();

                $assists = DB::table('match_events')
                    ->join('matches', 'match_events.match_id', '=', 'matches.id')
                    ->where('match_events.player_id', $player->id)
                    ->where('matches.season_id', $row->season_id)
                    ->where('match_events.event_type', 'assist')
                    ->count();

                $yellowCards = DB::table('match_events')
                    ->join('matches', 'match_events.match_id', '=', 'matches.id')
                    ->where('match_events.player_id', $player->id)
                    ->where('matches.season_id', $row->season_id)
                    ->whereIn('match_events.event_type', ['yellow_card', 'second_yellow'])
                    ->count();

                $redCards = DB::table('match_events')
                    ->join('matches', 'match_events.match_id', '=', 'matches.id')
                    ->where('match_events.player_id', $player->id)
                    ->where('matches.season_id', $row->season_id)
                    ->whereIn('match_events.event_type', ['red_card', 'second_yellow'])
                    ->count();

                $row->goals        = $goals;
                $row->assists      = $assists;
                $row->yellow_cards = $yellowCards;
                $row->red_cards    = $redCards;

                return $row;
            });
    }

    public function invalidateCache(Player $player): void
    {
        Cache::forget("player_stats_{$player->id}_snull_cnull");
    }
}
